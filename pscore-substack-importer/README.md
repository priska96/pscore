# PSCORE Substack Importer

Imports articles from `https://pscore.substack.com/feed` into WordPress.

## Installation

1. Upload the `pscore-substack-importer` directory to `wp-content/plugins/`.
2. Activate **PSCORE Substack Importer** in WordPress.
3. Open **Tools → Substack Importer**.
4. Select the author, publication status, and automatic import frequency.
5. Review the articles shown under **Available Substack articles**.
6. Use **Preview** to inspect an article without saving it in WordPress.
7. Select the articles you want and click **Import selected articles**.

## Behaviour

- New articles are drafts by default.
- Automatic import is disabled by default so articles can be reviewed first.
- An optional WP-Cron schedule can import new articles hourly, twice daily, or daily without manual approval.
- Regular articles use the default WordPress post type `post`.
- If the Substack title contains the word `newsletter` (case-insensitive), the article uses the registered `newsletter` post type.
- If the `newsletter` post type is unavailable, the importer safely falls back to `post`.
- The title, full article content, excerpt, original publication date, source URL, and featured image are imported.
- Imported articles are assigned to English when Polylang is active.
- Existing imported articles are skipped and never overwritten.
- Opening the importer or an article preview does not create database posts.
- Manual imports only save the explicitly selected articles.
- If automatic import is enabled, scheduled runs import all new feed articles without waiting for approval.
- The RSS feed normally contains only the most recent Substack articles.

If WP-Cron is disabled, make sure an external service continues to request `wp-cron.php` regularly.

