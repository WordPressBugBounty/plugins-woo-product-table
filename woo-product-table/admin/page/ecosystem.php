<?php
/**
 * Modern Addons & Tools View for Woo Product Table
 *
 * @package WOO_PRODUCT_TABLE
 */

use WOO_PRODUCT_TABLE\Admin\Handle\Dashboard_Handler;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$metrics    = Dashboard_Handler::get_metrics();
$brand_logo = WPT_BASE_URL . 'assets/images/logo.png';

$dashboard_url  = admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-dashboard' );
$all_tables_url = admin_url( 'edit.php?post_type=wpt_product_table' );
$new_table_url  = admin_url( 'post-new.php?post_type=wpt_product_table' );
$templates_url  = admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-templates' );
$settings_url   = admin_url( 'edit.php?post_type=wpt_product_table&page=woo-product-table-config' );
$ecosystem_url  = admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-ecosystem' );
$audit_url      = admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-free-store-audit' );
$browse_url     = admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-browse-plugins' );
$license_url    = admin_url( 'edit.php?post_type=wpt_product_table&page=woo-product-table-license' );

$min_max_install_url    = admin_url( 'plugin-install.php?s=woo-min-max-quantity-step-control-single&tab=search&type=term' );
$sync_sheet_install_url = admin_url( 'plugin-install.php?s=product-sync-master-sheet&tab=search&type=term' );

$pricing_url = 'https://wooproducttable.com/pricing/?utm_source=ecosystem&utm_medium=banner&utm_campaign=get_pro';
?>

<div class="wpt-dashboard-wrap">
    <!-- Sticky Header Group: Top Header + Subnav Bar -->
    <div class="wpt-sticky-header-wrap">
        <!-- Top Header -->
        <header class="wpt-top-header">
            <div class="wpt-top-header-left">
                <img src="<?php echo esc_url( $brand_logo ); ?>" alt="Woo Product Table Logo" class="wpt-brand-icon">
                <div class="wpt-brand-meta">
                    <div class="wpt-brand-title-row">
                        <h1 class="wpt-brand-title"><?php esc_html_e( 'Addons & Integrations', 'woo-product-table' ); ?></h1>
                        <span class="wpt-badge-version">v<?php echo esc_html( $metrics['plugin_version'] ); ?></span>
                        <?php if ( $metrics['is_pro'] ) : ?>
                            <span class="wpt-badge-pro" title="<?php esc_attr_e( 'Woo Product Table Pro Active', 'woo-product-table' ); ?>">
                                <i class="wpt-heart-filled"></i> PRO <?php echo ! empty( $metrics['pro_version'] ) ? 'v' . esc_html( $metrics['pro_version'] ) : ''; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <p class="wpt-brand-subtitle"><?php esc_html_e( 'Extend Woo Product Table with powerful companion tools and custom services', 'woo-product-table' ); ?></p>
                </div>
            </div>
            <div class="wpt-top-header-right">
                <a href="<?php echo esc_url( $dashboard_url ); ?>" class="wpt-btn-main wpt-btn-secondary" data-tab="dashboard">
                    &larr; <?php esc_html_e( 'Back to Dashboard', 'woo-product-table' ); ?>
                </a>
                <a href="<?php echo esc_url( $new_table_url ); ?>" class="wpt-btn-main wpt-btn-primary">
                    <span>+</span> <?php esc_html_e( 'Create New Table', 'woo-product-table' ); ?>
                </a>
            </div>
        </header>

        <!-- Sub-Navigation Bar -->
        <nav class="wpt-subnav-bar">
            <div class="wpt-subnav-inner">
                <a href="<?php echo esc_url( $dashboard_url ); ?>" class="wpt-subnav-link" data-tab="dashboard">
                    <i class="wpt-laptop"></i> <?php esc_html_e( 'Dashboard', 'woo-product-table' ); ?>
                </a>
                <a href="<?php echo esc_url( $all_tables_url ); ?>" class="wpt-subnav-link" data-tab="all-tables">
                    <i class="wpt-table"></i> <?php esc_html_e( 'All Tables', 'woo-product-table' ); ?>
                </a>
                <a href="<?php echo esc_url( $templates_url ); ?>" class="wpt-subnav-link" data-tab="templates">
                    <i class="wpt-table"></i> <?php esc_html_e( 'Templates', 'woo-product-table' ); ?>
                </a>
                <a href="<?php echo esc_url( $settings_url ); ?>" class="wpt-subnav-link">
                    <i class="wpt-cog-alt"></i> <?php esc_html_e( 'Settings', 'woo-product-table' ); ?>
                </a>
                <a href="<?php echo esc_url( $ecosystem_url ); ?>" class="wpt-subnav-link active" data-tab="ecosystem">
                    <i class="wpt-cart"></i> <?php esc_html_e( 'Addons & Tools', 'woo-product-table' ); ?>
                </a>
                <a href="<?php echo esc_url( $audit_url ); ?>" class="wpt-subnav-link">
                    <i class="wpt-star-filled"></i> <?php esc_html_e( 'Store Audit', 'woo-product-table' ); ?>
                </a>
                <a href="<?php echo esc_url( $browse_url ); ?>" class="wpt-subnav-link">
                    <i class="wpt-arrows-cw"></i> <?php esc_html_e( 'Plugins', 'woo-product-table' ); ?>
                </a>
                <?php if ( $metrics['is_pro'] ) : ?>
                    <a href="<?php echo esc_url( $license_url ); ?>" class="wpt-subnav-link wpt-subnav-license">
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
    <!-- WP admin notices are moved here by core JS (below the top header and sub-nav) -->
    <hr class="wp-header-end">

    <div class="wpt-dashboard-container">
        <!-- Addons Grid -->
        <div class="wpt-templates-grid">
            <!-- Min Max Quantity -->
            <div class="wpt-template-card">
                <div>
                    <div class="wpt-template-top">
                        <div class="wpt-template-icon wpt-icon-blue">
                            <i class="wpt-cart"></i>
                        </div>
                        <span class="wpt-template-badge wpt-badge-popular">
                            <?php esc_html_e( 'Recommended', 'woo-product-table' ); ?>
                        </span>
                    </div>
                    <h4 class="wpt-template-title"><?php esc_html_e( 'Min Max Quantity & Step Control', 'woo-product-table' ); ?></h4>
                    <p class="wpt-template-desc">
                        <?php esc_html_e( 'Enforce minimum, maximum purchase rules, quantity steps, and decimal amounts per product, category, or whole order.', 'woo-product-table' ); ?>
                    </p>
                    <div class="wpt-template-chips">
                        <span class="wpt-chip"><?php esc_html_e( 'Wholesale Rules', 'woo-product-table' ); ?></span>
                        <span class="wpt-chip"><?php esc_html_e( 'Step Control', 'woo-product-table' ); ?></span>
                        <span class="wpt-chip"><?php esc_html_e( 'Decimal Qty', 'woo-product-table' ); ?></span>
                    </div>
                </div>
                <a href="<?php echo esc_url( $min_max_install_url ); ?>" class="wpt-btn-main wpt-btn-primary wpt-template-btn">
                    <i class="wpt-cart"></i> <?php esc_html_e( 'Install from Add Plugins', 'woo-product-table' ); ?> &rarr;
                </a>
            </div>

            <!-- Sync Sheet -->
            <div class="wpt-template-card">
                <div>
                    <div class="wpt-template-top">
                        <div class="wpt-template-icon wpt-icon-emerald">
                            <i class="wpt-table"></i>
                        </div>
                        <span class="wpt-template-badge wpt-badge-emerald">
                            <?php esc_html_e( 'Spreadsheet Editor', 'woo-product-table' ); ?>
                        </span>
                    </div>
                    <h4 class="wpt-template-title"><?php esc_html_e( 'Sync Sheet / Bulk Product Editor', 'woo-product-table' ); ?></h4>
                    <p class="wpt-template-desc">
                        <?php esc_html_e( 'Direct spreadsheet-like editing for WooCommerce inventory. Bulk update prices, titles, SKUs, and stock in seconds.', 'woo-product-table' ); ?>
                    </p>
                    <div class="wpt-template-chips">
                        <span class="wpt-chip"><?php esc_html_e( 'Bulk Edit', 'woo-product-table' ); ?></span>
                        <span class="wpt-chip"><?php esc_html_e( 'Fast Inventory', 'woo-product-table' ); ?></span>
                        <span class="wpt-chip"><?php esc_html_e( 'Google Sheet Sync', 'woo-product-table' ); ?></span>
                    </div>
                </div>
                <a href="<?php echo esc_url( $sync_sheet_install_url ); ?>" class="wpt-btn-main wpt-btn-secondary wpt-template-btn">
                    <i class="wpt-table"></i> <?php esc_html_e( 'Install from Add Plugins', 'woo-product-table' ); ?> &rarr;
                </a>
            </div>

            <!-- Free Store Audit -->
            <div class="wpt-template-card">
                <div>
                    <div class="wpt-template-top">
                        <div class="wpt-template-icon wpt-icon-purple">
                            <i class="wpt-laptop"></i>
                        </div>
                        <span class="wpt-template-badge wpt-badge-purple">
                            <?php esc_html_e( 'Free Service', 'woo-product-table' ); ?>
                        </span>
                    </div>
                    <h4 class="wpt-template-title"><?php esc_html_e( 'Free WooCommerce Store Audit', 'woo-product-table' ); ?></h4>
                    <p class="wpt-template-desc">
                        <?php esc_html_e( 'Let CodeAstrology experts review your product table performance, checkout flow, mobile usability, and speed recommendations.', 'woo-product-table' ); ?>
                    </p>
                    <div class="wpt-template-chips">
                        <span class="wpt-chip"><?php esc_html_e( 'UX Review', 'woo-product-table' ); ?></span>
                        <span class="wpt-chip"><?php esc_html_e( 'Speed Signals', 'woo-product-table' ); ?></span>
                        <span class="wpt-chip"><?php esc_html_e( 'Custom Tweaks', 'woo-product-table' ); ?></span>
                    </div>
                </div>
                <a href="<?php echo esc_url( $audit_url ); ?>" class="wpt-btn-main wpt-btn-secondary wpt-template-btn">
                    <?php esc_html_e( 'Request Free Audit', 'woo-product-table' ); ?> &rarr;
                </a>
            </div>

            <!-- Browse Plugins -->
            <div class="wpt-template-card">
                <div>
                    <div class="wpt-template-top">
                        <div class="wpt-template-icon wpt-icon-amber">
                            <i class="wpt-arrows-cw"></i>
                        </div>
                        <span class="wpt-template-badge wpt-badge-dark">
                            <?php esc_html_e( 'Catalog', 'woo-product-table' ); ?>
                        </span>
                    </div>
                    <h4 class="wpt-template-title"><?php esc_html_e( 'Browse WordPress Plugins', 'woo-product-table' ); ?></h4>
                    <p class="wpt-template-desc">
                        <?php esc_html_e( 'Explore official plugins created by CodeAstrology on WordPress.org repository.', 'woo-product-table' ); ?>
                    </p>
                    <div class="wpt-template-chips">
                        <span class="wpt-chip"><?php esc_html_e( 'WordPress.org', 'woo-product-table' ); ?></span>
                        <span class="wpt-chip"><?php esc_html_e( 'Extensions', 'woo-product-table' ); ?></span>
                    </div>
                </div>
                <a href="<?php echo esc_url( $browse_url ); ?>" class="wpt-btn-main wpt-btn-secondary wpt-template-btn">
                    <?php esc_html_e( 'Browse Repository', 'woo-product-table' ); ?> &rarr;
                </a>
            </div>
        </div>
    </div>
</div>
