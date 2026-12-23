<?php
/**
 * WordPress Admin Dashboard for Shiva Sadhana Submissions, Settings & Client Asset Checklist
 *
 * @package ShivaSadhanaCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SS_Admin {

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_menus' ) );
		add_action( 'admin_post_ss_update_submission', array( __CLASS__, 'handle_update_submission' ) );
		add_action( 'admin_post_ss_export_csv', array( __CLASS__, 'handle_export_csv' ) );
		add_action( 'admin_post_ss_save_settings', array( __CLASS__, 'handle_save_settings' ) );
	}

	public static function get_type_meta() {
		return array(
			'product_enquiry' => array(
				'label' => __( 'Product Enquiries', 'shiva-sadhana-core' ),
				'slug'  => 'ss-product-enquiries',
			),
			'travel_enquiry'  => array(
				'label' => __( 'Travel Enquiries', 'shiva-sadhana-core' ),
				'slug'  => 'ss-travel-enquiries',
			),
			'shraddha_kriya'  => array(
				'label' => __( 'Shraddha Kriya Bookings', 'shiva-sadhana-core' ),
				'slug'  => 'ss-shraddha-kriya-bookings',
			),
			'accommodation'   => array(
				'label' => __( 'Accommodation Bookings', 'shiva-sadhana-core' ),
				'slug'  => 'ss-accommodation-bookings',
			),
			'sadhana_squad'   => array(
				'label' => __( 'Sadhana Squad Applications', 'shiva-sadhana-core' ),
				'slug'  => 'ss-sadhana-squad',
			),
			'retreat_enquiry' => array(
				'label' => __( 'Retreat Enquiries', 'shiva-sadhana-core' ),
				'slug'  => 'ss-retreat-enquiries',
			),
		);
	}

	public static function register_menus() {
		add_menu_page(
			__( 'Shiva Sadhana', 'shiva-sadhana-core' ),
			__( 'Shiva Sadhana', 'shiva-sadhana-core' ),
			'manage_options',
			'shiva-sadhana-dashboard',
			array( __CLASS__, 'render_dashboard_page' ),
			'dashicons-lotus',
			26
		);

		add_submenu_page(
			'shiva-sadhana-dashboard',
			__( 'Overview', 'shiva-sadhana-core' ),
			__( 'Overview', 'shiva-sadhana-core' ),
			'manage_options',
			'shiva-sadhana-dashboard',
			array( __CLASS__, 'render_dashboard_page' )
		);

		foreach ( self::get_type_meta() as $type => $meta ) {
			add_submenu_page(
				'shiva-sadhana-dashboard',
				$meta['label'],
				$meta['label'],
				'manage_options',
				$meta['slug'],
				function () use ( $type, $meta ) {
					self::render_submissions_page( $type, $meta['label'], $meta['slug'] );
				}
			);
		}

		add_submenu_page(
			'shiva-sadhana-dashboard',
			__( 'Settings & Rates', 'shiva-sadhana-core' ),
			__( 'Settings & Rates', 'shiva-sadhana-core' ),
			'manage_options',
			'ss-settings',
			array( __CLASS__, 'render_settings_page' )
		);
	}

	/**
	 * Overview Dashboard + Pending Client Materials Checklist.
	 */
	public static function render_dashboard_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized access.', 'shiva-sadhana-core' ) );
		}
		$counts = SS_Database::get_counts_by_type();
		$types  = self::get_type_meta();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Shiva Sadhana — Operations & Content Overview', 'shiva-sadhana-core' ); ?></h1>
			<p><?php esc_html_e( 'Manage bookings, enquiries, travel packages, guest house room categories, and Shraddha Kriya rates.', 'shiva-sadhana-core' ); ?></p>

			<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin:20px 0;">
				<?php foreach ( $types as $type => $meta ) : ?>
					<div style="background:#fff;border:1px solid #dcdcde;border-left:4px solid #8B6B45;padding:18px;border-radius:4px;">
						<div style="font-size:13px;color:#646970;"><?php echo esc_html( $meta['label'] ); ?></div>
						<div style="font-size:28px;font-weight:700;margin:8px 0;"><?php echo esc_html( (string) ( $counts[ $type ] ?? 0 ) ); ?></div>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . $meta['slug'] ) ); ?>" class="button button-secondary">
							<?php esc_html_e( 'Manage', 'shiva-sadhana-core' ); ?>
						</a>
					</div>
				<?php endforeach; ?>
			</div>

			<div style="background:#fff;border:1px solid #dcdcde;padding:20px;border-radius:4px;max-width:920px;margin-top:24px;">
				<h2><?php esc_html_e( 'Client Content & Production Readiness Checklist', 'shiva-sadhana-core' ); ?></h2>
				<ul style="list-style:disc;margin-left:20px;line-height:1.8;">
					<li><strong><?php esc_html_e( 'Google Drive Assets:', 'shiva-sadhana-core' ); ?></strong> <?php esc_html_e( 'Upload official brand logo, 3 product photos, Varanasi & international travel photos, 4 Guest House room photos, and Retreat Center photos.', 'shiva-sadhana-core' ); ?></li>
					<li><strong><?php esc_html_e( 'WooCommerce Products:', 'shiva-sadhana-core' ); ?></strong> <?php esc_html_e( 'Replace the 3 placeholder products with official names, descriptions, images, and prices.', 'shiva-sadhana-core' ); ?></li>
					<li><strong><?php esc_html_e( 'Travel & Accommodation:', 'shiva-sadhana-core' ); ?></strong> <?php esc_html_e( 'Update International package destinations/rates under Travel Packages and the 4 Guest House room rates under Guest House Rooms.', 'shiva-sadhana-core' ); ?></li>
					<li><strong><?php esc_html_e( 'Shraddha Kriya Optional Rates:', 'shiva-sadhana-core' ); ?></strong> <?php esc_html_e( 'Asthi Visarjan (₹1,500), 5 Brahmin Bhojan (₹4,000), and Gau Daan (₹1,500) are active. Optional food arrangement pricing remains disabled until client rates are entered under Settings & Rates.', 'shiva-sadhana-core' ); ?></li>
					<li><strong><?php esc_html_e( 'Razorpay Gateway:', 'shiva-sadhana-core' ); ?></strong> <?php esc_html_e( 'No live credentials configured. Client team will install/activate official Razorpay for WooCommerce plugin with live API keys prior to launch.', 'shiva-sadhana-core' ); ?></li>
				</ul>
			</div>
		</div>
		<?php
	}

	/**
	 * Render list or single-entry inspector for a specific submission type.
	 */
	public static function render_submissions_page( $type, $title, $slug ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized access.', 'shiva-sadhana-core' ) );
		}

		// Detail view
		if ( ! empty( $_GET['view_id'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			self::render_submission_detail( absint( $_GET['view_id'] ), $slug ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		$search   = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$status   = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$paged    = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$per_page = 20;

		$results = SS_Database::query_submissions(
			array(
				'submission_type' => $type,
				'status'          => $status,
				'search'          => $search,
				'per_page'        => $per_page,
				'page'            => $paged,
			)
		);

		$export_url = wp_nonce_url(
			admin_url( 'admin-post.php?action=ss_export_csv&submission_type=' . rawurlencode( $type ) ),
			'ss_export_csv_' . $type
		);
		?>
		<div class="wrap">
			<h1 class="wp-heading-inline"><?php echo esc_html( $title ); ?></h1>
			<a href="<?php echo esc_url( $export_url ); ?>" class="page-title-action"><?php esc_html_e( 'Export CSV', 'shiva-sadhana-core' ); ?></a>
			<hr class="wp-header-end">

			<form method="get" style="margin:16px 0;display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
				<input type="hidden" name="page" value="<?php echo esc_attr( $slug ); ?>">
				<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Search name, email, phone, ref...', 'shiva-sadhana-core' ); ?>" class="regular-text">
				<select name="status">
					<option value=""><?php esc_html_e( 'All Statuses', 'shiva-sadhana-core' ); ?></option>
					<?php foreach ( array( 'new', 'contacted', 'confirmed', 'completed', 'cancelled' ) as $st ) : ?>
						<option value="<?php echo esc_attr( $st ); ?>" <?php selected( $status, $st ); ?>><?php echo esc_html( ucfirst( $st ) ); ?></option>
					<?php endforeach; ?>
				</select>
				<button type="submit" class="button"><?php esc_html_e( 'Filter', 'shiva-sadhana-core' ); ?></button>
			</form>

			<table class="wp-list-table widefat fixed striped">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Reference', 'shiva-sadhana-core' ); ?></th>
						<th><?php esc_html_e( 'Full Name', 'shiva-sadhana-core' ); ?></th>
						<th><?php esc_html_e( 'Phone', 'shiva-sadhana-core' ); ?></th>
						<th><?php esc_html_e( 'Email', 'shiva-sadhana-core' ); ?></th>
						<?php if ( 'shraddha_kriya' === $type ) : ?>
							<th><?php esc_html_e( 'Calculated Total', 'shiva-sadhana-core' ); ?></th>
						<?php endif; ?>
						<th><?php esc_html_e( 'Status', 'shiva-sadhana-core' ); ?></th>
						<th><?php esc_html_e( 'Submitted On', 'shiva-sadhana-core' ); ?></th>
						<th><?php esc_html_e( 'Actions', 'shiva-sadhana-core' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $results['items'] ) ) : ?>
						<tr>
							<td colspan="8"><?php esc_html_e( 'No submissions found.', 'shiva-sadhana-core' ); ?></td>
						</tr>
					<?php else : ?>
						<?php foreach ( $results['items'] as $row ) : ?>
							<tr>
								<td><strong><?php echo esc_html( $row['reference_code'] ); ?></strong></td>
								<td><?php echo esc_html( $row['full_name'] ); ?></td>
								<td><?php echo esc_html( $row['phone'] ); ?></td>
								<td><?php echo esc_html( $row['email'] ); ?></td>
								<?php if ( 'shraddha_kriya' === $type ) : ?>
									<td>₹<?php echo esc_html( number_format_i18n( (float) $row['calculated_total'] ) ); ?></td>
								<?php endif; ?>
								<td><?php echo esc_html( ucfirst( $row['status'] ) ); ?></td>
								<td><?php echo esc_html( $row['created_at'] ); ?></td>
								<td>
									<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . $slug . '&view_id=' . (int) $row['id'] ) ); ?>" class="button button-small">
										<?php esc_html_e( 'View / Manage', 'shiva-sadhana-core' ); ?>
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>

			<?php
			$total_pages = (int) ceil( $results['total'] / $per_page );
			if ( $total_pages > 1 ) {
				echo '<div class="tablenav"><div class="tablenav-pages">';
				echo wp_kses_post(
					paginate_links(
						array(
							'base'    => add_query_arg( 'paged', '%#%' ),
							'format'  => '',
							'current' => $paged,
							'total'   => $total_pages,
						)
					)
				);
				echo '</div></div>';
			}
			?>
		</div>
		<?php
	}

	/**
	 * Render single submission details and status update form.
	 */
	protected static function render_submission_detail( $id, $return_slug ) {
		$row = SS_Database::get_submission( $id );
		if ( ! $row ) {
			echo '<div class="wrap"><p>' . esc_html__( 'Submission not found.', 'shiva-sadhana-core' ) . '</p></div>';
			return;
		}
		$payload = json_decode( $row['payload'], true );
		if ( ! is_array( $payload ) ) {
			$payload = array();
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html( sprintf( __( 'Submission %s', 'shiva-sadhana-core' ), $row['reference_code'] ) ); ?></h1>
			<p><a href="<?php echo esc_url( admin_url( 'admin.php?page=' . $return_slug ) ); ?>">&larr; <?php esc_html_e( 'Back to list', 'shiva-sadhana-core' ); ?></a></p>

			<?php if ( ! empty( $_GET['updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Submission updated.', 'shiva-sadhana-core' ); ?></p></div>
			<?php endif; ?>

			<table class="widefat striped" style="max-width:860px;margin:18px 0;">
				<tbody>
					<tr><th><?php esc_html_e( 'Reference Code', 'shiva-sadhana-core' ); ?></th><td><?php echo esc_html( $row['reference_code'] ); ?></td></tr>
					<tr><th><?php esc_html_e( 'Full Name', 'shiva-sadhana-core' ); ?></th><td><?php echo esc_html( $row['full_name'] ); ?></td></tr>
					<tr><th><?php esc_html_e( 'Phone', 'shiva-sadhana-core' ); ?></th><td><?php echo esc_html( $row['phone'] ); ?></td></tr>
					<tr><th><?php esc_html_e( 'Email', 'shiva-sadhana-core' ); ?></th><td><?php echo esc_html( $row['email'] ); ?></td></tr>
					<tr><th><?php esc_html_e( 'Submitted At', 'shiva-sadhana-core' ); ?></th><td><?php echo esc_html( $row['created_at'] ); ?></td></tr>
					<?php foreach ( $payload as $key => $val ) : ?>
						<tr>
							<th><?php echo esc_html( ucwords( str_replace( '_', ' ', $key ) ) ); ?></th>
							<td>
								<?php
								if ( 'selected_services' === $key && is_array( $val ) ) {
									foreach ( $val as $srv ) {
										echo '<div>' . esc_html( $srv['label'] ) . ( $srv['price'] > 0 ? ' — ₹' . esc_html( number_format_i18n( $srv['price'] ) ) : '' ) . '</div>';
									}
								} elseif ( is_array( $val ) ) {
									echo esc_html( implode( ', ', $val ) );
								} elseif ( 'calculated_total' === $key ) {
									echo '<strong>₹' . esc_html( number_format_i18n( (float) $val ) ) . '</strong>';
								} else {
									echo nl2br( esc_html( (string) $val ) );
								}
								?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="max-width:860px;background:#fff;border:1px solid #dcdcde;padding:20px;">
				<input type="hidden" name="action" value="ss_update_submission">
				<input type="hidden" name="submission_id" value="<?php echo esc_attr( (string) $row['id'] ); ?>">
				<input type="hidden" name="return_slug" value="<?php echo esc_attr( $return_slug ); ?>">
				<?php wp_nonce_field( 'ss_update_submission_' . $row['id'], 'ss_update_nonce' ); ?>

				<p>
					<label for="ss-admin-status"><strong><?php esc_html_e( 'Status', 'shiva-sadhana-core' ); ?></strong></label><br>
					<select id="ss-admin-status" name="status">
						<?php foreach ( array( 'new', 'contacted', 'confirmed', 'completed', 'cancelled' ) as $st ) : ?>
							<option value="<?php echo esc_attr( $st ); ?>" <?php selected( $row['status'], $st ); ?>><?php echo esc_html( ucfirst( $st ) ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
				<p>
					<label for="ss-admin-notes"><strong><?php esc_html_e( 'Internal Admin Notes', 'shiva-sadhana-core' ); ?></strong></label><br>
					<textarea id="ss-admin-notes" name="admin_notes" rows="4" class="large-text"><?php echo esc_textarea( (string) $row['admin_notes'] ); ?></textarea>
				</p>
				<?php submit_button( __( 'Update Submission', 'shiva-sadhana-core' ) ); ?>
			</form>
		</div>
		<?php
	}

	public static function handle_update_submission() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized access.', 'shiva-sadhana-core' ) );
		}
		$id    = isset( $_POST['submission_id'] ) ? absint( $_POST['submission_id'] ) : 0;
		$slug  = isset( $_POST['return_slug'] ) ? sanitize_key( wp_unslash( $_POST['return_slug'] ) ) : 'shiva-sadhana-dashboard';
		$nonce = isset( $_POST['ss_update_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['ss_update_nonce'] ) ) : '';

		if ( ! $id || ! wp_verify_nonce( $nonce, 'ss_update_submission_' . $id ) ) {
			wp_die( esc_html__( 'Invalid security token.', 'shiva-sadhana-core' ) );
		}

		$status = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : 'new';
		$notes  = isset( $_POST['admin_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['admin_notes'] ) ) : '';
		SS_Database::update_submission( $id, $status, $notes );

		wp_safe_redirect( admin_url( 'admin.php?page=' . $slug . '&view_id=' . $id . '&updated=1' ) );
		exit;
	}

	public static function handle_export_csv() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized access.', 'shiva-sadhana-core' ) );
		}
		$type  = isset( $_GET['submission_type'] ) ? sanitize_key( wp_unslash( $_GET['submission_type'] ) ) : '';
		$nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';
		if ( ! $type || ! wp_verify_nonce( $nonce, 'ss_export_csv_' . $type ) ) {
			wp_die( esc_html__( 'Invalid export nonce.', 'shiva-sadhana-core' ) );
		}

		$results = SS_Database::query_submissions(
			array(
				'submission_type' => $type,
				'per_page'        => 1000,
				'page'            => 1,
			)
		);

		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=shiva-sadhana-' . $type . '-' . gmdate( 'Y-m-d' ) . '.csv' );

		$output = fopen( 'php://output', 'w' );
		fputcsv( $output, array( 'Reference', 'Full Name', 'Phone', 'Email', 'Status', 'Calculated Total (INR)', 'Submitted At', 'Details JSON' ) );
		foreach ( $results['items'] as $row ) {
			fputcsv(
				$output,
				array(
					$row['reference_code'],
					$row['full_name'],
					$row['phone'],
					$row['email'],
					$row['status'],
					$row['calculated_total'],
					$row['created_at'],
					$row['payload'],
				)
			);
		}
		fclose( $output ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
		exit;
	}

	public static function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized access.', 'shiva-sadhana-core' ) );
		}
		$rates       = SS_Forms_Handler::get_shraddha_rates();
		$admin_email = get_option( 'ss_admin_notification_email', get_option( 'admin_email' ) );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Shiva Sadhana Settings & Configurable Rates', 'shiva-sadhana-core' ); ?></h1>

			<?php if ( ! empty( $_GET['saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'shiva-sadhana-core' ); ?></p></div>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="max-width:740px;background:#fff;border:1px solid #dcdcde;padding:22px;margin-top:16px;">
				<input type="hidden" name="action" value="ss_save_settings">
				<?php wp_nonce_field( 'ss_save_settings_action', 'ss_settings_nonce' ); ?>

				<h2><?php esc_html_e( 'Notification Settings', 'shiva-sadhana-core' ); ?></h2>
				<p>
					<label for="ss_admin_notification_email"><strong><?php esc_html_e( 'Admin Notification Email', 'shiva-sadhana-core' ); ?></strong></label><br>
					<input type="email" id="ss_admin_notification_email" name="ss_admin_notification_email" value="<?php echo esc_attr( $admin_email ); ?>" class="regular-text">
				</p>

				<hr>
				<h2><?php esc_html_e( 'Shraddha Kriya Service Rates (INR)', 'shiva-sadhana-core' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Known confirmed rates are pre-configured. Keep optional food arrangement pricing disabled until client confirms rates.', 'shiva-sadhana-core' ); ?></p>

				<table class="form-table">
					<tr>
						<th><label for="rate_asthi"><?php esc_html_e( 'Asthi Visarjan (₹)', 'shiva-sadhana-core' ); ?></label></th>
						<td><input type="number" step="1" min="0" id="rate_asthi" name="asthi_visarjan" value="<?php echo esc_attr( (string) $rates['asthi_visarjan'] ); ?>"></td>
					</tr>
					<tr>
						<th><label for="rate_bhojan"><?php esc_html_e( '5 Brahmin Bhojan (₹)', 'shiva-sadhana-core' ); ?></label></th>
						<td><input type="number" step="1" min="0" id="rate_bhojan" name="brahmin_bhojan_5" value="<?php echo esc_attr( (string) $rates['brahmin_bhojan_5'] ); ?>"></td>
					</tr>
					<tr>
						<th><label for="rate_gau"><?php esc_html_e( 'Gau Daan (₹)', 'shiva-sadhana-core' ); ?></label></th>
						<td><input type="number" step="1" min="0" id="rate_gau" name="gau_daan" value="<?php echo esc_attr( (string) $rates['gau_daan'] ); ?>"></td>
					</tr>
					<tr>
						<th><?php esc_html_e( 'Enable Food Arrangement Pricing in Calculator', 'shiva-sadhana-core' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="enable_food_pricing" value="1" <?php checked( ! empty( $rates['enable_food_pricing'] ) ); ?>>
								<?php esc_html_e( 'Only enable once client supplies confirmed food rates', 'shiva-sadhana-core' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th><label for="rate_food_trad"><?php esc_html_e( 'Traditional Brahmin Bhojan Rate (₹)', 'shiva-sadhana-core' ); ?></label></th>
						<td><input type="number" step="1" min="0" id="rate_food_trad" name="food_traditional" value="<?php echo esc_attr( (string) $rates['food_traditional'] ); ?>"></td>
					</tr>
					<tr>
						<th><label for="rate_food_fam"><?php esc_html_e( 'Family Bhojan Rate (₹)', 'shiva-sadhana-core' ); ?></label></th>
						<td><input type="number" step="1" min="0" id="rate_food_fam" name="food_family_only" value="<?php echo esc_attr( (string) $rates['food_family_only'] ); ?>"></td>
					</tr>
				</table>

				<?php submit_button( __( 'Save Settings', 'shiva-sadhana-core' ) ); ?>
			</form>
		</div>
		<?php
	}

	public static function handle_save_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized access.', 'shiva-sadhana-core' ) );
		}
		$nonce = isset( $_POST['ss_settings_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['ss_settings_nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'ss_save_settings_action' ) ) {
			wp_die( esc_html__( 'Invalid security token.', 'shiva-sadhana-core' ) );
		}

		$email = isset( $_POST['ss_admin_notification_email'] ) ? sanitize_email( wp_unslash( $_POST['ss_admin_notification_email'] ) ) : '';
		if ( is_email( $email ) ) {
			update_option( 'ss_admin_notification_email', $email );
		}

		update_option(
			'ss_shraddha_rates',
			array(
				'asthi_visarjan'      => isset( $_POST['asthi_visarjan'] ) ? absint( $_POST['asthi_visarjan'] ) : 1500,
				'brahmin_bhojan_5'    => isset( $_POST['brahmin_bhojan_5'] ) ? absint( $_POST['brahmin_bhojan_5'] ) : 4000,
				'gau_daan'            => isset( $_POST['gau_daan'] ) ? absint( $_POST['gau_daan'] ) : 1500,
				'enable_food_pricing' => ! empty( $_POST['enable_food_pricing'] ) ? 1 : 0,
				'food_traditional'    => isset( $_POST['food_traditional'] ) ? absint( $_POST['food_traditional'] ) : 0,
				'food_family_only'    => isset( $_POST['food_family_only'] ) ? absint( $_POST['food_family_only'] ) : 0,
			)
		);

		wp_safe_redirect( admin_url( 'admin.php?page=ss-settings&saved=1' ) );
		exit;
	}
}
