<?php
namespace WOO_PRODUCT_TABLE\Admin\Handle;

use WOO_PRODUCT_TABLE\Core\Base;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Dashboard & Navigation Data Provider and Action Handler.
 *
 * @since 3.4.4
 * @package WOO_PRODUCT_TABLE\Admin\Handle
 */
class Dashboard_Handler extends Base
{
    /**
     * Initialize hooks.
     */
    public function run()
    {
        add_action( 'admin_post_wpt_create_table_from_preset', [ $this, 'create_table_from_preset' ] );
        add_action( 'wp_ajax_wpt_filter_tables', [ $this, 'ajax_filter_tables' ] );
        add_action( 'wp_ajax_wpt_switch_subnav_tab', [ $this, 'ajax_switch_subnav_tab' ] );
    }

    /**
     * Get aggregate statistics for the dashboard.
     *
     * @return array
     */
    public static function get_metrics()
    {
        $table_counts = wp_count_posts( 'wpt_product_table' );
        $published_tables = isset( $table_counts->publish ) ? (int) $table_counts->publish : 0;
        $draft_tables     = isset( $table_counts->draft ) ? (int) $table_counts->draft : 0;
        $total_tables     = $published_tables + $draft_tables;

        $wc_active = class_exists( 'WooCommerce' );
        $total_products = 0;
        $wc_version = '';

        if ( $wc_active ) {
            $product_counts = wp_count_posts( 'product' );
            $total_products = isset( $product_counts->publish ) ? (int) $product_counts->publish : 0;
            $wc_version = defined( 'WC_VERSION' ) ? WC_VERSION : '';
        }

        $pro_version = '';
        if ( defined( 'WPT_PRO_DEV_VERSION' ) ) {
            $pro_version = WPT_PRO_DEV_VERSION;
        } elseif ( class_exists( '\WOO_Product_Table' ) && method_exists( '\WOO_Product_Table', 'getVersion' ) ) {
            $pro_version = \WOO_Product_Table::getVersion();
        }

        $is_pro = ! empty( $pro_version ) || ( function_exists( 'wpt_is_pro' ) ? wpt_is_pro() : defined( 'WPT_PRO_DEV_VERSION' ) );

        return [
            'total_tables'     => $total_tables,
            'published_tables' => $published_tables,
            'draft_tables'     => $draft_tables,
            'wc_active'        => $wc_active,
            'wc_version'       => $wc_version,
            'total_products'   => $total_products,
            'php_version'      => phpversion(),
            'memory_limit'     => ini_get( 'memory_limit' ),
            'plugin_version'   => defined( 'WPT_DEV_VERSION' ) ? WPT_DEV_VERSION : '3.4.3',
            'pro_version'      => $pro_version,
            'is_pro'           => $is_pro,
        ];
    }

    /**
     * Retrieve recent product tables with formatted metadata.
     *
     * @param int $limit
     * @return array
     */
    public static function get_recent_tables( $limit = 10 )
    {
        $query = new \WP_Query( [
            'post_type'      => 'wpt_product_table',
            'post_status'    => [ 'publish', 'draft' ],
            'posts_per_page' => $limit,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'no_found_rows'  => true,
        ] );

        $tables = [];

        if ( $query->have_posts() ) {
            while ( $query->have_posts() ) {
                $query->the_post();
                $post_id    = get_the_ID();
                $post_title = get_the_title();
                if ( empty( $post_title ) ) {
                    $post_title = sprintf( __( '(Table #%d - Untitled)', 'woo-product-table' ), $post_id );
                }

                $clean_title = preg_replace( '/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', '', $post_title );
                $shortcode   = sprintf( '[Product_Table id="%d" name="%s"]', $post_id, esc_attr( $clean_title ) );

                $duplicate_url = wp_nonce_url(
                    admin_url( 'admin.php?action=wpt_duplicate_as_draft&post=' . $post_id ),
                    'duplicate.php',
                    'duplicate_nonce'
                );

                $view_url = get_permalink( $post_id );
                if ( 'publish' !== get_post_status( $post_id ) ) {
                    $preview_link = get_preview_post_link( $post_id );
                    if ( ! empty( $preview_link ) ) {
                        $view_url = $preview_link;
                    }
                }

                $tables[] = [
                    'id'            => $post_id,
                    'title'         => $post_title,
                    'status'        => get_post_status(),
                    'date'          => get_the_date( 'M j, Y' ),
                    'shortcode'     => $shortcode,
                    'edit_url'      => get_edit_post_link( $post_id ),
                    'duplicate_url' => $duplicate_url,
                    'view_url'      => $view_url,
                    'embed_url'     => function_exists( 'wpt_get_live_preview_url' ) ? wpt_get_live_preview_url( $post_id, true ) : '',
                    'external_url'  => function_exists( 'wpt_get_live_preview_url' ) ? wpt_get_live_preview_url( $post_id, false ) : $view_url,
                ];
            }
            wp_reset_postdata();
        }

        return $tables;
    }

    /**
     * Retrieve all product tables with full pagination, status filtering, and search.
     *
     * @param array $args
     * @return array
     */
    public static function get_all_tables( $args = [] )
    {
        $paged       = isset( $args['paged'] ) ? max( 1, absint( $args['paged'] ) ) : 1;
        $per_page    = isset( $args['per_page'] ) ? max( 1, absint( $args['per_page'] ) ) : 20;
        $status_req  = isset( $args['status'] ) ? sanitize_key( $args['status'] ) : 'all';
        $search      = isset( $args['s'] ) ? sanitize_text_field( wp_unslash( $args['s'] ) ) : '';

        // Status counts
        $post_counts   = wp_count_posts( 'wpt_product_table' );
        $publish_count = isset( $post_counts->publish ) ? (int) $post_counts->publish : 0;
        $draft_count   = isset( $post_counts->draft ) ? (int) $post_counts->draft : 0;
        $trash_count   = isset( $post_counts->trash ) ? (int) $post_counts->trash : 0;
        $all_count     = $publish_count + $draft_count;

        $counts = [
            'all'     => $all_count,
            'publish' => $publish_count,
            'draft'   => $draft_count,
            'trash'   => $trash_count,
        ];

        // Determine query post status
        if ( 'publish' === $status_req ) {
            $post_status = [ 'publish' ];
        } elseif ( 'draft' === $status_req ) {
            $post_status = [ 'draft' ];
        } elseif ( 'trash' === $status_req ) {
            $post_status = [ 'trash' ];
        } else {
            $post_status = [ 'publish', 'draft' ];
        }

        $query_args = [
            'post_type'      => 'wpt_product_table',
            'post_status'    => $post_status,
            'posts_per_page' => $per_page,
            'paged'          => $paged,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ];

        if ( ! empty( $search ) ) {
            if ( is_numeric( $search ) ) {
                $query_args['p'] = absint( $search );
            } else {
                $query_args['s'] = $search;
            }
        }

        $query  = new \WP_Query( $query_args );
        $tables = [];

        if ( $query->have_posts() ) {
            while ( $query->have_posts() ) {
                $query->the_post();
                $post_id    = get_the_ID();
                $post_title = get_the_title();
                if ( empty( $post_title ) ) {
                    $post_title = sprintf( __( '(Table #%d - Untitled)', 'woo-product-table' ), $post_id );
                }

                $clean_title = preg_replace( '/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', '', $post_title );
                $shortcode   = sprintf( '[Product_Table id="%d" name="%s"]', $post_id, esc_attr( $clean_title ) );

                $duplicate_url = wp_nonce_url(
                    admin_url( 'admin.php?action=wpt_duplicate_as_draft&post=' . $post_id ),
                    'duplicate.php',
                    'duplicate_nonce'
                );

                $trash_url = wp_nonce_url(
                    admin_url( 'post.php?action=trash&post=' . $post_id ),
                    'trash-post_' . $post_id
                );

                $untrash_url = wp_nonce_url(
                    admin_url( 'post.php?action=untrash&post=' . $post_id ),
                    'untrash-post_' . $post_id
                );

                $delete_url = wp_nonce_url(
                    admin_url( 'post.php?action=delete&post=' . $post_id ),
                    'delete-post_' . $post_id
                );

                $view_url = get_permalink( $post_id );
                if ( 'publish' !== get_post_status( $post_id ) ) {
                    $preview_link = get_preview_post_link( $post_id );
                    if ( ! empty( $preview_link ) ) {
                        $view_url = $preview_link;
                    }
                }

                $tables[] = [
                    'id'            => $post_id,
                    'title'         => $post_title,
                    'status'        => get_post_status(),
                    'date'          => get_the_date( 'M j, Y' ),
                    'shortcode'     => $shortcode,
                    'edit_url'      => get_edit_post_link( $post_id ),
                    'duplicate_url' => $duplicate_url,
                    'trash_url'     => $trash_url,
                    'untrash_url'   => $untrash_url,
                    'delete_url'    => $delete_url,
                    'view_url'      => $view_url,
                    'embed_url'     => function_exists( 'wpt_get_live_preview_url' ) ? wpt_get_live_preview_url( $post_id, true ) : '',
                    'external_url'  => function_exists( 'wpt_get_live_preview_url' ) ? wpt_get_live_preview_url( $post_id, false ) : $view_url,
                ];
            }
            wp_reset_postdata();
        }

        return [
            'tables'        => $tables,
            'total_tables'  => (int) $query->found_posts,
            'max_num_pages' => (int) $query->max_num_pages,
            'current_page'  => $paged,
            'counts'        => $counts,
            'status'        => $status_req,
            'search'        => $search,
        ];
    }

    /**
     * AJAX handler for seamless non-reloading table filtering and pagination.
     *
     * @return void
     */
    public function ajax_filter_tables()
    {
        check_ajax_referer( 'wpt_dashboard_nonce', 'security' );

        if ( ! current_user_can( 'edit_posts' ) ) {
            wp_send_json_error( [ 'message' => __( 'Permission denied.', 'woo-product-table' ) ] );
        }

        $paged      = isset( $_POST['paged'] ) ? max( 1, absint( $_POST['paged'] ) ) : 1;
        $status_req = isset( $_POST['post_status'] ) ? sanitize_key( $_POST['post_status'] ) : 'all';
        $search_req = isset( $_POST['s'] ) ? sanitize_text_field( wp_unslash( $_POST['s'] ) ) : '';

        $data = self::get_all_tables( [
            'paged'    => $paged,
            'per_page' => 20,
            'status'   => $status_req,
            's'        => $search_req,
        ] );

        $all_tables_url = admin_url( 'edit.php?post_type=wpt_product_table' );
        $url_args = [];
        if ( 'all' !== $status_req ) {
            $url_args['post_status'] = $status_req;
        }
        if ( $paged > 1 ) {
            $url_args['paged'] = $paged;
        }
        if ( ! empty( $search_req ) ) {
            $url_args['s'] = $search_req;
        }
        $updated_url = ! empty( $url_args ) ? add_query_arg( $url_args, $all_tables_url ) : $all_tables_url;

        ob_start();
        self::render_table_rows_and_pagination( $data, $paged, $search_req, $all_tables_url );
        $html = ob_get_clean();

        wp_send_json_success( [
            'html'       => $html,
            'total'      => $data['total_tables'],
            'total_text' => sprintf( __( '%d total tables', 'woo-product-table' ), $data['total_tables'] ),
            'counts'     => $data['counts'],
            'url'        => $updated_url,
            'status'     => $status_req,
        ] );
    }

    /**
     * AJAX handler for seamless non-reloading tab navigation.
     * Switches between Dashboard, All Tables, Templates, and Addons & Tools.
     *
     * @return void
     */
    public function ajax_switch_subnav_tab()
    {
        check_ajax_referer( 'wpt_dashboard_nonce', 'security' );

        if ( ! current_user_can( 'edit_posts' ) ) {
            wp_send_json_error( [ 'message' => __( 'Permission denied.', 'woo-product-table' ) ] );
        }

        $tab = isset( $_POST['tab'] ) ? sanitize_key( $_POST['tab'] ) : 'dashboard';
        $page_dir = dirname( __DIR__ ) . '/page/';

        $tab_configs = [
            'dashboard' => [
                'file'      => $page_dir . 'dashboard.php',
                'title'     => sprintf( __( 'Dashboard %s Woo Product Table', 'woo-product-table' ), '&lsaquo;' ),
                'url'       => admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-dashboard' ),
                'menu_slug' => 'wpt-dashboard',
            ],
            'all-tables' => [
                'file'      => $page_dir . 'all-tables.php',
                'title'     => sprintf( __( 'Product Tables %s Woo Product Table', 'woo-product-table' ), '&lsaquo;' ),
                'url'       => admin_url( 'edit.php?post_type=wpt_product_table' ),
                'menu_slug' => 'edit.php?post_type=wpt_product_table',
            ],
            'templates' => [
                'file'      => $page_dir . 'templates-library.php',
                'title'     => sprintf( __( 'Starter Templates %s Woo Product Table', 'woo-product-table' ), '&lsaquo;' ),
                'url'       => admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-templates' ),
                'menu_slug' => 'wpt-templates',
            ],
            'ecosystem' => [
                'file'      => $page_dir . 'ecosystem.php',
                'title'     => sprintf( __( 'Addons & Tools %s Woo Product Table', 'woo-product-table' ), '&lsaquo;' ),
                'url'       => admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-ecosystem' ),
                'menu_slug' => 'wpt-ecosystem',
            ],
        ];

        if ( ! isset( $tab_configs[ $tab ] ) || ! file_exists( $tab_configs[ $tab ]['file'] ) ) {
            wp_send_json_error( [ 'message' => __( 'Invalid tab.', 'woo-product-table' ) ] );
        }

        $config = $tab_configs[ $tab ];

        // Extract query args if target_url was provided
        $target_url = $config['url'];
        if ( ! empty( $_POST['target_url'] ) ) {
            $parsed = wp_parse_url( sanitize_text_field( wp_unslash( $_POST['target_url'] ) ) );
            if ( ! empty( $parsed['query'] ) ) {
                parse_str( $parsed['query'], $query_args );
                if ( 'all-tables' === $tab ) {
                    if ( isset( $query_args['post_status'] ) ) {
                        $_GET['post_status'] = sanitize_key( $query_args['post_status'] );
                    }
                    if ( isset( $query_args['paged'] ) ) {
                        $_GET['paged'] = max( 1, absint( $query_args['paged'] ) );
                    }
                    if ( isset( $query_args['s'] ) ) {
                        $_GET['s'] = sanitize_text_field( $query_args['s'] );
                    }
                    $target_url = add_query_arg( array_intersect_key( $query_args, array_flip( [ 'post_status', 'paged', 's' ] ) ), $config['url'] );
                }
            }
        }

        ob_start();
        include $config['file'];
        $html = ob_get_clean();

        wp_send_json_success( [
            'tab'       => $tab,
            'html'      => $html,
            'title'     => html_entity_decode( $config['title'] ),
            'url'       => $target_url,
            'menu_slug' => $config['menu_slug'],
        ] );
    }

    /**
     * Render the clean SaaS table and pagination HTML.
     *
     * @param array  $data
     * @param int    $paged
     * @param string $search_req
     * @param string $all_tables_url
     * @return void
     */
    public static function render_table_rows_and_pagination( $data, $paged, $search_req, $all_tables_url )
    {
        $tables    = $data['tables'];
        $total     = $data['total_tables'];
        $max_pages = $data['max_num_pages'];
        $new_table_url = admin_url( 'post-new.php?post_type=wpt_product_table' );
        ?>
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
                            <tr data-status="<?php echo esc_attr( $table['status'] ); ?>">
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
                                    <div class="wpt-action-links" style="justify-content: flex-end; gap: 8px;">
                                        <?php if ( 'trash' === $table['status'] ) : ?>
                                            <a href="<?php echo esc_url( $table['untrash_url'] ); ?>" class="wpt-action-btn btn-edit" title="<?php esc_attr_e( 'Restore Table', 'woo-product-table' ); ?>">
                                                <i class="wpt-arrows-cw"></i> <?php esc_html_e( 'Restore', 'woo-product-table' ); ?>
                                            </a>
                                            <a href="<?php echo esc_url( $table['delete_url'] ); ?>" class="wpt-action-btn" style="color: #ef4444; border-color: #fecaca; background: #fef2f2;" onclick="return confirm('<?php esc_attr_e( 'Are you sure you want to permanently delete this table? This cannot be undone.', 'woo-product-table' ); ?>');" title="<?php esc_attr_e( 'Delete Permanently', 'woo-product-table' ); ?>">
                                                <i class="wpt-trash"></i> <?php esc_html_e( 'Delete', 'woo-product-table' ); ?>
                                            </a>
                                        <?php else : ?>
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
                                            <a href="<?php echo esc_url( $table['trash_url'] ); ?>" class="wpt-action-btn btn-trash" style="color: #94a3b8;" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#94a3b8'" onclick="return confirm('<?php esc_attr_e( 'Move this table to trash?', 'woo-product-table' ); ?>');" title="<?php esc_attr_e( 'Move to Trash', 'woo-product-table' ); ?>">
                                                <i class="wpt-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ( $max_pages > 1 ) : ?>
                <div class="wpt-pagination-wrap" style="display: flex; justify-content: space-between; align-items: center; padding: 20px 24px; border-top: 1px solid var(--wpt-border-light); flex-wrap: wrap; gap: 12px;">
                    <div class="wpt-pagination-info" style="font-size: 13px; color: var(--wpt-text-muted);">
                        <?php
                        $start = ( ( $paged - 1 ) * 20 ) + 1;
                        $end   = min( $total, $paged * 20 );
                        printf( esc_html__( 'Showing %1$d &ndash; %2$d of %3$d tables', 'woo-product-table' ), $start, $end, $total );
                        ?>
                    </div>
                    <div class="wpt-pagination-links">
                        <?php
                        echo paginate_links( [
                            'base'      => add_query_arg( 'paged', '%#%' ),
                            'format'    => '',
                            'prev_text' => '&laquo; ' . __( 'Prev', 'woo-product-table' ),
                            'next_text' => __( 'Next', 'woo-product-table' ) . ' &raquo;',
                            'total'     => $max_pages,
                            'current'   => $paged,
                        ] );
                        ?>
                    </div>
                </div>
            <?php endif; ?>

        <?php else : ?>
            <div class="wpt-empty-state">
                <div class="wpt-empty-icon"><i class="wpt-table"></i></div>
                <h4 class="wpt-empty-title">
                    <?php echo ! empty( $search_req ) ? sprintf( esc_html__( 'No tables matched "%s"', 'woo-product-table' ), esc_html( $search_req ) ) : esc_html__( 'No Product Tables Found', 'woo-product-table' ); ?>
                </h4>
                <p class="wpt-empty-desc">
                    <?php echo ! empty( $search_req ) ? esc_html__( 'Try searching for a different term or clear your search query.', 'woo-product-table' ) : esc_html__( 'Create your first table using our drag-and-drop table builder or pick a ready starter preset.', 'woo-product-table' ); ?>
                </p>
                <a href="<?php echo esc_url( $new_table_url ); ?>" class="wpt-btn-main wpt-btn-primary">
                    <span>+</span> <?php esc_html_e( 'Create New Table', 'woo-product-table' ); ?>
                </a>
            </div>
        <?php endif; ?>
        <?php
    }

    /**
     * Pre-defined starter template presets.
     *
     * @return array
     */
    public static function get_template_presets()
    {
        return [
            'wholesale' => [
                'id'          => 'wholesale',
                'title'       => __( 'Wholesale & B2B Order Form', 'woo-product-table' ),
                'category'    => 'wholesale',
                'badge'       => __( 'Most Popular', 'woo-product-table' ),
                'badge_class' => 'wpt-badge-popular',
                'icon'        => 'wpt-cart',
                'desc'        => __( 'High-volume ordering with SKU, thumbnail, quantity steppers, variation dropdowns, and batch add-to-cart.', 'woo-product-table' ),
                'columns'     => [ 'tick', 'thumbnails', 'product_title', 'sku', 'price', 'quantity', 'action' ],
                'chips'       => [ 'SKU', 'Quantity', 'Batch Cart', 'Variations' ],
            ],
            'restaurant' => [
                'id'          => 'restaurant',
                'title'       => __( 'Restaurant & Food Menu', 'woo-product-table' ),
                'category'    => 'restaurant',
                'badge'       => __( 'Food & Cafe', 'woo-product-table' ),
                'badge_class' => 'wpt-badge-emerald',
                'icon'        => 'wpt-table',
                'desc'        => __( 'Appetizing food menu layout with high-res thumbnails, item descriptions, dietary highlights, and instant order.', 'woo-product-table' ),
                'columns'     => [ 'thumbnails', 'product_title', 'description', 'price', 'action' ],
                'chips'       => [ 'Thumbnails', 'Short Info', 'Pricing', 'Quick Order' ],
            ],
            'digital' => [
                'id'          => 'digital',
                'title'       => __( 'Audio & Digital Downloads', 'woo-product-table' ),
                'category'    => 'digital',
                'badge'       => __( 'Digital Goods', 'woo-product-table' ),
                'badge_class' => 'wpt-badge-purple',
                'icon'        => 'wpt-note',
                'desc'        => __( 'Optimized for music tracks, audio samples, software licenses, ebooks, and instant downloadable products.', 'woo-product-table' ),
                'columns'     => [ 'thumbnails', 'product_title', 'audio', 'price', 'action' ],
                'chips'       => [ 'Audio Player', 'File Size', 'Instant Buy' ],
            ],
            'hardware' => [
                'id'          => 'hardware',
                'title'       => __( 'Tech Specs & Electronics Sheet', 'woo-product-table' ),
                'category'    => 'specs',
                'badge'       => __( 'Spec Matrix', 'woo-product-table' ),
                'badge_class' => 'wpt-badge-blue',
                'icon'        => 'wpt-laptop',
                'desc'        => __( 'Detailed comparison matrix showcasing product attributes, model numbers, stock indicators, and specs.', 'woo-product-table' ),
                'columns'     => [ 'thumbnails', 'product_title', 'sku', 'attributes', 'stock', 'price', 'action' ],
                'chips'       => [ 'Stock Status', 'Attributes', 'SKU Details' ],
            ],
            'apparel' => [
                'id'          => 'apparel',
                'title'       => __( 'Fashion & Apparel Catalog', 'woo-product-table' ),
                'category'    => 'fashion',
                'badge'       => __( 'Retail & Fashion', 'woo-product-table' ),
                'badge_class' => 'wpt-badge-pink',
                'icon'        => 'wpt-heart-filled',
                'desc'        => __( 'Showcase apparel, shoes, and lifestyle goods with size/color variation selectors and bulk add-to-cart.', 'woo-product-table' ),
                'columns'     => [ 'thumbnails', 'product_title', 'variations', 'price', 'quantity', 'action' ],
                'chips'       => [ 'Color/Size', 'Gallery Preview', 'Bulk Select' ],
            ],
            'compact' => [
                'id'          => 'compact',
                'title'       => __( 'Compact Price List & Spare Parts', 'woo-product-table' ),
                'category'    => 'compact',
                'badge'       => __( 'High Density', 'woo-product-table' ),
                'badge_class' => 'wpt-badge-dark',
                'icon'        => 'wpt-arrows-cw',
                'desc'        => __( 'Ultra-clean, high-density line item list for massive catalogs, spare part books, and wholesale price sheets.', 'woo-product-table' ),
                'columns'     => [ 'serial_number', 'product_title', 'sku', 'price', 'action' ],
                'chips'       => [ 'SL Numbers', 'Fast Load', 'Minimalist' ],
            ],
        ];
    }

    /**
     * Handle one-click table creation from a preset template.
     */
    public function create_table_from_preset()
    {
        if ( ! current_user_can( 'edit_posts' ) ) {
            wp_die( esc_html__( 'You do not have permission to create tables.', 'woo-product-table' ) );
        }

        check_admin_referer( 'wpt_create_preset_action', 'wpt_preset_nonce' );

        $preset_key = isset( $_GET['preset'] ) ? sanitize_key( $_GET['preset'] ) : 'wholesale';
        $presets    = self::get_template_presets();
        $preset     = isset( $presets[ $preset_key ] ) ? $presets[ $preset_key ] : $presets['wholesale'];

        $post_title = sprintf( __( '%s (Starter)', 'woo-product-table' ), $preset['title'] );

        $post_id = wp_insert_post( [
            'post_title'  => $post_title,
            'post_type'   => 'wpt_product_table',
            'post_status' => 'publish',
        ] );

        if ( ! is_wp_error( $post_id ) && $post_id ) {
            // Save enabled column array for this table
            $enabled_columns = [];
            foreach ( $preset['columns'] as $col ) {
                $enabled_columns[ $col ] = $col;
            }
            update_post_meta( $post_id, 'enabled_column_array', $enabled_columns );

            wp_redirect( admin_url( 'post.php?post=' . $post_id . '&action=edit' ) );
            exit;
        }

        wp_redirect( admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-dashboard' ) );
        exit;
    }
}
