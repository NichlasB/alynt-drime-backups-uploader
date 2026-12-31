=== Alynt Drime Backups Uploader ===
Contributors: alynt
Tags: backup, wpvivid, drime
Requires at least: 6.0
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 0.5.26
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Upload completed backup packages to Drime.

== Description ==

Alynt Drime Backups Uploader is a companion plugin that scans completed local backup packages, queues stable backup files, and uploads them to Drime.

The plugin includes Drime destination settings with workspace selection guardrails, folder browsing and read-only destination preview, per-source Drime relative paths, WPvivid path detection, generic server-outbox scanning with per-package Drime folders and sidecar uploads, guided single-line server setup commands, server-runner local package inventory, package-level remote-index sidecars, folder catalog snapshot sidecars, light consistency metadata, restore-readiness evidence for the central dashboard, cleanup-preview output, operator-confirmed local cleanup execution, uploaded server-package local retention, staging and production-simulation read-only restore preflights, server-cron review commands, direct and configurable multipart upload support, duplicate handling, retry tracking, active-upload recovery, manual remote-retention cleanup, optional failed-upload email notifications, scheduled-scan cron health tracking, optional redacted diagnostics for support, explicit central-dashboard V2 action opt-in for bounded signed remote actions, preview-capable V2.3 schedule capability reporting for the Alynt scan/upload schedule, signed non-mutating V2.3 `schedule_preview`, separately opted-in V2.3 `schedule_apply` for the plugin-owned Alynt scan/upload cadence only, separately opted-in non-mutating V2.3 `schedule_rollback_preview` evidence, and separately opted-in non-mutating V2.4 `cleanup_preview` support for aggregate uploader-owned temporary bookkeeping evidence. Broad local deletion, server-package local retention, remote retention, failure emails, V2 remote actions, schedule apply, rollback preview, cleanup preview, and restore actions are disabled by default.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/alynt-drime-backups-uploader/`.
2. Activate the plugin through the Plugins menu in WordPress.
3. Open Tools > Drime Backups.
4. Enter a Drime API token and destination settings.
5. Run Test Drime Connection before scanning or uploading.

== Frequently Asked Questions ==

= Does this delete local WPvivid backups? =

No. Local deletion is disabled by default and must be explicitly enabled in settings.

= Does this delete local server-runner packages? =

Not by default. When Prune Uploaded Server Packages is enabled, the plugin prunes only uploaded generic outbox/server-runner packages from the configured server outbox after they fall outside the newest retained package count. WPvivid files are not affected by that setting.

= What happens on uninstall? =

Uninstall removes plugin-owned WordPress options and scheduled cron hooks. It does not delete local backup packages, sidecars, restore staging folders, or manually installed server-runner directories.

= Does this permanently delete Drime files? =

No. Remote retention is disabled by default, runs only from manual admin actions, and moves eligible plugin-owned Drime uploads to trash. It does not permanently delete remote files.

= Does this upload incomplete backups? =

The scanner waits until files are old enough and their size is stable across scans. WPvivid-listed split sets are queued only when every listed part is present and stable. Generic outbox packages are queued only after the final archive is stable.

= Can the central dashboard request a backup now? =

Only after V1 read-only pairing and a separate V2.1 `adb2a` action opt-in. The only accepted action is `scan_upload_now`, which asks this client to scan for ready packages and upload eligible items using its own local settings and Drime credentials. It does not create fresh WPvivid or server-runner backups, restore, delete, clean up, change settings, expose filesystem paths, or give the dashboard Drime credentials.

= Can the central dashboard change this site's schedules? =

Only after several opt-ins. Version 0.5.24 and later can accept a signed `schedule_apply` intent only after V1 pairing, separate V2 action opt-in, and a separate local schedule-apply opt-in. Apply is limited to the plugin-owned Alynt scan/upload cadence and requires a fresh matching `schedule_preview`. Version 0.5.24 and later can also accept a signed non-mutating `schedule_rollback_preview` intent only after a separate local rollback-preview opt-in; it validates stored rollback-readiness metadata and reports support-safe evidence without changing schedules. The dashboard still cannot disable schedules, execute rollback, change WPvivid or server-runner schedules, mutate settings or credentials, create backups, restore, clean up, delete, or receive Drime-token actions.

= Can the central dashboard preview cleanup? =

Only after V1 read-only pairing, separate V2 action opt-in, and a separate local cleanup-preview opt-in. Version 0.5.24 and later can accept a signed non-mutating `cleanup_preview` intent for aggregate uploader-owned temporary bookkeeping evidence only. It does not delete files, mutate queues or registries, call Drime, delete Drime objects, delete backup sets, restore data, browse arbitrary paths, expose paths or package names, change schedules, or change credentials. Cleanup apply remains unavailable.

= How are server-runner packages verified before restore staging? =

The runner verifies the package checksum and manifest sidecar, prints next-step guidance for operators, then rejects unsafe archive member paths before extracting into a new restore directory. It writes `RESTORE_NOTES.txt` and `RESTORE_REPORT.json` as local evidence. Restore staging is inspection-only and does not import databases or overwrite live files.

= Can I dry-run a future restore after staging a package? =

Yes. The runner supports `restore-dry-run --staged-path=/path/to/staged/package --scope=files-and-database --format=json`. It reads config, staged restore evidence, and pre-restore backup evidence, then reports whether staging-only restore gates, target path safety, pre-restore backup artifacts, and required staged files are present. Add `--write-report=1` to write a successful dry-run evidence report under configured `restore_reports_path`. It does not import databases, overwrite files, or create backups.

= Can the server runner apply a staged restore? =

Yes, for staging restores. `restore-apply --scope=database --confirm=restore-staging-site` first runs the existing dry-run/evidence checks, then imports the staged `database.sql` with WP-CLI and writes a restore apply report. `restore-apply --scope=files --confirm=restore-staging-site` first runs the file-scope dry-run/evidence checks, then replaces the staging target files from staged `htdocs/` and writes a restore apply report. `restore-apply --scope=files-and-database --confirm=restore-staging-site` replaces files first and imports the database second after the same gates pass. Add `--create-pre-restore-backup=1` to a staging apply command to create matching pre-restore database/file backup evidence immediately before apply. Separately gated production-simulation commands are documented below; actual-production enrollment remains unavailable.

= Can I preflight a production-simulation restore without applying it? =

Yes. `restore-production-preflight` checks an explicitly enrolled target, staged package identity, disk budget, active plugin/theme and filesystem markers, maintenance/write-control readiness, and fresh host-native backup evidence. It can print JSON or write a redacted report with `--write-report=1`. A separate production-simulation pre-backup command can create private, hash-recorded recovery evidence only after its own exact confirmation. Disabled-by-default production-simulation apply supports files-only, database-only, or combined rehearsals after exact confirmations and verified evidence; combined apply runs files first and database second. Actual-production enrollment remains unavailable.

= Can I list local server-runner packages before choosing one to restore? =

Yes. The runner supports `list --format=json` to print a local, read-only inventory with package IDs, archive names, sidecar names, manifest/checksum/remote-index validity, checksum metadata, and `verification_ready` flags. Still run `verify` before restore staging.

= Can I preview old local artifacts before deleting anything? =

Yes. The runner supports `cleanup-preview --older-than-days=14 --format=json` to report old outbox packages and restore staging directories. It is read-only and reports `destructive_actions_performed` as `false`. After upload and restore proof, an operator can run `cleanup --confirm=delete-local-artifacts --format=json` to delete only the selected local outbox package sets and restore staging directories.

= Are server-runner packages transactional snapshots? =

No. The server runner creates a logical WordPress backup from a WP-CLI database export plus a filesystem archive. Generated runner configs use light consistency mode, which records archive timing and warning metadata, but high-write sites should still use low-traffic windows or a maintenance-window process before production reliance.

= Can I restore if the original WordPress site is unavailable? =

The server runner can fetch a known Drime package plus matching manifest and checksum sidecars from CLI when you have the package ID, workspace, package-folder hash, and token. Server-runner packages also upload `.remote-index.json` and `.remote-catalog.json` sidecars for remote discovery. It then verifies, inspects, prints review guidance, and stages locally. Staging-only database, file, and combined file/database apply are available through gated CLI commands. Separately gated production-simulation restore is available for approved staging targets, but wp-admin restore, actual-production enrollment, and a mutable singleton remote catalog are not included.

= Can this run beside the old Alynt Drime WPvivid Uploader? =

During migration, yes, but do not leave both plugins automatically uploading the same WPvivid backup folder. The health summary warns when the old WPvivid-specific uploader is active and this plugin is configured to use the WPvivid source.

= Does this store diagnostics? =

Diagnostics are disabled by default. When enabled, diagnostics are redacted and stored in a bounded WordPress option.

= Can this detect a server cron? =

It records runtime evidence. A scheduled scan run from WP-CLI is shown as likely server-cron configured; HTTP WP-Cron is shown separately because WordPress cannot reliably tell whether that trigger came from visitor traffic, a server cron curl, or an external monitor.

= Does this install server cron automatically? =

No. The settings screen generates single-line review commands that build a proposed crontab file and show a diff. The final crontab install command is commented until an operator reviews and approves it.

= How are failed upload emails delivered? =

Failure emails are disabled by default and use WordPress mail, so the active site mail stack or SMTP plugin handles delivery. Emails are plain text and avoid tokens, signed URLs, raw request bodies, file contents, stack traces, and absolute server paths. Transient Drime API responses such as `429` or `5xx` remain queued for later workers instead of immediately becoming final failure emails.

= How do the Drime base folder and relative path work? =

Select an existing Drime base folder, then enter the site folder or subpath in Relative Path. Browsing and previewing are read-only; missing subfolders are created only when an upload needs them.

When multiple producers are enabled, source-specific Drime relative paths can keep package types separate. For example, use `/site1.com/server` for server-runner packages and `/site1.com/wpvivid` for WPvivid packages. Empty source-specific fields fall back to the shared Relative Path.

= How does workspace selection work? =

Load Drime Workspaces retrieves allowed non-personal workspaces available to the saved API token. During first setup, Workspace ID may stay blank while you save the token and discover the correct destination. Choosing a workspace updates Workspace ID and clears the selected base folder so folders from another workspace are not reused accidentally. Workspace ID `0` is blocked by default. To lock a site to approved workspace IDs, add `define( 'ALYNT_DRIME_ALLOWED_WORKSPACE_IDS', '12345' );` to `wp-config.php`.

= Does this expose custom developer hooks? =

No public custom actions or filters are exposed.

== Changelog ==

= 0.5.26 =
* Show the latest backup completion and Drime upload status per source, with separate timestamps when known. A WPvivid split set is fully uploaded only when all expected parts are confirmed in the same folder.

= 0.5.25 =
* Added optional redacted restore-readiness evidence to the central dashboard status payload. Restore execution remains unchanged.

= 0.5.24 =
* Fixed cleanup-preview capability reporting to use the dashboard protocol `scope` field so opted-in clients can be recognized as preview-supported.

= 0.5.23 =
* Added uploader-side V2.4 `cleanup_preview` planning docs and status-payload wording for the non-mutating cleanup-preview capability.
* Added the first uploader-side V2.4 `cleanup_preview` runtime foundation: separate local opt-in, capability advertising, signed action-intent validation, aggregate-only stale uploader bookkeeping preview, and redacted status/action-history storage.
* Preserved the cleanup boundary: no cleanup apply, Drime deletion, backup-set deletion, restore behavior, arbitrary filesystem browsing, dashboard Drime credential storage, deployment behavior, or live-site state changes were added.

= 0.5.22 =
* Fixed schedule-management retry pacing so `schedule_preview`, `schedule_apply`, and `schedule_rollback_preview` can be retried while the 15-minute preview evidence is still fresh. The one-hour throttle still applies to `scan_upload_now`.

= 0.5.21 =
* Added guarded, non-mutating `schedule_rollback_preview` support for explicitly opted-in clients. The preview validates prior successful `schedule_apply` rollback metadata, metadata fingerprints, expiry, and current schedule state, then reports support-safe readiness evidence without changing schedules.
* Kept actual rollback unavailable: `schedule_rollback` is still unsupported, `rollback_supported` remains false, and rollback preview capability is advertised only after separate local rollback-preview opt-in.

= 0.5.20 =
* Added evidence-only rollback-readiness metadata for successful guarded V2.3 `schedule_apply` actions.
* Kept schedule rollback unavailable: metadata is redacted support evidence only, `rollback_available` remains false, and `schedule_rollback` is still not dispatchable.

= 0.5.19 =
* Added guarded V2.3 `schedule_apply` support for the plugin-owned Alynt scan/upload cadence only. It is disabled by default and requires V1 pairing, V2 action opt-in, local schedule-apply opt-in, a fresh matching preview, current schedule revalidation, and redacted action history.
* Expanded schedule capability reporting so `schedule_apply` is advertised only when the local schedule-apply policy is enabled; existing clients remain preview-only by default.

= 0.5.18 =
* Added signed V2.3 `schedule_preview` action support for separately opted-in dashboard clients. The client verifies the intent and computes redacted Alynt scan/upload schedule preview evidence without changing schedules.
* Expanded action opt-in/capability reporting to include `schedule_preview` while preserving compatibility with existing `scan_upload_now`-only tokens.
* Regenerated the translation template with release-artifact directories excluded.

= 0.5.17 =
* Fixed server package sidecar uploads by routing restore-critical metadata through the multipart/S3 upload flow while preserving the normal sidecar filenames.
* Improved remaining direct uploads so they request JSON API responses and keep unexpected redirect responses retryable instead of becoming final failed-upload notifications.

= 0.5.16 =
* Fixed Drime sidecar direct uploads so they request JSON API responses and keep unexpected redirect responses retryable instead of becoming final failed-upload notifications.

= 0.5.15 =
* Added preview-only V2.3 schedule-management capability reporting for the Alynt scan/upload schedule.
* Preserved the read-only boundary: no schedule mutation, rollback, backup creation, restore, cleanup, settings, credential, or Drime-token actions are exposed.
* Fixed wrapped sidecar direct-upload failures so transient Drime sidecar errors preserve HTTP status, endpoint, and sidecar diagnostics and remain retryable.

= 0.5.13 =
* Fixed V2.1 Request Backup Now worker completion so a scan with no new candidates succeeds without scheduling unnecessary upload work, and an already scheduled upload worker is treated as available instead of a failure.

= 0.5.12 =
* Added the V2.1 signed dashboard action-intent endpoint for separately opted-in clients. The endpoint accepts only `scan_upload_now`, verifies dashboard signatures, enforces idempotency/rate/busy state, schedules local scan/upload work, and reports redacted action summaries.
* Updated Composer dev-tool lockfile packages to clear release security audit advisories in PHPCS/WPCS tooling.
* Clarified Central Dashboard admin copy so opted-in clients show the bounded signed endpoint as enabled for the paired dashboard only.
* Replaced WPvivid source-activity glob allocation with a `DirectoryIterator` scan for dashboard status payload generation.
* Fixed remote-action scheduling failures so the endpoint no longer claims acceptance if WordPress cannot schedule the local worker.
* Updated uninstall cleanup for V2.1 remote-action state and pending worker hooks.

= 0.5.11 =
* Added WPvivid Pro/addon schedule detection for `wpvivid_schedule_addon_setting` and `wpvivid_incremental_schedules`, so live sites with local weekly WPvivid schedules can report schedule-aware freshness policy.

= 0.5.10 =
* Added a redacted WPvivid schedule policy summary to the authenticated read-only status payload so dashboards can align WPvivid freshness with the client's detected local backup cadence.

= 0.5.9 =
* Deferred final failed-upload emails for transient Drime API failures such as `429` and `5xx` responses so retryable packages remain queued instead of being removed and re-discovered by the scanner.
* Stopped automatic scans from requeueing signatures that are already in the failed-upload registry, leaving true final failures for explicit administrator retry.

= 0.5.8 =
* Fixed duplicate-skip handling so already-present WPvivid backup files are recorded as completed uploads instead of retrying into failed-upload email notifications.

= 0.5.7 =
* Added redacted WPvivid source-activity hints to the authenticated read-only dashboard status payload so dashboards can distinguish WPvivid activity/log evidence from Alynt WPvivid upload proof.

= 0.5.3 =
* Added client-side central dashboard pairing completion for dashboard-generated `adb1` tokens, including explicit read-only opt-in, reviewed dashboard-origin confirmation, and verifier-only polling credential storage.
* Added the authenticated fixed read-only dashboard status endpoint at `/wp-json/alynt-drime-backups-uploader/v1/status`, returning the existing redacted health payload without filesystem paths.

= 0.5.2 =
* Added deterministic generation, freshness verification, and dedicated syntax checks for the portable one-file server runner.
* Added release-ZIP validation that requires the generated portable runner and rejects modular runner source before release upload.
* Added automated portable-runner CLI usage snapshot and config-example compatibility tests.
* Advanced the standalone runner identity to `0.4.8` so generated-source builds can be distinguished from the deployed `0.4.7` artifact.
* Moved server-runner package inventory and operator-approved local cleanup behavior into the first responsibility-based source trait while retaining the generated one-file CLI.
* Moved package verification, inspection, Drime fetching, restore staging, restore reporting, and staged integrity behavior into the second responsibility-based source trait.
* Moved backup package creation, database export, archive construction, consistency metadata, and archive exclusion behavior into the third responsibility-based source trait.
* Moved staging restore dry-run, pre-backup evidence creation, restore apply, reporting, and post-restore manual-review behavior into the fourth responsibility-based source trait.
* Moved read-only production restore preflight, runtime/package identity, disk-budget, native-backup evidence, filesystem-marker, and preflight reporting behavior into the fifth responsibility-based source trait.
* Moved production pre-restore backup creation, confirmation-gated apply orchestration, apply reporting, and apply-only symlink preservation behavior into the sixth responsibility-based source trait.
* Moved production rollback validation, damaged-state filtering, recovery archive application, extraction cleanup, and rollback reporting behavior into the seventh responsibility-based source trait.
* Completed the responsibility split by moving shared production control, filesystem security, package support, Drime client, configuration/runtime, and CLI startup behavior into focused source modules while retaining one generated deployable runner.

= 0.5.1 =
* Fixed a production-simulation rollback retry that could collide with a retained rollback staging directory when both attempts occurred in the same second.
* Changed the locked development dependencies to a PHP 7.4-compatible set so the declared GitHub Actions PHP support matrix can install and run.
* Fixed Linux fake WP-CLI test fixtures so shell arguments are preserved before the fixture runs.

= 0.5.0 =
* Added a mandatory GitHub Actions quality gate for PHP tests/lint, the Node build, generated assets, and dependency auditing before release packaging.
* Added administrator-only failed-upload retry actions when the original local backup remains readable.
* Added read-only `restore-production-preflight` target, package, disk, write-control, filesystem identity, native-backup evidence, refusal, and redacted reporting checks.
* Added production-simulation pre-restore recovery evidence and a disabled-by-default rollback foundation with hash verification and exact target confirmations.
* Added disabled-by-default files-only, database-only, and combined production-simulation apply with target-drift checks, maintenance control, post-apply identity verification, and rollback-ready reports. Combined apply runs files first and database second under one maintenance window.
* Advanced the standalone runner identity to `0.4.7`; added staged-input SHA-256 binding, exact enrolled-symlink handling, complete identity verification, private `0640` production rollback reports, conservative partial-copy failure reporting, combined apply/rollback coverage, and report-first cleanup of successful rollback extraction trees while failed recovery trees remain available.
* Added production preflight and immediate pre-write verification for deterministic extracted file-tree and database-dump integrity records.
* Added deterministic production file-copy interruption coverage, truthful live-file overwrite reporting, emergency maintenance-marker recovery, and rollback handling for damage-induced target drift.
* Added production database apply/rollback failure coverage and conservative `database_may_be_modified` reporting whenever an SQL import is attempted.
* Added post-write WP-CLI identity failure coverage for production apply and rollback, with rollback availability reported immediately after destructive apply work starts.
* Added post-write WordPress root owner/group verification and deterministic ownership/enrolled drop-in mismatch recovery coverage.
* Added rollback maintenance activation, reactivation, and deactivation failure coverage with emergency-marker and retry proofs.
* Added combined production apply/rollback success coverage and recovery after database failure following file replacement.
* Changed optional WPvivid local deletion to wait until every listed split-backup part is confirmed uploaded.
* Changed workspace and destination requests to time out after 30 seconds with retry guidance.
* Fixed scan feedback when the WordPress upload queue cannot be persisted.
* Fixed long multipart uploads potentially outliving the upload lock by renewing an owner-aware worker lease and refusing shared queue/retry changes after ownership is lost.

= 0.4.0 =
* Added optional `restore-apply --create-pre-restore-backup=1` support so staging restores can create matching pre-restore database/file backup evidence immediately before apply.

= 0.3.2 =
* Added optional server-specific local retention for uploaded generic outbox/server-runner packages, with a configurable newest-package keep count.

= 0.3.1 =
* Changed generic server-outbox uploads to create or reuse a Drime child folder named after the package ID, then upload the archive and recognized sidecars inside that package folder.

= 0.3.0 =
* Added optional source-specific Drime relative paths so server-runner/generic-outbox uploads and WPvivid uploads can be stored in separate folders while sharing the same workspace and base folder.
* Changed the default minimum file age from 900 seconds to 300 seconds.
* Changed the default multipart chunk size from 32 MB to 128 MB for large-backup-oriented uploads, while keeping supported range validation.

= 0.2.1 =
* Streamlined server-runner setup into guided single-line command blocks for install/update, first package verification, scan/upload, and cron review.
* Changed generated server-cron upload lines to run the plugin's scheduled scan/upload hooks through WP-CLI so cron health evidence stays accurate.

= 0.2.0 =
* Added Drime workspace destination guardrails so workspace ID 0 is blocked and optional wp-config.php allowlisting can restrict selectable backup workspaces.
* Added server-runner light consistency metadata for database/archive timing, archive warning counts, and clean versus file-changes-detected status.
* Added server-cron review commands that build and diff a proposed crontab file without installing it automatically.
* Added multiple standalone site runner guidance for separate GridPane/VPS WordPress sites.
* Added package-level remote-index sidecars for server-runner packages uploaded through the generic outbox.
* Added folder catalog snapshot sidecars for server-runner packages uploaded through the generic outbox.
* Added operator-confirmed server-runner local cleanup execution for old outbox package sets and restore staging directories.
* Added clearer server-runner restore guidance after fetch, verify, inspect, and stage-restore commands.
* Added read-only server-runner restore dry-run checks for staged restore evidence, staging-only config gates, target path safety, and scope-specific staged files.
* Added optional server-runner restore dry-run evidence reports with `--write-report=1` and configured `restore_reports_path`.
* Added server-runner pre-restore backup evidence checks for a matching evidence JSON file and readable database/file backup artifacts.
* Added staging-only `restore-apply` support for database, files, and combined files-and-database restores behind explicit confirmation and pre-restore evidence gates.
* Added restore apply reports for missing symlinked drop-ins and known post-restore manual-review items such as Query Monitor's `wp-content/db.php`.
* Changed generated server-runner configs to use light consistency mode by default.
* Changed admin JavaScript and CSS internals to use the new `alynt-drime-backups` namespace instead of the old WPvivid-specific namespace.

= 0.1.1 =
* Initial Alynt Drime Backups Uploader plugin line with Drime settings, queue/registry storage, WPvivid source support, generic server-outbox support, direct and multipart uploads, duplicate handling, retry limits, diagnostics, uninstall cleanup, and build/test tooling.
* Added producer-adapter documentation for future backup-source support.
* Added a health warning for old WPvivid-specific uploader coexistence during migration.
* Added package-security documentation for server-runner package integrity and restore staging boundaries.
* Added logical backup consistency documentation and server-runner manifest timing fields.
* Added remote restore discovery notes for WordPress-unavailable disaster scenarios.
* Added CLI-only server-runner fetch support for known Drime packages and sidecars.
* Added generic-outbox sidecar uploads for server-runner manifest and checksum files.
* Added WP-CLI scan, upload, run, status, failed-upload, diagnostics, and restore-support commands for server-driven workflows.
* Changed server-runner archives to exclude symlink entries before restore staging.
* Changed server-runner archive creation to recover from live file-change warnings only when a non-empty archive was produced.
* Changed the build script to regenerate the served admin JavaScript and CSS assets that WordPress enqueues.
* Fixed the Server Runner Status admin table width so it matches the other status panels.
* Clarified uninstall scope for plugin-owned WordPress state versus operator-managed local backup files.

= 0.1.0 =
* Initial development version for the new backup-producer-agnostic plugin line. Historical releases for the previous WPvivid-specific uploader remain in the old plugin repository.

== Upgrade Notice ==

= 0.5.11 =
No breaking changes. Adds WPvivid Pro/addon schedule detection so dashboard freshness can better match each site's actual WPvivid cadence.

= 0.5.10 =
No breaking changes. Adds redacted WPvivid schedule policy details to the authenticated read-only status payload.

= 0.5.9 =
No breaking changes. Reduces noisy final-failure emails when Drime returns transient API errors and leaves true final failures for explicit administrator retry.

= 0.5.8 =
No breaking changes. Fixes duplicate-skip handling for WPvivid files already present in Drime so queues can settle without failure emails.

= 0.5.7 =
No breaking changes. Adds redacted WPvivid source-activity hints for central dashboard observability without exposing paths, package identifiers, or Drime credentials.

= 0.5.3 =
No breaking changes. Adds opt-in read-only central dashboard pairing and an authenticated redacted status endpoint for dashboard polling.

= 0.5.2 =
No breaking changes. Modularizes the portable server runner while retaining its generated single-file deployment format and adding deterministic build and package validation.

= 0.5.1 =
No breaking changes. Fixes production-simulation rollback retries and PHP 7.4 CI dependency compatibility.

= 0.5.0 =
Adds disabled-by-default production-simulation restore/rollback automation, stronger upload concurrency protection, failed-upload recovery, and mandatory release quality checks. Actual-production enrollment remains unavailable.

= 0.4.0 =
No breaking changes. Adds opt-in staging restore apply support for creating pre-restore database/file backup evidence immediately before apply.

= 0.3.2 =
No breaking changes. Server-runner/generic-outbox packages can now be pruned locally after confirmed upload while preserving the newest configured package sets.

= 0.3.1 =
No breaking changes. Server-runner/generic-outbox package files now upload into a dedicated Drime package folder for each backup package.

= 0.3.0 =
No breaking changes. New installs use more production-oriented upload defaults, and sites can separate server-runner and WPvivid uploads into different Drime relative paths.

= 0.2.1 =
No breaking changes. Improves the guided server setup commands and cron scan/upload evidence alignment.

= 0.2.0 =
No breaking changes. Adds staging-only restore apply commands, stronger restore evidence gates, server-runner package discovery sidecars, operator-approved local cleanup, workspace guardrails, and server-cron review guidance.

= 0.1.1 =
No breaking changes. Includes server-runner hardening, admin UI polish, release validation, and documentation sync updates.

= 0.1.0 =
Initial development version for the new Alynt Drime Backups Uploader plugin line.
