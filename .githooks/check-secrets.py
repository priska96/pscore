"""Check staged changes or outgoing history without printing source or secrets."""
import json
import os
from pathlib import Path
import re
import shutil
import subprocess
import sys
import tempfile

PRIVATE = re.compile(
    r"^(?:\.env(?!\.(?:example|sample)$)(?:\..*)?|wp-config\.php|debug\.log|"
    r".*recovery.*code.*|backup_.*-db.*|.*\.(?:key|p12|pfx|sql(?:\.gz)?|zip))$",
    re.I,
)


def scan(revision=None):
    paths = ["--name-only", "--no-renames", "--diff-filter=AMT", "-z"]
    if revision:
        git = ["log", "--format=", "-m", *paths, revision, "--"]
        options = ["--log-opts=-m " + revision]
    else:
        git = ["diff", "--cached", *paths]
        options = ["--pre-commit", "--staged"]
    names = subprocess.check_output(["git", *git]).split(b"\0")
    blocked = {os.fsdecode(n) for n in names if PRIVATE.fullmatch(os.path.basename(os.fsdecode(n)))}
    for name in sorted(blocked):
        print(f"Private file or archive blocked: {name!r}", file=sys.stderr)
    scanner = shutil.which("gitleaks", path=os.environ.get("PATH", "") + ":/opt/homebrew/bin:/usr/local/bin")
    if not scanner:
        sys.exit("Install Gitleaks 8.30+ before committing or pushing (brew install gitleaks).")
    with tempfile.TemporaryDirectory() as tmp:
        report = Path(tmp) / "results.json"
        result = subprocess.run([scanner, "git", "--config=.gitleaks.toml", "--redact=100",
                                 "--no-banner", "--exit-code=42", "--report-path", str(report),
                                 *options], capture_output=True)
        if result.returncode == 42:
            for hit in json.loads(report.read_text()):
                print(f"{hit['File']!r}:{hit['StartLine']} {hit['RuleID']} {hit['Commit'][:10]}", file=sys.stderr)
            sys.exit("Secret detected. Remove it from the index and any outgoing commits.")
        if result.returncode:
            sys.exit("Gitleaks scan failed. Check installation, configuration and Git history.")
    if blocked:
        sys.exit("Keep private files and archives outside Git.")


if sys.argv[1] == "staged":
    scan()
else:
    for line in sys.stdin:
        _, tip, _, base = line.split()
        if tip.strip("0"):
            scan(base + ".." + tip if base.strip("0") else tip)
