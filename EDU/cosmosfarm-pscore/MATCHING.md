# PSCORE matching

## Profile Management

Open **Matching Management → Profile Management**. Review an individual teacher or student. Confirm participation, the public meeting area and the member's permission to list their username, subjects, schedule and meeting area. Use **Subjects and weekly hours** to replace those details only after checking with the person. Save and sync. Activate approved accounts under **Users**. Never bulk-activate old users to populate a map.

Public search and automatic matching require an active account, available participation, public consent, a supported username, named subjects, days, hours and a public meeting area. Manual matching requires an active and available account but does not require public consent. All profiles use the same visibility setting. Confirm permission before making a profile public. Review any old matched flags and current lessons first. Use the profile screen for updates. Direct edits to synchronized board fields may be replaced at the next sync.

The member can pause or withdraw from the profile form. Closing existing lessons is a separate staff decision. When deleting an account, check flagged records in Matching Management. Public meeting areas are approximate reference points. Use up to four Preferred Area fields. The shortest distance between recognized area centers is used. The ≈ symbol indicates district fallback. Unresolved locations cannot contribute to automatic suggestions. Existing address and phone fields survive synchronization. Do not enter home coordinates.

## Lesson planning

Open **Matching Management → Match planner** with an administrator account. The planner runs on demand. It sends no notifications and never publishes automatically.

1. Check current availability with participants. Choose a straight-line radius (default 20 km).
2. Create all suggested drafts or choose an alternative for one student. A warning marks preferences or availability that need confirmation. All compatible subjects are preselected. Keep one record per active pair and edit its subjects together.
3. Review the usernames, subject, dates and meeting place in ACF. For a pair agreed outside the directory, use **Manual match**. Search the two username dropdowns and select one or more shared subjects. If one account has no subject information, confirm the missing details manually. Staff still check travel, schedule and preferences.
4. Under **Weekly lessons (KST)** choose one or more recurring hours. Use Ctrl or Command for separate times. For example, book Monday 09:00–10:00 and 10:00–11:00 for a two-hour lesson. Confirm flexible or incomplete schedules with both people.
5. Publish to update map availability. Students remain available for their other subjects. Teachers can teach the same subject to other students at different times. Set Classes completed to release the hours and subjects. Trashing a draft releases the reservation. A separate legacy KBoard matched flag still takes precedence.

## Selection

The account supplies preferred areas and the linked listing supplies subjects. Board 1 lists teachers and board 6 lists students. Staff manage accounts in **Users** and tutoring profiles in **Matching Management → Profile Management**. The historical user_login field takes precedence over the author. The planner checks the linked listing ID and role.

The algorithm maximizes the number of one-to-one assignments before minimizing total cost. Cost uses straight-line metres plus 250 per unavailable weekday and 100 per unavailable hour in the displayed daily window. The planner proposes the first shared free hour. Creating the draft reserves it. Overnight hours roll into the next weekday. Each person appears at most once per planning round. Each additional shared subject offsets 1 km of travel cost. Recalculate to suggest more pairs for still-open subjects. Drafts and active matches reserve weekly hours for both people across all subjects until closed, regardless of date fields. A match without times still reserves its subjects on both sides. Add confirmed times to old records before reusing those teaching hours. CSV edits preserve existing hours. Contact Form 7 remains separate.

Only a shared specific subject qualifies. A general English request can match an English specialty. A specific request such as TOEFL needs that specialty. Unknown, other and unrestricted subject labels alone are insufficient. No common weekday or missing GPS excludes automatic assignment. Negotiable hours without overlap require review. The automatic selection excludes flagged preferences. Age and gender are checked in both directions using account fields. Early, middle and late decade bands mean 0–3, 4–6 and 7–9. The teacher's preferred level is checked against the student's subject-specific level. No nationality preference is applied.

## Storage

The subject field keeps canonical Korean labels separated by a pipe in the existing text meta and CSV column. Single values remain readable. Legacy matches with missing or unrecognised subjects reserve the entire profile until reviewed. General English reserves its specialties. A specialty reserves itself and generic English, leaving other named specialties open.

## Maintenance

Keep ACF group group_5e4a2ae12e336, the student and teacher WordPress roles and the existing KBoard field names. The retired settings form, old matching class, migration test, hardcoded geocoder and unused pscore_matching_form shortcode were removed. Existing matches and KBoard profiles are retained. Do not overwrite the plugin with an earlier translation-only patch.

## Registration and account lifecycle

1. **PSCORE Member Registration** collects the role, subjects, availability and optional consent on the Korean and English forms. General accounts do not enter the tutoring directory. With moderation enabled, WP-Members creates a pending account and requests email to the applicant and the configured administrator. The completion page is 437 in Korean and 4666 in English.
2. **Users → All Users** is where an authorized administrator reviews the individual account and chooses **Activate**. Standard WP-Members activation requests an approval email. Check actual delivery separately. Saving a profile or a match does not send the approval email.
3. **Matching Management → Profile Management** requires administrator access. Search by login or filter by role, missing listing, inactive accounts, publication, unconfirmed participation or incomplete details. Open a username. For corrections, select the complete set of subjects, weekdays and start/end hours. Saving replaces the old schedule.
4. Set participation to **Available for tutoring** only after confirmation. For public placement, also record explicit permission and enter the preferred areas. Click **Save and sync profile**. Check the resulting status and the correct public board. An active, available member who prefers privacy can still be selected under **Manual match**.
5. If someone pauses or leaves, review their existing drafts and lessons individually. Reactivating an approved and consenting person reuses the linked entry when possible. Changing roles requires a new participation check. Account deletion flags affected active matches for staff review.

### What to check if a profile is missing

- **No manual choice** — Check the WordPress role, activation and participation. Review existing reservations, remaining subjects and hours.
- **Manual only** — Check consent, preferred areas, recognized subjects, weekdays and valid hours. The current public username rule requires an ASCII letter first, followed by letters, numbers, underscores, periods or hyphens. Refer an incompatible login to IT. Never publish contact details as a workaround.
- **Listed but no suggestion** — Check the travel radius, overlapping hours, existing pair, level and preference warnings. Recalculate after saving a draft. A draft without a confirmed time needs staff follow-up.
- **Duplicate history** — Confirm the current account details first. Synchronization archives older entries and publishes one clean listing if eligible. It does not combine conflicting schedules. Compare them before saving.
- **Application by email** — A teacher uses Find a Student and a student uses Find a Teacher. Contact Form 7 can show every subject on the selected listing. Verify remaining needs and contact both people. Submitting the form creates no match.

### Developer checks

Follow the [repository guide for Docker, UpdraftPlus and private configuration](../../LOCAL-DEVELOPMENT.md). Use a disposable copy with synthetic accounts and outbound delivery disabled. Check the installed versions of WP-Members, PSCORE Member Registration, PSCORE Teacher–Student Matching, ACF and KBoard together.

| Test | Expected result |
|---|---|
| Register in each language and approve individually | Pending accounts stay hidden. Verify the registration and approval mail events without external delivery. |
| Withhold consent, then grant it with complete details | Manual-only access first, then one listing on board 1 or 6. No home address or phone in the synchronized entry. |
| Edit hours twice, pause, resume and withdraw consent | One current listing, correct times and immediate removal from public results when ineligible. |
| Reserve Monday 09:00 and try 09:00, 10:00 and 13:00 with another student | Only the conflict fails if the teacher is free until 18:00. Repeat with a student conflict in another subject. |
| Publish, edit and close a two-subject match | Check both maps, remaining subjects, weekly hours and release on completion. Test an old record without times separately. |
| Open the application in both languages | Correct listing and language. No automatic booking. |

The synchronization logic lives in `profiles.php` and the staff screen in `admin/profiles.php`. Check `_edu_participation`, `_edu_public`, `region_name1` to `region_name4` and `_edu_listing` when diagnosing visibility. Weekly lessons use `_pscore_slots` from Monday 00:00 (0) to Sunday 23:00 (167). Keep the canonical profile, KBoard listing and match post distinct.
