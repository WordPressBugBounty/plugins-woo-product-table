<?php
/**
 * All metabox will control from here
 * This page added at 4.1.1 date: 19.1.2019
 * 
 * @since 4.1.1
 * @author Saiful Islam<codersaiful@gmail.com>
 */

if( ! function_exists( 'wpt_shortcode_metabox' ) ){

    /**
     * Our total metabox or register_meta_box_cb will controll from here. 
     * 
     * @since 4.1.1
     */
    function wpt_shortcode_metabox(){

        add_meta_box( 'wpt_shortcode_configuration_metabox_id', 'Table Modification', 'wpt_shortcode_configuration_metabox_render', 'wpt_product_table', 'normal' ); //Added at 4.1.4
        //add_meta_box( 'wpt_column_panel_metabox_id', __( 'Available Columns', 'woo-product-table' ), 'wpt_column_panel_metabox_render', 'wpt_product_table', 'side', 'low' ); //Added at 4.1.4
        
    }
}

if( ! function_exists( 'wpt_render_inline_shortcode_box' ) ){
    /**
     * Render Shortcode card directly beside Title field via edit_form_after_title
     * so Title and Shortcode sit cleanly side-by-side above Table Modification.
     */
    function wpt_render_inline_shortcode_box( $post ){
        if ( ! isset( $post->post_type ) || 'wpt_product_table' !== $post->post_type ) {
            return;
        }
        ?>
        <div id="wpt_shortcode_metabox_id" class="wpt-top-shortcode-card">
            <div class="inside">
                <?php wpt_shortcode_metabox_render(); ?>
            </div>
        </div>
        <?php
    }
}
add_action( 'edit_form_after_title', 'wpt_render_inline_shortcode_box' );

if( ! function_exists( 'wpt_remove_publish_metabox' ) ){
    /**
     * Ensure default WordPress Publish metabox is always removed on product table edit screen.
     */
    function wpt_remove_publish_metabox(){
        remove_meta_box( 'submitdiv', 'wpt_product_table', 'side' );
    }
}
add_action( 'add_meta_boxes_wpt_product_table', 'wpt_remove_publish_metabox', 99 );

if( ! function_exists( 'wpt_product_table_screen_layout_columns' ) ){
    /**
     * Restrict Product Table post edit screen to a clean single full-width column.
     */
    function wpt_product_table_screen_layout_columns( $columns ){
        $columns['wpt_product_table'] = 1;
        return $columns;
    }
}
add_filter( 'screen_layout_columns', 'wpt_product_table_screen_layout_columns' );

if( ! function_exists( 'wpt_product_table_single_column_layout' ) ){
    /**
     * Force 1-column layout so no blank sidebar space remains after removing Publish box.
     */
    function wpt_product_table_single_column_layout(){
        return 1;
    }
}
add_filter( 'get_user_option_screen_layout_wpt_product_table', 'wpt_product_table_single_column_layout' );

if( ! function_exists( 'wpt_force_publish_status_on_save' ) ){
    /**
     * Automatically publish product tables when saved via the Table Editor form
     * (preserving auto-draft on initial page load so default tab values still populate).
     */
    function wpt_force_publish_status_on_save( $data, $postarr ){
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return $data;
        }
        if ( ! isset( $data['post_type'] ) || 'wpt_product_table' !== $data['post_type'] ) {
            return $data;
        }
        $nonce = sanitize_text_field( wp_unslash( $_POST['wpt_shortcode_nonce_value'] ?? '' ) );
        if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, plugin_basename( __FILE__ ) ) ) {
            return $data;
        }

        $ptype = get_post_type_object( 'wpt_product_table' );
        if ( $ptype && isset( $ptype->cap->publish_posts ) && current_user_can( $ptype->cap->publish_posts ) ) {
            if ( isset( $data['post_status'] ) && in_array( $data['post_status'], array( 'auto-draft', 'draft', 'pending' ), true ) ) {
                $data['post_status'] = 'publish';
            }
        }

        return $data;
    }
}
add_filter( 'wp_insert_post_data', 'wpt_force_publish_status_on_save', 10, 2 );

if( ! function_exists( 'wpt_column_panel_metabox_render' ) ){

    /**
     * HAS BEEN REMOVED
     * it was removed from 4.1.4
     * It's a Deprecated function. Now it's not using.
     * 
     * This function showing column panel 
     * 
     * @since 2.7.8.1
     * @deprecated version 4.1.4
     */
    function wpt_column_panel_metabox_render(){

        global $post;

        /**
         * Filter Hook was not working from theme's function file, so need this filter inside function
         */
        WPT_Product_Table::$columns_array = apply_filters( 'wpto_default_column_arr', WPT_Product_Table::$columns_array );
        WPT_Product_Table::$default_enable_columns_array = apply_filters( 'wpto_default_enable_column_arr', WPT_Product_Table::$default_enable_columns_array );
        
        $default_enable_array = WPT_Product_Table::$default_enable_columns_array;
        $columns_array = WPT_Product_Table::$columns_array;
        $for_add =  $meta_column_array = $updated_columns_array = get_post_meta( $post->ID, 'column_array', true );
        if( ! $meta_column_array && empty( $meta_column_array ) ){
            $for_add = $updated_columns_array = WPT_Product_Table::$columns_array;
        }
        if( $updated_columns_array && !empty( $updated_columns_array ) && !empty( $columns_array ) ){
            $columns_array = array_merge( $columns_array, $updated_columns_array );
        }
        ksort($columns_array);
//        $meta_enable_column_array = get_post_meta( $post->ID, 'enabled_column_array', true );
//        if( $meta_enable_column_array && !empty( $meta_enable_column_array ) && !empty( $columns_array ) ){
//            $columns_array = array_merge($meta_enable_column_array,$columns_array);
//        }
//
//        $column_settings = get_post_meta( $post->ID, 'column_settings', true ); 
//        if( empty( $column_settings ) ){
//            $column_settings = array();
//        }
//        $additional_collumn = array_diff(array_keys($for_add), array_keys( WPT_Product_Table::$columns_array ));

        ?>
        <div class="section">
            <p><?php echo esc_html__( 'Available columns for WOO Product Table. Add them in your table to enable column.', 'woo-product-table' ); ?></p>
            <ul id="wpt_column_sortable">
                <?php foreach( $columns_array as $keyword => $title ){ ?>
                <li data-column_key = "<?php echo esc_attr( $keyword ); ?>"><?php echo esc_html( $title ); ?></li>
                <?php } ?>
            </ul>
        </div>
        <?php
    }
    
}

if( ! function_exists( 'wpt_shortcode_metabox_render' ) ){

    function wpt_shortcode_metabox_render(){
        global $post;
        $curent_post_id = $post->ID;
        $raw_title = html_entity_decode( wp_strip_all_tags( (string) $post->post_title ), ENT_QUOTES, 'UTF-8' );
        $post_title = preg_replace( '/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', '', $raw_title );
        $post_title = trim( preg_replace( '/\s+/', ' ', $post_title ) );
        $is_published = isset( $post->post_status ) && 'publish' === $post->post_status;
        ?>
        <div class="wpt-shortcode-card-head">
            <span class="wpt-shortcode-card-label">
                <?php esc_html_e( 'Shortcode', 'woo-product-table' ); ?>
                <span class="wpt-shortcode-id-pill">#<?php echo esc_html( absint( $curent_post_id ) ); ?></span>
            </span>
            <span class="wpt-shortcode-quick-links">
                <button type="button" id="wpt-top-preview-btn" class="wpt-shortcode-preview-btn" title="<?php esc_attr_e( 'Open Live Table Preview', 'woo-product-table' ); ?>">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                    <span><?php esc_html_e( 'Preview', 'woo-product-table' ); ?></span>
                </button>
                <span aria-hidden="true">·</span>
                <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=page' ) ); ?>"><?php esc_html_e( 'Create new page', 'woo-product-table' ); ?></a>
                <span aria-hidden="true">·</span>
                <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>"><?php esc_html_e( 'All Pages', 'woo-product-table' ); ?></a>
            </span>
        </div>

        <div class="wpt-shortcode-box-inside">
            <input type="text" value="[Product_Table id='<?php echo esc_attr( absint( $curent_post_id ) ); ?>' name='<?php echo esc_attr( $post_title ); ?>']" class="wpt_auto_select_n_copy wpt_meta_box_shortcode mb-text-input mb-field" id="wpt_metabox_copy_content" readonly>
            <a class="button button-primary wpt_copy_button_metabox" data-target_id="wpt_metabox_copy_content"><?php esc_html_e( 'Copy', 'woo-product-table' ); ?></a>
            <p class="wpt_metabox_copy_content"></p>
        </div>

        <p class="wpt-shorcode-render-box">
            <?php if ( ! $is_published ) : ?>
                <strong><?php esc_html_e( 'First Save Product Table', 'woo-product-table' ); ?></strong> <?php esc_html_e( 'and copy this shortcode to paste into any page.', 'woo-product-table' ); ?>
            <?php else : ?>
                <?php esc_html_e( 'Copy and paste this shortcode into any page or post to display the table.', 'woo-product-table' ); ?>
            <?php endif; ?>
        </p>

        <?php
    }
}


if( ! function_exists( 'wpt_shortcode_configuration_metabox_render' ) ){

    //Now start metabox for shortcode Generator
    function wpt_shortcode_configuration_metabox_render(){
        global $post;
        /**
         * Filter Hook was not working from theme's function file, so need this filter inside function
         */
        WPT_Product_Table::$columns_array = apply_filters( 'wpto_default_column_arr', WPT_Product_Table::$columns_array );
        WPT_Product_Table::$default_enable_columns_array = apply_filters( 'wpto_default_enable_column_arr', WPT_Product_Table::$default_enable_columns_array );
        ?>
        <input type="hidden" name="wpt_shortcode_nonce_value" value="<?php echo esc_attr( wp_create_nonce( plugin_basename( __FILE__ ) ) ); ?>" />
        <?php 
        include __DIR__ . '/post_metabox_form.php';
        ?> 
        <br style="clear: both;">
        <?php
    }
}

/**
 * To remove unnecessary array index,
 * Actually when we are saving data in Database, It's saving a huge empty value
 * 
 * So I would like to remvoe empty array 
 * 
 * ************************
 * CURRENT STATUS
 * ************************
 * Curently it's inactivated, I would like enable later. because, if i
 * enable it, I have to check all situation after enable.
 * please check in this file.
 * 
 * 
 * @since 3.0.4.1
 * 
 *
 * @param Array $array  Full array of submission
 * @return Array
 */
function wpt_array_filter_recursive($array) {

    foreach( $array as $key => &$value ) {
       if( empty( $value ) ) {
          unset( $array[$key] );
       }
       else{
          if( is_array( $value ) ) {
             $value = wpt_array_filter_recursive( $value );
             if ( empty( $value ) ) {
                unset( $array[$key] );
             }
          }
       }
    }
 
    return $array;
 }

add_filter('redirect_post_location', 'wpt_redirect_after_save', 10, 2);

/**
 * actually redirect to last active tab, we will use this. 
 * See from post_metabox.php file and admin.js file 
 * using: setLastActiveTab(tabName); from js code
 * 
 * value taken from <input type="text" name="wpt_last_active_tab" id="wpt-last-active-tab" value=""> file post_metabox_form.php 
 * 
 * @since 3.4.8.0
 * @link https://github.com/codersaiful/woo-product-table/issues/321
 * 
 * Redirects the user after saving a post based on specific conditions.
 * @author Saiful Islam <codersaiful@gmail.com>
 *
 * @param string $location The URL to redirect to.
 * @param int $post_id The ID of the post being saved.
 * @return string The updated redirect URL.
 */
function wpt_redirect_after_save($location, $post_id) {

    $nonce = sanitize_text_field(wp_unslash($_POST['wpt_shortcode_nonce_value'] ?? ''));
    if ( empty($nonce) || ! wp_verify_nonce( $nonce, plugin_basename(__FILE__) ) ) {
        return $location;
    }

    $wpt_last_active_tab = sanitize_text_field( wp_unslash( $_POST['wpt_last_active_tab'] ?? 'column_settings' ) );
    if( empty( $wpt_last_active_tab ) ){
        $wpt_last_active_tab = 'column_settings';
    }

    // Check if it's the desired post type
    if ( get_post_type($post_id) == 'wpt_product_table' ) {
        // Append the desired anchor to the redirect location
        $location = add_query_arg('message', 'updated', $location);
        $location = add_query_arg('wpt_active_tab', $wpt_last_active_tab, $location);

        // Add nonce for tab validation in post_metabox_form.php
        $tab_nonce = wp_create_nonce( WPT_PLUGIN_FOLDER_NAME );
        $location = add_query_arg('_nonce', $tab_nonce, $location);
    }
    return $location;
}


if( ! function_exists( 'wpt_save_table_meta_from_request' ) ){

    /**
     * Sanitize and persist Product Table metabox configuration fields from POST request.
     *
     * @param int          $post_id Product table post ID.
     * @param WP_Post|null $post    Post object.
     * @return void
     */
    function wpt_save_table_meta_from_request( $post_id, $post = null ) {
        $post = $post ?: get_post( $post_id );
        $wpt_import_data = sanitize_text_field( wp_unslash( $_POST['wpt-import-data'] ?? '' ) );
        if( ! empty( $wpt_import_data ) ){
            /**
             * Do something, when something importing on Import Box
             * 
             * @Hooked wpt_importing_data admin/action-hook.php 10 (top side of this file)
             * 
             * @since 2.8.7.1
             * @by Saiful Islam
             * @Date 10.5.2021
             */
            do_action( 'wpto_import_data', $wpt_import_data, $post_id );
            if ( function_exists( 'wpt_get_live_preview_transient_key' ) ) {
                delete_transient( wpt_get_live_preview_transient_key( $post_id ) );
            }
            return;
        }

        /**
         * @Hook Action: wpto_on_save_post_before_update_meta
         * To change data Just before update_post_meta() of our Product Table Form Data
         * @since 6.1.0.5
         * @Hook_Version: 6.1.0.5
         */
        do_action( 'wpto_on_save_post_before_update_meta', $post_id );

        if ( ! function_exists( 'wpt_parse_table_meta_from_request' ) ) {
            return;
        }

        $parsed_meta = wpt_parse_table_meta_from_request( $post_id, $post );
        if ( ! is_array( $parsed_meta ) || count( $parsed_meta ) < 1 ) {
            return;
        }

        foreach ( $parsed_meta as $tab => $tab_data ) {
            update_post_meta( $post_id, $tab, $tab_data );
        }

        /**
         * @Hook Action: wpto_on_save_post
         * To change data when Form will save.
         * @since 6.1.0.5
         * @Hook_Version: 6.1.0.5
         */
        do_action( 'wpto_on_save_post', $post_id );

        if ( function_exists( 'wpt_get_live_preview_transient_key' ) ) {
            delete_transient( wpt_get_live_preview_transient_key( $post_id ) );
        }
    }
}

if( ! function_exists( 'wpt_shortcode_configuration_metabox_save_meta' ) ){

    function wpt_shortcode_configuration_metabox_save_meta( $post_id, $post ) { // save the data
        $nonce = sanitize_text_field( wp_unslash( $_POST['wpt_shortcode_nonce_value'] ?? '' ) );
        if ( empty($nonce) || ! wp_verify_nonce( $nonce, plugin_basename(__FILE__) ) ) {
            return;
        }

        wpt_save_table_meta_from_request( $post_id, $post );

        //flash rewrite rules
        flush_rewrite_rules();
    }
}
add_action( 'save_post', 'wpt_shortcode_configuration_metabox_save_meta', 10, 2 ); //

if( ! function_exists( 'wpt_render_live_preview_modal' ) ){
    /**
     * Render the Demo 1 Live Table Preview modal at root admin_footer level
     * on the Product Table editor screen to avoid metabox stacking issues.
     *
     * @return void
     */
    function wpt_render_live_preview_modal(){
        if ( ! function_exists( 'get_current_screen' ) ) {
            return;
        }
        $screen = get_current_screen();
        if ( ! $screen ) {
            return;
        }
        $is_table_screen = ( 'wpt_product_table' === $screen->post_type ) ||
                           ( strpos( $screen->id, 'wpt' ) !== false ) ||
                           ( strpos( $screen->id, 'woo-product-table' ) !== false );
        if ( ! $is_table_screen ) {
            return;
        }
        global $post;
        $table_id     = isset( $post->ID ) ? absint( $post->ID ) : absint( $_GET['post'] ?? 0 );
        $embed_url    = $table_id && function_exists( 'wpt_get_live_preview_url' ) ? wpt_get_live_preview_url( $table_id, true ) : '';
        $external_url = $table_id && function_exists( 'wpt_get_live_preview_url' ) ? wpt_get_live_preview_url( $table_id, false ) : '';
        $table_title  = $table_id ? get_the_title( $table_id ) : '';
        $clean_title  = preg_replace( '/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', '', $table_title );
        $shortcode    = $table_id ? sprintf( '[Product_Table id="%d" name="%s"]', $table_id, esc_attr( $clean_title ) ) : '';
        ?>
        <div id="wpt-live-preview-backdrop" class="wpt-lp-backdrop" data-embed-url="<?php echo esc_url( $embed_url ); ?>" data-external-url="<?php echo esc_url( $external_url ); ?>" role="dialog" aria-modal="true" aria-labelledby="wpt-lp-modal-heading" hidden>
            <div class="wpt-lp-modal">
                <div class="wpt-lp-head">
                    <div class="wpt-lp-head-left">
                        <span class="wpt-lp-head-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </span>
                        <h3 id="wpt-lp-modal-heading" class="wpt-lp-title">
                            <?php esc_html_e( 'Live Table Preview', 'woo-product-table' ); ?>
                            <span id="wpt-lp-table-title" class="wpt-lp-table-name"><?php echo $table_title ? '— ' . esc_html( $table_title ) : ''; ?></span>
                        </h3>
                    </div>
                    <button type="button" id="wpt-lp-close-btn" class="wpt-lp-close-btn" aria-label="<?php esc_attr_e( 'Close preview', 'woo-product-table' ); ?>">
                        &times;
                    </button>
                </div>

                <div class="wpt-lp-toolbar">
                    <div class="wpt-lp-toolbar-left">
                        <span id="wpt-lp-status" class="wpt-lp-status is-syncing">
                            <span class="wpt-lp-dot" aria-hidden="true"></span>
                            <span class="wpt-lp-status-text"><?php esc_html_e( 'Loading preview...', 'woo-product-table' ); ?></span>
                        </span>
                        <button type="button" id="wpt-lp-refresh-btn" class="wpt-lp-tool-btn">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/></svg>
                            <span><?php esc_html_e( 'Refresh Preview', 'woo-product-table' ); ?></span>
                        </button>
                    </div>

                    <div class="wpt-lp-toolbar-center">
                        <div class="wpt-lp-shortcode-pill" id="wpt-lp-shortcode-wrap" style="<?php echo empty( $shortcode ) ? 'display:none;' : ''; ?>">
                            <span class="wpt-lp-shortcode-tag"><?php esc_html_e( 'Shortcode', 'woo-product-table' ); ?></span>
                            <code id="wpt-lp-shortcode-val" class="wpt-lp-shortcode-code" title="<?php esc_attr_e( 'Click to copy shortcode', 'woo-product-table' ); ?>"><?php echo esc_html( $shortcode ); ?></code>
                            <button type="button" id="wpt-lp-copy-shortcode" class="wpt-lp-copy-btn" data-shortcode="<?php echo esc_attr( $shortcode ); ?>" title="<?php esc_attr_e( 'Copy shortcode to clipboard', 'woo-product-table' ); ?>">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                <span class="wpt-copy-text"><?php esc_html_e( 'Copy', 'woo-product-table' ); ?></span>
                            </button>
                        </div>
                    </div>

                    <div class="wpt-lp-toolbar-right">
                        <div class="wpt-lp-device-group" role="group" aria-label="<?php esc_attr_e( 'Preview device width', 'woo-product-table' ); ?>">
                            <button type="button" class="wpt-lp-device-btn active" data-device="desktop"><?php esc_html_e( 'Desktop', 'woo-product-table' ); ?></button>
                            <button type="button" class="wpt-lp-device-btn" data-device="tablet"><?php esc_html_e( 'Tablet', 'woo-product-table' ); ?></button>
                            <button type="button" class="wpt-lp-device-btn" data-device="mobile"><?php esc_html_e( 'Mobile', 'woo-product-table' ); ?></button>
                        </div>
                        <a href="<?php echo esc_url( $external_url ?: '#' ); ?>" id="wpt-lp-external-link" class="wpt-lp-tool-btn" target="_blank" rel="noopener noreferrer">
                            <span><?php esc_html_e( 'Open in New Tab', 'woo-product-table' ); ?> &nearr;</span>
                        </a>
                    </div>
                </div>

                <div class="wpt-lp-stage">
                    <div id="wpt-lp-viewport" class="wpt-lp-viewport is-desktop">
                        <div id="wpt-lp-loading" class="wpt-lp-loading">
                            <span class="wpt-lp-spinner" aria-hidden="true"></span>
                            <span id="wpt-lp-loading-text"><?php esc_html_e( 'Rendering live table preview...', 'woo-product-table' ); ?></span>
                        </div>
                        <iframe id="wpt-lp-iframe" name="wpt_lp_iframe" class="wpt-lp-iframe" title="<?php esc_attr_e( 'Woo Product Table Live Preview', 'woo-product-table' ); ?>"></iframe>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
add_action( 'admin_footer', 'wpt_render_live_preview_modal' );
