<?php
/**
 * Modern Clean All Tables Management View for Woo Product Table
 * Replaces WordPress default WP_Posts_List_Table with SaaS-style table manager.
 *
 * @package WOO_PRODUCT_TABLE
 */

use WOO_PRODUCT_TABLE\Admin\Handle\Dashboard_Handler;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$paged       = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
$status_req  = isset( $_GET['post_status'] ) ? sanitize_key( $_GET['post_status'] ) : 'all';
$search_req  = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';

$data        = Dashboard_Handler::get_all_tables( [
    'paged'    => $paged,
    'per_page' => 20,
    'status'   => $status_req,
    's'        => $search_req,
] );

$metrics     = Dashboard_Handler::get_metrics();
$tables      = $data['tables'];
$counts      = $data['counts'];
$total       = $data['total_tables'];
$max_pages   = $data['max_num_pages'];
$brand_logo  = WPT_BASE_URL . 'assets/images/logo.png';

$dashboard_url  = admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-dashboard' );
$all_tables_url = admin_url( 'edit.php?post_type=wpt_product_table' );
$new_table_url  = admin_url( 'post-new.php?post_type=wpt_product_table' );
$templates_url  = admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-templates' );
$settings_url   = admin_url( 'edit.php?post_type=wpt_product_table&page=woo-product-table-config' );
$ecosystem_url  = admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-ecosystem' );
$audit_url      = admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-free-store-audit' );
$browse_url     = admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-browse-plugins' );
$license_url    = admin_url( 'edit.php?post_type=wpt_product_table&page=woo-product-table-license' );
$pricing_url    = 'https://wooproducttable.com/pricing/?utm_source=all_tables&utm_medium=banner&utm_campaign=get_pro';
$doc_url        = 'https://wooproducttable.com/documentation/';

// Action flash messages
$notice_msg  = '';
$notice_type = 'success';
if ( isset( $_GET['trashed'] ) ) {
    $notice_msg = __( 'Table successfully moved to trash.', 'woo-product-table' );
} elseif ( isset( $_GET['untrashed'] ) ) {
    $notice_msg = __( 'Table successfully restored from trash.', 'woo-product-table' );
} elseif ( isset( $_GET['deleted'] ) ) {
    $notice_msg = __( 'Table permanently deleted.', 'woo-product-table' );
} elseif ( isset( $_GET['cloned'] ) ) {
    $notice_msg = __( 'Table cloned as a new draft successfully.', 'woo-product-table' );
}
?>

<div class="wpt-dashboard-wrap">
    <!-- Sticky Top Navigation Header Group -->
    <div class="wpt-sticky-header-wrap">
        <header class="wpt-top-header">
            <div class="wpt-top-header-left">
                <img src="<?php echo esc_url( $brand_logo ); ?>" alt="Woo Product Table Logo" class="wpt-brand-icon">
                <div class="wpt-brand-meta">
                    <div class="wpt-brand-title-row">
                        <h1 class="wpt-brand-title"><?php esc_html_e( 'Product Tables', 'woo-product-table' ); ?></h1>
                        <span class="wpt-badge-version">v<?php echo esc_html( $metrics['plugin_version'] ); ?></span>
                        <?php if ( $metrics['is_pro'] ) : ?>
                            <span class="wpt-badge-pro" title="<?php esc_attr_e( 'Woo Product Table Pro Active', 'woo-product-table' ); ?>">
                                <i class="wpt-heart-filled"></i> PRO <?php echo ! empty( $metrics['pro_version'] ) ? 'v' . esc_html( $metrics['pro_version'] ) : ''; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <p class="wpt-brand-subtitle"><?php esc_html_e( 'Manage, edit, copy shortcodes, and scale all your store tables', 'woo-product-table' ); ?></p>
                </div>
            </div>
            <div class="wpt-top-header-right">
                <a href="<?php echo esc_url( $new_table_url ); ?>" class="wpt-btn-main wpt-btn-primary">
                    <span>+</span> <?php esc_html_e( 'Create New Table', 'woo-product-table' ); ?>
                </a>
                <a href="<?php echo esc_url( $templates_url ); ?>" class="wpt-btn-main wpt-btn-secondary" data-tab="templates">
                    <i class="wpt-table"></i> <?php esc_html_e( 'Explore Presets', 'woo-product-table' ); ?>
                </a>
                <a href="<?php echo esc_url( $doc_url ); ?>" target="_blank" class="wpt-btn-main wpt-btn-secondary">
                    <i class="wpt-note"></i> <?php esc_html_e( 'Documentation', 'woo-product-table' ); ?>
                </a>
            </div>
        </header>

        <!-- Sub-Navigation Bar -->
        <nav class="wpt-subnav-bar">
            <div class="wpt-subnav-inner">
                <a href="<?php echo esc_url( $dashboard_url ); ?>" class="wpt-subnav-link" data-tab="dashboard">
                    <i class="wpt-laptop"></i> <?php esc_html_e( 'Dashboard', 'woo-product-table' ); ?>
                </a>
                <a href="<?php echo esc_url( $all_tables_url ); ?>" class="wpt-subnav-link active" data-tab="all-tables">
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
        <?php if ( ! empty( $notice_msg ) ) : ?>
            <div class="wpt-flash-notice wpt-notice-<?php echo esc_attr( $notice_type ); ?>">
                <span>✓</span> <?php echo esc_html( $notice_msg ); ?>
            </div>
        <?php endif; ?>

        <!-- Tables Manager Card (Same exact design as Dashboard Recent Tables) -->
        <section class="wpt-panel-card">
            <div class="wpt-panel-header" style="flex-wrap: wrap; gap: 16px;">
                <div class="wpt-panel-title-area">
                    <h3 class="wpt-panel-title"><?php esc_html_e( 'All Product Tables', 'woo-product-table' ); ?></h3>
                    <span class="wpt-panel-count"><?php echo esc_html( $total ); ?> <?php esc_html_e( 'total tables', 'woo-product-table' ); ?></span>
                </div>

                <!-- Status Filter Pills -->
                <?php
                $base_filter_url = ! empty( $search_req ) ? add_query_arg( 's', $search_req, $all_tables_url ) : $all_tables_url;
                ?>
                <div class="wpt-status-filters" style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                    <a href="<?php echo esc_url( $base_filter_url ); ?>" class="wpt-filter-chip <?php echo 'all' === $status_req ? 'active' : ''; ?>" data-status="all">
                        <?php esc_html_e( 'All', 'woo-product-table' ); ?> (<?php echo esc_html( $counts['all'] ); ?>)
                    </a>
                    <a href="<?php echo esc_url( add_query_arg( 'post_status', 'publish', $base_filter_url ) ); ?>" class="wpt-filter-chip <?php echo 'publish' === $status_req ? 'active' : ''; ?>" data-status="publish">
                        <?php esc_html_e( 'Published', 'woo-product-table' ); ?> (<?php echo esc_html( $counts['publish'] ); ?>)
                    </a>
                    <?php if ( $counts['draft'] > 0 ) : ?>
                        <a href="<?php echo esc_url( add_query_arg( 'post_status', 'draft', $base_filter_url ) ); ?>" class="wpt-filter-chip <?php echo 'draft' === $status_req ? 'active' : ''; ?>" data-status="draft">
                            <?php esc_html_e( 'Drafts', 'woo-product-table' ); ?> (<?php echo esc_html( $counts['draft'] ); ?>)
                        </a>
                    <?php endif; ?>
                    <?php if ( $counts['trash'] > 0 ) : ?>
                        <a href="<?php echo esc_url( add_query_arg( 'post_status', 'trash', $base_filter_url ) ); ?>" class="wpt-filter-chip <?php echo 'trash' === $status_req ? 'active' : ''; ?>" style="color: #ef4444;" data-status="trash">
                            <?php esc_html_e( 'Trash', 'woo-product-table' ); ?> (<?php echo esc_html( $counts['trash'] ); ?>)
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Search & Actions -->
                <div class="wpt-panel-actions" style="display: flex; gap: 10px; align-items: center;">
                    <form method="get" action="<?php echo esc_url( $all_tables_url ); ?>" class="wpt-search-form" style="display: flex; align-items: center; margin: 0;">
                        <input type="hidden" name="post_type" value="wpt_product_table">
                        <?php if ( 'all' !== $status_req ) : ?>
                            <input type="hidden" name="post_status" value="<?php echo esc_attr( $status_req ); ?>">
                        <?php endif; ?>
                        <div class="wpt-search-box-wrap" style="position: relative;">
                            <i class="wpt-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--wpt-text-muted); font-size: 13px; pointer-events: none;"></i>
                            <input type="text" id="wpt-table-search" name="s" class="wpt-table-search-input" placeholder="<?php esc_attr_e( 'Search tables by title or ID...', 'woo-product-table' ); ?>" value="<?php echo esc_attr( $search_req ); ?>" style="padding-left: 32px; padding-right: 28px;">
                            <?php if ( ! empty( $search_req ) ) : ?>
                                <a href="<?php echo esc_url( 'all' !== $status_req ? add_query_arg( 'post_status', $status_req, $all_tables_url ) : $all_tables_url ); ?>" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); color: var(--wpt-text-muted); text-decoration: none; font-size: 13px; font-weight: bold;" title="<?php esc_attr_e( 'Clear search', 'woo-product-table' ); ?>">✕</a>
                            <?php endif; ?>
                        </div>
                    </form>
                    <a href="<?php echo esc_url( $new_table_url ); ?>" class="wpt-btn-main wpt-btn-primary" style="font-size: 12.5px; padding: 8px 16px;">
                        <span>+</span> <?php esc_html_e( 'Add Table', 'woo-product-table' ); ?>
                    </a>
                </div>
            </div>

            <div id="wpt-tables-container">
                <?php Dashboard_Handler::render_table_rows_and_pagination( $data, $paged, $search_req, $all_tables_url ); ?>
            </div>
        </section>
    </div>
</div>
