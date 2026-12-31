# Alynt Drime Backups Uploader Implementation Plan

## Backup Completion And Drime Upload Status

Show an at-a-glance summary near the top of the Uploader admin page for each
configured or observed source. Pair the latest backup known to the uploader
with its own Drime upload status and use UTC for timestamps.

- Use the server runner manifest's archive completion evidence. An upload
  timestamp, file modification time, or backup start time cannot establish
  when the backup finished.
- For WPvivid, use completion evidence correlated to the same backup when
  available. Require all expected parts of a split set to be confirmed in
  the same Drime folder before reporting the full upload. Keep unverified
  times unknown.
- Use queue, failure and upload evidence to distinguish pending, partial,
  failed and completed uploads. Newer known work must not inherit the upload
  status of an older backup. For other producers without completion evidence,
  retain the distinction between an unknown time and a confirmed upload.
- Publish optional redacted per-source evidence in the existing health
  response. Preserve existing counters, freshness and polling contracts.
- Verify the admin display and status response with server and WPvivid
  evidence before proceeding with the separate Dashboard follow-up.

The admin summary uses records the uploader has already seen in the queue or
registry. The optional redacted object is `backup_sources.<source>.latest_backup`.
It contains `completion_state` (`complete` or `unknown`), `completed_at`,
`upload_state` and `uploaded_at`. Times are Unix seconds, with zero meaning
unknown or unconfirmed. The upload states are `uploaded`, `file_uploaded`
(a WPvivid file whose full set is unverified), `partial`, `queued`, `failed`,
and `unconfirmed`. A duplicate-name skip does not establish a new upload.
WPvivid list evidence can establish completion while leaving the time unknown.

Plugin Tester browser acceptance covered distinct server completion and upload
times, a newer queued server package, and partial and complete WPvivid split
sets. The admin rows matched the Uploader status for each case. The failed
registry now preserves runner manifest timing when it is present at failure.

## Approved path-organization closeout — 2026-10-26

U1 Drime11, U2 admin13 and U3 producers10 are byte-identically moved; see the
[exact maps, source-scoped reviews, CI receipts and proof limits](REPOSITORY_ORGANIZATION_MIGRATION.md).
Sources2129300/2fb3489/24fed61 passed exact-head Quality40412785811/
40413498188/40414117502: each PHP7.4=2311/55847, PHP8.3=2311/55598,
no failures/skips; Node1987/1987 and all configured gates.125 loader entries
keep exact order; no protected-source/test/manifest rebaseline or runtime change.
Historical paths below are recorded-source citations; use the current map for
navigation rather than rewriting history. Kept/deferred219 includes and test/
proof/runner layouts remain unchanged. No whole-plugin readiness is refreshed.
Dashboard owns the return gate: unapproved Plugin Tester local-only Retention
Cleanup, Latest-Snapshot Preservation and Failure-Reporting Owned Proof.
Product count stays4/8; no site/SQL/native/backup/schedule/package/deploy authority.
V2.3 research below remains deferred, not resumed by organization.

## Current V2.3 Product/Threat-Model Rebaseline — 2026-10-26

Dashboard owns docs/V2_3_PRODUCT_THREAT_MODEL_REBASELINE.md. User-approved docs-
only reset parks the Windows-native supervisor/bootstrap/toolchain and related
model/native proof branch; old next-action instructions below are historical.
Rollback remains deferred/reserved/rejected, all existing source/test/profile
guards and unavailable entries unchanged. A1-A4 remain Unproven/Blocked for their
old native profile; no transfer of model receipts into runtime authority. Retain
meaningful auth/provenance/concurrency/recovery evidence and WP-Cron limitations.

Recommended next action: retain deferral; reopen only for a concrete operator
need beyond guarded reverse apply, then separately review one WordPress-native
design with explicit trust/writer/recovery/environment limits. No automatic
installation, new research batch, dependency, fixture, native or wiring change.

## V2.3 Protected Bootstrap / Read-Only Admission Feasibility Audit — 2026-10-26

Dashboard owns docs/V2_3_PROTECTED_BOOTSTRAP_ADMISSION_FEASIBILITY_AUDIT.md.
Confirmed Plugin Tester local-only; read-only preflight stops before staging:
execution unelevated, no qualified native compiler/SDK/artifact/bootstrap in
bounded discovery. Foundation/owned proof Blocked, no helper/worker/storage/
permission/native/wiring change. Next gated slice: Windows-native Build Toolchain
Provisioning and Read-Only Admission Artifact Build/Review, separate minimal stable
MSVC/Windows SDK installation approval and human consent; no admission execution.
A1-A4/native GO remain Blocked, no synthetic substitute or managed-runtime fallback.

## V2.3 Fixed Supervisor Windows Adapter / Protected Bootstrap Design — 2026-10-26

Dashboard owns docs/V2_3_FIXED_SUPERVISOR_WINDOWS_ADAPTER_BOOTSTRAP_DESIGN.md.
Repository-only design separates DATA receipts from native authority, specifies
fixed call/result ownership and exposes bootstrap/launch/cancellation prerequisites.
No helper/worker/storage/native/wiring changes; A1-A4/native GO stay Blocked.
Next gated slice: Plugin Tester local-only Protected Bootstrap Staging and Fixed
Read-Only Supervisor Admission Foundation/Owned Cleanup Proof, separate R3 exact
staging/permissions/human handoff/read-only execution/cleanup scope; no SAM or probe.
The safe-local plan lane stops here rather than adding low-value synthetic tasks.

## V2.3 Supervisor Intent/Cleanup-Journal DATA Foundation — 2026-10-26

See [owning foundation](V2_3_SUPERVISOR_JOURNAL_DATA_FOUNDATION.md). Separate pure
test-only fixed intent/event grammar, private identity/receipt lineage, bounded
model counters/epoch and ambiguous-intent quarantine/one-use cleanup continuation.
No OS adapter/auth/account/permission/storage/native/wiring change; all actual
authority flags stay false. Scoped93 tests/25 assertion-killed controls; A1-A4/
native GO remain Blocked. First local full Node assertion unexplained; two
unchanged1987-test repeats passed, not a claimed harness fix. Next gated slice:
repository-only Fixed Supervisor Windows Adapter and Protected Bootstrap
Integration Design, design-only; no physical execution or model-to-authority promotion.

## V2.3 Trusted Supervisor/Handoff Read-Only Audit — 2026-10-26

Dashboard owns docs/V2_3_TRUSTED_SUPERVISOR_HANDOFF_READ_ONLY_AUDIT.md. Existing
enabled distinct local-admin candidate now human-designated; static Program Files
parent candidate identified, no protected child/artifact created. Read-only local
metadata is not logon/elevation/denial/cleanup proof. No helper, worker, storage,
account/permission, native execution or wiring change; A1-A4/native GO stay Blocked.
Next gated slice: local-only Supervisor Intent and Cleanup-Journal DATA Safety
Foundation, in-memory only, with actual OS/IO/permission authority disabled.

## V2.3 Elevated Owned-Principal Supervisor Handoff Design — 2026-10-26

Dashboard owns docs/V2_3_ELEVATED_OWNED_PRINCIPAL_SUPERVISOR_DESIGN.md. Design-only
protected handoff, finite supervisor/probe authority, exact identity and ambiguous-
creation/quarantine/cleanup-only contract; no generic elevated execution channel.
No helper/worker/storage/OS/site/native/wiring change or physical proof. A1-A4/
native GO remain Blocked. Distinct trusted administrator/bootstrap availability is
unresolved; same-identity UAC separation is insufficient. Next gated slice: Plugin
Tester local-only Trusted Supervisor Identity and Protected Handoff Read-Only
Feasibility Audit, no authentication/UAC/SQL/fixture/permission changes. Do not
substitute further synthetic modeling before that actual feasibility decision.

## V2.3 Source-Image Ownership Feasibility Preflight — 2026-10-26

Dashboard owns docs/V2_3_SOURCE_IMAGE_OWNERSHIP_FEASIBILITY_AUDIT.md. Confirmed
local-only read-only preflight found no effective Administrator/SYSTEM authority
or reviewed elevated provisioning/cleanup supervisor. Blocked before any principal/
permission fixture creation; no physical denial/cleanup proof. No helper, worker,
storage, native execution or wiring change; A1-A4/native GO remain Blocked. Next
gated slice: repository-only Elevated Owned-Principal Supervisor and Cleanup
Handoff Design, not another synthetic-maintenance batch or implicit UAC approval.

## V2.3 Setup Observation Admission and Source-Ownership Closure Design — 2026-10-25

Dashboard owns docs/V2_3_SETUP_OBSERVATION_ADMISSION_SOURCE_OWNERSHIP_DESIGN.md.
Design-only: source graph/lease/profile/lifetime domains and separate-principal
sealed-image candidate; no actual helper/worker/storage/permissions/native/wiring
change. All A1-A4/native GO remain Blocked. Next gate is Plugin Tester local-only
Fixed Source-Image Ownership Feasibility and Denial Proof, explicit R3 disposable
filesystem/principal/permission fixtures, no WordPress/database execution.

## V2.3 Setup Wire Grammar and Profile Residuals — 2026-10-25

See [owning design/batch](V2_3_WPDB_SETUP_WIRE_FOUNDATION.md). Finite synthetic-only
packet/result/request/provenance tasks; no negotiated native-profile assertion or
old-mask translation. Ordinary-EOF fixture subset is separate from actual driver
compatibility. Plan advances the source/result boundary; A1-A4/native GO remain
Blocked. No actual worker, storage, authentication or production wiring change.

Tasks1-8 complete the bounded framing/OK/mode/request/command-owner/semantic/
dormancy lane; source-scoped exact-head CI evidence lives in toolkit records.
Next: repository-only Fixed Genuine Setup Observation Admission and Source-
Ownership Closure Design, before any actual session/native qualification.

## V2.3 Genuine wpdb Setup DATA Foundation — 2026-10-25

See [owning foundation](V2_3_WPDB_SETUP_DATA_FOUNDATION.md). Eight finite safe-local
tasks model fixed source/evidence identities, fresh/post-connect setup, typed
mode branches, later schema selection, original-context lifetime, separate cost
units/terminal join, semantic controls and static dormancy. No actual parser,
worker/storage/auth/native/wiring change. Plan advances the approved successor
DATA contract; A1-A4/native GO remain Blocked, not solved by synthetic completion.
Next: repository-only Genuine wpdb Setup Wire Grammar and Profile Residual Design,
before a successor decoder or separately approved owned native proof.

## V2.3 Genuine wpdb Session/Setup and Source-Rebaseline Design — 2026-10-25

Dashboard owns docs/V2_3_GENUINE_WPDB_SESSION_SETUP_REBASELINE_DESIGN.md. Design
only: versioned source/setup/result domains, genuine post-connect database
selection, explicit mode-result branches and bounded source-claim carry-forward.
No parser/worker/storage/native/wiring changes or actual profile admission.
Plan advances a separate successor contract; A1-A4 stay Blocked. Next gate:
local-only Genuine wpdb Source-Profile Catalog and Setup Admission DATA Safety
Foundation, synthetic primitive contexts/events/clocks only, no SQL/packet parsing.

## V2.3 Fixed Projection Session/Profile Read-Only Audit — 2026-10-25

Dashboard owns docs/V2_3_PROJECTION_SESSION_PROFILE_READ_ONLY_AUDIT.md. Confirmed
Plugin Tester source/configuration-only audit: genuine wpdb uses post-connect
database selection/setup, unlike the unchanged synthetic profile. Current file/
metadata markers7.1.3/PHP8.5.12 need rebaseline, not inferred wire/auth proof.
No worker/parser/storage/native/wiring change; all A1-A4 remain Blocked. Next
gate: design-only Genuine wpdb Session/Setup Profile and Source-Rebaseline Design.

## V2.3 Projection Observer Adapter Safe-Local Batch — 2026-10-25

Dashboard owns docs/V2_3_PROJECTION_OBSERVER_ADAPTER_DESIGN.md. Eight finite
repository-only tasks progress detached bytes/session/ordered-credit/closure/
resource modeling and adversarial/readiness evidence. Actual worker/storage/
native execution and wiring unchanged; A1-A4/native observation still Blocked.
Task1 specifies the contract; no actual observer attachment authorized.
Tasks2-8 implement/test the fixed synthetic composition with11 semantic guard
controls and final static dormancy/readiness reconciliation; exact-head CI for
each commit is tracked source-scoped in toolkit evidence. Native NO-GO remains.
Next gate: Plugin Tester local-only Fixed Projection Session/Profile Read-Only
Feasibility Audit, exact target confirmation, before any owned native proof.

## V2.3 Socket-Free Projection Zero-Row / Provenance Foundation — 2026-10-25

See [owning foundation](V2_3_PROJECTION_ZERO_ROW_PROVENANCE_FOUNDATION.md).
Fixed one-column ordinary-EOF response and exact selected request/private-context
decoder, synthetic bytes/virtual clocks only; positive and adversarial controls.
Plan advances narrow response/provenance modeling, not native observation or
A1-A4 closure. Worker/storage/native/wiring unchanged. Next gated slice: design-only
Fixed Projection Observer Adapter and Session Provenance Integration Design.

## V2.3 Driver/Session Observation and Provenance Design — 2026-10-25

Dashboard owns docs/V2_3_DRIVER_SESSION_OBSERVATION_PROVENANCE_DESIGN.md.
Design-only reuse limits/provenance chain for actual command/result observation;
existing model, relay/witness, native worker/storage/wiring remain untouched.
Implementation-plan progress: feasibility specified, native observation still
Blocked. Next: local-only Socket-Free Projection Zero-Row Response and Provenance
Safety Foundation, synthetic bytes/contexts/virtual clocks only, before real integration.

## V2.3 Socket-Free Distinct Absence and Cost Ledger — 2026-10-25

See [owning foundation](V2_3_DISTINCT_ABSENCE_COST_LEDGER_FOUNDATION.md). Test-only
synthetic event accounting follows the revised admission design; fixed catalog,
distinct names/results and separate cost lanes, not native proof. Actual worker,
storage, native execution and production wiring remain untouched. A1-A4 still open.
Eight implementation/test-support/review slices completed the fixed model, with
distinct named result credit and independent cost lanes; not physical admission.
Next: repository-only Driver/Session Observation Feasibility and Provenance
Integration Design before any actual observer/worker or native proof changes.

## V2.3 Revised Read/Absence and Driver Cost Admission Design — 2026-10-25

Dashboard owns docs/V2_3_REVISED_PROJECTION_READ_ABSENCE_DRIVER_COST_DESIGN.md.
Design-only distinct-name successful absence, conditional1+D/2+D option arithmetic
and separate driver/session/replay namespaces. Existing eight-key worker, v1/v2
helpers/counters, storage/native execution/production wiring remain unchanged.
Implementation-plan progress: admission contract specified, not physical GO.
Next: local-only Socket-Free Distinct Absence and Cost Ledger Safety Foundation,
synthetic values/virtual clocks only, before any native qualification request.

## V2.3 Versioned Sidebar-Absence Model — 2026-10-25

See [owning foundation](V2_3_SIDEBAR_ABSENCE_MODEL_FOUNDATION.md). Repository-only
successor to dashboard's residual decision: new fixed29P/8N model, not a silent v1
change. Present/hidden rows, actual worker and production wiring remain unchanged.
Implementation-plan progress: missing sidebar dependency modeled, not native GO;
full A1-A4 source/lifetime/cost/installed ownership still unresolved.
Eight implementation/test-support/review tasks complete the versioned model;
actual native worker remains unchanged. Next: repository-only Revised Projection
Read/Absence and Driver Cost Admission Design, before any physical qualification.

## V2.3 Pinned Bootstrap Reachability / Lifetime / Effect-Cost Audit — 2026-10-25

Dashboard owns docs/V2_3_PINNED_BOOTSTRAP_REACHABILITY_LIFETIME_COST_AUDIT.md.
Public-source-only immediate-root/factory/dispatch/lifetime ledger and finite
115-entry block family/17 support rows/15 attribute callbacks/88 icon registration
subtotals;not complete source/heap/request bounds. Tentative date-option chain
disproved,so no P/N widening. A1-A4 keep full call/lifetime/resource/source-owner
admission unresolved;actual eight-key worker,model helpers/tests/budgets unchanged.

Implementation-plan progress:R2 audit evidence advances,not native GO. Next gated
slice:design-only V2.3 Bootstrap Closure Completion and Resource Admission Decision,
before any harness/native revision. Storage writes,native execution and production
wiring remain disabled;no package/release/deploy or compatibility change.

## V2.3 Include / Object-Lifetime / Resource Closure Design — 2026-10-24

Dashboard owns docs/V2_3_BOOTSTRAP_INCLUDE_LIFETIME_RESOURCE_CLOSURE_DESIGN.md.
Design-only artifact/edge/callback/lifetime/cost obligations;fresh public7.1.2
archive1512 PHP files supersedes1900 discovery count,not the unchanged synthetic
counter domain. Eleven root constructor sites/twelve destructor-definition files
are seeds,not a complete lifetime/source/peak-resource certificate. Existing
eight-key worker/operator and catalog/transcript helpers remain untouched.

Implementation-plan progress:R2 closure design advances,complete audit/native
qualification still Blocked. Recommended next gated slice:repository-only V2.3
Pinned Bootstrap Reachability, Lifetime and Effect/Cost Audit,public text only
before any native revision. No code/tests/config/version/storage/native/wiring
change;keep grants/activation/rollback disabled. No package/release/deploy.

## V2.3 Fixed Projection Catalog / Shutdown Transcript Foundation — 2026-10-24

Approved R2, isolated tests only. [Owning record](V2_3_FIXED_PROJECTION_SHUTDOWN_FOUNDATION.md)
documents the compiled29P/7N/32-row model and sticky canonical shutdown transcript.
Both cases/all six close/EOF orders pass only with normal modeled core/cache
completion, sole bounded candidate and original deadline; no authority is granted.
Permanent PHP/Node negatives plus source-backed guard controls prevent vacuous
always-unavailable success. Actual eight-key operator/worker and production files
are unchanged; no WordPress/SQL/site/native/storage operation or release.

Implementation-plan progress:R2 candidate contracts implemented,not full source/
resource/native qualification. Recommended next gated slice:design-only V2.3
Complete Bootstrap Include, Object-Lifetime and Resource Closure Design, before
any expanded native proof. Keep storage writes/native execution/wiring disabled.

## V2.3 Fixed Theme-Mode Projection / Full-Shutdown Evidence Design — 2026-10-24

Dashboard owns docs/V2_3_THEME_MODE_PROJECTION_SHUTDOWN_EVIDENCE_DESIGN.md.
Design only:fixed29P/7N/32 owned options rows,synthetic1779 value bytes;fifteen
support callbacks/three metadata transforms and empty-provider branch reviewed.
Keep fences through teardown;post-core candidate includes cache close,parent
acceptance requires process/EOF plus preservation/cleanup. No early close/reset,
exit0-only success,late-query allowance or canary/budget reduction.

Implementation-plan progress:R2 evidence contract designed,not harness/native
implementation. Remaining full source/object-lifetime/resource/physical and
authenticated HTTP/minimum-version qualification Blocked. Recommended next gated
slice:local-only V2.3 Fixed Projection Catalog and Shutdown Transcript Safety
Foundation,in-memory/virtual-clock and isolated API tests only. Existing eight-key
worker,actual constants/auth/storage/native/wiring/grants/activation/rollback
untouched/disabled;no new fixture/account/site authority or package/deploy.

## V2.3 Theme-Mode Bootstrap Catalog / Resource Review — 2026-10-24

Dashboard owns docs/V2_3_THEME_MODE_BOOTSTRAP_CLOSURE_CATALOG.md. Repository-only
review traces phase/effect families,provisional29P/7N domains and exact widget/
cron prerequisites.29 present values +two canaries +owner marker exhaust actual
32-row cleanup ceiling;no64-name policy expansion. Current worker observes and
closes before natural shutdown,so no full-shutdown proof. No new unavoidable
writer established;remaining dynamic/include/factory/resource closure is open.

Implementation-plan progress:R2 gains concrete catalog/resource constraints,
not a qualified profile. Recommended next gated slice:design-only V2.3 Fixed
Theme-Mode Projection and Full-Shutdown Evidence Design before any harness/native
revision. Eight-key worker,actual constants,storage,native execution and production
wiring unchanged;grants/activation/rollback disabled. No fixture/site authority,
package/release/deploy or declared-minimum change.

## V2.3 Theme Development Profile Decision / Closure Revision — 2026-10-24

Dashboard owns docs/V2_3_THEME_DEVELOPMENT_PROFILE_CLOSURE_DESIGN.md.
Design-only candidate:fixed private7.1.2 theme mode plus absent owned content;
known pattern writer avoided under exact predicates,not a global write-free flag.
Existing-theme cached arrays can delete;theme-JSON cache bypass increases closure/
resource obligations.1900 public PHP entries/seven direct-reference files scanned;
limited6.0 source differences do not qualify6.0 or change plugin minimums.

Implementation-plan progress:R2 profile decision designed,not implemented. Next
action:repository-only Theme-Mode Bootstrap Closure Catalog and Resource Review
before any harness/native proposal. Actual eight-key worker/constant/policy,
storage/wiring/grants/activation/rollback unchanged;no new fixture/site scope.

## V2.3 Bootstrap Closure: Absent-Theme Pattern Cache NO-GO — 2026-10-24

Dashboard owns docs/V2_3_BOOTSTRAP_CLOSURE_PATTERN_CACHE_NO_GO.md.
Source-only review rejects unchanged absent-content/default-mode completion:
nonempty core theme-path list -> nonexistent-theme cache-read refusal -> empty
pattern-cache writer. Adding/preseeding option rows cannot remove that veto.
This is a later static branch,not a newly observed worker failure;no native run.
Exhaustive transitive catalog and full bootstrap/profile qualification not earned.

Implementation-plan progress:R2 reaches a specific profile decision. Recommended
next gated slice:design-only V2.3 Core-Supported Theme Development Profile Decision
and Bootstrap Closure Revision(R2),fixed private-worker theme mode/full effect
review before implementation. No actual source-policy/constant/fixture/config/
storage/native/wiring or version change;grants/activation/rollback disabled.
No new account/permission/site scope or package/release/deploy authorized.

## V2.3 Complete Bootstrap Read/Absence / Write-Free Design — 2026-10-24

Dashboard owns docs/V2_3_COMPLETE_BOOTSTRAP_READ_ABSENCE_WRITE_FREE_DESIGN.md.
Finite present/absent/denied domains,source/effect closure through shutdown and
preconditioned synthetic cron/widget/theme/transient state are specified,not
implemented. Twelve recorded core hashes match public7.1.2;no current site access,
WordPress/SQL/native experiment,storage/fixture/permission/wiring or version change.

Implementation-plan progress:R2 contract design advances;actual catalog/profile
readiness remains Blocked. Next action:one repository-only source-complete closure
catalog and fixture-prerequisite review before any proposed owned profile/proof.
No generic DATA seal or one-key retries;unknown closure/effect/budget is NO-GO.
Storage writes,native execution,wiring,feature grants/activation/rollback disabled;
no package/release/deploy. Historical proof/checksum/readiness records unchanged.

## V2.3 Core Projection Audit-First Stop — 2026-10-24

Dashboard owns docs/V2_3_CORE_PROJECTION_PREPROVISION_DEPENDENCY_AUDIT.md.
The confirmed-target source audit rejects finite nine-key bootstrap completion:
additional hack_file/permalink_structure reads and conditional cron-registration
writes. Stop-before-provisioning condition applied;no SQL,WordPress/native proof,
account/view/fixture or actual source-policy/production wiring change. Historical
994-check proof is not rerun. No new cleanup or preservation checksum claim.

Implementation-plan progress:R2 candidate NO-GO/native qualification Blocked.
Recommended next gated slice:design-only V2.3 Complete Bootstrap Read/Absence
Contract and Write-Free Profile Feasibility Design,full graph and write-path
decision before any new owned experiment. Storage writes,native execution,wiring,
feature grants,activation/rollback disabled. No release/package/deploy.

## V2.3 Fixed Core Projection Dependency Manifest Design — 2026-10-24

Dashboard owns docs/V2_3_FIXED_CORE_PROJECTION_DEPENDENCY_MANIFEST_DESIGN.md.
Autonomous batch task2 fixes the successor design to a finite nine-key candidate,
bounded synthetic values,both0/1 branches and actual-core dependency audit before
provisioning. Existing eight-key scripts,credentials/views/query guards,production
loading and versions remain unchanged. No native/auth/storage operation performed.

Implementation-plan progress:R2's dependency decision advances,not completed
bootstrap/HTTP/auth/profile readiness. Next meaningful gated slice:Plugin Tester
local-only V2.3 Fixed Core Projection Dependency Manifest and Cold Bootstrap Owned
Qualification / Cleanup Proof(R2),with actual-core read-only audit before any
approved owned accounts/views/fixture change and fresh proof. Stop on further
dependencies rather than an allowlist-growth loop. Admission,wiring,feature grants,
activation/rollback disabled,R3-R7 independent. No package/release/deploy.

## V2.3 Owned Read-Only Core Projection / Privilege Proof — 2026-10-24

See [owning proof](V2_3_READ_ONLY_CORE_PROJECTION_OWNED_PROOF.md).
Explicit R3/exact Plugin Tester local-only confirmation;after two documented
setup repairs/owned cleanup,fresh ordered4groups994checks pass. Limited invoker
safe reads/13 actual engine denials,locked SELECT-only definer,unsafe-view assertion
kill and cold genuine bulk/fallback cache provenance. All77 application and existing
permission-table checksums match;4views/2accounts/3tables previewed/removed.
No actual application state,owner availability,production wiring or version change.

Implementation-plan progress:R2 projection containment is earned for owned fixtures,
but genuine7.1.2 bootstrap stops at unapproved wp_attachment_pages_enabled after
1/2 safe queries. No HTTP/auth/owner or WP6 runtime qualification. Recommended next
gated slice:design-only V2.3 Fixed Core Projection Dependency Manifest and Cold
Bootstrap Completion Design,before enlarging the fixed8-key contract or more native
runs. Keep storage writes,admission,wiring,feature grants/activation/rollback off;
R3-R7 independent. No package/release/tag/deploy.

## V2.3 Pre-Owner Read Contract / Isolated Auth Profile Design (R2) — 2026-10-24

Dashboard owns docs/V2_3_PRE_OWNER_READ_CONTRACT_ISOLATED_AUTH_PROFILE_DESIGN.md.
Retain strict protected-value containment and Unsupported ordinary routes;choose
one owned read-only projection test candidate,not a PHP cache/filter shortcut.
Fixed positive-key views,populated canaries,separate DB principals and root-secret
erasure from worker environment need actual capability proof. Current owner/fences,
proof scripts,source limits,production load graph and versions are unchanged.

Implementation-plan progress:R2 now has a concrete isolated-profile boundary and
privilege-proof gate. Recommended next gated slice:Plugin Tester local-only V2.3
Owned Read-Only Core Projection Feasibility and Privilege-Denial Proof(R2),including
owned source tables/views,TWO disposable DB principals,permission setup and exact
cleanup after fresh target confirmation. No site/database/native operation in this
design;admission/wiring/feature grants/activation/rollback disabled,R3-R7 independent.

## V2.3 Pre-Owner Bootstrap Containment Owned Proof (R2) — 2026-10-24

See [owning proof](V2_3_PRE_OWNER_BOOTSTRAP_CONTAINMENT_OWNED_PROOF.md).
Confirmed Plugin Tester local-only;two owned canary profiles208checks,real safe
read and assertion-killed guard-removal controls,actual all-options fallback.
Strict early denial stops WordPress7.1.2 installation check before route/auth/owner;
zero request data queries/cached protected values. All77 application checksums
unchanged;owned tables previewed/removed,core/config/owner hashes preserved.
No actual HTTP authentication/profile or WP6.0 runtime qualification claimed.

Implementation-plan progress:R2 bootstrap feasibility advances;genuine routing
is Blocked by the bulk-options dependency,not an unavailable-owner success.
Recommended next gated slice:design-only V2.3 Pre-Owner Bootstrap Protected-Read
Contract and Isolated Authentication Profile Design(R2). No further native proof
or policy widening before that decision;admission/wiring/grants/activation/rollback
disabled,owner10s/20s unchanged,R3-R7 independent. No version/release/deploy change.

## V2.3 Fixed Profile Admission / Genuine HTTP Integration Design (R2) — 2026-10-24

Dashboard owns docs/V2_3_FIXED_PROFILE_ADMISSION_GENUINE_HTTP_INTEGRATION_DESIGN.md.
Fixed probe versus genuine route/header/cookie parity,nontransferable deployment
assurance,earliest bootstrap/cache containment and WP6.0 fallback/canary evidence
are now explicit. Existing owner/reader/ingress/fences and scripts remain unchanged;
no WordPress/database/HTTP/native experiment,configuration,production wiring or
version change. Source safety OptionA confirms clean f5b0b9b and existing clean
post-proof archive;no new archive,checkpoint or restore apply for this docs slice.

Implementation-plan progress:R2 design advances,not profile/admission or real HTTP
auth qualification. Recommended next gated slice:Plugin Tester local-only V2.3
Pre-Owner Bootstrap Read-Containment and Route Feasibility Owned Proof(R2),with
fresh exact target/owned fixture/canary/user/config/listener/process cleanup scope.
No all-SELECT/name-only counter shortcut or blocked-route-as-success. Keep literal
entry_available=false,initial10s/original20s,production/native feature/grants/
activation/rollback disabled;R3-R7 remain gated.

## V2.3 Disposable Fixed HTTP/CGI Owned Integration Proof (R2) — 2026-10-24

See [owning proof/review record](V2_3_HTTP_CGI_OWNED_INTEGRATION_PROOF.md).
Original-epoch process/transport credit,one-request actual HTTP events and shared
exact fixture cleanup support an explicit Windows-only operator. Source-scoped
canonical reviews fixed late errors/partial-creation recovery and added semantic
guard controls. A recorded pipeline-accounting failure had fully verified cleanup;
after a source-backed correction,fresh ordered12-case proof passed. Connection
through cleanup3554..6154ms,existing service/configuration identities preserved.
No WordPress/SQL/application state,production/native feature or version change.
Full local Node972/972 at concurrency2;default Windows pipe flakiness recorded,
not suppressed. Exact-head per-task CI is recorded in toolkit publication closeout.

Implementation-plan progress:R2 gate B standalone experimental framing/resource/
worker-settlement evidence advances,not ordinary profile or genuine HTTP owner
qualification. Next gated slice:design-only V2.3 Fixed Profile Admission and Genuine
Closed-Entry HTTP Integration Design(R2),resolving remaining wire/profile/GET-POST
parity,private admission and pre-owner/WP6.0 bootstrap containment first.
entry_available=false,original owner10s/20s,production wiring/grants/activation/
rollback unchanged;R3-R7 remain gated. No package/release/deploy or source churn
to manufacture additional tasks after the eight-task milestone.

## V2.3 Socket-Free HTTP/CGI Source Preparation (R2) — 2026-10-23

See [owning record](V2_3_SOCKET_FREE_HTTP_CGI_SOURCE_PREPARATION.md). Tasks5-8 add
original-epoch accounting,strict header policy,bounded raw body and fixed CGI
handoff with source-scoped error/performance/edge/adversarial/final security review.
62 new isolated tests,ten assertion-killed controls,936 full Node tests;no timer,
process,HTTP/native execution or production path. Per-task exact-head CI is in
toolkit closeout;five requested tasks reach original batch8/8 after verification.

Implementation-plan progress:R2 gate B source preparation milestone reached;
physical HTTP/profile qualification stays Blocked. Recommended next gated slice:
isolated disposable fixed HTTP-to-CGI supervision no-fault/resource-limit and owned
cleanup proof(R2),with explicit temporary configs/listeners/processes/files scope.
Keep entry_available=false,original owner budgets/native feature/wiring unchanged,
R3-R7 gated. No further source churn or package/release before operational evidence.

## V2.3 Dedicated Buffered HTTP/CGI Supervision Design (R2) — 2026-10-23

Dashboard owns docs/V2_3_DEDICATED_BUFFERED_HTTP_CGI_SUPERVISION_DESIGN.md.
Task4 selects original-epoch,strict header,bounded body and fixed synthetic CGI
handoff support for a separately approved disposable proof. No new listener,
process,WordPress/storage/native feature or production registration operation.

Implementation-plan progress:R2 gate B source preparation advances;continue four
worthwhile safe-local support tasks in the approved remaining-five batch. Physical
HTTP/profile qualification remains Blocked;entry_available=false,wiring/native
feature execution off,R3-R7 gated. No release/package/deploy or protocol enablement.

## V2.3 Isolated CGI Termination / Cleanup Proof (R2) — 2026-10-23

See [owning proof](V2_3_ISOLATED_CGI_TERMINATION_OWNED_PROOF.md). Final ordered5
standalone CGI cases pass:no-fault,refusal,native fatal,disconnect and incomplete
input. Actual worker exit is separately supervised/verified;fatal/disconnect do
not imply exit. All owned console/listener/process/file cleanup completed;10
existing config hashes/5 listener identities unchanged. No WP/SQL/application work.

Implementation-plan progress:R2 gate B isolated settlement feasibility advances,
not full HTTP/profile/root qualification. Batch3/8 after exact-head publication;
next meaningful gated product/ops decision:design-only V2.3 Dedicated Buffered
HTTP/CGI Supervision and Pre-Root Resource Profile Design (R2). Keep original
budgets,entry_available=false,native feature execution/wiring off,R3-R7 gated.

## V2.3 Buffered Input Profile Feasibility Analysis (R2) — 2026-10-23

Dashboard owns docs/V2_3_BUFFERED_INPUT_PROFILE_FEASIBILITY_REVIEW.md. Confirmed
read-only profile/configuration/process analysis complete;no SQL,HTTP probe,
fixture/configuration/service mutation or executable change. Timer/platform/build
semantics do not qualify current generated limits/shared CGI worker settlement.

Implementation-plan progress:R2 gate B analysis complete,operational qualification
Blocked on isolated disposable CGI-profile bounded termination/owned cleanup proof.
That concrete temporary-configuration/listener/process/controlled-timeout scope
needs approval;not another read-only planning task. entry_available=false,
native execution/production ingress/wiring unchanged,R3-R7 gated.

## V2.3 Buffered Closed-Entry Reader Foundation (R2) — 2026-10-23

See [owning record](V2_3_BUFFERED_CLOSED_ENTRY_READER_FOUNDATION.md). Existing
private reader selects strict buffered metadata without seeking/reopening;15
new isolated cases,five assertion-killed controls,forward-only/admission source
invariants. entry_available=false,production loader/hooks and native gates unchanged.
No actual authentication/storage/WordPress/HTTP/native/configuration operations.

Implementation-plan progress:R2 gate A advances,not supported server profile or
integrated HTTP root. Next meaningful gated slice:Plugin Tester local-only V2.3
Buffered Input Profile Qualification Feasibility and Owned Cleanup Proof (R2),
hard IO/worker settlement feasibility first;no unchanged benign-probe loop or
maintenance churn. Production NO-GO,R3-R7 gated;exact operational scope needs approval.

## V2.3 Buffered Input / Genuine HTTP Integration Design (R2) — 2026-10-23

Dashboard owns docs/V2_3_BUFFERED_INPUT_GENUINE_HTTP_INTEGRATION_DESIGN.md.
Forward-only buffered candidate is distinct from qualified framing/resources/
worker settlement and genuine same-source Tools GET/admin-post owner roots.
Existing private reader/entry_available=false unchanged;no source,auth,storage,
HTTP/WordPress/native/configuration or production-ingress operation in this design.

Implementation-plan progress:R2 integration decisions advance;profile and actual
HTTP roots remain Blocked,production NO-GO,R3-R7 gated. Recommended next gated
slice:local-only V2.3 Buffered Closed-Entry Reader and Profile-Admission Boundary
Safety Foundation (R2),isolated API/IO only with actual authentication/storage/
native execution/production ingress/wiring disabled and entry_available=false.

## V2.3 Closed-Entry Genuine Auth / Input-Profile Owned Proof (R2) — 2026-10-23

See [owning proof](V2_3_CLOSED_ENTRY_GENUINE_AUTH_INPUT_PROFILE_OWNED_PROOF.md).
17 genuine-core helper cases/8963 checks pass on owned disposable tables;51
tables and HTTP stub removed,all77 application checksums unchanged. Four bounded
HTTP observations find seekable=true;current reader requires false and correctly
refuses. Broad server/input time limits do not prove the required bounded profile.
No runtime/guard/source-seal,configuration or production-ingress change.

Implementation-plan progress:R2 genuine helper/auth/cleanup evidence advances,
not integrated HTTP root or genuine Tools routing;input-profile support Blocked,
production NO-GO,R3-R7 gated. Recommended next gated slice:design-only V2.3 Buffered
Input Profile and Genuine Closed-Entry HTTP Integration Design (R2),not a guard
waiver or server change. Keep writes,native execution,wiring and ingress disabled.

## V2.3 Fixed Closed-Entry Owner / Bounded Reader Foundation (R2) — 2026-10-23

See [owning source-scoped record](V2_3_FIXED_CLOSED_ENTRY_OWNER_READER_FOUNDATION.md).
Actual fixed private POST/GET owner, original identity/transport/deadlines,
request-wide consumption/poisoning, bounded one-open raw reader and role-only
fences. Positive isolated API/IO tests and thirteen semantic controls; no actual
WordPress/auth/cache/storage/native operations. Existing source seals and public/
native unavailable boundaries unchanged; no loader/hooks or production wiring.

Implementation-plan progress:R2 source/protocol foundation advances, not genuine
auth/HTTP input-profile support; production NO-GO, R3-R7 gated. Recommended next
gated slice:Plugin Tester local-only V2.3 Fixed Closed-Entry Owner Genuine
Authentication and Input-Profile Feasibility / Owned Cleanup Proof (R2), with
exact target/owned user-fixture confirmation. Production ingress stays disabled.

## V2.3 Fixed Closed-Entry Owner / Raw Reader Design (R2) — 2026-10-23

Dashboard owns docs/V2_3_FIXED_CLOSED_ENTRY_OWNER_RAW_READER_DESIGN.md. Dedicated
fixed owner earns bounded raw/metadata facts and pins original identity across
callbacks;request-wide consumption,strict read/EOF/error/close budgets,separate
GET issuer without weakening POST guards. Actual server/SAPI support requires
separate proof. This slice changes docs only,not source,auth,IO or native gates.

Implementation-plan progress:R2 owner/reader decisions selected,not genuine
HTTP/auth/profile proof;production NO-GO,R3-R7 gated. Recommended next gated slice:
local-only V2.3 Fixed Closed-Entry Owner and Bounded Reader Safety Foundation
(R2),isolated API/IO tests only;real auth,storage/native execution,wiring remain off.

## V2.3 Closed Entry Ingress / Request-Policy Foundation (R2) — 2026-10-22

See [owning source-scoped record](V2_3_CLOSED_ENTRY_INGRESS_POLICY_FOUNDATION.md).
Dormant strict four-field raw/POST parser preserves original slashed domain
strings;separate fixed GET/POST policy DATA model consumes/refuses/erases and
projects diagnostic-only values. Positive fixtures,aligned C1 RED/GREEN and
twelve in-memory semantic controls;no actual authentication/storage/native work.
Loader/hooks,public facades and native availability remain unchanged/disabled.

Implementation-plan progress:R2 ingress/policy model advances,not genuine owner
or HTTP/auth proof;production NO-GO,R3-R7 gated. Recommended next gated slice:
local-only V2.3 Fixed Genuine Closed-Entry Request Owner and Bounded Raw Reader
Integration Design (R2),design-only;keep writes,native execution and wiring off.

## V2.3 Real Authenticated Closed Entry Policy Design (R2) — 2026-10-22

Dashboard owns docs/V2_3_REAL_AUTHENTICATED_CLOSED_ENTRY_REQUEST_POLICY_DESIGN.md.
Future local authenticated admin-post POST only,strict unique wire form,bounded
raw ingress/one domain unslash,separate GET small-nonce issuer and four original
nonce domains. No actual public registration/native entry/wiring or source change.
Nonce/latch is not cross-HTTP replay protection;R3/R5 remain prerequisites.

Implementation-plan progress:R2 policy selected,not implemented;R1 fixed local
proof retained,production NO-GO,R3-R7 gated. Next gated slice:local-only V2.3
Closed Entry Ingress and Request-Policy Safety Foundation (R2),synthetic bytes/
isolated API tests only;actual authentication,WordPress/storage/native execution,
hooks/loader/wiring,grants,activation and rollback remain disabled.

## V2.3 Blocker Rollback Correction / Joined Proof — 2026-10-22

See [owning proof](V2_3_BLOCKER_ROLLBACK_ACK_CORRECTION_OWNED_PROOF.md). Read-only
discovery reproduces CAST autocommit as ON;fixed numeric projection keeps exact
true acknowledgement/string1/string0 guards.13 actual-branch PHP regressions.
ONE fresh ordered proof passes:genuine266/11,original/integrated no-fault960/24,
selected/released960/24,held936/22 with exact1205/rollback refusal,not success.
Both actual waits/rollback acknowledgements/cleanup pass;77 checksums unchanged,
zero residue. Original guards/budgets/production wiring untouched.

Implementation-plan progress:R1 combined contention/failure acceptance satisfied
for fixed local composition;production NO-GO,R2-R7 gated. Next gated slice:
local-only V2.3 Real Authenticated Closed Entry Surface and Request Policy Design
(R2),design-only;keep writes,native execution,public wiring/grants/activation/
rollback disabled. Do not continue with generic maintenance or a patch release.

## V2.3 Cache-Aware Exact-Wait Owned Attempt — 2026-10-22

See [owning proof](V2_3_CACHE_AWARE_EXACT_WAIT_OWNED_PROOF.md). Fresh genuine266/11,
original/integrated no-fault960/24 each and selected uncertain960/24 pass. One
released attempt observes the exact owned wait and original960/24 successful
barrier path,but blocker rollback verification refuses. Combined proof Blocked;
held NOT RUN,no retry. Independent cleanup/77 checksums preserved,zero residue.

Implementation-plan progress:R1 actual wait advances,complete released/held
acceptance Blocked,R2-R7 NO-GO. Next gated slice:Plugin Tester local-only V2.3
Harness-Only Blocker Rollback Acknowledgement Diagnostics/Correction and One Fresh
Ordered Qualification/Owned Cleanup Proof,with fresh prerequisites. Cause not yet
established;preserve guards,budgets,state and disabled production wiring.

## V2.3 Cache-Aware Native No-Fault Integration — 2026-10-22

See [owning proof](V2_3_CACHE_AWARE_NO_FAULT_OWNED_PROOF.md). Separate successor
preserves historical native seal/owner/guards/limits. Fresh guard266/11,original
no-fault960/24 and ONE integrated no-fault960/24 pass. Actual forwarded safety
credit,17 cache-spaced queries and honest no-match expiry;not actual wait/uncertain
qualification. Owned fixtures/listeners/processes removed;77 checksums unchanged.

Implementation-plan progress:R1 private-stdio/relay no-fault evidence advances;
exact-wait/released/held qualification BLOCKED,R2-R7 NO-GO. Next gated slice:Plugin
Tester local-only V2.3 Cache-Aware Exact-Wait Released/Held Integration and One
Ordered Qualification/Owned Cleanup Proof,with fresh guard/no-fault prerequisites
and exact target/fixture confirmation. Wiring/activation/rollback disabled.

## V2.3 Socket-Free Cache-Aware Wait-Witness Foundation — 2026-10-22

See [owning record](V2_3_SOCKET_FREE_CACHE_AWARE_WAIT_WITNESS_FOUNDATION.md).
Separate dormant v2 DATA grammar,source-backed first-safety synthetic credit and
virtual125ms/2.5s scheduler;31 new Node tests/11 assertion-killed controls. Full
Node793/793;targeted PHP3/71. Exact context table,invalid direction and early/
expired receipt reuse guards fixed before publication. No native harness/source
reseal,storage,WordPress,real timer/IPC/network integration or production wiring.

Implementation-plan progress:R1 model advances,physical qualification BLOCKED,
R2-R7 NO-GO. Next gated slice:Plugin Tester local-only V2.3 Cache-Aware Wait-Witness
Private Stdio/Relay Integration and Owned No-Fault Cleanup Proof,with fresh target/
owned-fixture confirmation. No selected-loss/contention attempt in that next slice.

## V2.3 Exact-Wait Witness Window Design — 2026-10-22

Dashboard owns docs/V2_3_EXACT_WAIT_WITNESS_WINDOW_EXECUTE_COORDINATION_DESIGN.md.
Design-only successor identifies version-pinned cache idle and pre-execute poll
risks,not proven prior native cause. Preferred arm-once/original2.5s deadline,
post-write consumed first-safety-execute credit and125ms quiet gap preserves exact
wait identity and all budgets. No harness/production edit or reseal;66-file source
seal remains2ac6e5fb44961d21ff4f04996e1f011b8aaa4ed8534746e0711220713c8066f4.

Implementation-plan progress:R1 design advances;physical exact-wait/released
acceptance BLOCKED,R2-R7 NO-GO. Next gated slice:local-only V2.3 Socket-Free
Cache-Aware Wait-Witness Scheduling and Execute-Credit Safety Foundation,synthetic
bytes/virtual clocks only;no real timers/IPC/network/WordPress/storage/native
execution or production wiring. Existing proof record remains historical.

## V2.3 Passive Barrier Progress Diagnostics — 2026-10-22

See [owning record](V2_3_BARRIER_PROGRESS_DIAGNOSTICS_OWNED_PROOF.md). Approved
66-file passive diagnostics leave native owner/primitives/guards/budgets unchanged.
New actual-loop PHP2/56 and six Node groups;fresh genuine266/11,no-fault960/24
and selected uncertain960/24 pass. ONE ordered proof:released fails with missing
monitor witness,but now BEGIN/first safety execute and native1205 are observed;
post-root rolled_back/one read/one metadata/one zero-DML check after22 guards.
Held NOT RUN,no retry. All owned cleanup/77 checksums preserved,zero final residue.

Implementation-plan progress:R1 failure localization advances beyond pre-BEGIN;
joined exact-wait/released acceptance BLOCKED,R2-R7 NO-GO. Exact next gated slice:
design-only V2.3 Exact-Wait Witness Window and First-Safety-Execute Coordination
Design. Evaluate visibility/arming/timing under existing limits before another
native attempt;no guard/predicate/budget relaxation or production wiring. Native
1205 is not a substitute for matching requester/blocker/table/index evidence.

## V2.3 Direct-Helper Wait Diagnostics and Ordered Proof — 2026-10-22

See [owning successor](V2_3_HELPER_WAIT_DIAGNOSTICS_OWNED_PROOF.md),which also
preserves the preceding bootstrap-repair record. Approved65-file failure-only
stage/reason/code diagnostics,PHP actual-body doubles3/140,Node7 new groups.
Related56/1335 and59 Node pass. Fresh guard266/11,no-fault960/24 and selected
uncertain960/24 pass. Released fails after22 guards;actual first helper failure
monitor/watch_missing/helper_wait_missing/code0. No actual wait or successful
barrier acceptance;held NOT RUN,no retry. All owned cleanup/77 checksums preserved
before/after DROP,zero final fixtures/sessions/transactions/processes.

Implementation-plan progress:R1 bootstrap now repaired and failure observability
advances;joined wait/timeout BLOCKED,R2-R7 NO-GO. Recommended next gated slice:
harness-only passive barrier-progress/failure diagnostics and source-backed
pre-BEGIN/first-safety-read regressions,fresh prerequisites and ONE new ordered
proof on same confirmed Plugin Tester local-only target. Monitor symptom is not
a proven database timeout/index cause;preserve primitives,guards,budgets,state
and disabled wiring. Generic maintenance is not the next meaningful item.

## V2.3 Windows Helper Startup/Fixture Recovery — 2026-10-22

See [owning successor](V2_3_HELPER_STARTUP_RECOVERY_OWNED_PROOF.md). Approved UB8/UB9
path/ownership repair,63-file closure and isolated6 Node/1 PHP42 assertions.
Exact retained three-table fixture removed,8/0/0 rows,current recovery baseline
preserved77 application checksums/digests. ONE fresh ordered invocation:guard266/11,
no-fault960/24 and selected uncertain terminal960/24 passed;released failed
direct_closed before HELLO/relay/worker,but new initial cleanup passed with original
lifetime baseline/77 checksums. Held NOT RUN. Final77 tables,zero owned fixtures/
other DB sessions/transactions/native processes;log unchanged. No retry.

Implementation-plan progress:R1 startup-failure cleanup/recovery advances;joined
wait/timeout BLOCKED by UB10 helper manifest require before ABSPATH,confirmed
socket-free exit0/no continuation. R2-R7 NO-GO. Recommended next gated slice:
harness-only socket-free helper bootstrap/include-order repair,actual PHP
dependency preflight/regressions,fresh prerequisites and ONE new ordered local
proof. Preserve guards/budgets/state/disabled wiring;new approval required.

## V2.3 Metadata/Safety Role Repair and Ordered Proof — 2026-10-22

See [owning successor](V2_3_METADATA_ROLE_REPAIR_OWNED_PROOF.md). Approved UB6/UB7
harness-only repair,62-file source closure,RED2/GREEN26 source-backed tests and
fresh single ordered invocation. Genuine guard266/11,no-fault960/24 and selected
uncertain terminal960/24 passed with independent cleanup/application77 checksum
preservation. Released case failed direct_ack before relay/worker startup;
held NOT RUN. Exact owned prefix wp_alynt_core_probe_7f3e5973b625_ retained:
three tables,options8/users0/usermeta0;no other DB sessions/transactions or owned
processes. Do not claim whole-attempt cleanup or final released-case checksums.

Implementation-plan progress: R1 selected uncertain acceptance advances; joined
contention/timeout and retained-fixture recovery BLOCKED,R2-R7 NO-GO. Recommended
next gated slice: harness-only Windows helper path and pre-worker ownership/
cleanup recovery correction,source-backed regressions,exact retained-fixture
recovery,fresh prerequisites and ONE new ordered proof on the same local target.
Preserve guards,budgets,application state and disabled wiring;new approval needed.

## V2.3 Terminal-Owner Selected/Contended Proof — 2026-10-22

Approved/confirmed Plugin Tester local-only attempt and owned cleanup; see
[owning record](V2_3_UNCERTAIN_BARRIER_NATIVE_OWNED_PROOF.md). New61-file fixed
test-only composition/source/channel and isolated tests;production unchanged.
ONE ordered invocation: fresh genuine guard266/11 and same-composition no-fault
960 checks/24 guards passed. Fresh selected control then FAILED at harness
barrier_execute before barrier binding;one exact11-byte writer response withheld,
but no final qualifier/terminal/barrier proof. Contention/timeout cases NOT RUN.
All owned fixtures/sessions/processes removed,10 locks available,all77 application
checksums unchanged before/after cleanup. No retry or post-failure source repair.

Implementation-plan progress: R1 fresh new-composition no-fault prerequisite
advanced;selected/joined wait/timeout BLOCKED. Confirmed metadata-versus-safety
statement tracking defect and missing source-complete metadata test trace;
R2-R7 NO-GO. Recommended next gated slice: harness-only compiled metadata/safety
statement-role correction,source-backed pre-BEGIN/post-safety regressions,fresh
prerequisites and ONE fresh ordered selected/contention/timeout proof on the same
confirmed Plugin Tester target. Additional native-attempt approval required;
preserve original guards/limits/application state and disabled production wiring.

Updated: 2026-10-19

## Purpose

This document tracks the current implementation state and future roadmap for the new plugin line only: `Alynt Drime Backups Uploader`.

The previous `alynt-drime-wpvivid-uploader` plugin line is considered complete and is not the focus of this plan except for migration/coexistence notes.

## Current Stable Baseline

### V2.3 Guarded Observation Private Handoff Integration Foundation

Approved R3 repository-only/dormant, new isolated API tests only. The
[owning record](V2_3_REGISTRATION_OBSERVATION_GUARDED_HANDOFF_FOUNDATION.md) covers
excluded uploader `ba213031937078f226ed9d9e5b6efe6899d7fddb`, dashboard
`6deb33ef615a7f0cac0afa7adaad19936bfd18d7`. Fixed private same-owner construction
to consumed handoff/candidate integration, independent read guards before claim
and after finish, original outer/window clocks and unconditional cleanup. Shared
DATA methods moved exactly; old construction-only cleanup retained. New
**14 / 1701**, observation **71 / 3718**, related **336 / 7087**, no skips;
**10** assertion-killed/exactly restored controls. Canonical source-scoped Light/
Bloat/final Security, not genuine authentication/native/physical or release proof.

Implementation-plan progress: guarded API integration now executable, not genuine
core/owned cleanup or native barrier. Production wiring/native callers/application
state/grants/activation/effects/rollback unchanged/disabled. **Recommended next
gated slice: Plugin Tester local-only V2.3 Guarded Observation Private Handoff
Owned Authentication and Cleanup Proof**, exact owned disposable users/ten-row
fixtures/testing/cleanup, no observer transaction/admission write or production
state changes. Separate site/fixture confirmation required, not local maintenance.

### V2.3 Registration Observation Private Handoff and Barrier Result Foundation

Approved R3 repository-only/dormant, new tests in-memory only. The
[owning record](V2_3_REGISTRATION_OBSERVATION_HANDOFF_FOUNDATION.md) covers excluded
uploader `d6318fa547f77754976a0fe813b9d251a28d1576`, dashboard
`91c51c41bfac0a1739a5081525ca062d5e655826`. Private one-shot stage/claim/finish,
bounded original forms/origin/clocks/identity labels and pending-aware complete
ten-row candidate validation implemented. New **23 / 1045**, related
**322 / 5388**, no skips; **11** assertion-killed/exactly restored controls.
Canonical source-scoped Light/Bloat/final Security, not release or physical proof.

Implementation-plan progress: observation DATA handoff/result subset executable,
not guarded owner integration or native receipt barrier. Existing source/tests,
application state, production wiring/grants/activation/effects/rollback unchanged.
**Recommended next gated slice: local-only V2.3 Guarded Observation Private
Handoff Integration Safety Foundation**, fixed same-owner construction-to-handoff
path with isolated API tests only, preserving construction-only cleanup; no actual
WordPress/native/storage operations or native certification. Separate explicit
integration approval required; genuine native/owned proof follows later.

### V2.3 Registration Observation Native Barrier and Private Handoff Design

Approved R3 repository-only/design-only, owned by dashboard
`docs/V2_3_REGISTRATION_OBSERVATION_NATIVE_HANDOFF_DESIGN.md`; excluded uploader
`e6b24f18a4b9060ce0362abf7e93a50e227d17b8`, dashboard
`d964231688d1deecc8c0132c81df0f78b935433c`. Same-owner transfer before consuming
cleanup, independent read nonce/original deadline lifecycle, fixed ten-row
zero-DML barrier and pending-aware historical result qualification specified.
Do not reuse admission's empty-pending predicate, old-frame equality or DML path.
No source/test/schema/runtime/site operations, production wiring or activation.

Implementation-plan progress: the observation ownership/barrier contract is
designed, not implemented; this design lane reaches a new implementation gate.
**Recommended next gated slice: local-only V2.3 Registration Observation Private
Handoff and Barrier Result Safety Foundation**, in-memory bounded handoff and
complete-frame candidate/result tests with non-vacuous valid histories and
semantic controls. No native certificate, actual WordPress/storage operations,
grants, wiring, activation or rollback. Separate implementation approval required;
genuine native/owned proof and uncertain-admission lifecycle remain later gates.

### V2.3 Observation Origin Retention / Guarded Construction Owned Authentication Proof

Approved R3 Plugin Tester local-only, exact owned users/fixture creation/testing/
cleanup confirmed. [Owning proof](V2_3_REGISTRATION_OBSERVATION_AUTH_PROOF.md)
covers excluded uploader `48416bd7d9d206a95bdf6268b5c52c7f0b04f31d`, dashboard
`188a87a63c7284667a3ef49540bfd672ed5feac7`. Dormant genuine guarded two-sweep capture
to own origin retention, independent small/full read construction and original
physical auth-session pinning implemented. Genuine **984 / 12 groups**, eight
assertion-killed/exactly restored controls; all **77** application checksums
unchanged, all fixtures removed. API/DATA observation **34 / 974**, related
**299 / 4343**, no skips; canonical source-scoped Light/Bloat/final Security.

Implementation-plan progress: genuine origin/read construction now executable,
not native receipt observation/locking/closure or activation. Actual application
state, production wiring/grants/activation/effects/rollback untouched/disabled.
**Recommended next gated slice: local-only V2.3 Registration Observation Native
Barrier and Private Handoff Design**, design-only original context/nonce/deadline
handoff into fixed all-ten zero-DML observer; no SQL/fixtures/storage writes or
wiring. New observer trust/ownership contract requires separate approval.

### V2.3 Observation Origin Retention and Guarded Request Construction Foundation

Approved R3 repository-only/dormant, isolated API tests only. The
[owning record](V2_3_REGISTRATION_OBSERVATION_CONSTRUCTION_FOUNDATION.md) covers
excluded uploader `fd1d99be0dd35211c38aade64a6c4797f94d904d`, dashboard
`ee4931230ab7090e05a0613314d7949a5da01ecc`. Own guarded origin retention, independent
small/full read nonce guards, once-only lookup construction, private cleanup and
role-only fences implemented. New **16 / 618**, related **296 / 4272**, no skips;
eight assertion-killed/exactly restored controls. Canonical focused Light/final
Security source-scoped; caught-callback assertion quality and comment-query fence
fixed. No genuine WordPress/storage/native barrier proof claimed.

Implementation-plan progress: executable own-origin/guarded read construction,
not production observation or permission. Existing source/wiring/application state,
grants/activation/effects/closure writes/rollback untouched/disabled. **Recommended
next gated slice: Plugin Tester local-only V2.3 Observation Origin Retention and
Guarded Construction Owned Authentication Proof**, exact owned users/ten-row
fixtures/testing/cleanup; genuine core capture/auth/nonce/autoload proof, no admission
writes or native observer transaction. Separate target/fixture approval required.

### V2.3 Registration Observation Origin and Result Safety Foundation

Approved R3 **repository-only/dormant, in-memory new tests only**. The
[owning record](V2_3_REGISTRATION_OBSERVATION_FOUNDATION.md) covers excluded uploader
`b0461eade2f11f67ece7e7370a3933f9151adac1`, dashboard
`d8881745290e74a177a3ac840f76e548ee6e5a2a`. Immutable bounded original context,
separate read-intent/query binding, complete candidate-history lookup and private
consumed lifetime implemented. New **15 / 285**, related **280 / 3654**, no skips;
ten assertion-killed/exactly restored controls. Canonical focused Light/final
Security source-scoped; no genuine auth/native barrier/closure proof claimed.

Implementation-plan progress: executable origin/read-result DATA milestone, not
production observation or permission. Existing source/guards/owners/codecs/wiring,
actual site/storage/authentication/UUID operations, grants/activation/effects/
closure writes/rollback remain unchanged/disabled. **Recommended next gated slice:
local-only V2.3 Observation Origin Retention and Guarded Request Construction
Safety Foundation**, dormant isolated-API integration, actual WordPress/native/
storage proof separately gated. New origin/auth boundary requires approval.

### V2.3 Guarded Registration Receipt Observation and In-Flight Closure Design

Approved R3 **repository-only/design-only**, owned by dashboard
`docs/V2_3_REGISTRATION_RECEIPT_OBSERVATION_CLOSURE_DESIGN.md`; excluded dashboard
`7165b9df616ee2ee33f64ace5b90bc79797b86f6`, uploader
`df89d677db990fc909f2e53bf4d67876afb31060`. Retained private origin, independent
read issuance/full nonce, all-ten zero-DML barrier and pending-history lookup
defined. Historical receipt/not-observed never authorize retry; separate versioned
durable ingress closure and participant proof required to fence delayed requests.

Implementation-plan progress: observation/origin/closure contract specified, not
implemented. No runtime/tests/schema/version/site/SQL/fixtures/storage operations,
public endpoints/wiring/grants/activation/effects/rollback or release changes.
**Recommended next gated slice: local-only V2.3 Registration Observation Origin
and Result Safety Foundation**, dormant in-memory bounded immutable origin,
read-intent/query/result/lifetime contracts and non-vacuous controls; actual auth/
native handles/storage, closure writes and production wiring remain disabled.
Approval required for the new trust-data implementation, not maintenance churn.

### V2.3 Closed Registration Native Admission and Owned Ledger Commit Proof

Approved R3 **Plugin Tester local-only**, exact owned disposable users/storage/
cleanup confirmation, native admission writes only owned ledger fixture. The
[owning proof](V2_3_REGISTRATION_NATIVE_ADMISSION_PROOF.md) covers excluded uploader
`1470a4024de1bce257f9610c313b708861dbea17`, dashboard
`f571596bcd4b363008c82dd3a7b358d5a7bd5326`. Dormant private genuine guarded capture/
construction -> all-ten locked equality -> one exact schema-2 ledger CAS/readback/
acknowledged commit implemented. Genuine **2766 / 14**, eight assertion-killed/
exactly restored controls; predecessor proofs green, all **77** application tables
unchanged and all fixtures removed. Related local **265 / 3369**, no skips;
canonical source-scoped Light/Bloat/05/07/07A/final Security recorded by owner.

Implementation-plan progress: genuine native closed registration admission now
executable, not production activation or auth-valid-at-COMMIT/lost-wire proof.
Public endpoints/application state/production wiring/grants/activation/effects/
rollback remain untouched/disabled. **Recommended next gated slice: local-only
V2.3 Guarded Registration Receipt Observation and In-Flight Closure Design**,
repository/design-only read-purpose/barrier/history versus not-observed and delayed
work protocol; no absence=>retry or execution. New trust-contract approval required.

### V2.3 Closed Registration Admission Plan and One-Shot Handoff Foundation

Approved R3 **repository-only, dormant, in-memory tests only**. The
[owning record](V2_3_REGISTRATION_ADMISSION_PLAN_FOUNDATION.md) covers excluded
uploader `81fc2617d466b4c31db26021223f30727de1325d`, dashboard
`e26d282b4d2929322348474f0138986da59aa575`. Immutable complete eligible candidate,
full tuple/proposal/scope equality and private consumed data lifetime implemented;
no actual authentication/native origin or write capability. New **9 / 346**,
related **262 / 3300**, no skips; six assertion-killed/restored controls, canonical
Feature Light/final Security source-scoped, owning record has QA/proof limits.

Implementation-plan progress: executable admission-plan/handoff milestone, not
native commit or production participation. No existing source/guards/reader,
schema/version/site/database, actual auth/native handles, storage writes/public
endpoints/wiring/grants/activation/effects/rollback or release changes.
**Recommended next gated slice: Plugin Tester local-only V2.3 Closed Registration
Native Admission and Owned Ledger Commit Proof**, dormant genuine guarded all-ten
locks/one owned ledger-fixture CAS/readback/commit and failure controls. Separate
exact target/fixture/write approval required; existing application state untouched.

### V2.3 Closed Registration Native Admission and Locked Revalidation Design

Approved R3 **repository-only/design-only**, owned by companion dashboard
`docs/V2_3_CLOSED_REGISTRATION_NATIVE_ADMISSION_DESIGN.md`. Excluded dashboard
`a2621078d7181f4d576f2a01781a63e15758cf93`, uploader
`ace53355aabc1c530e200a62f5cb61e3b08bdd9d`. Private same-stack one-shot handoff,
separate issuance/command guards, full ten-row locked equality, one schema-2
ledger-only successor/receipt, original budget/40-read ceiling and no-replay
unknown-outcome contract defined. Captured blueprint is not native authority;
options locks do not serialize concurrent core auth revocation or prove no ABA.

Implementation-plan progress: native admission boundary specified, not implemented.
No runtime/test/schema/version/site/SQL/fixture, storage write, public endpoint,
production wiring/grant/activation/effect/rollback or package/release/deploy change.
**Recommended next gated slice: local-only V2.3 Closed Registration Admission Plan
and One-Shot Handoff Safety Foundation**, dormant in-memory plan/equality/lifetime
contracts and non-vacuous behavioral controls only. Actual authentication/native
handles/storage/site operations and execution remain disabled; approval required
for this new trust-contract implementation, not more maintenance-only cleanup.

### V2.3 Fixed Registration Native Reader and Guarded Construction Integration

Approved R3 **Plugin Tester local-only**, owned disposable fixtures/cleanup.
The [owning record](V2_3_REGISTRATION_NATIVE_READER_PROOF.md) covers dormant private
twenty-read capture -> existing complete eligibility/UUID/nonce construction.
Genuine **700 / 11**, constructor **851 / 10**, core guard **266 / 11**; all **77**
application checksums unchanged and every fixture removed. F1 physical auth-session
adoption and F2 hidden bulk-autoload reads fixed with actual-core RED/GREEN; three
restored assertion-killed controls. Public endpoints/writes/execution stay disabled.

Implementation-plan progress: native read-to-construction boundary now executable,
not a snapshot/current-storage guarantee or ledger admission. **Recommended next
gated slice: local-only V2.3 Closed Registration Native Admission and Locked
Revalidation Design**, design-only trusted command handoff/all-ten locked checks/
ledger-only receipt and unknown-outcome protocol. New write-admission trust contract
requires approval; actual writes, production wiring and execution remain disabled.

### V2.3 Closed Registration Construction and Eligibility Owned Proof

Approved R3 **Plugin Tester local-only**, owned disposable users/storage/cleanup.
The [owning proof](V2_3_REGISTRATION_CONSTRUCTION_OWNED_PROOF.md) records genuine
WordPress 7.1.2/PHP 8.5.1 **851 / 10** and unchanged guard **266 / 11**, three
assertion-killed/restored controls, all **77** application checksums unchanged and
every fixture removed. Public surface remains unavailable; runtime source unchanged.
Exact local target, proof layers, canonical source-scoped reviews and QA are there.

Implementation-plan progress: real core constructor semantics and captured owned
frame eligibility now proved, not an authorizing reader or native transaction.
**Recommended next gated slice: Plugin Tester local-only V2.3 Fixed Registration
Native Reader and Guarded Construction Integration**, private fixed all-ten reads
after auth, separately approved owned-fixture proof. Keep application state,
production wiring, grants/activation, ledger writes/execution/rollback untouched.

### V2.3 Closed Registration Fixed Request Construction and Eligibility Foundation

Approved R3 **repository-only/dormant**, new pure/isolated API tests only. The
[owning record](V2_3_REGISTRATION_CONSTRUCTION_FOUNDATION.md) covers excluded
uploader `20f78f94b795dc6537d1c5bb464b29da27d78dcd`, dashboard
`1aa763a4af95ff7292541744fd92991cd2ba3e80`. Strict four-purpose nonce grammar,
fixed guarded owner, complete schema-8/settings/schema-2/all-ten eligibility and
private once-attempted registration construction implemented. No public reader,
blueprint export or continuation; actual core semantics still need genuine proof.
New **10 / 261**, related **250 / 2936**, four restored assertion-killed controls;
canonical Feature Light/final Security source-scoped, owning record has QA/limits.

Implementation-plan progress: executable trusted construction/eligibility boundary,
not native transaction, apply or active authority. No actual site/options/users/
cron, existing source/version, grants/wiring/activation/effects/cancellation/
rollback, package/release/deploy changes. **Recommended next gated slice: Plugin
Tester local-only V2.3 Closed Registration Construction and Eligibility Owned
Proof**, genuine core/isolated-frame proof with separately confirmed exact target
and owned disposable fixtures/cleanup; existing application state untouched.

### V2.3 Closed Registration and Reserved Intent Contract Safety Foundation

Approved R3 **repository-only, in-memory new tests only**. The
[owning record](V2_3_CLOSED_REGISTRATION_CONTRACT_FOUNDATION.md) covers excluded
uploader `1c0dc5b80ffcfbc9b556c57d73d2d3cfa18348cb`, dashboard
`156e762f20f119f02a83866684c9835ddfcfefd1`. Dormant schema-2 strict codec, context/
identity/receipt binding, bounded register -> own WPvivid intent -> historical
candidate lookup implemented without storage/authentication or production loading.
Reconstructable retained dependency digest and two-transition revision headroom
refine the design; one pending operation only, no terminal/history promotion.
New **11 / 178**, related **157 / 2093**, five assertion-killed/restored controls;
reservation-reference RED/GREEN fix rejects aliases before hash normalization;
focused canonical Feature Light/final Security source-scoped, owning record has QA.

Implementation-plan progress: executable closed data contracts, not authenticated
admission/native transactions or maintenance-only churn. No site/users/options/
cron/schema installation, source version, grants/wiring/activation/execution/
cancellation/rollback, package/release/deploy. **Recommended next gated slice:
local-only V2.3 Closed Registration Fixed Request Construction and Eligibility
Safety Foundation**, dormant trusted construction/complete eligibility; new
authentication boundary needs approval, storage writes and wiring still disabled.

### V2.3 Closed Registration and Reserved Intent Native Integration Design

Approved R3 **repository-only/design-only**, owned by companion dashboard
`docs/V2_3_CLOSED_REGISTRATION_RESERVED_INTENT_DESIGN.md`. Excluded dashboard
`262315397f98926c059e1fb591a6b574203f9ad7`, uploader
`f010f40c06a29d80fdf2a92c1d41aa62f4d6f250`. New proposed closed-proof schema-2
domain, trusted once-reserved identities, exact actor/context/purpose provenance,
own pending reservation and separately authorized all-ten historical observation
defined; schema-1 synthetic scheduled data/checkpoint remains unchanged. Unknown
ack cannot cause replay, remint, cancellation or fabricated durable state. No
registration/effect permission is inferred from schema-8/null grant or a receipt.

Implementation-plan progress: the next registration/reservation/recovery trust
boundary is concrete, not implemented. No runtime/schema/version/site/SQL/fixture/
user/options/cron, production wiring, grant/activation/cancellation/rollback or
package/release/deploy change; owning design records QA/CI and proof limits.
**Recommended next gated slice: local-only V2.3 Closed Registration and Reserved
Intent Contract Safety Foundation**, dormant test-loaded in-memory codec/bounded
plans/lookup and adversarial tests only. Actual UUID/auth construction, storage,
fixtures and execution remain disabled; new contract implementation needs approval.

### V2.3 Closed Scan-Effect Ledger Transaction Foundation and Owned Failure Proof

Approved R3 **Plugin Tester local-only**, continuing confirmed owned three-table
fixtures; native writes confined to the ledger row. The
[owning source-scoped record](V2_3_NATIVE_SCAN_LEDGER_TRANSACTION_PROOF.md) covers
excluded uploader `c86cea98e5a0e2f9f5bbc1396b4e08b7f7591a2f`. Separate strict
nonce/full-frame intent, dormant one-shot private owner, all-ten ordered locks,
exact ledger-only CAS/full readback and acknowledged commit/rollback-or-poison.
Conservative successor increments only closed ledger revision, retaining all
history/reserves; no actual registration, new identities or consent. F1 encoding
and F2 exact request-bound regressions fixed; pure/API **7 / 60**, related
**44 / 500**; genuine **740 / 13**,
guard **266 / 11**, observer **245 / 11**, ten killed/restored controls. All
**77 application-table checksums unchanged**, every owned fixture removed.

Implementation-plan progress: native transaction/ledger checkpoint boundary now
proved, not effect execution/physical scan-stop. Owning record holds focused
canonical reviews, exact QA/CI and limits. No application/snapshot/queue/wiring/
grant/activation/cancellation/rollback or release/package/deploy change.
**Recommended next gated slice: local-only V2.3 Closed Registration and Reserved
Intent Native Integration Design**, design-only trusted identities, closed
registration/reservation provenance and unknown-outcome protocol; no storage/site
operations or execution. Explicit approval for this new trust contract required.

### V2.3 Fixed Scan-Effect Manifest and Closed Target Observation Proof

Approved R3 **Plugin Tester local-only**, with exact target and three owned
disposable tables/users/roles/session fixtures plus cleanup confirmed. The
[owning source-scoped record](V2_3_NATIVE_SCAN_OBSERVATION_PROOF.md) covers excluded
uploader `08a47072e934b28f0fae0eb996e6648d1b3270df`. Separate read-intent nonce,
fresh genuine-core guards, private server-read-only session and fixed twenty-read
manifest/codec observation implemented dormant/test-loaded; public unavailable.
Genuine proof **245 / 11 groups**, guard **266 / 11** and prior observer **122 / 8**
rerun; eight valid assertion-killed/restored controls, each green after restoration.
All fixtures removed, **77 application-table checksums unchanged**. New pure/API
tests **7 / 65**, related **41 / 468**, no skips; final CI owned by the record.

Implementation-plan progress: fixed-row/closed-codec work now has genuine native
observation evidence, not atomicity/commit/scan-stop admission. Existing application
state, shared guards/native owners/parsers, production wiring, grants, activation,
cancellation and rollback remain untouched/disabled; no package/release/deploy.
**Recommended next gated slice: Plugin Tester local-only V2.3 Closed Scan-Effect
Ledger Transaction Foundation and Owned Failure Proof**, fixed all-ten lock order,
closed bounded successor/exact CAS/readback/commit with writes limited to the owned
ledger fixture. No actual application, snapshot or queue writes; separate approval.

### V2.3 Closed Scan-Effect Ledger and Fixed Target Codec Safety Foundation

Approved R3 repository-only, dormant/test-loaded **in-memory only**. The
[owning source-scoped record](V2_3_CLOSED_SCAN_EFFECT_CODEC_FOUNDATION.md) covers
excluded uploader base `a73f558969af5c397862b03ae38cbb00fbab4fd7`. Fixed ten-row
tuple manifest, closed-only ledger/receipt/reserve grammar and two producer snapshot
plus four queue typed byte deltas are implemented without readers or write handles.
Untouched spans survive; schema-8/null grant, original parser/settings codec and
native two-row owners remain unchanged. F1 failed-record requeue and F2 enrollment
context binding fixed with red-to-green regressions. New pure tests **23 / 259**,
related **103 / 1231**, nine assertion-killed/restored controls; canonical focused
review and exact-head CI receipts belong to the record. No real native proof.

Implementation-plan progress: the fixed manifest/ledger/codec item advances from
design to bounded non-authorizing data foundation. No actual reader/cache/storage/
fixture/site/database operation, production wiring, grant/activation/cancellation/
rollback, version, package/release/deploy change. **Recommended next gated slice:
Plugin Tester local-only V2.3 Fixed Scan-Effect Manifest and Closed Target Observation
Proof**: dormant fixed native read-only observer plus owned disposable ten-row
fixtures/cleanup, after exact target/scope confirmation; existing application state
and actual effect execution remain untouched. Stop at that native/fixture gate.

### V2.3 Native Scan-Effect Storage and Participant Integration Design

Approved R3 repository-only **design-only**, owned by companion dashboard
`docs/V2_3_NATIVE_SCAN_EFFECT_STORAGE_PARTICIPANT_DESIGN.md`. Excluded bases:
uploader `63cfeefd988f37923527410f08d32e7d99d06276`, dashboard
`12792bdc8fd3974916a609a100f3ba426a2c574f`. Proposed fixed ten-row manifest and
global lock order, separate closed ledger/reserved receipts, bounded exact
snapshot/queue byte deltas and all-writer participation include upload progress/
registry, not just scan entry points. Missing rows/capacity/unsupported profiles
refuse rather than repair. Existing two-row owner/schema-8 null grant stay unchanged.

Implementation-plan progress: physical ownership, capacity, ordering and participant
obligations now have a concrete design; no native runtime proof or active consent.
No source/tests/schema/version, actual reader/cache/storage/fixture/site/wiring,
grant/activation/rollback or package/release/deploy change. **Recommended next gated
slice: local-only V2.3 Closed Scan-Effect Ledger and Fixed Target Codec Safety
Foundation**, dormant/test-loaded in-memory only; keep real operations disabled.

### V2.3 Scan-Effect Fencing and Cache-Publication Contract Safety Foundation

Approved R3 repository-only, dormant/test-loaded **in-memory only**. The
[owning source-scoped record](V2_3_SCAN_EFFECT_CACHE_CONTRACT_FOUNDATION.md)
covers uploader excluded base `7679bfbfaed2c7e5c947cf42cfe8c0670d6fdbc3`.
Two bounded pure contracts model exact owned registration, independently prepared
snapshot/queue effects, serialized ordering against closure, stale-target refusal,
unknown outcomes and terminal/barrier accounting; separate fixed-scope post-commit
cache observations never certify convergence or permission. All support flags remain
false; no owner/provider/write handle or production caller is introduced.

Implementation-plan progress: the open cache/effective-stop item now has a tested
non-authorizing protocol foundation, not native/runtime proof. Canonical focused
reviews, counterfactual controls, validation and exact-head CI are owned by the
record. Application state, readers/cache calls/storage/fixtures/wiring, schemas,
grants/activation/rollback and versions stay unchanged; no package/release/deploy.
**Recommended next gated slice: local-only V2.3 Native Scan-Effect Storage and
Participant Integration Design**, design-only fixed-row codecs/caps/lock order,
exact CAS/receipt bounds, producer preparation/persistence separation and complete
writer participation before any new native sink or actual worker approval.

### V2.3 Cache Convergence and Effective Scan-Stop Admission Integration Design

Approved R3 local-only **design-only**, owned by companion dashboard
`docs/V2_3_CACHE_CONVERGENCE_SCAN_STOP_ADMISSION_DESIGN.md`. Excluded source
baselines: uploader `b253a60b94b9baa0fc0c38920c633b01b3907b79`, dashboard
`3ab57b6fe74ca64eb185d813555a4ca28b036e2a`. Actual first-party cache/settings/
connection writers, scan entry points, producer snapshot writes, queue sinks,
independent upload effects and lifecycle boundaries are mapped. Prefer raw
authority, fixed-key post-commit cache hygiene and a future durable registration/
serialized effect-commit fence. Cached equality is not durable confirmation;
closed storage, closed ingress, draining and verified quiescence are different.
Legacy manual scan semantics and upload policy remain unchanged; no authority
fallback or stale whole-option resurrection is acceptable at future integration.

Implementation-plan progress: the next cache/effective-stop decision is designed,
not implemented or physically proved. No uploader source/tests/schema/version,
application state, actual reader/cache/SQL/fixture operation, production wiring,
grant/activation/rollback, package/release/deploy changes. **Recommended next gated
slice: local-only V2.3 Scan-Effect Fencing and Post-Commit Cache-Publication Contract
Safety Foundation**, dormant test-loaded in-memory protocol/observation model only.
Keep all results non-authorizing and actual reader/cache/storage/fixture/wiring
operations disabled; native multi-row effect and real worker proof remain separate.

### V2.3 Native Paired Disable Completion and Locked Receipt Resolution Proof

Approved R3 Plugin Tester local-only milestone; disposable safety **and settings**
fixture writes/cleanup only. [Owning source-scoped record](V2_3_NATIVE_PAIRED_COMPLETION_PROOF.md)
uses excluded uploader base `0f42ad4ef8fa14141f14105440c25733322d5af8`.
The dormant owner privately mints and consumes a continuation only after confirmed
closed begin, readback, renewed auth and close. Original IDs/deadlines remain;
one native pair transaction locks safety/settings in order, compares post-begin
tuples and performs binary exact CAS/readback/acknowledged commit. Separately
authenticated receipt resolution locks both rows before interpreting absence,
performs no writes and distinguishes historical completion from current bytes.
No public execution API, registration or production loading changes.

Genuine owned proof **335 checks / 11 groups**, including successful pair/receipt,
half-pair rollback, owned disconnect, real in-flight/settings barrier contention,
revocation before reads/after commit, exact CAS and original budget. Six unique
mutants assertion-killed/restored; all fixtures removed and **77 application-table
checksums unchanged**. Existing closed begin **169 / 12**, observer **122 / eight**
and core guard **266 / eleven** rerun. Targeted **259 / 2457**, no skips; WPCS 176
files/build/runner/audits pass. Exact final-head full CI is required and recorded
in the owning report; targeted tests do not substitute for it. Missing COMMIT-ack
is explicitly protocol simulation, not genuine wire-loss/crash durability proof.

Implementation-plan progress: native paired storage and locked resolution now
have owned physical evidence; cache convergence and effective scan-stop/lifecycle
admission remain gated. Existing application state/users/options/cron, wiring,
grants, activation and schedule rollback remain untouched/disabled. No release,
package or deploy. **Recommended next gated slice: local-only V2.3 Cache
Convergence and Effective Scan-Stop Lifecycle Admission Integration Design**,
mapping caches/all writers/producers/consumers/unknown-command and old-binary
boundaries before any runtime integration approval.

### V2.3 Native Closed-Begin Transaction Foundation and Owned Failure Proof

Approved R3 Plugin Tester local-only milestone, with runtime writes restricted
to disposable owned safety rows. [Owning source-scoped proof/review record](V2_3_NATIVE_CLOSED_BEGIN_PROOF.md)
uses explicit uploader base `d24d738e7090fbecb9088288c23fa53abcf77719`.
The dormant fixed owner has no public execution API; it uses a fresh privately
owned native session, schema/metadata revalidation under locks, safety-first then
settings locking, exact tuple comparison and safety-only binary CAS. One original
deadline/UUID, one attempt, acknowledged commit/readback/close, confirmed rollback
or poisoned unknown outcome; no automatic replay or public admission.

Genuine owned proof passes **169 checks / 12 groups**, with a positive committed
closed begin, real row locks/timeout, post-update rollback, exact CAS negatives,
owned disconnect and post-commit revocation. Lost COMMIT acknowledgement remains
explicitly simulated, not a real wire-loss proof. Eight final-source mutants
are assertion-killed and restored. The transitive legacy-validator WordPress-hook
finding has genuine RED/GREEN coverage: preparation now runs before BEGIN/final
authorization, and exact already-validated tuples are compared under locks.
All final fixtures are removed; all **77 application-table checksums unchanged**.
Unchanged native observation **122 / eight** and core guard **266 / eleven** rerun.
Targeted tests pass **256 / 2390**, no skips. Final local full suite passes
**1377 / 11687**, four pre-existing Windows skips; exact implementation-head
[Quality 39139673150](https://github.com/NichlasB/alynt-drime-backups-uploader/actions/runs/39139673150)
at `1d0bae360fef5db9a73934704ae4dd9a025f3a66` passes PHP 7.4/8.3 each
**1377 / 11741**, no skips, plus WPCS/syntax/Node/build/audit. Final receipt-only
heads are verified independently at handoff; the owning record preserves limits.

Implementation-plan progress: native closed-begin ownership/storage moves from
design to physical safety-row proof. Settings writes, paired completion, locked
receipt resolution, cache convergence and effective scan stop remain gated.
No existing application state/users/options/cron, production wiring, grants,
activation, schedule rollback, release/package/deploy or live changes.
**Recommended next gated slice: Plugin Tester local-only V2.3 Fixed Native Paired
Disable Completion and Locked Receipt Resolution Foundation/Owned Atomicity
Proof**, with explicit owned safety **and settings** row write/cleanup approval
and a private one-use continuation; keep actual application state/wiring/execution
disabled. The present safety-row-only approval does not cover that next boundary.

### V2.3 Fixed Native Raw Observation and Session-Ownership Proof

Approved R3 Plugin Tester local-only milestone with owned disposable auth/options
fixtures. [Owning proof/review record](V2_3_NATIVE_RAW_OBSERVATION_PROOF.md) covers
the complete source boundary from `e95edd01961ceb8b09bed2bf7bf48b1331a398b4`.
The dormant fixed observer now checks genuine core authorization between passive
native idle fences, owns/closes a separate read-only loopback MariaDB session,
and reads bounded exact safety/settings tuples twice. Public results remain
unavailable; the existing request owner, model/contracts, versions and production
loader are unchanged. This planning observation is not receipt resolution/admission.

Native proof passes 122 checks / eight groups; the unchanged guard-only mode passes
266 / eleven. Genuine WordPress 7.1.2/PHP 8.5.1/MariaDB 10.6.23, owned users/tables
only; all fixtures removed and independent checksums preserve 77 application
tables. Synthetic schema-6/8 genesis is not authenticated provenance. Combined
targeted tests pass 252 / 2341 without skips; final full/CI receipts are in the
owning record after execution. No paired writes, actual application changes,
production wiring, grants, activation, rollback or release/deploy.

Implementation-plan progress: the physical planning-reader/session-ownership gap
advances; native transaction/locking admission remains gated. **Recommended next
gated slice: Plugin Tester local-only V2.3 Fixed Native Closed-Begin Transaction
Safety Foundation and Owned Failure Proof**. The existing wider design is the
basis; this needs separate owned native safety-row write/cleanup approval. Paired
target writes, application state, production wiring and execution remain disabled.

### V2.3 Fixed Raw Observation and Native-Session Admission Contract Foundation

Approved repository-only dormant implementation after the dashboard's raw/native
integration design. [Owning evidence](V2_3_RAW_OBSERVATION_CONTRACT_FOUNDATION.md)
records strict bounded JSON/exact rows, private raw/scope/session binding separate
from context v1, and a non-authorizing single-transaction lifecycle simulation.
Positive/negative decisions and mutation controls are in-memory only. The fixed
request owner, bootstrap, existing state/schema/nonce contracts and versions stay
unchanged; every public request remains unavailable. No native reader/connection,
SQL, fixture storage, application changes, grants, activation or rollback.

Implementation-plan progress: the raw/lifetime contract foundation advances the
open V2.3 item; physical observation and session ownership now require the next
gated **Plugin Tester local-only Fixed Native Raw Observation and Session-Ownership
Implementation/Proof**, with separately confirmed owned fixture creation/cleanup.
No paired writer or production wiring is included in that next recommendation.

### V2.3 Closed-Writer Admission Contract and Provenance Safety Foundation

Approved on 2026-10-17 for local repository implementation, in-memory fixtures,
validation, commit/push and exact-head CI. The default-off/test-loaded contract
uses a separate fixture domain, a finite strictly reconstructed schema-6 origin,
closed-only schema-7 proposals, immutable short-lived intent and one-shot
simulated transaction admission. Existing schema-6 validators and request adapters
are unchanged. Evidence and limits live in
`docs/V2_3_CLOSED_WRITER_ADMISSION_FOUNDATION.md`. No real authenticated provenance,
actual users/options/SQL/cron, grants, production wiring, activation or rollback is
enabled; no release/deploy is included. In-memory results do not certify genuine
WordPress authentication or physical transaction/cache behavior. Validation and
publication receipts are recorded only after actual success.

Publication completed: foundation `eeb6f4b6b165351e368a50179918af3a9fec2136` passed
[Quality 39072819784](https://github.com/NichlasB/alynt-drime-backups-uploader/actions/runs/39072819784),
PHP 7.4/8.3 each 1121 / 9351 without skips, plus style/syntax/Node/build/audits;
dashboard plan `771ff381d76ad8e4d9b8775ea5c5a6fc8c576eb1` passed
[CI 39072823321](https://github.com/NichlasB/alynt-drime-backups-dashboard/actions/runs/39072823321),
each PHP job 299 / 1430 without skips. Both repositories were clean/synced. The
safe-local contract/provenance item is complete and reaches **Plugin Tester
local-only V2.3 Closed-Writer Admission Isolated Storage and Authenticated Request
Proof**, requiring separately approved owned disposable users/storage and cleanup
audit. Keep existing users/actual options/cron, grants, production wiring,
activation and rollback untouched/disabled. Receipt-only follow-up needs final
exact-head CI before handoff; no dormant-only release.

### V2.3 Schedule Rollback Safety Foundation (Local Only)

The user approved the local-only foundation on 2026-10-13. `docs/V2_3_SCHEDULE_ROLLBACK_SAFETY_FOUNDATION.md` records implemented prerequisites: failed/mismatched action-state writes no longer grant lock/acceptance, the controller does not queue work without stored acceptance, and the worker rejects reserved/unknown action types before work. Rollback execution remains rejected and unadvertised.

The complete runtime foundation is not proven. The approved follow-ups add dormant atomic storage, shared-writer counterexamples and a client-owned cadence/dispatch model whose authority and journals share one CAS. The preferred next gate is **V2.3 Cadence Authority Evidence and Eligibility Integration**, local-only with dispatch/rollback disabled. No runtime rollback, live-site change, release, or deployment is approved by this record.

The approved development-dependency remediation replaces the vulnerable nodemon watcher chain with Chokidar 4 and a tested serialized watcher, and updates concurrently within its 9.x line. It retains the explicit development commands and existing audit threshold; local audit reports zero vulnerabilities. This tooling work does not advance rollback execution or authorize the pending storage/integration gate.

### V2.3 Atomic Safety Storage And Cron Coordination (Approved Local Slice)

Approved on 2026-10-13 for repository implementation and isolated `plugin-tester local-only` database/concurrency proof. Implement a dormant, bounded client-local safety store using the approved dedicated non-autoloaded option, conditional updates, enrollment/revision binding, single-use claims, protected unresolved journals, and explicit phases. Add a dormant compare-and-swap cron replacement guard that permits only the owned scan-event delta and preserves unrelated events. Test stale concurrent writers and crash/recovery state without enabling rollback or registering production hooks.

Implemented locally with rollback execution still rejected and no production hooks or automatic option creation. The isolated Plugin Tester proof demonstrated one winner between two PHP processes, cache-independent state reads, failed-write closure, journal reconstruction/expiry protection, scoped cron CAS, and cleanup with actual site cron/state unchanged. It also reproduced core `_set_cron_array()` overwriting a successful guarded replacement. See `docs/V2_3_ATOMIC_STORAGE_PROOF.md` for the contract, exact evidence and remaining limits. This is a storage milestone, not complete schedule writer coordination or runtime approval.

The user approved **V2.3 Shared WP-Cron Writer Coordination Design/Prototype**, local-only and execution-disabled. The bounded plan is a test-only cooperative event-delta CAS adapter exercised through real WordPress scheduling/removal APIs on the owned options-table fixture, plus deliberate whole-option/filter-bypass and callback-dispatch counterexamples. It must preserve unrelated writes and expose limits rather than claim universal coordination. No runtime include/hook, live target, real backup action, new remote opt-in/control, release, or deployment is included. Source restore-point check confirms clean uploader baseline `9aee5d5`; the existing external snapshot is historical, not a current database backup.

That prototype is implemented and its isolated WordPress 7.1.2/MariaDB proof passed: concurrent cooperative native-API writers preserved both events, but whole-option writers and later filters bypassed protection; rejected writer APIs also do not stop callback dispatch. `docs/V2_3_SHARED_CRON_COORDINATION_PROTOTYPE.md` records the inventory, proof limits and design-only alternative. Do not install a global cron replacement. The next meaningful gated implementation is **V2.3 Client-Owned Cadence Authority Safety Foundation**: review a versioned authority/dispatch model in the dedicated state and prove it with synthetic records only. Runtime wiring, legacy contract migration, real scans, release and deployment remain separately gated.

### V2.3 Client-Owned Cadence Authority Safety Foundation (Approved Local Slice)

Approved on 2026-10-13 for dormant repository implementation and synthetic concurrency/failure proof. `docs/V2_3_CADENCE_AUTHORITY_SAFETY_FOUNDATION.md` reviews schema 2 of the existing dedicated safety option, explicit migration that preserves/blocks legacy journals, owner-bound dispatch phases and single-CAS journal/authority updates. Existing scheduler, Schedule Apply/preview, protocol, opt-in, rollback execution, release and deployment remain unchanged. Implement and validate this model before any runtime integration decision.

Implemented locally: explicit schema-2 initialization/migration, canonical model fingerprints, atomic cadence/journal commit, conditional single-use dispatch start and atomic completion/due advancement, protected uncertainty, invalidation and in-CAS reservation policy. Twenty-three focused tests passed; the real owned-table database proof confirmed one winner between two processes, failed migration/commit/completion closure, preserved journals and unchanged fixture/actual cron. See the foundation document for proof limits. The next meaningful gate is versioned trusted evidence/eligibility integration, not activation of rollback or global cron interception.

### Released Baseline

- Current released stable version: `v0.5.21`.
- Accepted production baseline: the uploader is production-ready for the validated backup upload, server-runner, WPvivid, status payload, and operator-assisted restore-support scope. Actual-production restore enrollment remains a separate gated project and is not enabled by default.
- `v0.5.21` is the current released baseline. Recent releases through `v0.5.18` added schedule-aware dashboard evidence, preview-only Alynt scan/upload schedule capability reporting, and signed non-mutating `schedule_preview`; `v0.5.19` added guarded `schedule_apply` for the plugin-owned `alynt_scan_upload` cadence only; `v0.5.20` added evidence-only rollback-readiness metadata capture for successful guarded `schedule_apply` actions; `v0.5.21` added guarded, non-mutating `schedule_rollback_preview` support for explicitly opted-in clients while keeping it disabled by default.
- V2.3 `schedule_apply` remains disabled by default on each client. It requires V1 pairing, V2 action opt-in, separate local Schedule Apply opt-in, a fresh matching preview, and local schedule revalidation. Broad client enablement remains a separate per-site approval gate.
- V2.4 cleanup-preview planning and first uploader-side runtime scope are tracked in `docs/V2_4_CLEANUP_PREVIEW_IMPLEMENTATION_PLAN.md`. The first cleanup step is a signed, non-mutating `cleanup_preview` action for aggregate evidence about uploader-owned temporary bookkeeping only, gated by separate local opt-in. `cleanup_apply`, Drime retention/delete, backup-set deletion, restore, arbitrary filesystem browsing, and dashboard Drime credential storage remain unavailable until later protocol/threat-model and approval gates.
- V2.6 restore-readiness producer planning and local implementation are tracked in `docs/V2_6_RESTORE_READINESS_PRODUCER_DESIGN.md`. The first uploader-side slice is implemented locally for review as optional status-payload evidence only, matching the already released dashboard-side consumer shape and keeping restore staging, package download/unpack/import/overwrite, restore execution, Drime mutation, arbitrary filesystem browsing, dashboard Drime credentials, raw paths, filenames, package names, backup IDs, object IDs, signed URLs, SQL, commands, and package internals out of scope.
- `v0.5.10` and `v0.5.11` completed the dashboard/WPvivid schedule-aware status payload work: the authenticated read-only status payload can report redacted WPvivid schedule policy, including WPvivid Pro/addon schedule detection, so central monitoring can use site-specific freshness expectations.
- `v0.5.9` reduced noisy final failed-upload notifications for transient Drime `429` and `5xx` responses and stopped automatic scans from requeueing signatures already in the failed-upload registry.
- Production-simulation restore automation and its release-quality corrections were released in `v0.5.1`; GitHub CI passed on PHP 7.4 and 8.3, the generated release asset was audited, and a real WordPress Updates-screen rehearsal upgraded `plugin-tester.local` from `0.4.0` to `0.5.1` while preserving the active plugin state.
- Automatic pre-restore backup creation has been released in `v0.4.0`; feature-stage reviews, local validation, real staging combined restore rehearsal, GitHub release asset build, and LocalWP Alynt Plugin Updater install rehearsal passed.
- Automatic local server outbox retention after confirmed upload has been released in `v0.3.2`; feature-stage reviews, local validation, staging retention test, staging cleanup/recovery verification, GitHub release asset build, and LocalWP Alynt Plugin Updater install rehearsal passed.
- Mandatory per-package Drime folders for server/generic-outbox uploads were released in `v0.3.1`; real staging package-folder E2E, staging updater rehearsal, and LocalWP Plugins-screen updater rehearsal passed.
- Development repo: `C:\Development\WordPress\Plugins\alynt-drime-backups-uploader`.
- Current post-release proof gate: `v0.5.21` is released and deployed across the tracked dashboard/client rollout set. Runtime rollback-preview proof still requires a separately approved pilot with fresh, unexpired rollback metadata from a recent successful `schedule_apply`; existing older apply metadata is not reusable because the client expires rollback metadata after one hour. A first approved PureCleanse pilot stopped before any cadence mutation because the client accepted a non-mutating preview, then exposed that schedule-management previews were paced by the generic one-hour action interval even though previews expire after 15 minutes. The follow-up patch keeps scan/upload throttling conservative while giving schedule-management actions a shorter local retry window. `schedule_rollback` remains unavailable.
- GitHub release/update flow has been validated with Alynt Plugin Updater.
- Real WordPress Plugins-screen and Alynt Plugin Updater rehearsals have passed across the release line, including the validated `v0.5.1` and `v0.5.2` baselines and later live rollout/update releases through `v0.5.18`.

## What Is Complete
### Plugin Foundation

- Clean plugin scaffold, settings, queue, registry, uploader, Drime client, cron, admin page, WP-CLI command class, uninstall cleanup, README, changelog, settings docs, and hook docs are in place.
- Build tooling is installed and working.
- Observability and diagnostics are implemented.
- Admin diagnostics export and recent-event views are available.
- Admin tables and status sections have been accessibility-reviewed.
- Uninstall removes plugin-owned options and cron hooks while intentionally leaving backup archives, runner files, and restore staging folders untouched.

### Producer-Agnostic Backup Source Architecture

- The plugin is no longer WPvivid-specific.
- Backup sources are represented through `Alynt_Drime_Backups_Uploader_Producer_Interface`.
- The scanner combines normalized candidates from registered producers.
- Producers do not contain Drime upload logic.
- Current producers:
  - `wpvivid`: scans WPvivid local backup archives.
  - `generic_outbox`: scans a configured server-side outbox for completed backup packages from the included runner or another backup producer.
- Producer documentation is maintained in `docs/PRODUCER_ADAPTERS.md`.

### WPvivid Producer

- WPvivid Free/Pro source and runtime option shapes were reviewed.
- Real single-file database backup fixture was tested.
- WPvivid-list-backed split-part fixture validated `.part001.zip` / `.part002.zip` scanner gating.
- A real WPvivid backup-engine-generated six-part files-and-database backup passed incomplete-set gating, 300-second stability gating, Drime upload, Drime download/hash verification, WPvivid rescan, and destructive LocalWP restore validation on 2026-07-14.

### Generic Server Outbox Producer

- Scans a configured local outbox directory.
- Ignores temporary and unsupported files.
- Requires readable, non-empty, stable files before queueing.
- Uses age and unchanged-size checks before queueing.
- Reads manifest, checksum, package-level remote-index, and folder catalog snapshot sidecars after the main archive is stable.
- Supports server-runner packages and future producer outputs as long as they follow the normalized candidate shape.

### Server-Side Backup Runner

- First-pass PHP CLI runner is included under `server-runner/`.
- Designed for GridPane-style WordPress servers.
- Creates `.tar.gz` packages containing WordPress files plus optional `database.sql`.
- Uses WP-CLI for database export.
- Uses `tar` for filesystem archive creation.
- Writes manifest, SHA-256, package-level remote-index, and folder catalog snapshot sidecars.
- Writes temporary archive files first, then atomically moves completed packages into the outbox.
- Uses a runner-level lock to avoid overlapping package creation.
- Health checks verify required paths, free space, `tar`, WP-CLI, and WordPress path assumptions.
- Handles GNU tar live-file churn warnings conservatively when a usable archive was created.
- Settings screen generates guided single-line setup commands for runner install/update, first package verification, scan/upload, and cron review.
- The runner install command embeds non-secret `config.json` content so operators do not have to manually save a separate config file.
- Generated server cron runs the plugin's scheduled scan/upload hooks through WP-CLI so cron health evidence stays accurate.

### Upload Flow

- Direct small-file upload and multipart upload are implemented.
- Duplicate handling supports skip and rename behavior.
- Destination folder preview, workspace selection, and relative-path upload handling are implemented.
- Optional per-source Drime relative paths are implemented so generic outbox/server-runner packages and WPvivid packages can upload to separate subfolders while sharing the same workspace/base folder. Empty per-source paths fall back to the shared relative path.
- Production-oriented upload defaults are implemented for new installs: minimum file age defaults to 300 seconds and multipart chunk size defaults to 128 MB for large backups when server resources support it.
- Multipart resume, stale active upload clearing, retry handling, and failure registry behavior are implemented.
- Manifest/checksum/remote-index/remote-catalog sidecars are uploaded with server-runner packages.
- Manual remote retention is implemented conservatively:
  - registry-owned uploads only;
  - disabled by default;
  - 60-day default;
  - Drime trash only;
  - no permanent remote deletion path.

### Restore Flow Documentation And Runner Support

- Restore documentation exists in `docs/RESTORE_RUNBOOK.md`.
- Restore rehearsal checklist/report template exists in `docs/RESTORE_REHEARSAL_CHECKLIST.md`.
- Staging-only destructive restore automation version 1 is implemented and tracked in `docs/DESTRUCTIVE_RESTORE_AUTOMATION_PLAN.md`; production-simulation restore support is implemented, while actual-production restore enrollment remains a separate future gated operational extension.
- First read-only GridPane investigation findings for `alyntdrime.sitesmain.com` are recorded in that plan.
- Remote discovery notes exist in `docs/REMOTE_RESTORE_DISCOVERY.md`.
- Package security boundaries are documented in `docs/PACKAGE_SECURITY.md`.
- Current restore support includes non-destructive and staging-only destructive gates:
  - fetch a known Drime package plus sidecars;
  - verify manifest/checksum sidecars;
  - inspect package metadata and archive contents;
  - stage the package into a separate restore directory;
  - write `RESTORE_NOTES.txt` and `RESTORE_REPORT.json`;
  - run `restore-dry-run` with optional evidence reports;
  - validate matching pre-restore backup evidence before any apply;
  - create staging pre-restore database/file backup evidence during `restore-apply` when `--create-pre-restore-backup=1` is explicitly supplied;
  - run staging-only `restore-apply --scope=database`, `--scope=files`, or `--scope=files-and-database` only with `--confirm=restore-staging-site`.
- Database, file, and combined staging restore rehearsals passed on `alyntdrime.sitesmain.com`.
- Automatic pre-restore backup creation passed a real combined staging restore rehearsal on `alyntdrime.sitesmain.com` with package `alyntdrime-sitesmain-com-20260712-173228`.
- Restore apply reports include missing symlink/drop-in and post-restore manual-review guidance for known drop-ins such as Query Monitor's `wp-content/db.php`.
- Production restore remains a future gated project.

### Operator-Approved Local Cleanup
- The server runner supports `cleanup-preview` for read-only review of old local outbox package sets and restore staging directories.
- The server runner supports `cleanup` only when the operator passes `--confirm=delete-local-artifacts`.
- Cleanup execution deletes only candidates discovered from the configured outbox and restore paths.
- Cleanup execution removes selected local archives plus known sidecars (`.manifest.json`, `.sha256`, `.sha256sum`, `.remote-index.json`, and `.remote-catalog.json`) and selected restore staging directories.
- Cleanup execution does not contact Drime, delete remote files, import databases, overwrite WordPress files, or run automatically from plugin uninstall.

### Dashboard Readiness Foundation

- A redacted status payload contract exists in `docs/STATUS_PAYLOAD.md`.
- The status payload is usable for wp-admin, WP-CLI, diagnostics, and the separate centralized dashboard plugin.
- No public dashboard REST endpoint is enabled by default.
- The read-only dashboard status endpoint requires explicit pairing/enrollment, scoped authentication, and redaction enforcement.
- V2.1 adds a separate, disabled-by-default signed action-intent endpoint for the single bounded `scan_upload_now` request after administrator opt-in.
- V2.3 adds preview-only Alynt scan/upload schedule capability reporting, a signed non-mutating `schedule_preview` action after administrator opt-in, separately opted-in guarded `schedule_apply` for the plugin-owned Alynt scan/upload cadence only, rollback-readiness metadata capture, and release-candidate support for separately opted-in non-mutating `schedule_rollback_preview`.
- Separate dashboard plugin preparation is documented historically in `docs/CENTRAL_DASHBOARD_PROJECT_PLAN.md`; the active dashboard implementation now lives in the dashboard repository.

### Dashboard WPvivid Schedule-Aware Status Payload Slice

Status: completed and released in `v0.5.10` and `v0.5.11`.

Goal:

- Let the read-only dashboard understand the client's intended WPvivid cadence without hardcoding one global WPvivid freshness policy for every site.
- Keep the dashboard contract additive, schema-1 compatible, and redacted.

Implementation direction:

- Add optional `backup_sources.wpvivid.schedule_policy` to the default status payload with path mode disabled.
- Detect the known WPvivid Free local backup schedule from `wpvivid_schedule_setting`, WPvivid Pro/addon local schedules from `wpvivid_schedule_addon_setting` and `wpvivid_incremental_schedules`, and WordPress cron recurrence metadata such as `wpvivid_main_schedule_event` when no schedule option state is available.
- Report only safe scalar fields: detected flag, redacted basis, sanitized recurrence key, supported schedule count, interval seconds, grace seconds, and recommended policy window seconds.
- If multiple supported local WPvivid schedules are discovered, use the least frequent local cadence (largest interval) for the aggregate WPvivid freshness policy.
- Ignore unknown, disabled, or remote-only schedules rather than guessing.
- Do not expose raw WPvivid option blobs, local filesystem paths, backup IDs, task IDs, package names, Drime identifiers, credentials, database values, or secrets.

Acceptance:

- Existing dashboard clients remain compatible because the field is optional and additive under schema version `1`.
- The dashboard can use detected WPvivid schedule policy on every normal polling cycle.
- The status payload remains safe for authenticated central-dashboard polling.
- WPvivid Free, WPvivid Pro/addon, incremental schedule, and WP-Cron fallback detection are represented only through redacted scalar policy fields.

### Dashboard V2.3 Schedule Apply Implementation Slice

Status: released in uploader `v0.5.19`. Client-side Schedule Apply remains disabled by default and requires separate local opt-in before capability reporting advertises apply support.

Goal:

- Implement the first mutating dashboard-requested schedule action while keeping it narrow, disabled by default, and reversible enough for a later rollback slice.
- Limit the first apply target to this plugin's own `alynt_scan_upload` cadence.
- Require a fresh successful `schedule_preview` before apply.
- Revalidate local schedule state on the client before mutation.
- Keep rollback execution, WPvivid schedule changes, server-runner schedule changes, backup creation, cleanup/delete, restore, arbitrary commands, and Drime credential changes out of scope.
- Treat rollback metadata capture/readiness as the next separate planning slice; it must not enable `schedule_rollback`.

Planning/scope artifact:

- `docs/V2_3_SCHEDULE_APPLY_IMPLEMENTATION_PLAN.md`

Implemented local direction:

- Added a separate local schedule-mutation policy after V2 action opt-in; default disabled.
- Report `apply_supported: true` only when the local policy and safe `alynt_scan_upload` schedule detection are active.
- Persist short-lived preview fingerprints/evidence from successful `schedule_preview` actions for apply validation.
- Apply only allowlisted cadence labels through WordPress scheduling APIs.
- Store only redacted action evidence in status/action history.

Released boundaries:

- `schedule_apply` is absent unless local schedule mutation is explicitly enabled.
- `schedule_apply` targets only `alynt_scan_upload`.
- Apply requires a matching successful `schedule_preview` action ID and preview fingerprint.
- Preview expiry is 15 minutes.
- Client revalidates the current schedule fingerprint before mutation.
- Client uses WordPress scheduling APIs and allowlisted cadence labels only.
- Apply result reports rollback unavailable; dedicated rollback metadata capture/readiness remains a future slice.
- WPvivid schedule changes, server-runner schedule changes, disable/pause, fresh backup creation, restore, delete, cleanup, arbitrary settings, filesystem paths, commands, and Drime credential actions remain unavailable.

Remaining after release/deploy:

- Keep client-side Schedule Apply disabled unless a site is explicitly approved for local opt-in.
- Monitor live/pilot evidence for schedule-apply stability.
- Plan rollback metadata capture/readiness as a separate slice before any `schedule_rollback` action is designed.
- Keep `schedule_rollback` unavailable until separately approved, implemented, reviewed, released, and proven.

### Dashboard V2.3 Rollback Metadata Capture / Readiness Slice

Status: released in uploader `v0.5.20`. No runtime rollback behavior is approved.

Goal:

- Capture bounded support-safe previous-schedule metadata after a successful `schedule_apply` so future rollback design has reliable evidence.
- Keep `schedule_rollback` rejected/unavailable.
- Avoid exposing raw cron arrays, option blobs, filesystem paths, shell/user context, backup package names, Drime IDs, credentials, or arbitrary settings.

Planning/scope artifact:

- Dashboard `docs/V2_3_ROLLBACK_METADATA_CAPTURE_PLAN.md`

Initial direction:

- Store metadata in the existing bounded remote-action state/audit store.
- Report only redacted scalar fields such as previous cadence, applied cadence, before/after fingerprints, capture time, expiry time, source action IDs, and the explicit unavailable reason `schedule_rollback_runtime_not_implemented`.
- Keep `rollback_available` false until a later approved runtime rollback slice exists.
- Add tests proving metadata capture does not make `schedule_rollback` dispatchable.

### Dashboard V2.3 Schedule Rollback Preview Client Slice

Status: release candidate in `v0.5.21`; not released, not deployed, and not enabled on any client by default.

Goal:

- Let the dashboard request a non-mutating rollback-readiness preview for one previous successful `schedule_apply` record.
- Validate that the source apply record exists, succeeded, still has matching rollback metadata, and that the current local Alynt scan/upload schedule still matches the post-apply fingerprint.
- Return only support-safe scalar evidence for operator review.
- Keep actual rollback execution, schedule rollback apply, WPvivid schedule changes, server-runner schedule changes, backup creation, restore, delete, cleanup, arbitrary settings, filesystem paths, commands, and Drime credential actions unavailable.

Implemented local direction:

- Added a separate local rollback-preview opt-in after V2 action opt-in; default disabled.
- Accepted only the bounded `schedule_rollback_preview` action with `schedule_id`, `source_apply_action_id`, `rollback_metadata_fingerprint`, and `capability_version`.
- Validated the source `schedule_apply` action, rollback metadata fingerprint, metadata expiry, allowlisted cadence labels, and current schedule fingerprint before returning readiness evidence.
- Reported `rollback_preview_supported` only when the client is paired, V2 actions are opted in, the Alynt scan/upload schedule is manageable, and the separate local rollback-preview policy is enabled.
- Stored sanitized rollback-preview results in the existing bounded remote-action state/audit store, forcing `rollback_supported` and rollback apply support to false.

Boundaries:

- `schedule_rollback_preview` is absent unless local rollback-preview policy is explicitly enabled.
- The preview targets only `alynt_scan_upload`.
- The preview does not call WordPress schedule mutation APIs.
- `schedule_rollback` remains unsupported and is not dispatchable.
- Rollback preview support does not grant rollback execution.
- Client rollout, release packaging, dashboard pilot proof, and any future rollback execution design remain separate gates.

Validation on 2026-09-22:

- Feature Light Review: passed for the local rollback-preview/supporting refactor surface; the slice touches REST action parsing, option state, status capability reporting, bounded action storage, WP-Cron schedule inspection, and tests.
- Feature Bloat And Structure Review Phase 1: explicit base ref `fe0adda`; changed production PHP files are all below the 300-line feature threshold. Oversized changed files are test classes only (`tests/RemoteActionIntentEndpointTest.php`, `tests/RemoteActionWorkerTest.php`, `tests/DashboardConnectionTest.php`) and are deferred to a later test-structure pass rather than changed in this behavior slice.
- Feature Security Review: passed; the rollback-preview request is allowlisted, sanitized, signed through the existing action-intent endpoint, gated behind local policy, and stores only sanitized support-safe evidence.
- Targeted tests passed: `RemoteActionWorkerTest`, `RemoteActionIntentEndpointTest`, `RemoteActionStoreTest`, `DashboardConnectionTest`, and `HealthSummaryTest`.
- Full validation passed: `npm.cmd test` (290 tests, 2408 assertions, 4 skipped), `npm.cmd run lint`, `npm.cmd run build`, and `git diff --check origin/master..HEAD`.

### Dashboard V2.6 Restore Readiness Producer Design Slice

Status: implemented locally for review; not released, not deployed, and not enabled on any live client beyond ordinary status payload behavior.

Goal:

- Produce optional support-safe `restore_readiness` status evidence that the separate dashboard can display through its released dashboard-side consumer.
- Keep the evidence read-only, additive under status schema version `1`, and absent when no valid candidate evidence exists.
- Summarize only allowlisted source-level states for `server` and `wpvivid` candidates.
- Keep restore staging, package download, unpacking, import, overwrite, restore execution, Drime mutation, arbitrary filesystem browsing, dashboard Drime credentials, raw paths, filenames, package names, backup IDs, Drime object IDs, signed URLs, SQL, commands, package internals, and production data changes out of scope.

Design artifact:

- `docs/V2_6_RESTORE_READINESS_PRODUCER_DESIGN.md`

Recommended first implementation direction:

- Status-payload producer only.
- Reuses local uploader-owned registry/source/sidecar evidence without calling Drime from the dashboard or exposing local path mode.
- Generates opaque candidate references that cannot be reversed into filenames, package names, paths, Drime IDs, or backup IDs.
- Adds redaction and status-payload tests for server/WPvivid evidence and absent-evidence behavior.
- Requires applicable ds2 feature workflows and release validation before any release gate.

Local validation:

- `php -l includes\trait-health-summary-restore-readiness.php`
- `npm.cmd test -- --filter HealthSummaryTest`
- `npm.cmd test`
- `npm.cmd run lint`
- `git diff --check`

### Release And Validation Workflows

- Pre-release review workflows have been run where they made sense for the completed baseline.
- The plugin has been added to the release/checklist tracking flow through the wp-plugin-toolkit process.
- GitHub release asset install/update validation passed for `v0.2.1`.
- Alynt Plugin Updater compatibility passed for `v0.2.1`.
- GridPane staging parity passed for `alyntdrime.sitesmain.com` at active plugin version `0.2.1`.

## Latest Validation Snapshot

Latest source/runtime validation snapshot after the WPvivid split-backup confidence rehearsal: 2026-07-14.

Passed locally for the latest restore/pre-restore source state:

- `php .\vendor\bin\phpunit --do-not-cache-result`: 169 tests, 1130 assertions, with the expected Windows symlink skip.
- `npm.cmd run lint`: PHPCS passed across 54 files.
- `npm.cmd run build`: build completed.
- Focused automatic pre-restore backup creation tests passed.
- PHP syntax checks passed for the runner and new test file.
- `git diff --check` passed with only known line-ending warnings in text/generated files where noted.
- `npm.cmd audit` and Composer audit were not rerun for this feature slice.

Historical E2E validation recorded in this plan and supporting docs:

- LocalWP `plugin-tester.local` admin/settings/package/update validation.
- GridPane staging site `alyntdrime.sitesmain.com` server-runner package creation, manifest/checksum sidecars, package inspection, plugin scan/queue, retry upload to Drime, uploaded registry recording, and clean queue/failed state afterward.
- Real WPvivid split-backup E2E passed on 2026-07-14 using live source `unconditionyou.com` and non-production restore target `plugin-tester.local`: WPvivid Free `0.9.130` and Pro `2.2.47` created backup `wpvivid-cf7afa1a987c6` as six `.partNNN.zip` files; Alynt incomplete/stability gates held the set until complete and 300 seconds old; all six parts uploaded to `/unconditionyou.com/wpvivid`; Drime downloads matched the live source SHA-256 hashes; WPvivid rescanned the set as one complete backup; files and database restored successfully; the target retained `http://plugin-tester.local`, rendered the restored `UnconditionYou` site with HTTP `200`, and showed no browser console errors. Large live/local rehearsal copies were removed after approval, while the Drime package, small evidence, and pre-restore database export were retained.
- Final 2026-06-28 LocalWP E2E passed after refreshing the runtime copy from source: admin UI rendered with rebuilt assets and clean `alyntDrimeBackups` namespace, status tables measured consistently, generic outbox scanning queued one package, the empty-token/workspace upload guardrail failed safely, and temporary state/artifacts were restored.
- Final 2026-06-28 GridPane staging E2E passed after refreshing plugin and runner runtime files from source: runner health passed, package `alyntdrime-sitesmain-com-20260628-145312.tar.gz` was created and verified, scan queued it, retry upload completed, uploaded registry recorded Drime file entry `766821258` plus four sidecars, diagnostics settings were restored, and final status was queue `0`, failed `0`, uploaded `7`, active upload `false`.
- Staging package verified after GridPane tar-warning hardening: `alyntdrime-sitesmain-com-20260626-165727.tar.gz`.
- Site-by-site rollout runbook dry run passed on GridPane staging `alyntdrime.sitesmain.com` on 2026-06-27: plugin updated to `0.1.1`, runner health passed, package `alyntdrime-sitesmain-com-20260627-103909.tar.gz` was created, verified, scanned after the configured 900-second stability window, uploaded to Drime with manifest/checksum sidecars, fetched back from Drime, verified, inspected, and staged to `/var/www/alyntdrime.sitesmain.com/restores/alynt-drime-backups/alyntdrime-sitesmain-com-20260627-103909` with no database import or live file overwrite.
- Approved local cleanup after the dry run removed the `alyntdrime-sitesmain-com-20260627-103909` outbox package/sidecars, fetched download copy/sidecars, and restore staging directory. Staging disk usage returned from 82% to 66%; the Drime uploaded copy remains available.
- Real automatic pre-restore backup creation rehearsal passed on GridPane staging `alyntdrime.sitesmain.com` on 2026-07-12: runner source commit `7445594` was installed, package `alyntdrime-sitesmain-com-20260712-173228.tar.gz` was created, verified, and staged; `restore-apply --scope=files-and-database --create-pre-restore-backup=1 --confirm=restore-staging-site` created pre-restore database/file evidence, replaced files, imported the database, and wrote `RESTORE_APPLY_REPORT-alyntdrime-sitesmain-com-20260712-173228-20260712-173925.json`; post-apply WP-CLI URL, core, database, and HTTPS `200` checks passed; large package, staging directory, pre-restore file tarball, and temporary restore config were removed; small evidence/report files plus the pre-restore database export were retained.

## Test Targets

### LocalWP

- Site key: `plugin-tester`.
- Mode: `local-only` unless a future task says otherwise.
- LocalWP site name: `Plugin Tester`.
- LocalWP domain: `plugin-tester.local`.
- WordPress path: `C:\Users\Captain\Local Sites\plugin-tester\app\public`.
- Follow the Site Operations confirmation gate before installing, testing, or changing the LocalWP runtime copy.
- Check Novamira MCP availability before LocalWP runtime testing.

### GridPane Staging

- SSH alias: `sites-main`.
- Staging site path: `/var/www/alyntdrime.sitesmain.com`.
- Keep this target as the primary server-side backup automation staging site until replaced.
- Treat server writes, cron edits, restore staging, remote Drime cleanup, and package deletion as approval-required operations.

## Known Boundaries And Confidence Gaps

- The new plugin is production-ready for the validated baseline, but broad rollout should still be staged site-by-site.
- Server-runner packages are logical WordPress backups, not transactional filesystem snapshots.
- High-write sites may need maintenance windows or stricter future consistency modes.
- Full backup-engine-generated WPvivid split backup E2E passed on 2026-07-14. The remaining WPvivid boundary is runtime enumeration of Pro filtered backup-list names beyond `wpvivid_backup_list`.
- Live rate-limit induction remains intentionally untested to avoid abusive Drime API traffic.
- Composer audit has previously been blocked locally when Composer was unavailable; rerun when Composer is available in the relevant environment.
- Staging restore apply is implemented and rehearsed, but production database import and file replacement remain intentionally gated future work.
- The separate centralized dashboard plugin and V1 read-only polling foundation are implemented. V2.1 Request Backup Now remains a release-candidate slice and is limited to signed, separately opted-in `scan_upload_now`.
- Third-party producer adapters beyond WPvivid and generic outbox are not implemented yet.
- Drime workspace destination guardrails are implemented in source/docs and passed feature-stage review workflows.

## Roadmap / Completed Slices And Deferred Backlog

### 1. Plan And Documentation Hygiene

Status: completed for the current pre-release preparation pass.

Goal:

- Keep this plan aligned with the new plugin baseline.
- Keep old plugin-line history out of the active implementation roadmap.
- Preserve only the history that helps future release, support, or rollout decisions.

Acceptance:

- Current stable baseline is obvious.
- Completed features are separated from future backlog.
- Future items are scoped to the new plugin only.
- Validation status is current and not mixed with older copied feature-slice notes.

### 2. Site-By-Site Rollout Runbook

Status: drafted in `docs/SITE_ROLLOUT_RUNBOOK.md` and dry-run validated on GridPane staging.

Goal:

- Create a practical operator runbook for adding a new GridPane-hosted site to the backup flow.

Expected coverage:

- Install or update the plugin.
- Configure Drime credentials and destination.
- Choose WPvivid producer, generic outbox producer, or both with clear duplication warnings.
- Configure server outbox path.
- Generate and review server-runner config.
- Install runner files as the site user.
- Run runner health check.
- Add server cron.
- Confirm WP-CLI scheduled scans are observed.
- Run first package creation.
- Confirm scan, queue, upload, registry, and status payload.
- Run fetch/verify/stage restore inspection for server-runner packages before relying on that site flow.

Current artifact:

- `docs/SITE_ROLLOUT_RUNBOOK.md` now provides the operator checklist and GridPane rollout phases.
- Dry-run validation passed on `alyntdrime.sitesmain.com` using package `alyntdrime-sitesmain-com-20260627-103909.tar.gz`.

### 3. Broader Server-Side Backup Automation Support

Status: documentation, local package inventory, package-level remote-index sidecars, folder catalog snapshot sidecars, mandatory per-package Drime folders, cleanup preview/execution, light consistency mode, multiple standalone site guidance, and server-cron review UX implemented.

Goal:

- Make the server-side backup producer story stronger beyond the first GridPane `.tar.gz` runner.

Implemented first slice:

- Added `docs/SERVER_BACKUP_AUTOMATION.md` to document the split between package creation and plugin upload, typical cron shape, site-local multiple standalone site layout, disk retention policy, high-write-site boundaries, monitoring commands, and current automation boundaries.
- Linked the guide from `README.md`, `server-runner/README.md`, and `docs/SITE_ROLLOUT_RUNBOOK.md`.
- Kept automatic cron mutation and ungated automatic local artifact deletion out of scope.
- Added `server-runner` JSON package inventory output through `list --format=json` so operators can review local package IDs, archive names, sidecar names, manifest/checksum validity, checksum metadata, manifest metadata, and `verification_ready` flags before restore discovery or cleanup decisions.
- Added `server-runner cleanup-preview` so operators can review old local outbox packages and restore staging folders before disk cleanup. The command is read-only, supports JSON output, and records `destructive_actions_performed` as `false`.
- Added `server-runner cleanup` so operators can delete old local outbox package sets and restore staging directories only after passing `--confirm=delete-local-artifacts`. The command reports `destructive_actions_performed` as `true`, deletes only paths reconstructed from configured local cleanup roots, and leaves Drime untouched.
- Added light consistency mode for high-write-site review. Newly generated configs include `consistency_mode: "light"`, and completed manifest sidecars record database/archive timing, archive warning counts, live file-change warning counts, and `consistency_status` (`clean`, `file_changes_detected`, or `warnings_detected`).
- Added generated **Server Cron Review Commands** so operators can capture the current crontab, build a proposed crontab file with the generated snippet, review a diff, and manually approve the final `crontab` install command.
- Streamlined the server setup UI into four guided copy-paste blocks: install/update the runner, create and verify one test package, scan/upload completed packages, and review/install cron. Each generated shell command is inline/single-line friendly; the cron review block uses several single-line commands instead of a heredoc. The first-test backup command echoes runner output and reports a clear error when no created package path can be detected.
- Updated generated cron upload commands to run `wp cron event run alynt_drime_backups_scan_event alynt_drime_backups_upload_event`, matching the plugin's scheduled-scan health evidence model.
- Added `docs/MULTIPLE_STANDALONE_SITE_RUNNER_GUIDANCE.md` to clarify that this backlog item meant several separate WordPress sites on one server, not WordPress Multisite. The guide documents isolated runner configs, outboxes, work paths, restore paths, cron entries, Drime site folders, monitoring, cleanup-preview use, and common mistakes.
- Added package-level `.remote-index.json` sidecars for server-runner packages. The generic outbox producer reads and uploads those sidecars with the archive, manifest, and checksum so each Drime package set carries non-secret restore discovery metadata.
- Added `.remote-catalog.json` folder catalog snapshot sidecars for server-runner packages. The generic outbox producer reads and uploads those sidecars with the package set so the latest uploaded package can carry a non-secret catalog of the local outbox package set.
- Added mandatory per-package Drime folders for generic outbox/server-runner uploads. The uploader appends a sanitized package-ID folder under the effective server destination path and uploads the archive plus recognized sidecars into that package folder. WPvivid uploads remain unchanged.

Conditional or deferred future work:

- Additional archive formats after real server validation.
- Stronger consistency modes for higher-write sites, such as maintenance-window runbooks, temporary maintenance mode, or host-level snapshots.
- Mutable singleton remote package catalog is deferred unless Drime publishes stable-entry content replacement support. A 2026-07-14 API/OpenAPI review found that uploads create new entries, duplicate validation only reports collisions, and entry updates change metadata only.
- Production-capable restore automation remains a separately gated extension; no additional staging restore helper is currently selected.

Implemented slice: mandatory per-package Drime folders:

- Goal: keep Drime server-backup folders readable by grouping every server-runner/generic-outbox package set inside one Drime child folder named after the package ID.
- Decision: this is not a backward-compatibility-preserving slice. The server-backup plugin flow is still in test/develop, so old flat server uploads are treated as legacy test artifacts that may be ignored, deleted, or manually handled during cleanup.
- Do not add an admin setting or compatibility toggle for flat server uploads.
- WPvivid upload layout remains unchanged for this slice.
- Target Drime layout:

```text
/site.example/server/package-id/
  package-id.tar.gz
  package-id.tar.gz.manifest.json
  package-id.tar.gz.sha256
  package-id.tar.gz.remote-index.json
  package-id.tar.gz.remote-catalog.json
```

- Implementation notes:
  - Derive the package folder name from the normalized package record `package_id`.
  - Resolve the effective server destination path first, including the generic-outbox/server-runner relative path, then append the package folder segment before uploading the archive and sidecars.
  - Folder creation should be idempotent so retrying a partially uploaded package reuses the same package folder instead of creating duplicate package folders.
  - Uploaded registry records store the effective package-folder destination path and cache the concrete Drime parent ID for the package folder when available.
  - Remote restore discovery should prefer package-folder layout for server packages. Old flat registry/file evidence may be tolerated defensively, but flat server layout is not an ongoing supported target.
- Validation:
  - Focused tests cover package-folder destination resolution and sidecar upload parent selection.
  - Local validation passed: `php -l` on edited PHP files, `npm.cmd test -- --filter UploaderTest`, full `npm.cmd test` with the expected one skipped symlink test, `npm.cmd run lint`, and `git diff --check` with only existing line-ending warnings.
  - Real staging E2E verification passed on `alyntdrime.sitesmain.com` on 2026-07-02 using package `alyntdrime-sitesmain-com-20260702-193628`.
  - Staging upload created Drime package folder `/alyntdrime.sitesmain.com/workflow-test/alyntdrime-sitesmain-com-20260702-193628/` in workspace `4886`; archive file entry `770366046` and all four sidecars shared package-folder parent ID `770364812`.
  - Drime API folder verification found package folder hash `NzcwMzY0ODEyfA` with five files: archive, manifest, checksum, remote-index, and remote-catalog.
  - Server-runner `fetch` from package-folder hash `NzcwMzY0ODEyfA` downloaded the archive plus required manifest/checksum sidecars, and `verify` passed against the fetched package.
- Feature-stage workflow results:
  - Feature Light Review: completed with one auto-fix. The uploader now passes effective upload settings into direct and multipart Drime client calls, so package-folder relative paths work even when no selected base folder ID/hash is configured.
  - Feature Bloat And Structure Review: completed using `feature-bloat-report.ps1` with base ref `origin/master`. `includes/trait-drime-client-multipart.php` was trimmed from 302 to 300 total lines; remaining oversized changed files are existing architecture-sensitive files (`includes/class-uploader.php` and `tests/UploaderTest.php`) and were not split during this feature-stage pass.
  - Feature UI/UX Implementation Review: not applicable; no admin UI, frontend UI, forms, AJAX interactions, notices, JavaScript, or user-facing copy were added.
  - Feature Security Review: passed; package folder names are sanitized and length-bounded, saved relative paths remain sanitized, no new endpoint/nonce/capability surface was added, and Drime tokens are not logged or exposed.
  - Documentation Sync Audit: completed with one auto-fix. `readme.txt` now records the package-folder behavior under `Unreleased` instead of the already released `0.3.0` section.

Light consistency mode validation:

- Local focused tests passed for generated config output and clean package metadata.
- Staging validation target: `sites-main:/var/www/alyntdrime.sitesmain.com`.
- Staging free-space precheck on 2026-06-27 showed `/` with about 13 GB available and the site directory at about 4.1 GB, enough for one controlled package run.
- Staging health check passed using a separate test runner/config pair, leaving the existing installed runner/config untouched.
- Staging package creation passed on 2026-06-27 with package `alyntdrime-sitesmain-com-20260627-173914.tar.gz`.
- Staging verification passed for that package checksum and sidecars.
- Staging inventory reported `consistency_mode: light`, `consistency_status: clean`, and `verification_ready: true`.
- Staging manifest recorded `file_archive_exit_code: 0`, `file_archive_warning_count: 0`, and `file_archive_live_change_warning_count: 0`.
- Temporary staging test runner/config files and the 1.8 GB test package plus sidecars were removed after validation; final staging free-space check returned `/` to about 13 GB available.

Light consistency mode feature workflow results:

- Feature Light Review: passed; change is limited to runner manifest/inventory/report metadata, generated config output, tests, and documentation.
- Feature Bloat And Structure Review: completed with explicit base ref `origin/master`; the standalone runner remains oversized as an existing architecture-sensitive file, while changed admin/test files remain under threshold. No feature-stage split was safe or necessary.
- Feature UI/UX Implementation Review: not required beyond confirming generated admin config output remains read-only and no new control or workflow state was added.
- Feature Security Review: passed; the new metadata is non-secret timing/count/status data, uses existing local runner config, performs no new remote calls, and does not add destructive actions.
- Documentation Sync Audit: completed; README, readme.txt, server-runner docs, server automation docs, consistency model docs, changelog, and this plan now describe light consistency mode.
- Final validation: `npm.cmd test` passed with 135 tests and 702 assertions; `npm.cmd run lint` passed; `git diff --check` passed with only existing line-ending warnings for generated/text files.

Server cron review UX feature workflow results:

- Feature Light Review: passed; change is limited to a read-only generated admin textarea, one helper method that builds conservative crontab review commands, focused regression coverage, and documentation.
- Feature Bloat And Structure Review: completed with explicit base ref `origin/master`; `includes/trait-admin-page-source-settings.php` is now 24 lines over the 300-line guideline, but a feature-stage split was deferred because the helper remains tightly coupled to the existing server-runner snippet generation and a cosmetic split would add churn without reducing risk. Existing oversized architecture files remain unchanged by this slice.
- Feature UI/UX Implementation Review: passed; the new field uses the existing WordPress form-table pattern with a matching label, readonly textarea, associated help text, and no destructive button or automatic cron install action.
- Feature Security Review: passed; no new POST/GET/REST/AJAX surface was added, output is escaped through the existing admin rendering pattern, generated commands do not include Drime tokens, and the final `crontab` install command remains commented for operator approval.
- Documentation Sync Audit: completed; README, readme.txt, changelog, server-runner docs, settings docs, server automation guide, rollout runbook, POT file, and this plan now describe the server-cron review workflow.
- Final validation: `php -l` passed for the changed admin trait; focused `AdminPageSettingsTest` passed with 7 tests and 35 assertions; focused PHPCS passed; POT regeneration passed with WP-CLI deprecation warnings from the phar; `npm.cmd test` passed with 136 tests and 709 assertions; `npm.cmd run lint` passed; `npm.cmd run build` passed; `git diff --check` passed with only existing line-ending warnings for `readme.txt` and the generated POT file.

Guided manual server setup commands feature workflow results:

- Feature Light Review: passed after one small auto-fix. The first-test backup command now keeps runner output visible and prints a clear failure message if the created package path cannot be parsed.
- Feature Bloat And Structure Review: completed with default `origin/master` boundary. Measurement reported four changed PHP/CSS files and one oversized existing file, `includes/trait-admin-page-source-settings.php` at 349 total lines, 49 over the feature-stage guideline. A feature-stage split remains deferred because the server-runner command helpers are tightly coupled to the existing admin source settings trait and a cosmetic split would add churn without reducing setup risk.
- Feature UI/UX Implementation Review: passed; the setup UI uses the existing WordPress form-table pattern with matching labels, readonly textareas, associated descriptions, and no automatic destructive cron install action.
- Feature Security Review: passed; generated commands are escaped through existing admin rendering, shell arguments are POSIX-quoted, Drime credentials are not exposed in command snippets, and cron installation remains operator-approved.
- Documentation Sync Audit: completed; README, readme.txt, changelog, settings docs, server automation docs, rollout runbook, multiple standalone site guide, server-runner README, POT file, checklist, and this plan now describe the guided inline-command setup flow.
- Final validation: `php -l` passed for the changed admin trait and focused test file; focused `AdminPageSettingsTest` passed with 10 tests and 54 assertions; `npm.cmd test` passed with 158 tests, 1062 assertions, and 1 skipped test; `npm.cmd run lint` passed across 53 files; `npm.cmd run build` passed; POT regeneration passed with WP-CLI dependency deprecation warnings; `git diff --check` passed with line-ending normalization warnings only.

Multiple standalone site runner guidance feature workflow results:

- Feature Light Review: passed; change is documentation-only and clarifies the operator model for several separate WordPress sites on the same GridPane/VPS server.
- Feature Bloat And Structure Review: not applicable; no production PHP, JavaScript, CSS, or file structure changed.
- Feature UI/UX Implementation Review: not applicable; no admin UI or frontend UI changed.
- Feature Security Review: completed as a boundary review; the guidance keeps runner configs, outboxes, restore paths, cron entries, and Drime site folders isolated per standalone site and warns against broad cleanup across several sites.
- Documentation Sync Audit: completed; README, readme.txt, changelog, server-runner docs, server automation docs, rollout runbook, release checklist, and this plan now use "multiple standalone sites" wording and link the focused guidance.

Package-level remote index feature workflow results:

- Feature Light Review: passed; change is limited to runner package sidecar generation, generic-outbox sidecar discovery/upload, local inventory metadata, focused tests, and documentation.
- Feature Bloat And Structure Review: completed with explicit base ref `origin/master`; measurement reported 13 changed PHP files and 4 oversized existing files (`server-runner/alynt-backup-runner.php`, `tests/UploaderTest.php`, `includes/class-uploader.php`, and `includes/class-generic-outbox-producer.php`). The standalone runner and uploader paths remain existing architecture-sensitive files, and the new code is confined to small helper methods plus existing sidecar upload paths.
- Feature UI/UX Implementation Review: not applicable; no admin UI or frontend UI changed.
- Feature Security Review: passed; the remote-index sidecar stores non-secret package metadata only, does not include Drime tokens or signed URLs, omits archive absolute paths, and does not approve restore or destructive actions.
- Documentation Sync Audit: completed; README, readme.txt, changelog, server-runner docs, restore docs, remote discovery docs, automation docs, package security docs, rollout/rehearsal docs, and this plan now document package-level remote-index sidecars while keeping mutable singleton remote catalog work as future.
- Final validation: `php -l` passed for changed PHP files; `npm.cmd test` passed with 136 tests and 734 assertions; `npm.cmd run lint` passed across 53 files; `git diff --check` passed with only the existing `readme.txt` CRLF warning.

Folder catalog snapshot feature workflow results:

- Feature Light Review: passed; change is limited to server-runner catalog snapshot generation, generic-outbox catalog sidecar discovery/upload, queue/retry context preservation, focused tests, and documentation.
- Feature Bloat And Structure Review: completed with explicit base ref `631a684`; measurement reported 13 changed PHP files and 4 oversized existing files (`server-runner/alynt-backup-runner.php`, `tests/UploaderTest.php`, `includes/class-uploader.php`, and `includes/class-generic-outbox-producer.php`). The new duplicate JSON sidecar reader was consolidated, and any further split of the standalone runner/uploader/generic producer remains architecture-sensitive rather than a feature-stage cleanup.
- Feature UI/UX Implementation Review: not applicable; no admin UI or frontend UI changed.
- Feature Security Review: passed; the catalog snapshot stores non-secret package metadata, omits archive absolute paths, does not include tokens or signed URLs, follows the same package-basename sidecar safety rule as other sidecars, and does not approve restore or destructive actions.
- Documentation Sync Audit: completed; README, readme.txt, changelog, server-runner docs, restore docs, remote discovery docs, automation docs, package security docs, rollout/rehearsal docs, and this plan now document folder catalog snapshot sidecars while keeping mutable singleton remote catalog replacement as future optional work.
- Final validation: `npm.cmd test` passed with 136 tests and 754 assertions; `npm.cmd run lint` passed across 53 files; `git diff --check` passed with only the existing `readme.txt` CRLF warning.

### 4. Restore Flow Improvements

Status: restore rehearsal, restore report, and richer server-runner CLI guidance slices implemented in source/docs.

Goal:

- Improve operator confidence after backups are in Drime.

Implemented first slice:

- Added `docs/RESTORE_REHEARSAL_CHECKLIST.md` with a guided restore rehearsal checklist, report template, and cleanup decision guidance.
- Linked the rehearsal checklist from `docs/RESTORE_RUNBOOK.md`, `docs/REMOTE_RESTORE_DISCOVERY.md`, and `README.md`.
- Enriched server-runner `RESTORE_NOTES.txt` output with archive format, file root, database dump, and manual inspection reminders.
- Added regression coverage that restore staging notes keep database import and live file overwrite as manual, separately approved operations.
- Added `RESTORE_REPORT.json` output after successful `stage-restore` so restore rehearsals have machine-readable local evidence for package metadata, checksum metadata, verification state, extraction state, and destructive-action boundaries.

Implemented CLI guidance slice:

- Add clearer server-runner CLI guidance after `fetch`, `verify`, `inspect`, and especially `stage-restore`.
- Keep the guidance server/operator focused rather than adding a wp-admin restore UI.
- Keep all restore actions non-destructive.
- Record destructive restore automation as a separate future gated project, not part of this slice.

Feature-stage workflow results:

- Feature Light Review: passed; change is limited to restore docs, runner restore notes, and a regression test.
- Feature Bloat And Structure Review: passed; measurement reported two changed PHP files, with the standalone runner still oversized as an existing file and no new split required for this slice.
- Feature UI/UX Implementation Review: not applicable; no admin UI or frontend UI changed.
- Feature Security Review: passed; no new user input, database writes, REST/AJAX endpoints, or credential exposure added. Restore notes keep destructive restore manual.
- Documentation Sync Audit: completed; README, restore docs, server-runner docs, and changelog now reference the restore rehearsal checklist and unreleased restore-note enhancement.

Server automation documentation slice workflow results:

- Feature Light Review: passed; change is documentation-only and narrows operational expectations without changing runtime behavior.
- Feature Bloat And Structure Review: not applicable; no production code or file structure changed.
- Feature UI/UX Implementation Review: not applicable; no admin UI or frontend UI changed.
- Feature Security Review: not applicable as a code review; the documentation explicitly keeps automatic cron mutation, local deletion, and destructive restore outside the current implementation.
- Documentation Sync Audit: completed; README, server-runner docs, rollout runbook, changelog, and this plan now reference the server backup automation guide.

Local package inventory feature workflow results:

- Feature Light Review: passed after tightening `verification_ready` so it requires a manifest package ID and parseable SHA-256 sidecar value, not just sidecar file presence.
- Feature Bloat And Structure Review: passed; measurement reported `server-runner/alynt-backup-runner.php` as an existing oversized standalone runner and both changed test files under threshold. No feature-stage split was needed.
- Feature UI/UX Implementation Review: not applicable; no admin UI or frontend UI changed.
- Feature Security Review: passed; inventory output is local CLI-only, read-only, does not contact Drime, does not include tokens or signed URLs, and omits archive absolute paths from JSON.
- Documentation Sync Audit: completed; `README.md`, `readme.txt`, server-runner docs, restore docs, remote discovery docs, automation docs, changelog, and this plan now document the local inventory helper.
- Final validation: `npm.cmd test` passed with 124 tests and 617 assertions; `npm.cmd run lint` passed.

Restore validation report feature workflow results:

- Feature Light Review: passed; change is limited to `stage-restore` report output, runner-level restore report coverage, and restore documentation.
- Feature Bloat And Structure Review: passed; measurement reported `server-runner/alynt-backup-runner.php` as an existing oversized standalone runner, `tests/ServerRunnerInventoryTest.php` under threshold, and `tests/ServerRunnerSecurityTest.php` under threshold. No feature-stage split was needed.
- Feature UI/UX Implementation Review: not applicable; no admin UI or frontend UI changed.
- Feature Security Review: passed; `RESTORE_REPORT.json` is local, written only after verified non-destructive restore staging, records explicit destructive-action false states, and does not include Drime tokens, signed URLs, or archive absolute paths.
- Documentation Sync Audit: completed; `README.md`, `readme.txt`, server-runner docs, restore runbook, restore rehearsal checklist, changelog, and this plan now document `RESTORE_REPORT.json`.
- Final validation: `npm.cmd test` passed with 125 tests and 635 assertions; `npm.cmd run lint` passed.

Richer server-runner restore guidance feature workflow results:

- Feature Light Review: passed; change is limited to CLI output guidance for `fetch`, `verify`, `inspect`, and `stage-restore`, focused runner tests, and documentation.
- Feature Bloat And Structure Review: completed with explicit base ref `d15bbd8`; measurement reported 2 changed PHP files and 1 oversized existing file (`server-runner/alynt-backup-runner.php`). The changed test file remains under threshold, and splitting the standalone runner is deferred as architecture-sensitive rather than forced in this feature slice.
- Feature UI/UX Implementation Review: not applicable; no admin UI or frontend UI changed.
- Feature Security Review: passed; the guidance adds no new inputs, writes, remote calls, or restore authority. It repeats that database imports and live file replacement remain separately approved manual work.
- Documentation Sync Audit: completed; `README.md`, `readme.txt`, `CHANGELOG.md`, server-runner docs, restore runbook, restore rehearsal checklist, remote discovery docs, package security docs, and this plan now document the restore guidance boundary.
- Final validation: `php -l server-runner/alynt-backup-runner.php` passed; focused restore/security PHPUnit passed with 9 tests and 118 assertions; `npm.cmd test` passed with 140 tests and 799 assertions; `npm.cmd run lint` passed across 53 files; `git diff --check` passed with only the existing `readme.txt` CRLF warning.

Local cleanup preview feature workflow results:

- Feature Light Review: passed; change is limited to a read-only `server-runner cleanup-preview` command, focused CLI tests, and documentation.
- Feature Bloat And Structure Review: passed; measurement reported `server-runner/alynt-backup-runner.php` as an existing oversized standalone runner. New/changed test files remain under threshold, and shared runner CLI test helpers were extracted to avoid growing the inventory test file.
- Feature UI/UX Implementation Review: not applicable; no admin UI or frontend UI changed.
- Feature Security Review: passed; cleanup preview reads configured local outbox and restore staging paths, outputs basenames and sidecar readiness only, performs no deletion or writes, and records `destructive_actions_performed` as `false`.
- Documentation Sync Audit: completed; `README.md`, `readme.txt`, server-runner docs, server automation docs, changelog, and this plan documented cleanup preview as read-only for that slice. Cleanup execution was added later behind an explicit operator confirmation gate.
- Final validation: `npm.cmd test` passed with 127 tests and 667 assertions; `npm.cmd run lint` passed.

Operator-approved local cleanup execution feature workflow results:

- Feature Light Review: passed; change is limited to a CLI-only cleanup command, path-contained file operations, focused runner tests, and operator documentation.
- Feature Bloat And Structure Review: completed with explicit base ref `728e52f`; measurement reported 3 changed PHP files and 1 oversized existing file (`server-runner/alynt-backup-runner.php`). The new tests remain under threshold, and splitting the standalone runner is deferred as architecture-sensitive rather than forced in this feature slice.
- Feature UI/UX Implementation Review: not applicable; no admin UI or frontend UI changed.
- Feature Security Review: passed; cleanup execution requires `--confirm=delete-local-artifacts`, reconstructs deletion paths from configured outbox/restore roots and basenames, rejects slash-containing names, leaves `cleanup-preview` read-only, and does not contact Drime or perform restore actions.
- Documentation Sync Audit: completed; `README.md`, `readme.txt`, `CHANGELOG.md`, server-runner docs, server automation docs, multiple standalone site guidance, restore rehearsal docs, and this plan now document cleanup preview versus confirmed cleanup execution.
- Final validation: `php -l server-runner/alynt-backup-runner.php` passed; focused cleanup/security PHPUnit passed with 8 tests and 72 assertions; `npm.cmd test` passed with 139 tests and 782 assertions; `npm.cmd run lint` passed across 53 files; `git diff --check` passed with only the existing `readme.txt` CRLF warning.

Remaining possible future work:

- Mutable singleton remote package catalog is deferred unless Drime publishes stable-entry content replacement support. Continue using immutable package-specific catalog snapshots.
- Guided staging-restore wp-admin UI is deferred. Restore operations are rare, server-oriented, and safer through the existing WP-CLI and agent-assisted workflow, which remains available when WordPress administration is inaccessible. Reconsider only if nontechnical operators later need independent browser-based restores.
- Production-capable restore automation remains a separate future gated extension to `docs/DESTRUCTIVE_RESTORE_AUTOMATION_PLAN.md`. Staging-only version 1 is implemented and rehearsed.

### 5. Central Dashboard Plugin Preparation

Status: uploader-side readiness and separate dashboard project plan documented; dashboard plugin remains a separate future project.

Goal:

- Build a separate control-center plugin that monitors multiple sites running Alynt Drime Backups Uploader.

Current uploader-side preparation:

- Stable non-secret `site_uuid` setting exists.
- Redacted status payload contract exists.
- WP-CLI status output exists.
- `docs/CENTRAL_DASHBOARD_READINESS.md` documents the future dashboard boundary, safe first-version fields, endpoint requirements, and explicit non-goals.
- `docs/CENTRAL_DASHBOARD_PROJECT_PLAN.md` documents the recommended read-only dashboard shape, data model, enrollment model, endpoint boundary, polling direction, security boundaries, open decisions, and implementation phases.
- Dashboard project starting decisions are recorded in `docs/CENTRAL_DASHBOARD_PROJECT_PLAN.md`: host site `control-sitesmanage live-only`, plugin name `Alynt Drime Backups Dashboard`, read-only v1 scope, dashboard-generated pairing token, and dashboard polling.

Future dashboard boundaries:

- First version should be read-only monitoring.
- Require explicit pairing/enrollment.
- Require scoped authentication.
- Do not expose local paths or secrets by default.
- Do not trigger remote restore, remote delete, backup execution, settings changes, or credential changes in the first dashboard version.

Feature-stage workflow results:

- Feature Light Review: passed; change is documentation-only and confirms existing uploader-side readiness without starting the separate dashboard plugin.
- Feature Bloat And Structure Review: not applicable; no production code or file structure changed beyond one focused docs page.
- Feature UI/UX Implementation Review: not applicable; no admin UI or dashboard UI changed.
- Feature Security Review: completed as a boundary review; the docs explicitly require opt-in pairing, scoped authentication, redacted payloads, and no remote-control actions for any future endpoint.
- Documentation Sync Audit: completed; README, status payload docs, package security docs, changelog, and this plan now reference the central dashboard readiness boundary.
- Dashboard planning preparation: completed; dashboard implementation remains separate from this uploader plugin.

### 6. Additional Producer Adapters

Status: readiness/backlog guidance documented; no additional third-party adapter selected.

Goal:

- Add adapters for other backup producers only when there is a real need.

Notes:

- The current architecture is ready for more producers.
- Do not spend implementation effort on a specific third-party producer until the target is confirmed.
- Future adapters should follow `docs/PRODUCER_ADAPTERS.md`, keep producer logic separate from Drime upload logic, and add fixture coverage for complete/incomplete backup states.
- `docs/PRODUCER_ADAPTER_BACKLOG.md` now records the decision criteria, evidence requirements, implementation checklist, redaction rules, and target-selection template for future adapters.

Feature-stage workflow results:

- Feature Light Review: passed; change is documentation-only and avoids selecting or implementing a third-party adapter prematurely.
- Feature Bloat And Structure Review: not applicable; no production code changed.
- Feature UI/UX Implementation Review: not applicable; no admin UI or frontend UI changed.
- Feature Security Review: completed as a boundary review; the docs keep producer diagnostics redacted and require package evidence before implementation.
- Documentation Sync Audit: completed; README, producer adapter docs, changelog, and this plan now reference the future adapter decision guide.

### 7. Drime Workspace Destination Guardrails

Status: implemented in source/docs; feature-stage review workflows completed.

Goal:

- Prevent backups from being accidentally configured into the wrong Drime workspace.
- Keep the first-install discovery flow usable, so the operator can still identify the correct workspace ID before locking the site.
- Prefer server/operator-controlled configuration over a separate plugin password.

Implemented behavior:

- Hide and reject Drime workspace ID `0` by default so the personal/general workspace is not selectable for backup destinations.
- Keep blank workspace ID saveable as the first-setup "not configured yet" state so the operator can save the Drime token before loading workspaces.
- Show workspace IDs in the workspace picker labels so operators can identify the correct workspace during setup.
- Add an optional `wp-config.php` allowlist constant:

```php
define( 'ALYNT_DRIME_ALLOWED_WORKSPACE_IDS', '12345' );
```

- Support comma-separated values for future flexibility:

```php
define( 'ALYNT_DRIME_ALLOWED_WORKSPACE_IDS', '12345,67890' );
```

- When the allowlist is absent, show non-personal workspaces so the operator can discover the intended workspace ID.
- When the allowlist is present, show only allowed workspaces in the picker.
- Validate saved settings server-side so a disallowed workspace ID cannot be saved or used even if the UI is bypassed.
- Clear or block folder selections when the saved workspace is no longer allowed, so folders from another workspace are not reused accidentally.
- Add admin copy that explains when workspace selection is restricted by server configuration and shows the constant format.
- Reject disallowed workspace IDs at upload time so stale saved settings from before this feature cannot silently upload to the wrong workspace.

Acceptance:

- Workspace ID `0` is excluded from loaded workspace options by default.
- Existing and newly saved settings cannot use workspace ID `0` as a backup destination.
- A blank first-setup workspace value can be saved, but folder browsing, destination preview, and uploads remain blocked until an allowed non-personal workspace is configured.
- A single allowed workspace constant makes only that workspace selectable.
- Multiple allowed workspace IDs work when explicitly configured.
- Disallowed workspace IDs fail validation with a clear admin-facing message.
- Folder browsing and destination preview respect the allowed workspace rules.
- Documentation explains the setup flow:

```text
Install plugin
Enter Drime token
Load workspaces
See non-personal workspace names with IDs
Choose the intended workspace
Add ALYNT_DRIME_ALLOWED_WORKSPACE_IDS to wp-config.php
Confirm only the allowed workspace remains selectable
Continue folder selection and backup setup
```

Changed files:

- Drime workspace loading/filtering logic.
- Settings sanitization/validation logic.
- Admin workspace picker rendering and JavaScript labels.
- Folder browser, destination preview, and upload worker workspace guards.
- Tests for default ID `0` exclusion, allowlist filtering, save validation, folder/destination guardrails, and upload-time refusal.
- README/readme/settings/security/changelog/plan updates.

Feature-stage workflow results:

- Feature Light Review: passed after the first-setup blank-workspace edge case was fixed; the feature touches admin UI, AJAX-backed workspace loading, settings persistence, Drime folder browsing, destination preview, upload guardrails, and docs.
- Feature Bloat And Structure Review: completed with explicit base ref `origin/master`; dedicated guardrail tests were split out to keep changed test files under threshold. Remaining oversized files are existing architecture-sensitive files (`server-runner/alynt-backup-runner.php`, `includes/class-uploader.php`, `includes/class-settings.php`, and `includes/trait-plugin-admin-actions.php`) and no feature-stage split was safe or necessary.
- Feature UI/UX Implementation Review: passed after preserving the first-setup flow, keeping the workspace field blank until selected, adding actionable validation notice copy, and keeping labels/help text/live status regions translatable and accessible.
- Feature Security Review: passed; inputs are sanitized/validated, outputs are escaped, admin actions remain nonce/capability gated, and destination enforcement occurs server-side at save, folder browse, preview, and upload time.
- Documentation Sync Audit: completed; README, readme.txt, settings docs, package security docs, changelog, POT file, and this plan now describe the workspace guardrail behavior.
- Validation: `npm.cmd run build`, `npm.cmd test`, `npm.cmd run lint`, `git diff --check`, POT regeneration, and the feature bloat report passed. `git diff --check` reports only line-ending warnings for generated/text files.

### 8. Future Release Workflow

Status: established as a recurring workflow; inactive until the next feature or release-candidate pass.

After each new feature slice is added, run the applicable feature-stage workflows from `wp-plugin-toolkit` in this order, whichever are necessary for the actual change:

1. `C:\Users\Captain\Documents\AI Workflows\Toolkits\wp-plugin-toolkit\d4-prompts\ds2-feature\FEATURE_LIGHT_REVIEW_PROMPT.md`
2. `C:\Users\Captain\Documents\AI Workflows\Toolkits\wp-plugin-toolkit\d4-prompts\ds2-feature\FEATURE_BLOAT_AND_STRUCTURE_REVIEW_PROMPT.md`
3. `C:\Users\Captain\Documents\AI Workflows\Toolkits\wp-plugin-toolkit\d4-prompts\ds2-feature\FEATURE_UI_UX_IMPLEMENTATION_PROMPT.md`
4. `C:\Users\Captain\Documents\AI Workflows\Toolkits\wp-plugin-toolkit\d4-prompts\ds2-feature\FEATURE_SECURITY_REVIEW_PROMPT.md`
5. `C:\Users\Captain\Documents\AI Workflows\Toolkits\wp-plugin-toolkit\d4-prompts\ds6-maintenance\DOCUMENTATION_SYNC_AUDIT_PROMPT.md`

Then run:

- `C:\Users\Captain\Documents\AI Workflows\Toolkits\wp-plugin-toolkit\d4-prompts\ds5-git\GIT_OPERATIONS_PROMPT.md` option C.

Do not run workflow prompts mechanically when their work is already complete and the current change does not touch that area. Record applicable workflow results in the pre-release checklist before release approval.

### 9. Automatic Local Server Outbox Retention After Confirmed Upload

Status: implemented in source/docs; feature-stage review workflows completed.

Goal:

- Prevent server-runner outbox packages from accumulating indefinitely after they have already been uploaded to Drime.
- Keep the behavior server-package specific so WPvivid local cleanup remains controlled by the separate **Delete Local Files** setting.
- Avoid deleting unproven, active, incomplete, or out-of-scope files.

Planned behavior:

- Add a server-specific setting to prune uploaded generic-outbox/server-runner packages.
- Keep a configurable number of the newest uploaded local server packages, with a conservative default of two packages when enabled.
- Delete only local archive records that are already marked uploaded in the plugin registry with `remote_status: uploaded`.
- Delete only package paths inside the configured `server_outbox_path`.
- Delete recognized sidecars only when they belong to the deleted archive path.
- Preserve the uploaded registry records as remote evidence after local cleanup.
- Leave the setting disabled by default on upgrade/new install so operators must opt in after restore confidence is established.

Acceptance:

- A confirmed uploaded server package can be pruned automatically once it falls outside the newest retained package count.
- The newest retained server package set remains local.
- WPvivid files are not pruned by this server-specific retention feature.
- Missing files, paths outside the configured outbox, and incomplete/non-uploaded queue records are ignored.
- Docs explain the difference between immediate broad local deletion, server-specific uploaded-package retention, and the manual server-runner cleanup command.

Feature-stage workflow results:

- Feature Light Review: passed; the slice touches settings, admin UI, upload-cron processing, uploaded registry reads, local file deletion, and docs. No significant non-security issues were found.
- Feature Bloat And Structure Review: completed with `origin/master` as the measurement base. Existing oversized files remain architecture-sensitive or test-aggregate files (`tests/UploaderTest.php`, `includes/class-uploader.php`, `includes/class-settings.php`, `tests/SettingsTest.php`), while the new retention trait is under threshold. No feature-stage cleanup or split was needed.
- Feature UI/UX Implementation Review: passed; the new settings use the existing WordPress-native settings table pattern, labels, `aria-describedby` help text, translatable copy, and no custom interaction/state pattern.
- Feature Security Review: passed; new inputs are sanitized and clamped, output is escaped, and file deletion is restricted to uploaded generic-outbox records inside the configured server outbox with sidecar ownership checks.
- Documentation Sync Audit: completed; README, readme.txt, CHANGELOG, settings docs, server automation docs, rollout runbook, POT entries, and this plan now describe server-specific local retention and distinguish it from broad local deletion and manual runner cleanup.
- Validation: `npm.cmd run build`, `npm.cmd run lint`, `npm.cmd test`, and `git diff --check` passed. PHPUnit passed with 167 tests, 1103 assertions, and 1 expected skip. `git diff --check` reported line-ending normalization warnings only.

## Operational Workflow Backlog

### Plain-English Site Status And Configuration Workflow

Status: implemented in `C:\Users\Captain\Documents\AI Workflows\Task Workflows\WordPress`; read-only helper script created and verified.

Goal:

- Give the operator a plain-language answer to: "Is Alynt Drime Backups Uploader working on this site, and exactly how is it configured?"
- Make the status useful for a single target website before setup, after setup, during troubleshooting, and during normal checkups.
- Keep status inspection read-only by default, with any configuration change moved into a separate approval-gated phase.

Recommended workflow shape:

- Create a separate two-phase workflow, rather than expanding the new-site setup workflow.
- Phase 1: read-only site status audit.
- Phase 2: approval-gated configuration changes, only after the operator chooses a specific change.
- Follow Site Operations targeting and confirmation rules before inspecting any WordPress or live/GridPane target.
- Do not print Drime API tokens or secret-bearing settings; all secret values must be redacted.

Phase 1 should summarize, in plain English:

- Overall plugin health: active version, queue count, failed count, active upload, warnings, and whether scheduled scans are running.
- Server backup source: whether server outbox backups are configured, readable, scheduled, recently created, uploaded, clean, and retained locally.
- WPvivid source: whether WPvivid is installed, whether the plugin is configured to upload WPvivid backups, and where those backups would go in Drime.
- Drime destination: workspace/folder status, relative paths, whether workspace restrictions are active, and whether remote package evidence exists.
- Local retention: whether local server package cleanup is enabled, how many confirmed uploaded package sets are kept, and what was retained most recently.
- Remote retention: whether remote retention is configured, what policy applies, and how many known/confirmed remote backup packages exist.
- Backup timing: server-runner cron schedule, scan/upload schedule, last package creation, last upload, and any obvious schedule overlap warnings.
- Recommendation: no action needed, monitor, or suggested next approved change.

Remote Drime verification should be optional:

- Basic mode may rely on plugin status, uploaded registry records, remote index/catalog sidecars, and local package manifests.
- Deep mode may query Drime directly through the local ignored secrets file to count actual remote package folders/files and compare them against plugin-known records.
- Deep mode must still avoid printing token values and should summarize only destination identity and counts.

Phase 2 should present configuration changes with helper text:

```text
Available configuration changes:

1. Change server backup schedule
   Choose when the server creates a full files + database backup package.
   Affects backup creation timing, not Drime upload scanning by itself.
   Example: daily at 01:10 UTC.

2. Enable or disable WPvivid upload source
   Decide whether completed backup files created by WPvivid should also be uploaded to Drime.
   This does not create WPvivid backups; WPvivid scheduling remains configured inside WPvivid.

3. Change Drime relative path
   Choose the folder path inside the configured Drime destination.
   Useful for keeping server and WPvivid backups separate.
   Example: /example.com/server or /example.com/wpvivid.

4. Change local retention count
   Choose how many confirmed uploaded server backup package sets stay on the VPS.
   This protects VPS disk space and does not delete remote Drime backups.
   Example: keep the newest 2 local package sets.

5. Change remote retention policy
   Choose how many backups stay in Drime, or how old backups can be before cleanup.
   This controls cloud storage usage and does not free VPS disk space.

6. Change minimum file age
   Choose how old a backup file must be before the plugin scans/uploads it.
   This helps avoid uploading files that are still being written.
   Example: 300 seconds means wait 5 minutes.

7. Change multipart chunk size
   Choose the upload part size used for large Drime uploads.
   Larger chunks can be faster but need a stable server and network.
   Example: 128 MB is recommended for capable VPS servers.

8. Change workspace/folder lock
   Lock the allowed Drime workspace or folder so backups cannot accidentally go to the wrong place.
   This is usually configured in wp-config.php with the approved workspace constant.
```

Script conversion result:

- Script conversion tracker ID: `SC-013`.
- The reusable read-only helper exists at `C:\Users\Captain\Documents\AI Workflows\Task Workflows\WordPress\scripts\alynt-drime-backups\get-site-backup-status.ps1`.
- The helper collects plugin status JSON, redacted settings, crontab schedule, local outbox and WPvivid folder facts, recent upload records, retention state, and Method 2 destination paths.
- The helper emits compact plain text by default and structured JSON with `-Json`.
- The helper was verified against `drmtv`, `purecleanse`, and `control-sitesmanage` live-only rollout targets on 2026-08-09.
- Direct Drime API verification remains an optional manual workflow step because it uses the ignored local secrets file and may need case-by-case interpretation.

Acceptance:

- The workflow can answer, in simple language, whether server backups, WPvivid backups, local retention, remote retention, Drime destination, cron schedules, and upload health are configured and working on a target site.
- The workflow clearly distinguishes VPS/local storage from Drime/remote storage.
- The workflow clearly distinguishes WPvivid creating backups from Alynt Drime Backups Uploader uploading completed WPvivid backup files.
- The workflow provides helper text before any configuration change so the operator understands what each setting affects and what it does not affect.
- Configuration changes remain approval-gated and are verified after application.
- Script conversion is complete for the read-only helper; configuration changes remain workflow-guided and approval-gated.

## Genuine Remaining Backlog

No required backup-upload feature slice remains for the validated `v0.5.18` current-plugin baseline. The V2.3 `schedule_apply` slice is an unreleased dashboard-control extension, not missing backup-upload functionality.

Conditional current-plugin extensions:

1. Stronger consistency for high-write sites, such as an approved maintenance-window mode, temporary write pausing, or proven host-level snapshots. Start only for a real target whose write activity makes light consistency insufficient.
2. Additional server archive formats. Start only after a real server or producer requires a format beyond `.tar.gz` and provides validation fixtures.
3. Actual-production restore enrollment. Treat this as a new high-risk gated operational project for a specific real production target. Production-simulation restore tooling is implemented and rehearsed, but actual-production enrollment remains unavailable until a target is selected, read-only preflight is run, native rollback evidence is verified, and explicit production approvals are granted.
4. A dedicated third-party producer adapter. Start only after a specific producer is selected and the generic outbox cannot represent its completed packages safely.
5. Portable runner modularization and deterministic single-file build output. Completed on 2026-07-24 through planning, baseline capture, deterministic generation, all source-splitting batches, build/CI/release integration, automated parity, approved `hbf-staging` read-only parity, feature-stage reviews, clean-checkout GitHub Actions proof, the complete pre-release workflow refresh, final release-package audit, `v0.5.2` publication, and a real `plugin-tester.local` native updater rehearsal. Runner `0.4.8` is produced from 14 focused responsibility/shared-helper modules plus a 104-line bootstrap/dispatch entrypoint. Freshness, repeat-generation, source/generated syntax, exact CLI usage snapshot, config-example compatibility, report-schema/confirmation regression, the 216-test/1,668-assertion suite, PHPCS, the build, deployed single-file parity, and the 73-entry published release ZIP all pass. `v0.5.2` remains the accepted stable baseline for that modularization slice; the current overall plugin baseline is `v0.5.18`. See `docs/PORTABLE_RUNNER_MODULARIZATION_PLAN.md`.

Separate project:

- The centralized monitoring dashboard remains a separate plugin project. This uploader's redacted status and identity foundations are ready; dashboard implementation is not unfinished uploader work. Dashboard project planning preparation is recorded in `docs/CENTRAL_DASHBOARD_PROJECT_PLAN.md`.

Intentionally deferred or blocked:

- Mutable singleton remote catalog: blocked until Drime documents stable-entry content replacement.
- Guided wp-admin restore UI: deferred in favor of WP-CLI and agent-assisted restore operations.
- Automatic cron installation: deferred so the generated review/install commands retain an operator approval step.

Continued site-by-site rollout is operational adoption work, not a missing plugin feature.

## Temporary Rollout Tracker

Keep this lightweight, site-focused list while the plugin is being adopted. It records confirmed installations and their current operational role; it is not a substitute for the site registry or for per-site private configuration.

| Site | Environment | Current role | Status |
|---|---|---|---|
| `plugin-tester.local` | LocalWP | Disposable UI, updater, and restore-test target | Installed and validated through the native `0.5.1` to `0.5.2` updater rehearsal |
| `alyntdrime.sitesmain.com` | GridPane staging | Historical server-runner, upload, and staging-restore validation target | Installed and extensively validated; not the preferred destructive-rehearsal target because of disk capacity |
| `control.sitesmanage.com` | Live | Controlled server-backup and Drime-upload rollout | Installed and configured; daily server backup schedule is in use |
| `unconditionyou.com` | Live | Controlled WPvivid upload rollout and split-backup confidence source | Installed and validated with a real WPvivid files-and-database backup/upload rehearsal |
| `staging.handcraftedbotanicalformulas.com` | GridPane staging | Production-simulation restore and runner-parity target | Installed and validated; production apply remains relocked |
| `purecleanse.net` | Live | Controlled server-backup and Drime-upload rollout | Installed and configured at `v0.5.2`; manual package plus automatic `01:00 UTC` packages uploaded successfully; daily `01:00 UTC` creation and 15-minute scan/upload cron are proven; first automatic package was fetched from Drime, verified, inspected, and staged non-destructively; its light-consistency warning was traced to live `wp-content` churn and the package was found to include `wp-content/wpvividbackups`; PureCleanse live runner config was updated on 2026-07-28 to exclude that WPvivid default path; manual post-change package `purecleanse-net-20260728-070237` verified clean, excluded `wp-content/wpvividbackups`, uploaded to its per-package Drime folder with archive plus sidecars, and was recorded as `remote_status: uploaded`; old local package sets were cleaned on 2026-07-28 while retaining the newest post-change package locally; automatic local server package retention is enabled with keep count `2` and verified on 2026-07-31 with only the July 30 and July 31 package sets retained locally |

## Current Recommendation

The plugin baseline is effectively complete for the validated current-plugin scope and is production-ready for backup upload operations.

The staging destructive restore automation project is tracked in [DESTRUCTIVE_RESTORE_AUTOMATION_PLAN.md](DESTRUCTIVE_RESTORE_AUTOMATION_PLAN.md). The current implemented slices are `restore-dry-run`, optional `--write-report=1` dry-run evidence reports, pre-restore backup evidence validation, `restore-apply --scope=database`, `restore-apply --scope=files`, file restore symlink/drop-in reporting, post-restore known drop-in review items, `restore-apply --scope=files-and-database`, and opt-in staging pre-restore backup creation through `--create-pre-restore-backup=1`. The server runner checks staged restore evidence, staging-only gates, matching pre-restore backup evidence, and readable pre-restore backup artifacts before any apply. Database apply requires `--confirm=restore-staging-site`, imports only the staged `database.sql` through WP-CLI, and writes a restore apply report under configured `restore_reports_path`. File apply requires the same confirmation and evidence gates, replaces the configured staging WordPress path from staged `htdocs/`, reports missing pre-restore symlinked drop-ins and known post-restore drop-ins such as Query Monitor's `wp-content/db.php` for manual review, and writes a restore apply report. Combined apply runs file replacement first and database import second after the same gates pass. When `--create-pre-restore-backup=1` is supplied, apply first creates the matching database export and/or file backup evidence under `restore_pre_backup_path`; if evidence creation fails, apply stops before destructive work. Database, file, combined, and automatic pre-restore backup creation apply flows have all passed real staging rehearsals. Production-simulation restore support is implemented and rehearsed. Actual-production restore enrollment remains a future gated operational extension tracked in [PRODUCTION_RESTORE_AUTOMATION_PLAN.md](PRODUCTION_RESTORE_AUTOMATION_PLAN.md).
