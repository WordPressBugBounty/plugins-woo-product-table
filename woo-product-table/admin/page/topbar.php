<?php
/**
 * Modern Shared Top Header & Sub-Navigation Bar
 *
 * Appears at the top of all Woo Product Table admin pages and tabs.
 * Matches the unified Product Table Studio design (Image 1).
 *
 * @package WOO_PRODUCT_TABLE
 */

use WOO_PRODUCT_TABLE\Admin\Handle\Dashboard_Handler;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$GLOBALS['wpt_topbar_rendered'] = true;

// 1. Get Metrics & Versions
$metrics = class_exists( '\WOO_PRODUCT_TABLE\Admin\Handle\Dashboard_Handler' )
    ? Dashboard_Handler::get_metrics()
    : [
        'plugin_version' => defined( 'WPT_DEV_VERSION' ) ? WPT_DEV_VERSION : '6.1.4.0',
        'is_pro'         => defined( 'WPT_PRO_DEV_VERSION' ) || class_exists( '\WOO_Product_Table' ),
        'pro_version'    => defined( 'WPT_PRO_DEV_VERSION' ) ? WPT_PRO_DEV_VERSION : '',
    ];

$brand_logo = defined( 'WPT_BASE_URL' ) ? WPT_BASE_URL . 'assets/images/logo.png' : ( defined( 'WPT_ASSETS_URL' ) ? WPT_ASSETS_URL . 'images/logo.png' : '' );

// 2. Navigation URLs
$dashboard_url  = admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-dashboard' );
$all_tables_url = admin_url( 'edit.php?post_type=wpt_product_table' );
$new_table_url  = admin_url( 'post-new.php?post_type=wpt_product_table' );
$templates_url  = admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-templates' );
$settings_url   = admin_url( 'edit.php?post_type=wpt_product_table&page=woo-product-table-config' );
$ecosystem_url  = admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-ecosystem' );
$audit_url      = admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-free-store-audit' );
$browse_url     = admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-browse-plugins' );

// License & Pro info
$license_page_slug = 'woo-product-table-license';
if ( defined( 'WPT_EDD_LICENSE_PAGE' ) ) {
    $license_page_slug = WPT_EDD_LICENSE_PAGE;
}
$license_url = admin_url( 'edit.php?post_type=wpt_product_table&page=' . $license_page_slug );
$doc_url     = 'https://wooproducttable.com/documentation/';
$pricing_url = 'https://wooproducttable.com/pricing/?utm_source=topbar&utm_medium=button&utm_campaign=get_pro';

// 3. Determine Active Tab and Subtitle
global $current_screen, $pagenow;
$current_page      = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : '';
$current_post_type = isset( $_GET['post_type'] ) ? sanitize_text_field( wp_unslash( $_GET['post_type'] ) ) : ( isset( $GLOBALS['typenow'] ) ? $GLOBALS['typenow'] : '' );

$active_tab    = 'dashboard';
$page_subtitle = __( 'High-Converting Wholesale & Product Tables for WooCommerce', 'woo-product-table' );

if ( $current_page === 'wpt-dashboard' ) {
    $active_tab    = 'dashboard';
    $page_subtitle = __( 'High-Converting Wholesale & Product Tables for WooCommerce', 'woo-product-table' );
} elseif ( $current_page === 'wpt-templates' ) {
    $active_tab    = 'templates';
    $page_subtitle = __( 'Browse and import pre-built, high-converting product table templates', 'woo-product-table' );
} elseif ( $current_page === 'woo-product-table-config' ) {
    $active_tab    = 'settings';
    $page_subtitle = __( 'Configure global table behaviors, query defaults, and UI controls', 'woo-product-table' );
} elseif ( $current_page === 'wpt-ecosystem' ) {
    $active_tab    = 'ecosystem';
    $page_subtitle = __( 'Extend Woo Product Table with powerful companion tools and custom services', 'woo-product-table' );
} elseif ( $current_page === 'wpt-free-store-audit' ) {
    $active_tab    = 'audit';
    $page_subtitle = __( 'Get a free expert audit for your WooCommerce store', 'woo-product-table' );
} elseif ( $current_page === 'wpt-browse-plugins' ) {
    $active_tab    = 'plugins';
    $page_subtitle = __( 'Discover helpful WordPress and WooCommerce plugins by CodeAstrology', 'woo-product-table' );
} elseif ( $current_page === $license_page_slug || strpos( (string) $current_page, 'license' ) !== false ) {
    $active_tab    = 'license';
    $page_subtitle = __( 'Manage your Woo Product Table Pro license and updates', 'woo-product-table' );
} elseif ( $current_page === 'wpt-product-quick-edit' ) {
    $active_tab    = 'quick-edit';
    $page_subtitle = __( 'Quickly edit your WooCommerce products in a bulk sheet table', 'woo-product-table' );
} elseif ( $pagenow === 'post-new.php' && $current_post_type === 'wpt_product_table' ) {
    $active_tab    = '';
    $page_subtitle = __( 'Create a new customized product table for your store', 'woo-product-table' );
} elseif ( $pagenow === 'post.php' && $current_post_type === 'wpt_product_table' ) {
    $active_tab    = 'all-tables';
    $page_subtitle = __( 'Edit table columns, query, design, conditions, and responsive settings', 'woo-product-table' );
} elseif ( $pagenow === 'edit.php' && $current_post_type === 'wpt_product_table' && empty( $current_page ) ) {
    $active_tab    = 'all-tables';
    $page_subtitle = __( 'Manage, edit, copy shortcodes, and scale all your store tables', 'woo-product-table' );
}

if ( ! empty( $topbar_sub_title ) && is_string( $topbar_sub_title ) && $topbar_sub_title !== __( 'Manage and Settings', 'woo-product-table' ) ) {
    $page_subtitle = $topbar_sub_title;
}
?>

<!-- Sticky Top Navigation Header Group -->
<div class="wpt-sticky-header-wrap">
    <!-- 1. Modern Top Header with Free & Pro Version Display -->
    <header class="wpt-top-header">
        <div class="wpt-top-header-left">
            <a href="<?php echo esc_url( $dashboard_url ); ?>" style="display: flex; align-items: center; text-decoration: none;">
                <img src="<?php echo esc_url( $brand_logo ); ?>" alt="Woo Product Table Logo" class="wpt-brand-icon">
            </a>
            <div class="wpt-brand-meta">
                <div class="wpt-brand-title-row">
                    <h1 class="wpt-brand-title">
                        <a href="<?php echo esc_url( $dashboard_url ); ?>" style="text-decoration: none; color: inherit;">
                            <?php esc_html_e( 'Woo Product Table', 'woo-product-table' ); ?>
                        </a>
                    </h1>
                    <span class="wpt-badge-version" title="<?php esc_attr_e( 'Free Core Version', 'woo-product-table' ); ?>">
                        v<?php echo esc_html( $metrics['plugin_version'] ); ?>
                    </span>
                    <?php if ( ! empty( $metrics['is_pro'] ) ) : ?>
                        <span class="wpt-badge-pro" title="<?php esc_attr_e( 'Woo Product Table Pro Active', 'woo-product-table' ); ?>">
                            <i class="wpt-heart-filled"></i> PRO <?php echo ! empty( $metrics['pro_version'] ) ? 'v' . esc_html( $metrics['pro_version'] ) : ''; ?>
                        </span>
                    <?php endif; ?>
                </div>
                <p class="wpt-brand-subtitle"><?php echo esc_html( $page_subtitle ); ?></p>
            </div>
        </div>
        <div class="wpt-top-header-right">
            <a href="<?php echo esc_url( $new_table_url ); ?>" class="wpt-btn-main wpt-btn-primary">
                <span>+</span> <?php esc_html_e( 'Create New Table', 'woo-product-table' ); ?>
            </a>
            <a href="<?php echo esc_url( $doc_url ); ?>" target="_blank" class="wpt-btn-main wpt-btn-secondary">
                <i class="wpt-note"></i> <?php esc_html_e( 'Documentation', 'woo-product-table' ); ?>
            </a>
            <?php if ( empty( $metrics['is_pro'] ) ) : ?>
                <a href="<?php echo esc_url( $pricing_url ); ?>" target="_blank" class="wpt-btn-main wpt-btn-pro">
                    <i class="wpt-heart-filled"></i> <?php esc_html_e( 'Upgrade to Pro', 'woo-product-table' ); ?>
                </a>
            <?php endif; ?>
        </div>
    </header>

    <!-- 2. Modern Sub-Navigation Bar (All Plugin Menus Hub) -->
    <nav class="wpt-subnav-bar">
        <div class="wpt-subnav-inner">
            <a href="<?php echo esc_url( $dashboard_url ); ?>" class="wpt-subnav-link <?php echo $active_tab === 'dashboard' ? 'active' : ''; ?>" data-tab="dashboard">
                <i class="wpt-laptop"></i> <?php esc_html_e( 'Dashboard', 'woo-product-table' ); ?>
            </a>
            <a href="<?php echo esc_url( $all_tables_url ); ?>" class="wpt-subnav-link <?php echo $active_tab === 'all-tables' ? 'active' : ''; ?>" data-tab="all-tables">
                <i class="wpt-table"></i> <?php esc_html_e( 'All Tables', 'woo-product-table' ); ?>
            </a>
            <a href="<?php echo esc_url( $templates_url ); ?>" class="wpt-subnav-link <?php echo $active_tab === 'templates' ? 'active' : ''; ?>" data-tab="templates">
                <i class="wpt-table"></i> <?php esc_html_e( 'Templates', 'woo-product-table' ); ?>
            </a>
            <a href="<?php echo esc_url( $settings_url ); ?>" class="wpt-subnav-link <?php echo $active_tab === 'settings' ? 'active' : ''; ?>">
                <i class="wpt-cog-alt"></i> <?php esc_html_e( 'Settings', 'woo-product-table' ); ?>
            </a>
            <a href="<?php echo esc_url( $ecosystem_url ); ?>" class="wpt-subnav-link <?php echo $active_tab === 'ecosystem' ? 'active' : ''; ?>" data-tab="ecosystem">
                <i class="wpt-cart"></i> <?php esc_html_e( 'Addons & Tools', 'woo-product-table' ); ?>
            </a>
            <a href="<?php echo esc_url( $audit_url ); ?>" class="wpt-subnav-link <?php echo $active_tab === 'audit' ? 'active' : ''; ?>">
                <i class="wpt-star-filled"></i> <?php esc_html_e( 'Store Audit', 'woo-product-table' ); ?>
            </a>
            <a href="<?php echo esc_url( $browse_url ); ?>" class="wpt-subnav-link <?php echo $active_tab === 'plugins' ? 'active' : ''; ?>">
                <i class="wpt-arrows-cw"></i> <?php esc_html_e( 'Plugins', 'woo-product-table' ); ?>
            </a>
            <?php if ( ! empty( $metrics['is_pro'] ) ) : ?>
                <a href="<?php echo esc_url( $license_url ); ?>" class="wpt-subnav-link wpt-subnav-license <?php echo $active_tab === 'license' ? 'active' : ''; ?>">
                    <i class="wpt-heart-filled"></i> <?php esc_html_e( 'License', 'woo-product-table' ); ?>
                </a>
            <?php else : ?>
                <a href="<?php echo esc_url( $pricing_url ); ?>" target="_blank" class="wpt-subnav-link wpt-subnav-pro">
                    <i class="wpt-heart-filled"></i> <?php esc_html_e( 'Get Pro', 'woo-product-table' ); ?>
                </a>
            <?php endif; ?>
        </div>
    </nav>
</div>
<?php if ( $current_page !== '' ) : // Core post-edit/list screens already output .wp-header-end. ?>
<hr class="wp-header-end">
<?php endif; ?>
