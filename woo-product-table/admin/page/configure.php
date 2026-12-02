<?php
$settings = array(
    'page' => 'configuration_page',
    'module' => 'free',
);
$lang = apply_filters('wpml_current_language', NULL);
$default_lang = apply_filters('wpml_default_language', NULL);
$lang_ex = $lang == $default_lang ? '' : '_' . $lang;

$default_lang_bool = $lang == $default_lang ? true : false;

$root_option_key = WPT_OPTION_KEY;
$option_key =  $root_option_key . $lang_ex;
$settings = apply_filters('wpto_configuration_settings', $settings);

//Manage form submission over that file
include_once trailingslashit( __DIR__ ) . 'form-submit.php';


$current_config_value = get_option($option_key);

if (empty($current_config_value)) {
    $current_config_value = get_option($root_option_key);
}

$lang = apply_filters('wpml_current_language', NULL);
$default_lang = apply_filters('wpml_default_language', NULL);


$wrapper_class = isset($settings['module']) ? $settings['module'] : '';

?>
<div class="wrap wpt_wrap wpt-content <?php echo esc_attr($wrapper_class); ?>">

    <h1 class="wp-heading "></h1>
    <div class="fieldwrap">
        <form action="" method="POST"  id="wpt-main-configuration-form">
        <input type="hidden" name="wpt_configure_nonce" value="<?php echo esc_attr( wp_create_nonce( plugin_basename( __DIR__ ) ) ); ?>" />
            
            <div class="wpt-configure-form-header">
                <div class="wpt-configure-tab-wrapper wpt-temp-menu-wrapper wpt-section-panel no-background">
                    <a href="#wpt-configurate-main-section" class="tab-button wpt-button link-wpt-configurate-main-section"><?php esc_html_e( 'Settings', 'woo-product-table' ); ?></a>
                    <a href="#wpt-basic-settings" class="tab-button wpt-button link-wpt-basic-settings"><?php esc_html_e( 'Basic', 'woo-product-table' ); ?></a>
                    <a href="#wpt-label-settings" class="tab-button wpt-button link-wpt-label-settings"><?php esc_html_e( 'Label Text', 'woo-product-table' ); ?></a>
                    <a href="#wpt-all-messages-settings" class="tab-button wpt-button link-wpt-all-messages-settings"><?php esc_html_e( 'All Messages', 'woo-product-table' ); ?></a>
                    <a href="#show-all" class="tab-button wpt-button"><?php esc_html_e( 'Show All', 'woo-product-table' ); ?></a>
                </div>
                <input type="text" id="wpt-setting-search-input" class="wpt-setting-search-input" placeholder="<?php esc_attr_e( 'Search settings...', 'woo-product-table' ); ?>">
            </div>

            <script>
            (function() {
                var hash = window.location.hash;
                var saved = '';
                try { saved = localStorage.getItem('wpt_active_config_tab') || ''; } catch(e){}
                var activeTab = hash || saved || '#wpt-configurate-main-section';
                if (activeTab && activeTab !== '#show-all') {
                    var style = document.createElement('style');
                    style.id = 'wpt-instant-tab-css';
                    style.innerHTML = '#wpt-main-configuration-form div.wpt-section-panel:not(.wpt-configure-tab-wrapper):not(.wpt-full-form-submit-wrapper):not(' + activeTab + ') { display: none !important; } ' +
                                      '#wpt-main-configuration-form div.wpt-section-panel' + activeTab + ' { display: block !important; } ' +
                                      '.wpt-configure-tab-wrapper a[href="' + activeTab + '"] { background: #ffffff !important; color: #2563eb !important; font-weight: 600 !important; border: 1px solid #cbd5e1 !important; box-shadow: 0 1px 3px rgba(15,23,42,0.08) !important; }';
                    document.head.appendChild(style);
                }

                // Restore exact scroll position after saving
                var savedScrollY = null;
                try {
                    savedScrollY = sessionStorage.getItem('wpt_saved_scroll_y');
                } catch(e) {}

                if (savedScrollY !== null) {
                    if ('scrollRestoration' in history) {
                        history.scrollRestoration = 'manual';
                    }
                    var targetY = parseInt(savedScrollY, 10);
                    if (!isNaN(targetY)) {
                        window.scrollTo(0, targetY);
                        var restoreScroll = function() {
                            window.scrollTo(0, targetY);
                        };
                        requestAnimationFrame(restoreScroll);
                        setTimeout(restoreScroll, 50);
                        setTimeout(restoreScroll, 150);
                        setTimeout(restoreScroll, 300);
                        setTimeout(function() {
                            restoreScroll();
                            try { sessionStorage.removeItem('wpt_saved_scroll_y'); } catch(e) {}
                        }, 500);
                    }
                }
            })();

            // Capture exact scroll position right before form submission or save button click
            document.addEventListener('submit', function(e) {
                if (e.target && e.target.id === 'wpt-main-configuration-form') {
                    try {
                        var y = window.scrollY || window.pageYOffset || document.documentElement.scrollTop || 0;
                        sessionStorage.setItem('wpt_saved_scroll_y', y);
                        sessionStorage.setItem('wpt_just_saved', 'true');
                    } catch(err) {}
                }
            }, true);

            document.addEventListener('click', function(e) {
                var btn = e.target && e.target.closest ? e.target.closest('button.configure_submit, .configure_submit') : null;
                if (btn) {
                    try {
                        var y = window.scrollY || window.pageYOffset || document.documentElement.scrollTop || 0;
                        sessionStorage.setItem('wpt_saved_scroll_y', y);
                        sessionStorage.setItem('wpt_just_saved', 'true');
                    } catch(err) {}
                }
            }, true);
            </script>






            <?php
            do_action('wpto_admin_configuration_form_version_data', $settings, $current_config_value);

            if ($default_lang_bool) {
            ?>

                <div class="wpt-section-panel supported-terms configuration_page" id="wpt-configurate-main-section">
                    <table class="wpt-my-table universal-setting">
                        <thead>
                            <tr>
                                <th class="wpt-inside">
                                    <div class="wpt-table-header-inside">
                                        <h3><?php echo esc_html__( 'Settings', 'woo-product-table' ); ?></h3>
                                        <p class="wpt-section-subtitle"><?php esc_html_e( 'Configure storewide table behaviors, shop archive redirection, and display defaults.', 'woo-product-table' ); ?></p>
                                    </div>

                                </th>
                                <th>
                                    <div class="wpt-table-header-right-side">
                                        <span class="wpt-panel-badge"><i class="wpt-cog-alt"></i> <?php esc_html_e( 'General Preferences', 'woo-product-table' ); ?></span>
                                    </div>
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                        </tbody>
                    </table>

                    
                    <?php
                    /**
                     * To add something and Anything at the top of Form Of Configuratin Page
                     */
                    do_action('wpto_admin_configuration_form_top', $settings, $current_config_value, $this);

                    ?>
                </div> <!-- ./wpt-section-panel supported-terms configuration_page -->

            <?php
            }

            do_action('wpto_admin_configuration_form', $settings, $current_config_value, 'data'); //'data' It's Forms Field Name Such: <input name='data[search_box]'>

            do_action('wpto_admin_configuration_form_bottom', $settings, $current_config_value);
            ?>

            <div class="wpt-section-panel no-background wpt-full-form-submit-wrapper">

                <button name="configure_submit" type="submit" class="wpt-btn wpt-has-icon configure_submit">
                    <span><i class="wpt-floppy"></i></span>
                    <strong class="form-submit-text">
                        <?php esc_html_e('Save Change', 'woo-product-table'); ?>
                    </strong>
                </button>
                <button name="reset_button" class="wpt-btn reset wpt-has-icon reset_button" onclick="return confirm('If you continue with this action, you will reset all options in this page.\nAre you sure?');">
                    <span><i class="wpt-arrows-cw "></i></span>
                    <?php esc_html_e('Reset Settings', 'woo-product-table'); ?>
                </button>

            </div>

        <script>
        (function($) {
            if (!$) return;
            if (typeof $.fn.customSelect !== 'function') {
                $.fn.customSelect = function (options) {
                    const settings = $.extend({
                        parentClass: '',
                        parentId: '',
                        className: ''
                    }, options);
                    return this.each(function () {
                        const $select = $(this);
                        var tagName = $select[0].tagName.toLowerCase();
                        if (tagName !== 'select') return;

                        if ($select.find('option').length > 4) return;
                        if ($select.hasClass('wpt_select2')) return;
                        if ($select.hasClass('wpt_query_terms')) return;
                        if ($select.hasClass('wpt_table__for_variation')) return;
                        if ($select.hasClass('wpt_table_on_archive')) return;
                        if ($select.hasClass('product_includes_excludes')) return;

                        const selectedValue = $select.val();
                        const name = $select.attr('name');
                        const id = $select.attr('id');

                        const attributes = $select[0].attributes;
                        const inputAttrs = {};
                        var hindenInputClassName = '';
                        $.each(attributes, function () {
                            if (this.name !== 'class') {
                                inputAttrs[this.name] = this.value;
                            } else if (this.name == 'class') {
                                inputAttrs['backup_class'] = this.value;
                                hindenInputClassName = this.value;
                            }
                        });

                        const $wrapper = $('<div class="custom-select-box-wrapper sfl-auto-gen-box"></div>');
                        if (settings.parentClass) {
                            $wrapper.addClass(settings.parentClass);
                        }
                        if (settings.parentId) {
                            $wrapper.attr('id', settings.parentId);
                        }

                        const $hiddenInput = $('<input type="hidden">')
                            .addClass('custom-select-box-input')
                            .val(selectedValue)
                            .attr('name', name)
                            .attr('id', id)
                            .attr(inputAttrs);

                        if (settings.className) {
                            $hiddenInput.addClass(settings.className);
                        }
                        $hiddenInput.addClass(hindenInputClassName);

                        const $boxesContainer = $('<div class="wpt-custom-select-boxes"></div>');

                        $select.find('option').each(function () {
                            const $option = $(this);
                            const value = $option.val();
                            const text = $option.text();
                            const isSelected = $option.is(':selected');
                            const isDisabled = $option.is(':disabled');

                            const $box = $('<div class="wpt-custom-select-box"></div>')
                                .text(text)
                                .attr('data-value', value);

                            if (isSelected) $box.addClass('active');
                            if (isDisabled) $box.addClass('disabled');

                            $boxesContainer.append($box);
                        });

                        const $parent = $select.parent();
                        const $afterSelectContent = $select.nextAll('p, span, strong, a');
                        const $contentWrapper = $('<div class="wpt-extra-content"></div>');
                        if ($afterSelectContent.length) {
                            $afterSelectContent.each(function () {
                                $contentWrapper.append($(this).detach());
                            });
                        }

                        $wrapper.append($hiddenInput).append($boxesContainer).append($contentWrapper);
                        $select.replaceWith($wrapper);

                        $boxesContainer.on('click', '.wpt-custom-select-box', function (e) {
                            e.preventDefault();
                            e.stopPropagation();
                            const $clicked = $(this);
                            if ($clicked.hasClass('disabled')) return;

                            $boxesContainer.find('.wpt-custom-select-box').removeClass('active');
                            $clicked.addClass('active');
                            $hiddenInput.val($clicked.data('value')).trigger('change');
                        });
                    });
                };
            }

            // Immediately convert configuration form selects before initial paint
            $('#wpt-main-configuration-form .wpt-form-control select, #wpt_table_footer_possition, #wpt_cf_search_box').customSelect();
        })(window.jQuery);
        </script>
        </form>

        <?php \CodeAstrology\Shared\Expert_Services::render_settings_card( 'product-table-for-woocommerce' ); ?>

        <div class="wpt-section-panel supported-terms wpt-recomendation-area" id="wpt-recomendation-area">
            <table class="wpt-my-table universal-setting">
                <thead>
                    <tr>
                        <th class="wpt-inside">
                            <div class="wpt-table-header-inside">
                                <h3><?php echo esc_html__('Recommendation Area', 'woo-product-table'); ?> <small class="wpt-small-title">To increase Sale</small></h3>
                            </div>

                        </th>
                        <th>
                            <div class="wpt-table-header-right-side"></div>
                        </th>
                    </tr>
                </thead>

                <tbody>
                <tr>
                    <td>
                        <div class="wqpmb-form-control">
                            <div class="form-label col-lg-12">
                            <?php do_action( 'wpt_plugin_recommend_here' ); ?>
                            </div>
                            <div class="form-label col-lg-12">
                                <?php wpt_submit_issue_link(); ?>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="wqpmb-form-info">
                            
                            <?php wpt_social_links(); ?>
                            <p>Highly Recommeded these plugin. Which will help you to increase your WooCommerce sale.</p>
                        </div> 
                    </td>
                </tr>
                </tbody>
            </table>

        </div> <!--/.wpt-recomendation-area -->
        <?php
        do_action('wpt_addon_license_area');
        ?>
    </div>

</div> <!-- ./wrap wpt_wrap wpt-content -->
