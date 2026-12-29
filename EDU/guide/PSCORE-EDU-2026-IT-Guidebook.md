# PSCORE EDU Website 2026

## IT Interns · Development and Maintenance

**Audience:** IT interns and website administrators  
**Access:** [EDU WordPress admin](https://edu.pscore.org/wp-admin/) and the EDU FTP account  
**Document version:** 2.3 — 29 December 2026

---

## 1. Executive summary

Start in **WordPress admin** for pages, menus, forms, boards and tutoring matches. Use FTP for file checks and approved repairs. New interns can start with the first-day checklist in Appendix C.

The 2026 EDU design uses Gutenberg and the PSCORE EDU theme. If the menus differ from this guide, check the active theme and plugins before making changes.

### What needed repair

- Ordinary page layout was encoded as Fusion Builder shortcodes instead of editable WordPress blocks.
- Content, layout, and visual effects were mixed together in the same page source.
- Responsive layouts, especially search results, KBoard editors, comments, forms, and menus, required theme-specific workarounds.
- Older KBoard and Cosmosfarm releases needed compatibility fixes for PHP 8.4.
- Some functionality depended on Korean hard-coded admin text or outdated JavaScript/CSS loading.
- The old English tutoring form could show the Korean Contact Form 7 form.
- The KBoard Summernote toolbar could appear broken because its stylesheet was registered but not queued at the correct time.
- KBoard comment input and submit controls did not align consistently on desktop and mobile.
- Modifying one theme could affect components that should have been owned by the plugins.
- Country names had spelling and capitalization errors. The shared English and Korean country list now uses **Norway** instead of “Nor way” and **Netherlands** instead of “netherlands”. Check older saved preferences separately when testing country filters.

### Why matching needed repair

The old map ranked listings by distance from its centre. Staff had to compare student and teacher profiles manually. The old management maps pointed to empty boards 10 and 11. The new setup retires those views and uses Profile Management for staff and public boards 1 and 6 for search. The registration sync had no active caller, so a new account alone did not create a listing.

Staff recorded pairs separately. The duplicate check was disabled, and publishing a match did not remove the participants from the public map. Its filter could also miss multiple completed listings.

**The new Match planner** checks compatibility before assigning people, creates editable drafts on request and uses published matches to filter the public map. Staff still verify availability and publish each pair. Section 11 explains the algorithm. For daily operations use the EDU Interns guide.

### What changed in the 2026 migration

- 48 Fusion-based pages were converted from the December 2026 live baseline.
- At migration, 49 of 56 published pages contained Gutenberg blocks.
- No published page in that snapshot contained a remaining `[fusion_...]` shortcode.
- The migration removed Avada, Fusion Builder, Fusion Core and `cosmosfarm-share-buttons` from the live server. PSCORE Share Buttons (`pscore-share-buttons`) now handles sharing.
- KBoard, member forms, and Contact Form 7 remain Shortcodes because the shortcode represents a complete functional component.
- The three EDU blocks handle section menus, multilingual contact details and dialogs.
- PSCORE updated KBoard and Cosmosfarm for PHP 8.4 and WordPress 7.x.
- The CSV plugin folder and main PHP file now use the correct spelling `migration`. The menu remains **Users → CSV management**.
- Admin labels follow the profile language. Stored content keeps its original language.

> **Working on the live site** — Preview page edits before publishing. Saving shared menus, forms or template parts can affect many pages at once.

---

## 2. Old and new: what changed

| Area | Old Avada/Fusion site | EDU 2026 site |
|---|---|---|
| Page editor | Fusion Builder and nested shortcodes | Native Gutenberg blocks |
| Normal layout | Builder containers, rows, columns | Core Group, Columns, Image, Heading, Paragraph, Buttons |
| Complex components | Mixed into page/builder markup | Standard Shortcode blocks |
| Homepage components | Fusion sections and custom fragments | Reusable EDU patterns |
| Header/footer | Theme PHP and Avada settings | Editable Gutenberg template parts |
| Section navigation | Repeated/duplicated configuration | EDU section-menu block using registered menu locations |
| Mobile layout | Theme-specific overrides and overflow issues | Container-aware responsive CSS in the correct theme/plugin owner |
| KBoard editor | Broken Summernote toolbar on some pages | Summernote CSS queued by KBoard; skin CSS owns editor layout |
| KBoard comments | Misaligned textarea and submit button | Aligned responsive form in the KBoard Comments skin |
| English application form | Could load Korean CF7 form | English page uses form 4730; Korean page uses form 136 |
| Plugin administration | Mixed Korean hard-coded labels | English output when the admin/site locale is English |
| Plugin ownership | Cosmosfarm/vendor branding and legacy versions | “Priska by PSCORE (orig. Cosmosfarm)” and GitHub links |
| Matching | Separate records and inconsistent map availability | Match planner, editable drafts and active-match filtering |
| Future maintenance | Vendor/theme lock-in | Editable blocks and PSCORE-maintained plugins |

### Old and new homepage

![Old homepage on the Avada reference site](assets/01-old-homepage-avada.png)

![New Korean homepage](assets/02-new-homepage-korean.png)

The visual hierarchy remains recognizable, but the structure is no longer dependent on Fusion Builder. The search component, card sections, community list, photos, and partner logos are independently editable or plugin-driven.

![New English homepage](assets/03-new-homepage-english.png)

### Responsive behavior on the English homepage

![Desktop · 1,440 × 760 px](assets/04-home-1440.png)

![Phone · 390 × 844 px](assets/04-home-390.png)

![Phone · 320 × 844 px](assets/04-home-320.png)

**What changes on a phone?**

- **Navigation.** The horizontal links collapse into a menu button beside the logo.
- **Headline.** The same text wraps from two lines at 390 px to four at 320 px.
- **Search.** Both tabs stay side by side. The address field narrows to keep the Search button in view.

**Layout check.** At all three widths, the English homepage fit the viewport without horizontal scrolling. The three cards below the search form share one row on desktop and stack vertically on phones.

---

## 3. System architecture

### Check the active theme

Open **Appearance → Themes**. Look for **Active** on PSCORE EDU. Keep Twenty Twenty-Four installed because PSCORE EDU inherits files from it. If another theme is active, check with the site administrator before switching.

### What is editable in Gutenberg

Use core blocks for:

- headings and paragraphs,
- images and image backgrounds,
- Groups and Columns,
- Buttons,
- Spacers,
- normal tables,
- reusable content layout.

### What remains a Shortcode block

Keep these as a standard **Shortcode** block:

- KBoard boards: `[kboard id="…"]`
- KBoard latest views: `[kboard_latestview id="…"]`
- Find Teacher / Find Student: KBoard search shortcode
- Cosmosfarm member login, account, registration, and profile forms
- WP-Members forms
- Contact Form 7 forms such as `[contact-form-7 id="4730" ...]`

Do not rebuild these interfaces with custom visual blocks. The plugin shortcode is the complete functional component.

### The three custom EDU blocks

Only these custom server-rendered blocks are intentionally retained:

1. **EDU section menu**
   - selects a registered menu location such as `community`, `apply`, `footer-menu`, or `membership`;
2. **EDU multilingual contact**
   - displays Korean and English footer contact text;
3. **EDU dialog**
   - provides the Sitemap or Login dialog.

If a normal Gutenberg block can do the job, prefer it over a custom EDU block.

---

## 4. Editing a normal page

### 4.1 Open the correct language page

Go to **Pages → All Pages**, then open the Korean or English page you intend to edit.

Polylang connects translations, but each language has its own content version. Do not edit the Korean page expecting the English page to change automatically.

### 4.2 Use List View

1. Open the page in the block editor.
2. Select **Document Overview / List View** in the top toolbar.
3. Choose the named group you want, such as:
   - Hero,
   - Community,
   - Section,
   - Row,
   - Column.

![Home page in the Gutenberg editor](assets/05-gutenberg-home-editor.png)

![List View showing named homepage groups](assets/06-gutenberg-list-view.png)

List View is safer than clicking through layered full-width blocks, especially when a section contains a background image, shortcode, tabs, or a group overlay.

### 4.3 Edit content without changing behavior

For a normal section:

1. Select the Heading, Paragraph, Image, or Button block.
2. Change only the content.
3. Use the right sidebar for alignment, spacing, colors, and image replacement.
4. Update button links in the Button block itself.
5. Preview desktop and mobile before saving.
6. Select **Update / Save**.

### 4.4 Replace an image

1. Select the Image block.
2. Choose **Replace**.
3. Upload a new image or select one from Media Library.
4. Add meaningful alternative text.
5. Preserve the image aspect ratio.
6. Preview on mobile.

---

## 5. EDU patterns

Patterns are reusable starting layouts. They reduce copy/paste work and keep spacing consistent.

### Opening the pattern library

1. Open a page in Gutenberg.
2. Click the **+ Block Inserter**.
3. Select **Patterns**.
4. Search for `EDU`.
5. Insert the language-specific pattern.

![The EDU pattern library](assets/08-edu-patterns.png)

### Available patterns

English:

- EDU Welcome
- EDU Search and cards
- EDU Community
- EDU Photos
- EDU Text and image

Korean:

- EDU KO Welcome
- EDU KO Search and cards
- EDU KO Community
- EDU KO Photos

### Pattern rules

- A pattern creates a copy. Later pattern changes do not automatically update inserted copies.
- Keep teacher/student tabs in **Teacher then Student** order.
- Do not remove the shortcode from the search panels.
- Review all links after insertion.
- Use patterns for layout; use normal blocks for text edits afterward.

---

## 6. Editing the header and footer

Header and footer are shared template parts, not ordinary pages.

Go to:

**Appearance → Editor → Patterns → Template Parts**

Open:

- **Header**
- **Footer**

### Header

The Header contains:

- top menu section block,
- logo,
- main navigation section block.

![Header template part in the Site Editor](assets/09-site-editor-header.png)

Edit:

- the logo through the Image block,
- menu content through **Appearance → Menus**,
- the section-menu block settings only when changing a menu location.

Do not replace the `EDU section menu` blocks with manually copied menu links unless the dynamic behavior is intentionally being removed.

### Footer

The Footer contains:

- footer menu,
- PSCORE logo,
- EDU multilingual contact block,
- Sitemap dialog,
- Login dialog.

![Footer template part in the Site Editor](assets/14-site-editor-footer.png)

Footer contact values can be edited:

- directly in the **EDU multilingual contact** block, or
- through **Appearance → Customize → EDU Footer** for the shared defaults.

Always check both languages.

---

## 7. Menus and navigation

Go to:

**Appearance → Menus**

The theme registers these locations:

- Top bar
- Main navigation and sitemap
- Footer
- About section
- Apply section
- Community section
- Membership section, logged out
- Membership section, logged in
- Terms section

![WordPress menu management](assets/10-menu-management.png)

Polylang provides translated menu variants. In general, maintain the existing Korean menu and its English translation rather than adding new Korean/English theme locations.

### Menu editing procedure

1. Select the menu.
2. Add, remove, or reorder items.
3. Confirm the correct theme location.
4. Save.
5. Switch the site language and test again.

The hidden **PSCORE Member Management Header Menu** location belongs to the Members plugin. It is not used by the EDU template and should normally remain hidden from the editor workflow.

---

## 8. KBoard: what it is and how to maintain it

KBoard is the data and interface layer for:

- notices,
- bulletin/free boards,
- photos,
- successful tutoring examples,
- tutoring reviews,
- lesson/activity boards,
- teacher/student records used by search.

KBoard content is not normal WordPress post/page content. Do not try to edit KBoard records through the Gutenberg page wrapper.

### Page wrapper versus board content

For a page such as Notice:

- The WordPress **page** contains the title, section menu, and KBoard shortcode.
- KBoard stores the actual records.
- Edit an individual record through the KBoard editor or through KBoard admin.

![KBoard → Forum List. Find a Student and Find a Teacher share the first-real-estate skin.](assets/11-kboard-board-management.png)

For tutoring, use **Users** for accounts and **Matching Management → Profile Management** for listings. The steps below apply to ordinary posts such as notices.

### Creating or editing KBoard records

Frontend workflow:

1. Open the board page.
2. Use the KBoard button to create or edit a record.
3. Fill title, options, content, attachments, and supported fields.
4. Save with the KBoard control.

Administrator workflow:

1. Open **KBoard** in the WordPress admin.
2. Select **All Documents**, **Forum List**, or the named board.
3. Open the record.
4. Modify fields and save.

![Notice detail. Use List to return to the board or Edit to change this notice.](assets/16-kboard-document.png)

### Check a saved notice

Open the notice from the public list in a signed-out window. Check the title, links and attachments on both a phone and a desktop. The editing controls shown above are for authorized users.

If the navigation is English but the notice is Korean, check the original post. Changing the interface language does not translate the text an author wrote.

### Important KBoard settings

Use **KBoard → Forum List** to configure:

- board name,
- skin,
- page URL,
- permission settings,
- comment use,
- post editor,
- fields,
- categories,
- notifications,
- points,
- advanced settings.

The PSCORE site uses custom KBoard skins, including:

- `pscore-notice`
- `pscore-class`
- `pscore-gallery`
- `first-real-estate`
- `default-pscore-comment`

Shared editor styles live in `kboard/template/css/pscore-editor.css`. The Lesson editor translates field labels in `skin/pscore-class/editor.php`. Check **KBoard → Dashboard → Custom CSS** for older overrides that hide labels or insert English text. Back up the field and remove only confirmed duplicates.

Do not move KBoard CSS fixes into the EDU theme. KBoard editor, skin, and comment behavior belongs in the KBoard/KBoard-Comments plugin files.

### KBoard editor and comments modernization

The maintained KBoard plugin now:

- queues the Summernote stylesheet before printing it,
- uses file modification time for skin CSS cache busting,
- supports responsive editor rows and full-width mobile controls,
- uses container queries for narrow board areas,
- aligns comment text and submit controls at equal height.

When a KBoard screen looks old:

1. hard-refresh the browser,
2. verify the board and skin under **KBoard → Forum List**,
3. check the page in a private browser window,
4. ask the site administrator to clear any remaining cache if needed.

---

## 9. Teacher/student search

The homepage and both directories use the KBoard `first-real-estate` skin. A person can have up to four **Preferred Area** entries and several markers, but appears once in the results.

![Find a Student. The red +1 in Area reveals one more matching location. IDs and usernames are examples.](assets/20-find-student-english.png)

### How the Area column works

1. `directory-filters.php` resolves preferred areas. If none resolve, it tries the saved public board location. No second address is required.
2. The area and radius filters narrow the list. The closest matching area to the search centre appears first. This order can differ from the profile order.
3. `list1.php` removes duplicate area labels. The red count shows how many more distinct areas match. `list.js` and `style.css` handle the same tooltip for subjects and areas.

**Test both languages.** Use a profile with three distinct areas. With all three in range, check **+2**. Filter to one district containing only one of them. The row should remain without a badge. Reset and test hover, tap, Enter and Escape.

Edit surrounding headings and explanatory text in Gutenberg. Do not rewrite the search shortcode into raw HTML.

The search tabs must remain:

1. Find a Teacher
2. Find a Student

For Korean:

1. 선생님 찾기
2. 학생 찾기

Responsive fixes include:

- address fields that use available width,
- no blue vertical border on compact results,
- action columns narrower than description columns,
- mobile rows that wrap without horizontal page overflow.

---

## 10. Contact Form 7 and the tutoring application

Contact Form 7 owns form fields, validation, and submissions.

The Shortcode block on each page selects the form. Edit surrounding text in Gutenberg.

### Application routing

- Korean page **134** embeds form **136**.
- English page **4726** embeds form **4730**.

![Contact Form 7 form inventory](assets/12-contact-form-7-forms.png)

### Editing the form

1. Go to **Contact → Contact Forms**.
2. Open the correct language form.
3. Change form markup, labels, validation, or mail settings.
4. Save.
5. Coordinate a test with the recipient before submitting.

![English tutoring application with sample details. The privacy link and submit button are at the bottom.](assets/17-english-cf7-form.png)

The English form:

- uses English labels and validation,
- pre-fills applicant ID and gender when available,
- converts Korean gender values to `Male` / `Female`,
- links to the English Privacy Policy,
- contains responsive mobile spacing and normal-weight labels.

### Check the privacy notice

The grey box belongs to the form. Keep a short explanation and a link to the full policy in the same language. Open both links as a signed-in applicant. Form templates and page text live in WordPress, so uploading theme files alone cannot update them.

### Common error

If the English page shows the Korean form, inspect the Shortcode block. It must point to the English form ID `4730`, not Korean form `136`.

The public KBoard skin resolves page 134 through Polylang, with language-specific fallback IDs. Keep the listing UID and CF7 field names intact. The form reads the full listing, so prefilled subjects may include existing placements.

Check **Mail → To** and **Mail (2)** separately for each language. The reviewed settings send to pscoreedu@pscore.org and pscore@pscore.org respectively. Verify live settings before testing. Submissions create no match, and publishing a match sends no CF7 email.

---

## 11. Members, registration, and matching

### 11.1 Member settings

Membership functionality is owned by:

- WP-Members,
- PSCORE Member Management,
- PSCORE Member Registration,
- PSCORE Teacher–Student Matching,
- PSCORE User CSV Import and Export,
- Advanced Custom Fields (ACF) for the matching editor.

Normal WordPress pages use shortcodes or existing member pages. Do not replace these with Gutenberg forms.

The maintained plugins use:

- locale-aware admin labels,
- English admin output under an English WordPress locale,
- Korean frontend text where Korean is the active page language.

### Where to edit

- membership registration fields: WP-Members / PSCORE Member Registration code and configured fields,
- Cosmosfarm member settings: **Member Registration → Settings**,
- registration terms under **Pages → User Agreement** (KO 288, EN 4708),
- full privacy text under **Pages → Privacy Policy** (KO 295, EN 4703),
- matching: **Matching Management**,
- role permissions: **User Role Editor**,
- menu behavior: **Appearance → Menus** plus dynamic member menu logic.

Do not update member plugins by installing an unreviewed upstream copy directly. They are PSCORE-maintained forks with compatibility and locale changes.

### 11.2 Prepare the directory

Create accounts under **Users → Add New User** and select the teacher or student role. Use **Matching Management → Profile Management** for tutoring details and visibility. Check the map on the public directory page.

| Directory | KBoard ID |
|---|---|
| Find a Teacher | 1 |
| Find a Student | 6 |

An account can exist without a public listing. Confirm participation individually. The Area column shows matching locations. The planner compares the pair’s preferred areas independently of the map view.

### Registration and sign-in

Use a private window to test the public experience. Compare the Korean and English pages on a phone and a desktop. The steps below describe the updated theme and registration plugin. Check which versions are deployed before investigating a difference.

![Guest confirmation while staff approval is required. Go to home returns the applicant to the same language.](assets/registration-received.png)

**After registration.** With moderation enabled, signed-out visitors see the check mark, approval message and one home button on pages 437 (KO) and 4666 (EN). This message describes the registration process. Anyone can open the URL, so verify the individual account under **Users**. Signed-in visitors see **My Page** and the home button. Keep the confirmation image and button blocks when editing these pages.

**Login.** Click the top menu link while signed out. The theme opens a dialog. Direct login links and restricted pages can open the separate sign-in page. A failed dialog submission should reopen it with one readable error. Test with empty fields. Check **Find ID** in both languages.

**Where to look.** The EDU theme handles menu links in `blocks.php` and `functions.php`, the dialog in `site.js` and error styling in `member.css`. PSCORE Member Registration adapts the confirmation blocks. The member plugin handles account recovery labels and login messages.

### Account approval and profile synchronization

**Registration.** PSCORE Member Registration supplies the Korean and English forms. WP-Members stores the account. With moderation and administrator notifications enabled, registration requests a message to the applicant and one to the configured administrator. Check the pending message on pages 437 and 4666. Under **Users**, approving one account triggers the standard approval email. A successful mail call does not establish delivery.

**Public listing consent.** Registration and **My Page** call `pscore_participation` in the registration plugin’s `template/layout.php` and `template/user-edit-layout.php`. Under **Tutoring availability**, the optional checkbox sets `_edu_public`. Saving a change records the time, actor and choice in `_edu_consent_change`. All profiles use the same visibility setting. Saving without a change leaves the last recorded choice intact.

**Visibility.** Check the teacher or student role, active status and participation separately from public consent. Review old accounts individually. Never bulk-activate members to populate a map.

| State | Expected behavior |
|---|---|
| Pending, paused or withdrawn | Excluded from new matches. Existing lessons require staff review. |
| Active and available, private | Manual selection only. |
| Active, available and consenting | A supported username, subjects, days, hours and public meeting area are required for publication. The planner reads the linked listing. |
| Account deleted | Check affected matches marked for review. |

**Where to debug.** In `cosmosfarm-pscore/`, inspect `profiles.php` for the account hooks and listing updates. The review screen is in `admin/profiles.php`. Check `_edu_participation`, `_edu_public`, `region_name1` to `region_name4` and `_edu_listing`. Area centers come from `data/korea-areas.json`. The directory uses all recognized areas. If none resolve, it falls back to the existing public board location.

**Profile checks.** Verify the public link and contact details after saving. Test edits, pausing, reactivation and consent withdrawal with synthetic accounts.

### Optional development copy

See [LOCAL-DEVELOPMENT.md in the PSCORE repository](https://github.com/priska96/pscore/blob/HEAD/LOCAL-DEVELOPMENT.md). Install WordPress in Docker, restore an approved UpdraftPlus backup, verify local URLs and mount the plugin checkout. Keep unique local database credentials and WordPress keys. Disable external delivery before restoring. Daily website work needs only WordPress and FTP access.

### 11.3 How the matching algorithm works

**Inputs.** In `cosmosfarm-pscore/matching.php`, `directory_profiles()` resolves each listing by stored login, falling back to its author. It checks account roles, skips unavailable profiles and subtracts reservations. A teacher can repeat a subject in another hour. A student keeps their other subjects open. An existing active pair must be edited together.

**Candidate screening.** In `class/Pairing.php`, `compare()` evaluates each remaining student–teacher combination before ranking it.

| Check | Result |
|---|---|
| Subjects | Require a named overlap. General English accepts a specialty. A request for TOEFL requires TOEFL. |
| Level | When the teacher specifies a level, retain subjects at that level if any qualify. Otherwise flag the pair for review. |
| Distance | Compare all Preferred Area combinations and use the shortest straight-line distance between centers. Exclude unresolved pairs and distances outside the radius (default 20 km). |
| Time | Intersect free weekly hours. Overnight windows roll into the next day. Missing days or negotiable hours without overlap require review. Rigid schedules without overlap fail. |
| Preferences | Test age and gender in both directions. An unmet or unverifiable stated preference requires review. |

**Ranking.** Only unflagged pairs enter automatic assignment. Cost starts with rounded metres. Add 250 for each day short of seven in the first shared daily pattern, 100 for each hour short of 24 in that pattern and 1,000 for each subject short of the 13 defined subjects. Each review flag adds 20,000 for sorting manual options. One additional shared subject therefore offsets 1 km when other factors are equal.

**Assignment.** `assign()` uses shortest augmenting paths to maximize pair count, then minimize total cost. Each person appears once per round. If Ana can study with Kim or Lee and Bo can only study with Kim, the planner can assign Ana to Lee so both students get a teacher.

> A suggestion reserves nothing. Creating a draft reserves the first shared hour when available. Staff can change it before publication and recalculate for another round.

### 11.4 Maintaining and testing matching

**Operator workflow.** Open **Matching Management → Match planner**. Recalculate, create a draft and review **Weekly lessons (KST)**. Use **Manual match** for a pair agreed separately. Confirm with both people before publishing. Publishing sends no notifications. Set **Classes completed** to release a placement. CF7 applications are handled separately by staff.

### Where to change the implementation

| File under `wp-content/plugins/` | Responsibility |
|---|---|
| `cosmosfarm-pscore/matching.php` | Directory, reservations, plan digest, draft creation and save checks |
| `cosmosfarm-pscore/class/Pairing.php` | Subject normalization, weekly slots, preferences, distance and assignment |
| `cosmosfarm-pscore/weekly.php` | Time editor, available hours, validation and list column |
| `cosmosfarm-pscore/admin/planner.php` | Planner controls, suggestions and warnings |
| `cosmosfarm-pscore/admin/match-fields.php` and `match-fields.js` | ACF username and subject controls. JavaScript also refreshes times. |
| `kboard/skin/first-real-estate/functions.php` | Public availability, application links, area filters and map markers |

**Storage.** The post type is `pscore_matching`. Korean subject keys share a pipe-separated text field. Post meta `_pscore_slots` holds hour numbers from 0 (Monday midnight) to 167 (Sunday 23:00), Korea time. Dates do not release hours. Untimed records reserve subjects on both sides. Unknown legacy subjects can block an entire profile.

**Before release.** Back up the database and files. Check PSCORE Member Registration, PSCORE Teacher–Student Matching and KBoard together. Include the shared `kboard/edu-actions.php`, both directory skins, `weekly.php`, `profiles.php` and `admin/profiles.php`. Preserve ACF field keys.

**Regression test with test accounts.** Reserve Monday 09:00, reject a collision for either person, then allow 10:00 and 13:00. Check that editing excludes the current record. Try a stale form after another reservation. Verify drafts leave public results unchanged, publishing updates both maps and completion releases the hours. Check both languages and the application links without sending mail.

---

## 12. Multilingual operation

Polylang controls page and menu language relationships.

### A multilingual edit usually means

1. Edit the Korean page.
2. Open its English translation.
3. Make the same structural change manually.
4. Confirm images, links, shortcodes, and page-specific form IDs.
5. Test both language switchers.

Patterns with `KO` are Korean starting points; the same pattern without `KO` is English.

### What is translated automatically

- registered WordPress menu behavior,
- supported plugin translations,
- language-specific header/footer rendering,
- language switcher output.

### What is not translated automatically

- Gutenberg page content,
- custom button text,
- KBoard record titles/content,
- Contact Form 7 submissions,
- Korean menu item names,
- images containing text.

Always verify both languages manually.

---

## 13. Plugin versions and ownership

Open **Plugins → Installed Plugins** to check what is active. These are the reference versions from the 2026 handover.

| Plugin | 2026 version | Original baseline/reference |
|---|---:|---:|
| KBoard Boards | 7.0.0 | Cosmosfarm KBoard 6.7 |
| KBoard Comments | 6.0.0 | Cosmosfarm KBoard Comments 5.6 |
| PSCORE Member Management | 3.0.0 | Cosmosfarm Members 2.9 |
| PSCORE Member Registration | 2.0.0 | Original custom plugin 1.1.0 |
| PSCORE User CSV Import and Export | 2.0.0 | Original migration tool 1.1.0 |
| PSCORE Teacher–Student Matching | 2.0.0 | Original custom plugin 1.0 |
| PSCORE Share Buttons | 2.0.0 | PSCORE replacement plugin 1.0 |

To check whether matching is available, look for **Matching Management → Match planner**. Earlier releases have the same version number. Check your permissions with the administrator if the menu is missing.

![Installed Plugins. The CSV tool appears as PSCORE User CSV Import and Export.](assets/13-plugin-management.png)

**CSV plugin rename.** For an older installation, deactivate the CSV plugin before renaming its folder to `cosmosfarm-members-migration` and its main file to `cosmosfarm-members-migration.php`. Reactivate it and open **Users → CSV management**. Existing accounts need no import.

---

## 14. Where to find common changes

| Change needed | Where to edit |
|---|---|
| Home page text/images/buttons | Page editor → Home |
| English Home content | English Home translation |
| Header logo | Appearance → Editor → Header |
| Main/top/footer menu | Appearance → Menus |
| Footer address/name/phone/email | EDU multilingual contact or Customize → EDU Footer |
| Section navigation | EDU section-menu block + Appearance → Menus |
| Ordinary KBoard post | Frontend KBoard editor or KBoard admin. For tutoring profiles see section 11. |
| KBoard board layout/settings | KBoard → Forum List |
| KBoard comment layout | KBoard Comments skin, not the EDU theme |
| Tutoring form fields | Contact → Contact Forms → correct language form |
| Privacy policy text in form | Correct Contact Form 7 form |
| Teacher/student search layout | Directory/shortcode wrapper, KBoard skin, theme directory CSS |
| Member login/registration | WP-Members, PSCORE Member Registration and EDU theme dialogs |
| Suggest or edit a tutoring pair | Matching Management → Match planner (section 11) |
| Language relationships | Polylang → Languages and page Translation panel |
| Theme-wide colors/layout | Appearance → Editor → Styles. Review the site-wide impact before saving. |

---

## 15. Safe editing checklist

Before publishing:

- [ ] I opened the correct Korean or English page.
- [ ] I used List View for complex sections.
- [ ] I changed Gutenberg content, not plugin internals, when the content is a Shortcode.
- [ ] I preserved the correct KBoard or CF7 shortcode ID.
- [ ] I checked all links, especially translated links.
- [ ] I previewed desktop and mobile.
- [ ] I tested both languages when the layout is shared.
- [ ] I did not add Fusion Builder markup.
- [ ] I checked who will see the change before saving.

When managing a tutoring match (section 11)

- [ ] Both usernames identify the intended people and have the correct roles.
- [ ] I verified the subject, level, schedule and meeting place with both participants.
- [ ] I checked flagged preferences and other reservations before confirming.
- [ ] I used the correct status and checked both public maps after publishing.
- [ ] I contacted the participants separately. Saving a match sends no message.

For an approved FTP change (section 17)

- [ ] I confirmed the site, folder and exact file with the person requesting the change.
- [ ] I downloaded the original file and recorded its full server path.
- [ ] I verified the change in both languages and kept the original for recovery.
- [ ] I recorded what changed and who checked it.

---

## 16. Troubleshooting

For missing match suggestions or reservations, see section 11.4.

### Gutenberg page looks visually wrong

1. Check that the correct theme **PSCORE EDU** is active.
2. Confirm Twenty Twenty-Four remains installed.
3. Verify you edited the correct language page.
4. Open List View and inspect nested Groups.
5. Check whether the shortcode is still a Shortcode block.
6. Try a private window. Ask the administrator about caching if necessary.

### Korean text appears in English plugin administration

1. Confirm your WordPress user profile language is English.
2. Leave the site-wide language unchanged when adjusting your own profile.
3. Check the installed plugin against the maintained version in section 13.
4. Hard-refresh after cache purge.
5. Remember that stored board names, post titles, user fields, and Korean content are intentionally not renamed.

### Wrong language during registration

The agreement box reads the published Gutenberg pages 288 and 4708. Check their Polylang pairing, then compare the box with the linked page. If it still shows the 2007 text, check the deployed registration plugin’s `template/layout.php`.

### Summernote editor is broken

1. Open **KBoard → Forum List** and identify the affected board.
2. Check which editor and skin it uses. Compare it with another working board.
3. If the toolbar still looks broken after refreshing, record the board name, URL and browser. Send these with a screenshot to the site administrator.

### Comment field and submit button do not align

Check **Plugins → Installed Plugins** for KBoard Comments. Compare the same board on desktop and mobile. Include the affected screen width when reporting the problem. Crop personal details out of the screenshot.

### English tutoring form is Korean

Open the English page shortcode and confirm:

```text
[contact-form-7 id="4730" ...]
```

The Korean page uses form 136.

### A plugin appears twice

Check which entry is active. Record both versions and the folder names from FTP. Ask the site administrator to confirm which copy to keep before deactivating or deleting anything.

---

## 17. Making and undoing changes on the live site

### Choose the right tool

| Task | Where to start |
|---|---|
| Edit a page, image or link | **Pages → All Pages** or **Media → Library** |
| Update navigation or shared content | **Appearance → Menus** or **Appearance → Editor** |
| Correct a tutoring profile or a pair | **Matching Management → Profile Management** or **Match planner** |
| Replace a specific approved theme or plugin file | FTP, after saving the original file |

### Before you save in WordPress

1. Confirm the page title, language and public URL. Check whether the item is shared.
2. Copy the existing text or settings before changing them. For a page, check whether **Revisions** is available in the editor.
3. Preview the change on desktop and mobile. Save only the intended items. In the Site Editor, review the list of affected template parts before confirming.
4. Open the public page in a private window. Check the English and Korean versions and test the affected links.

### If you need to replace a file over FTP

1. Connect with the EDU account and confirm the destination using section 18. If several sites are visible, verify which folder belongs to EDU.
2. Download the existing file to a dated backup folder outside the website. Record the server path. FTP copies do not include WordPress database records.
3. Upload only the reviewed replacement to the same path. Check that the transfer succeeded. Open the affected page and WordPress admin immediately.

### If something goes wrong

- **Page content** — Use **Revisions** when available. Compare the versions and check for someone else's newer edits before restoring.
- **FTP replacement** — Restore the original file to the recorded path. Verify both the public page and admin again.
- **Forms, menus or records** — Use your saved settings or ask the administrator for help. Restoring a plugin file cannot undo a saved match or form change.

---

## 18. Finding the right files over FTP

Your FTP account may open directly inside the EDU site or one level above it. Look for the WordPress folder containing **wp-admin**, **wp-content** and **wp-includes**. If the account opens inside **wp-content**, start there. The paths below are relative to **wp-content**.

### Theme and media

| Folder | What you will find |
|---|---|
| `themes/edu/` | PSCORE EDU child theme. Check the active theme under Appearance → Themes. |
| `themes/edu/parts/` | Header and footer templates. WordPress may use a version saved in the Site Editor instead. |
| `themes/edu/patterns/` | Starting layouts. Edit a pattern already inserted on a page in the page editor. |
| `themes/twentytwentyfour/` | Required parent theme. Leave it installed. |
| `uploads/` | Media files. Use Media → Library to add or replace images. |

### Plugins

Open **wp-content/plugins/**, then look for the folder below. Preserve the exact spelling of installed directories.

| Folder inside plugins | Responsibility |
|---|---|
| `kboard/` | Boards and directory search. The directory skin is in `skin/first-real-estate/`. |
| `kboard-comments/` | Board comments and comment layout |
| `cosmosfarm-members/` | Login and member settings |
| `cosmosfarm-members-registration-main/` | Student and teacher registration layouts |
| `cosmosfarm-members-migration/` | PSCORE User CSV Import and Export under **Users → CSV management** |
| `cosmosfarm-pscore/` | PSCORE Teacher–Student Matching and member integrations. The planner screen is in `admin/planner.php`. |
| `pscore-share-buttons/` | Active sharing component in the 2026 configuration |

### Optional reference

The [PSCORE repository on GitHub](https://github.com/priska96/pscore) provides code history for maintainers. Interns can follow this guide with WordPress and FTP access alone. Check the installed files before assuming a repository version matches the live website.

---

## 19. Quick workflow examples

### Change a homepage image

1. Pages → Home.
2. List View → Hero.
3. Select Image or Group background.
4. Replace media.
5. Preview mobile.
6. Update.
7. Repeat in the other language if needed.

### Add a new informational page

1. Pages → Add New.
2. Select the correct language.
3. Add an EDU pattern if it fits.
4. Replace headings, text, and links.
5. Assign menu item in Appearance → Menus.
6. Preview desktop/mobile.
7. Publish.

### Add a KBoard announcement

1. Open Notice board.
2. Click the KBoard new-post control.
3. Enter the post.
4. Add files through KBoard.
5. Publish.

Do not create a normal WordPress post for a KBoard announcement.

### Change a CF7 label

1. Contact → Contact Forms.
2. Open Korean or English form.
3. Change the form markup or validation.
4. Save.
5. Verify the label on the public page in both languages.

Do not modify the page’s Shortcode block unless the form ID is wrong.

---

## 20. Glossary

- **Avada/Fusion:** the previous proprietary theme/page-builder system.
- **Gutenberg:** the WordPress block editor.
- **Pattern:** a reusable group of Gutenberg blocks.
- **Template part:** a shared site component, such as Header or Footer.
- **Shortcode:** a plugin-generated functional component embedded in a page.
- **KBoard:** board and record-management plugin.
- **ACF:** Advanced Custom Fields, which supplies the core matching fields. The plugin adds weekly times separately.
- **CF7:** Contact Form 7.
- **Polylang:** multilingual page and menu plugin.
- **PSCORE Member Management:** member account/login/registration integration.
- **WP-Members:** registration/profile field system.
- **Locale:** the active language code, such as `en_US` or `ko_KR`.

---

## Appendix A: what to check at handover

| WordPress screen | What to confirm |
|---|---|
| Dashboard → Updates | Record the installed WordPress version without starting an update. |
| Appearance → Themes | PSCORE EDU is active and Twenty Twenty-Four is installed. |
| Plugins → Installed Plugins | Compare active plugins with section 13. Note any differences. |
| Pages → All Pages | Identify both language versions of the page you will edit. |
| Matching Management | Confirm that Match planner and Edit drafts are available to the person managing tutoring. |

## Appendix B: screenshot reference index

Screenshots are listed in reading order. Item 4 compares the same homepage at three viewport widths.

1. Old Avada homepage
2. New Korean homepage
3. New English homepage
4. Responsive homepage at 1,440, 390 and 320 px
5. Gutenberg page editor
6. List View
7. EDU pattern library
8. Header Site Editor
9. Footer Site Editor
10. WordPress menu management
11. KBoard board management
12. KBoard document
13. English teacher search
14. Contact Form 7 inventory
15. English tutoring application
16. Plugin inventory


---

## Appendix C: first-day orientation for a new intern

1. Sign in at [EDU WordPress admin](https://edu.pscore.org/wp-admin/) with your assigned account.
2. Check **Users → Profile** for your preferred admin language.
3. Open the Korean and English homepages and compare the menus.
4. Find both Home pages under **Pages → All Pages**. Inspect List View without saving changes.
5. Locate Header and Footer in the Site Editor. Check which menus they use.
6. Find **KBoard → Forum List** and identify the teacher and student boards.
7. Open **Match planner** if your role includes tutoring. Leave existing pairs and drafts unchanged during orientation.
8. Locate the two application forms under **Contact → Contact Forms**.
9. Connect over FTP and locate **wp-content** using section 18. Leave the files unchanged.
10. Practise with a new draft page. Preview it on mobile and desktop, then discard the practice draft without publishing it.

For your first live change, agree on the page, language and expected result with the person who assigned the task. Use the checklist in section 15.
