#!/usr/bin/env python3
"""Build a fresh local PSCORE EDU site from one trusted UpdraftPlus backup."""
import argparse
import gzip
import os
import re
import secrets
import shutil
import stat
import subprocess
import sys
import tempfile
import time
import zipfile
from pathlib import Path
from urllib.parse import urlsplit

ROOT = Path(__file__).resolve().parent
BACKUPS = ROOT / 'backups'
CONTENT = ROOT / 'private/new'
PROJECT = 'edu-blocks'
HOME = 'http://localhost:8081'
COMPOSE = ['docker', 'compose', '-p', PROJECT, '-f', str(ROOT / 'compose.yaml')]
PART = re.compile(r'(backup_.+)-(plugins|themes|uploads|others|mu-plugins)(\d*)\.zip$', re.I)
DB = re.compile(r'(backup_.+)-db(?:\.gz|\.sql(?:\.gz)?)?$', re.I)


def require(condition, message):
    if not condition:
        raise ValueError(message)


def run(*args, capture=False, **kwargs):
    result = subprocess.run(COMPOSE + list(args), cwd=ROOT, check=True,
                            stdout=subprocess.PIPE if capture else None, **kwargs)
    if capture:
        return result.stdout.decode().strip()


def archive_set():
    groups, archives, databases = set(), {}, []
    BACKUPS.mkdir(exist_ok=True)
    for path in BACKUPS.iterdir():
        if path.name.startswith('.'):
            continue
        require(path.is_file() and not path.is_symlink(), f'Expected a regular file: {path.name}')
        db, part = DB.fullmatch(path.name), PART.fullmatch(path.name)
        require(db or part, f'Unsupported backup file: {path.name}. Use original unencrypted filenames.')
        groups.add((db or part)[1])
        if db:
            databases.append(path)
        else:
            kind, number = part[2].lower(), int(part[3] or 1)
            pieces = archives.setdefault(kind, {})
            require(number not in pieces, f'Duplicate {kind} part {number}')
            pieces[number] = path
    require(groups, 'Put one complete UpdraftPlus backup set in EDU/local/backups/ first.')
    require(len(groups) == 1 and len(databases) == 1, 'Use one backup timestamp and one database dump.')
    for kind in ('plugins', 'themes', 'uploads'):
        require(kind in archives, f'Missing {kind} archive.')
    files = []
    for kind, pieces in archives.items():
        require(min(pieces) == 1 and max(pieces) == len(pieces), f'Missing {kind} part.')
        files.extend((kind, pieces[n]) for n in sorted(pieces))
    return databases[0], files


def sql_stream(path):
    with path.open('rb') as source:
        compressed = source.read(2) == b'\x1f\x8b'
    return gzip.open(path, 'rb') if compressed else path.open('rb')


def table_prefix(path):
    names = set()
    with sql_stream(path) as source:
        for line in source:
            match = re.match(rb'\s*CREATE TABLE (?:IF NOT EXISTS )?`?([a-zA-Z0-9_]+)', line, re.I)
            if match:
                names.add(match[1].decode())
    prefixes = [n[:-7] for n in names if n.endswith('options') and
                all(n[:-7]+key in names for key in ('posts', 'users', 'usermeta'))]
    require(len(prefixes) == 1 and prefixes[0], 'Expected one unencrypted WordPress single-site database.')
    return prefixes[0]


def extract(files, target):
    # Never import the original wp-config, MU plugins, cache or database drop-ins.
    managed = set(re.findall(r'wp-content/plugins/([^:/]+):ro', (ROOT/'compose.yaml').read_text()))
    for kind, path in files:
        print('Checking', path.name, flush=True)
        with zipfile.ZipFile(path) as archive:
            for entry in archive.infolist():
                name = entry.filename.replace('\\', '/')
                parts = Path(name).parts
                require(not name.startswith('/') and '..' not in parts and
                        not stat.S_ISLNK(entry.external_attr >> 16), 'Unsafe ZIP entry')
                if entry.is_dir() or not parts:
                    continue
                if parts[0] == 'wp-content':
                    parts = parts[1:]
                if len(parts) < 2 or parts[0] != ('languages' if kind == 'others' else kind):
                    continue
                if kind == 'mu-plugins' or (kind == 'plugins' and parts[1] in managed):
                    continue
                if kind == 'themes' and parts[1] == 'edu':
                    continue
                if parts[-1] in {'.htaccess', '.user.ini', 'wp-config.php'}:
                    continue
                out = target.joinpath(*parts)
                out.parent.mkdir(parents=True, exist_ok=True)
                with archive.open(entry) as src, out.open('wb') as dest:
                    shutil.copyfileobj(src, dest)
    for directory in ('uploads', 'plugins', 'themes/twentytwentyfour'):
        require((target/directory).is_dir(), f'Missing {directory} in backup. Check ZIP contents.')
    (target/'mu-plugins').mkdir(exist_ok=True)


def configure(prefix):
    env = ROOT/'.env'
    if not env.exists():
        with env.open('x') as f:
            env.chmod(0o600)
            for key in ('DB_PASS', 'ROOT_PASS'):
                f.write(f'{key}={secrets.token_hex(32)}\n')
    else:
        text = env.read_text()
        for key in ('DB_PASS', 'ROOT_PASS'):
            text = re.sub(rf'^{key}=[ \t]*$', f'{key}={secrets.token_hex(32)}', text, flags=re.M)
        if text != env.read_text():
            env.chmod(0o600)
            env.write_text(text)
    current = re.search(r'^EDU_TABLE_PREFIX=(.*)$', env.read_text(), re.M)
    if current:
        require(current[1] == prefix, 'Existing .env table prefix differs from backup.')
    elif prefix != 'wp_':
        with env.open('a') as f:
            f.write(f'\nEDU_TABLE_PREFIX={prefix}\n')
    run('config', '--quiet')


def db(*args, **kwargs):
    return run('exec','-T','db','sh','-ec',
               'export MYSQL_PWD="$MARIADB_PASSWORD"; exec mariadb --binary-mode -u edu -N -B edu "$@"',
               'db', *args, **kwargs)


def wp(*args):
    run('run','--rm','-T','--no-deps','cli','wp','--skip-plugins','--skip-themes',*args)


def restore(dump, prefix):
    run('up','-d','db','mailpit')
    for _ in range(90):
        try:
            tables = db('-e', 'SHOW TABLES', capture=True, stderr=subprocess.DEVNULL)
            break
        except subprocess.CalledProcessError:
            time.sleep(1)
    else:
        raise ValueError('Database did not become ready.')
    require(not tables, 'Refusing to import into a nonempty database.')
    print('Restoring database…', flush=True)
    with sql_stream(dump) as source:
        with subprocess.Popen(COMPOSE + ['exec','-T','db','sh','-ec',
                'export MYSQL_PWD="$MARIADB_PASSWORD"; exec mariadb --binary-mode -u edu edu'],
                stdin=subprocess.PIPE, cwd=ROOT, stderr=subprocess.DEVNULL) as proc:
            with proc.stdin:
                shutil.copyfileobj(source, proc.stdin)
            require(proc.wait() == 0, 'Database import failed. Check the backup and MariaDB compatibility.')
    urls = db('-e', f"SELECT DISTINCT option_value FROM `{prefix}options` WHERE option_name IN ('home','siteurl')", capture=True).splitlines()
    require(urls and all(urlsplit(url).hostname in ('edu.pscore.org','localhost') for url in urls),
            'This setup is for EDU backups only. Check the original site URLs.')
    run('up','-d','web')
    run('exec','-T','web','sh','-ec',
        'for i in $(seq 1 90); do if test -s wp-config.php && test -f wp-includes/version.php; then exit 0; fi; sleep 1; done; exit 1')
    run('exec','-T','web','chown','-R','www-data:www-data','wp-content/uploads')
    wp('core','is-installed')
    for url in sorted(set(urls + ['https://edu.pscore.org','http://edu.pscore.org']), key=len, reverse=True):
        if url.rstrip('/') != HOME:
            wp('search-replace',url.rstrip('/'),HOME,'--all-tables-with-prefix',
               '--skip-columns=guid','--precise','--quiet')
    wp('option','update','home',HOME)
    wp('option','update','siteurl',HOME)
    wp('option','update','blog_public','0')
    wp('eval', 'if (!wp_get_theme("edu")->exists()) WP_CLI::error("EDU theme missing"); '
       'if (get_stylesheet() !== "edu") switch_theme("edu"); '
       'if (get_stylesheet() !== "edu") WP_CLI::error("EDU theme inactive");')
    wp('cache','flush')
    run('up','-d','proxy')
    run('exec','-T','web','php','-r',
        'require "wp-load.php"; if (get_stylesheet() !== "edu" || '
        '!file_exists(WPMU_PLUGIN_DIR . "/local.php") || wp_get_environment_type() !== "local") exit(1);')
    print('Ready:', HOME, '  Mailpit: http://localhost:8026')


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--check',action='store_true',help='Validate backup in temporary storage without Docker changes')
    check = parser.parse_args().check
    dump, files = archive_set()
    if not check:
        require(not CONTENT.exists(), 'Existing WordPress files found. Use docker compose up -d to start them.')
        volumes = subprocess.check_output(['docker','volume','ls','--format','{{.Name}}'],text=True).splitlines()
        require(not {PROJECT+'_data',PROJECT+'_core'}.intersection(volumes), 'Existing Docker volumes found. Restore stopped.')
    prefix = table_prefix(dump)
    CONTENT.parent.mkdir(exist_ok=True, mode=0o700)
    with tempfile.TemporaryDirectory(dir=CONTENT.parent) as tmp:
        staging = Path(tmp)/'content'
        extract(files, staging)
        if check:
            print('Backup structure checked. No data imported.')
            return
        # ZIP extraction runs as the host user. WordPress must also be able to write uploads.
        configure(prefix)
        staging.rename(CONTENT)
    restore(dump, prefix)


if __name__ == '__main__':
    try:
        main()
    except (OSError, ValueError, subprocess.CalledProcessError, zipfile.BadZipFile, EOFError) as error:
        sys.exit(f'Setup stopped: {error}')
