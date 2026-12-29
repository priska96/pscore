# EDU local WordPress

## First installation

Install Python 3.9+ and Docker with Compose v2. Start Docker. Use a trusted, preferably sanitized UpdraftPlus export of the current EDU single site. Run the following from the repository root.

1. Put **one complete backup set** in `EDU/local/backups/`. Keep the original filenames. Include the database, plugins, themes and uploads, including all numbered parts. The theme archive must contain Twenty Twenty-Four. The optional others archive supplies language files.
2. Run this single command.

```sh
python3 EDU/local/setup.py
```

The script generates local passwords in `.env`, starts MariaDB, Mailpit, WordPress and nginx, imports the database, rewrites URLs with WP-CLI and activates the EDU theme. Use an authorized test account from the restored database. The script creates no administrator account.

Run `python3 EDU/local/setup.py --check` for a file-only check. This extracts to temporary storage. It cannot detect a missing last part, so compare the files with the backup list in UpdraftPlus. Encrypted dumps, multisite and incremental backups are outside this workflow. Use a full backup with a plain or gzip-compressed SQL dump.

The restore reads plugins, themes, uploads and languages only. It skips production configuration, must-use plugins, cache files outside uploads and WordPress drop-ins. The repository supplies the EDU theme, seven maintained plugins and local overrides. Review restored integrations and use fictional data when testing address searches, which can contact OpenStreetMap.

If the script detects existing content or Docker volumes it stops before importing. A failed installation can leave partial files and volumes. Inspect those and confirm they belong to the failed restore before removing anything. Never delete an existing development site to retry a test.

## Daily use

From `EDU/local/`, start the existing installation without reimporting the backup.

```sh
docker compose up -d
docker compose ps
docker compose stop
```

Open [EDU](http://localhost:8081/), [English EDU](http://localhost:8081/en/), [WordPress admin](http://localhost:8081/wp-admin/) or [Mailpit](http://localhost:8026/). The web proxy publishes only on loopback. Its internal geocoding listener uses port 8080 inside Docker.

## What to keep

- Keep the Compose project name `edu-blocks`. The MariaDB database uses `edu-blocks_data` and WordPress core uses `edu-blocks_core`. Avoid `down -v` when retaining data.
- Keep `.env` private. It supplies the existing database passwords. Never commit credentials, restored member data or email.
- `private/new/` contains local WordPress content, uploads, third-party plugins, languages, the Twenty Twenty-Four parent theme. Compose mounts `local-mailpit.php` as `mu-plugins/local.php`.
- The child theme and seven maintained plugins are mounted read-only directly from their source directories one level above this folder. Edit those files in the checkout. An empty mount point under `private/new/` is expected. No copying or container rebuild is needed for ordinary PHP edits.
- Keep `site.conf`, `geocoding.conf` and `local-geocoding.php`. Keep local configuration and tests off the live server.

## Mail testing

Follow the [repository development guide](../../LOCAL-DEVELOPMENT.md#5-test-edu-registration-email-with-mailpit) for registration and approval tests. Check mail isolation before registering anyone. In this setup, the local override routes WordPress messages to Mailpit at `mailpit:1025` and rewrites the recipient to `it@pscore.org`. Keep SMTP forwarding disabled.

## Checks

Tests are mounted read-only at `/tests`. Run them only on this isolated development copy. The profile fixtures suppress mail and roll back database writes. Use synthetic profiles for testing. The shared matching plugin requires normal listing consent and ignores the former preview identifiers.

```sh
docker compose exec -T web php /tests/test-directory-filters.php
docker compose exec -T web php /tests/test-registration.php
docker compose exec -T web php /tests/test-profiles.php
docker compose exec -T web php /tests/test-pairing.php
docker compose exec -T web php /tests/admin-check.php
docker compose exec -T web php /tests/matching-check.php en_US
docker compose exec -T web php /tests/matching-check.php ko_KR
docker compose exec -T web php /tests/test-map.php 1 en
docker compose exec -T web php /tests/test-map.php 6 ko
```

For map checks, use 1 for teachers or 6 for students and either `ko` or `en`. Board 1 also supports `open` and `closed` to test subject availability. Check the printed result for each map test.
