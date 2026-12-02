
<!-- Add new Custom Column (Demo 1: Twin Left-Rail Picker - Table-less) -->
<div class="add_new_col_wrapper wpt-twin-modal" data-device="">
    <div class="section ultraaddons-panel add_new_column wpt-twin-panel">

        <?php
        $is_pro_active       = wpt_is_pro();
        $default_column_type = $is_pro_active ? 'custom_field' : 'taxonomy';

        $add_new_col_type = array(
            'taxonomy' => __( 'Taxonomy', 'woo-product-table' ),
            'default'  => __( 'Type None', 'woo-product-table' ),
        );

        if ( $is_pro_active ) {
            $add_new_col_type = array(
                'custom_field' => __( 'Custom Field', 'woo-product-table' ),
                'taxonomy'     => __( 'Taxonomy', 'woo-product-table' ),
                'default'      => __( 'Type None', 'woo-product-table' ),
            );
        } else {
            $add_new_col_type[] = __( 'Custom Field', 'woo-product-table' );
            $add_new_col_type[] = __( 'Blank', 'woo-product-table' );
            $add_new_col_type[] = __( 'Advance Custom Field', 'woo-product-table' );
            $add_new_col_type[] = __( 'Action Hooks', 'woo-product-table' );
            $add_new_col_type[] = __( 'Array type Custom Field', 'woo-product-table' );
            $add_new_col_type[] = __( 'Audio File Type', 'woo-product-table' );
            $add_new_col_type[] = __( 'All Type Content', 'woo-product-table' );
        }

        $add_new_col_type = apply_filters( 'wpto_addnew_col_arr', $add_new_col_type, $columns_array, $column_settings, $post );

        $fallback_doc_url = 'https://wooproducttable.com/docs/doc/table-options/add-new-custom-column-in-woo-product-table/';

        $type_meta_map = array(
            'taxonomy'         => array(
                'desc'      => __( 'Display categories, tags, brands, or WooCommerce product attributes.', 'woo-product-table' ),
                'ph'        => 'product_brand',
                'doc'       => 'https://wooproducttable.com/docs/doc/table-options/add-custom-taxonomy-as-table-column/',
                'doc_title' => __( 'Taxonomy', 'woo-product-table' ),
            ),
            'custom_field'     => array(
                'desc'      => __( 'Display any post meta or WooCommerce custom field key directly.', 'woo-product-table' ),
                'ph'        => '_custom_meta',
                'doc'       => 'https://wooproducttable.com/docs/doc/table-options/add-new-column-using-custom-field/',
                'doc_title' => __( 'Custom Field', 'woo-product-table' ),
            ),
            'default'          => array(
                'desc'      => __( 'Empty container column where you can group multiple sub-items together.', 'woo-product-table' ),
                'ph'        => 'custom_group',
                'doc'       => 'https://wooproducttable.com/docs/doc/table-options/select-multiple-inner-items/',
                'doc_title' => __( 'Type None (Inner Items)', 'woo-product-table' ),
            ),
            'acf'              => array(
                'desc'      => __( 'Display Advanced Custom Fields (ACF) values, download files, images, or URLs.', 'woo-product-table' ),
                'ph'        => 'acf_field_name',
                'doc'       => 'https://wooproducttable.com/docs/doc/table-options/how-to-download-file-in-column-using-acf/',
                'doc_title' => __( 'ACF', 'woo-product-table' ),
            ),
            'audio'            => array(
                'desc'      => __( 'Play product audio tracks stored in an ACF audio field or file URL.', 'woo-product-table' ),
                'ph'        => 'audio_file',
                'doc'       => 'https://wooproducttable.com/docs/doc/tutorials/how-to-create-a-audio-table-using-woo-product-table/',
                'doc_title' => __( 'Audio Type', 'woo-product-table' ),
            ),
            'all_content'      => array(
                'desc'      => __( 'Universal rich-content column supporting shortcodes, HTML, and dynamic product tags.', 'woo-product-table' ),
                'ph'        => 'custom_content',
                'doc'       => 'https://wooproducttable.com/docs/doc/advance-uses/add-multiple-content-column/',
                'doc_title' => __( 'All Type Content', 'woo-product-table' ),
            ),
            'single_variation' => array(
                'desc'      => __( 'Display a specific WooCommerce variation attribute inside a dedicated column.', 'woo-product-table' ),
                'ph'        => 'attribute_pa_color',
                'doc'       => 'https://wooproducttable.com/docs/doc/table-options/show-variation-name-in-a-single-column/',
                'doc_title' => __( 'Single Variation', 'woo-product-table' ),
            ),
            'blank'            => array(
                'desc'      => __( 'Empty developer column wired to WordPress action hooks for custom PHP output.', 'woo-product-table' ),
                'ph'        => 'custom_blank_col',
                'doc'       => 'https://wooproducttable.com/docs/doc/advance-uses/how-to-add-custom-column-using-action-and-filter-hooks/',
                'doc_title' => __( 'Blank / Hook Column', 'woo-product-table' ),
            ),
            'hook_action'      => array(
                'desc'      => __( 'Execute a WooCommerce or WordPress do_action hook inside every table row.', 'woo-product-table' ),
                'ph'        => 'custom_hook_col',
                'doc'       => 'https://wooproducttable.com/docs/doc/advance-uses/action-hook-column/',
                'doc_title' => __( 'Action Hooks', 'woo-product-table' ),
            ),
            'array'            => array(
                'desc'      => __( 'Extract nested values from serialized array custom fields via comma-separated keys.', 'woo-product-table' ),
                'ph'        => 'array_meta_col',
                'doc'       => 'https://wooproducttable.com/docs/doc/table-options/add-new-column-using-custom-field/',
                'doc_title' => __( 'Array Custom Field', 'woo-product-table' ),
            ),
            'player-multi'     => array(
                'desc'      => __( 'Render a clean HTML5 audio player bar from an ACF audio file or audio URL field.', 'woo-product-table' ),
                'ph'        => 'audio_file',
                'doc'       => 'https://wooproducttable.com/docs/doc/tutorials/create-an-audio-player-table/',
                'doc_title' => __( 'Player 2', 'woo-product-table' ),
            ),
        );

        $default_meta       = $type_meta_map[ $default_column_type ] ?? $type_meta_map['taxonomy'];
        $default_type_label = isset( $add_new_col_type[ $default_column_type ] ) ? $add_new_col_type[ $default_column_type ] : __( 'Taxonomy', 'woo-product-table' );
        ?>

        <!-- Modal Header -->
        <div class="wpt-twin-head">
            <div class="wpt-twin-head-left">
                <span class="wpt-twin-head-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </span>
                <div>
                    <h3 class="wpt-twin-title"><?php echo esc_html__( 'Add Custom Column', 'woo-product-table' ); ?></h3>
                    <p class="wpt-twin-subtitle"><?php echo esc_html__( 'Pick a column type on the left, then name your column on the right', 'woo-product-table' ); ?></p>
                </div>
            </div>
            <button type="button" class="wpt-modal-close-btn" aria-label="<?php esc_attr_e( 'Close', 'woo-product-table' ); ?>">&times;</button>
        </div>

        <!-- Twin Split Body: Left Type Rail + Right Form Workspace -->
        <div class="wpt-twin-split">
            <aside class="wpt-twin-rail" aria-label="<?php esc_attr_e( 'Column Types', 'woo-product-table' ); ?>">
                <div class="wpt-twin-rail-title"><?php esc_html_e( 'Column Type', 'woo-product-table' ); ?></div>
                <div class="custom-select-box-wrapper">
                    <input type="hidden" class="custom-select-box-input" id="selected_column_type" value="<?php echo esc_attr( $default_column_type ); ?>">
                    <?php
                    if ( is_array( $add_new_col_type ) && count( $add_new_col_type ) > 1 ) {
                        echo '<div class="wpt-custom-select-boxes">';
                        foreach ( $add_new_col_type as $an_key => $an_val ) {
                            $disable      = is_numeric( $an_key ) ? 'disabled' : '';
                            $active_class = ( $an_key == $default_column_type ) ? 'active' : '';
                            $meta         = $type_meta_map[ $an_key ] ?? array(
                                'desc' => __( 'Custom column data source.', 'woo-product-table' ),
                                'ph'   => 'custom_column',
                                'doc'  => $fallback_doc_url,
                            );
                            ?>
                            <div class="wpt-custom-select-box <?php echo esc_attr( $disable ); ?> <?php echo esc_attr( $active_class ); ?>"
                                 data-value="<?php echo esc_attr( $an_key ); ?>"
                                 data-desc="<?php echo esc_attr( $meta['desc'] ); ?>"
                                 data-ph="<?php echo esc_attr( $meta['ph'] ); ?>"
                                 data-doc="<?php echo esc_attr( $meta['doc'] ); ?>"><?php echo esc_html( $an_val ); ?></div>
                            <?php
                        }
                        echo '</div>';
                    }
                    ?>
                </div>
            </aside>

            <div class="wpt-twin-workspace">
                <div class="wpt-twin-type-banner">
                    <div class="wpt-twin-banner-copy">
                        <strong id="wpt-twin-type-title"><?php echo esc_html( $default_type_label ); ?></strong>
                        <span id="wpt-twin-type-desc"><?php echo esc_html( $default_meta['desc'] ); ?></span>
                    </div>
                    <a href="<?php echo esc_url( $default_meta['doc'] ); ?>" target="_blank" rel="noopener noreferrer" id="wpt-twin-type-doc" class="wpt-twin-guide-link">
                        <?php esc_html_e( 'Guide', 'woo-product-table' ); ?> &rarr;
                    </a>
                </div>

                <div class="wpt-twin-fields">
                    <div class="wpt-custom-field">
                        <label for="wpt-new-col-label"><?php echo esc_html__( 'Column Label', 'woo-product-table' ); ?></label>
                        <input id="wpt-new-col-label" class="and_new_column_label wpt_data_filed_atts column-label ua_input" type="text" placeholder="<?php esc_attr_e( 'e.g. Brand', 'woo-product-table' ); ?>" />
                        <span class="wpt-field-helper"><?php esc_html_e( 'Heading shown in the frontend table header', 'woo-product-table' ); ?></span>
                    </div>
                    <div class="wpt-custom-field">
                        <label for="wpt-new-col-key"><?php echo esc_html__( 'Column Keyword', 'woo-product-table' ); ?> <span class="wpt-req-mark">*</span></label>
                        <input id="wpt-new-col-key" class="and_new_column_key wpt_data_filed_atts column-keyword ua_input" type="text" placeholder="e.g. <?php echo esc_attr( $default_meta['ph'] ); ?>" />
                        <span class="wpt-field-helper"><?php esc_html_e( 'Exact taxonomy slug, meta key, or unique column identifier', 'woo-product-table' ); ?></span>
                    </div>
                </div>

                <details class="wpt-twin-docs-accordion">
                    <summary><?php esc_html_e( 'All Tutorial Links', 'woo-product-table' ); ?> &#9662;</summary>
                    <div class="add-new-column-doc">
                        <?php
                        wpt_doc_link( $fallback_doc_url, __( 'Custom Column Overview', 'woo-product-table' ) );
                        $seen_docs = array( $fallback_doc_url => true );
                        foreach ( $type_meta_map as $type_meta ) {
                            if ( empty( $type_meta['doc'] ) || isset( $seen_docs[ $type_meta['doc'] ] ) ) {
                                continue;
                            }
                            $seen_docs[ $type_meta['doc'] ] = true;
                            wpt_doc_link( $type_meta['doc'], $type_meta['doc_title'] );
                        }
                        ?>
                    </div>
                </details>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="wpt-custom-footer">
            <span class="wpt-custom-target-badge"><?php esc_html_e( 'Device:', 'woo-product-table' ); ?> <strong id="wpt-custom-device-label"><?php esc_html_e( 'Default', 'woo-product-table' ); ?></strong></span>
            <div class="wpt-custom-footer-actions">
                <button type="button" class="wpt-custom-cancel-btn"><?php esc_html_e( 'Cancel', 'woo-product-table' ); ?></button>
                <button class="wpt-btn wpt-btn-small wpt-has-icon add_new_column_button">
                    <span><i class="wpt-plus"></i></span>
                    <strong class="form-submit-text"><?php esc_html_e( 'Add New Column', 'woo-product-table' ); ?></strong>
                </button>
            </div>
        </div>
    </div>
</div>