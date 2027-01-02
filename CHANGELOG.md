## 2027-01-01 - Separate public Observatory and private Mission Control

Removed the Mission Control link from the public Mission Journal and made the old public mission-control.html forward to the Observatory. Preserved the authenticated operator entrance and all control logic. Jim approved the change; live publication verification pending.

## 2026-12-30 - GENE identity amendment

Renamed GENE to Guardian of Experiences and New Encounters in the public project page, archived prototype source, and project instructions. Name-only change; Jim approved production publication. Existing deployment scope unchanged.

## 2026-12-28 - Homepage coffee link and Gene display name

Added a quiet Square coffee link after Practice and changed the two homepage display labels to Gene. Formal GENE identity and other pages remain unchanged.

## 2026-12-28 - Restore Study coffee contribution button

Restored the previously verified optional Square button after Jim reported a successful test and approved republication.

## 2026-12-28 - Remove Study donation link

Removed the optional Square coffee button and related code at Jim's request; restored the unchanged Study page.

## 2026-12-28 - Study coffee contribution button

Added an optional Square checkout link below The Study resources, with corrected popup handling and a normal-link fallback. Existing resources preserved; payment success not yet verified.

## 2026-12-27 - Restore Study navigation

Restored Theory → The Study → individual collections. The legacy materials.html entrance now lists collections; Sankey moved to sankey.html, library.html remains a compatibility entrance. Collection return links and names are consistent. All three collection script blocks match source byte-for-byte; all four resource links and Theory route verified. Original recipe content retained. Jim approved production publication; deployment and live checks pending.

## 2026-12-27 - Observatory polling housekeeping

Reduced public Observatory idle network refreshes to once per minute, retaining ten-second active refreshes and one-second display/expiry checks. No GENE sensing or control changes. Jim approved publication; live verification pending.

## 2026-12-27 - Quiet Library entrance

The Theory directory leads to a separate, vertically grouped Library with four resource links. Existing collection URLs, search tools and recipe records are preserved; each collection links back to the Library. Jim approved publication; live verification pending.

## 2026-12-26 - Studio Glazes filters

Added a responsive, combined filter bar matching the historical collections while retaining the five studio recipe cards and individual pages.

## 2026-12-26 - The Library and Studio Glazes

The Library distinguishes historical collections, Digitalfire technical reference, and the five cone-10 studio formulas: Leach Clear, Silky Satin Matte, GENE Nuka, Cornwall Satin Green, and Optical Structural Slip. Original search tools and URLs preserved; Nuka-Type Bonsai held back.

## 2026-12-25 - Triangle Potters’ Guild

The Study now links the 1988 Guild collection and Sankey side by side. The Guild page has 102 entries with independent filters and source links.

## 2026-12-25 - Sankey Glaze Database

The Study now shows 554 glazes with combined filters, recipe printing, source notes and links to original test reports.

## 2026-12-25 - High-fire formulas

The Study opens directly to the high-fire collection with filters, sources and JSON export. The existing URL remains in place.

## 2026-12-25 - The Study

Renamed the Theory directory entry to The Study and aligned its page title and section label. Existing Materials links still work.

## 2026-12-15 - Separate planning, GO and ignition

Mission Control now saves a local countdown before preflight. Declare GO replaces Launch. The clock waits at zero for an operator decision.

## 2026-12-01 - Claycraze Facebook Page link

The homepage Facebook link now points to the Claycraze Page at `facebook.com/stonebowls`.

## 2026-11-18 - Restore Mission Control narration

The GENE Narration tab restores the mission message after connecting and shows
recorded journal events for that mission.

## 2026-11-18 - Keep the journal focused on state changes

The Mission Journal keeps routine probe records and same-state readings in
expandable evidence. GENE continues to narrate recorded changes of state.

## 2026-11-18 - Keep microphone status in journal evidence

The Mission Journal now keeps routine microphone availability in one expandable
evidence section. Recorded sound observations with additional evidence can
still appear in GENE's narrative.

## 2026-11-18 - GENE narrates the Mission Journal

GENE tells the firing in its own voice from the first recorded observation to
the latest. Older entries load from the mission archive when needed, and each
entry retains its timestamp and expandable evidence.

## 2026-11-15 - Restore the Kiln Watch elapsed clock

Kiln Watch reads the recorded ignition from Mission Control so T+ can display
when the FIRING event rolls out of the recent journal feed. The final T+ can
recover from the mission archive on reload and stays frozen at the recorded end.

## 2026-11-15 - Move the Kiln Watch mission clock

The mission clock appears under Current Field. Removed the ignition note and
Mission Control link from the public page.

## 2026-11-15 - Consolidate Kiln Watch and Observatory

Observatory becomes the single Kiln Watch page, with View firing graph beside
Mission Journal and the old Kiln Watch URL forwarding to it. Awareness clears
when the GENE update is unavailable or older than two minutes.

## 2026-11-12 - Observatory T+ mission clock

Added elapsed mission time based on recorded firing and end events, with the
clock continuing through cooling and recovery.

## 2026-11-12 - Observatory countdown visibility

Kept the countdown panel visible between firings and after the planned time
passes. It shows the schedule status and displays dashes while idle.

## 2026-11-12 - Observatory countdown

Added the public firing countdown above Current Field, including an on-hold
display and automatic removal when the scheduled ignition time passes.

## 2026-11-11 - Public navigation

Prepared consistent primary navigation, direct routes to GENE pages, and
named return links for pottery and studio pages. Verified internal routes
against the production tree. Jim approved publication on 2026-11-11.

## 2026-11-11 - GENE's pre-launch question and reveal note

Prepared two timestamped entries in Mission Control's existing firing notes.
The firing ID ties the question and reveal together, with a read-only link
for later review. Ordinary observations still use the same log. JavaScript
syntax and DOM fixtures passed. Jim approved publication on 2026-11-11.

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

## 2026-11-03 - Mission Journal simplification (prepared)

- Replaced Observatory's commentary and separate record sections with one Mission Journal link below Current Field.
- Added missjour.html with GENE Speaks and a combined Observations section.
- Preserved existing feeds, recorded dialogue, source labels, expiry behavior, and archive access.
- JavaScript syntax, DOM fixtures, and browser layout/navigation checks passed.
- Jim explicitly approved publication on 2026-11-03; deployment verification pending.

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

# ClaycrazE / GENE Change Log

Record only verified work. Keep entries short and factual.

## 2026-10-02 - Normal GENE image cache refresh

- Verified previous coverage deployment succeeded and live PNG matched GitHub.
- Versioned the Normal image and both pages' shared script URLs after Jim's
  screenshot showed the old cached image despite cache clearing.
- Adjusted filename lookup in existing test; all 29 temperature tests passed.
- Temperature and evidence behavior unchanged; deployment verification pending.

## 2026-10-02 - GENE Kiln Watch image deployment coverage

- Corrected the omitted production image by adding its exact path to the
  supplemental manifest and validator (27 approved files).
- Updated the existing coverage assertion; all 34 guard/manifest tests passed.
- Workflow, remote guard, public payloads and protected inventory unchanged.
- Production deployment and live-image verification pending this commit.

## 2026-09-21 - Curatorial Studio production promotion

- Jim authorized promoting only the reviewed form-readiness repair to
  `cc_admin_render`; isolated checkout began at production `a20fa142`.
- Applied the exact five functional/test files from `f023d86`; production work
  records were updated separately. No pottery data or unrelated payload included.
- Pre-push and live deployment results follow after verification. Status: HOLD.

## Unreleased - production integration review

### Deployment coverage

- Added the exact 25-file supplemental manifest, source validator, guarded Trees
  update, and local tests. All 69 changed public payloads are covered.
- Limited obsolete-file cleanup to four approved paths and non-recursive removal
  of the Test directory only if empty. Protected inventory remains excluded.
- Retained incoming AGENTS.md and both task files; reconciled their stale GENE
  repair scope without claiming that unrelated fault was investigated or fixed.

### Red-team hardening

- Targeted Python 3.6-compatible remote APIs and grammar instead of 3.9+ APIs.
- Added non-mutating runtime, root, target-parent permissions, path-safety, and
  current-Trees JSON preflight before uploads. Validate the uploaded candidate
  before static payloads, then revalidate immediately before atomic replacement.
- Added exact run-specific candidate cleanup in the guard and workflow EXIT trap.
- Enforced the explicit manifest allowlist; rejected traversal, symlinks, hard links,
  and protected paths; preserved decimal precision when comparing JSON records.
- Preserved workflow trigger, credentials, target, ordinary upload commands, and
  protected-data scope. No public payload content was edited.

### Verified locally

- YAML, Bash syntax, Python syntax and Python 3.6 grammar checks passed.
- 29 guard/manifest tests passed; one native-symlink test skipped due to Windows
  privileges. Mocked symlink rejection passed. Seven stubbed Bash workflow success
  and failure scenarios passed without network access.
- Exact 25-file manifest, all 69 payloads, exact four obsolete-file targets,
  inventory exclusion, and staged/unstaged diff checks passed.
- Actionlint and ShellCheck unavailable. Python 3.6 execution not tested; installed
  Python 3.12.10 ran fixtures. Authorized read-only production preflight confirmed
  Python 3.14.7, writable target parents, no checked symlinks, and the unchanged
  eight-record Trees baseline. Protected pottery inventory was not inspected.

### Integration and deployment status

- Jim authorized the verified integration merge commit and only an agent-sandbox
  fast-forward/push. This entry records pre-commit validation; completion SHA and
  push results are reported separately. Only the nine approved files are staged.
- No production writes, site uploads, remote deletions, cache changes, or deployment
  performed. Production-branch pushes, PRs, and deployment remain outside scope.
- No whole-site rollback is provided. Publisher races and later I/O failures remain
  possible; connection loss or forced termination can prevent exact-candidate
  cleanup. Any later deployment requires review and publisher coordination.
## 2026-09-20 - Offering GENE homepage image

- Added public/offering_gene.jpg from images/offering_gene.png, preserving the
  original dimensions; changed only the image source and alt text in index.html.
- Preserved existing links, CSS, classes, navigation, and all other page content.
- Verified 1440px/390px Chrome previews, full composition, aspect ratio, no
  overflow or homepage console errors, and mouse/keyboard link destinations.
- git diff --check passed. Review evidence: .local-gene-review/offering-preview-20260920/.
- Jim approved the preview and authorized the four-file commit and push only to
  agent-sandbox. No merge or deployment authorized or performed.

## 2026-09-20 - Offering GENE deployment coverage

- Added the exact root offering_gene.jpg path to the supplemental manifest and
  strict validator allowlist (26 files); updated the existing coverage test.
- Workflow and public files unchanged; both landing HTML and JPEG now covered
  by the existing production job. Destinations and data protections preserved.
- YAML/Bash/Python syntax, manifest validation, and git diff --check passed;
  29 existing tests passed, one Windows native-symlink fixture skipped.
- Jim approved the five-file correction commit and push only to agent-sandbox.
  No merge or deployment authorized or performed.

## 2026-09-20 - Offering GENE production promotion blocked

- Promoted approved commits in order; pushed once to cc_admin_render at
  e27a1ce753a217fef98345de9ba7061e9128be73 after exact-scope and test checks.
- Deployment run 35552896254 failed in read-only preflight before uploads.
  Existing guard rejects the root JPEG; reproduced locally. No repair or retry.
- Live 1440px/390px checks passed for the existing page and links, with no overflow
  or homepage console errors. Previous HTML remains live; new JPEG returns 404.
- NOT READY. Required follow-up: narrowly scoped preflight allowance and regression
  test for offering_gene.jpg, then separately authorized deployment.

## 2026-09-20 - Exact Offering GENE remote preflight allowance

- Preserved the local production-failure records. Added only the literal root
  offering_gene.jpg exception to the existing remote preflight target rule.
- Added exact-file acceptance, rejection, file-safety, and manifest-to-preflight
  regression tests; retained data, path, symlink, and cleanup protections.
- 33 tests passed; one Windows native-symlink skip. Seven mocked workflow scenarios,
  YAML/Bash/Python syntax, Python 3.6 guard grammar, manifest validation, and
  git diff --check passed. Workflow, destinations, and public content unchanged.
- Jim approved the four-file commit, including preserved work records, and push
  only to agent-sandbox. No promotion, retry, or deployment authorized or performed.



