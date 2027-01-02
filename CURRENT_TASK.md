## 2027-01-01 - Separate public Observatory from operator Mission Control

Jim approved removing the operator entrance from the public Mission Journal. Removed only its Mission Control link; the Observatory and Firing Graph links and journal scripts are unchanged. The former public read-only mission-control.html now forwards to the Observatory using the existing Kiln Watch redirect pattern. Actual operator entrance remains /mission-control/ and requires SiteGround authentication; an unauthenticated browser navigation was rejected with an authentication error before this change. Operator PHP, launch controls, feeds, sensor behavior and SiteGround protection configuration are unchanged. Source verification: exactly one journal link removed, legacy redirect target and fallback match, and repository code search found no other live public HTML links to the operator entrance. Next: verify deployment, public navigation, and operator login on COSMO; bookmark https://claycraze.com/mission-control/.

## 2026-12-30 - GENE identity amendment

Jim explicitly approved production publication of “Guardian of Experiences and New Encounters,” replacing the former expansion in public/gene-project.html, public/prototypes/gene-project.html, and AGENTS.md. Repository search on the production/default branch found these three instances. Source checks confirm exactly one name-only replacement in each file, with all other content unchanged. The existing SiteGround workflow covers the main project page but not the archived prototype; its source is amended without expanding deployment scope. No runtime, control logic, imagery, or navigation changes. Next: verify the push-triggered production workflow and live main project page.

## 2026-12-28 - Homepage coffee link and Gene display name

Jim approved a discreet “Buy Jim Coffee” link immediately after Practice in the homepage navigation and requested the homepage display name Gene instead of GENE. Added a gold text link to the same verified Square checkout, opening a separate tab with noopener/noreferrer; existing Study button is unchanged. Updated both homepage Gene labels and their associated accessible descriptions, keeping the formal GENE project identity, routes and all other pages unchanged. Verified exact source changes, preserved all 19 existing hrefs and added only the single Square destination; inherited responsive header and wrapping nav CSS remain intact. No transaction initiated. Live visual and deployment checks pending.

## 2026-12-28 - Restore verified Study coffee contribution button

Jim reported the private-window test worked and supplied a Square dashboard screenshot showing $5.00 net sales for December 28, then explicitly approved restoring the donation link. Restored the exact previously deployed public/materials.html blob with its original popup and fallback handling; no other page content changed. Previous deployment and actual Square checkout navigation were verified; the rollback was also verified live. No card details handled, no payment initiated by the assistant, and no Square account changes made. Jim's report and screenshot are the evidence of the successful test, not an independent receipt audit. Restoration deployment and live verification pending.

## 2026-12-28 - Withdraw Study donation link

Jim requested removal after reporting that payments still do not work. Removed the Square link, related styling and popup script from public/materials.html. Exact source comparison confirms the page is byte-for-byte identical to its pre-donation version; all resources and navigation retained. The earlier integration deployment succeeded and Square checkout opened, but transactions were not verified. No Square account changes made. Jim requested removal from production; deployment and live verification pending.

## 2026-12-28 - Study coffee contribution button

Jim approved production publication. Added a restrained “Buy Jim a Cup of Coffee” Square checkout button below the existing Study note in public/materials.html. Corrected the missing checkout button ID in the supplied embed code, using a small desktop popup with a normal secure new-tab link on mobile or if a popup is blocked. All four study resource links and original content are unchanged. Six JavaScript mock checks passed (desktop, blocked popup, mobile, modified click, missing button, exception); exact source comparison confirmed additions only. No card data is collected on ClaycrazE. No payment attempted; successful transactions and live visual checks remain unverified. Next: verify production workflow and live button, then test a genuine contribution.

## 2026-12-27 - Restore Study navigation

Restored Theory → The Study → individual collections. The legacy materials.html entrance now lists collections; Sankey moved to sankey.html, library.html remains a compatibility entrance. Collection return links and names are consistent. All three collection script blocks match source byte-for-byte; all four resource links and Theory route verified. Original recipe content retained. Jim approved production publication; deployment and live checks pending.

## 2026-12-27 - Observatory polling housekeeping

Prepared mission-aware public Observatory polling: a single four-feed refresh cycle at 60 seconds for completed, aborted, HOLD, NO-GO, idle and unscheduled/expired planned missions; 10 seconds for an active countdown, GO, firing, cooling, recovery or unknown/unavailable mission status. Initial load and return to a visible tab refresh immediately; overlapping cycles are prevented. Existing one-second display clocks, evidence-expiry checks, thresholds, data URLs and GENE sensing/control are unchanged. Normal idle request rate drops from 1,440 to 240 per hour; detecting a new mission from idle can take up to 60 seconds, plus network latency. All 30 temperature/Observatory tests passed using local DOM fixtures; image filename existence was verified against the repository listing (local image files are placeholders). Browser/live verification pending. Jim approved publication on 2026-12-27. Next: verify deployment and live Observatory.

## 2026-12-27 - Quiet Library entrance

Prepared a script-free, vertically grouped Library landing page at public/library.html and pointed the Theory directory to it. Preserved the three collection URLs and all original catalogue scripts and studio cards; replaced each crowded resource navigation with a single Library return link. Verified all four landing links and order, Theory route, unique IDs, collection return links, original scripts and cards, and JavaScript syntax. Chromium and Playwright browser binaries are unavailable; visual and deployment verification pending. Jim approved publication on 2026-12-27. Next: verify the production workflow and live pages.

## 2026-12-26 - Studio Glazes filter bar

Jim approved publication. Added name/keyword, ingredient, cone, firing, type, reset and live result count to public/studio-glazes.html, using the Triangle catalogue styling. Verified combined filters, unknown firing, no results, reset and dynamic option generation in Node; all five original cards byte-for-byte unchanged. Live verification pending deployment.

## 2026-12-26 - The Library and Studio Glazes

Jim approved publication. Renamed the Theory link and both catalogue headers, grouped historical collections, linked the public Digitalfire reference, and added the five approved cone-10 studio cards with individual printable pages. Preserved the original database scripts byte-for-byte. Validated all formula totals, card count, and new links; kept Nuka-Type Bonsai unpublished. Studio photographs and notes govern the recorded recipes; GENE Nuka's clay identity is flagged. Browser and SiteGround verification pending deployment.

## 2026-12-25 - Two Study collections

Added reciprocal collection links in public/materials.html and public/triangle-potters-guild.html. Preserved Sankey as the default. Verified both link targets, active states, 554 and 102 records, all detail views, reset, 29 Guild dolomite matches and four Sankey matches in local checks. Verify the live switch after deployment.

## 2026-12-25 - Sankey Glaze Database

Replaced the ten formulas in public/materials.html with 554 searchable glazes. Preserved site navigation and The Study URL. Node checks passed for all recipe views, the four-result iron/calcium/cone 10/matte search, Shaner Gold, empty results, guide and reset. Local Chromium unavailable. Verify the deployed desktop and mobile layouts.

## 2026-12-25 - High-fire formulas

Replaced the article in public/materials.html with the dark Study catalogue. Compared all 10 entries to the supplied index and tested the five filters, empty results and combined filtering in Node. Local Chromium unavailable. Verify the published page and responsive layout.

## 2026-12-25 - The Study

Updated public/theory.html and public/materials.html. Verified the Theory link, destination title and section label, unchanged links and image paths, and retained Materials article. Check both pages after deployment.

## 2026-12-15 - Separate planning, GO and ignition

Changed public/mission-control/index.php. Save Plan & Start Countdown saves only the firing plan in browser storage for the cleared operator and current mission revision. Run Preflight remains the publication step. Declare GO sends GO. Confirm Ignition remains separate.

Executed the inline script in Node with simulated controls, clock, storage and bridge. Checked missing fields, save, reload, mission isolation, zero, preflight publication, GO and FIRING. No ignition command issued. Check the protected page with Firefox and a test bridge before deployment. PHP and full browser testing remain pending.

## 2026-12-01 - Link to the Claycraze Facebook Page

Updated the Facebook link in `public/index.html` to the Page address Jim supplied. Verified that the homepage change is limited to the Facebook URL. Jim requested publication. Verify the live homepage after the production deployment.

## 2026-11-18 - Restore Mission Control narration on reload

Mission Control restored the bridge's mission status without restoring its
narration. The narration tab also omitted the firing journal. The tab now
restores the mission message and subscribes to the existing journal for the
bridge's mission ID. A late response or another mission's feed cannot replace
the selected mission's narration. Operator notes continue to appear in Firing
Notes.

Changed public/mission-control/index.php and public/js/firing-broadcast.js.
All 33 JavaScript tests passed, including mission isolation. Inline and
external JavaScript parsed, and the diff check passed. The signed-in
production view is pending publication and verification.

## 2026-11-18 - Keep the journal focused on state changes

GENE's narrative now prioritizes recorded mission events and changes of state.
Probe availability, returning samples, and repeated observations of the same
state remain timestamped under the collapsed Probe evidence disclosure. The
current probe reading and freshness remain visible at the top.

Updated public/js/firing-broadcast.js, public/missjour.html, and the journal
regression tests. All 32 tests passed, including repeated stage suppression
after an evidence interruption and a genuine return to an earlier state.
Jim approved publishing the change on 2026-11-18.

## 2026-11-18 - Keep microphone status in journal evidence

Routine microphone availability records now appear together under a collapsed
Microphone evidence disclosure. Their original event times and data remain
visible there. A microphone event with additional recorded evidence can still
appear in GENE's chronological narrative.

Updated public/js/firing-broadcast.js, public/missjour.html and the journal
regression test. All 31 tests passed, including microphone status preservation,
a substantive sound event in the narrative, and reset on mission change.
Jim approved publishing the change on 2026-11-18.

## 2026-11-18 - GENE narrates the Mission Journal

Changed the Mission Journal's GENE Speaks panel to first-person entries sorted
from earliest to latest observation. The page fills gaps from the matching
mission archive and keeps earlier entries as the recent feed advances. Current
probe freshness is displayed beside the mission status. Expandable evidence
and recorded event times stay with the entries.

Updated public/js/firing-broadcast.js and the script version in
public/missjour.html. All 31 tests passed, including the rolling-feed gap,
archive retry, mission isolation, and preservation of expanded evidence.
Jim approved publishing the change on 2026-11-18.

## 2026-11-15 - Restore the Kiln Watch elapsed clock

Major Tom 4's ignition remains in the Mission Control feed after the FIRING
transition ages out of the latest 30 journal events. Kiln Watch now uses that
recorded ignition when present, with the journal transition as a fallback for
older records. The elapsed clock freezes at the recorded completion or abort,
using the matching mission archive after recent journal events roll off. The
Major Tom 4 archive replay displayed 22:50:32 with the recent events removed.
The public GENE feed alternated between fresh numeric microphone levels and fresh reports that the
microphone was unavailable. The Raspberry Pi could not be reached from this
workspace. All 29 tests passed, including archive recovery and the countdown
freeze. Jim approved publishing the clock repair on 2026-11-15. Diagnose intermittent
microphone capture on the Pi using the process list, device list, and runtime log.

## 2026-11-15 - Move the Kiln Watch mission clock

Moved the mission clock inside Current Field, immediately below its heading.
Removed the ignition note and Mission Control link from public Kiln Watch.
All 29 tests passed. Checked the heading order, public links, and unchanged
page scripts. Jim approved publishing the follow-up on 2026-11-15.

## 2026-11-15 - Consolidate Kiln Watch and Observatory

Use `public/observatory.html` as the single Kiln Watch page. It retains
the mission clock and Current Field. The bottom navigation places View firing
graph directly after Mission Journal, with Mission Control available alongside.
The old `public/kilnwatch.html` forwards to it, and public entry and return links
now point directly to the consolidated page. Awareness clears when GENE's
sample is unavailable or expires, independently of kiln data.

All 29 temperature tests passed, with the former Kiln Watch fixture updated
for the consolidated page. Checked action order, redirect target, and links
from six entry pages. Chromium could not start in the workspace, so visual
verification is pending. Jim approved publishing on 2026-11-15. Verify the
public redirect, action links, and live feeds after deployment.

## 2026-11-12 - Observatory T+ mission clock

The Observatory now switches from the planned countdown to elapsed mission
time when the same mission's journal records FIRING. It counts through cooling
and recovery and freezes at recorded completion or abort. Missing start and
end events are shown explicitly. The current live mission is still PLANNED,
so the full transition was verified with a DOM fixture using the public feed
shape. All 33 existing tests passed. Pending publication and a live firing.

## 2026-11-12 - Keep the Observatory countdown visible

The live plan for Major Tom 3 had passed its scheduled time while still
marked PLANNED, so the original countdown panel was hidden. Keep the panel
visible and show schedule status with dashes whenever no timer is running.
Verified ticking, expiry, hold, inactive and unavailable states with a DOM
fixture. All 33 existing tests passed.

## 2026-11-12 - Observatory countdown

Added a four-part planned ignition countdown above Current Field in
`public/observatory.html`. It uses the existing public Mission Control feed,
shows a hold without ticking, and hides the countdown at the scheduled time
or when the feed cannot supply an active plan.

Verified the live feed's planned ignition and status fields. A DOM fixture
passed for ticking, hold, resume, inactive missions, invalid dates, feed
failure and recovery, and expiry. All 33 existing tests passed. The responsive
CSS was checked in source. Chromium could not start in the workspace, so the
layout still needs visual verification. The next step is publication after
Jim requests it.

## 2026-11-11 - Public navigation

Prepared a consistent Home / Theory / GENE / Practice header with a visible
current location. The GENE Project links directly to Kiln Watch, Observatory,
and Reveals. Return links name the destination, including the Bonsai gallery
and Studio. Processes uses the standard header and its GENE Project link
goes to the current project page. The Artist’s Statement links to all pottery
categories.

Checked 36 main headers and 47 added link instances against the production
tree. Verified the main return routes and that page scripts match the base.
Walked the home, GENE, and pottery routes on the live site before editing.
Jim approved publication on 2026-11-11. Next: verify the deployment and
walk the updated routes on the live site.

## 2026-11-11 - GENE's pre-launch question and reveal note

Prepared the paired notes in Mission Control's Firing Notes panel. One note
per stage uses the existing mission ID, private JSONL storage, and server
timestamp. The pair sits above ordinary observations, with links to the
current firing trace and firing archive. A saved link reopens the same
mission's notes in read-only view without the local bridge.

Changed public/mission-control/index.php. JavaScript syntax and DOM fixtures
passed for staged saves, timestamps, a retained draft and retry ID, older
notes, and the saved link. Jim approved publication on 2026-11-11. The production workflow verifies
the deployed Mission Control file by checksum. An authenticated test firing
is needed to verify live note persistence and layout.

## 2026-11-06 - Mission Control launch label

Renamed `GO for observation` to `LAUNCH` in `public/mission-control/index.php`.
Verified that the page change is limited to the label. Jim approved publication.
Next: check the production deployment and the label in Mission Control.

## 2026-11-03 - Compact expandable observation list

Prepared Jim's requested compact Mission Journal layout. The five green observation
labels are bulleted list items with native details/summary controls, initially
closed and independently expandable. Existing data element IDs and refresh logic
are retained so refreshing evidence does not reset the reader's open choices.
Reflection freshness remains visible above the list.

Changed public/missjour.html only, plus work records. Verification: five closed
disclosures and unique data targets checked; unchanged inline JavaScript syntax
passed; browser verified initial collapse, click expansion and keyboard collapse.
Preview has no local runtime feeds; no fixture data was added to production.
Jim explicitly approved publishing this revision on 2026-11-03. Next: deploy via
the existing production workflow and verify live. Prior portrait/Q&A deployment
completed successfully.

## 2026-11-03 - Mission Journal portrait and Q/A labels

Jim requested removing the Download mission record link, using the existing
Theory scroll portrait to the left of the Mission Journal title, and replacing
Howard/GENE speaker labels with Q:/A:. Updated public/missjour.html and
public/js/firing-broadcast.js. Runtime records, dialogue wording, evidence
and freshness labels remain unchanged. The portrait uses the exact Theory asset.

Verification: external and inline JavaScript syntax passed; focused DOM fixture
verified Q/A prefixes, literal text, mission filtering, retained evidence and
absence of the download link. Browser preview verified the loaded portrait beside
the title. Previous approved journal deployment completed successfully.
Next: publish this requested follow-up through the existing deployment workflow
and verify the live journal.

## 2026-11-03 - Simplify Observatory into Current Field and Mission Journal

Prepared Jim's requested redesign in public/observatory.html, public/missjour.html,
and public/js/firing-broadcast.js. Observatory retains Current Field and one Mission
Journal link directly below it. The new journal mounts GENE Speaks, preserves both
recorded voices and the archive link, and groups registered observations, absences,
interpretation, confidence, and recent changes under Observations. Public sensor
thresholds, calibration, freshness checks, and runtime records are unchanged.

Verification: inline and external JavaScript syntax checks passed. DOM fixtures
passed for page split, live/failure field rendering, combined observation content,
literal event text, mission scoping, archive link, and journal-only commentary.
Browser preview verified the journal link navigation and visible combined layout.
Preview has no local runtime JSON feeds, so empty/unavailable states were shown;
fixture data was used only in a temporary test harness outside the source payload.

Status: Jim explicitly approved publishing these prepared changes on 2026-11-03.
Deployment verification is pending this commit.
Next step: atomically commit only the three public files and work
records, deploy via the existing cc_admin_render Actions workflow, and verify live.
Base source: 9a7c6412cd494cceb91dbeac5fdf5f7f6cc2b0a9.

## 2026-10-29 - Observatory audience layout and current GENE portrait

Prepared Jim's requested public Observatory changes: Current Field now leads with a visible GENE portrait beside the readings; Howard/GENE commentary follows it. Observation, Interpretation, and Changes use native, initially closed details controls; navigation remains outside the collapsed sections. The portrait and temperature/ramp use the existing GeneTemperature.evaluate helper with unchanged thresholds, exact image filenames, and expiry checks. Invalid, missing, failed, or stale evidence clears numeric readings and shows a neutral grayscale portrait explicitly labelled current state unavailable. This corrects null-to-zero coercion in the prior page. No paid AI calls were introduced.

Changed public/observatory.html and public/js/firing-broadcast.js. DOM fixture verification passed: all six canonical images including /images/ultimate_gene.jpg, collapsed defaults, retained open state, current-field ordering, visible navigation, missing/stale/failure/recovery handling. JavaScript syntax passed. Browser visual verification was unavailable because the browser download failed; responsive CSS has not been visually verified. No fixture data is included in production payload. Jim explicitly approved publishing these prepared changes. Commit only the two public files and work records, then deploy through existing Actions and verify the live audience view. Deployment verification follows this commit.

## 2026-10-29 - Observatory firing journal and two-voice commentary

Jim requested that viewers follow registered transitions through a shared Howard/GENE dialogue. Added the public firing-broadcast script and two script includes to the existing Observatory; all existing reflection and signal sections remain. Both voices cite the same mission-scoped event record; strings render as plain text, historical portraits are labelled, old evidence loses current status, and archive links are constrained to exact mission JSON paths.

The matching Cosmo source release is stored under updates/observatory-broadcast in Waldo229/gene_delta. It adds a transactional event journal, verified per-mission archives and current feed on SiteGround, mission-status and sitter hooks, microphone availability, and the existing canonical temperature bands without threshold changes. It preserves installed local repairs with hash-guarded installation. Local camera credentials are omitted from public output and RTSP error URLs are redacted.

Validation: 32 Python tests passed plus the dialogue DOM fixture, JavaScript syntax and Python compilation. Existing static deployment already covers public/js and root HTML. No synthetic runtime feed or invented firing was committed. Production website deployment and Cosmo installation/live SSH verification are separate steps; current source release is not a claim that the broadcaster has already run on Cosmo. Next: install on Cosmo, confirm /broadcast-status publication, and observe a real mission or explicitly labelled rehearsal without inventing ignition.

## 2026-10-29 - Mission Control sitter deployment coverage

Jim authorized completing the MC sitter integration through Git and SiteGround.
The Cosmo observer was installed and the live telephoto references recognized
both raised and dropped positions. The production workflow omitted the entire
MC folder, so those website files could not reach SiteGround via Git.

Added the existing prepared sitter panel script and retained the October 28
firing-notes-review page while adding its sitter script include. Approved exactly
mission-control/index.php, mission-control/sitter-alert.js, and
images/ultimate_gene.jpg in the supplemental manifest and validators (30 total).
The remote guard accepts only the two named MC files; clearance.php, .htaccess,
and arbitrary MC files remain excluded. Existing authentication is retained.

Verification: 35 guard/manifest fixture tests passed, including MC target rejection
and manifest-to-remote coverage. Sitter JavaScript syntax and existing notes-review
page checks passed. No PHP runtime was available. Cosmo sound remains a Windows
live check. The change does not diagnose the disabled preflight button.

Commit/deployment verification pending. Next: monitor the production Actions run,
verify deployed file hashes through that job, and check anonymous MC access remains
protected. A signed-in MC check on Cosmo is still needed.

## 2026-10-02 - Complete homepage subtitle sentence

Jim approved updating and publishing the homepage subtitle:
Jim Alexander designs quiet, high-fired stoneware containers inspired by Asian
traditions for bonsai enthusiasts, floral designers, and interior decorators.
Replaced only the introductory paragraph in public/index.html. Exact reversible
source comparison passed; heading, images, links and layout remain unchanged.
Deployment/live verification pending; next step: check Actions and homepage.

Asterisk note 19f0ad3 deployed successfully in Actions run 37069206276;
live browser verified the exact asterisk and display-only sentence.

## 2026-10-02 - Asterisk on Trees display-only notice

Jim requested the asterisk note: * The current selection of trees is for display
only and is not for sale. Replaced only the notice text in public/trees/index.html;
used the HTML asterisk entity. Exact reversible source comparison passed.
The heading, subtitle, collaboration paragraph and artist cards remain unchanged.
Jim explicitly authorized publication. Deployment/live verification pending;
next step: check Actions and the live notice.

Previous notice 95af834 deployed successfully in Actions run 37067309204;
live browser verified The trees currently displayed are not for sale.

## 2026-10-02 - Shorten Trees display-only notice

Jim requested the exact sentence: The trees currently displayed are not for sale.
Replaced only the previous display-only sentence in public/trees/index.html.
Exact reversible source comparison passed. Heading, construction subtitle,
collaboration copy and artist cards/links remain unchanged. Jim explicitly authorized publication.
Deployment/live verification pending; next step: check Actions and live notice.

Heading commit 8df3cb7 deployed successfully in Actions run 37065448650;
live browser verified Trees in Conversation and UNDER CONSTRUCTION.

## 2026-10-02 - Trees in Conversation heading

Jim approved Trees in Conversation as the heading, with UNDER CONSTRUCTION
beneath it followed by the existing text. Updated the h1 and browser title in
public/trees/index.html; added the subtitle using the existing threshold-kicker
class. Exact source comparison confirms only title/subtitle edits. Collaboration
paragraph, display-only notice and artist cards/links remain unchanged.
Jim explicitly authorized publication. Deployment/live verification pending;
next step: check Actions and the live Trees page.

Prior collaboration c422e30 deployed successfully in Actions run 37061197978;
live verification confirmed the text with a fresh page URL.

## 2026-10-02 - Trees collaboration introduction

Jim approved the collaboration wording and requested it be written to the site.
Added the approved paragraph to public/trees/index.html above the existing
display-only notice. Under-construction heading, notice, artist cards and links
remain intact. Exact source comparison confirms only this paragraph was added.
No Merdi Bonsai reference was found in the current public HTML source.
No styles, assets, inventory or unrelated public content changed.
Deployment/live verification pending; next step: check Actions and Trees page.

Homepage heading commit 4e34cc4 deployed successfully in Actions run 37054568403;
live browser verification confirmed the approved heading.

## 2026-10-02 - Refine homepage heading

Jim approved replacing the homepage heading with "For trees, flowers, and
contemplative rooms." Removed "Quiet pots" from the h1 in public/index.html.
Verified the source contains the expected old h1 and the edit changes only
that heading. Approved subtitle and existing layout, images and links remain.
No CSS, assets, inventory, or unrelated public content changed.
Deployment/live verification pending; next step: check Actions and homepage.

Subtitle commit 0ddf045 deployed successfully in Actions run 37053495168.
Live browser verification confirmed the approved two-sentence subtitle.

## 2026-10-02 - Homepage pottery subtitle

Jim approved the refined homepage wording and requested it be written to the
site. Replaced only the subtitle paragraph in public/index.html with:
"Quiet, high-fired stoneware containers inspired by Asian traditions.
Individually crafted by Jim Alexander for bonsai enthusiasts, floral designers,
and interior decorators." The heading and GENE image/links remain unchanged.
Verified an exact paragraph-only replacement against current production source.
No data, pottery prices, assets, CSS or unrelated public content changed.
Deployment/live verification pending; next step: check Actions and homepage.

Local pickup notice 25c7f1e deployed successfully in Actions run 37050456978.
Live browser verification confirmed Hampton Roads, the Historic Triangle,
Williamsburg/Yorktown/Jamestown and no shipping, with existing notice intact.

## 2026-10-02 - Practice local viewing and pickup area

Jim requested amending the published Practice notice to specify Hampton Roads
and the Historic Triangle (Williamsburg, Yorktown and Jamestown), with no
shipping. Replaced only the first purchase-notice sentence with the reviewed
viewing/pickup wording. Email, payment, tax and no-commitment wording remain.
Verified the exact one-sentence source replacement. No inventory, data,
prices, payment processing, or unrelated public content changed.
Deployment/live verification pending; next step: check Actions and live notice.

Sales-tax amendment f9d5f3a deployed successfully in Actions run 37049618468.
Live browser verification confirmed the sales-tax sentence and existing notice.

## 2026-10-02 - Practice sales tax clarification

Jim requested amending the published purchase notice with "Prices do not
include applicable sales tax." Added that exact sentence before the viewing
disclaimer in public/practice.html. Existing notice, mailto link and layout
are preserved. Exact source review confirms the single sentence addition.
No inventory, prices, payment processing or tax calculation changed.
Deployment/live verification pending; next step is to check Actions and the
live Practice notice.

Previous Practice notice commit 3c9a2b0 deployed successfully in Actions run
37049197323. Live browser verification confirmed viewing by arrangement,
mailto:jim@claycraze.com, check/Square wording and the no-commitment disclaimer.

## 2026-10-02 - Practice viewing and payment notice

Jim authorized publishing the prepared Practice subtitle with its disclaimer.
Replaced only the introduction paragraph in public/practice.html with viewing
by arrangement, a mailto link for jim@claycraze.com, payment by check or credit
card (Square), and "Viewing is not a commitment to purchase." The heading,
Shih-te figure, directory and footer remain unchanged. Source checks confirmed
only the reviewed paragraph changed and the source blob still matches review.
Only HTML and work records changed; no pottery or Trees records changed.
Deployment/live verification pending. Next step: check Actions and the live
Practice introduction.

Trees notice follow-up: commit 839454d deployed successfully in Actions run
37046834750. Live browser verification confirmed "Under construction." and
"The current selection of trees is for display only and is not for sale."

## 2026-10-02 - Trees display-only notice

Jim approved committing and deploying the Trees introduction replacement.
public/trees/index.html now says "Under construction." followed by "The current
selection of trees is for display only and is not for sale." Existing artist
cards and links are preserved. Source checks confirmed both replacement texts
and both artist links; the source blob still matches the reviewed version.
Only this HTML and work records changed; no Trees or pottery data changed.
Deployment/live verification pending. Next step: check the production workflow
and live Trees introduction.

Slab correction follow-up: commit 7e16239 deployed successfully in Actions run
37042200223. Live browser checks confirmed both slab card links use the shared
piece.html route, both pots' top/bottom images load, and bottom thumbnail
selection updates the main image and full-size link.

## 2026-10-02 - Slab gallery shared renderer correction

Jim authorized committing and deploying this correction. Changed only
public/gallery/slabs.html and these work records. Replaced the standalone
slabs.js include with shape-gallery.js?v=1020, configured bonsai / SL, and
matched the practice-page body used by the other form galleries. Slab cards
now target /gallery/piece.html?id=... rather than /piece/...; the shared detail
page uses image_path_2 and image_path_3 for top and bottom thumbnails.

Verification: inspected all eight pottery gallery script configurations and
the shared card/detail source. Confirmed the replacement has the SL filter,
shared renderer and body, and no slabs.js include. The existing workflow
uploads public/gallery/ and public/js/. No pottery inventory changes.
Deployment and live verification are pending. Next step: verify the Actions
run and live slab links after advancing cc_admin_render.

## 2026-10-02 - Refresh cached Normal GENE image

Image-coverage deployment 5fa5619 succeeded (Actions run 37018239487).
The live PNG matched Git blob 0504f9e8a64b177ca7edf82c9020e4bea8eea701.
Jim's screenshot nevertheless showed the previous Normal image after SiteGround
cache clearing and browser refresh. Versioned the Normal image URL and the shared
script URL on Kiln Watch and its graph page so existing cached URLs are bypassed.
Temperature thresholds, freshness checks and other states are unchanged.

Adjusted the existing filename-existence test to ignore URL query parameters.
All 29 temperature tests passed, including both pages' transitions, failure,
recovery and expiry. Image filenames were checked against the repository tree;
local test image files were placeholders. Live deployment verification follows
this commit. Next step: verify the versioned page, script and PNG on SiteGround.

## 2026-10-02 - GENE Kiln Watch image deployment coverage

Jim requested pushing the replacement gene-kilnwatch-emoji.png to GitHub and
SiteGround. Image commit 03915a1 reached production branch cc_admin_render, but
the successful job omitted this file: only images/curated and images/system
are ordinarily uploaded. The live URL still returned the previous image.

Added exactly images/gene-kilnwatch-emoji.png to the supplemental manifest and
validator allowlist, increasing the approved count to 27. Updated the existing
coverage test to require that image. All 34 local guard/manifest tests passed,
including manifest-to-remote-preflight coverage. Existing workflow and guard
are unchanged. No public payload or protected inventory changed in this repair.

Next step: deploy this correction through the existing production workflow and
verify the live image matches the committed Git blob. Deployment verification
is pending at the time of this commit.

## Curatorial Studio production promotion (2026-09-21)

Jim separately authorized promoting the reviewed Curatorial Studio repair to
`cc_admin_render` after live verification established that the Render service
deploys from that branch rather than `agent-sandbox`. The isolated production
checkout began exactly at `a20fa142156c16b3c79dfbaa74ca2c908326e545`.

Applied only the five functional/test files from agent-sandbox repair `f023d86`:
`admin/curate.html`, `admin/js/curate.js`, `public/css/curate.css`, `server.js`,
and `tests/curate.test.js`. The production work records are updated here instead
of replacing them with agent-sandbox history. No pottery data, images, deployment
workflow, public gallery content, or unrelated site file is included.

Pre-push verification and the resulting production/Render deployment are recorded
below when complete. Until then, status is HOLD. No form submission or pottery
record write is authorized as part of verification.

---

# Current Task: Production Integration and Deployment Hardening

## Scope and status

Work is confined to `claycraze_production_integration` on `integration/production-sync`.
Jim authorized committing the verified pending merge and fast-forwarding/pushing
only `agent-sandbox`. This record captures validation immediately before that
authorized commit; the completion SHA and push result are reported separately.
No production-branch push, PR, or deployment is authorized.
The former GENE state-progression brief is stale for this task; no repair of that
fault is claimed. Both CURRENT_TASK files are retained. AGENTS.md is unchanged.

## Findings and corrections

The initial deployment correction required Python 3.9+, validated Trees too late,
and left failed candidates behind. Hardening now targets Python 3.6 APIs and grammar,
performs read-only checks before payload uploads, and cleans the exact candidate.
Lossless decimal comparison also prevents a non-Test change from being hidden by
floating-point rounding. Path checks reject traversal, symlinks, hard links, and
protected inventory paths before content access.

## Operation order

1. Validate the exact 25 supplemental sources and existing ordinary static sources
   locally. Reject unsafe, missing, redirected, hard-linked, or protected paths.
2. Check `python3`, its minimum version, the production root, writable/searchable
   target parents (or the nearest existing parent for a new directory), readable
   current Trees JSON, and exact obsolete-file target safety without remote mutation.
3. Upload only `.trees-candidate-${GITHUB_RUN_ID}-${GITHUB_RUN_ATTEMPT}.json` in
   the data directory, then validate it against current Trees records before static
   uploads. Reject an already-existing candidate during preflight.
4. Run existing ordinary uploads and the 25-file supplemental manifest upload.
5. Revalidate current and candidate Trees records, preserve current permissions,
   atomically replace Trees JSON, remove the four approved obsolete files, and
   remove the Test directory non-recursively only if empty.
6. The guard cleans its candidate on failure and success. A workflow EXIT trap also
   requests exact-path cleanup after upload, validation, static-upload, or apply
   failures; INT/TERM trigger exit. Cleanup failure makes the workflow fail.

## Files changed by this red-team pass

- `.github/workflows/deploy.yml`: preflight, early candidate validation, final
  revalidation, and exact-candidate cleanup trap. Existing trigger, credentials,
  production root, ordinary upload commands, and protected-data scope are retained.
- `.github/deploy/guard-trees.py`: Python 3.6-compatible path/unlink operations;
  preflight, validation and cleanup modes; path protections; lossless JSON comparison.
- `.github/deploy/validate-manifest.py`: explicit approved allowlist and safe local
  static-source inventory for remote target checks; data excluded from static uploads.
- `.github/deploy/test_guard.py`: expanded local guard, preflight, cleanup, manifest,
  traversal, protected-path, precision, and hard-link fixtures.
- `CURRENT_TASK.md`, `CURRENT_TASK(1).md`, `CHANGELOG.md`: updated work records.
- The 25-line supplemental manifest is unchanged.

## Verification

- PyYAML parsing and Bash syntax checks passed for every workflow shell block.
- Python syntax passed, including Python 3.6 grammar for the remote guard. Fixtures
  ran on Python 3.12.10; no Python 3.6 executable is installed, so runtime execution
  on that version has not been claimed.
- 30 guard/manifest tests: 29 passed, one native-symlink test skipped because Windows
  lacks symlink privileges. A separate mocked symlink-rejection test passed.
- Seven Bash workflow fixtures passed with SSH, SCP and rsync replaced by local
  functions: success, preflight failure, candidate-upload failure, validation failure,
  static-upload failure, apply failure, and cleanup failure. No network commands ran.
- Actionlint and ShellCheck are unavailable in PowerShell and Git Bash PATH; neither
  is claimed to have passed.
- Exactly 25 approved supplemental sources exist. All 69 changed public payloads
  remain covered: 43 existing + 25 supplemental + 1 guarded Trees update.
- Exactly four obsolete-file cleanup targets match Git's public deletions. The
  run-specific temporary candidate is separate transient-file cleanup.
- Protected pottery inventory was not read, copied, hashed, moved, deleted, or
  overwritten. It is excluded from uploads and rejected by the path validators.
- No credential logging, broad new data/image/tree sync, deletion flag, recursive
  removal, or wildcard deletion was introduced. No public payload was edited.
- Staged and unstaged diff checks passed.

## Residual risks and next safe step

Jim authorized the integration commit and agent-sandbox push after review.
The separately authorized read-only production preflight confirmed Python 3.14.7,
accessible/writable target parents, no symlinks in checked paths, and Trees JSON
matching the reviewed eight-record baseline. Only images/brand is a missing target
directory; its existing parent is writable. The two stale JSON backups are absent;
the Test page and photograph exist. Protected pottery inventory was not inspected.
Disk capacity and actual publisher coordination remain unverified. Read-only permission checks cannot
guarantee later writes. Revalidation detects intervening Trees changes, but a
noncooperating publisher can still race between the final read and atomic rename.
Static files and obsolete-file removals are not a whole-site transaction and have
no rollback. Connection loss, permission changes, or forced runner termination can
prevent cleanup; the exact candidate may then require separately authorized review.
Existing SSH host-key settings were preserved, not strengthened by this task.
Review artifacts and parser dependencies in `.local-deploy-review/` stay untracked.
No production writes, site uploads, remote deletions, cache changes, or deployment
occurred. Pre-commit checks reconfirmed the intended two parents, exact approved
staging scope, all 69 payloads covered, inventory protection, syntax and fixture
checks, and staged/unstaged diff checks. Existing validator limitations remain
listed above. A production-branch push or deployment requires separate approval.
## Offering GENE homepage preview (2026-09-20)

Verified claycraze_agent_sandbox on agent-sandbox with clean tracked files before
editing. Found the supplied image at images/offering_gene.png and converted it
to public/offering_gene.jpg at its original 1240 x 1269 dimensions (JPEG quality
95). Changed only the homepage image src and requested alt text in public/index.html.
Existing welcome and GENE Reveals links, classes, CSS, navigation, and other
content are preserved. This entry and CHANGELOG.md record the completed review.

Chrome previews at 1440px and 390px passed: complete supplied composition visible
(eclipse, halo, pot, hands, robe, boots), preserved aspect ratio, no unexpected
cropping or horizontal overflow, no homepage console errors or JS exceptions.
Actual mouse clicks and keyboard Tab/Enter reached /welcome.html and
/gene_reveals.html with visible keyboard focus. Unchanged CSS renders the new
portrait image slightly taller than the former square image (368.41px desktop,
266.08px mobile). git diff --check passed.

Evidence: .local-gene-review/offering-preview-20260920/ (screenshots, results,
and exact.diff). Status: READY. Jim approved the preview and authorized committing
these four files and pushing only agent-sandbox. Next safe step: complete that
commit and push, then report the verified commit hash. No merge or deployment
is authorized or performed.

---

## Offering GENE deployment coverage correction (2026-09-20)

Verified agent-sandbox with clean tracked files before editing. The existing
production workflow omitted the root JPEG referenced by the approved homepage.
Added only offering_gene.jpg to .github/deploy/supplemental-public.txt and its
strict allowlist in validate-manifest.py, updating the approved count to 26.
Updated the existing manifest test count and asserted coverage of both index.html
and offering_gene.jpg. Workflow, destinations, exclusions, data guards, and all
public content are unchanged. CHANGELOG.md records this completed local repair.

Validation: manifest/source validation passed; YAML parsing and bash -n for all
three workflow run blocks passed; Python validator syntax passed. Existing tests:
29 passed, one native-symlink fixture skipped for Windows privilege limitations;
mocked symlink rejection passed. Initial sandbox fixture permissions required
rerunning the tests outside the sandbox. git diff --check passed.

Both files are covered by the same production deployment job: index.html via
public/*.html and offering_gene.jpg via the relative supplemental manifest,
targeting /home/customer/www/claycraze.com/public_html. Existing sequential upload
behavior is preserved; deployment is not atomic. No protected pottery data read
or modified. Jim approved this correction and authorized committing these five
files and pushing only agent-sandbox. Status: READY. Next safe step: complete the
commit and push, then report the hash and tracked worktree status. No merge or
deployment is authorized or performed. Evidence: .local-gene-review/offering-coverage.diff.

## Offering GENE production promotion - deployment blocked (2026-09-20)

Jim authorized promoting only 600dcd0 then 6418520. Verified remote production
cc_admin_render at f1700e0442e062e6089c75cd5a93cbc76033cfa2 and its existing
production workflow. Applied both commits cleanly in .local-offering-production:
272452e21c46723863a3d0bf1b4902e22fd3e354 then
e27a1ce753a217fef98345de9ba7061e9128be73. Exact seven-file diff contained only
approved HTML, JPEG, manifest, validator, tests, and work records. Payload and
coverage files matched the approved source; no unrelated content changed.

Pre-push checks: 29 guard/manifest tests passed; one Windows native-symlink skip;
seven mocked shell fixtures passed; YAML, all three Bash blocks, Python validator
syntax, manifest/source validation, and git diff --check passed. One normal push
to cc_admin_render succeeded. Run 35552896254 failed during read-only remote
preflight, before uploads. No retry, manual upload, or additional push occurred.

Cause: guard-trees.py preflight permits root HTML and named subdirectories but
rejects offering_gene.jpg as Invalid static target. Reproduced locally against
the production candidate. Earlier coverage checks missed this separate guard.
No guard repair was made. Production data was not changed by the failed run.

Live verification at 1440px and 390px: previous Ultimate GENE image still loads
with correct proportions; welcome, GENE Reveals, Theory, and Practice links pass
mouse/keyboard checks; no horizontal overflow, homepage console errors, or JS
exceptions. Root and index.html hashes match prior production; JPEG URL is 404;
CSS matches production. Offering GENE is NOT deployed. Status: NOT READY.

Next safe step: Jim reviews an exact offering_gene.jpg preflight allowance and
regression test before a separately authorized repair/redeployment. Evidence:
.local-gene-review/offering-production.diff, offering-deployment-failure.log,
offering-live-hashes.json, and offering-production-live-20260920/results.json.
These task and changelog updates remain local and uncommitted on agent-sandbox.

## Offering GENE exact remote-preflight correction (2026-09-20)

Prepared on agent-sandbox; preserved the uncommitted production-failure records
above and in CHANGELOG.md. The failing rule in guard-trees.py preflight accepted
root *.html or existing css/js/gallery/images/trees prefixes, but not the approved
root JPEG. Added only the exact relative == "offering_gene.jpg" exception. No
arbitrary JPEG allowance or additional directory access was introduced.

Changed guard-trees.py and its existing test_guard.py suite. Tests cover absent
and existing root offering_gene.jpg without mutation, reading only fixture Trees
data; rejection of other.jpg, filename/case variants, new directory paths,
traversal, and protected pottery-data paths before reading; existing directory
and hard-link rejection; and passing every validated manifest fixture source
through the actual remote preflight. Manifest rejection cases now include other
root JPEGs. Existing path, symlink, cleanup, and data protections remain intact.

Results: 34 guard/manifest tests, 33 passed and one native-symlink skip due to
Windows privilege limitations; mocked symlink rejection passed. All seven local
mocked workflow scenarios passed. YAML parsing, all three Bash run-block syntax
checks, all deployment Python syntax, guard Python 3.6 grammar, 26-file manifest
validation, and git diff --check passed. Python 3.6 runtime was not exercised.
Workflow, destinations, manifest, source validator, and public files are unchanged.
No real production data read or changed; no remote preflight, workflow retry,
commit, push, or deployment executed for this correction.

Status: READY. Jim approved committing the guard correction, tests, and preserved
work records and pushing only agent-sandbox. Next safe step: complete that commit
and push, then report its hash and tracked worktree status. The previously failed
live deployment remains NOT READY; promotion, retry, and deployment are not
authorized. Review evidence: .local-gene-review/offering-guard-exact.diff.



