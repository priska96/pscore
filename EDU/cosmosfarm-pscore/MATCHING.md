# PSCORE matching

## Profile Management

Open **Matching Management → Profile Management**. Review an individual teacher or student. Confirm participation, the public meeting area and the member's permission to list their username, subjects, schedule and meeting area. Use **Correct subjects and weekly hours** to replace those details only after checking with the person. Save and sync. Activate approved accounts under **Users**. Never bulk-activate old users to populate a map.

Public search and automatic matching require an active account, available participation, public consent, a supported username, named subjects, days, hours and a public meeting area. Manual matching requires an active and available account but does not require public consent. The public map can initially be empty. Legacy rows stay hidden and are archived on individual synchronization. Review any old matched flags and current lessons first. Use the profile screen for updates. Direct edits to synchronized board fields may be replaced at the next sync.

The member can pause or withdraw from the profile form. Closing existing lessons is a separate staff decision. When deleting an account, check flagged records in Matching Management. Public meeting areas are approximate reference points. Extend the pscore_meeting_areas filter with approved meeting places. Do not enter home coordinates.

## Lesson planning

Open **Matching Management → Match planner** with an administrator account. The planner runs on demand. It sends no notifications and never publishes automatically.

1. Check current availability with participants. Choose a straight-line radius (default 20 km).
2. Create all suggested drafts or choose an alternative for one student. A warning marks preferences or availability that need confirmation. All compatible subjects are preselected. Keep one record per active pair and edit its subjects together.
3. Review the usernames, subject, dates and meeting place in ACF. For a pair agreed outside the directory, use **Manual match**. Search the two username dropdowns and select one or more shared subjects. If one account has no subject information, confirm the missing details manually. Staff still check travel, schedule and preferences.
4. Under **Weekly lessons (KST)** choose one or more recurring hours. Use Ctrl or Command for separate times. For example, book Monday 09:00–10:00 and 10:00–11:00 for a two-hour lesson. Confirm flexible or incomplete schedules with both people.
5. Publish to update map availability. Students remain available for their other subjects. Teachers can teach the same subject to other students at different times. Set Classes completed to release the hours and subjects. Trashing a draft releases the reservation. A separate legacy KBoard matched flag still takes precedence.

## Selection

The synchronized listing supplies the meeting point and subjects. Board 1 lists teachers and board 6 lists students. Boards 10 and 11 support staff review. The historical user_login field takes precedence over the author. The planner checks the linked listing ID and role.

The algorithm maximizes the number of one-to-one assignments before minimizing total cost. Cost uses straight-line metres plus 250 per unavailable weekday and 100 per unavailable hour in the displayed daily window. The planner proposes the first shared free hour. Creating the draft reserves it. Overnight hours roll into the next weekday. Each person appears at most once per planning round. Each additional shared subject offsets 1 km of travel cost. Recalculate to suggest more pairs for still-open subjects. Drafts and active matches reserve weekly hours for both people across all subjects until closed, regardless of date fields. A match without times still reserves its subjects on both sides. Add confirmed times to old records before reusing those teaching hours. CSV edits preserve existing hours. Contact Form 7 remains separate.

Only a shared specific subject qualifies. A general English request can match an English specialty. A specific request such as TOEFL needs that specialty. Unknown, other and unrestricted subject labels alone are insufficient. No common weekday or missing GPS excludes automatic assignment. Negotiable hours without overlap require review. The automatic selection excludes flagged preferences. Age and gender are checked in both directions using account fields. Early, middle and late decade bands mean 0–3, 4–6 and 7–9. The teacher's preferred level is checked against the student's subject-specific level. No nationality preference is applied.

## Storage

The subject field keeps canonical Korean labels separated by a pipe in the existing text meta and CSV column. Single values remain readable. Legacy matches with missing or unrecognised subjects reserve the entire profile until reviewed. General English reserves its specialties. A specialty reserves itself and generic English, leaving other named specialties open.

## Maintenance

Keep ACF group group_5e4a2ae12e336, the student and teacher WordPress roles and the existing KBoard field names. The retired settings form, old matching class, migration test, hardcoded geocoder and unused pscore_matching_form shortcode were removed. Existing matches and KBoard profiles are retained. Do not overwrite the plugin with an earlier translation-only patch.

From EDU/local on the disposable 8081 clone, run the integration tests using Docker.

    docker compose -f blocks.yaml exec -T web php /migration/test-pairing.php
    docker compose -f blocks.yaml exec -T web sh -c 'for n in 1 6 10 11; do php /migration/test-map.php "$n"; done'

The first test exercises WordPress writes in a rolled-back database transaction. Use only a local clone with transactional tables and outbound services disabled.
