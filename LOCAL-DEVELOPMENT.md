# Local WordPress development for PSCORE

Use this workflow for any PSCORE WordPress site. The repository supplies code. An authorized UpdraftPlus backup supplies the database, pages, settings, installed plugins, themes and media for one site at one point in time. A development site reflects that snapshot until you apply newer code or migrations.

## EDU quick start

For **edu.pscore.org**, use the checked-in [EDU setup](EDU/local/README.md) with Docker Compose v2 and Python 3.9 or newer. Clone this repository, start Docker and put one trusted full UpdraftPlus export in `EDU/local/backups/`. Keep the original filenames for the database, plugins, themes, uploads and all split parts. Include the others archive for translations. Keep private backups out of Git.

From the repository root, run:

```sh
python3 EDU/local/setup.py
```

Open [EDU](http://localhost:8081/) and [Mailpit](http://localhost:8026/). On subsequent starts use `docker compose -f EDU/local/compose.yaml up -d`. The script protects existing content and Docker volumes. The source directories are mounted directly. You can skip to [email testing](#5-test-edu-registration-email-with-mailpit).

Sections 1–4 describe a separate manual sandbox for other PSCORE sites.

## 1. Prepare a private workspace

Install Git and Docker with Compose v2. Obtain the approved backup set for the intended site and its WordPress, PHP and database versions. Prefer a sanitized copy with test accounts. Keep archives, personal data, database volumes and credentials outside Git and shared folders. Use a separate directory, Compose project, port and passwords for each site.

Run these commands in a new workspace. If you have cloned the repository already, use your existing checkout instead.

```sh
git clone https://github.com/priska96/pscore.git
# Install Python 3 and Gitleaks 8.30+ first (macOS: brew install gitleaks).
git -C pscore config --local core.hooksPath .githooks
mkdir pscore-sandbox
cd pscore-sandbox
mkdir guards
(umask 077
printf 'DB_PASSWORD=%s\nDB_ROOT_PASSWORD=%s\n' "$(openssl rand -hex 32)" "$(openssl rand -hex 32)" > .env)
```

**Secret checks.** Enable the hooks in each clone after reviewing `.githooks/`. For an existing checkout run `git config --local core.hooksPath .githooks` from its root. Check for existing custom hooks first. Run `.githooks/pre-commit` to check staged changes manually. The push hook checks outgoing commits, including intermediate versions. A new remote branch scans its entire reachable history. Both checks run locally and block on scanner errors. They cannot guarantee detection or protect pushes from other clones without hooks.

If blocked, unstage private files with `git restore --staged -- path/to/file`. Move credentials to private configuration and stage the corrected code. Remove secrets from earlier outgoing commits before pushing. Revoke exposed credentials at the provider. Keep ZIP archives, backups and recovery codes outside the repository.

Generate these passwords **once**, before starting an empty database. Replacing the file later does not change credentials in an initialized database.

## 2. Install WordPress in Docker

Save the following as `compose.yaml` in the sandbox. These are example images for a single site. Match the source versions where possible and pin tested tags when sharing a setup. Change the example port in both places if needed.

```yaml
x-wp: &wp
  WORDPRESS_DB_HOST: db:3306
  WORDPRESS_DB_NAME: pscore_dev
  WORDPRESS_DB_USER: pscore_dev
  WORDPRESS_DB_PASSWORD: ${DB_PASSWORD:?Create .env first}
  WORDPRESS_CONFIG_EXTRA: |
    define('WP_ENVIRONMENT_TYPE', 'local');
    define('WP_HOME', 'http://localhost:8090');
    define('WP_SITEURL', WP_HOME);
    define('DISABLE_WP_CRON', true);
    define('WP_HTTP_BLOCK_EXTERNAL', true);
    define('WPMU_PLUGIN_DIR', '/opt/pscore-guards');

services:
  db:
    image: mariadb:11.4
    environment:
      MARIADB_DATABASE: pscore_dev
      MARIADB_USER: pscore_dev
      MARIADB_PASSWORD: ${DB_PASSWORD:?Create .env first}
      MARIADB_ROOT_PASSWORD: ${DB_ROOT_PASSWORD:?Create .env first}
    volumes:
      - database:/var/lib/mysql
  wordpress:
    image: wordpress:php8.4-apache
    depends_on: [db]
    ports: ["127.0.0.1:8090:80"]
    environment: *wp
    volumes: &files
      - site:/var/www/html
      - ./guards:/opt/pscore-guards:ro
  cli:
    image: wordpress:cli
    profiles: [tools]
    user: "33:33"
    environment: *wp
    volumes: *files
volumes:
  database:
  site:
```

Save this as `guards/local.php` so restoring ordinary plugins cannot overwrite the mail guard.

```php
<?php
defined('ABSPATH') || exit;
add_filter('pre_wp_mail', '__return_true', PHP_INT_MAX);
```

```sh
chmod 755 guards
chmod 644 guards/local.php
docker compose config --quiet
docker compose pull wordpress db cli
docker compose up -d
docker compose ps
```

Open [local WordPress](http://localhost:8090/) and finish installation with a unique local admin account. If MariaDB is still starting, wait and reload. Install UpdraftPlus by uploading its trusted ZIP under **Plugins → Add New → Upload Plugin**. External downloads from WordPress are blocked in this example.

### Protect the local configuration before importing anything

- Keep the Docker-generated `wp-config.php`. Never copy the live file or restore it over the local one. Confirm the database host is the Compose service **db**, and the database name, user and password match the local service. Never reuse a production password, authentication key or salt. Generate independent WordPress keys and salts for every installation.
- If reviewing a copied configuration, replace all database credentials, authentication keys, salts, API tokens, SMTP credentials and other secrets **before running WordPress**. Remove production paths, domain redirects and cache endpoints. Keep local secrets out of commits, logs and screenshots. Rotate any exposed live credentials at their source.
- Verify the guard with `docker compose run --rm cli plugin list --status=must-use`. This example loads the local guard directory instead of restored must-use plugins. Review any required site-specific must-use code before enabling it locally.
- The mail guard intercepts WordPress mail. It reports success without delivery. Cron and WordPress HTTP restrictions do not stop direct network connections or browser scripts. Before restoring, isolate outbound traffic with your development environment’s firewall or network controls. Keep production payment gateways, webhooks, marketing, analytics, external storage, scheduled backups and SMTP disconnected. Replace restored integration settings with test credentials before allowing connections.

## 3. Restore one UpdraftPlus backup set

1. Check the backup date and domain. Gather the database, themes, plugins, uploads and other required files, including every numbered archive part. Review additional files and drop-ins for production cache or service configuration. Keep the original archives untouched.
2. In the **local** dashboard open **Settings → UpdraftPlus Backups → Backup / Restore**. Upload the existing backup files. For large files, copy the archive files directly into the local backup directory and rescan the local folder. For example, run `docker compose cp ./backups/. wordpress:/var/www/html/wp-content/updraft/` after putting the archive set in a private sandbox folder named `backups`. Confirm the files are readable by WordPress.
3. Select the matching set and choose **Restore**. Restore the database and required content components. Preserve local WordPress core and configuration. Use the migration URL replacement option if offered, with the original site URL as source and `http://localhost:8090` as target. Review the restore log.
4. Check the restored table prefix against the local configuration. If necessary set `WORDPRESS_TABLE_PREFIX` in the shared environment and recreate the containers with `docker compose up -d`. Check the actual tables before proceeding if WordPress offers a second installation.
5. Restoring the database replaces the initial local accounts. Use an authorized test administrator from the backup or create a local-only administrator using `docker compose run --rm cli user create devadmin devadmin@example.invalid --role=administrator --prompt=user_pass`. Check any membership approval requirement. Never reset a live password for this purpose.

### Verify URLs and permalinks

The local URL constants can mask old URLs in the database. If URLs remain, use WP-CLI with serialized-data support. Replace the example source with the exact original origin for this backup. Review the dry run before applying it. Preserve intentional links to other PSCORE sites.

```sh
docker compose run --rm cli search-replace 'https://edu.pscore.org' 'http://localhost:8090' --all-tables-with-prefix --skip-columns=guid --precise --dry-run
docker compose run --rm cli search-replace 'https://edu.pscore.org' 'http://localhost:8090' --all-tables-with-prefix --skip-columns=guid --precise
```

Repeat the dry run to verify. Check Polylang domains, redirects, media, menus and page-builder caches. Save **Settings → Permalinks** and clear local caches. Test both languages and sign-in. An older Avada backup still contains Avada content. Restoring it does not convert pages to Gutenberg.

## 4. Develop a plugin from the checkout

Compare the restored plugin with the checkout. Back up the restored version and note any site-only changes. Mount only the matching plugin folder **after the restore**. This keeps the backup from overwriting your checkout. For example, add this entry to the shared `&files` volume list under `wordpress` for the EDU matching plugin.

```yaml
      - ../pscore/EDU/cosmosfarm-pscore:/var/www/html/wp-content/plugins/cosmosfarm-pscore:ro
```

Use the exact installed folder or file name. For example, use `../pscore/pscore-donation` for a site using that plugin. A standalone PHP plugin needs a file-to-file mount. Avoid mounting the repository root or replacing the entire restored plugins directory. The read-only mount lets your editor change the checkout while preventing WordPress updates from writing back to Git.

```sh
docker compose up -d
docker compose run --rm cli plugin list
docker compose exec wordpress php -l wp-content/plugins/cosmosfarm-pscore/matching.php
docker compose logs --tail=50 wordpress
```

Confirm the expected plugin is active. Edit on a branch, reload and test with synthetic users. For EDU, check the [matching workflow and acceptance tests](EDU/cosmosfarm-pscore/MATCHING.md). Review `git status` and the staged diff. Deploy reviewed code through the site's release process. Keep local databases, credentials, test accounts and configuration on your machine.

Use `docker compose stop` to pause and `docker compose up -d` to resume. Removing volumes discards the restored site. Retire private backup copies and test data under PSCORE’s retention rules.

## 5. Test EDU registration email with Mailpit

The example sandbox above uses port 8090 and discards mail through its mail guard. The following test applies to the EDU setup with Mailpit enabled. A successful mail call in the default sandbox produces no inbox message. Keep the guard in place until an isolated SMTP capture service is configured.

On the configured EDU development site, open [WordPress](http://localhost:8081/) and [Mailpit](http://localhost:8026/). Confirm the local mail override sends only to Mailpit on port 1025 with forwarding disabled. The EDU Compose file mounts the local mail override automatically. A manually restored copy needs its own configuration. Never upload the local override to production.

1. Register a fictional applicant with a unique address ending in `@example.test`. With moderation and administrator notifications enabled, expect an applicant receipt and an administrator notification.
2. In **Users → All Users**, choose **Activate** for that test account. Look for a third message confirming approval. Repeat with a second account in the other language. Both the receipt and approval email should follow the registration language, even if the administrator uses a different language. Check the sign-in link and remove the test accounts.
3. The EDU test setup rewrites all recipients to **it@pscore.org** inside Mailpit. Identify messages by subject. This test cannot verify actual recipient routing, inbox delivery or spam filtering.

## References

[WordPress Docker image](https://hub.docker.com/_/wordpress) · [Compose networking](https://docs.docker.com/compose/how-tos/networking/) · [WordPress configuration](https://developer.wordpress.org/advanced-administration/wordpress/wp-config/) · [UpdraftPlus backup and migration](https://wordpress.org/plugins/updraftplus/) · [WP-CLI search-replace](https://developer.wordpress.org/cli/commands/search-replace/)
