<?php
/**
 * Correlates backup completion and Drime upload evidence per source.
 *
 * @package Alynt_Drime_Backups_Uploader
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Builds the latest backup status from records already known to the uploader.
 */
trait Alynt_Drime_Backups_Uploader_Health_Summary_Backup_Progress {
	/**
	 * Summarizes one package or set, without exposing identifiers or paths.
	 *
	 * @param array $queued Queued source records.
	 * @param array $uploaded Uploaded source records.
	 * @param array $failed Failed source records.
	 * @return array
	 */
	private function latest_backup_progress( array $queued, array $uploaded, array $failed ) {
		$groups  = array();
		$sources = array(
			'queued'   => $queued,
			'failed'   => $failed,
			'uploaded' => $uploaded,
		);
		foreach ( $sources as $state => $records ) {
			foreach ( $records as $record ) {
				$identity = $this->backup_progress_identity( $record );
				if ( '' !== $identity ) {
					$groups[ $identity ][ $state ][] = $record;
				}
			}
		}

		$latest     = array();
		$latest_at  = 0;
		$precedence = array(
			'uploaded'      => 0,
			'file_uploaded' => 0,
			'unconfirmed'   => 1,
			'partial'       => 2,
			'queued'        => 3,
			'failed'        => 4,
		);
		foreach ( $groups as $group ) {
			$progress = $this->backup_progress_for_group( $group );
			$sort_at  = $progress['sort_at'];
			unset( $progress['sort_at'] );
			if ( empty( $latest ) || $sort_at > $latest_at || ( $sort_at === $latest_at && $precedence[ $progress['upload_state'] ] > $precedence[ $latest['upload_state'] ] ) ) {
				$latest    = $progress;
				$latest_at = $sort_at;
			}
		}

		return $latest;
	}

	/**
	 * Groups WPvivid parts by set identity and other records by file signature.
	 *
	 * @param array $record Backup record.
	 * @return string
	 */
	private function backup_progress_identity( array $record ) {
		if ( isset( $record['wpvivid']['set_signature'] ) && is_string( $record['wpvivid']['set_signature'] ) && '' !== $record['wpvivid']['set_signature'] ) {
			return 'set:' . $record['wpvivid']['set_signature'];
		}
		return isset( $record['signature'] ) && is_string( $record['signature'] ) && '' !== $record['signature'] ? 'file:' . $record['signature'] : '';
	}

	/**
	 * Combines evidence for a single backup.
	 *
	 * @param array $group Records by uploader state.
	 * @return array
	 */
	private function backup_progress_for_group( array $group ) {
		$created_at     = 0;
		$completed_at   = 0;
		$observed_at    = 0;
		$uploads        = array();
		$folder_uploads = array();
		$failed_parts   = array();
		$queued_parts   = array();
		$expected       = array();
		$is_wpvivid     = false;
		foreach ( $group as $state => $records ) {
			foreach ( $records as $record ) {
				$event_at = $this->record_timestamp( $record, $state . '_at' );
				if ( $event_at > 0 && ( 0 === $observed_at || $event_at < $observed_at ) ) {
					$observed_at = $event_at;
				}
				$generic      = $this->generic_outbox_metadata( $record );
				$manifest     = isset( $generic['manifest'] ) && is_array( $generic['manifest'] ) ? $generic['manifest'] : array();
				$created_at   = max( $created_at, $this->backup_manifest_time( $manifest, 'created_at' ) );
				$completed_at = max( $completed_at, $this->backup_manifest_time( $manifest, 'file_archive_finished_at' ) );
				$is_wpvivid   = 'wpvivid' === $record['producer_key'];
				if ( $is_wpvivid && ! empty( $record['wpvivid']['from_list'] ) && isset( $record['wpvivid']['set_files'] ) && is_array( $record['wpvivid']['set_files'] ) ) {
					foreach ( $record['wpvivid']['set_files'] as $name ) {
						if ( is_string( $name ) && '' !== $name ) {
							$expected[ $name ] = true;
						}
					}
				}
				if ( 'queued' === $state ) {
					$queued_parts[ $this->backup_progress_filename( $record ) ] = $event_at;
				} elseif ( 'failed' === $state ) {
					$failed_parts[ $this->backup_progress_filename( $record ) ] = $event_at;
				} elseif ( $event_at > 0 && empty( $record['drime']['duplicate_skipped'] ) && ( ! isset( $record['remote_status'] ) || 'uploaded' === $record['remote_status'] ) ) {
					$name = $this->backup_progress_filename( $record );
					if ( '' !== $name ) {
						$uploads[ $name ] = max( $event_at, $uploads[ $name ] ?? 0 );
						$parent_id        = $record['drime']['fileEntry']['parent_id'] ?? null;
						if ( $is_wpvivid && ( is_int( $parent_id ) || is_string( $parent_id ) ) && preg_match( '/^[1-9][0-9]*$/D', (string) $parent_id ) ) {
							$folder_uploads[ $parent_id ][ $name ] = max( $event_at, $folder_uploads[ $parent_id ][ $name ] ?? 0 );
						}
					}
				}
			}
		}

		foreach ( $failed_parts as $name => $failed_at ) {
			if ( isset( $uploads[ $name ] ) || ( isset( $queued_parts[ $name ] ) && $queued_parts[ $name ] >= $failed_at ) ) {
				unset( $failed_parts[ $name ] );
			}
		}

		$matched     = $expected ? array_intersect_key( $uploads, $expected ) : $uploads;
		$fully_sent  = $expected ? count( $matched ) === count( $expected ) : ! $is_wpvivid && ! empty( $uploads );
		$uploaded_at = $fully_sent ? max( $matched ) : 0;
		if ( $is_wpvivid && count( $expected ) > 1 && $fully_sent ) {
			$uploaded_at = $this->latest_complete_folder_upload( $expected, $folder_uploads );
			$fully_sent  = $uploaded_at > 0;
		}
		$state = 'unconfirmed';
		if ( $fully_sent ) {
			$state = 'uploaded';
		} elseif ( $failed_parts ) {
			$state = 'failed';
		} elseif ( $matched && $expected ) {
			$state = 'partial';
		} elseif ( ! empty( $group['queued'] ) ) {
			$state = 'queued';
		} elseif ( $is_wpvivid && ! $expected && 1 === count( $uploads ) ) {
			$state       = 'file_uploaded';
			$uploaded_at = max( $uploads );
		}

		$sort_at = $created_at > 0 ? $created_at : $completed_at;
		return array(
			'sort_at'          => $sort_at > 0 ? $sort_at : $observed_at,
			'completion_state' => $completed_at > 0 || ! empty( $expected ) ? 'complete' : 'unknown',
			'completed_at'     => $completed_at,
			'upload_state'     => $state,
			'uploaded_at'      => $uploaded_at,
		);
	}

	/**
	 * Finds the last part upload from a folder that contains the full set.
	 *
	 * @param array $expected Expected filenames as keys.
	 * @param array $folders Upload timestamps by folder and filename.
	 * @return int Zero if no one folder has all expected parts.
	 */
	private function latest_complete_folder_upload( array $expected, array $folders ) {
		$uploaded_at = 0;
		foreach ( $folders as $parts ) {
			$matched = array_intersect_key( $parts, $expected );
			if ( count( $matched ) === count( $expected ) ) {
				$uploaded_at = max( $uploaded_at, max( $matched ) );
			}
		}
		return $uploaded_at;
	}

	/**
	 * Reads a time-zone-qualified runner manifest timestamp.
	 *
	 * @param array  $manifest Package manifest.
	 * @param string $key Timestamp key.
	 * @return int
	 */
	private function backup_manifest_time( array $manifest, $key ) {
		$value = $manifest[ $key ] ?? '';
		if ( ! is_string( $value ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:Z|[+-]\d{2}:\d{2})$/D', $value ) ) {
			return 0;
		}
		$date   = DateTimeImmutable::createFromFormat( DATE_ATOM, $value );
		$errors = DateTimeImmutable::getLastErrors();
		if ( ! $date || ( $errors && ( $errors['warning_count'] || $errors['error_count'] ) ) ) {
			return 0;
		}
		return max( 0, $date->getTimestamp() );
	}

	/**
	 * Reads the original per-part filename, rather than a renamed Drime file.
	 *
	 * @param array $record Backup record.
	 * @return string
	 */
	private function backup_progress_filename( array $record ) {
		foreach ( array( 'filename', 'name', 'path' ) as $key ) {
			if ( isset( $record[ $key ] ) && is_string( $record[ $key ] ) && '' !== $record[ $key ] ) {
				return basename( $record[ $key ] );
			}
		}
		return '';
	}
}
