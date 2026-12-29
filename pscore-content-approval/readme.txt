=== PSCORE Content Approval ===
Contributors: pscore
Tags: workflow, approval, moderation, elementor, polylang
Requires at least: 6.2
Requires PHP: 7.4
Stable tag: 1.4.0
License: GPLv2 or later

== Description ==

Requires administrator approval before selected WordPress roles can publish or update selected post types. Existing published content remains unchanged while a request is pending.

Features:

* Works with classic editor, Gutenberg, and Elementor (3.x and 4.x, including Editor V2 Top Bar).
* Opens an approval modal requiring a change reason before publishing or updating.
* Stores core fields, metadata, featured images, Elementor data, custom fields, and taxonomy/language assignments.
* Provides an administrator dashboard with menu/tab counters, Polylang language display, line-by-line diffs, and in-memory Elementor/page preview.
* Sends request, approval, and rejection emails.
* Supports public custom post types through the settings page.
* Administrators bypass approval and can publish directly.

== Installation ==

1. Upload the `pscore-content-approval` folder to `/wp-content/plugins/`.
2. Activate "PSCORE Content Approval".
3. Open `Content Approvals > Settings`.
4. Select the content types and roles that require approval, then verify notification email addresses.

== Important ==

Approval is enforced on the server. Changes submitted without a reason or without approval are not written to the live post. As with all workflow plugins, test the approval and rejection process on a staging site before enabling it on production, especially with third-party custom post type editors.

== Changelog ==

= 1.4.0 =
* Restricted the `Content Approvals` dashboard menu, list/detail pages, and preview endpoint exclusively to administrators (`manage_options`).
* Removed the admin-dashboard link from editor notification emails (now links to the target page when available).
* Added permanent database deletion (`wp_delete_post(..., true)`) for `Approved` and `Rejected` requests only, with single-row `Delete` buttons, detail-page delete button, and bulk checkbox deletion (`Bulk actions > Delete permanently`).
* Pending requests are strictly protected against deletion both in the UI and server-side.

= 1.3.0 =
* Technical diff now collapses unchanged lines Git-style, showing 10 context lines before and after each change.
* Added inline expand/collapse controls (`Show X unchanged lines`, `↑ +10`, `↓ +10`, `Hide unchanged lines`) and a global `Expand all / Collapse unchanged` button.
* Added sticky jump navigation (`↑ Prev change` / `↓ Next change`, plus `n`/`p` or `j`/`k` shortcuts) with change counter and hunk focus highlighting.

= 1.2.1 =
* Fixed fatal error in `current` preview rendering by unserializing snapshot metadata via `maybe_unserialize()`.
* Added `try/catch` error handling in preview rendering and prevented `compare.js` from reporting false `added` counts on render errors.

= 1.2.0 =
* Added side-by-side visual comparison as the default Review view (`Current version` vs `Proposed version`) rendered in memory with zero database writes.
* Added automatic visual change highlighting inside both rendered Elementor/Gutenberg/Classic pages (added, removed, changed, word-level red/green highlights, changed images, links, and background images).
* Added synchronized scrolling, `Prev/Next change` navigation, highlight toggle, and Desktop/Tablet/Mobile viewport switcher.
* Added a human-readable change summary (including featured image before/after thumbnails) and moved raw JSON/database diffs into a separate `Technical diff` tab.
* Blocked metadata/cache writes during preview rendering and bypassed `_elementor_element_cache` so Elementor renders fresh snapshots.

= 1.1.0 =
* Fixed Elementor 3.24+ / 4.x Top Bar publishing interception via `$e.hooks` and capture-phase click detection.
* Replaced `window.prompt()` with an accessible approval modal dialog and loaded plugin CSS inside the Elementor editor.
* Fixed Elementor AJAX saves silently discarding changes when no reason is provided; server now returns a clear error instead.
* Fixed `FormData` and `fetch()` reason forwarding and added `X-PSCORE-Approval-Reason` / `X-PSCORE-Approval-Submitted` headers with live editor toast confirmation.
* Fixed `wp_slash()` round-tripping for `_elementor_data` JSON and core fields to prevent data corruption on approve.
* Filtered out Elementor autosaves and volatile cache metadata keys (`_elementor_css`, `_elementor_element_cache`, etc.).
* Removed dead `elementor/db/before_save` hook binding and added draft-to-publish interception in Elementor.
* Added in-memory frontend Elementor/page preview, menu/tab counters, pagination, Polylang language column, and line-level meta/HTML diffs.
