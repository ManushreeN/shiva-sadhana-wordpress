<?php
/**
 * Secure Form Processing, Validation, Rate Limiting, Price Calculation & Email Notifications
 *
 * @package ShivaSadhanaCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SS_Forms_Handler {

	public static function init() {
		add_action( 'wp_ajax_ss_handle_form_submission', array( __CLASS__, 'handle_ajax' ) );
		add_action( 'wp_ajax_nopriv_ss_handle_form_submission', array( __CLASS__, 'handle_ajax' ) );
		add_action( 'admin_post_ss_form_submit', array( __CLASS__, 'handle_post_fallback' ) );
		add_action( 'admin_post_nopriv_ss_form_submit', array( __CLASS__, 'handle_post_fallback' ) );
	}

	/**
	 * Return Shraddha Kriya service rates from WordPress options.
	 * Only client-confirmed prices are active by default; others remain configurable and 0 until supplied.
	 *
	 * @return array
	 */
	public static function get_shraddha_rates() {
		$defaults = array(
			'asthi_visarjan'      => 1500,
			'brahmin_bhojan_5'    => 4000,
			'gau_daan'            => 1500,
			'food_traditional'    => 0,
			'food_family_only'    => 0,
			'enable_food_pricing' => 0,
		);
		$saved = get_option( 'ss_shraddha_rates', array() );
		return wp_parse_args( is_array( $saved ) ? $saved : array(), $defaults );
	}

	/**
	 * Handle AJAX submission.
	 */
	public static function handle_ajax() {
		$result = self::process_request( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified inside process_request.
		if ( is_wp_error( $result ) ) {
			wp_send_json_error(
				array(
					'message' => $result->get_error_message(),
					'fields'  => $result->get_error_data(),
				),
				400
			);
		}
		wp_send_json_success( $result );
	}

	/**
	 * Handle non-AJAX POST fallback cleanly with redirect query flag.
	 */
	public static function handle_post_fallback() {
		$result   = self::process_request( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified inside process_request.
		$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/' );

		if ( is_wp_error( $result ) ) {
			$redirect = add_query_arg(
				array(
					'ss_form_status' => 'error',
					'ss_form_msg'    => rawurlencode( $result->get_error_message() ),
				),
				$redirect
			);
		} else {
			$redirect = add_query_arg(
				array(
					'ss_form_status' => 'success',
					'ss_form_ref'    => rawurlencode( $result['reference_code'] ),
				),
				$redirect
			);
		}

		wp_safe_redirect( $redirect );
		exit;
	}

	/**
	 * Validate, sanitize, store, and notify for all Shiva Sadhana forms.
	 *
	 * @param array $raw Raw POST array.
	 * @return array|WP_Error
	 */
	protected static function process_request( array $raw ) {
		// 1. Nonce verification
		$nonce = isset( $raw['ss_form_nonce'] ) ? sanitize_text_field( wp_unslash( $raw['ss_form_nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'ss_submit_form_action' ) ) {
			return new WP_Error( 'invalid_nonce', __( 'Security verification failed. Please refresh the page and try again.', 'shiva-sadhana-core' ) );
		}

		// 2. Honeypot spam protection
		$hp = isset( $raw['ss_hp_website'] ) ? trim( (string) wp_unslash( $raw['ss_hp_website'] ) ) : '';
		if ( '' !== $hp ) {
			return new WP_Error( 'spam_detected', __( 'Unable to process submission.', 'shiva-sadhana-core' ) );
		}

		// 3. Rate limiting per hashed IP
		$ip_raw  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		$ip_hash = hash( 'sha256', $ip_raw . wp_salt( 'nonce' ) );
		$rate_key = 'ss_rate_' . substr( $ip_hash, 0, 20 );
		$attempts = (int) get_transient( $rate_key );
		if ( $attempts >= 12 ) {
			return new WP_Error( 'rate_limited', __( 'Too many submissions in a short time. Please wait a few minutes and try again.', 'shiva-sadhana-core' ) );
		}
		set_transient( $rate_key, $attempts + 1, 10 * MINUTE_IN_SECONDS );

		// 4. Identify form type
		$form_type = isset( $raw['submission_type'] ) ? sanitize_key( wp_unslash( $raw['submission_type'] ) ) : '';
		$allowed_types = array( 'product_enquiry', 'travel_enquiry', 'shraddha_kriya', 'accommodation', 'sadhana_squad', 'retreat_enquiry' );
		if ( ! in_array( $form_type, $allowed_types, true ) ) {
			return new WP_Error( 'invalid_form', __( 'Unknown form type.', 'shiva-sadhana-core' ) );
		}

		// Common personal fields validation
		$errors    = array();
		$full_name = self::get_text( $raw, 'full_name' );
		$phone     = self::get_text( $raw, 'phone' );
		$email     = isset( $raw['email'] ) ? sanitize_email( wp_unslash( $raw['email'] ) ) : '';

		if ( '' === $full_name ) {
			$errors['full_name'] = __( 'Full Name is required.', 'shiva-sadhana-core' );
		}
		if ( '' === $phone || ! self::is_valid_phone( $phone ) ) {
			$errors['phone'] = __( 'Please provide a valid phone number.', 'shiva-sadhana-core' );
		}
		if ( '' === $email || ! is_email( $email ) ) {
			$errors['email'] = __( 'Please provide a valid email address.', 'shiva-sadhana-core' );
		}

		$payload          = array();
		$calculated_total = 0.00;

		switch ( $form_type ) {
			case 'product_enquiry':
				$product_id       = isset( $raw['product_id'] ) ? absint( $raw['product_id'] ) : 0;
				$product_name     = $product_id && function_exists( 'wc_get_product' ) && wc_get_product( $product_id )
					? wc_get_product( $product_id )->get_name()
					: self::get_text( $raw, 'product_name_fallback' );
				$delivery_address = self::get_textarea( $raw, 'delivery_address' );
				$quantity         = isset( $raw['quantity'] ) ? absint( $raw['quantity'] ) : 0;
				$coupon_code      = strtoupper( self::get_text( $raw, 'coupon_code' ) );

				if ( '' === $delivery_address ) {
					$errors['delivery_address'] = __( 'Delivery Address is required.', 'shiva-sadhana-core' );
				}
				if ( $quantity < 1 ) {
					$errors['quantity'] = __( 'Quantity must be at least 1.', 'shiva-sadhana-core' );
				}

				$payload = array(
					'product_id'       => $product_id,
					'product_name'     => $product_name ?: __( 'General Store Product', 'shiva-sadhana-core' ),
					'delivery_address' => $delivery_address,
					'quantity'         => $quantity,
					'coupon_code'      => $coupon_code,
				);
				break;

			case 'travel_enquiry':
				$package_name    = self::get_text( $raw, 'package_name' );
				$nationality     = self::get_text( $raw, 'nationality' );
				$travel_dates    = self::get_text( $raw, 'travel_dates' );
				$travelers_count = isset( $raw['travelers_count'] ) ? absint( $raw['travelers_count'] ) : 0;
				$coupon_code     = strtoupper( self::get_text( $raw, 'coupon_code' ) );

				if ( '' === $nationality ) {
					$errors['nationality'] = __( 'Nationality is required.', 'shiva-sadhana-core' );
				}
				if ( '' === $travel_dates ) {
					$errors['travel_dates'] = __( 'Tentative travel dates are required.', 'shiva-sadhana-core' );
				}
				if ( $travelers_count < 1 ) {
					$errors['travelers_count'] = __( 'Number of travelers must be at least 1.', 'shiva-sadhana-core' );
				}

				$payload = array(
					'package_name'    => $package_name ?: __( 'General Travel Enquiry', 'shiva-sadhana-core' ),
					'nationality'     => $nationality,
					'travel_dates'    => $travel_dates,
					'travelers_count' => $travelers_count,
					'coupon_code'     => $coupon_code,
				);
				break;

			case 'shraddha_kriya':
				$city_state      = self::get_text( $raw, 'city_state' );
				$deceased_name   = self::get_text( $raw, 'deceased_name' );
				$relation        = self::get_text( $raw, 'relation' );
				$gotra           = self::get_text( $raw, 'gotra' );
				$date_of_demise  = self::get_text( $raw, 'date_of_demise' );
				$tithi_nakshatra = self::get_text( $raw, 'tithi_nakshatra' );
				$preferred_date  = self::get_text( $raw, 'preferred_date' );
				$food_choice     = isset( $raw['food_arrangement'] ) ? sanitize_key( wp_unslash( $raw['food_arrangement'] ) ) : 'no';
				$other_detail    = self::get_text( $raw, 'other_service_detail' );
				$additional_notes = self::get_textarea( $raw, 'additional_notes' );

				$raw_services = isset( $raw['services'] ) && is_array( $raw['services'] ) ? array_map( 'sanitize_key', wp_unslash( $raw['services'] ) ) : array();

				if ( '' === $city_state ) {
					$errors['city_state'] = __( 'City & State is required.', 'shiva-sadhana-core' );
				}
				if ( '' === $deceased_name ) {
					$errors['deceased_name'] = __( 'Name of the Deceased is required.', 'shiva-sadhana-core' );
				}
				if ( '' === $relation ) {
					$errors['relation'] = __( 'Relation with you is required.', 'shiva-sadhana-core' );
				}
				if ( '' === $date_of_demise ) {
					$errors['date_of_demise'] = __( 'Date of Demise is required.', 'shiva-sadhana-core' );
				}
				if ( '' === $preferred_date ) {
					$errors['preferred_date'] = __( 'Preferred Date for Kriya is required.', 'shiva-sadhana-core' );
				}
				if ( empty( $raw_services ) ) {
					$errors['services[]'] = __( 'Please select at least one Shraddha Kriya service.', 'shiva-sadhana-core' );
				}
				if ( in_array( 'other', $raw_services, true ) && '' === $other_detail ) {
					$errors['other_service_detail'] = __( 'Please specify the other service requested.', 'shiva-sadhana-core' );
				}

				$rates = self::get_shraddha_rates();
				$service_catalog = array(
					'asthi_visarjan'   => array( 'label' => 'Asthi Visarjan', 'price' => (float) $rates['asthi_visarjan'] ),
					'brahmin_bhojan_5' => array( 'label' => '5 Brahmin Bhojan', 'price' => (float) $rates['brahmin_bhojan_5'] ),
					'gau_daan'         => array( 'label' => 'Gau Daan', 'price' => (float) $rates['gau_daan'] ),
					'other'            => array( 'label' => 'Other: ' . $other_detail, 'price' => 0.0 ),
				);

				$selected_breakdown = array();
				foreach ( $raw_services as $srv_key ) {
					if ( isset( $service_catalog[ $srv_key ] ) ) {
						$srv_price            = $service_catalog[ $srv_key ]['price'];
						$calculated_total    += $srv_price;
						$selected_breakdown[] = array(
							'key'   => $srv_key,
							'label' => $service_catalog[ $srv_key ]['label'],
							'price' => $srv_price,
						);
					}
				}

				if ( empty( $selected_breakdown ) ) {
					$errors['services[]'] = __( 'Please select at least one valid Shraddha Kriya service.', 'shiva-sadhana-core' );
				}

				$food_labels = array(
					'yes_traditional_bhojan' => 'Yes – Traditional Brahmin Bhojan',
					'no'                     => 'No',
					'family_only'            => 'Only Bhojan for family attending',
				);
				$food_label = isset( $food_labels[ $food_choice ] ) ? $food_labels[ $food_choice ] : 'No';

				if ( ! empty( $rates['enable_food_pricing'] ) ) {
					if ( 'yes_traditional_bhojan' === $food_choice && (float) $rates['food_traditional'] > 0 ) {
						$calculated_total += (float) $rates['food_traditional'];
					} elseif ( 'family_only' === $food_choice && (float) $rates['food_family_only'] > 0 ) {
						$calculated_total += (float) $rates['food_family_only'];
					}
				}

				$payload = array(
					'city_state'         => $city_state,
					'deceased_name'      => $deceased_name,
					'relation'           => $relation,
					'gotra'              => $gotra,
					'date_of_demise'     => $date_of_demise,
					'tithi_nakshatra'    => $tithi_nakshatra,
					'selected_services'  => $selected_breakdown,
					'other_service'      => $other_detail,
					'preferred_date'     => $preferred_date,
					'food_arrangement'   => $food_label,
					'additional_notes'   => $additional_notes,
					'calculated_total'   => $calculated_total,
				);
				break;

			case 'accommodation':
				$room_category    = self::get_text( $raw, 'room_category' );
				$check_in_date    = self::get_text( $raw, 'check_in_date' );
				$check_out_date   = self::get_text( $raw, 'check_out_date' );
				$adults_count     = isset( $raw['adults_count'] ) ? absint( $raw['adults_count'] ) : 0;
				$children_count   = isset( $raw['children_count'] ) ? absint( $raw['children_count'] ) : 0;
				$food_preference  = ! empty( $raw['food_preference'] ) ? 'Yes – Satvik Food Requested' : 'No';
				$special_requests = self::get_textarea( $raw, 'special_requests' );

				if ( ! self::is_valid_date( $check_in_date ) ) {
					$errors['check_in_date'] = __( 'Please select a valid check-in date.', 'shiva-sadhana-core' );
				}
				if ( ! self::is_valid_date( $check_out_date ) ) {
					$errors['check_out_date'] = __( 'Please select a valid check-out date.', 'shiva-sadhana-core' );
				}
				if ( empty( $errors['check_in_date'] ) && empty( $errors['check_out_date'] ) && strtotime( $check_out_date ) <= strtotime( $check_in_date ) ) {
					$errors['check_out_date'] = __( 'Check-out date must be after check-in date.', 'shiva-sadhana-core' );
				}
				if ( $adults_count < 1 ) {
					$errors['adults_count'] = __( 'At least 1 adult is required.', 'shiva-sadhana-core' );
				}

				$payload = array(
					'room_category'    => $room_category ?: __( 'Any Available Room Category', 'shiva-sadhana-core' ),
					'check_in_date'    => $check_in_date,
					'check_out_date'   => $check_out_date,
					'adults_count'     => $adults_count,
					'children_count'   => $children_count,
					'food_preference'  => $food_preference,
					'special_requests' => $special_requests,
				);
				break;

			case 'sadhana_squad':
				$city_country       = self::get_text( $raw, 'city_country' );
				$instagram_handle   = self::get_text( $raw, 'instagram_handle' );
				$youtube_url        = isset( $raw['youtube_url'] ) ? esc_url_raw( wp_unslash( $raw['youtube_url'] ) ) : '';
				$other_platforms    = self::get_text( $raw, 'other_platforms' );
				$additional_message = self::get_textarea( $raw, 'additional_message' );
				$categories         = isset( $raw['content_categories'] ) && is_array( $raw['content_categories'] )
					? array_map( 'sanitize_text_field', wp_unslash( $raw['content_categories'] ) )
					: array();

				if ( '' === $city_country ) {
					$errors['city_country'] = __( 'City & Country is required.', 'shiva-sadhana-core' );
				}
				if ( empty( $categories ) ) {
					$errors['content_categories[]'] = __( 'Please select at least one content category.', 'shiva-sadhana-core' );
				}

				$payload = array(
					'city_country'       => $city_country,
					'instagram_handle'   => $instagram_handle,
					'youtube_url'        => $youtube_url,
					'other_platforms'    => $other_platforms,
					'content_categories' => $categories,
					'additional_message' => $additional_message,
				);
				break;

			case 'retreat_enquiry':
				$preferred_dates = self::get_text( $raw, 'preferred_dates' );
				$retreat_notes   = self::get_textarea( $raw, 'retreat_notes' );
				$payload = array(
					'preferred_dates' => $preferred_dates,
					'retreat_notes'   => $retreat_notes,
				);
				break;
		}

		if ( ! empty( $errors ) ) {
			return new WP_Error( 'validation_failed', __( 'Please correct the highlighted fields and try again.', 'shiva-sadhana-core' ), $errors );
		}

		// Save to database
		$saved = SS_Database::insert_submission(
			array(
				'submission_type'  => $form_type,
				'full_name'        => $full_name,
				'phone'            => $phone,
				'email'            => $email,
				'calculated_total' => $calculated_total,
				'payload'          => $payload,
				'ip_hash'          => $ip_hash,
			)
		);

		if ( false === $saved ) {
			return new WP_Error( 'db_error', __( 'We could not record your request right now. Please try again later.', 'shiva-sadhana-core' ) );
		}

		// Send email notifications
		self::send_notifications( $form_type, $saved['reference_code'], $full_name, $phone, $email, $calculated_total, $payload );

		$success_messages = array(
			'product_enquiry' => __( 'Thank you! Your product enquiry has been received (Reference: %s). Our team will contact you shortly.', 'shiva-sadhana-core' ),
			'travel_enquiry'  => __( 'Thank you! Your travel enquiry has been submitted (Reference: %s). Remember, dates are tentative and our team will contact you shortly.', 'shiva-sadhana-core' ),
			'shraddha_kriya'  => __( 'Thank you! Your Shraddha Kriya booking request has been recorded (Reference: %s). A confirmation email has been sent to you.', 'shiva-sadhana-core' ),
			'accommodation'   => __( 'Thank you! Your Shiva Sadhana Guest House booking request has been received (Reference: %s). Our team will confirm availability shortly.', 'shiva-sadhana-core' ),
			'sadhana_squad'   => __( 'Welcome! Your Sadhana Squad application has been received (Reference: %s). Our partnerships team will review and get in touch.', 'shiva-sadhana-core' ),
			'retreat_enquiry' => __( 'Thank you! Your Meditation Retreat enquiry has been received (Reference: %s). Our team will reach out shortly.', 'shiva-sadhana-core' ),
		);

		return array(
			'id'               => $saved['id'],
			'reference_code'   => $saved['reference_code'],
			'calculated_total' => $calculated_total,
			'message'          => sprintf( $success_messages[ $form_type ], esc_html( $saved['reference_code'] ) ),
		);
	}

	/**
	 * Send administrator and customer notification emails via wp_mail.
	 */
	protected static function send_notifications( $form_type, $ref, $full_name, $phone, $email, $total, array $payload ) {
		$admin_email = get_option( 'ss_admin_notification_email', get_option( 'admin_email' ) );
		$type_labels = array(
			'product_enquiry' => 'Product Booking / Enquiry',
			'travel_enquiry'  => 'Travel Enquiry',
			'shraddha_kriya'  => 'Shraddha Kriya Booking',
			'accommodation'   => 'Guest House Accommodation Booking',
			'sadhana_squad'   => 'Sadhana Squad Application',
			'retreat_enquiry' => 'Meditation Retreat Enquiry',
		);
		$type_label = isset( $type_labels[ $form_type ] ) ? $type_labels[ $form_type ] : $form_type;
		$headers    = array( 'Content-Type: text/html; charset=UTF-8' );

		$details_rows = '';
		foreach ( $payload as $key => $val ) {
			if ( 'selected_services' === $key && is_array( $val ) ) {
				$items = array();
				foreach ( $val as $srv ) {
					$items[] = esc_html( $srv['label'] ) . ( $srv['price'] > 0 ? ' (₹' . number_format_i18n( $srv['price'] ) . ')' : '' );
				}
				$val_str = implode( '<br>', $items );
			} elseif ( is_array( $val ) ) {
				$val_str = esc_html( implode( ', ', $val ) );
			} elseif ( 'calculated_total' === $key ) {
				$val_str = '₹' . number_format_i18n( (float) $val );
			} else {
				$val_str = nl2br( esc_html( (string) $val ) );
			}
			$label_nice    = ucwords( str_replace( '_', ' ', $key ) );
			$details_rows .= '<tr><td style="padding:8px;border:1px solid #E6DDD0;font-weight:600;background:#FAF8F3;">' . esc_html( $label_nice ) . '</td><td style="padding:8px;border:1px solid #E6DDD0;">' . $val_str . '</td></tr>';
		}

		$admin_body = '<div style="font-family:Georgia,serif;color:#332D27;max-width:640px;">'
			. '<h2 style="color:#8B6B45;">New ' . esc_html( $type_label ) . ' — ' . esc_html( $ref ) . '</h2>'
			. '<p><strong>Name:</strong> ' . esc_html( $full_name ) . '<br>'
			. '<strong>Phone:</strong> ' . esc_html( $phone ) . '<br>'
			. '<strong>Email:</strong> ' . esc_html( $email ) . '</p>'
			. '<table style="width:100%;border-collapse:collapse;font-family:sans-serif;font-size:14px;">' . $details_rows . '</table>'
			. '<p style="margin-top:16px;"><a href="' . esc_url( admin_url( 'admin.php?page=shiva-sadhana-dashboard' ) ) . '">View in WordPress Admin Dashboard</a></p>'
			. '</div>';

		wp_mail(
			$admin_email,
			sprintf( '[Shiva Sadhana] New %s (%s)', $type_label, $ref ),
			$admin_body,
			$headers
		);

		$user_body = '<div style="font-family:Georgia,serif;color:#332D27;max-width:640px;">'
			. '<h2 style="color:#8B6B45;">Shiva Sadhana — Request Received</h2>'
			. '<p>Namaste ' . esc_html( $full_name ) . ',</p>'
			. '<p>We have received your <strong>' . esc_html( $type_label ) . '</strong> request with reference code <strong>' . esc_html( $ref ) . '</strong>.</p>'
			. ( $total > 0 ? '<p><strong>Estimated Selected Services Total:</strong> ₹' . esc_html( number_format_i18n( $total ) ) . '</p>' : '' )
			. '<table style="width:100%;border-collapse:collapse;font-family:sans-serif;font-size:14px;">' . $details_rows . '</table>'
			. '<p style="margin-top:18px;color:#756D63;font-size:13px;">Note: This email confirms receipt of your request. Our team will contact you shortly to finalize arrangements. No online payment has been charged.</p>'
			. '</div>';

		wp_mail(
			$email,
			sprintf( 'Shiva Sadhana Confirmation — %s (%s)', $type_label, $ref ),
			$user_body,
			$headers
		);
	}

	protected static function get_text( array $raw, $key ) {
		return isset( $raw[ $key ] ) ? sanitize_text_field( wp_unslash( $raw[ $key ] ) ) : '';
	}

	protected static function get_textarea( array $raw, $key ) {
		return isset( $raw[ $key ] ) ? sanitize_textarea_field( wp_unslash( $raw[ $key ] ) ) : '';
	}

	protected static function is_valid_phone( $phone ) {
		$digits = preg_replace( '/\D/', '', $phone );
		return strlen( $digits ) >= 7 && strlen( $digits ) <= 15;
	}

	protected static function is_valid_date( $date_str ) {
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date_str ) ) {
			return false;
		}
		$parts = explode( '-', $date_str );
		return checkdate( (int) $parts[1], (int) $parts[2], (int) $parts[0] );
	}
}
