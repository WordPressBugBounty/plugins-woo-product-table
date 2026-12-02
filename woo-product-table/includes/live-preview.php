<?php
/**
 * Shared Table Request Parser & Fast Unsaved Live Preview Handler.
 *
 * Loaded on both admin and frontend so unsaved table editor changes can be
 * previewed directly in one request via user-scoped transients without
 * writing to wp_posts or overwriting live wp_postmeta.
 *
 * @package WOO_PRODUCT_TABLE
 */

if ( ! function_exists( 'wpt_get_metabox_nonce_action' ) ) {
	/**
	 * Shared nonce action string for Product Table metabox saves and live previews.
	 *
	 * @return string
	 */
	function wpt_get_metabox_nonce_action() {
		return plugin_basename( dirname( __DIR__ ) . '/admin/post_metabox.php' );
	}
}

if ( ! function_exists( 'wpt_remove_empty_value_from_array' ) ) {
	/**
	 * Recursively remove empty values (preserving booleans) from configuration arrays.
	 *
	 * @param mixed $array Array to clean.
	 * @return mixed
	 */
	function wpt_remove_empty_value_from_array( $array ) {
		if ( ! is_array( $array ) ) {
			return $array;
		}

		foreach ( $array as $key => &$value ) {
			if ( ! is_bool( $value ) && empty( $value ) ) {
				unset( $array[ $key ] );
			} elseif ( is_array( $value ) ) {
				$value = wpt_remove_empty_value_from_array( $value );
				if ( ! is_bool( $value ) && empty( $value ) ) {
					unset( $array[ $key ] );
				}
			}
		}

		return $array;
	}
}

if ( ! function_exists( 'wpt_admin_responsive_tab_save' ) ) {
	/**
	 * Ensure responsive tab key is included when saving or previewing table meta.
	 *
	 * @param array $save_tab_array Registered save keys.
	 * @return array
	 */
	function wpt_admin_responsive_tab_save( $save_tab_array ) {
		$save_tab_array['responsive'] = 'responsive';
		return $save_tab_array;
	}
}
add_filter( 'wpto_save_tab_array', 'wpt_admin_responsive_tab_save' );

if ( ! function_exists( 'wpt_data_manipulation_on_save' ) ) {
	/**
	 * Map basics taxonomy selection and query relation into basics[args][tax_query].
	 *
	 * @param mixed $tab_data       Tab payload.
	 * @param string $tab           Tab meta key.
	 * @param int    $post_id       Table post ID.
	 * @param array  $save_tab_array Registered save keys.
	 * @return mixed
	 */
	function wpt_data_manipulation_on_save( $tab_data, $tab, $post_id, $save_tab_array ) {
		if ( 'basics' === $tab && is_array( $tab_data ) ) {
			$query_relation = $tab_data['query_relation'] ?? 'IN';
			$data           = isset( $tab_data['data'] ) ? $tab_data['data'] : false;
			$terms          = isset( $data['terms'] ) ? $data['terms'] : false;

			if ( is_array( $terms ) ) {
				foreach ( $terms as $term_key => $term_ids ) {
					$term_key_in = $term_key . '_' . $query_relation;
					$tab_data['args']['tax_query'][ $term_key_in ] = array(
						'taxonomy' => $term_key,
						'field'    => 'id',
						'terms'    => $term_ids,
						'operator' => 'IN',
					);
				}
			}
		}

		return $tab_data;
	}
}
add_filter( 'wpto_tab_data_on_save', 'wpt_data_manipulation_on_save', 10, 4 );

if ( ! function_exists( 'wpt_optimize_device_column_settings' ) ) {
	/**
	 * Prune unused column_settings entries for a given device suffix ('', '_tablet', '_mobile').
	 *
	 * @param array  $submitte_data Parsed submitted form data (by reference).
	 * @param string $suffix        Device suffix.
	 * @return void
	 */
	function wpt_optimize_device_column_settings( &$submitte_data, $suffix = '' ) {
		$enabled_key  = 'enabled_column_array' . $suffix;
		$settings_key = 'column_settings' . $suffix;

		if ( '' !== $suffix && isset( $submitte_data[ $settings_key ] ) && ! isset( $submitte_data[ $enabled_key ] ) ) {
			unset( $submitte_data[ $settings_key ] );
			return;
		}

		if ( '' !== $suffix && ! isset( $submitte_data[ $enabled_key ] ) ) {
			return;
		}

		if ( ! isset( $submitte_data[ $settings_key ] ) || ! is_array( $submitte_data[ $settings_key ] ) ) {
			return;
		}

		if ( '' !== $suffix && ( ! isset( $submitte_data['column_settings'] ) || ! is_array( $submitte_data['column_settings'] ) ) ) {
			return;
		}

		$total_enable_coll_arr = isset( $submitte_data[ $enabled_key ] ) && is_array( $submitte_data[ $enabled_key ] )
			? $submitte_data[ $enabled_key ]
			: array();

		foreach ( $submitte_data[ $settings_key ] as $each_settings ) {
			$inner_items = isset( $each_settings['items'] ) && is_array( $each_settings['items'] ) ? array_flip( $each_settings['items'] ) : array();
			$total_enable_coll_arr += $inner_items;
		}

		$total_enable_coll_arr                    = array_keys( $total_enable_coll_arr );
		$total_enable_coll_arr['thumb_variation'] = 'thumb_variation';
		$total_enable_coll_arr['title_variation'] = 'title_variation';
		$total_enable_coll_arr['description_off'] = 'description_off';

		foreach ( $submitte_data[ $settings_key ] as $u_key => $unused_settings ) {
			if ( isset( $submitte_data[ $settings_key ][ $u_key ] ) && ! in_array( $u_key, $total_enable_coll_arr, true ) ) {
				unset( $submitte_data[ $settings_key ][ $u_key ] );
			}
		}
	}
}

if ( ! function_exists( 'wpt_parse_table_meta_from_request' ) ) {
	/**
	 * Parse and sanitize submitted table form data without modifying the database.
	 *
	 * @param int          $post_id Product table post ID.
	 * @param WP_Post|null $post    Post object.
	 * @return array<string, mixed> Associative array keyed by table meta key.
	 */
	function wpt_parse_table_meta_from_request( $post_id, $post = null ) {
		$post           = $post ?: get_post( $post_id );
		$save_tab_array = array(
			'column_array'                => 'column_array',
			'column_array_tablet'         => 'column_array_tablet',
			'column_array_mobile'         => 'column_array_mobile',
			'enabled_column_array'        => 'enabled_column_array',
			'enabled_column_array_tablet' => 'enabled_column_array_tablet',
			'enabled_column_array_mobile' => 'enabled_column_array_mobile',
			'column_settings'             => 'column_settings',
			'column_settings_tablet'      => 'column_settings_tablet',
			'column_settings_mobile'      => 'column_settings_mobile',
			'basics'                      => 'basics',
			'table_style'                 => 'table_style',
			'conditions'                  => 'conditions',
			'mobile'                      => 'mobile',
			'search_n_filter'             => 'search_n_filter',
			'pagination'                  => 'pagination',
			'config'                      => 'config',
		);

		$save_tab_array = apply_filters( 'wpto_save_tab_array', $save_tab_array, $post_id, $post );
		if ( ! is_array( $save_tab_array ) || count( $save_tab_array ) < 1 ) {
			return array();
		}

		$filtar_args = array(
			'column_array'                => array( 'filter' => FILTER_CALLBACK, 'flags' => FILTER_REQUIRE_ARRAY, 'options' => 'sanitize_text_field' ),
			'column_array_tablet'         => array( 'filter' => FILTER_CALLBACK, 'flags' => FILTER_REQUIRE_ARRAY, 'options' => 'sanitize_text_field' ),
			'column_array_mobile'         => array( 'filter' => FILTER_CALLBACK, 'flags' => FILTER_REQUIRE_ARRAY, 'options' => 'sanitize_text_field' ),
			'enabled_column_array'        => array( 'filter' => FILTER_CALLBACK, 'flags' => FILTER_REQUIRE_ARRAY, 'options' => 'sanitize_text_field' ),
			'enabled_column_array_tablet' => array( 'filter' => FILTER_CALLBACK, 'flags' => FILTER_REQUIRE_ARRAY, 'options' => 'sanitize_text_field' ),
			'enabled_column_array_mobile' => array( 'filter' => FILTER_CALLBACK, 'flags' => FILTER_REQUIRE_ARRAY, 'options' => 'sanitize_text_field' ),
			'column_settings'             => array( 'filter' => FILTER_CALLBACK, 'flags' => FILTER_REQUIRE_ARRAY, 'options' => 'wp_kses_post' ),
			'column_settings_tablet'      => array( 'filter' => FILTER_CALLBACK, 'flags' => FILTER_REQUIRE_ARRAY, 'options' => 'wp_kses_post' ),
			'column_settings_mobile'      => array( 'filter' => FILTER_CALLBACK, 'flags' => FILTER_REQUIRE_ARRAY, 'options' => 'wp_kses_post' ),
			'basics'                      => array( 'filter' => FILTER_CALLBACK, 'flags' => FILTER_REQUIRE_ARRAY, 'options' => 'wp_kses_post' ),
			'table_style'                 => array( 'filter' => FILTER_CALLBACK, 'flags' => FILTER_REQUIRE_ARRAY, 'options' => 'wp_kses_post' ),
			'conditions'                  => array( 'filter' => FILTER_CALLBACK, 'flags' => FILTER_REQUIRE_ARRAY, 'options' => 'sanitize_text_field' ),
			'mobile'                      => array( 'filter' => FILTER_CALLBACK, 'flags' => FILTER_REQUIRE_ARRAY, 'options' => 'sanitize_text_field' ),
			'search_n_filter'             => array( 'filter' => FILTER_CALLBACK, 'flags' => FILTER_REQUIRE_ARRAY, 'options' => 'wp_kses_post' ),
			'pagination'                  => array( 'filter' => FILTER_CALLBACK, 'flags' => FILTER_REQUIRE_ARRAY, 'options' => 'wp_kses_post' ),
			'config'                      => array( 'filter' => FILTER_CALLBACK, 'flags' => FILTER_REQUIRE_ARRAY, 'options' => 'wp_kses_post' ),
		);
		$filtar_args   = apply_filters( 'wpt_data_save_filter_arr', $filtar_args );
		$submitte_data = filter_input_array( INPUT_POST, $filtar_args );
		$submitte_data = is_array( $submitte_data ) ? wpt_remove_empty_value_from_array( $submitte_data ) : array();

		$table_class                            = $submitte_data['basics']['table_class'] ?? '';
		$submitte_data['basics']['table_class'] = sanitize_html_class( $table_class );

		foreach ( array( '', '_tablet', '_mobile' ) as $device_suffix ) {
			wpt_optimize_device_column_settings( $submitte_data, $device_suffix );
		}

		$submitte_data = apply_filters( 'wpto_table_data_on_submit', $submitte_data, $post_id, $save_tab_array );

		$parsed_meta = array();
		foreach ( $save_tab_array as $tab ) {
			$tab_data            = isset( $submitte_data[ $tab ] ) ? $submitte_data[ $tab ] : false;
			$tab_data            = apply_filters( 'wpto_tab_data_on_save', $tab_data, $tab, $post_id, $save_tab_array );
			$tab_data            = apply_filters( 'wpto_tab_data_on_save_' . $tab, $tab_data, $post_id, $save_tab_array );
			$tab_data            = wpt_remove_empty_value_from_array( $tab_data );
			$parsed_meta[ $tab ] = $tab_data;
		}

		return $parsed_meta;
	}
}

if ( ! function_exists( 'wpt_get_live_preview_transient_key' ) ) {
	/**
	 * Build a user- and table-scoped transient key for ephemeral unsaved preview state.
	 *
	 * @param int $table_id Product table post ID.
	 * @return string
	 */
	function wpt_get_live_preview_transient_key( $table_id ) {
		return 'wpt_lp_' . get_current_user_id() . '_' . absint( $table_id );
	}
}

if ( ! function_exists( 'wpt_get_live_preview_url' ) ) {
	/**
	 * Build the direct live preview URL for modal embed or standalone tab viewing.
	 *
	 * @param int  $table_id Product table post ID.
	 * @param bool $embed    Whether to enable embedded preview mode.
	 * @return string
	 */
	function wpt_get_live_preview_url( $table_id, $embed = true ) {
		$args = array(
			'wpt_live_preview' => '1',
			'wpt_table_id'     => absint( $table_id ),
		);
		if ( $embed ) {
			$args['wpt_embed_preview'] = '1';
		}
		return add_query_arg( $args, home_url( '/' ) );
	}
}

if ( ! function_exists( 'wpt_activate_live_preview_context' ) ) {
	/**
	 * Override table metadata, title, and Pro CSS cache in memory from the current
	 * user's unsaved preview transient without touching live database post meta.
	 *
	 * @param int $table_id Product table post ID.
	 * @return void
	 */
	function wpt_activate_live_preview_context( $table_id ) {
		$table_id = absint( $table_id );
		if ( ! $table_id || ! is_user_logged_in() || ! current_user_can( 'edit_post', $table_id ) ) {
			return;
		}

		$preview_payload = get_transient( wpt_get_live_preview_transient_key( $table_id ) );
		if ( ! is_array( $preview_payload ) || empty( $preview_payload['meta'] ) || ! is_array( $preview_payload['meta'] ) ) {
			return;
		}

		if ( isset( $GLOBALS['wpt_active_preview_context'] ) && (int) ( $GLOBALS['wpt_active_preview_context']['table_id'] ?? 0 ) === $table_id ) {
			$GLOBALS['wpt_active_preview_context'] = array(
				'table_id' => $table_id,
				'title'    => $preview_payload['title'] ?? '',
				'meta'     => $preview_payload['meta'],
			);
			return;
		}

		$GLOBALS['wpt_active_preview_context'] = array(
			'table_id' => $table_id,
			'title'    => $preview_payload['title'] ?? '',
			'meta'     => $preview_payload['meta'],
		);

		// Bypass saved Design inline CSS transient so Pro generates live CSS from unsaved table_style.
		add_filter( 'pre_transient_wpt_css_transient_' . $table_id, '__return_false' );

		add_filter(
			'get_post_metadata',
			function ( $value, $object_id, $meta_key, $single ) {
				$ctx = $GLOBALS['wpt_active_preview_context'] ?? null;
				if ( ! $ctx || (int) $object_id !== (int) $ctx['table_id'] || ! $meta_key ) {
					return $value;
				}
				if ( array_key_exists( $meta_key, $ctx['meta'] ) ) {
					$override = $ctx['meta'][ $meta_key ];
					return $single ? array( $override ) : array( $override );
				}
				return $value;
			},
			10,
			4
		);

		add_filter(
			'the_title',
			function ( $title, $post_id = 0 ) {
				$ctx = $GLOBALS['wpt_active_preview_context'] ?? null;
				if ( $ctx && (int) $post_id === (int) $ctx['table_id'] && '' !== $ctx['title'] ) {
					return $ctx['title'];
				}
				return $title;
			},
			10,
			2
		);
	}
}

if ( ! function_exists( 'wpt_strip_embed_preview_bloat' ) ) {
	/**
	 * Remove admin bar, emojis, and external Google Font stylesheets inside embed preview
	 * to speed up iframe rendering while keeping theme, WooCommerce, and WPT styles intact.
	 *
	 * @return void
	 */
	function wpt_strip_embed_preview_bloat() {
		wp_dequeue_style( 'admin-bar' );
		wp_dequeue_script( 'admin-bar' );
		wp_dequeue_script( 'wc-cart-fragments' );
		wp_dequeue_script( 'wp-embed' );
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'classic-theme-styles' );
		wp_dequeue_style( 'global-styles' );

		remove_action( 'wp_head', '_admin_bar_bump_cb' );
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'rest_output_link_wp_head' );

		global $wp_styles, $wp_scripts;
		if ( isset( $wp_styles ) && is_object( $wp_styles ) && ! empty( $wp_styles->queue ) ) {
			foreach ( (array) $wp_styles->queue as $handle ) {
				$registered = $wp_styles->registered[ $handle ] ?? null;
				$src        = $registered && ! empty( $registered->src ) ? $registered->src : '';
				if (
					false !== strpos( $src, 'fonts.googleapis.com' ) ||
					false !== strpos( $handle, 'chaty' ) ||
					false !== strpos( $src, '/plugins/chaty/' ) ||
					0 === strpos( $handle, 'wc-blocks-' )
				) {
					wp_dequeue_style( $handle );
				}
			}
		}

		if ( isset( $wp_scripts ) && is_object( $wp_scripts ) && ! empty( $wp_scripts->queue ) ) {
			foreach ( (array) $wp_scripts->queue as $handle ) {
				$registered = $wp_scripts->registered[ $handle ] ?? null;
				$src        = $registered && ! empty( $registered->src ) ? $registered->src : '';
				if ( false !== strpos( $handle, 'chaty' ) || false !== strpos( $src, '/plugins/chaty/' ) ) {
					wp_dequeue_script( $handle );
				}
			}
		}
	}
}

if ( ! function_exists( 'wpt_handle_live_preview_request' ) ) {
	/**
	 * Handle single-step direct live preview requests (?wpt_live_preview=1&wpt_table_id=...)
	 * with zero canonical redirects and non-destructive unsaved metadata overrides.
	 *
	 * @return void
	 */
	function wpt_handle_live_preview_request() {
		if ( empty( $_GET['wpt_live_preview'] ) ) {
			return;
		}

		$table_id = absint( $_GET['wpt_table_id'] ?? 0 );
		$post_obj = $table_id ? get_post( $table_id ) : null;
		if ( ! $post_obj || 'wpt_product_table' !== $post_obj->post_type || ! is_user_logged_in() || ! current_user_can( 'edit_post', $table_id ) ) {
			wp_die( esc_html__( 'You do not have permission to preview this product table.', 'woo-product-table' ), 403 );
		}

		if ( 'POST' === strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) ) ) ) {
			$nonce = sanitize_text_field( wp_unslash( $_POST['wpt_shortcode_nonce_value'] ?? '' ) );
			if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, wpt_get_metabox_nonce_action() ) ) {
				wp_die( esc_html__( 'Preview security verification failed. Please reload the editor and try again.', 'woo-product-table' ), 403 );
			}

			$raw_title     = sanitize_text_field( wp_unslash( $_POST['post_title'] ?? '' ) );
			$preview_title = ( '' !== trim( $raw_title ) && 'Auto Draft' !== $raw_title )
				? $raw_title
				: ( ( 'Auto Draft' !== $post_obj->post_title && '' !== trim( $post_obj->post_title ) ) ? $post_obj->post_title : __( 'Untitled Product Table', 'woo-product-table' ) );

			$parsed_meta = wpt_parse_table_meta_from_request( $table_id, $post_obj );

			// Capture Pro custom-field filter meta if submitted alongside standard table tabs.
			if ( isset( $_POST['_cf_filter'] ) && is_array( $_POST['_cf_filter'] ) ) {
				$parsed_meta['_cf_filter'] = array_map( 'sanitize_text_field', wp_unslash( $_POST['_cf_filter'] ) );
			} else {
				$parsed_meta['_cf_filter'] = false;
			}
			if ( isset( $_POST['text_data'] ) && is_array( $_POST['text_data'] ) ) {
				$parsed_meta['_cf_filter_text_data'] = array_map( 'sanitize_text_field', wp_unslash( $_POST['text_data'] ) );
			} else {
				$parsed_meta['_cf_filter_text_data'] = false;
			}

			set_transient(
				wpt_get_live_preview_transient_key( $table_id ),
				array(
					'title' => $preview_title,
					'meta'  => $parsed_meta,
				),
				30 * MINUTE_IN_SECONDS
			);
		}

		wpt_activate_live_preview_context( $table_id );

		// Bypass canonical redirects and auto-draft 404 handling for authorized previews.
		remove_action( 'template_redirect', 'redirect_canonical' );

		global $wp_query, $post;
		$post = $post_obj;
		setup_postdata( $post );
		$wp_query->post              = $post_obj;
		$wp_query->posts             = array( $post_obj );
		$wp_query->post_count        = 1;
		$wp_query->found_posts       = 1;
		$wp_query->current_post      = -1;
		$wp_query->queried_object    = $post_obj;
		$wp_query->queried_object_id = $table_id;
		$wp_query->is_singular       = true;
		$wp_query->is_single         = true;
		$wp_query->is_404            = false;

		status_header( 200 );
		nocache_headers();

		if ( ! empty( $_GET['wpt_embed_preview'] ) ) {
			show_admin_bar( false );
			add_action( 'wp_enqueue_scripts', 'wpt_strip_embed_preview_bloat', 999 );
		}

		$template = WPT_DIR_BASE . 'templates/table-preview.php';
		if ( is_file( $template ) ) {
			include $template;
			exit;
		}
	}
}
add_action( 'template_redirect', 'wpt_handle_live_preview_request', 0 );
