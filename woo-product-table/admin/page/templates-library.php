<?php
/**
 * Modern Template Library View for Woo Product Table
 *
 * @package WOO_PRODUCT_TABLE
 */

use WOO_PRODUCT_TABLE\Admin\Handle\Dashboard_Handler;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$metrics    = Dashboard_Handler::get_metrics();
$presets    = Dashboard_Handler::get_template_presets();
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

$pricing_url = 'https://wooproducttable.com/pricing/?utm_source=templates&utm_medium=banner&utm_campaign=get_pro';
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
                        <h1 class="wpt-brand-title"><?php esc_html_e( 'Starter Templates & Presets', 'woo-product-table' ); ?></h1>
                        <span class="wpt-badge-version">v<?php echo esc_html( $metrics['plugin_version'] ); ?></span>
                        <?php if ( $metrics['is_pro'] ) : ?>
                            <span class="wpt-badge-pro" title="<?php esc_attr_e( 'Woo Product Table Pro Active', 'woo-product-table' ); ?>">
                                <i class="wpt-heart-filled"></i> PRO <?php echo ! empty( $metrics['pro_version'] ) ? 'v' . esc_html( $metrics['pro_version'] ) : ''; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <p class="wpt-brand-subtitle"><?php esc_html_e( 'One-click starter templates tailored for diverse WooCommerce businesses', 'woo-product-table' ); ?></p>
                </div>
            </div>
            <div class="wpt-top-header-right">
                <a href="<?php echo esc_url( $dashboard_url ); ?>" class="wpt-btn-main wpt-btn-secondary" data-tab="dashboard">
                    &larr; <?php esc_html_e( 'Back to Dashboard', 'woo-product-table' ); ?>
                </a>
                <a href="<?php echo esc_url( $new_table_url ); ?>" class="wpt-btn-main wpt-btn-primary">
                    <span>+</span> <?php esc_html_e( 'Create Blank Table', 'woo-product-table' ); ?>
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
                <a href="<?php echo esc_url( $templates_url ); ?>" class="wpt-subnav-link active" data-tab="templates">
                    <i class="wpt-table"></i> <?php esc_html_e( 'Templates', 'woo-product-table' ); ?>
                </a>
                <a href="<?php echo esc_url( $settings_url ); ?>" class="wpt-subnav-link">
                    <i class="wpt-cog-alt"></i> <?php esc_html_e( 'Settings', 'woo-product-table' ); ?>
                </a>
                <a href="<?php echo esc_url( $ecosystem_url ); ?>" class="wpt-subnav-link" data-tab="ecosystem">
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
        <!-- Filter Bar -->
        <div style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <button type="button" class="wpt-btn-main wpt-btn-secondary wpt-filter-chip active" data-filter="all" style="font-size: 12px; padding: 6px 14px; border-radius: 9999px;">
                    <?php esc_html_e( 'All Templates', 'woo-product-table' ); ?>
                </button>
                <button type="button" class="wpt-btn-main wpt-btn-secondary wpt-filter-chip" data-filter="wholesale" style="font-size: 12px; padding: 6px 14px; border-radius: 9999px;">
                    <?php esc_html_e( 'Wholesale & B2B', 'woo-product-table' ); ?>
                </button>
                <button type="button" class="wpt-btn-main wpt-btn-secondary wpt-filter-chip" data-filter="restaurant" style="font-size: 12px; padding: 6px 14px; border-radius: 9999px;">
                    <?php esc_html_e( 'Food & Restaurant', 'woo-product-table' ); ?>
                </button>
                <button type="button" class="wpt-btn-main wpt-btn-secondary wpt-filter-chip" data-filter="digital" style="font-size: 12px; padding: 6px 14px; border-radius: 9999px;">
                    <?php esc_html_e( 'Digital & Audio', 'woo-product-table' ); ?>
                </button>
                <button type="button" class="wpt-btn-main wpt-btn-secondary wpt-filter-chip" data-filter="specs" style="font-size: 12px; padding: 6px 14px; border-radius: 9999px;">
                    <?php esc_html_e( 'Tech Specs', 'woo-product-table' ); ?>
                </button>
                <button type="button" class="wpt-btn-main wpt-btn-secondary wpt-filter-chip" data-filter="fashion" style="font-size: 12px; padding: 6px 14px; border-radius: 9999px;">
                    <?php esc_html_e( 'Fashion & Apparel', 'woo-product-table' ); ?>
                </button>
                <button type="button" class="wpt-btn-main wpt-btn-secondary wpt-filter-chip" data-filter="compact" style="font-size: 12px; padding: 6px 14px; border-radius: 9999px;">
                    <?php esc_html_e( 'Compact Parts List', 'woo-product-table' ); ?>
                </button>
            </div>
        </div>

        <!-- Templates Grid -->
        <div class="wpt-templates-grid">
            <?php foreach ( $presets as $preset ) :
                $create_url = wp_nonce_url(
                    admin_url( 'admin-post.php?action=wpt_create_table_from_preset&preset=' . $preset['id'] ),
                    'wpt_create_preset_action',
                    'wpt_preset_nonce'
                );
            ?>
                <div class="wpt-template-card-wrap" data-category="<?php echo esc_attr( $preset['category'] ); ?>" style="display: flex;">
                    <div class="wpt-template-card" style="width: 100%;">
                        <div>
                            <div class="wpt-template-top">
                                <div class="wpt-template-icon wpt-icon-blue">
                                    <i class="<?php echo esc_attr( $preset['icon'] ); ?>"></i>
                                </div>
                                <span class="wpt-template-badge <?php echo esc_attr( $preset['badge_class'] ); ?>">
                                    <?php echo esc_html( $preset['badge'] ); ?>
                                </span>
                            </div>
                            <h4 class="wpt-template-title"><?php echo esc_html( $preset['title'] ); ?></h4>
                            <p class="wpt-template-desc"><?php echo esc_html( $preset['desc'] ); ?></p>
                            
                            <div style="margin-bottom: 12px;">
                                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--wpt-text-light); letter-spacing: 0.04em;">
                                    <?php esc_html_e( 'Preconfigured Columns:', 'woo-product-table' ); ?>
                                </span>
                            </div>
                            <div class="wpt-template-chips">
                                <?php foreach ( $preset['chips'] as $chip ) : ?>
                                    <span class="wpt-chip"><?php echo esc_html( $chip ); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <a href="<?php echo esc_url( $create_url ); ?>" class="wpt-btn-main wpt-btn-primary wpt-template-btn">
                            <span>+</span> <?php esc_html_e( 'Create Table from This Template', 'woo-product-table' ); ?>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
