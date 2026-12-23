<?php
/**
 * Database layer for Shiva Sadhana bookings, enquiries, and applications.
 *
 * @package ShivaSadhanaCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SS_Database {

	/**
	 * Return full table name for submissions.
	 *
	 * @return string
	 */
	public static function table_name() {
		global $wpdb;
		return $wpdb->prefix . 'ss_submissions';
	}

	/**
	 * Create or update custom submissions table via dbDelta.
	 */
	public static function create_tables() {
		global $wpdb;

		$table_name      = self::table_name();
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table_name} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			submission_type varchar(40) NOT NULL,
			reference_code varchar(32) NOT NULL,
			full_name varchar(190) NOT NULL,
			phone varchar(40) NOT NULL,
			email varchar(190) NOT NULL,
			status varchar(30) NOT NULL DEFAULT 'new',
			calculated_total decimal(12,2) NOT NULL DEFAULT 0.00,
			currency varchar(10) NOT NULL DEFAULT 'INR',
			payload longtext NOT NULL,
			admin_notes text NULL,
			ip_hash varchar(64) NOT NULL DEFAULT '',
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY submission_type (submission_type),
			KEY status (status),
			KEY reference_code (reference_code),
			KEY created_at (created_at)
		) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
		update_option( 'ss_core_db_version', SS_CORE_VERSION );
	}

	/**
	 * Insert a validated submission record.
	 *
	 * @param array $data Sanitized submission fields.
	 * @return int|false Inserted ID or false on failure.
	 */
	public static function insert_submission( array $data ) {
		global $wpdb;

		$now = current_time( 'mysql' );
		$ref = 'SS-' . strtoupper( substr( md5( uniqid( wp_rand(), true ) ), 0, 8 ) );

		$inserted = $wpdb->insert(
			self::table_name(),
			array(
				'submission_type'  => sanitize_key( $data['submission_type'] ),
				'reference_code'   => $ref,
				'full_name'        => sanitize_text_field( $data['full_name'] ),
				'phone'            => sanitize_text_field( $data['phone'] ),
				'email'            => sanitize_email( $data['email'] ),
				'status'           => 'new',
				'calculated_total' => isset( $data['calculated_total'] ) ? (float) $data['calculated_total'] : 0.00,
				'currency'         => 'INR',
				'payload'          => wp_json_encode( $data['payload'] ),
				'admin_notes'      => '',
				'ip_hash'          => isset( $data['ip_hash'] ) ? sanitize_text_field( $data['ip_hash'] ) : '',
				'created_at'       => $now,
				'updated_at'       => $now,
			),
			array( '%s', '%s', '%s', '%s', '%s', '%s', '%f', '%s', '%s', '%s', '%s', '%s', '%s' )
		);

		if ( false === $inserted ) {
			return false;
		}

		return array(
			'id'             => (int) $wpdb->insert_id,
			'reference_code' => $ref,
		);
	}

	/**
	 * Query submissions with safe prepared SQL, search, and pagination.
	 *
	 * @param array $args Query arguments.
	 * @return array
	 */
	public static function query_submissions( array $args = array() ) {
		global $wpdb;

		$defaults = array(
			'submission_type' => '',
			'status'          => '',
			'search'          => '',
			'per_page'        => 20,
			'page'            => 1,
		);
		$args = wp_parse_args( $args, $defaults );

		$table  = self::table_name();
		$where  = array( '1=1' );
		$params = array();

		if ( ! empty( $args['submission_type'] ) ) {
			$where[]  = 'submission_type = %s';
			$params[] = sanitize_key( $args['submission_type'] );
		}

		if ( ! empty( $args['status'] ) ) {
			$where[]  = 'status = %s';
			$params[] = sanitize_key( $args['status'] );
		}

		if ( ! empty( $args['search'] ) ) {
			$like     = '%' . $wpdb->esc_like( sanitize_text_field( $args['search'] ) ) . '%';
			$where[]  = '(full_name LIKE %s OR email LIKE %s OR phone LIKE %s OR reference_code LIKE %s OR payload LIKE %s)';
			$params[] = $like;
			$params[] = $like;
			$params[] = $like;
			$params[] = $like;
			$params[] = $like;
		}

		$where_sql = implode( ' AND ', $where );
		$per_page  = max( 1, (int) $args['per_page'] );
		$offset    = max( 0, ( (int) $args['page'] - 1 ) * $per_page );

		$count_sql = "SELECT COUNT(*) FROM {$table} WHERE {$where_sql}";
		if ( ! empty( $params ) ) {
			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			$total = (int) $wpdb->get_var( $wpdb->prepare( $count_sql, $params ) );
		} else {
			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			$total = (int) $wpdb->get_var( $count_sql );
		}

		$data_params   = $params;
		$data_params[] = $per_page;
		$data_params[] = $offset;

		$data_sql = "SELECT * FROM {$table} WHERE {$where_sql} ORDER BY created_at DESC, id DESC LIMIT %d OFFSET %d";
		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		$rows = $wpdb->get_results( $wpdb->prepare( $data_sql, $data_params ), ARRAY_A );

		return array(
			'items' => is_array( $rows ) ? $rows : array(),
			'total' => $total,
		);
	}

	/**
	 * Fetch a single submission by ID.
	 *
	 * @param int $id Submission ID.
	 * @return array|null
	 */
	public static function get_submission( $id ) {
		global $wpdb;
		$table = self::table_name();
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", (int) $id ), ARRAY_A );
		return is_array( $row ) ? $row : null;
	}

	/**
	 * Update submission status and admin notes.
	 *
	 * @param int    $id     Submission ID.
	 * @param string $status Status key.
	 * @param string $notes  Admin notes.
	 * @return bool
	 */
	public static function update_submission( $id, $status, $notes ) {
		global $wpdb;
		$allowed = array( 'new', 'contacted', 'confirmed', 'completed', 'cancelled' );
		if ( ! in_array( $status, $allowed, true ) ) {
			$status = 'new';
		}

		$updated = $wpdb->update(
			self::table_name(),
			array(
				'status'      => $status,
				'admin_notes' => sanitize_textarea_field( $notes ),
				'updated_at'  => current_time( 'mysql' ),
			),
			array( 'id' => (int) $id ),
			array( '%s', '%s', '%s' ),
			array( '%d' )
		);

		return false !== $updated;
	}

	/**
	 * Get counts grouped by submission type.
	 *
	 * @return array
	 */
	public static function get_counts_by_type() {
		global $wpdb;
		$table = self::table_name();
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$results = $wpdb->get_results( "SELECT submission_type, COUNT(*) as total FROM {$table} GROUP BY submission_type", ARRAY_A );
		$counts  = array();
		if ( is_array( $results ) ) {
			foreach ( $results as $row ) {
				$counts[ $row['submission_type'] ] = (int) $row['total'];
			}
		}
		return $counts;
	}
}
