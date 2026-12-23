<?php
/**
 * Form Shortcodes for Shiva Sadhana Pages
 *
 * @package ShivaSadhanaCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SS_Shortcodes {

	public static function init() {
		add_shortcode( 'ss_product_enquiry_form', array( __CLASS__, 'render_product_enquiry_form' ) );
		add_shortcode( 'ss_travel_enquiry_form', array( __CLASS__, 'render_travel_enquiry_form' ) );
		add_shortcode( 'ss_shraddha_kriya_form', array( __CLASS__, 'render_shraddha_kriya_form' ) );
		add_shortcode( 'ss_accommodation_booking_form', array( __CLASS__, 'render_accommodation_booking_form' ) );
		add_shortcode( 'ss_sadhana_squad_form', array( __CLASS__, 'render_sadhana_squad_form' ) );
		add_shortcode( 'ss_retreat_enquiry_form', array( __CLASS__, 'render_retreat_enquiry_form' ) );
	}

	protected static function common_hidden_fields( $type ) {
		ob_start();
		?>
		<input type="hidden" name="submission_type" value="<?php echo esc_attr( $type ); ?>">
		<?php wp_nonce_field( 'ss_submit_form_action', 'ss_form_nonce' ); ?>
		<div class="ss-hp-field" aria-hidden="true">
			<label for="ss_hp_website_<?php echo esc_attr( $type ); ?>">Website</label>
			<input type="text" id="ss_hp_website_<?php echo esc_attr( $type ); ?>" name="ss_hp_website" value="" tabindex="-1" autocomplete="off">
		</div>
		<?php
		return ob_get_clean();
	}

	protected static function fallback_status_banner() {
		if ( empty( $_GET['ss_form_status'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return '';
		}
		$status = sanitize_key( wp_unslash( $_GET['ss_form_status'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( 'success' === $status ) {
			$ref = isset( $_GET['ss_form_ref'] ) ? sanitize_text_field( wp_unslash( $_GET['ss_form_ref'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return '<div class="ss-alert ss-alert-success" role="status">' . esc_html( sprintf( __( 'Request submitted successfully. Reference: %s', 'shiva-sadhana-core' ), $ref ) ) . '</div>';
		}
		$msg = isset( $_GET['ss_form_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['ss_form_msg'] ) ) : __( 'Submission error. Please verify your entries.', 'shiva-sadhana-core' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return '<div class="ss-alert ss-alert-error" role="alert">' . esc_html( $msg ) . '</div>';
	}

	/**
	 * 1. Product Booking / Enquiry Form
	 */
	public static function render_product_enquiry_form( $atts = array() ) {
		$atts = shortcode_atts( array( 'product_id' => 0 ), $atts );
		$selected_id = absint( $atts['product_id'] );

		$products = array();
		if ( function_exists( 'wc_get_products' ) ) {
			$products = wc_get_products( array( 'status' => 'publish', 'limit' => 20 ) );
		}

		ob_start();
		?>
		<div class="ss-form-card">
			<div class="ss-form-header">
				<h3><?php esc_html_e( 'Product Booking & Enquiry Form', 'shiva-sadhana-core' ); ?></h3>
				<p><?php esc_html_e( 'Have a question or wish to place an offline/bulk product booking enquiry? Submit your details below.', 'shiva-sadhana-core' ); ?></p>
			</div>
			<form class="ss-ajax-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php?action=ss_form_submit' ) ); ?>" novalidate>
				<?php echo self::common_hidden_fields( 'product_enquiry' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="ss-form-feedback"><?php echo self::fallback_status_banner(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>

				<div class="ss-form-grid">
					<div class="ss-field ss-field-full">
						<label for="ss-product-select"><?php esc_html_e( 'Select Product', 'shiva-sadhana-core' ); ?></label>
						<select id="ss-product-select" name="product_id">
							<option value="0"><?php esc_html_e( 'General Store Enquiry / Select Product', 'shiva-sadhana-core' ); ?></option>
							<?php foreach ( $products as $prod ) : ?>
								<option value="<?php echo esc_attr( (string) $prod->get_id() ); ?>" <?php selected( $selected_id, $prod->get_id() ); ?>>
									<?php echo esc_html( $prod->get_name() ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="ss-field">
						<label for="ss-prod-name"><?php esc_html_e( 'Full Name', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="text" id="ss-prod-name" name="full_name" required>
						<span class="ss-field-error"></span>
					</div>

					<div class="ss-field">
						<label for="ss-prod-phone"><?php esc_html_e( 'Phone Number', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="tel" id="ss-prod-phone" name="phone" required>
						<span class="ss-field-error"></span>
					</div>

					<div class="ss-field">
						<label for="ss-prod-email"><?php esc_html_e( 'Email', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="email" id="ss-prod-email" name="email" required>
						<span class="ss-field-error"></span>
					</div>

					<div class="ss-field">
						<label for="ss-prod-qty"><?php esc_html_e( 'Quantity', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="number" id="ss-prod-qty" name="quantity" min="1" value="1" required>
						<span class="ss-field-error"></span>
					</div>

					<div class="ss-field ss-field-full">
						<label for="ss-prod-address"><?php esc_html_e( 'Delivery Address', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<textarea id="ss-prod-address" name="delivery_address" rows="3" required></textarea>
						<span class="ss-field-error"></span>
					</div>

					<div class="ss-field ss-field-full">
						<label for="ss-prod-coupon"><?php esc_html_e( 'Coupon Code (Optional)', 'shiva-sadhana-core' ); ?></label>
						<input type="text" id="ss-prod-coupon" name="coupon_code" placeholder="e.g. SHIVA10">
						<span class="ss-field-error"></span>
					</div>
				</div>

				<div class="ss-form-submit-row">
					<button type="submit" class="ss-btn ss-btn-primary"><?php esc_html_e( 'Submit Product Enquiry', 'shiva-sadhana-core' ); ?></button>
				</div>
			</form>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * 2. Travel Enquiry Form
	 */
	public static function render_travel_enquiry_form() {
		$packages = get_posts(
			array(
				'post_type'   => 'ss_travel_package',
				'post_status' => 'publish',
				'numberposts' => 20,
				'orderby'     => 'menu_order',
				'order'       => 'ASC',
			)
		);

		ob_start();
		?>
		<div class="ss-form-card">
			<div class="ss-form-header">
				<h3><?php esc_html_e( 'Travel Enquiry Form', 'shiva-sadhana-core' ); ?></h3>
				<p><?php esc_html_e( 'Share your preferred sacred journey and travel preferences.', 'shiva-sadhana-core' ); ?></p>
			</div>
			<form class="ss-ajax-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php?action=ss_form_submit' ) ); ?>" novalidate>
				<?php echo self::common_hidden_fields( 'travel_enquiry' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="ss-form-feedback"><?php echo self::fallback_status_banner(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>

				<div class="ss-form-grid">
					<div class="ss-field ss-field-full">
						<label for="ss-travel-package-select"><?php esc_html_e( 'Package / Destination of Interest', 'shiva-sadhana-core' ); ?></label>
						<select id="ss-travel-package-select" name="package_name">
							<option value="Varanasi Sacred Journey"><?php esc_html_e( 'Varanasi Sacred Journey', 'shiva-sadhana-core' ); ?></option>
							<?php foreach ( $packages as $pkg ) : ?>
								<?php
								$country = get_post_meta( $pkg->ID, '_ss_travel_country', true ) ?: $pkg->post_title;
								?>
								<option value="<?php echo esc_attr( $country ); ?>"><?php echo esc_html( $country ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="ss-field">
						<label for="ss-travel-name"><?php esc_html_e( 'Full Name', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="text" id="ss-travel-name" name="full_name" required>
						<span class="ss-field-error"></span>
					</div>

					<div class="ss-field">
						<label for="ss-travel-phone"><?php esc_html_e( 'Phone Number', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="tel" id="ss-travel-phone" name="phone" required>
						<span class="ss-field-error"></span>
					</div>

					<div class="ss-field">
						<label for="ss-travel-email"><?php esc_html_e( 'Email Address', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="email" id="ss-travel-email" name="email" required>
						<span class="ss-field-error"></span>
					</div>

					<div class="ss-field">
						<label for="ss-travel-nationality"><?php esc_html_e( 'Nationality', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="text" id="ss-travel-nationality" name="nationality" required>
						<span class="ss-field-error"></span>
					</div>

					<div class="ss-field">
						<label for="ss-travel-dates"><?php esc_html_e( 'Travel Dates', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="text" id="ss-travel-dates" name="travel_dates" placeholder="e.g. Oct 12 – Oct 18, 2026" required>
						<span class="ss-field-error"></span>
					</div>

					<div class="ss-field">
						<label for="ss-travel-count"><?php esc_html_e( 'Number of Travelers', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="number" id="ss-travel-count" name="travelers_count" min="1" value="1" required>
						<span class="ss-field-error"></span>
					</div>

					<div class="ss-field ss-field-full">
						<label for="ss-travel-coupon"><?php esc_html_e( 'Coupon Code (Optional)', 'shiva-sadhana-core' ); ?></label>
						<input type="text" id="ss-travel-coupon" name="coupon_code" placeholder="Optional">
						<span class="ss-field-error"></span>
					</div>
				</div>

				<div class="ss-form-note">
					<?php esc_html_e( 'Dates are tentative; our team will contact you shortly.', 'shiva-sadhana-core' ); ?>
				</div>

				<div class="ss-form-submit-row">
					<button type="submit" class="ss-btn ss-btn-primary"><?php esc_html_e( 'Submit Travel Enquiry', 'shiva-sadhana-core' ); ?></button>
				</div>
			</form>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * 3. Shraddha Kriya Structured Booking Form (Sections A–G)
	 */
	public static function render_shraddha_kriya_form() {
		$rates = SS_Forms_Handler::get_shraddha_rates();
		$food_enabled = ! empty( $rates['enable_food_pricing'] );

		ob_start();
		?>
		<div class="ss-shraddha-layout">
			<div class="ss-form-card">
				<div class="ss-form-header">
					<h2><?php esc_html_e( 'Shraddha Kriya Booking Form', 'shiva-sadhana-core' ); ?></h2>
					<p><?php esc_html_e( 'Complete Sections A through F below. Your estimated total updates automatically in Section G.', 'shiva-sadhana-core' ); ?></p>
				</div>

				<form id="ss-shraddha-kriya-form" class="ss-ajax-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php?action=ss_form_submit' ) ); ?>" novalidate>
					<?php echo self::common_hidden_fields( 'shraddha_kriya' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<div class="ss-form-feedback"><?php echo self::fallback_status_banner(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>

					<!-- SECTION A – PERSONAL DETAILS -->
					<div class="ss-form-section">
						<h3 class="ss-form-section-title">
							<span class="ss-section-badge"><?php esc_html_e( 'Section A', 'shiva-sadhana-core' ); ?></span>
							<?php esc_html_e( 'Personal Details', 'shiva-sadhana-core' ); ?>
						</h3>
						<div class="ss-form-grid">
							<div class="ss-field">
								<label for="ss-sk-name"><?php esc_html_e( 'Full Name', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
								<input type="text" id="ss-sk-name" name="full_name" required>
								<span class="ss-field-error"></span>
							</div>
							<div class="ss-field">
								<label for="ss-sk-phone"><?php esc_html_e( 'Phone Number', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
								<input type="tel" id="ss-sk-phone" name="phone" required>
								<span class="ss-field-error"></span>
							</div>
							<div class="ss-field">
								<label for="ss-sk-email"><?php esc_html_e( 'Email Address', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
								<input type="email" id="ss-sk-email" name="email" required>
								<span class="ss-field-error"></span>
							</div>
							<div class="ss-field">
								<label for="ss-sk-city"><?php esc_html_e( 'City & State', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
								<input type="text" id="ss-sk-city" name="city_state" required>
								<span class="ss-field-error"></span>
							</div>
						</div>
					</div>

					<!-- SECTION B – DETAILS OF THE DECEASED -->
					<div class="ss-form-section">
						<h3 class="ss-form-section-title">
							<span class="ss-section-badge"><?php esc_html_e( 'Section B', 'shiva-sadhana-core' ); ?></span>
							<?php esc_html_e( 'Details of the Deceased', 'shiva-sadhana-core' ); ?>
						</h3>
						<div class="ss-form-grid">
							<div class="ss-field">
								<label for="ss-sk-deceased"><?php esc_html_e( 'Name of the Deceased', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
								<input type="text" id="ss-sk-deceased" name="deceased_name" required>
								<span class="ss-field-error"></span>
							</div>
							<div class="ss-field">
								<label for="ss-sk-relation"><?php esc_html_e( 'Relation with You', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
								<input type="text" id="ss-sk-relation" name="relation" required>
								<span class="ss-field-error"></span>
							</div>
							<div class="ss-field">
								<label for="ss-sk-gotra"><?php esc_html_e( 'Gotra (if known)', 'shiva-sadhana-core' ); ?></label>
								<input type="text" id="ss-sk-gotra" name="gotra">
							</div>
							<div class="ss-field">
								<label for="ss-sk-demise"><?php esc_html_e( 'Date of Demise', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
								<input type="date" id="ss-sk-demise" name="date_of_demise" required>
								<span class="ss-field-error"></span>
							</div>
							<div class="ss-field ss-field-full">
								<label for="ss-sk-tithi"><?php esc_html_e( 'Tithi / Nakshatra (if known)', 'shiva-sadhana-core' ); ?></label>
								<input type="text" id="ss-sk-tithi" name="tithi_nakshatra">
							</div>
						</div>
					</div>

					<!-- SECTION C – SHRADDHA KRIYA SERVICES -->
					<div class="ss-form-section">
						<h3 class="ss-form-section-title">
							<span class="ss-section-badge"><?php esc_html_e( 'Section C', 'shiva-sadhana-core' ); ?></span>
							<?php esc_html_e( 'Shraddha Kriya Services', 'shiva-sadhana-core' ); ?>
						</h3>
						<div class="ss-choice-stack">
							<label class="ss-choice-item">
								<span class="ss-choice-left">
									<input type="checkbox" name="services[]" value="asthi_visarjan" data-label="Asthi Visarjan" data-price="<?php echo esc_attr( (string) $rates['asthi_visarjan'] ); ?>" data-has-price="1">
									<span><?php esc_html_e( 'Asthi Visarjan', 'shiva-sadhana-core' ); ?></span>
								</span>
								<span class="ss-choice-price">₹<?php echo esc_html( number_format_i18n( (float) $rates['asthi_visarjan'] ) ); ?></span>
							</label>

							<label class="ss-choice-item">
								<span class="ss-choice-left">
									<input type="checkbox" name="services[]" value="brahmin_bhojan_5" data-label="5 Brahmin Bhojan" data-price="<?php echo esc_attr( (string) $rates['brahmin_bhojan_5'] ); ?>" data-has-price="1">
									<span><?php esc_html_e( '5 Brahmin Bhojan', 'shiva-sadhana-core' ); ?></span>
								</span>
								<span class="ss-choice-price">₹<?php echo esc_html( number_format_i18n( (float) $rates['brahmin_bhojan_5'] ) ); ?></span>
							</label>

							<label class="ss-choice-item">
								<span class="ss-choice-left">
									<input type="checkbox" name="services[]" value="gau_daan" data-label="Gau Daan" data-price="<?php echo esc_attr( (string) $rates['gau_daan'] ); ?>" data-has-price="1">
									<span><?php esc_html_e( 'Gau Daan', 'shiva-sadhana-core' ); ?></span>
								</span>
								<span class="ss-choice-price">₹<?php echo esc_html( number_format_i18n( (float) $rates['gau_daan'] ) ); ?></span>
							</label>

							<label class="ss-choice-item">
								<span class="ss-choice-left">
									<input type="checkbox" name="services[]" value="other" data-label="Other Service" data-price="0" data-has-price="0">
									<span><?php esc_html_e( 'Other – Please specify', 'shiva-sadhana-core' ); ?></span>
								</span>
								<span class="ss-choice-price"><?php esc_html_e( 'On enquiry', 'shiva-sadhana-core' ); ?></span>
							</label>
						</div>

						<div id="ss-other-service-wrap" class="ss-field ss-other-specify-wrap">
							<label for="ss-sk-other-detail"><?php esc_html_e( 'Please specify other Shraddha Kriya service', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
							<input type="text" id="ss-sk-other-detail" name="other_service_detail" placeholder="<?php esc_attr_e( 'e.g. Pind Daan or custom ritual details', 'shiva-sadhana-core' ); ?>">
							<span class="ss-field-error"></span>
						</div>
					</div>

					<!-- SECTION D – PREFERRED DATE -->
					<div class="ss-form-section">
						<h3 class="ss-form-section-title">
							<span class="ss-section-badge"><?php esc_html_e( 'Section D', 'shiva-sadhana-core' ); ?></span>
							<?php esc_html_e( 'Preferred Date', 'shiva-sadhana-core' ); ?>
						</h3>
						<div class="ss-field">
							<label for="ss-sk-pref-date"><?php esc_html_e( 'Preferred Date for Kriya', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
							<input type="date" id="ss-sk-pref-date" name="preferred_date" required>
							<span class="ss-field-error"></span>
						</div>
					</div>

					<!-- SECTION E – FOOD ARRANGEMENT -->
					<div class="ss-form-section">
						<h3 class="ss-form-section-title">
							<span class="ss-section-badge"><?php esc_html_e( 'Section E', 'shiva-sadhana-core' ); ?></span>
							<?php esc_html_e( 'Food Arrangement', 'shiva-sadhana-core' ); ?>
						</h3>
						<div class="ss-choice-stack">
							<label class="ss-choice-item">
								<span class="ss-choice-left">
									<input type="radio" name="food_arrangement" value="yes_traditional_bhojan" data-label="Traditional Brahmin Bhojan" data-price="<?php echo esc_attr( $food_enabled ? (string) $rates['food_traditional'] : '0' ); ?>">
									<span><?php esc_html_e( 'Yes – Traditional Brahmin Bhojan', 'shiva-sadhana-core' ); ?></span>
								</span>
								<span class="ss-choice-price">
									<?php echo $food_enabled && (float) $rates['food_traditional'] > 0 ? '₹' . esc_html( number_format_i18n( (float) $rates['food_traditional'] ) ) : esc_html__( 'Rate pending confirmation', 'shiva-sadhana-core' ); ?>
								</span>
							</label>
							<label class="ss-choice-item">
								<span class="ss-choice-left">
									<input type="radio" name="food_arrangement" value="no" data-label="No" data-price="0" checked>
									<span><?php esc_html_e( 'No', 'shiva-sadhana-core' ); ?></span>
								</span>
							</label>
							<label class="ss-choice-item">
								<span class="ss-choice-left">
									<input type="radio" name="food_arrangement" value="family_only" data-label="Only Bhojan for family attending" data-price="<?php echo esc_attr( $food_enabled ? (string) $rates['food_family_only'] : '0' ); ?>">
									<span><?php esc_html_e( 'Only Bhojan for family attending', 'shiva-sadhana-core' ); ?></span>
								</span>
								<span class="ss-choice-price">
									<?php echo $food_enabled && (float) $rates['food_family_only'] > 0 ? '₹' . esc_html( number_format_i18n( (float) $rates['food_family_only'] ) ) : esc_html__( 'Rate pending confirmation', 'shiva-sadhana-core' ); ?>
								</span>
							</label>
						</div>
					</div>

					<!-- SECTION F – ADDITIONAL REQUESTS -->
					<div class="ss-form-section">
						<h3 class="ss-form-section-title">
							<span class="ss-section-badge"><?php esc_html_e( 'Section F', 'shiva-sadhana-core' ); ?></span>
							<?php esc_html_e( 'Additional Requests', 'shiva-sadhana-core' ); ?>
						</h3>
						<div class="ss-field">
							<label for="ss-sk-notes"><?php esc_html_e( 'Additional Notes / Requests', 'shiva-sadhana-core' ); ?></label>
							<textarea id="ss-sk-notes" name="additional_notes" rows="4" placeholder="<?php esc_attr_e( 'Any specific instructions, pandit language preference, or travel/accommodation requests...', 'shiva-sadhana-core' ); ?>"></textarea>
						</div>
					</div>

					<div class="ss-form-submit-row">
						<button type="submit" class="ss-btn ss-btn-primary"><?php esc_html_e( 'Book Now', 'shiva-sadhana-core' ); ?></button>
					</div>
				</form>
			</div>

			<!-- SECTION G – AUTOMATIC PRICE CALCULATION -->
			<aside class="ss-calc-summary" aria-label="<?php esc_attr_e( 'Section G – Automatic Price Calculation', 'shiva-sadhana-core' ); ?>">
				<span class="ss-section-badge"><?php esc_html_e( 'Section G', 'shiva-sadhana-core' ); ?></span>
				<h3 class="ss-calc-title" style="margin-top:10px;"><?php esc_html_e( 'Price Calculation Summary', 'shiva-sadhana-core' ); ?></h3>
				<p class="ss-calc-subtitle"><?php esc_html_e( 'Selected services & transparent ritual pricing', 'shiva-sadhana-core' ); ?></p>

				<ul id="ss-calc-items" class="ss-calc-items">
					<li class="ss-calc-empty"><?php esc_html_e( 'Select services in Section C to view your estimated total.', 'shiva-sadhana-core' ); ?></li>
				</ul>

				<div class="ss-calc-total-row">
					<span class="ss-calc-total-label"><?php esc_html_e( 'Total Selected Services', 'shiva-sadhana-core' ); ?></span>
					<span id="ss-calc-total" class="ss-calc-total-value">₹0</span>
				</div>

				<div class="ss-calc-disclaimer">
					<?php esc_html_e( 'Pricing for optional food arrangements, Pind Daan, accommodation, or custom requests is confirmed by our team prior to final scheduling.', 'shiva-sadhana-core' ); ?>
				</div>
			</aside>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * 4. Accommodation Hotel Booking Form
	 */
	public static function render_accommodation_booking_form() {
		$rooms = get_posts(
			array(
				'post_type'   => 'ss_room_category',
				'post_status' => 'publish',
				'numberposts' => 10,
				'orderby'     => 'menu_order',
				'order'       => 'ASC',
			)
		);

		ob_start();
		?>
		<div class="ss-form-card">
			<div class="ss-form-header">
				<h3><?php esc_html_e( 'Shiva Sadhana Guest House — Booking Form', 'shiva-sadhana-core' ); ?></h3>
				<p><?php esc_html_e( 'Request your stay dates and room preference. Our hospitality team will confirm availability.', 'shiva-sadhana-core' ); ?></p>
			</div>
			<form class="ss-ajax-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php?action=ss_form_submit' ) ); ?>" novalidate>
				<?php echo self::common_hidden_fields( 'accommodation' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="ss-form-feedback"><?php echo self::fallback_status_banner(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>

				<div class="ss-form-grid">
					<div class="ss-field ss-field-full">
						<label for="ss-room-select"><?php esc_html_e( 'Preferred Room Category', 'shiva-sadhana-core' ); ?></label>
						<select id="ss-room-select" name="room_category">
							<?php if ( ! empty( $rooms ) ) : ?>
								<?php foreach ( $rooms as $room ) : ?>
									<option value="<?php echo esc_attr( $room->post_title ); ?>"><?php echo esc_html( $room->post_title ); ?></option>
								<?php endforeach; ?>
							<?php else : ?>
								<option value="Room Category 1"><?php esc_html_e( 'Room Category 1', 'shiva-sadhana-core' ); ?></option>
								<option value="Room Category 2"><?php esc_html_e( 'Room Category 2', 'shiva-sadhana-core' ); ?></option>
								<option value="Room Category 3"><?php esc_html_e( 'Room Category 3', 'shiva-sadhana-core' ); ?></option>
								<option value="Room Category 4"><?php esc_html_e( 'Room Category 4', 'shiva-sadhana-core' ); ?></option>
							<?php endif; ?>
						</select>
					</div>

					<div class="ss-field">
						<label for="ss-acc-name"><?php esc_html_e( 'Full Name', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="text" id="ss-acc-name" name="full_name" required>
						<span class="ss-field-error"></span>
					</div>

					<div class="ss-field">
						<label for="ss-acc-phone"><?php esc_html_e( 'Phone Number', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="tel" id="ss-acc-phone" name="phone" required>
						<span class="ss-field-error"></span>
					</div>

					<div class="ss-field ss-field-full">
						<label for="ss-acc-email"><?php esc_html_e( 'Email', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="email" id="ss-acc-email" name="email" required>
						<span class="ss-field-error"></span>
					</div>

					<div class="ss-field">
						<label for="ss-acc-checkin"><?php esc_html_e( 'Check-in Date', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="date" id="ss-acc-checkin" name="check_in_date" required>
						<span class="ss-field-error"></span>
					</div>

					<div class="ss-field">
						<label for="ss-acc-checkout"><?php esc_html_e( 'Check-out Date', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="date" id="ss-acc-checkout" name="check_out_date" required>
						<span class="ss-field-error"></span>
					</div>

					<div class="ss-field">
						<label for="ss-acc-adults"><?php esc_html_e( 'Number of Adults', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="number" id="ss-acc-adults" name="adults_count" min="1" value="1" required>
						<span class="ss-field-error"></span>
					</div>

					<div class="ss-field">
						<label for="ss-acc-children"><?php esc_html_e( 'Number of Children', 'shiva-sadhana-core' ); ?></label>
						<input type="number" id="ss-acc-children" name="children_count" min="0" value="0">
						<span class="ss-field-error"></span>
					</div>

					<div class="ss-field ss-field-full">
						<label class="ss-choice-item">
							<span class="ss-choice-left">
								<input type="checkbox" name="food_preference" value="1">
								<span><?php esc_html_e( 'Food Preference — Request Satvik / Guest House Meals', 'shiva-sadhana-core' ); ?></span>
							</span>
						</label>
					</div>

					<div class="ss-field ss-field-full">
						<label for="ss-acc-requests"><?php esc_html_e( 'Special Requests', 'shiva-sadhana-core' ); ?></label>
						<textarea id="ss-acc-requests" name="special_requests" rows="3"></textarea>
					</div>
				</div>

				<div class="ss-form-submit-row">
					<button type="submit" class="ss-btn ss-btn-primary"><?php esc_html_e( 'Book Now', 'shiva-sadhana-core' ); ?></button>
				</div>
			</form>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * 5. Sadhana Squad Influencer Contact Form
	 */
	public static function render_sadhana_squad_form() {
		$categories = array(
			'Travel',
			'Spirituality',
			'Food & Lifestyle',
			'Health & Wellness',
			'Fashion',
			'Other',
		);

		ob_start();
		?>
		<div class="ss-form-card">
			<div class="ss-form-header">
				<h3><?php esc_html_e( 'Influencer & Creator Application', 'shiva-sadhana-core' ); ?></h3>
				<p><?php esc_html_e( 'Collaborate with Shiva Sadhana to share authentic spiritual journeys and mindful living.', 'shiva-sadhana-core' ); ?></p>
			</div>

			<form class="ss-ajax-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php?action=ss_form_submit' ) ); ?>" novalidate>
				<?php echo self::common_hidden_fields( 'sadhana_squad' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="ss-form-feedback"><?php echo self::fallback_status_banner(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>

				<div class="ss-form-section">
					<h4 class="ss-form-section-title"><?php esc_html_e( 'Personal Details', 'shiva-sadhana-core' ); ?></h4>
					<div class="ss-form-grid">
						<div class="ss-field">
							<label for="ss-sq-name"><?php esc_html_e( 'Full Name', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
							<input type="text" id="ss-sq-name" name="full_name" required>
							<span class="ss-field-error"></span>
						</div>
						<div class="ss-field">
							<label for="ss-sq-phone"><?php esc_html_e( 'Phone Number', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
							<input type="tel" id="ss-sq-phone" name="phone" required>
							<span class="ss-field-error"></span>
						</div>
						<div class="ss-field">
							<label for="ss-sq-email"><?php esc_html_e( 'Email', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
							<input type="email" id="ss-sq-email" name="email" required>
							<span class="ss-field-error"></span>
						</div>
						<div class="ss-field">
							<label for="ss-sq-city"><?php esc_html_e( 'City & Country', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
							<input type="text" id="ss-sq-city" name="city_country" required>
							<span class="ss-field-error"></span>
						</div>
					</div>
				</div>

				<div class="ss-form-section">
					<h4 class="ss-form-section-title"><?php esc_html_e( 'Social Media Profiles', 'shiva-sadhana-core' ); ?></h4>
					<div class="ss-form-grid">
						<div class="ss-field">
							<label for="ss-sq-ig"><?php esc_html_e( 'Instagram Handle', 'shiva-sadhana-core' ); ?></label>
							<input type="text" id="ss-sq-ig" name="instagram_handle" placeholder="@yourhandle">
						</div>
						<div class="ss-field">
							<label for="ss-sq-yt"><?php esc_html_e( 'YouTube Channel Link', 'shiva-sadhana-core' ); ?></label>
							<input type="url" id="ss-sq-yt" name="youtube_url" placeholder="https://youtube.com/@...">
						</div>
						<div class="ss-field ss-field-full">
							<label for="ss-sq-other"><?php esc_html_e( 'Other Platforms', 'shiva-sadhana-core' ); ?></label>
							<input type="text" id="ss-sq-other" name="other_platforms" placeholder="Blog, Podcast, LinkedIn, etc.">
						</div>
					</div>
				</div>

				<div class="ss-form-section">
					<h4 class="ss-form-section-title"><?php esc_html_e( 'Category of Content', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></h4>
					<div class="ss-choice-grid">
						<?php foreach ( $categories as $cat ) : ?>
							<label class="ss-choice-item">
								<span class="ss-choice-left">
									<input type="checkbox" name="content_categories[]" value="<?php echo esc_attr( $cat ); ?>">
									<span><?php echo esc_html( $cat ); ?></span>
								</span>
							</label>
						<?php endforeach; ?>
					</div>
					<span id="ss-squad-cat-error" class="ss-field-error"></span>
				</div>

				<div class="ss-form-section">
					<h4 class="ss-form-section-title"><?php esc_html_e( 'Additional Message', 'shiva-sadhana-core' ); ?></h4>
					<div class="ss-field">
						<label for="ss-sq-msg"><?php esc_html_e( 'Additional Message / Notes', 'shiva-sadhana-core' ); ?></label>
						<textarea id="ss-sq-msg" name="additional_message" rows="4"></textarea>
					</div>
				</div>

				<div class="ss-form-submit-row">
					<button type="submit" class="ss-btn ss-btn-primary"><?php esc_html_e( 'Join the Sadhana Squad', 'shiva-sadhana-core' ); ?></button>
				</div>
			</form>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * 6. Meditation Retreat Centre Enquiry Form
	 */
	public static function render_retreat_enquiry_form() {
		ob_start();
		?>
		<div class="ss-form-card">
			<div class="ss-form-header">
				<h3><?php esc_html_e( 'Meditation Retreat Enquiry', 'shiva-sadhana-core' ); ?></h3>
				<p><?php esc_html_e( 'Connect with our retreat coordinators to receive upcoming retreat dates and details.', 'shiva-sadhana-core' ); ?></p>
			</div>
			<form class="ss-ajax-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php?action=ss_form_submit' ) ); ?>" novalidate>
				<?php echo self::common_hidden_fields( 'retreat_enquiry' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="ss-form-feedback"><?php echo self::fallback_status_banner(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>

				<div class="ss-form-grid">
					<div class="ss-field">
						<label for="ss-ret-name"><?php esc_html_e( 'Full Name', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="text" id="ss-ret-name" name="full_name" required>
						<span class="ss-field-error"></span>
					</div>
					<div class="ss-field">
						<label for="ss-ret-phone"><?php esc_html_e( 'Phone Number', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="tel" id="ss-ret-phone" name="phone" required>
						<span class="ss-field-error"></span>
					</div>
					<div class="ss-field">
						<label for="ss-ret-email"><?php esc_html_e( 'Email Address', 'shiva-sadhana-core' ); ?> <span class="ss-req">*</span></label>
						<input type="email" id="ss-ret-email" name="email" required>
						<span class="ss-field-error"></span>
					</div>
					<div class="ss-field">
						<label for="ss-ret-dates"><?php esc_html_e( 'Preferred Month / Dates', 'shiva-sadhana-core' ); ?></label>
						<input type="text" id="ss-ret-dates" name="preferred_dates">
					</div>
					<div class="ss-field ss-field-full">
						<label for="ss-ret-notes"><?php esc_html_e( 'Questions or Retreat Preferences', 'shiva-sadhana-core' ); ?></label>
						<textarea id="ss-ret-notes" name="retreat_notes" rows="3"></textarea>
					</div>
				</div>

				<div class="ss-form-submit-row">
					<button type="submit" class="ss-btn ss-btn-primary"><?php esc_html_e( 'Request Retreat Information', 'shiva-sadhana-core' ); ?></button>
				</div>
			</form>
		</div>
		<?php
		return ob_get_clean();
	}
}
