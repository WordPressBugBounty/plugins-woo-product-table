<?php
/**
 * Modern Clean Dashboard View for Woo Product Table
 *
 * @package WOO_PRODUCT_TABLE
 */

use WOO_PRODUCT_TABLE\Admin\Handle\Dashboard_Handler;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$metrics    = Dashboard_Handler::get_metrics();
$tables     = Dashboard_Handler::get_recent_tables( 10 );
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

$min_max_install_url    = admin_url( 'plugin-install.php?s=woo-min-max-quantity-step-control-single&tab=search&type=term' );
$sync_sheet_install_url = admin_url( 'plugin-install.php?s=product-sync-master-sheet&tab=search&type=term' );

$doc_url     = 'https://wooproducttable.com/documentation/';
$pricing_url = 'https://wooproducttable.com/pricing/?utm_source=dashboard&utm_medium=banner&utm_campaign=get_pro';
?>

<div class="wpt-dashboard-wrap">
    <!-- Sticky Header Group: Top Header + Subnav Bar -->
    <div class="wpt-sticky-header-wrap">
        <!-- 1. Modern Top Header with Free & Pro Version Display -->
        <header class="wpt-top-header">
            <div class="wpt-top-header-left">
                <img src="<?php echo esc_url( $brand_logo ); ?>" alt="Woo Product Table Logo" class="wpt-brand-icon">
                <div class="wpt-brand-meta">
                    <div class="wpt-brand-title-row">
                        <h1 class="wpt-brand-title"><?php esc_html_e( 'Woo Product Table', 'woo-product-table' ); ?></h1>
                        <span class="wpt-badge-version" title="<?php esc_attr_e( 'Free Core Version', 'woo-product-table' ); ?>">
                            v<?php echo esc_html( $metrics['plugin_version'] ); ?>
                        </span>
                        <?php if ( $metrics['is_pro'] ) : ?>
                            <span class="wpt-badge-pro" title="<?php esc_attr_e( 'Woo Product Table Pro Active', 'woo-product-table' ); ?>">
                                <i class="wpt-heart-filled"></i> PRO <?php echo ! empty( $metrics['pro_version'] ) ? 'v' . esc_html( $metrics['pro_version'] ) : ''; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <p class="wpt-brand-subtitle"><?php esc_html_e( 'High-Converting Wholesale & Product Tables for WooCommerce', 'woo-product-table' ); ?></p>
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
                <a href="<?php echo esc_url( $dashboard_url ); ?>" class="wpt-subnav-link active" data-tab="dashboard">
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
        <!-- 3. Hero Welcome Banner with ALL Plugin Menus -->
        <section class="wpt-hero-banner">
            <div class="wpt-hero-content">
                <span class="wpt-hero-eyebrow">
                    <i class="wpt-star-filled"></i> <?php esc_html_e( 'Product Table Studio', 'woo-product-table' ); ?>
                </span>
                <h2 class="wpt-hero-title"><?php esc_html_e( 'Build, Manage & Scale Your Store Tables', 'woo-product-table' ); ?></h2>
                <p class="wpt-hero-desc">
                    <?php esc_html_e( 'Create high-converting wholesale order forms, restaurant menus, and specs sheets in seconds. Use pre-built templates or customize every column with live preview.', 'woo-product-table' ); ?>
                </p>

                <!-- Primary Action Buttons in Hero Banner -->
                <div class="wpt-hero-actions">
                    <a href="<?php echo esc_url( $new_table_url ); ?>" class="wpt-btn-main wpt-btn-primary">
                        <span>+</span> <?php esc_html_e( 'Create New Table', 'woo-product-table' ); ?>
                    </a>
                    <a href="<?php echo esc_url( $templates_url ); ?>" class="wpt-btn-main wpt-btn-secondary" data-tab="templates">
                        <i class="wpt-table"></i> <?php esc_html_e( 'Explore Presets', 'woo-product-table' ); ?>
                    </a>
                </div>
            </div>
        </section>

        <!-- 4. Metrics Overview Cards -->
        <section class="wpt-metrics-grid">
            <div class="wpt-metric-card">
                <div class="wpt-metric-info">
                    <span class="wpt-metric-label"><?php esc_html_e( 'Total Tables', 'woo-product-table' ); ?></span>
                    <span class="wpt-metric-value"><?php echo esc_html( $metrics['total_tables'] ); ?></span>
                    <span class="wpt-metric-status">
                        <?php printf( esc_html__( '%d published, %d drafts', 'woo-product-table' ), $metrics['published_tables'], $metrics['draft_tables'] ); ?>
                    </span>
                </div>
                <div class="wpt-metric-icon-wrap wpt-icon-blue">
                    <i class="wpt-table"></i>
                </div>
            </div>

            <div class="wpt-metric-card">
                <div class="wpt-metric-info">
                    <span class="wpt-metric-label"><?php esc_html_e( 'Active Tables', 'woo-product-table' ); ?></span>
                    <span class="wpt-metric-value"><?php echo esc_html( $metrics['published_tables'] ); ?></span>
                    <span class="wpt-metric-status status-live">
                        ● <?php esc_html_e( 'Ready for embed', 'woo-product-table' ); ?>
                    </span>
                </div>
                <div class="wpt-metric-icon-wrap wpt-icon-emerald">
                    <i class="wpt-ok"></i>
                </div>
            </div>

            <div class="wpt-metric-card">
                <div class="wpt-metric-info">
                    <span class="wpt-metric-label"><?php esc_html_e( 'Store Products', 'woo-product-table' ); ?></span>
                    <span class="wpt-metric-value"><?php echo esc_html( $metrics['total_products'] ); ?></span>
                    <span class="wpt-metric-status">
                        <?php echo $metrics['wc_active'] ? esc_html__( 'WooCommerce Connected', 'woo-product-table' ) : esc_html__( 'WooCommerce Inactive', 'woo-product-table' ); ?>
                    </span>
                </div>
                <div class="wpt-metric-icon-wrap wpt-icon-amber">
                    <i class="wpt-cart"></i>
                </div>
            </div>

            <div class="wpt-metric-card">
                <div class="wpt-metric-info">
                    <span class="wpt-metric-label"><?php esc_html_e( 'Version & Status', 'woo-product-table' ); ?></span>
                    <span class="wpt-metric-value" style="font-size: 20px;">
                        <?php if ( $metrics['is_pro'] && ! empty( $metrics['pro_version'] ) ) : ?>
                            PRO v<?php echo esc_html( $metrics['pro_version'] ); ?>
                        <?php else : ?>
                            v<?php echo esc_html( $metrics['plugin_version'] ); ?>
                        <?php endif; ?>
                    </span>
                    <span class="wpt-metric-status status-live">
                        ● <?php echo $metrics['is_pro'] ? sprintf( esc_html__( 'Pro Active (Core v%s)', 'woo-product-table' ), esc_html( $metrics['plugin_version'] ) ) : esc_html__( 'Free Active', 'woo-product-table' ); ?>
                    </span>
                </div>
                <div class="wpt-metric-icon-wrap wpt-icon-purple">
                    <i class="wpt-heart-filled"></i>
                </div>
            </div>
        </section>

        <!-- 5. Quick Onboarding Guide (Dismissible) -->
        <section class="wpt-onboarding-card">
            <div class="wpt-onboarding-header">
                <h3 class="wpt-onboarding-title">
                    <i class="wpt-star-filled" style="color: var(--wpt-primary);"></i>
                    <?php esc_html_e( 'Quick Start Guide: Create your first product table in 3 simple steps', 'woo-product-table' ); ?>
                </h3>
                <button type="button" class="wpt-dismiss-btn" title="<?php esc_attr_e( 'Dismiss guide', 'woo-product-table' ); ?>">
                    ✕ <?php esc_html_e( 'Dismiss', 'woo-product-table' ); ?>
                </button>
            </div>
            <div class="wpt-steps-row">
                <div class="wpt-step-item">
                    <div class="wpt-step-number">1</div>
                    <div class="wpt-step-body">
                        <h4><?php esc_html_e( 'Pick a Template or Start Empty', 'woo-product-table' ); ?></h4>
                        <p><?php esc_html_e( 'Choose a ready starter (Wholesale, Restaurant, Digital) or click "+ Create New Table".', 'woo-product-table' ); ?></p>
                    </div>
                </div>
                <div class="wpt-step-item">
                    <div class="wpt-step-number">2</div>
                    <div class="wpt-step-body">
                        <h4><?php esc_html_e( 'Customize Columns & Design', 'woo-product-table' ); ?></h4>
                        <p><?php esc_html_e( 'Drag-and-drop columns, adjust responsive settings, and set product categories/queries.', 'woo-product-table' ); ?></p>
                    </div>
                </div>
                <div class="wpt-step-item">
                    <div class="wpt-step-number">3</div>
                    <div class="wpt-step-body">
                        <h4><?php esc_html_e( 'Copy & Paste Shortcode', 'woo-product-table' ); ?></h4>
                        <p><?php esc_html_e( 'Paste the generated shortcode into any page, post, or Gutenberg/Elementor block.', 'woo-product-table' ); ?></p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. Recent Tables Hub (Fast Shortcode Manager) -->
        <section class="wpt-panel-card">
            <div class="wpt-panel-header">
                <div class="wpt-panel-title-area">
                    <h3 class="wpt-panel-title"><?php esc_html_e( 'Recent Product Tables', 'woo-product-table' ); ?></h3>
                    <span class="wpt-panel-count"><?php echo count( $tables ); ?> <?php esc_html_e( 'tables', 'woo-product-table' ); ?></span>
                </div>
                <div class="wpt-panel-actions">
                    <a href="<?php echo esc_url( $all_tables_url ); ?>" class="wpt-btn-main wpt-btn-secondary" data-tab="all-tables" style="font-size: 12px; padding: 7px 14px;">
                        <?php esc_html_e( 'View All Tables', 'woo-product-table' ); ?> &rarr;
                    </a>
                    <a href="<?php echo esc_url( $new_table_url ); ?>" class="wpt-btn-main wpt-btn-primary" style="font-size: 12px; padding: 7px 14px;">
                        <span>+</span> <?php esc_html_e( 'Add Table', 'woo-product-table' ); ?>
                    </a>
                </div>
            </div>

            <?php if ( ! empty( $tables ) ) : ?>
                <div class="wpt-clean-table-wrap">
                    <table class="wpt-clean-table">
                        <thead>
                            <tr>
                                <th><?php esc_html_e( 'Table Name', 'woo-product-table' ); ?></th>
                                <th><?php esc_html_e( 'Embed Shortcode (1-Click Copy)', 'woo-product-table' ); ?></th>
                                <th><?php esc_html_e( 'Status', 'woo-product-table' ); ?></th>
                                <th style="text-align: right;"><?php esc_html_e( 'Actions', 'woo-product-table' ); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ( $tables as $table ) : ?>
                                <tr>
                                    <td>
                                        <a href="<?php echo esc_url( $table['edit_url'] ); ?>" class="wpt-table-title-link">
                                            <?php echo esc_html( $table['title'] ); ?>
                                        </a>
                                        <div class="wpt-table-date">
                                            <?php printf( esc_html__( 'Created on %s', 'woo-product-table' ), esc_html( $table['date'] ) ); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="wpt-shortcode-field">
                                            <span class="wpt-shortcode-text"><?php echo esc_html( $table['shortcode'] ); ?></span>
                                            <button type="button" class="wpt-copy-btn" title="<?php esc_attr_e( 'Copy shortcode', 'woo-product-table' ); ?>">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/></svg> <?php esc_html_e( 'Copy', 'woo-product-table' ); ?>
                                            </button>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="wpt-status-pill status-<?php echo esc_attr( $table['status'] ); ?>">
                                            ● <?php echo esc_html( $table['status'] ); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="wpt-action-links" style="justify-content: flex-end;">
                                            <a href="<?php echo esc_url( $table['edit_url'] ); ?>" class="wpt-action-btn btn-edit" title="<?php esc_attr_e( 'Edit Table Configuration', 'woo-product-table' ); ?>">
                                                <i class="wpt-cog-alt"></i> <?php esc_html_e( 'Edit', 'woo-product-table' ); ?>
                                            </a>
                                            <a href="<?php echo esc_url( $table['duplicate_url'] ); ?>" class="wpt-action-btn" title="<?php esc_attr_e( 'Duplicate as New Draft', 'woo-product-table' ); ?>">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="8" y="8" width="13" height="13" rx="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/><path d="M14.5 11.5v6"/><path d="M11.5 14.5h6"/></svg> <?php esc_html_e( 'Clone', 'woo-product-table' ); ?>
                                            </a>
                                            <button type="button" class="wpt-action-btn btn-preview wpt-table-preview-btn" 
                                                data-table-id="<?php echo esc_attr( $table['id'] ); ?>" 
                                                data-table-title="<?php echo esc_attr( $table['title'] ); ?>" 
                                                data-shortcode="<?php echo esc_attr( $table['shortcode'] ); ?>" 
                                                data-embed-url="<?php echo esc_url( $table['embed_url'] ?? ( function_exists( 'wpt_get_live_preview_url' ) ? wpt_get_live_preview_url( $table['id'], true ) : '' ) ); ?>" 
                                                data-external-url="<?php echo esc_url( $table['external_url'] ?? ( function_exists( 'wpt_get_live_preview_url' ) ? wpt_get_live_preview_url( $table['id'], false ) : $table['view_url'] ) ); ?>" 
                                                title="<?php esc_attr_e( 'Open Live Table Preview', 'woo-product-table' ); ?>">
                                                <i class="dashicons dashicons-visibility"></i> <?php esc_html_e( 'Live Preview', 'woo-product-table' ); ?>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else : ?>
                <div class="wpt-empty-state">
                    <div class="wpt-empty-icon"><i class="wpt-table"></i></div>
                    <h4 class="wpt-empty-title"><?php esc_html_e( 'No Product Tables Created Yet', 'woo-product-table' ); ?></h4>
                    <p class="wpt-empty-desc">
                        <?php esc_html_e( 'Get started by creating your first table or choose one of our pre-configured starter presets below.', 'woo-product-table' ); ?>
                    </p>
                    <a href="<?php echo esc_url( $new_table_url ); ?>" class="wpt-btn-main wpt-btn-primary">
                        <span>+</span> <?php esc_html_e( 'Create Your First Table', 'woo-product-table' ); ?>
                    </a>
                </div>
            <?php endif; ?>
        </section>

        <!-- 7. Starter Templates Presets Grid (Featured 3) -->
        <section class="wpt-panel-card">
            <div class="wpt-panel-header">
                <div class="wpt-panel-title-area">
                    <h3 class="wpt-panel-title"><?php esc_html_e( 'Starter Presets & Templates', 'woo-product-table' ); ?></h3>
                    <span class="wpt-panel-count"><?php esc_html_e( '1-Click Setup', 'woo-product-table' ); ?></span>
                </div>
                <div class="wpt-panel-actions">
                    <a href="<?php echo esc_url( $templates_url ); ?>" class="wpt-btn-main wpt-btn-secondary" data-tab="templates" style="font-size: 12px; padding: 7px 14px;">
                        <?php esc_html_e( 'View All Templates', 'woo-product-table' ); ?> &rarr;
                    </a>
                </div>
            </div>

            <div class="wpt-templates-grid">
                <?php
                $featured_presets = array_slice( $presets, 0, 3 );
                foreach ( $featured_presets as $preset ) :
                    $create_url = wp_nonce_url(
                        admin_url( 'admin-post.php?action=wpt_create_table_from_preset&preset=' . $preset['id'] ),
                        'wpt_create_preset_action',
                        'wpt_preset_nonce'
                    );
                ?>
                    <div class="wpt-template-card">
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
                            <div class="wpt-template-chips">
                                <?php foreach ( $preset['chips'] as $chip ) : ?>
                                    <span class="wpt-chip"><?php echo esc_html( $chip ); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <a href="<?php echo esc_url( $create_url ); ?>" class="wpt-btn-main wpt-btn-secondary wpt-template-btn">
                            <span>+</span> <?php esc_html_e( 'Use This Template', 'woo-product-table' ); ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- 8. Ecosystem & Companion Tools -->
        <section class="wpt-panel-card" style="margin-bottom: 0;">
            <div class="wpt-panel-header">
                <div class="wpt-panel-title-area">
                    <h3 class="wpt-panel-title"><?php esc_html_e( 'CodeAstrology Ecosystem & Power Tools', 'woo-product-table' ); ?></h3>
                </div>
            </div>

            <div class="wpt-ecosystem-grid">
                <div class="wpt-ecosystem-card">
                    <div class="wpt-ecosystem-icon wpt-icon-blue">
                        <i class="wpt-cart"></i>
                    </div>
                    <div class="wpt-ecosystem-body">
                        <h4><?php esc_html_e( 'Min Max Quantity & Step Control', 'woo-product-table' ); ?></h4>
                        <p><?php esc_html_e( 'Set minimum, maximum, step rules and decimal quantities for WooCommerce products and wholesale orders.', 'woo-product-table' ); ?></p>
                        <a href="<?php echo esc_url( $min_max_install_url ); ?>" class="wpt-btn-main wpt-btn-secondary" style="font-size: 11px; padding: 6px 12px;">
                            <i class="wpt-cart"></i> <?php esc_html_e( 'Install from Add Plugins', 'woo-product-table' ); ?> &rarr;
                        </a>
                    </div>
                </div>

                <div class="wpt-ecosystem-card">
                    <div class="wpt-ecosystem-icon wpt-icon-emerald">
                        <i class="wpt-table"></i>
                    </div>
                    <div class="wpt-ecosystem-body">
                        <h4><?php esc_html_e( 'Product Bulk Edit & Sync Sheet', 'woo-product-table' ); ?></h4>
                        <p><?php esc_html_e( 'Spreadsheet-like bulk editor to update WooCommerce prices, stock, titles and SKUs rapidly.', 'woo-product-table' ); ?></p>
                        <a href="<?php echo esc_url( $sync_sheet_install_url ); ?>" class="wpt-btn-main wpt-btn-secondary" style="font-size: 11px; padding: 6px 12px;">
                            <i class="wpt-table"></i> <?php esc_html_e( 'Install from Add Plugins', 'woo-product-table' ); ?> &rarr;
                        </a>
                    </div>
                </div>

                <div class="wpt-ecosystem-card">
                    <div class="wpt-ecosystem-icon wpt-icon-purple">
                        <i class="wpt-laptop"></i>
                    </div>
                    <div class="wpt-ecosystem-body">
                        <h4><?php esc_html_e( 'Free Store Audit & Optimization', 'woo-product-table' ); ?></h4>
                        <p><?php esc_html_e( 'Get a free expert review of your WooCommerce table UX, speed, and conversion opportunities.', 'woo-product-table' ); ?></p>
                        <a href="<?php echo esc_url( $audit_url ); ?>" class="wpt-btn-main wpt-btn-secondary" style="font-size: 11px; padding: 6px 12px;">
                            <?php esc_html_e( 'Request Free Audit', 'woo-product-table' ); ?> &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
