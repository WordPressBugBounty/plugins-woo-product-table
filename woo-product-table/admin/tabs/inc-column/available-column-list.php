<?php 
$columns_array = apply_filters( 'wpto_final_column_arr', $columns_array );
$premium_column = [];

if( ! wpt_is_pro() ){
    $premium_column = [
        'category' => __('Category', 'woo-product-table'),
        'stock' => __('Stock', 'woo-product-table'),
        'total' => __('Total', 'woo-product-table'),
        'sku' => __('SKU', 'woo-product-table'),
        'message' => __('Short Message', 'woo-product-table'),
        'short_description' => __('Short Description', 'woo-product-table'),
        'shortcode' => __('Shortcode', 'woo-product-table'),
        'content' => __('Content', 'woo-product-table'),
        'audio_player' => __('Audio', 'woo-product-table'),
        'quick_qty' => __('Quick Qty', 'woo-product-table'), //Added at V7.0.9.0
        'variation_name' => __('Variation Name', 'woo-product-table'), //Added at V8.0.3.1
        'viewed' => __('Viewed', 'woo-product-table'), //Added at V8.0.1.0
        'toggle_description' => __('Toggle Description', 'woo-product-table'),
    ];
    $available_column_array = array_merge( $columns_array, $premium_column );
}else{
    $available_column_array = $columns_array;
}

$enabledd_column_array = is_array($meta_enable_column_array) && ! empty($meta_enable_column_array) ? $meta_enable_column_array : $default_enable_array;

asort($available_column_array);
$available_column_array = array_merge( $enabledd_column_array, $available_column_array );
$extra_character = [
    'action'             => 'add to cart, added, cart, checkout, buy now, purchase, order',
    'audio_player'       => 'audio, mp3, ogg, wav, music, song',
    'quick_qty'          => 'quantity, amount, count',
    'variation_name'     => 'variation, type, model',
    'viewed'             => 'view, seen, observed, watched',
    'category'           => 'category, categories, product category',
    'toggle_description' => 'toggle, show, hide, description, details',
    'stock'              => 'stock, availability, in stock, out of stock, backorder, pre-order',
    'total'              => 'total, total sales, sold, sold out',
    'sku'                => 'sku, stock keeping unit, product code',
    'message'            => 'message, note, comment',
    'short_description'  => 'short description, product details, overview',
    'quantity'           => 'quantity, amount, count, qty, minimum, maximum, min, max',
    'tick'               => 'tick, sign, tik, yes, no, true, false',
    'check'              => 'check,checkbox, yes, no, true, false, checked, unchecked',
];

$column_category_map = [
    'tick'               => 'commerce',
    'check'              => 'commerce',
    'action'             => 'commerce',
    'buy_link'           => 'commerce',
    'price'              => 'commerce',
    'quantity'           => 'commerce',
    'quick_qty'          => 'commerce',
    'total'              => 'commerce',
    'stock'              => 'commerce',
    'quick'              => 'commerce',
    'quick_view'         => 'commerce',
    'quoterequest'       => 'commerce',
    'wishlist'           => 'commerce',
    'product_title'      => 'details',
    'sku'                => 'details',
    'category'           => 'details',
    'tags'               => 'details',
    'attribute'          => 'details',
    'variations'         => 'details',
    'variation_name'     => 'details',
    'short_description'  => 'details',
    'description'        => 'details',
    'content'            => 'details',
    'toggle_description' => 'details',
    'weight'             => 'details',
    'length'             => 'details',
    'width'              => 'details',
    'height'             => 'details',
    'rating'             => 'details',
    'date'               => 'details',
    'modified_date'      => 'details',
    'product_id'         => 'details',
    'serial_number'      => 'details',
    'thumbnails'         => 'media',
    'audio_player'       => 'media',
    'video'              => 'media',
    'message'            => 'media',
    'shortcode'          => 'media',
    'viewed'             => 'media',
    'blank'              => 'media',
];

$column_descriptions = [
    'tick'               => __( 'Bulk selection checkbox', 'woo-product-table' ),
    'check'              => __( 'Selection checkbox column', 'woo-product-table' ),
    'thumbnails'         => __( 'Product image thumbnail', 'woo-product-table' ),
    'product_title'      => __( 'Product name & link', 'woo-product-table' ),
    'category'           => __( 'Assigned categories', 'woo-product-table' ),
    'tags'               => __( 'Product tag badges', 'woo-product-table' ),
    'sku'                => __( 'Unique SKU identifier', 'woo-product-table' ),
    'price'              => __( 'Regular & sale price', 'woo-product-table' ),
    'quantity'           => __( 'Quantity stepper input', 'woo-product-table' ),
    'quick_qty'          => __( 'Instant quantity control', 'woo-product-table' ),
    'total'              => __( 'Live line item total', 'woo-product-table' ),
    'stock'              => __( 'Inventory availability', 'woo-product-table' ),
    'action'             => __( 'Add to cart CTA button', 'woo-product-table' ),
    'buy_link'           => __( 'Direct purchase link', 'woo-product-table' ),
    'quick'              => __( 'Quick view popup trigger', 'woo-product-table' ),
    'quick_view'         => __( 'Quick view modal trigger', 'woo-product-table' ),
    'wishlist'           => __( 'Wishlist toggle button', 'woo-product-table' ),
    'quoterequest'       => __( 'Quote request action', 'woo-product-table' ),
    'rating'             => __( 'Star customer rating', 'woo-product-table' ),
    'short_description'  => __( 'Concise product summary', 'woo-product-table' ),
    'description'        => __( 'Full product details', 'woo-product-table' ),
    'content'            => __( 'Full editor content', 'woo-product-table' ),
    'toggle_description' => __( 'Expandable summary drawer', 'woo-product-table' ),
    'attribute'          => __( 'Product attributes list', 'woo-product-table' ),
    'variations'         => __( 'Inline variation selector', 'woo-product-table' ),
    'variation_name'     => __( 'Variation label & options', 'woo-product-table' ),
    'weight'             => __( 'Shipping weight value', 'woo-product-table' ),
    'length'             => __( 'Product length value', 'woo-product-table' ),
    'width'              => __( 'Product width value', 'woo-product-table' ),
    'height'             => __( 'Product height value', 'woo-product-table' ),
    'date'               => __( 'Publish date display', 'woo-product-table' ),
    'modified_date'      => __( 'Last updated date', 'woo-product-table' ),
    'product_id'         => __( 'Numeric WooCommerce ID', 'woo-product-table' ),
    'serial_number'      => __( 'Row serial counter', 'woo-product-table' ),
    'message'            => __( 'Shopper custom note input', 'woo-product-table' ),
    'shortcode'          => __( 'Embed inner shortcode', 'woo-product-table' ),
    'audio_player'       => __( 'Inline audio preview player', 'woo-product-table' ),
    'viewed'             => __( 'Product view counter', 'woo-product-table' ),
    'blank'              => __( 'Empty container for sub-items', 'woo-product-table' ),
];

$category_svg_icons = [
    'commerce' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>',
    'details'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>',
    'media'    => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>',
];

$total_preset_count = count( $available_column_array );
$has_pro_presets    = ! empty( $premium_column );
?>
<!-- Enable Active Column -->
<div class="add_switch_col_wrapper">
    <div class="section ultraaddons-panel add_new_column add_new_column_main_wrapper" data-device="<?php echo esc_attr( $_device_name ); ?>">

        <div class="section-header">
            <button id="wpt-add-preset-column" class="wpt-btn wpt-btn-small wpt-has-icon wpt-add-preset-column">
                <span><i class="wpt-plus"></i></span>
                <strong class="form-submit-text">Preset Column</strong>
            </button>
            <button id="wpt-add-new-custom-column-btn" class="wpt-btn wpt-btn-small wpt-has-icon wpt-add-new-custom-column-btn">
                <span><i class="wpt-plus-circle"></i></span>
                <strong class="form-submit-text">Custom Column</strong>
            </button>
            <div id="wpt-dropdown-container" class="wpt-dropdown-container wpt-spotlight-modal" style="display:none;">
                <div class="wpt-dropdown-container-insider wpt-spotlight-insider">
                    <div class="wpt-spotlight-search-hero">
                        <span class="wpt-spotlight-search-icon" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        </span>
                        <input type="text" id="wpt-search" placeholder="<?php esc_attr_e( 'Search preset columns by name, key, or feature...', 'woo-product-table' ); ?>" class="wpt-column-search-box" />
                        <span class="wpt-kbd-hint">ESC</span>
                        <button type="button" class="wpt-modal-close-btn" aria-label="<?php esc_attr_e( 'Close', 'woo-product-table' ); ?>">&times;</button>
                    </div>

                    <div class="wpt-preset-active-ribbon">
                        <span class="wpt-active-ribbon-label"><?php esc_html_e( 'Active:', 'woo-product-table' ); ?></span>
                        <div class="wpt-preset-active-chips"></div>
                    </div>

                    <div class="wpt-spotlight-body">
                        <aside class="wpt-spotlight-rail" aria-label="<?php esc_attr_e( 'Column categories', 'woo-product-table' ); ?>">
                            <button type="button" class="wpt-rail-btn active" data-filter="all">
                                <span><?php esc_html_e( 'All Columns', 'woo-product-table' ); ?></span>
                                <span class="wpt-rail-count"><?php echo esc_html( $total_preset_count ); ?></span>
                            </button>
                            <button type="button" class="wpt-rail-btn" data-filter="commerce">
                                <span><?php esc_html_e( 'Commerce', 'woo-product-table' ); ?></span>
                                <span class="wpt-rail-count">0</span>
                            </button>
                            <button type="button" class="wpt-rail-btn" data-filter="details">
                                <span><?php esc_html_e( 'Product Info', 'woo-product-table' ); ?></span>
                                <span class="wpt-rail-count">0</span>
                            </button>
                            <button type="button" class="wpt-rail-btn" data-filter="media">
                                <span><?php esc_html_e( 'Media & Extra', 'woo-product-table' ); ?></span>
                                <span class="wpt-rail-count">0</span>
                            </button>
                            <?php if ( $has_pro_presets ) : ?>
                                <button type="button" class="wpt-rail-btn wpt-rail-btn--pro" data-filter="premium">
                                    <span><?php esc_html_e( 'Pro Columns', 'woo-product-table' ); ?></span>
                                    <span class="wpt-rail-count"><?php echo esc_html( count( $premium_column ) ); ?></span>
                                </button>
                            <?php endif; ?>
                        </aside>

                        <div class="wpt-spotlight-grid-wrap">
                            <ul id="wpt-dropdown-list" class="wpt-dropdown-list">
                        <?php

                        foreach( $available_column_array as $keyword => $title ){

                            $updated_title = isset( $updated_columns_array[$keyword] ) ? $updated_columns_array[$keyword] : $title;

                            $enabled_class = '';
                            if( in_array( $keyword, array_keys( $enabledd_column_array ) ) ){
                                $enabled_class = 'item-enabled';
                            }

                            //eta specially pro badge dekhanor jonno ebong eta js er maddhome off kore dite hobe, jodi disabled thake
                            $premium = in_array( $keyword, array_keys( $premium_column ) ) ? 'premium' : '';
                            $col_cat = $column_category_map[ $keyword ] ?? 'media';
                            $col_desc = $column_descriptions[ $keyword ] ?? '';
                            $cat_icon = $category_svg_icons[ $col_cat ] ?? $category_svg_icons['media'];

                        ?>
                        <li class="switch-enable-item switch-enable-item-<?php echo esc_attr( $keyword . ' ' . $enabled_class . ' ' . $premium ); ?>"
                            data-category="<?php echo esc_attr( $col_cat ); ?>"
                            data-character="<?php echo esc_attr( $extra_character[$keyword] ?? '' ); ?>"
                            data-label="<?php echo esc_attr( $updated_title ); ?>"
                            title="<?php echo esc_attr( "key: $keyword & title: $updated_title" ); ?>"
                            data-column_keyword="<?php echo esc_attr( $keyword ); ?>">
                                <span class="wpt-preset-card-icon" aria-hidden="true"><?php echo $cat_icon; ?></span>
                                <span class="wpt-preset-card-body">
                                    <span class="wpt-preset-card-title"><?php echo esc_html( $updated_title ); ?></span>
                                    <span class="wpt-preset-card-sub">
                                        <i>[<?php echo esc_html( $keyword ); ?>]</i>
                                        <?php if ( ! empty( $col_desc ) ) : ?>
                                            <span class="wpt-preset-card-desc"><?php echo esc_html( $col_desc ); ?></span>
                                        <?php endif; ?>
                                    </span>
                                </span>
                        </li>
                        <?php }

                        ?>
                            </ul>
                            <div class="wpt-preset-empty" style="display:none;">
                                <?php esc_html_e( 'No matching columns found. Try a different keyword or category.', 'woo-product-table' ); ?>
                            </div>
                        </div>
                    </div>

                    <div class="wpt-spotlight-footer">
                        <span class="wpt-spotlight-summary"><?php esc_html_e( 'Click any card to add or remove columns', 'woo-product-table' ); ?></span>
                        <button type="button" class="wpt-modal-done-btn"><?php esc_html_e( 'Done', 'woo-product-table' ); ?></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
