<?php
/**
 * Plugin Name: iXINGON Headless Core
 * Description: Headless CMS helpers, REST endpoints, inquiry capture, newsletter capture, and starter content for the iXINGON website.
 * Version: 0.1.0
 * Author: Codex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/seed-content.php';

function ixg_default_settings() {
	return array(
		'company_name'            => 'iXINGON',
		'tagline_en'              => 'Industrial aluminum systems with precision execution',
		'tagline_zh'              => '以精密制造驱动工业铝合金系统交付',
		'email'                   => 'sales@example.com',
		'phone'                   => '+86 000-0000-0000',
		'whatsapp'                => '+86 000-0000-0000',
		'address_en'              => 'Industrial Manufacturing Zone, China',
		'address_zh'              => '中国某制造工业园区',
		'linkedin'                => 'https://www.linkedin.com/',
		'youtube'                 => 'https://www.youtube.com/',
		'instagram'               => 'https://www.instagram.com/',
		'map_embed'               => '<iframe src="https://maps.google.com/maps?q=shenzhen&t=&z=5&ie=UTF8&iwloc=&output=embed" width="100%" height="280" style="border:0;" loading="lazy"></iframe>',
		'inquiry_recipient'       => 'sales@example.com',
		'inquiry_webhook_url'     => '',
		'newsletter_webhook_url'  => '',
	);
}

function ixg_get_settings() {
	return wp_parse_args( get_option( 'ixg_settings', array() ), ixg_default_settings() );
}

function ixg_get_setting( $key, $default = '' ) {
	$settings = ixg_get_settings();
	return isset( $settings[ $key ] ) ? $settings[ $key ] : $default;
}

function ixg_register_structures() {
	register_post_type(
		'ixg_inquiry',
		array(
			'label'        => '询盘线索',
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'supports'     => array( 'title' ),
			'menu_icon'    => 'dashicons-email-alt',
		)
	);

	register_post_type(
		'ixg_newsletter',
		array(
			'label'        => 'Newsletter',
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'supports'     => array( 'title' ),
			'menu_icon'    => 'dashicons-megaphone',
		)
	);

	register_taxonomy(
		'ixg_language',
		array( 'page', 'post' ),
		array(
			'label'             => '语言分类',
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'hierarchical'      => false,
			'show_in_rest'      => true,
		)
	);
}
add_action( 'init', 'ixg_register_structures' );

function ixg_seed_language_terms() {
	foreach ( array( 'en' => 'English', 'zh' => '中文' ) as $slug => $label ) {
		if ( ! term_exists( $slug, 'ixg_language' ) ) {
			wp_insert_term(
				$label,
				'ixg_language',
				array(
					'slug' => $slug,
				)
			);
		}
	}
}

function ixg_find_post_by_key_and_locale( $page_key, $locale, $post_type ) {
	$query = new WP_Query(
		array(
			'post_type'      => $post_type,
			'post_status'    => array( 'publish', 'draft' ),
			'posts_per_page' => 1,
			'meta_query'     => array(
				array(
					'key'   => '_ixg_page_key',
					'value' => $page_key,
				),
			),
			'tax_query'      => array(
				array(
					'taxonomy' => 'ixg_language',
					'field'    => 'slug',
					'terms'    => $locale,
				),
			),
		)
	);

	return $query->have_posts() ? $query->posts[0] : null;
}

function ixg_upsert_page( $page_key, $locale, $title, $excerpt, $content ) {
	$existing = ixg_find_post_by_key_and_locale( $page_key, $locale, 'page' );

	$data = array(
		'post_type'    => 'page',
		'post_title'   => $title,
		'post_excerpt' => $excerpt,
		'post_content' => $content,
		'post_status'  => 'publish',
	);

	if ( $existing ) {
		$data['ID'] = $existing->ID;
		$post_id    = wp_update_post( $data, true );
	} else {
		$post_id = wp_insert_post( $data, true );
	}

	if ( is_wp_error( $post_id ) ) {
		return;
	}

	update_post_meta( $post_id, '_ixg_page_key', $page_key );
	wp_set_object_terms( $post_id, $locale, 'ixg_language', false );
}

function ixg_find_post_by_slug_and_locale( $slug, $locale ) {
	$query = new WP_Query(
		array(
			'post_type'      => 'post',
			'name'           => $slug,
			'post_status'    => array( 'publish', 'draft' ),
			'posts_per_page' => 1,
			'tax_query'      => array(
				array(
					'taxonomy' => 'ixg_language',
					'field'    => 'slug',
					'terms'    => $locale,
				),
			),
		)
	);

	return $query->have_posts() ? $query->posts[0] : null;
}

function ixg_upsert_post( $slug, $locale, $title, $excerpt, $content ) {
	$existing = ixg_find_post_by_slug_and_locale( $slug, $locale );

	$data = array(
		'post_type'    => 'post',
		'post_name'    => $slug,
		'post_title'   => $title,
		'post_excerpt' => $excerpt,
		'post_content' => $content,
		'post_status'  => 'publish',
	);

	if ( $existing ) {
		$data['ID'] = $existing->ID;
		$post_id    = wp_update_post( $data, true );
	} else {
		$post_id = wp_insert_post( $data, true );
	}

	if ( is_wp_error( $post_id ) ) {
		return;
	}

	wp_set_object_terms( $post_id, $locale, 'ixg_language', false );
}

function ixg_seed_content() {
	ixg_seed_language_terms();

	$pages = ixg_seed_pages();
	foreach ( $pages as $locale => $items ) {
		foreach ( $items as $page_key => $page ) {
			ixg_upsert_page( $page_key, $locale, $page['title'], $page['excerpt'], $page['content'] );
		}
	}

	$posts = ixg_seed_posts();
	foreach ( $posts as $locale => $items ) {
		foreach ( $items as $post ) {
			ixg_upsert_post( $post['slug'], $locale, $post['title'], $post['excerpt'], $post['content'] );
		}
	}
}

function ixg_activate_plugin() {
	ixg_register_structures();
	ixg_seed_content();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'ixg_activate_plugin' );

function ixg_deactivate_plugin() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'ixg_deactivate_plugin' );

function ixg_register_settings() {
	register_setting( 'ixg_settings_group', 'ixg_settings', 'ixg_sanitize_settings' );
}
add_action( 'admin_init', 'ixg_register_settings' );

function ixg_sanitize_settings( $input ) {
	$output = ixg_get_settings();

	$output['company_name']           = sanitize_text_field( $input['company_name'] ?? '' );
	$output['tagline_en']             = sanitize_text_field( $input['tagline_en'] ?? '' );
	$output['tagline_zh']             = sanitize_text_field( $input['tagline_zh'] ?? '' );
	$output['email']                  = sanitize_email( $input['email'] ?? '' );
	$output['phone']                  = sanitize_text_field( $input['phone'] ?? '' );
	$output['whatsapp']               = sanitize_text_field( $input['whatsapp'] ?? '' );
	$output['address_en']             = sanitize_text_field( $input['address_en'] ?? '' );
	$output['address_zh']             = sanitize_text_field( $input['address_zh'] ?? '' );
	$output['linkedin']               = esc_url_raw( $input['linkedin'] ?? '' );
	$output['youtube']                = esc_url_raw( $input['youtube'] ?? '' );
	$output['instagram']              = esc_url_raw( $input['instagram'] ?? '' );
	$output['map_embed']              = wp_kses_post( $input['map_embed'] ?? '' );
	$output['inquiry_recipient']      = sanitize_email( $input['inquiry_recipient'] ?? '' );
	$output['inquiry_webhook_url']    = esc_url_raw( $input['inquiry_webhook_url'] ?? '' );
	$output['newsletter_webhook_url'] = esc_url_raw( $input['newsletter_webhook_url'] ?? '' );

	return $output;
}

function ixg_admin_menu() {
	add_options_page( 'iXINGON Settings', 'iXINGON Settings', 'manage_options', 'ixg-settings', 'ixg_render_settings_page' );
}
add_action( 'admin_menu', 'ixg_admin_menu' );

function ixg_render_settings_page() {
	$settings = ixg_get_settings();
	?>
	<div class="wrap">
		<h1>iXINGON Settings</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'ixg_settings_group' ); ?>
			<table class="form-table" role="presentation">
				<tr><th scope="row">Company Name</th><td><input class="regular-text" name="ixg_settings[company_name]" value="<?php echo esc_attr( $settings['company_name'] ); ?>"></td></tr>
				<tr><th scope="row">Tagline (EN)</th><td><input class="regular-text" name="ixg_settings[tagline_en]" value="<?php echo esc_attr( $settings['tagline_en'] ); ?>"></td></tr>
				<tr><th scope="row">Tagline (ZH)</th><td><input class="regular-text" name="ixg_settings[tagline_zh]" value="<?php echo esc_attr( $settings['tagline_zh'] ); ?>"></td></tr>
				<tr><th scope="row">Email</th><td><input class="regular-text" name="ixg_settings[email]" value="<?php echo esc_attr( $settings['email'] ); ?>"></td></tr>
				<tr><th scope="row">Phone</th><td><input class="regular-text" name="ixg_settings[phone]" value="<?php echo esc_attr( $settings['phone'] ); ?>"></td></tr>
				<tr><th scope="row">WhatsApp</th><td><input class="regular-text" name="ixg_settings[whatsapp]" value="<?php echo esc_attr( $settings['whatsapp'] ); ?>"></td></tr>
				<tr><th scope="row">Address (EN)</th><td><input class="regular-text" name="ixg_settings[address_en]" value="<?php echo esc_attr( $settings['address_en'] ); ?>"></td></tr>
				<tr><th scope="row">Address (ZH)</th><td><input class="regular-text" name="ixg_settings[address_zh]" value="<?php echo esc_attr( $settings['address_zh'] ); ?>"></td></tr>
				<tr><th scope="row">LinkedIn</th><td><input class="regular-text" name="ixg_settings[linkedin]" value="<?php echo esc_attr( $settings['linkedin'] ); ?>"></td></tr>
				<tr><th scope="row">YouTube</th><td><input class="regular-text" name="ixg_settings[youtube]" value="<?php echo esc_attr( $settings['youtube'] ); ?>"></td></tr>
				<tr><th scope="row">Instagram</th><td><input class="regular-text" name="ixg_settings[instagram]" value="<?php echo esc_attr( $settings['instagram'] ); ?>"></td></tr>
				<tr><th scope="row">Map Embed</th><td><textarea class="large-text code" rows="6" name="ixg_settings[map_embed]"><?php echo esc_textarea( $settings['map_embed'] ); ?></textarea></td></tr>
				<tr><th scope="row">Inquiry Recipient</th><td><input class="regular-text" name="ixg_settings[inquiry_recipient]" value="<?php echo esc_attr( $settings['inquiry_recipient'] ); ?>"></td></tr>
				<tr><th scope="row">Inquiry Webhook URL</th><td><input class="regular-text" name="ixg_settings[inquiry_webhook_url]" value="<?php echo esc_attr( $settings['inquiry_webhook_url'] ); ?>"></td></tr>
				<tr><th scope="row">Newsletter Webhook URL</th><td><input class="regular-text" name="ixg_settings[newsletter_webhook_url]" value="<?php echo esc_attr( $settings['newsletter_webhook_url'] ); ?>"></td></tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

function ixg_push_webhook( $url, $payload ) {
	if ( empty( $url ) ) {
		return;
	}

	wp_remote_post(
		$url,
		array(
			'timeout' => 10,
			'headers' => array( 'Content-Type' => 'application/json' ),
			'body'    => wp_json_encode( $payload ),
		)
	);
}

function ixg_register_rest_routes() {
	register_rest_route(
		'ixg/v1',
		'/site',
		array(
			'methods'             => 'GET',
			'permission_callback' => '__return_true',
			'callback'            => 'ixg_rest_site',
		)
	);

	register_rest_route(
		'ixg/v1',
		'/pages/(?P<key>[a-z0-9-]+)',
		array(
			'methods'             => 'GET',
			'permission_callback' => '__return_true',
			'callback'            => 'ixg_rest_page',
		)
	);

	register_rest_route(
		'ixg/v1',
		'/posts',
		array(
			'methods'             => 'GET',
			'permission_callback' => '__return_true',
			'callback'            => 'ixg_rest_posts',
		)
	);

	register_rest_route(
		'ixg/v1',
		'/posts/(?P<slug>[a-z0-9-]+)',
		array(
			'methods'             => 'GET',
			'permission_callback' => '__return_true',
			'callback'            => 'ixg_rest_post',
		)
	);

	register_rest_route(
		'ixg/v1',
		'/featured-products',
		array(
			'methods'             => 'GET',
			'permission_callback' => '__return_true',
			'callback'            => 'ixg_rest_featured_products',
		)
	);

	register_rest_route(
		'ixg/v1',
		'/inquiry',
		array(
			'methods'             => 'POST',
			'permission_callback' => '__return_true',
			'callback'            => 'ixg_rest_inquiry',
		)
	);

	register_rest_route(
		'ixg/v1',
		'/newsletter',
		array(
			'methods'             => 'POST',
			'permission_callback' => '__return_true',
			'callback'            => 'ixg_rest_newsletter',
		)
	);
}
add_action( 'rest_api_init', 'ixg_register_rest_routes' );

function ixg_rest_site( WP_REST_Request $request ) {
	$locale   = $request->get_param( 'locale' ) === 'zh' ? 'zh' : 'en';
	$settings = ixg_get_settings();

	return rest_ensure_response(
		array(
			'companyName' => $settings['company_name'],
			'tagline'     => 'zh' === $locale ? $settings['tagline_zh'] : $settings['tagline_en'],
			'email'       => $settings['email'],
			'phone'       => $settings['phone'],
			'whatsapp'    => $settings['whatsapp'],
			'address'     => 'zh' === $locale ? $settings['address_zh'] : $settings['address_en'],
			'linkedin'    => $settings['linkedin'],
			'youtube'     => $settings['youtube'],
			'instagram'   => $settings['instagram'],
			'mapEmbed'    => $settings['map_embed'],
		)
	);
}

function ixg_rest_page( WP_REST_Request $request ) {
	$page_key = sanitize_key( $request['key'] );
	$locale   = $request->get_param( 'locale' ) === 'zh' ? 'zh' : 'en';
	$page     = ixg_find_post_by_key_and_locale( $page_key, $locale, 'page' );

	if ( ! $page ) {
		return new WP_Error( 'not_found', 'Page not found', array( 'status' => 404 ) );
	}

	return rest_ensure_response(
		array(
			'title'   => get_the_title( $page ),
			'excerpt' => wp_strip_all_tags( $page->post_excerpt ),
			'content' => apply_filters( 'the_content', $page->post_content ),
		)
	);
}

function ixg_rest_posts( WP_REST_Request $request ) {
	$locale = $request->get_param( 'locale' ) === 'zh' ? 'zh' : 'en';
	$query  = new WP_Query(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 10,
			'tax_query'      => array(
				array(
					'taxonomy' => 'ixg_language',
					'field'    => 'slug',
					'terms'    => $locale,
				),
			),
		)
	);

	$items = array_map(
		function ( $post ) {
			return array(
				'title'       => get_the_title( $post ),
				'slug'        => $post->post_name,
				'excerpt'     => wp_strip_all_tags( $post->post_excerpt ),
				'publishedAt' => get_the_date( DATE_ATOM, $post ),
			);
		},
		$query->posts
	);

	return rest_ensure_response( $items );
}

function ixg_rest_post( WP_REST_Request $request ) {
	$locale = $request->get_param( 'locale' ) === 'zh' ? 'zh' : 'en';
	$post   = ixg_find_post_by_slug_and_locale( sanitize_title( $request['slug'] ), $locale );

	if ( ! $post ) {
		return new WP_Error( 'not_found', 'Post not found', array( 'status' => 404 ) );
	}

	return rest_ensure_response(
		array(
			'title'       => get_the_title( $post ),
			'slug'        => $post->post_name,
			'excerpt'     => wp_strip_all_tags( $post->post_excerpt ),
			'content'     => apply_filters( 'the_content', $post->post_content ),
			'publishedAt' => get_the_date( DATE_ATOM, $post ),
		)
	);
}

function ixg_rest_featured_products( WP_REST_Request $request ) {
	$locale = $request->get_param( 'locale' ) === 'zh' ? 'zh' : 'en';

	if ( class_exists( 'WooCommerce' ) ) {
		$products = wc_get_products(
			array(
				'limit'   => 5,
				'status'  => 'publish',
				'featured' => true,
			)
		);

		if ( ! empty( $products ) ) {
			$items = array_map(
				function ( $product ) {
					return array(
						'name'     => $product->get_name(),
						'category' => 'WooCommerce',
						'summary'  => wp_strip_all_tags( $product->get_short_description() ),
						'price'    => $product->get_price_html(),
						'href'     => get_permalink( $product->get_id() ),
					);
				},
				$products
			);

			return rest_ensure_response( $items );
		}
	}

	return rest_ensure_response( ixg_seed_featured_products( $locale ) );
}

function ixg_rest_inquiry( WP_REST_Request $request ) {
	$params  = $request->get_json_params();
	$name    = sanitize_text_field( $params['name'] ?? '' );
	$email   = sanitize_email( $params['email'] ?? '' );
	$company = sanitize_text_field( $params['company'] ?? '' );
	$country = sanitize_text_field( $params['country'] ?? '' );
	$detail  = sanitize_textarea_field( $params['detail'] ?? '' );
	$locale  = sanitize_text_field( $params['locale'] ?? 'en' );

	if ( empty( $name ) || empty( $email ) || empty( $detail ) ) {
		return new WP_Error( 'invalid_request', 'Missing required fields', array( 'status' => 400 ) );
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'ixg_inquiry',
			'post_status' => 'publish',
			'post_title'  => sprintf( '%s - %s', $company ? $company : $name, current_time( 'mysql' ) ),
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		return $post_id;
	}

	update_post_meta( $post_id, 'name', $name );
	update_post_meta( $post_id, 'email', $email );
	update_post_meta( $post_id, 'company', $company );
	update_post_meta( $post_id, 'country', $country );
	update_post_meta( $post_id, 'detail', $detail );
	update_post_meta( $post_id, 'locale', $locale );

	wp_mail(
		ixg_get_setting( 'inquiry_recipient', get_option( 'admin_email' ) ),
		'New iXINGON Inquiry',
		"Name: {$name}\nEmail: {$email}\nCompany: {$company}\nCountry: {$country}\n\n{$detail}"
	);

	ixg_push_webhook(
		ixg_get_setting( 'inquiry_webhook_url' ),
		array(
			'type'    => 'inquiry',
			'name'    => $name,
			'email'   => $email,
			'company' => $company,
			'country' => $country,
			'detail'  => $detail,
			'locale'  => $locale,
		)
	);

	return rest_ensure_response( array( 'success' => true ) );
}

function ixg_rest_newsletter( WP_REST_Request $request ) {
	$params = $request->get_json_params();
	$email  = sanitize_email( $params['email'] ?? '' );
	$locale = sanitize_text_field( $params['locale'] ?? 'en' );

	if ( empty( $email ) ) {
		return new WP_Error( 'invalid_request', 'Missing email', array( 'status' => 400 ) );
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'ixg_newsletter',
			'post_status' => 'publish',
			'post_title'  => $email,
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		return $post_id;
	}

	update_post_meta( $post_id, 'email', $email );
	update_post_meta( $post_id, 'locale', $locale );

	ixg_push_webhook(
		ixg_get_setting( 'newsletter_webhook_url' ),
		array(
			'type'   => 'newsletter',
			'email'  => $email,
			'locale' => $locale,
		)
	);

	return rest_ensure_response( array( 'success' => true ) );
}

function ixg_add_meta_boxes() {
	add_meta_box( 'ixg-page-key', 'Page Key', 'ixg_render_page_key_metabox', 'page', 'side' );
}
add_action( 'add_meta_boxes', 'ixg_add_meta_boxes' );

function ixg_render_page_key_metabox( $post ) {
	wp_nonce_field( 'ixg_page_key_nonce', 'ixg_page_key_nonce' );
	$value = get_post_meta( $post->ID, '_ixg_page_key', true );
	echo '<input type="text" name="ixg_page_key" value="' . esc_attr( $value ) . '" class="widefat" />';
}

function ixg_save_page_key( $post_id ) {
	if ( ! isset( $_POST['ixg_page_key_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ixg_page_key_nonce'] ) ), 'ixg_page_key_nonce' ) ) {
		return;
	}

	if ( isset( $_POST['ixg_page_key'] ) ) {
		update_post_meta( $post_id, '_ixg_page_key', sanitize_key( wp_unslash( $_POST['ixg_page_key'] ) ) );
	}
}
add_action( 'save_post_page', 'ixg_save_page_key' );
