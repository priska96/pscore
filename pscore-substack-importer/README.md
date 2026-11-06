# PSCORE Substack Importer

Imports articles from `https://pscore.substack.com/feed` into WordPress.

## Installation

1. Upload the `pscore-substack-importer` directory to `wp-content/plugins/`.
2. Activate **PSCORE Substack Importer** in WordPress.
3. Open **Tools → Substack Importer**.
4. Confirm or change the Substack RSS feed URL. The default is `https://pscore.substack.com/feed`.
5. Select the author, publication status, and automatic import frequency.
6. Review the articles shown under **Available Substack articles**.
7. Use **Preview** to inspect an article without saving it in WordPress.
8. Select the articles you want and click **Import selected articles**.

## Behaviour

- New articles are drafts by default.
- Automatic import is disabled by default so articles can be reviewed first.
- An optional WP-Cron schedule can import new articles hourly, twice daily, or daily without manual approval.
- Regular articles use the default WordPress post type `post`.
- If the Substack title contains the word `newsletter` (case-insensitive), the article uses the registered `newsletter` post type.
- If the `newsletter` post type is unavailable, the importer safely falls back to `post`.
- The Substack subtitle is inserted as an H3 directly below the WordPress post title.
- The title, full article content, excerpt, original publication date, source URL, and featured image are imported.
- The first image in the article content is used as the featured image; the feed enclosure is only a fallback.
- Imported content is converted to editable Gutenberg core blocks instead of being stored as one HTML block.
- Paragraphs, headings, lists, quotes, separators, tables, links, and images use their corresponding core block markup.
- Images in the imported article content are centered.
- Substack callout blocks become centered italic paragraph blocks.
- Image-source or photo-credit text immediately following an image becomes that image block's caption.
- No “Originally published on Substack” notice is appended to the article content.
- Imported articles are assigned to English when Polylang is active.
- Existing imported articles are skipped and never overwritten.
- Opening the importer or an article preview does not create database posts.
- Manual imports only save the explicitly selected articles.
- If automatic import is enabled, scheduled runs import all new feed articles without waiting for approval.
- The RSS feed normally contains only the most recent Substack articles.

If WP-Cron is disabled, make sure an external service continues to request `wp-cron.php` regularly.

## Tests

The standalone Gutenberg conversion test is stored in `tests/test-substack-blocks.php`.
Run it from the plugin directory with PHP 8.1 or newer:

```bash
php tests/test-substack-blocks.php
```

