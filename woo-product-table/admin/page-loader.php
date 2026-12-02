<?php
namespace WOO_PRODUCT_TABLE\Admin;

use WOO_PRODUCT_TABLE\Core\Base;
use WOO_PRODUCT_TABLE\Admin\Handle\Notice_Framework;
use CodeAstrology\Shared\Sale_Notice;

class Page_Loader extends Base
{
    public $main_slug = 'edit.php?post_type=wpt_product_table';
    public $page_folder_dir;
    public $topbar_file;
    public $topbar_sub_title;

    public $is_pro; //I tried to load inside hook, then make it public
    protected $pro_version;
    protected $license;
    protected $direct;
    public $notice_framework;

    public function __construct()
    {

        require_once $this->base_dir . 'admin/class-codeastrology-expert-services.php';
        require_once $this->base_dir . 'admin/handle/class-sale-notice.php';
        require_once $this->base_dir . 'admin/handle/class-dashboard.php';

        $dashboard_handler = new \WOO_PRODUCT_TABLE\Admin\Handle\Dashboard_Handler();
        $dashboard_handler->run();

        $this->is_pro = defined( 'WPT_PRO_DEV_VERSION' );

        Sale_Notice::register( array(
            'key'           => 'product-table-for-woocommerce',
            'plugin_name'   => 'Product Table for WooCommerce',
            'capability'    => WPT_CAPABILITY,
            'screen_tokens' => array( 'wpt_product_table', 'woo-product-table', 'wpt-' ),
            'purchase_url'  => 'https://wooproducttable.com/pricing/',
            'has_premium'   => true,
            'exclude_pages' => array( 'wpt-free-store-audit' ),
            'is_premium'    => function() {
                return defined( 'WPT_PRO_DEV_VERSION' );
            },
            'headline'      => __( 'Super Sale on Woo Product Table Pro', 'woo-product-table' ),
            'description'   => __( 'Unlock premium product-table features at a special limited-time price.', 'woo-product-table' ),
        ) );
        
        $this->notice_framework = new Notice_Framework();
        $this->notice_framework->plugins_recommendation();

        if($this->is_pro && class_exists( '\WOO_Product_Table' ) && ! defined('WPT_NEW_PREMIUM') ){
            $this->pro_version = WPT_PRO_DEV_VERSION;
            $this->handle_license_n_update();
            // $this->notice_framework->offer_in_premium();
        }else{
            // $this->notice_framework->offer_4_premium_in_free();
        }
        $this->page_folder_dir = $this->base_dir . 'admin/page/';
        $this->topbar_file = $this->page_folder_dir . 'topbar.php';
        $this->topbar_sub_title = __("Manage and Settings", "woo-product-table");

        \CodeAstrology\Shared\Expert_Services::register( array(
            'key'            => 'product-table-for-woocommerce',
            'plugin_name'    => __( 'Product Table for WooCommerce', 'woo-product-table' ),
            'plugin_version' => WPT_DEV_VERSION,
            'parent_slug'    => $this->main_slug,
            'menu_slug'      => 'wpt-free-store-audit',
            'menu_title'     => __( 'Free Store Audit', 'woo-product-table' ),
            'admin_page_path' => 'edit.php?post_type=wpt_product_table&page=wpt-free-store-audit',
            'capability'     => WPT_CAPABILITY,
            'asset_url'      => $this->base_url . 'assets/css/expert-services.css',
            'asset_pages'    => array( 'woo-product-table-config' ),
            'page_mode'      => 'audit',
            'headline'       => __( 'Get a Free Audit of Your WooCommerce Store', 'woo-product-table' ),
            'description'    => __( 'Discover what may be slowing down, weakening, or costing sales on your WooCommerce store. We audit speed, plugins, SEO visibility, checkout experience, basic security signals, and your Product Table setup—then share clear, practical recommendations.', 'woo-product-table' ),
            'settings_eyebrow' => __( 'FREE STORE AUDIT', 'woo-product-table' ),
            'settings_description' => __( 'Let our team audit your Product Table experience and key WordPress, WooCommerce, speed, SEO, checkout, plugin, and security signals.', 'woo-product-table' ),
            'settings_button_text' => __( 'Request Free Audit', 'woo-product-table' ),
            'audit_focus_icon' => 'dashicons-screenoptions',
            'audit_focus_title' => __( 'Product Table & Store UX', 'woo-product-table' ),
            'audit_focus_description' => __( 'Table layout, mobile usability, filters, product selection, bulk ordering, and the path from browsing to cart.', 'woo-product-table' ),
            'services'       => array(
                __( 'Custom WooCommerce product tables and catalogs', 'woo-product-table' ),
                __( 'Wholesale, B2B, and bulk-ordering workflows', 'woo-product-table' ),
                __( 'Advanced search, filters, columns, and table layouts', 'woo-product-table' ),
                __( 'Cart, checkout, pricing, and ordering customization', 'woo-product-table' ),
                __( 'Plugin integrations and custom WooCommerce features', 'woo-product-table' ),
                __( 'Bug fixing, performance optimization, and maintenance', 'woo-product-table' ),
            ),
            'contact_email'  => 'contact@codeastrology.com',
            'gmail_email'    => 'codersaiful@gmail.com',
            'contact_url'    => 'https://forms.gle/EQXNvD6LBh8HqQjy9',
        ) );
    }

    public function run()
    {
        
        //has come from admin/menu_plugin_settings_link.php file
        add_action( 'admin_menu', [$this, 'admin_menu'], 2 );
        add_action( 'admin_menu', [$this, 'reorder_admin_menu'], 999 );
        add_filter('admin_body_class', [$this, 'body_class']);
        add_action( 'admin_enqueue_scripts', [$this, 'admin_enqueue_scripts'] );
        add_action( 'load-edit.php', [$this, 'load_all_tables_page'] );
        add_action( 'edit_form_top', [$this, 'render_post_edit_topbar'] );
        add_action( 'current_screen', [$this, 'setup_store_audit_topbar'] );
        add_action( 'wpt_product_table_page_wpt-free-store-audit', [$this, 'render_audit_topbar'], 1 );
        add_action( 'woo-product-table_page_wpt-free-store-audit', [$this, 'render_audit_topbar'], 1 );

        if ( class_exists( '\WOO_PRODUCT_TABLE\Admin\Appseros\Src\Client' ) ) {
            $client = new \WOO_PRODUCT_TABLE\Admin\Appseros\Src\Client( 'e8d12f8a-54f6-488e-9437-480fe6b3bc27', 'Woo Product Table', WPT_FILE );
            $client->insights()->init();
        }

    }

    public function dashboard_page_render()
    {
        include $this->page_folder_dir . 'dashboard.php';
    }

    public function templates_page_render()
    {
        include $this->page_folder_dir . 'templates-library.php';
    }

    public function ecosystem_page_render()
    {
        include $this->page_folder_dir . 'ecosystem.php';
    }

    public function load_all_tables_page()
    {
        global $typenow, $title;
        if ( $typenow === 'wpt_product_table' && empty( $_GET['page'] ) ) {
            $post_type_object = get_post_type_object( 'wpt_product_table' );
            $title = $post_type_object && isset( $post_type_object->labels->name ) ? $post_type_object->labels->name : __( 'Product Tables', 'woo-product-table' );
            require_once ABSPATH . 'wp-admin/admin-header.php';
            include $this->page_folder_dir . 'all-tables.php';
            require_once ABSPATH . 'wp-admin/admin-footer.php';
            exit;
        }
    }

    public function render_post_edit_topbar( $post )
    {
        if ( isset( $post->post_type ) && $post->post_type === 'wpt_product_table' ) {
            include $this->topbar_file;
        }
    }

    public function setup_store_audit_topbar( $current_screen )
    {
        if ( ! is_admin() || empty( $current_screen ) ) {
            return;
        }

        $page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
        if ( $page !== 'wpt-free-store-audit' ) {
            return;
        }

        global $title;
        if ( empty( $title ) ) {
            $title = __( 'Free Store Audit', 'woo-product-table' );
        }

        if ( ! empty( $current_screen->id ) ) {
            add_action( $current_screen->id, [$this, 'render_audit_topbar'], 1 );
        }
    }

    public function render_audit_topbar()
    {
        if ( ! empty( $GLOBALS['wpt_topbar_rendered'] ) ) {
            return;
        }
        $GLOBALS['wpt_topbar_rendered'] = true;

        $this->topbar_sub_title = __( 'Get a free expert audit for your WooCommerce store', 'woo-product-table' );
        if ( ! empty( $this->topbar_file ) && file_exists( $this->topbar_file ) ) {
            include $this->topbar_file;
        }
    }

    public function configure_page_render()
    {
        include $this->topbar_file;
        if( ! $this->is_pro ){
            include $this->page_folder_dir . 'premium-link-header.php';
        }
        include $this->page_folder_dir . 'configure.php';
    }

    public function admin_menu()
    {
        $proString = $this->is_pro ? esc_html__( ' Pro', 'woo-product-table' ) : '';

        // 1. Dashboard (The Main Hub)
        add_submenu_page(
            $this->main_slug,
            esc_html__( 'Dashboard', 'woo-product-table' ),
            esc_html__( 'Dashboard', 'woo-product-table' ),
            WPT_CAPABILITY,
            'wpt-dashboard',
            [$this, 'dashboard_page_render'],
            1
        );

        // 2. Starter Templates
        add_submenu_page(
            $this->main_slug,
            esc_html__( 'Templates', 'woo-product-table' ),
            esc_html__( 'Templates', 'woo-product-table' ),
            WPT_CAPABILITY,
            'wpt-templates',
            [$this, 'templates_page_render']
        );

        // 3. Table Settings
        add_submenu_page(
            $this->main_slug,
            esc_html__( 'Table Settings ', 'woo-product-table' ) . $proString,
            esc_html__( 'Table Settings', 'woo-product-table' ),
            WPT_CAPABILITY,
            'woo-product-table-config',
            [$this, 'configure_page_render']
        );

        // 4. Addons & Tools
        add_submenu_page(
            $this->main_slug,
            esc_html__( 'Addons & Tools', 'woo-product-table' ),
            esc_html__( 'Addons & Tools', 'woo-product-table' ),
            WPT_CAPABILITY,
            'wpt-ecosystem',
            [$this, 'ecosystem_page_render']
        );

        if (class_exists('\PSSG_Sync_Sheet\App\Handle\Quick_Table')) {
            add_submenu_page( $this->main_slug, esc_html__( 'Product Bulk Edit', 'woo-product-table' ) . $proString,  __( 'Bulk Edit', 'woo-product-table' ), WPT_CAPABILITY, 'wpt-product-quick-edit', [$this, 'product_quick_edit'] );
        }
        
        // Browse Plugins (legacy route preserved)
        add_submenu_page( $this->main_slug, esc_html__( 'Browse Plugins', 'woo-product-table' ),  esc_html__( 'Browse Plugins', 'woo-product-table' ), WPT_CAPABILITY, 'wpt-browse-plugins', [$this, 'browse_plugins_html'] );

        if( ! $this->is_pro ){
            //Get Premium link
            add_submenu_page( $this->main_slug, esc_html__( 'Get Premium', 'woo-product-table' ),  esc_html__( 'Get Premium', 'woo-product-table' ), 'read', 'https://wooproducttable.com/pricing/?utm_source=admin_menu&utm_medium=menu_item&utm_campaign=get_premium' );
        }
    }

    /**
     * Reorder submenus into a clean, intuitive hierarchy.
     * Puts Dashboard as the first item so clicking the main menu opens the Dashboard!
     * Cleans up repetitive promotional submenus from the left sidebar so it stays focused and uncluttered.
     */
    public function reorder_admin_menu()
    {
        // Prevent PHP 8.1+ strip_tags(null) deprecation notice in admin-header.php
        // for submenus removed from sidebar but accessed directly via URL/topbar
        global $title;
        $current_page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
        if ( empty( $title ) ) {
            if ( $current_page === 'wpt-free-store-audit' ) {
                $title = __( 'Free Store Audit', 'woo-product-table' );
            } elseif ( $current_page === 'wpt-browse-plugins' ) {
                $title = __( 'Browse Plugins', 'woo-product-table' );
            }
        }

        // Remove individual duplicate / promotional items from the left sidebar
        // (They are already integrated cleanly inside "Addons & Tools", Dashboard, and the topbar)
        remove_submenu_page( $this->main_slug, 'wpt-free-store-audit' );
        remove_submenu_page( $this->main_slug, 'wpt-browse-plugins' );

        global $submenu;
        if ( ! isset( $submenu[$this->main_slug] ) || ! is_array( $submenu[$this->main_slug] ) ) {
            return;
        }

        $menu_items = $submenu[$this->main_slug];
        $ordered = [];

        // Desired clean, focused order
        $priority_slugs = [
            'wpt-dashboard',
            'edit.php?post_type=wpt_product_table',
            'post-new.php?post_type=wpt_product_table',
            'wpt-templates',
            'woo-product-table-config',
            'wpt-ecosystem',
            'wpt-product-quick-edit',
            'woo-product-table-license',
        ];

        foreach ( $priority_slugs as $slug ) {
            foreach ( $menu_items as $key => $item ) {
                if ( isset( $item[2] ) && $item[2] === $slug ) {
                    $ordered[] = $item;
                    unset( $menu_items[$key] );
                    break;
                }
            }
        }

        // Append remaining items (like Get Premium for free version or custom items)
        foreach ( $menu_items as $item ) {
            if ( isset( $item[2] ) && is_string( $item[2] ) && $item[2] !== '' ) {
                $ordered[] = $item;
            }
        }

        $submenu[$this->main_slug] = $ordered;
    }

    public function body_class( $classes )
    {
        global $current_screen;

        $s_id = isset( $current_screen->id ) ? $current_screen->id : '';
        $current_page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
        
        if( $s_id == 'edit-wpt_product_table' || $s_id == 'wpt_product_table' ){
            $classes .= ' wpt-zero-body wpt-edit-table-page ';
        }else if( strpos( $s_id, $this->plugin_prefix ) !== false || strpos( $s_id, 'wpt_product_table' ) !== false || strpos( $s_id, 'wpt-free-store-audit' ) !== false ){
            $classes .= ' wpt-zero-body ';
        }
        
        if ( $current_page === 'wpt-browse-plugins' ) {
            $classes .= ' plugin-install-php wpt-browse-plugins-body ';
        }

        return $classes;

    }

    public function admin_enqueue_scripts()
    {
        global $current_screen;

        $s_id = isset( $current_screen->id ) ? $current_screen->id : '';
        if( strpos( $s_id, $this->plugin_prefix ) === false && strpos( $s_id, 'wpt_product_table' ) === false && strpos( $s_id, 'wpt-free-store-audit' ) === false ) return;

        add_filter('admin_footer_text',[$this, 'admin_footer_text']);

        $this->live_chat_script();

        $new_admin_css_file = $this->base_dir . 'assets/css/new-admin.css';
        $new_admin_css_ver  = file_exists( $new_admin_css_file ) ? filemtime( $new_admin_css_file ) : $this->dev_version;
        wp_register_style( $this->plugin_prefix . '-new-admin', $this->base_url . 'assets/css/new-admin.css', false, $new_admin_css_ver );
        wp_enqueue_style( $this->plugin_prefix . '-new-admin' );

        $js_ver  = file_exists( $this->base_dir . 'assets/js/wpt-dashboard.js' ) ? filemtime( $this->base_dir . 'assets/js/wpt-dashboard.js' ) : $this->dev_version;
        $css_ver = file_exists( $this->base_dir . 'assets/css/wpt-dashboard.css' ) ? filemtime( $this->base_dir . 'assets/css/wpt-dashboard.css' ) : $this->dev_version;

        // Enqueue modern clean dashboard styles and script (dependent on wpt-admin so it always overrides)
        wp_register_style( 'wpt-modern-dashboard', $this->base_url . 'assets/css/wpt-dashboard.css', [ 'wpt-admin', $this->plugin_prefix . '-new-admin' ], $css_ver );
        wp_enqueue_style( 'wpt-modern-dashboard' );

        wp_register_script( 'wpt-modern-dashboard-js', $this->base_url . 'assets/js/wpt-dashboard.js', [ 'jquery' ], $js_ver, true );
        wp_localize_script( 'wpt-modern-dashboard-js', 'wpt_dashboard_obj', [
            'ajax_url'      => admin_url( 'admin-ajax.php' ),
            'nonce'         => wp_create_nonce( 'wpt_dashboard_nonce' ),
            'tables_url'    => admin_url( 'edit.php?post_type=wpt_product_table' ),
            'dashboard_url' => admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-dashboard' ),
            'templates_url' => admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-templates' ),
            'ecosystem_url' => admin_url( 'edit.php?post_type=wpt_product_table&page=wpt-ecosystem' ),
        ] );
        wp_enqueue_script( 'wpt-modern-dashboard-js' );

        $current_page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
        if ( $current_page === 'wpt-browse-plugins' ) {
            wp_enqueue_script( 'plugin-install' );
            wp_enqueue_script( 'updates' );
            add_thickbox();
        }
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    protected function live_chat_script()
    {
        /**
         * how to disable live chat
         * add_filter('wpt_live_chat_bool','__return_false');
         */
        $live_chat_bool = apply_filters( 'wpt_live_chat_bool', true );
        if( ! $live_chat_bool ) return;
        ?>
        <!--Start of Tawk.to Script-->
        <script type="text/javascript">
        var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
        (function(){
        var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
        s1.async=true;
        s1.src='https://embed.tawk.to/628f5d4f7b967b1179915ad7/1g4009033';
        s1.charset='UTF-8';
        s1.setAttribute('crossorigin','*');
        s0.parentNode.insertBefore(s1,s0);
        })();
        </script>
        <!--End of Tawk.to Script-->
        <?php
    }

    public function admin_footer_text($text)
    {
        $rev_link = 'https://wordpress.org/support/plugin/woo-product-table/reviews/#new-post';
        
        $text = sprintf(
            /* translators: 1: Plugin review submit link 2: star rating */
			__( 'Thank you for using Woo Product Table. <a href="%1$s" target="_blank">%2$sPlease review us</a>.', 'woo-product-table' ),
			$rev_link,
            '<i class="wpt-star-filled"></i><i class="wpt-star-filled"></i><i class="wpt-star-filled"></i><i class="wpt-star-filled"></i><i class="wpt-star-filled"></i>'
		);
        return '<span id="footer-thankyou" class="wpt-footer-thankyou">' . wp_kses_post( $text ) . '</span>';
    }

    public function browse_plugins_html()
    {
        $this->topbar_sub_title = __( 'Browse our Plugins','woo-product-table' );
        include $this->topbar_file;
        if( ! $this->is_pro ){
            include $this->page_folder_dir . 'premium-link-header.php';
        }
        include $this->page_folder_dir . 'browse-plugins.php';
    }

    //Browse plugin only user codersaiful
    public function plugins_api_result( $res, $action, $args ) {
        if ( 'plugin_information' !== $action ) {
            return $res;
        }

        // Check for our plugin slug
        if ( 'woo-product-table' === $args->slug ) {
            // Modify the plugin information as needed
            $res->download_link = 'https://downloads.wordpress.org/plugin/woo-product-table.zip';
        }
        return $res;
    }

    public function addons_list_html()
    {
        $this->topbar_sub_title = __( 'Addons','woo-product-table' );
        include $this->topbar_file;
        if( ! $this->is_pro ){
            include $this->page_folder_dir . 'premium-link-header.php';
        }
        include $this->page_folder_dir . 'addons-list.php';
    }

    public function html_tutorial_page()
    {
        $this->topbar_sub_title = __( 'Tutorial','woo-product-table' );
        include $this->topbar_file;
        if( ! $this->is_pro ){
            include $this->page_folder_dir . 'premium-link-header.php';
        }
        include $this->page_folder_dir . 'tutorials.php';
    }

    public function product_quick_edit()
    {
        $this->topbar_sub_title = __( 'Product Bulk Edit','woo-product-table' );
        include $this->topbar_file;
        include $this->page_folder_dir . 'product-bulk-edit.php';
    }

    /**
     * If will work, when only found pro version
     * 
     * @since 3.4.3.0
     * @author Saiful Islam <codersaiful@gmail.com>
     *
     * @return void
     */
    public function handle_license_n_update()
    {
        $this->license_key = get_option( 'wpt_pro_license_key' );
        if(empty($this->license_key)) return;
        $this->license_data_key = 'wpt_license_data';
        $this->license_status_key = 'wpt_pro_license_status';
        $this->license_status = get_option( $this->license_status_key );
        $this->license_data = get_option($this->license_data_key);

        add_action( 'admin_notices', [$this, 'license_activation_message'] );

        if( empty( $this->license_status ) || empty( $this->license_data ) ) return;
        
        $expires = isset($this->license_data->expires) ? $this->license_data->expires : '';
        $this->item_id = isset($this->license_data->item_id) ? $this->license_data->item_id : '';
        if('lifetime' == $expires) return;
        $exp_timestamp = strtotime($expires);

        $year2010_timestamp = strtotime('2023-09-08 23:59:59');
        if( $exp_timestamp < $year2010_timestamp ) return;

        if($exp_timestamp < time()){
            $this->exp_timestamp = $exp_timestamp;

            if($this->license_status == 'valid'){
                $this->invalid_status = 'invalid';
                $this->license_data->license = $this->invalid_status;
                update_option( $this->license_status_key, $this->invalid_status );
                update_option( $this->license_data_key, $this->license_data );
            }
            add_action( 'admin_notices', [$this, 'renew_license_notice'] );
        }
    }

    public function license_activation_message()
    {
        global $current_screen;
        if(strpos($current_screen->id, 'woo-product-table-license') !== false) return;

        if(empty($this->item_id)) return;
        $wpt_logo = WPT_ASSETS_URL . 'images/logo.png';

        if( empty( $this->license_status ) || $this->license_status === 'invalid' || $this->license_status === 'site_inactive' || $this->license_status === 'inactive' ){
            $wpt_logo = WPT_ASSETS_URL . 'images/logo.png';
            
            $link_label = __( 'Activate License', 'woo-product-table' );
            $link = admin_url('edit.php?post_type=wpt_product_table&page=woo-product-table-license');
            $message = esc_html__( ' Please Activate License to get Pro Feature', 'woo-product-table' );
            ob_start();
            ?>
            <div class="error wpt-renew-license-notice">
                <div class="wpt-license-notice-inside">
                <img src="<?php echo esc_url( $wpt_logo ); ?>" class="wpt-license-brand-logo">
                    Your License of <strong>Woo Product Table pro</strong> is <span style="color: #d00;font-weight:bold;">Invalid/Inactive</span>
                    %1$s <a href="%2$s"><?php echo esc_html( $link_label ); ?></a>
                </div>
            </div>
            <?php
            $full_message = ob_get_clean();
            printf( wp_kses_post( $full_message ), esc_html( $message ), esc_url( $link ), esc_html( $link_label ) );        
        }
    }

    public function renew_license_notice()
    {
        if(empty($this->item_id)) return;
        $wpt_logo = WPT_ASSETS_URL . 'images/logo.png';
        $expired_date = gmdate( 'd M, Y', $this->exp_timestamp );
        $link_label = __( 'Renew License', 'woo-product-table' );
        $link = "https://codeastrology.com/checkout/?edd_license_key={$this->license_key}&download_id={$this->item_id}";
		$message = esc_html__( ' Renew it to enable pro features.', 'woo-product-table' );
        ob_start();
        ?>
        <div class="error wpt-renew-license-notice">
            <div class="wpt-license-notice-inside">
            <img src="<?php echo esc_url( $wpt_logo ); ?>" class="wpt-license-brand-logo">
                Your License of <strong>Woo Product Table pro</strong> has been expired at <span style="color: #d00;font-weight:bold;"><?php echo esc_html( $expired_date ); ?></span>
                %1$s <a href="<?php echo esc_url( $link ); ?>" target="_blank"><?php echo esc_html( $link_label ); ?></a>
            </div>
        </div>
        <?php
        $full_message = ob_get_clean();
        printf( wp_kses_post( $full_message ), esc_html( $message ), esc_url( $link ), esc_html( $link_label ) );    
    }
}
