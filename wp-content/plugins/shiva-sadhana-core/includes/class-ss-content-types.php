<?php
/**
 * Custom Post Types for non-technical admin editing of Travel Packages and Room Categories.
 *
 * @package ShivaSadhanaCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SS_Content_Types {

	public static function init() {
		self::register_post_types();
		add_action( 'add_meta_boxes', array( __CLASS__, 'register_meta_boxes' ) );
		add_action( 'save_post', array( __CLASS__, 'save_meta_boxes' ) );
	}

	public static function register_post_types() {
		register_post_type(
			'ss_travel_package',
			array(
				'labels'       => array(
					'name'          => __( 'Travel Packages', 'shiva-sadhana-core' ),
					'singular_name' => __( 'Travel Package', 'shiva-sadhana-core' ),
					'add_new_item'  => __( 'Add New Travel Package', 'shiva-sadhana-core' ),
					'edit_item'     => __( 'Edit Travel Package', 'shiva-sadhana-core' ),
				),
				'public'       => false,
				'show_ui'      => true,
				'show_in_menu' => 'shiva-sadhana-dashboard',
				'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
				'menu_icon'    => 'dashicons-location-alt',
			)
		);

		register_post_type(
			'ss_room_category',
			array(
				'labels'       => array(
					'name'          => __( 'Guest House Rooms', 'shiva-sadhana-core' ),
					'singular_name' => __( 'Room Category', 'shiva-sadhana-core' ),
					'add_new_item'  => __( 'Add New Room Category', 'shiva-sadhana-core' ),
					'edit_item'     => __( 'Edit Room Category', 'shiva-sadhana-core' ),
				),
				'public'       => false,
				'show_ui'      => true,
				'show_in_menu' => 'shiva-sadhana-dashboard',
				'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
				'menu_icon'    => 'dashicons-building',
			)
		);
	}

	public static function register_meta_boxes() {
		add_meta_box(
			'ss_travel_meta',
			__( 'Travel Package Details', 'shiva-sadhana-core' ),
			array( __CLASS__, 'render_travel_meta_box' ),
			'ss_travel_package',
			'normal',
			'high'
		);

		add_meta_box(
			'ss_room_meta',
			__( 'Room Category Details', 'shiva-sadhana-core' ),
			array( __CLASS__, 'render_room_meta_box' ),
			'ss_room_category',
			'normal',
			'high'
		);
	}

	public static function render_travel_meta_box( $post ) {
		wp_nonce_field( 'ss_save_cpt_meta', 'ss_cpt_meta_nonce' );
		$scope   = get_post_meta( $post->ID, '_ss_travel_scope', true ) ?: 'international';
		$country = get_post_meta( $post->ID, '_ss_travel_country', true );
		$price   = get_post_meta( $post->ID, '_ss_travel_price_label', true );
		?>
		<p>
			<label for="ss_travel_scope"><strong><?php esc_html_e( 'Section Placement:', 'shiva-sadhana-core' ); ?></strong></label><br>
			<select id="ss_travel_scope" name="ss_travel_scope">
				<option value="varanasi" <?php selected( $scope, 'varanasi' ); ?>><?php esc_html_e( 'Varanasi Featured Section', 'shiva-sadhana-core' ); ?></option>
				<option value="international" <?php selected( $scope, 'international' ); ?>><?php esc_html_e( 'International Travel Packages', 'shiva-sadhana-core' ); ?></option>
			</select>
		</p>
		<p>
			<label for="ss_travel_country"><strong><?php esc_html_e( 'Country / Destination Heading:', 'shiva-sadhana-core' ); ?></strong></label><br>
			<input type="text" id="ss_travel_country" name="ss_travel_country" value="<?php echo esc_attr( $country ); ?>" class="widefat">
		</p>
		<p>
			<label for="ss_travel_price_label"><strong><?php esc_html_e( 'Package Price Display (leave empty until confirmed by client):', 'shiva-sadhana-core' ); ?></strong></label><br>
			<input type="text" id="ss_travel_price_label" name="ss_travel_price_label" value="<?php echo esc_attr( $price ); ?>" class="widefat" placeholder="Pending Client Rate / Upon Enquiry">
		</p>
		<?php
	}

	public static function render_room_meta_box( $post ) {
		wp_nonce_field( 'ss_save_cpt_meta', 'ss_cpt_meta_nonce' );
		$price      = get_post_meta( $post->ID, '_ss_room_price_label', true );
		$facilities = get_post_meta( $post->ID, '_ss_room_facilities', true );
		?>
		<p>
			<label for="ss_room_price_label"><strong><?php esc_html_e( 'Room Rate Display (leave empty until client confirms price):', 'shiva-sadhana-core' ); ?></strong></label><br>
			<input type="text" id="ss_room_price_label" name="ss_room_price_label" value="<?php echo esc_attr( $price ); ?>" class="widefat" placeholder="Price on Request (Pending Client Rate)">
		</p>
		<p>
			<label for="ss_room_facilities"><strong><?php esc_html_e( 'Facilities (one per line):', 'shiva-sadhana-core' ); ?></strong></label><br>
			<textarea id="ss_room_facilities" name="ss_room_facilities" rows="5" class="widefat"><?php echo esc_textarea( $facilities ); ?></textarea>
		</p>
		<?php
	}

	public static function save_meta_boxes( $post_id ) {
		if ( ! isset( $_POST['ss_cpt_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ss_cpt_meta_nonce'] ) ), 'ss_save_cpt_meta' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		if ( 'ss_travel_package' === get_post_type( $post_id ) ) {
			if ( isset( $_POST['ss_travel_scope'] ) ) {
				$scope = sanitize_key( wp_unslash( $_POST['ss_travel_scope'] ) );
				update_post_meta( $post_id, '_ss_travel_scope', in_array( $scope, array( 'varanasi', 'international' ), true ) ? $scope : 'international' );
			}
			if ( isset( $_POST['ss_travel_country'] ) ) {
				update_post_meta( $post_id, '_ss_travel_country', sanitize_text_field( wp_unslash( $_POST['ss_travel_country'] ) ) );
			}
			if ( isset( $_POST['ss_travel_price_label'] ) ) {
				update_post_meta( $post_id, '_ss_travel_price_label', sanitize_text_field( wp_unslash( $_POST['ss_travel_price_label'] ) ) );
			}
		}

		if ( 'ss_room_category' === get_post_type( $post_id ) ) {
			if ( isset( $_POST['ss_room_price_label'] ) ) {
				update_post_meta( $post_id, '_ss_room_price_label', sanitize_text_field( wp_unslash( $_POST['ss_room_price_label'] ) ) );
			}
			if ( isset( $_POST['ss_room_facilities'] ) ) {
				update_post_meta( $post_id, '_ss_room_facilities', sanitize_textarea_field( wp_unslash( $_POST['ss_room_facilities'] ) ) );
			}
		}
	}
}
