<?php
/**
 * Health summary tests.
 *
 * @package Alynt_Drime_Backups_Uploader
 */

use Brain\Monkey;
use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

class HealthSummaryTest extends TestCase {
	public function test_authority_extension_requires_explicit_injection_and_never_changes_remote_actions() {
		$outbox = $this->create_outbox();
		$legacy = $this->summary( $outbox )->status();
		$this->assertArrayNotHasKey( 'cadence_authority', $legacy );
		$fixture = json_decode( file_get_contents( __DIR__ . '/fixtures/cadence-authority-evidence-v1.json' ), true );
		$authority = $fixture['status']; $authority['site_uuid'] = $legacy['site_uuid'];
		$producer = $this->createMock( Alynt_Drime_Backups_Uploader_Cadence_Authority_Evidence::class );
		$producer->expects( $this->once() )->method( 'status' )->willReturn( $authority );
		$status = $this->summary( $outbox, null, null, null, '/var/www/example/wp-content/uploads/wpvividbackups', null, null, $producer )->status();
		$this->assertSame( $authority, $status['cadence_authority'] );
		unset( $status['cadence_authority'] ); $this->assertSame( $legacy, $status );
	}
	public function test_failed_authority_observation_is_omitted_without_changing_legacy_status() {
		$outbox = $this->create_outbox(); $legacy = $this->summary( $outbox )->status();
		$producer = $this->createMock( Alynt_Drime_Backups_Uploader_Cadence_Authority_Evidence::class );
		$producer->method( 'status' )->willReturn( new WP_Error( 'authority_evidence_unavailable', 'Unavailable.' ) );
		$this->assertSame( $legacy, $this->summary( $outbox, null, null, null, '/var/www/example/wp-content/uploads/wpvividbackups', null, null, $producer )->status() );
	}
	protected function setUp(): void {
		parent::setUp();
		Monkey\setUp();

		Functions\when( 'get_option' )->justReturn( array() );
		Functions\when( 'sanitize_key' )->alias(
			function ( $key ) {
				return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $key ) );
			}
		);
		Functions\when( 'sanitize_text_field' )->alias(
			function ( $text ) {
				return trim( strip_tags( (string) $text ) );
			}
		);
		Functions\when( 'esc_url_raw' )->alias(
			function ( $url ) {
				return trim( (string) $url );
			}
		);
		Functions\when( 'wp_get_schedule' )->justReturn( false );
		Functions\when( 'wp_next_scheduled' )->justReturn( false );
		Functions\when( 'wp_get_schedules' )->justReturn( array() );
	}

	protected function tearDown(): void {
		Monkey\tearDown();
		parent::tearDown();
	}

	public function test_status_returns_redacted_health_payload_by_default() {
		$outbox  = $this->create_outbox();
		$summary = $this->summary( $outbox );
		$status  = $summary->status( 1234567890 );

		$this->assertSame( 1, $status['schema_version'] );
		$this->assertSame( '12345678-1234-4234-9234-123456789abc', $status['site_uuid'] );
		$this->assertSame( ALYNT_DRIME_BACKUPS_UPLOADER_VERSION, $status['plugin_version'] );
		$this->assertSame( 2, $status['queue_count'] );
		$this->assertSame( 1, $status['uploaded_count'] );
		$this->assertSame( 2, $status['failed_count'] );
		$this->assertTrue( $status['active_upload'] );
		$this->assertTrue( $status['server_outbox_configured'] );
		$this->assertTrue( $status['server_outbox_readable'] );
		$this->assertTrue( $status['wpvivid_override_configured'] );
		$this->assertFalse( $status['old_wpvivid_uploader_active'] );
		$this->assertSame( 0, $status['warning_count'] );
		$this->assertSame( Alynt_Drime_Backups_Uploader_Cron_Health::STATUS_LIKELY_CONFIGURED, $status['cron_status'] );
		$this->assertArrayHasKey( 'server', $status['backup_sources'] );
		$this->assertArrayHasKey( 'wpvivid', $status['backup_sources'] );
		$this->assertSame( 'no_upload_evidence', $status['backup_sources']['server']['freshness_status'] );
		$this->assertSame( 'no_upload_evidence', $status['backup_sources']['wpvivid']['freshness_status'] );
		$this->assertFalse( $status['backup_sources']['wpvivid']['schedule_policy']['detected'] );
		$this->assertSame( 'not_detected', $status['backup_sources']['wpvivid']['schedule_policy']['basis'] );
		$this->assertArrayNotHasKey( 'server_outbox_path', $status );
		$this->assertArrayNotHasKey( 'backup_path_override', $status );
		$this->assertSame( $this->expected_redacted_status_keys(), array_keys( $status ) );
		$this->assert_status_payload_contains_no_sensitive_keys( $status );

		rmdir( $outbox );
	}

	public function test_status_includes_remote_action_summary_when_dashboard_connection_is_paired() {
		$options = array(
			Alynt_Drime_Backups_Uploader_Dashboard_Connection::OPTION_NAME => array(
				'connection_status'       => Alynt_Drime_Backups_Uploader_Dashboard_Connection::STATUS_PAIRED,
				'status_endpoint_enabled' => true,
			),
		);

		Functions\when( 'get_option' )->alias(
			function ( $name, $default = array() ) use ( &$options ) {
				return array_key_exists( $name, $options ) ? $options[ $name ] : $default;
			}
		);

		$outbox     = $this->create_outbox();
		$connection = new Alynt_Drime_Backups_Uploader_Dashboard_Connection();
		$summary    = $this->summary( $outbox, null, null, null, '/var/www/example/wp-content/uploads/wpvividbackups', $connection );
		$status     = $summary->status( 1234567890 );

		$this->assertArrayHasKey( 'remote_actions', $status );
		$this->assertSame( 2, $status['remote_actions']['protocol_version'] );
		$this->assertFalse( $status['remote_actions']['enabled'] );
		$this->assertSame( array(), $status['remote_actions']['allowed_actions'] );
		$this->assertArrayHasKey( 'schedule_management', $status['remote_actions'] );
		$this->assertFalse( $status['remote_actions']['schedule_management']['enabled'] );
		$this->assertTrue( $status['remote_actions']['schedule_management']['preview_only'] );
		$this->assertFalse( $status['remote_actions']['schedule_management']['apply_supported'] );
		$this->assertFalse( $status['remote_actions']['schedule_management']['rollback_supported'] );
		$this->assertArrayNotHasKey( 'action_public_key', $status['remote_actions'] );
		$this->assertArrayNotHasKey( 'action_private_key', $status['remote_actions'] );

		rmdir( $outbox );
	}

	public function test_status_includes_preview_only_schedule_capability_when_remote_actions_are_enabled() {
		if ( ! function_exists( 'sodium_crypto_sign_verify_detached' ) ) {
			$this->markTestSkipped( 'Sodium is required for enabled remote-action capability.' );
		}

		$options = array(
			Alynt_Drime_Backups_Uploader_Dashboard_Connection::OPTION_NAME => array(
				'connection_status'           => Alynt_Drime_Backups_Uploader_Dashboard_Connection::STATUS_PAIRED,
				'status_endpoint_enabled'     => true,
				'remote_actions_enabled'      => true,
				'action_key_id'               => 'ak_test_123',
				'action_public_key'           => str_repeat( 'A', 44 ),
				'dashboard_site_public_id'    => '22222222-2222-4222-8222-222222222222',
				'expected_client_origin'      => 'https://example.com',
				'remote_actions_opted_in_at'  => time(),
			),
		);

		Functions\when( 'get_option' )->alias(
			function ( $name, $default = array() ) use ( &$options ) {
				return array_key_exists( $name, $options ) ? $options[ $name ] : $default;
			}
		);
		Functions\when( 'wp_get_schedule' )->alias(
			function ( $hook ) {
				return Alynt_Drime_Backups_Uploader_Cron::SCAN_EVENT === $hook ? 'fifteen_minutes' : false;
			}
		);
		Functions\when( 'wp_next_scheduled' )->alias(
			function ( $hook ) {
				return Alynt_Drime_Backups_Uploader_Cron::SCAN_EVENT === $hook ? 1782405900 : false;
			}
		);

		$outbox     = $this->create_outbox();
		$connection = new Alynt_Drime_Backups_Uploader_Dashboard_Connection();
		$summary    = $this->summary( $outbox, null, null, null, '/var/www/example/wp-content/uploads/wpvividbackups', $connection );
		$status     = $summary->status( 1234567890 );

		$this->assertTrue( $status['remote_actions']['enabled'] );
		$this->assertSame( array( 'scan_upload_now', 'schedule_preview' ), $status['remote_actions']['allowed_actions'] );
		$this->assertArrayHasKey( 'schedule_management', $status['remote_actions'] );

		$capability = $status['remote_actions']['schedule_management'];
		$this->assertSame( 2, $capability['protocol_version'] );
		$this->assertSame( 1, $capability['capability_version'] );
		$this->assertTrue( $capability['enabled'] );
		$this->assertTrue( $capability['preview_only'] );
		$this->assertFalse( $capability['apply_supported'] );
		$this->assertFalse( $capability['rollback_supported'] );
		$this->assertCount( 1, $capability['schedules'] );

		$schedule = $capability['schedules'][0];
		$this->assertSame( 'alynt_scan_upload', $schedule['schedule_id'] );
		$this->assertSame( 'alynt_uploader', $schedule['owner'] );
		$this->assertTrue( $schedule['manageable'] );
		$this->assertSame( 'every_15_minutes', $schedule['current_cadence'] );
		$this->assertSame( '2026-06-25T16:45:00+00:00', $schedule['current_next_run_at'] );
		$this->assertSame( array( 'every_15_minutes', 'every_30_minutes', 'hourly' ), $schedule['supported_cadences'] );
		$this->assertSame( 900, $schedule['minimum_interval_seconds'] );
		$this->assertFalse( $schedule['can_disable'] );
		$this->assertTrue( $schedule['requires_high_friction_disable'] );
		$this->assertFalse( $schedule['rollback_supported'] );
		$encoded = json_encode( $status );
		$this->assertStringNotContainsString( 'schedule_apply', $encoded );
		$this->assertStringNotContainsString( 'schedule_rollback', $encoded );
		$this->assert_status_payload_contains_no_sensitive_keys( $status );

		rmdir( $outbox );
	}

	public function test_status_includes_dashboard_compatible_cleanup_preview_capability() {
		if ( ! function_exists( 'sodium_crypto_sign_verify_detached' ) ) {
			$this->markTestSkipped( 'Sodium is required for enabled remote-action capability.' );
		}

		$options = array(
			Alynt_Drime_Backups_Uploader_Dashboard_Connection::OPTION_NAME => array(
				'connection_status'                  => Alynt_Drime_Backups_Uploader_Dashboard_Connection::STATUS_PAIRED,
				'status_endpoint_enabled'            => true,
				'remote_actions_enabled'             => true,
				'action_key_id'                      => 'ak_test_123',
				'action_public_key'                  => str_repeat( 'A', 44 ),
				'dashboard_site_public_id'           => '22222222-2222-4222-8222-222222222222',
				'expected_client_origin'             => 'https://example.com',
				'remote_actions_opted_in_at'         => time(),
				'cleanup_preview_enabled'            => true,
				'cleanup_preview_enabled_at'         => time(),
			),
		);

		Functions\when( 'get_option' )->alias(
			function ( $name, $default = array() ) use ( &$options ) {
				return array_key_exists( $name, $options ) ? $options[ $name ] : $default;
			}
		);

		$outbox     = $this->create_outbox();
		$connection = new Alynt_Drime_Backups_Uploader_Dashboard_Connection();
		$summary    = $this->summary( $outbox, null, null, null, '/var/www/example/wp-content/uploads/wpvividbackups', $connection );
		$status     = $summary->status( 1234567890 );

		$this->assertContains( Alynt_Drime_Backups_Uploader_Dashboard_Connection::ACTION_CLEANUP_PREVIEW, $status['remote_actions']['allowed_actions'] );
		$this->assertArrayHasKey( 'cleanup_management', $status['remote_actions'] );
		$this->assertArrayNotHasKey( 'supported_scope', $status['remote_actions']['cleanup_management'] );

		$capability = $status['remote_actions']['cleanup_management'];
		$this->assertSame( 2, $capability['protocol_version'] );
		$this->assertSame( 1, $capability['capability_version'] );
		$this->assertTrue( $capability['enabled'] );
		$this->assertTrue( $capability['preview_supported'] );
		$this->assertFalse( $capability['apply_supported'] );
		$this->assertSame( 'safe_local_uploader_owned', $capability['scope'] );
		$this->assertSame( array( 'uploader_temp_artifacts' ), $capability['supported_categories'] );
		$this->assertFalse( $capability['paths_exposed'] );
		$this->assertFalse( $capability['remote_cleanup_available'] );
		$this->assertFalse( $capability['cleanup_apply_available'] );
		$this->assertFalse( $capability['drime_cleanup_available'] );
		$this->assertFalse( $capability['backup_deletion_available'] );
		$this->assertFalse( $capability['restore_actions_available'] );
		$this->assertFalse( $capability['credential_actions_allowed'] );
		$this->assert_status_payload_contains_no_sensitive_keys( $status );

		rmdir( $outbox );
	}

	public function test_status_includes_latest_redacted_remote_action_summary_when_available() {
		$options = array(
			Alynt_Drime_Backups_Uploader_Dashboard_Connection::OPTION_NAME => array(
				'connection_status'       => Alynt_Drime_Backups_Uploader_Dashboard_Connection::STATUS_PAIRED,
				'status_endpoint_enabled' => true,
			),
			Alynt_Drime_Backups_Uploader_Remote_Action_Store::OPTION_NAME => array(
				'latest_action' => array(
					'action_id'   => '11111111-2222-4333-8444-555555555555',
					'action_type' => 'scan_upload_now',
					'state'       => 'succeeded',
					'code'        => 'action_scan_completed',
					'summary'     => 'Remote scan/upload action scanned for eligible packages and scheduled the upload worker.',
					'counts'      => array(
						'found'  => 3,
						'queued' => 1,
					),
					'updated_at'  => time(),
				),
			),
		);

		Functions\when( 'get_option' )->alias(
			function ( $name, $default = array() ) use ( &$options ) {
				return array_key_exists( $name, $options ) ? $options[ $name ] : $default;
			}
		);

		$outbox     = $this->create_outbox();
		$connection = new Alynt_Drime_Backups_Uploader_Dashboard_Connection();
		$store      = new Alynt_Drime_Backups_Uploader_Remote_Action_Store();
		$summary    = $this->summary( $outbox, null, null, null, '/var/www/example/wp-content/uploads/wpvividbackups', $connection, $store );
		$status     = $summary->status( 1234567890 );

		$this->assertArrayHasKey( 'last_action', $status['remote_actions'] );
		$this->assertSame( 'scan_upload_now', $status['remote_actions']['last_action']['action_type'] );
		$this->assertSame( 'succeeded', $status['remote_actions']['last_action']['state'] );
		$this->assertSame( 3, $status['remote_actions']['last_action']['counts']['found'] );
		$this->assert_status_payload_contains_no_sensitive_keys( $status );

		rmdir( $outbox );
	}

	public function test_status_includes_redacted_backup_source_evidence() {
		$outbox = $this->create_outbox();
		$now    = time();

		$summary = $this->summary(
			$outbox,
			array(
				'sig-server-uploaded' => array(
					'producer_key'    => 'generic_outbox',
					'created_at'      => $now - 400,
					'uploaded_at'     => $now - 120,
					'remote_status'   => 'uploaded',
					'path'            => '/var/backups/should-not-leak.tar.gz',
					'package_id'      => 'pkg-secret',
					'backup_set_id'   => 'set-secret',
					'remote_name'     => 'should-not-leak.tar.gz',
					'file_entry_id'   => 987654,
					'workspace_id'    => 123456,
					'metadata'        => array(
						'generic_outbox' => array(
							'remote_catalog' => array(
								'package_count' => 3,
							),
						),
					),
				),
				'sig-server-trashed'  => array(
					'producer_key'  => 'generic_outbox',
					'uploaded_at'   => $now - 10,
					'remote_status' => 'trashed',
				),
				'sig-wpvivid'         => array(
					'producer_key'  => 'wpvivid',
					'uploaded_at'   => $now - 60,
					'remote_status' => 'uploaded',
					'wpvivid'       => array(
						'backup_id' => 'wpvivid-secret',
					),
				),
			),
			array(
				'sig-wpvivid-failed' => array(
					'producer_key' => 'wpvivid',
				),
			),
			array(
				'sig-server-queued'  => array(
					'producer_key' => 'generic_outbox',
				),
				'sig-wpvivid-queued' => array(
					'producer_key' => 'wpvivid',
				),
			)
		);
		$status  = $summary->status();
		$server  = $status['backup_sources']['server'];
		$wpvivid = $status['backup_sources']['wpvivid'];

		$this->assertSame( 1, $status['schema_version'] );
		$this->assertTrue( $server['configured'] );
		$this->assertTrue( $server['has_upload_evidence'] );
		$this->assertSame( 1, $server['queued_count'] );
		$this->assertSame( 2, $server['uploaded_count'] );
		$this->assertSame( 0, $server['failed_count'] );
		$this->assertSame( 1, $server['remote_registry_count'] );
		$this->assertSame( $now - 120, $server['latest_uploaded_at'] );
		$this->assertSame( 'uploaded', $server['latest_remote_status'] );
		$this->assertSame( 3, $server['latest_inventory_count'] );
		$this->assertSame( 'generic_outbox_remote_catalog', $server['latest_inventory_evidence'] );
		$this->assertSame( 'fresh', $server['freshness_status'] );
		$this->assertSame( 36 * 60 * 60, $server['freshness_window_seconds'] );
		$this->assertSame( 1, $server['warning_count'] );
		$this->assertSame( 'source_queue_not_empty', $server['warnings'][0]['code'] );

		$this->assertTrue( $wpvivid['configured'] );
		$this->assertTrue( $wpvivid['has_upload_evidence'] );
		$this->assertSame( 1, $wpvivid['queued_count'] );
		$this->assertSame( 1, $wpvivid['uploaded_count'] );
		$this->assertSame( 1, $wpvivid['failed_count'] );
		$this->assertSame( 1, $wpvivid['remote_registry_count'] );
		$this->assertSame( 1, $wpvivid['latest_inventory_count'] );
		$this->assertSame( 'local_upload_registry', $wpvivid['latest_inventory_evidence'] );
		$this->assertSame( 'fresh', $wpvivid['freshness_status'] );
		$this->assertArrayHasKey( 'schedule_policy', $wpvivid );

		$this->assert_status_payload_contains_no_sensitive_keys( $status );

		rmdir( $outbox );
	}

	public function test_backup_source_summaries_match_dashboard_contract_shape() {
		$outbox = $this->create_outbox();
		$now    = time();

		$summary = $this->summary(
			$outbox,
			array(
				'sig-server-uploaded' => array(
					'producer_key'  => 'generic_outbox',
					'created_at'    => $now - 400,
					'uploaded_at'   => $now - 120,
					'remote_status' => 'uploaded',
					'metadata'      => array(
						'generic_outbox' => array(
							'remote_catalog' => array(
								'package_count' => 3,
							),
						),
					),
				),
				'sig-wpvivid'         => array(
					'producer_key'  => 'wpvivid',
					'uploaded_at'   => $now - 60,
					'remote_status' => 'uploaded',
				),
			),
			array(),
			array(
				'sig-server-queued'  => array(
					'producer_key' => 'generic_outbox',
				),
				'sig-wpvivid-queued' => array(
					'producer_key' => 'wpvivid',
				),
			)
		);
		$status  = $summary->status();

		$this->assertSame( array( 'server', 'wpvivid' ), array_keys( $status['backup_sources'] ) );
		$this->assert_backup_source_matches_dashboard_contract( $status['backup_sources']['server'], 'server' );
		$this->assert_backup_source_matches_dashboard_contract( $status['backup_sources']['wpvivid'], 'wpvivid' );
		$this->assert_status_payload_contains_no_sensitive_keys( $status );

		rmdir( $outbox );
	}

	public function test_status_includes_support_safe_restore_readiness_evidence() {
		$outbox = $this->create_outbox();
		$now    = time();

		$summary = $this->summary(
			$outbox,
			array(
				'sig-server-uploaded' => array(
					'producer_key'       => 'generic_outbox',
					'created_at'         => $now - 400,
					'uploaded_at'        => $now - 120,
					'remote_status'      => 'uploaded',
					'path'               => '/var/backups/should-not-leak.tar.gz',
					'package_id'         => 'pkg-secret',
					'backup_set_id'      => 'set-secret',
					'remote_name'        => 'should-not-leak.tar.gz',
					'file_entry_id'      => 987654,
					'workspace_id'       => 123456,
					'checksum_algorithm' => 'sha256',
					'checksum_value'     => str_repeat( 'a', 64 ),
					'metadata'           => array(
						'generic_outbox' => array(
							'manifest'       => array(
								'package_id' => 'pkg-secret',
							),
							'remote_catalog' => array(
								'package_count' => 1,
							),
						),
					),
				),
				'sig-wpvivid'         => array(
					'producer_key'  => 'wpvivid',
					'created_at'    => $now - 700,
					'uploaded_at'   => $now - 60,
					'remote_status' => 'uploaded',
					'wpvivid'       => array(
						'backup_id' => 'wpvivid-secret',
					),
				),
			),
			array(),
			array()
		);
		$status  = $summary->status();

		$this->assertArrayHasKey( 'restore_readiness', $status );
		$this->assert_restore_readiness_matches_dashboard_contract( $status['restore_readiness'] );
		$this->assertSame( 'incomplete', $status['restore_readiness']['overall_state'] );
		$this->assertCount( 2, $status['restore_readiness']['candidates'] );

		$server = $status['restore_readiness']['candidates'][0];
		$this->assertSame( 'server', $server['source'] );
		$this->assertMatchesRegularExpression( '/^server-[a-f0-9]{24}$/', $server['candidate_ref'] );
		$this->assertSame( gmdate( 'c', $now - 400 ), $server['latest_backup_finished_at'] );
		$this->assertSame( 'complete', $server['component_state'] );
		$this->assertSame( 'verified', $server['checksum_state'] );
		$this->assertSame( 'compatible', $server['manifest_state'] );
		$this->assertSame( 'present', $server['sidecar_state'] );
		$this->assertSame( array(), $server['warnings'] );

		$wpvivid = $status['restore_readiness']['candidates'][1];
		$this->assertSame( 'wpvivid', $wpvivid['source'] );
		$this->assertMatchesRegularExpression( '/^wpvivid-[a-f0-9]{24}$/', $wpvivid['candidate_ref'] );
		$this->assertSame( gmdate( 'c', $now - 700 ), $wpvivid['latest_backup_finished_at'] );
		$this->assertSame( 'unknown', $wpvivid['component_state'] );
		$this->assertSame( 'not_reported', $wpvivid['checksum_state'] );
		$this->assertSame( 'not_reported', $wpvivid['manifest_state'] );
		$this->assertSame( 'not_reported', $wpvivid['sidecar_state'] );
		$this->assertContains( 'restore_evidence_incomplete', $wpvivid['warnings'] );
		$this->assertContains( 'checksum_not_reported', $wpvivid['warnings'] );
		$this->assertContains( 'manifest_not_reported', $wpvivid['warnings'] );
		$this->assert_status_payload_contains_no_sensitive_keys( $status );

		rmdir( $outbox );
	}

	public function test_latest_server_backup_matches_manifest_and_upload_and_prefers_newer_queued_package() {
		$outbox    = $this->create_outbox();
		$completed = strtotime( '2026-12-29T02:11:24Z' );
		$uploaded  = strtotime( '2026-12-29T02:31:38Z' );
		$prior     = array(
			'producer_key' => 'generic_outbox',
			'signature'    => 'previous-package',
			'filename'     => 'private-server-backup.tar.gz',
			'uploaded_at'  => $uploaded,
			'metadata'     => array(
				'generic_outbox' => array(
					'manifest' => array(
						'created_at'               => '2026-12-29T03:10:01+01:00',
						'file_archive_finished_at' => '2026-12-29T03:11:24+01:00',
					),
				),
			),
		);
		$status = $this->summary( $outbox, array( $prior ), array(), array() )->status();
		$this->assertSame(
			array(
				'completion_state' => 'complete',
				'completed_at'     => $completed,
				'upload_state'     => 'uploaded',
				'uploaded_at'      => $uploaded,
			),
			$status['backup_sources']['server']['latest_backup']
		);
		$this->assertStringNotContainsString( $prior['filename'], json_encode( $status ) );

		$newer              = $prior;
		$newer['signature'] = 'newer-package';
		$newer['queued_at'] = $uploaded + 86400;
		$newer['metadata']['generic_outbox']['manifest'] = array(
			'created_at'               => '2026-12-30T03:10:01+01:00',
			'file_archive_finished_at' => '2026-12-30T03:11:24+01:00',
		);
		unset( $newer['uploaded_at'] );
		$status = $this->summary( $outbox, array( $prior ), array(), array( $newer ) )->status();
		$this->assertSame(
			array(
				'completion_state' => 'complete',
				'completed_at'     => $completed + 86400,
				'upload_state'     => 'queued',
				'uploaded_at'      => 0,
			),
			$status['backup_sources']['server']['latest_backup']
		);
		rmdir( $outbox );
	}

	public function test_latest_wpvivid_status_requires_all_parts_from_the_same_set() {
		$outbox = $this->create_outbox();
		$first  = array(
			'producer_key' => 'wpvivid',
			'signature'    => 'part-one',
			'filename'     => 'backup.part001.zip',
			'uploaded_at'  => 100,
			'drime'        => array( 'fileEntry' => array( 'parent_id' => 11 ) ),
			'wpvivid'      => array(
				'from_list'     => true,
				'set_signature' => 'this-backup',
				'set_files'     => array( 'backup.part001.zip', 'backup.part002.zip' ),
			),
		);
		$second = array_replace(
			$first,
			array(
				'signature'   => 'part-two',
				'filename'    => 'backup.part002.zip',
				'uploaded_at' => 120,
				'drime'       => array( 'fileEntry' => array( 'parent_id' => '11' ) ),
			)
		);
		$other = $second;
		$other['uploaded_at'] = 95;
		$other['wpvivid']['set_signature'] = 'another-backup';
		$status = $this->summary( $outbox, array( $first, $other ), array(), array() )->status();
		$latest = $status['backup_sources']['wpvivid']['latest_backup'];
		$this->assertSame( 'partial', $latest['upload_state'] );
		$this->assertSame( 0, $latest['uploaded_at'] );

		$status = $this->summary( $outbox, array( $first, $second ), array(), array() )->status();
		$this->assertSame(
			array(
				'completion_state' => 'complete',
				'completed_at'     => 0,
				'upload_state'     => 'uploaded',
				'uploaded_at'      => 120,
			),
			$status['backup_sources']['wpvivid']['latest_backup']
		);
		$this->assert_status_payload_contains_no_sensitive_keys( $status );

		$second['destination_relative_path'] = '/same-configured-path';
		$first['destination_relative_path']  = '/same-configured-path';
		foreach ( array( 22, null, 0, '11-not-a-folder' ) as $unconfirmed_parent ) {
			$unconfirmed                                  = $second;
			$unconfirmed['drime']['fileEntry']['parent_id'] = $unconfirmed_parent;
			$status = $this->summary( $outbox, array( $first, $unconfirmed ), array(), array() )->status();
			$this->assertSame(
				array(
					'completion_state' => 'complete',
					'completed_at'     => 0,
					'upload_state'     => 'partial',
					'uploaded_at'      => 0,
				),
				$status['backup_sources']['wpvivid']['latest_backup']
			);
		}

		$other_folder                                    = $second;
		$other_folder['signature']                       = 'part-two-other-folder';
		$other_folder['uploaded_at']                     = 140;
		$other_folder['drime']['fileEntry']['parent_id'] = 22;
		$status = $this->summary( $outbox, array( $first, $second, $other_folder ), array(), array() )->status();
		$this->assertSame( 120, $status['backup_sources']['wpvivid']['latest_backup']['uploaded_at'] );

		$second['drime']['duplicate_skipped'] = true;
		$status = $this->summary( $outbox, array( $first, $second ), array(), array() )->status();
		$this->assertSame( 'partial', $status['backup_sources']['wpvivid']['latest_backup']['upload_state'] );

		$second['failed_at'] = 130;
		$status = $this->summary( $outbox, array( $first ), array( $second ), array() )->status();
		$this->assertSame( 'failed', $status['backup_sources']['wpvivid']['latest_backup']['upload_state'] );
		rmdir( $outbox );
	}

	public function test_restore_readiness_is_absent_without_uploaded_source_evidence() {
		$outbox  = $this->create_outbox();
		$summary = $this->summary( $outbox, array(), array(), array() );
		$status  = $summary->status();

		$this->assertArrayNotHasKey( 'restore_readiness', $status );
		$this->assert_status_payload_contains_no_sensitive_keys( $status );

		rmdir( $outbox );
	}

	/**
	 * WPvivid source activity evidence is redacted and distinct from upload proof.
	 *
	 * @return void
	 */
	public function test_status_includes_redacted_wpvivid_activity_evidence() {
		$outbox      = $this->create_outbox();
		$wpvivid_dir = $this->create_outbox();
		$log_time    = time() - 300;
		$log_file    = $wpvivid_dir . DIRECTORY_SEPARATOR . 'wpvivid-safe_backup_log.txt';

		file_put_contents( $log_file, 'WPvivid backup completed.' );
		touch( $log_file, $log_time );

		$summary = $this->summary(
			$outbox,
			array(),
			array(),
			array(),
			$wpvivid_dir
		);
		$status  = $summary->status();
		$wpvivid = $status['backup_sources']['wpvivid'];

		$this->assertEqualsWithDelta( $log_time, $wpvivid['latest_source_activity_at'], 2 );
		$this->assertGreaterThanOrEqual( 0, $wpvivid['latest_source_activity_age_seconds'] );
		$this->assertSame( 'wpvivid_backup_log', $wpvivid['source_activity_evidence'] );
		$this->assertSame( 0, $wpvivid['local_candidate_count'] );
		$this->assertFalse( $wpvivid['has_upload_evidence'] );
		$this->assertSame( 'no_upload_evidence', $wpvivid['freshness_status'] );
		$this->assert_status_payload_contains_no_sensitive_keys( $status );

		unlink( $log_file );
		rmdir( $wpvivid_dir );
		rmdir( $outbox );
	}

	/**
	 * WPvivid source activity scanning ignores empty archives and prefers the newest evidence type.
	 *
	 * @return void
	 */
	public function test_status_scans_wpvivid_activity_without_counting_empty_archives() {
		$outbox      = $this->create_outbox();
		$wpvivid_dir = $this->create_outbox();
		$log_dir     = $wpvivid_dir . DIRECTORY_SEPARATOR . 'wpvivid_log';
		$archive     = $wpvivid_dir . DIRECTORY_SEPARATOR . 'wpvivid-site-backup.zip';
		$empty       = $wpvivid_dir . DIRECTORY_SEPARATOR . 'wpvivid-empty-backup.zip';
		$log_file    = $log_dir . DIRECTORY_SEPARATOR . 'wpvivid-safe_backup_log.txt';
		$log_time    = time() - 600;
		$zip_time    = time() - 120;

		mkdir( $log_dir );
		file_put_contents( $log_file, 'WPvivid backup completed.' );
		file_put_contents( $archive, 'archive-bytes' );
		touch( $empty );
		touch( $log_file, $log_time );
		touch( $archive, $zip_time );

		$summary = $this->summary(
			$outbox,
			array(),
			array(),
			array(),
			$wpvivid_dir
		);
		$status  = $summary->status();
		$wpvivid = $status['backup_sources']['wpvivid'];

		$this->assertEqualsWithDelta( $zip_time, $wpvivid['latest_source_activity_at'], 2 );
		$this->assertSame( 'wpvivid_local_archive', $wpvivid['source_activity_evidence'] );
		$this->assertSame( 1, $wpvivid['local_candidate_count'] );
		$this->assertFalse( $wpvivid['has_upload_evidence'] );
		$this->assertSame( 'no_upload_evidence', $wpvivid['freshness_status'] );
		$this->assert_status_payload_contains_no_sensitive_keys( $status );

		unlink( $log_file );
		unlink( $empty );
		unlink( $archive );
		rmdir( $log_dir );
		rmdir( $wpvivid_dir );
		rmdir( $outbox );
	}

	/**
	 * WPvivid schedule policy is detected from local schedule settings without leaking raw settings.
	 *
	 * @return void
	 */
	public function test_status_includes_redacted_wpvivid_schedule_policy() {
		Functions\when( 'get_option' )->alias(
			function ( $name, $default = array() ) {
				if ( 'wpvivid_schedule_setting' === $name ) {
					return array(
						'enable' => 1,
						'type'   => 'wpvivid_weekly',
						'backup' => array(
							'local'  => 1,
							'remote' => 0,
						),
						'nested' => array(
							'enable' => 1,
							'type'   => 'wpvivid_monthly',
							'backup' => array(
								'local' => 1,
							),
						),
					);
				}

				return $default;
			}
		);

		$outbox  = $this->create_outbox();
		$summary = $this->summary( $outbox );
		$status  = $summary->status();
		$policy  = $status['backup_sources']['wpvivid']['schedule_policy'];

		$this->assertTrue( $policy['detected'] );
		$this->assertSame( 'wpvivid_schedule_setting', $policy['basis'] );
		$this->assertSame( 'wpvivid_monthly', $policy['recurrence'] );
		$this->assertSame( 2, $policy['schedule_count'] );
		$this->assertSame( 2592000, $policy['interval_seconds'] );
		$this->assertSame( 259200, $policy['grace_seconds'] );
		$this->assertSame( 2851200, $policy['policy_window_seconds'] );
		$this->assert_status_payload_contains_no_sensitive_keys( $status );

		rmdir( $outbox );
	}

	/**
	 * WPvivid Pro schedule policy is detected from addon schedule settings.
	 *
	 * @return void
	 */
	public function test_status_includes_redacted_wpvivid_addon_schedule_policy() {
		Functions\when( 'get_option' )->alias(
			function ( $name, $default = array() ) {
				if ( 'wpvivid_schedule_addon_setting' === $name ) {
					return array(
						'daily_remote' => array(
							'status' => 'Active',
							'type'   => 'wpvivid_daily',
							'backup' => array(
								'local'  => 0,
								'remote' => 1,
							),
						),
						'weekly_local' => array(
							'status' => 'Active',
							'type'   => 'wpvivid_weekly',
							'backup' => array(
								'local'  => 1,
								'remote' => 0,
							),
						),
					);
				}

				return $default;
			}
		);

		$outbox  = $this->create_outbox();
		$summary = $this->summary( $outbox );
		$status  = $summary->status();
		$policy  = $status['backup_sources']['wpvivid']['schedule_policy'];

		$this->assertTrue( $policy['detected'] );
		$this->assertSame( 'wpvivid_schedule_addon_setting', $policy['basis'] );
		$this->assertSame( 'wpvivid_weekly', $policy['recurrence'] );
		$this->assertSame( 1, $policy['schedule_count'] );
		$this->assertSame( 604800, $policy['interval_seconds'] );
		$this->assertSame( 172800, $policy['grace_seconds'] );
		$this->assertSame( 777600, $policy['policy_window_seconds'] );
		$this->assert_status_payload_contains_no_sensitive_keys( $status );

		rmdir( $outbox );
	}

	/**
	 * Remote-only WPvivid schedules are not treated as local Alynt upload freshness policy.
	 *
	 * @return void
	 */
	public function test_remote_only_wpvivid_schedule_is_not_detected_as_local_policy() {
		Functions\when( 'get_option' )->alias(
			function ( $name, $default = array() ) {
				if ( 'wpvivid_schedule_setting' === $name ) {
					return array(
						'enable' => 1,
						'type'   => 'wpvivid_weekly',
						'backup' => array(
							'local'  => 0,
							'remote' => 1,
						),
					);
				}

				return $default;
			}
		);

		$outbox  = $this->create_outbox();
		$summary = $this->summary( $outbox );
		$status  = $summary->status();
		$policy  = $status['backup_sources']['wpvivid']['schedule_policy'];

		$this->assertFalse( $policy['detected'] );
		$this->assertSame( 'not_detected', $policy['basis'] );
		$this->assertSame( 0, $policy['policy_window_seconds'] );
		$this->assert_status_payload_contains_no_sensitive_keys( $status );

		rmdir( $outbox );
	}

	public function test_status_can_include_local_paths_for_cli_output() {
		$summary = $this->summary( '/var/www/example/private/backups' );
		$status  = $summary->status( false, true );

		$this->assertSame( '/var/www/example/private/backups', $status['server_outbox_path'] );
		$this->assertSame( '/var/www/example/wp-content/uploads/wpvividbackups', $status['backup_path_override'] );
	}

	public function test_status_warns_when_outbox_is_not_readable() {
		$summary = $this->summary( '/missing/outbox' );
		$status  = $summary->status();

		$this->assertFalse( $status['server_outbox_readable'] );
		$this->assertSame( 1, $status['warning_count'] );
		$this->assertSame( 'server_outbox_unreadable', $status['warnings'][0]['code'] );
	}

	public function test_status_warns_when_old_wpvivid_uploader_is_active_for_wpvivid_source() {
		$outbox = $this->create_outbox();

		Functions\when( 'get_option' )->alias(
			function ( $name, $default = array() ) {
				if ( 'active_plugins' === $name ) {
					return array( 'alynt-drime-wpvivid-uploader/alynt-drime-wpvivid-uploader.php' );
				}

				return $default;
			}
		);

		$summary = $this->summary( $outbox );
		$status  = $summary->status();

		$this->assertTrue( $status['old_wpvivid_uploader_active'] );
		$this->assertSame( 1, $status['warning_count'] );
		$this->assertSame( 'old_wpvivid_uploader_active', $status['warnings'][0]['code'] );

		rmdir( $outbox );
	}

	/**
	 * Builds a health summary with mocked dependencies.
	 *
	 * @return Alynt_Drime_Backups_Uploader_Health_Summary
	 */
	private function summary( $outbox_path, ?array $uploaded = null, ?array $failed = null, ?array $queued = null, $wpvivid_path = '/var/www/example/wp-content/uploads/wpvividbackups', $dashboard_connection = null, $remote_action_store = null, $cadence_authority_evidence = null ) {
		$settings = $this->createMock( Alynt_Drime_Backups_Uploader_Settings::class );
		$settings->method( 'site_uuid' )->willReturn( '12345678-1234-4234-9234-123456789abc' );
		$settings->method( 'get' )->willReturn(
			array(
				'auto_scan_enabled'    => true,
				'server_cron_expected' => true,
				'server_outbox_path'   => $outbox_path,
				'backup_path_override' => $wpvivid_path,
			)
		);

		$queue = $this->createMock( Alynt_Drime_Backups_Uploader_Queue::class );
		$queue->method( 'all' )->willReturn(
			null === $queued ? array(
				'sig-one' => array( 'name' => 'one.zip' ),
				'sig-two' => array( 'name' => 'two.zip' ),
			) : $queued
		);
		$queue->method( 'get_active' )->willReturn( array( 'signature' => 'sig-one' ) );

		$registry = $this->createMock( Alynt_Drime_Backups_Uploader_Backup_Registry::class );
		$registry->method( 'get_uploaded' )->willReturn( null === $uploaded ? array( 'sig-uploaded' => array() ) : $uploaded );
		$registry->method( 'get_failed' )->willReturn(
			null === $failed ? array(
				'sig-failed-one' => array(),
				'sig-failed-two' => array(),
			) : $failed
		);

		$cron_health = $this->createMock( Alynt_Drime_Backups_Uploader_Cron_Health::class );
		$cron_health->method( 'get' )->willReturn(
			array(
				'last_runner'            => Alynt_Drime_Backups_Uploader_Cron_Health::RUNNER_WP_CLI,
				'last_runner_at'         => 1782403200,
				'last_scheduled_scan_at' => 1782403200,
				'last_wp_cli_scan_at'    => 1782403200,
			)
		);
		$cron_health->method( 'status' )->willReturn(
			array(
				'status' => Alynt_Drime_Backups_Uploader_Cron_Health::STATUS_LIKELY_CONFIGURED,
				'reason' => 'A scheduled scan has run from WP-CLI.',
			)
		);
		$cron_health->method( 'is_wp_cron_disabled' )->willReturn( true );

		return new Alynt_Drime_Backups_Uploader_Health_Summary( $settings, $queue, $registry, $cron_health, $dashboard_connection, $remote_action_store, $cadence_authority_evidence );
	}

	/**
	 * Creates a temporary readable outbox directory.
	 *
	 * @return string
	 */
	private function create_outbox() {
		$outbox = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'alynt-health-summary-' . uniqid( '', true );
		mkdir( $outbox );

		return $outbox;
	}

	/**
	 * Returns the default redacted status payload keys.
	 *
	 * @return array<int,string>
	 */
	private function expected_redacted_status_keys() {
		return array(
			'schema_version',
			'site_uuid',
			'plugin_version',
			'queue_count',
			'uploaded_count',
			'failed_count',
			'active_upload',
			'auto_scan_enabled',
			'server_cron_expected',
			'server_outbox_configured',
			'server_outbox_readable',
			'wpvivid_override_configured',
			'old_wpvivid_uploader_active',
			'wp_cron_disabled',
			'cron_status',
			'cron_reason',
			'warning_count',
			'warnings',
			'last_runner',
			'last_runner_at',
			'last_scheduled_scan_at',
			'last_wp_cli_scan_at',
			'backup_sources',
		);
	}

	/**
	 * Asserts that restore-readiness evidence remains compatible with the dashboard allowlist.
	 *
	 * @param array<string,mixed> $readiness Restore-readiness evidence.
	 * @return void
	 */
	private function assert_restore_readiness_matches_dashboard_contract( array $readiness ) {
		$this->assertSame( array( 'schema_version', 'generated_at', 'overall_state', 'candidates' ), array_keys( $readiness ) );
		$this->assertSame( 1, $readiness['schema_version'] );
		$this->assertIsString( $readiness['generated_at'] );
		$this->assertContains( $readiness['overall_state'], array( 'not_reported', 'evidence_available', 'incomplete', 'stale', 'incompatible', 'unknown' ) );
		$this->assertIsArray( $readiness['candidates'] );

		foreach ( $readiness['candidates'] as $candidate ) {
			$this->assertSame( array( 'source', 'candidate_ref', 'latest_backup_finished_at', 'component_state', 'checksum_state', 'manifest_state', 'sidecar_state', 'age_seconds', 'warnings' ), array_keys( $candidate ) );
			$this->assertContains( $candidate['source'], array( 'server', 'wpvivid' ) );
			$this->assertMatchesRegularExpression( '/^[a-z0-9_-]{1,80}$/', $candidate['candidate_ref'] );
			$this->assertIsString( $candidate['latest_backup_finished_at'] );
			$this->assertContains( $candidate['component_state'], array( 'complete', 'partial', 'missing', 'unknown' ) );
			$this->assertContains( $candidate['checksum_state'], array( 'verified', 'failed', 'not_reported', 'unknown' ) );
			$this->assertContains( $candidate['manifest_state'], array( 'compatible', 'incompatible', 'not_reported', 'unknown' ) );
			$this->assertContains( $candidate['sidecar_state'], array( 'present', 'missing', 'not_reported', 'unknown' ) );
			$this->assertIsInt( $candidate['age_seconds'] );
			$this->assertGreaterThanOrEqual( 0, $candidate['age_seconds'] );
			$this->assertIsArray( $candidate['warnings'] );

			foreach ( $candidate['warnings'] as $warning ) {
				$this->assertMatchesRegularExpression( '/^[a-z0-9_-]+$/', $warning );
			}
		}
	}

	/**
	 * Returns the dashboard-allowlisted backup source keys.
	 *
	 * @param string $source_key Source key.
	 * @return array<int,string>
	 */
	private function expected_backup_source_contract_keys( $source_key ) {
		$keys = array(
			'source_key',
			'source_label',
			'configured',
			'has_upload_evidence',
			'queued_count',
			'uploaded_count',
			'failed_count',
			'remote_registry_count',
			'latest_created_at',
			'latest_uploaded_at',
			'latest_upload_age_seconds',
			'latest_remote_status',
			'latest_inventory_count',
			'latest_inventory_evidence',
			'latest_source_activity_at',
			'latest_source_activity_age_seconds',
			'source_activity_evidence',
			'local_candidate_count',
			'freshness_status',
			'freshness_window_seconds',
			'warning_count',
			'warnings',
		);

		if ( 'wpvivid' === $source_key ) {
			$keys[] = 'schedule_policy';
		}

		return $keys;
	}

	/**
	 * Asserts that one source summary remains compatible with the dashboard allowlist.
	 *
	 * @param array<string,mixed> $source Source summary.
	 * @param string              $expected_source_key Expected source key.
	 * @return void
	 */
	private function assert_backup_source_matches_dashboard_contract( array $source, $expected_source_key ) {
		$this->assertSame( $this->expected_backup_source_contract_keys( $expected_source_key ), array_keys( $source ) );
		$this->assertSame( $expected_source_key, $source['source_key'] );
		$this->assertContains( $source['latest_remote_status'], array( 'uploaded', 'trashed', '' ) );
		$this->assertContains( $source['latest_inventory_evidence'], array( 'generic_outbox_remote_catalog', 'generic_outbox_remote_index', 'local_upload_registry', '' ) );
		$this->assertContains( $source['source_activity_evidence'], array( 'wpvivid_backup_log', 'wpvivid_local_archive', '' ) );
		$this->assertContains( $source['freshness_status'], array( 'not_configured', 'no_upload_evidence', 'stale', 'fresh', '' ) );
		$this->assertIsString( $source['source_label'] );
		$this->assertIsBool( $source['configured'] );
		$this->assertIsBool( $source['has_upload_evidence'] );

		foreach ( array( 'queued_count', 'uploaded_count', 'failed_count', 'remote_registry_count', 'latest_created_at', 'latest_uploaded_at', 'latest_upload_age_seconds', 'latest_inventory_count', 'latest_source_activity_at', 'latest_source_activity_age_seconds', 'local_candidate_count', 'freshness_window_seconds', 'warning_count' ) as $key ) {
			$this->assertIsInt( $source[ $key ] );
			$this->assertGreaterThanOrEqual( 0, $source[ $key ] );
		}

		$this->assertIsArray( $source['warnings'] );

		if ( 'wpvivid' === $expected_source_key ) {
			$this->assertSame( array( 'detected', 'basis', 'recurrence', 'schedule_count', 'interval_seconds', 'grace_seconds', 'policy_window_seconds' ), array_keys( $source['schedule_policy'] ) );
			$this->assertIsBool( $source['schedule_policy']['detected'] );
			$this->assertIsString( $source['schedule_policy']['basis'] );
			$this->assertIsString( $source['schedule_policy']['recurrence'] );

			foreach ( array( 'schedule_count', 'interval_seconds', 'grace_seconds', 'policy_window_seconds' ) as $key ) {
				$this->assertIsInt( $source['schedule_policy'][ $key ] );
				$this->assertGreaterThanOrEqual( 0, $source['schedule_policy'][ $key ] );
			}
		}

		foreach ( $source['warnings'] as $warning ) {
			$this->assertSame( array( 'code', 'message' ), array_keys( $warning ) );
			$this->assertIsString( $warning['code'] );
			$this->assertIsString( $warning['message'] );
		}
	}

	/**
	 * Asserts that a status payload does not include secret/path-like keys.
	 *
	 * @param array<string,mixed> $status Status payload.
	 * @return void
	 */
	private function assert_status_payload_contains_no_sensitive_keys( array $status ) {
		$encoded = json_encode( $status );

		foreach ( array( 'api_token', 'authorization', 'backup_set_id', 'cookie', 'database', 'entry_id', 'file_entry_id', 'nonce', 'package_id', 'password', 'presigned', 'remote_name', 'secret', 'server_outbox_path', 'signed_url', 'workspace_id', 'backup_path_override' ) as $needle ) {
			$this->assertStringNotContainsString( $needle, strtolower( (string) $encoded ) );
		}
	}
}
