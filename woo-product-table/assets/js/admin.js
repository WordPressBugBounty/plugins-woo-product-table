jQuery.fn.extend({
    renameAttr: function( name, newName, removeData ) {
      var val;
      return this.each(function() {
        val = jQuery.attr( this, name );
        jQuery.attr( this, newName, val );
        jQuery.removeAttr( this, name );
        // remove original data
        if (removeData !== false){
          jQuery.removeData( this, name.replace('data-','') );
        }
      });
    }
});

(function ($) {
    $.fn.customSelect = function (options) {
        const settings = $.extend({
            parentClass: '',
            parentId: '',
            className: ''
        }, options);
        return this.each(function () {
            const $select = $(this);
            var tagName = $select[0].tagName.toLowerCase();
            if(tagName !== 'select') return;


            if($select.find('option').length > 4) return;
            // if($select.hasClass('wpt_table_product_inc_exc_variation')) return;
            if($select.hasClass('wpt_select2')) return;
            if($select.hasClass('wpt_query_terms')) return;
            if($select.hasClass('wpt_table__for_variation')) return;
            if($select.hasClass('wpt_table_on_archive')) return;
            if($select.hasClass('product_includes_excludes')) return;
            const selectedValue = $select.val();
            const name = $select.attr('name');
            const id = $select.attr('id');

            // Copy all attributes except "class"
            const attributes = $select[0].attributes;
            const inputAttrs = {};
            var hindenInputClassName = '';
            $.each(attributes, function () {
                if (this.name !== 'class') {
                    inputAttrs[this.name] = this.value;
                }else if (this.name == 'class') {
                    inputAttrs['backup_class'] = this.value;
                    hindenInputClassName = this.value;
                }
            });

            // Create wrapper and elements
            const $wrapper = $('<div class="custom-select-box-wrapper sfl-auto-gen-box"></div>');
            if (settings.parentClass){
                $wrapper.addClass(settings.parentClass);
            }
            if (settings.parentId){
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

            // Move specific siblings (p, span, strong, a)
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

            // Click behavior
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
})(jQuery);



(function($) {
    'use strict';

    function detect_responsive_stats(){
        var detect_responsive = [];
        $('body.wpt_admin_body #inside-tablet li.wpt_sortable_peritem.enabled .wpt_shortable_data input.colum_data_input,body.wpt_admin_body #inside-mobile li.wpt_sortable_peritem.enabled .wpt_shortable_data input.colum_data_input').each(function(Index) {
            detect_responsive[Index] = 1;
        });

        var hid_respn_field = $('#hidden_responsive_data');
        if( detect_responsive.length > 0 ){
            hid_respn_field.val('no_responsive');
        }else{
            hid_respn_field.val('mobile_responsive');
        }
    }

    $(document).ready(function() {
        if(! $('body').hasClass('wpt_admin_body')){
            return false;
        }

        // Convert select dropdowns to custom buttons immediately to prevent FOUC / layout flash
        $('#wpt-main-configuration-form .wpt-form-control select,#wpt_table_footer_possition,#wpt_cf_search_box').customSelect();
        configureTabAreaAdded('#wpt-main-configuration-form'); //Specially for Configure Page
        configureTabAreaAdded('.fieldwrap.wpt_result_footer.ultraaddons.pro_version'); //From inside on Edit Table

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
                setTimeout(function() {
                    window.scrollTo(0, targetY);
                }, 50);
                setTimeout(function() {
                    window.scrollTo(0, targetY);
                    try { sessionStorage.removeItem('wpt_saved_scroll_y'); } catch(e) {}
                }, 200);
            }
        }

        // Show success notification after saving settings and restoring position
        try {
            if (sessionStorage.getItem('wpt_just_saved') === 'true') {
                sessionStorage.removeItem('wpt_just_saved');
                if (typeof WPT_ADMIN_CONTROL !== 'undefined' && typeof WPT_ADMIN_CONTROL.showNotification === 'function') {
                    WPT_ADMIN_CONTROL.showNotification('Settings saved successfully!', 'success');
                }
            }
        } catch(e) {}

        $(document).on('click', '.wpt-offer-notice .notice-dismiss', function () {

            //For Coupon ajax
            var wrap = $(this).closest('.wpt-offer-notice');
            var coupon = wrap.data('coupon');
            var nonce = wrap.data('nonce');

            $.post(WPT_DATA_ADMIN.ajax_url, {
                action: 'wpt_dismiss_offer',
                coupon: coupon,
                nonce: nonce
            });
        });
        
       
        $('body').on('keyup','.str_str_each_value',function(){

            wptUpdateStyleData(this);
        });
        
        $('span.wpt-help-icon').click(function(){
            $(this).toggleClass('wpt-help-focused');
        });

        function wptSelectItem(target, id) { // refactored this a bit, don't pay attention to this being a function
            var option = $(target).children('[value='+id+']');
            option.detach();
            $(target).append(option).change();
        }
        $('select#wpt_product_ids,select#product_tag_ids,select.wpt_select2').select2({
            placeholder: "Select Option",
            allowClear: true
        });

        
        /**
         * Hellping need link 
         * @link https://stackoverflow.com/questions/15636302/attach-click-event-to-element-in-select2-result
         * @link http://jsfiddle.net/6jaodjzq/
         * @link http://jsfiddle.net/sc147a1L/4/ (Worked)
         * @link 
         */
        $('select.internal_select').select2({
            placeholder: "Select mulitple inner Items.",
            allowClear: true,
            templateSelection:selectionWithEditLink,
        });
        
        function selectionWithEditLink(state, container){
            if(undefined == state || undefined == container) return null;
            container.append($('<span class="selected-state"></span>').text(state.text));
            $('<a class="edit-my-column-easily" data-keyword="' + state.id + '"> Edit</i>')
                .appendTo(container)
                .mousedown(function(e) {
                    e.stopPropagation();            
                })
                .click(function(e) {
                    e.preventDefault();
                    var target = state.id;
                    var thisObject = $(this);
                    openTargetInsideItem( target, thisObject );
                });
        }

        /**
         * Unused function, I tried to use it for select2 element 
         * edit
         * 
         * @param {objec} item 
         * @returns 
         */

        function customizedItem(item){
            
            if (!item.id) { return item.text; }

            var output = '<span> ' + item.text + ' <a class="edit-my-column-easily" href="#' + item.id + '">Edit</a></span>';
            return $(output);
        }
        

        function openTargetInsideItem( target, thisObject ){
            
            let myTargetClass = 'inside-column-enabled';
            var parentUL = thisObject.closest('ul.wpt_column_sortable');
            var sameElement = parentUL.find('.wpt_sortable_peritem');
            sameElement.removeClass(myTargetClass);
            var targetElement = parentUL.find('.wpt_sortable_peritem.column_keyword_' + target);
            targetElement.find('.colum_data_input').trigger('click');
            targetElement.addClass('expanded_li');
            targetElement.addClass(myTargetClass);
            OptimizeColumnWithName();
        }

        $('select.internal_select').on('select2:select', function( e ){
            var data = e.params.data;
            var target = data.id; //It's keyword name actually such: product_id,product_title etc
            var thisObject = $(this);
            openTargetInsideItem( target, thisObject );            
        });
        

        
        $(document.body).on('click','a.my-inslide-close-button.button',function(){
            $('.inside-column-enabled').fadeOut(150, function(){
                $(this).removeClass('inside-column-enabled').css('display', '');
            });
        });
        $(document.body).on('click',function(event){
            var inside_item = $('.inside-column-enabled').length;
            if (inside_item > 0 && $(event.target).closest(".wpt_shortable_data").length === 0) {
                $('.inside-column-enabled').fadeOut(150, function(){
                    $(this).removeClass('inside-column-enabled').css('display', '');
                });
            }
        });

        /**
         * Product Exclude Include Feature Added Here,
         * Which is normally in Pro Actually
         * 
         * But after update WordPress version to latest 5.6 that was not working.
         * Actually after update to latest, wpt_admin_body class was not working properly.
         * That's why, we have added here
         */
        $('.product_includes_excludes,select#product_id_includes,select#product_id_cludes').select2({
            templateSelection: function(option,ccc){
                
                /**
                 * Inside selected item, there was showing as thml tag format
                 * tai, apatoto name show kore rekheche.
                 * @since 2.9.4.0
                 * 
                 * I will fix it later. but for now, I have to return
                 * only text
                 * 
                 * ::processResults er vitoreo emon kora hoyeche.
                 */
                return option.text;
            },
            
            escapeMarkup: function (m) {
                                    return m;
                            },
            ajax: {
                url: WPT_DATA_ADMIN.ajax_url,
                dataType: 'json',
                data: function (params) {
                        return {
                            q: params.term, // search query
                            action: 'wpt_pro_admin_product_list' // AJAX action for admin-ajax.php
                        };
                    },
                processResults: function( data ) {
                            var options = [];
                            if ( data ) {

                                    // data is the array of arrays, and each of them contains ID and the Label of the option
                                    $.each( data, function( index, text ) { // do not forget that "index" is just auto incremented value
                                        //var r_text = text['image'] + '<span>' +  + '</span>';
                                        var display = '';
                                        display += '<div class="wpt_select2_item_wrap">';
                                        display += '<div class="image wpt_item wpt_item_left">';
                                        display += text['image'];
                                        display += '</div>';
                                        display += '<div class="details wpt_item wpt_item_right">';
                                        display += '<h4>' + text['title'] + '</h4>';
                                        display += '<p>' + text['price'] + '</p>';
                                        display += '<b>' + text['stock_status'] + '</b>';
                                        display += '</div>';
                                        display += '</div>';

                                            /**
                                             * Uporer ongsho tuku age chilo
                                             * admin panel a kaj korchilo na, tai apatoto seta
                                             * off rekhechi ebong ekhon sudhu nam dekhanor bebostha korechi.
                                             * 
                                             * ::templateSelection er vitoreo emon kora hoyeche.
                                             * @since 2.9.4.0
                                             */
                                            options.push( { id: text['id'], text: text['title']  } );
                                    });

                            }
                            return {
                                    results: options
                            };
                    },
                    cache: true
              // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
            },
            minimumInputLength: 1

      });
      
        $('select#wpt_product_ids,select#product_tag_ids,select.wpt_select2,select.internal_select,select.ua_select product_includes_excludes').on('select2:select', function(e){
          wptSelectItem(e.target, e.params.data.id);
        });

        var removeAjax = function(aaa,bb){
                $('.button,button').removeClass('wpt_ajax_update');
                WPT_ADMIN_CONTROL.showNotification('Moved', 'info', 'bottom_left', 1000);
            };
        //code for Sortable
        $( ".wpt_column_sortable" ).sortable({
            handle: '.handle:not(.checkbox_handle)',
            axis: 'y',
            tolerance: 'pointer',
            stop: removeAjax,
        });
        $( ".checkbox_parent" ).sortable({
            handle:this,
            stop: removeAjax,
        });
        $( ".wpt_responsive_each_wraper" ).sortable({handle:this});
        
        
        $(document).on('click','.wpt-expand, .extra_all_on_off',function(e){
            e.preventDefault();
            var parents = $(this).closest('.wpt_shortable_data');
            var li = $(this).closest('li.wpt_sortable_peritem');
            var onOff = parents.children('.extra_all_on_off');
            var wptExpand = parents.children('.wpt-expand');
            var extras = parents.children('.wpt_column_setting_extra');
            var isExpanded = li.hasClass('expanded_li');

            if(isExpanded){
                li.removeClass('expanded_li');
                onOff.removeClass('off_now').addClass('on_now').html("Expand").attr('data-status','collapsed');
                wptExpand.html('<i class="wpt-expand-collapse"></i>Expand');
                extras.attr('data-status','collapsed');
            }else{
                li.addClass('expanded_li');
                onOff.removeClass('on_now').addClass('off_now').html("Collapse").attr('data-status','expanded');
                wptExpand.html('<i class="wpt-expand-collapse"></i>Collapse');
                extras.attr('data-status','expanded');
            }
        });
        
        OptimizeColumnWithName();
        /**
         * When column will hide, or in display none, than we will change his attribute (name) to (backup-name)
         * and when it will come on .enabled class
         * we will change it's name to again attribute (name)
         * 
         * @since 3.2.2.0
         */
        function OptimizeColumnWithName(){
            setTimeout(function(){
                $('.wpt_column_sortable .wpt_sortable_peritem').not('.enabled').find('input,select').renameAttr('name', 'backup-name' );
                $('.wpt_column_sortable .wpt_sortable_peritem.enabled').find('input,select').renameAttr('backup-name', 'name' );


                var saiful = {};
                $('select.internal_select').each(function(){
                    var data = $(this).val();
                    var parent = $(this).closest('ul.wpt_column_sortable');
                    if( typeof data == 'object' && data.length > 0){
                        $(data).each(function(index,value){
                            parent.find('.wpt_sortable_peritem.column_keyword_' + value).find('input,select').renameAttr('backup-name', 'name' );
                        });
                    }
                    
                });

                
            },1000);
            
        }

        $(document).on('click','ul#wpt_column_sortable>li.wpt_sortable_peritem.enabled .wpt_column_arrow',function(){
            var target = $(this).attr('data-target');
            var keyword = $(this).attr('data-keyword');
            var thisElement = $(this).closest('li.wpt_sortable_peritem.enabled');
            var prev = thisElement.prev();
            var prevClass = prev.attr('class');
            var next = thisElement.next();
            var nextClass = next.attr('class');

            if( target == 'next' && typeof next.html() !== 'undefined'){
                thisElement.before('<li class="' + nextClass + '">'+next.html()+'</li>');
                next.remove();
            }
            if( target == 'prev' && typeof prev.html() !== 'undefined'){
                thisElement.after('<li class="' + prevClass + '">'+prev.html()+'</li>');
                prev.remove();
            }
        });
        
        $('.wpt_copy_button_metabox').click(function(){
            var ID_SELECTOR = $(this).data('target_id');
            copyMySelectedITem(ID_SELECTOR);
        });

        function copyMySelectedITem(ID_SELECTOR) {
          var copyText = document.getElementById(ID_SELECTOR);
          copyText.select();
          document.execCommand("copy");
          WPT_ADMIN_CONTROL.showNotification('Copied', 'success');
          $('.' + ID_SELECTOR).html("Copied");
          $('.' + ID_SELECTOR).fadeIn();
          
          var myInterVal = setInterval(function(){
              $('.' + ID_SELECTOR).html("");
              $('.' + ID_SELECTOR).fadeOut();
              clearInterval(myInterVal);
          },1000);
        }
        
        
        /**************Admin Panel's Setting Tab Start Here For Tab****************/
        var selectLinkTabSelector = "body.wpt_admin_body #wpt_configuration_form a.wpt_nav_tab";
        var selectTabContentSelector = "body.wpt_admin_body #wpt_configuration_form .wpt_tab_content";
        var selectLinkTab = $(selectLinkTabSelector);
        var selectTabContent = $(selectTabContentSelector);
        var tabName = window.location.hash.substr(1);

        if (tabName && selectTabContent.length > 0) {
            var currentTab = $('body.wpt_admin_body #wpt_configuration_form #' + tabName);
            if (currentTab.length > 0 && currentTab.hasClass('wpt_tab_content')) {
                if (!currentTab.hasClass('tab-content-active')) {
                    removingActiveClass();
                    currentTab.addClass('tab-content-active');
                    $('body.wpt_admin_body #wpt_configuration_form .nav-tab-wrapper a.wpt_nav_tab.wpt_nav_for_' + tabName).addClass('nav-tab-active');
                }
            }
        }
        if (selectTabContent.length > 0 && selectTabContent.filter('.tab-content-active').length === 0) {
            removingActiveClass();
            selectLinkTab.first().addClass('nav-tab-active');
            selectTabContent.first().addClass('tab-content-active');
        }
        
        $('body.wpt_admin_body').on('click','#wpt_configuration_form a.wpt_nav_tab',function(e){
            e.preventDefault(); //Than prevent for click action of hash keyword
            var targetTabContent = $(this).data('tab');//getting data value from data-tab attribute
            setLastActiveTab(targetTabContent);
            // Detect if pushState is available
            if(history.pushState) {
            //   history.pushState(null, null, $(this).attr('href'));
            }
            
            removingActiveClass();
            $(this).addClass('nav-tab-active');
            $('body.wpt_admin_body  #wpt_configuration_form #' + targetTabContent).addClass('tab-content-active');
            return false;
        });

        /**
         * Sets the value of the input element with the ID 'wpt-last-active-tab' to the provided tabName.
         * 
         * related code: 
         * 1. post_metabox.php
         * 2. post_metabox_form.php
         * 
         * Hooked: add_filter('redirect_post_location', 'wpt_redirect_after_save', 10, 2);
         *
         * @param {string} tabName - The name of the tab to set as the last active tab.
         * @return {void} This function does not return anything.
         */
        function setLastActiveTab(tabName) {

            $('input#wpt-last-active-tab').attr('value',tabName);
            if( tabName == '' ){
                return;
            }
            // Get the current URL
            var currentUrl = new URL(window.location.href);
            
            // Replace the value of wpt_active_tab, _nonce in the query parameters
            currentUrl.searchParams.set('wpt_active_tab', tabName);
            currentUrl.searchParams.set('_nonce', WPT_DATA_ADMIN._nonce);
            //set hash to url
            currentUrl.hash = tabName;

            // Replace the current URL with the new URL without reloading the page
            history.replaceState(null, null, currentUrl);
        }


        /**
         * Removing current active nav_tab and tab_content element
         * 
         * @returns {nothing}
         */
        function removingActiveClass() {
            selectLinkTab.removeClass('nav-tab-active');
            selectTabContent.removeClass('tab-content-active');
            return false;
        }
        
        /**************Admin Panel's Setting Tab End Here****************/
        
        /*********Columns , meta sorting orders and mobile checkbox controlling start here************/
       /**
         * If chose Custom Meta value than
         * Custom meta value's input field will be visible
         * Otherise, By default, It stay hidden
         */
        $("#wpt_meta_value_wrapper").hide();
        $('body.wpt_admin_body').on('change','#wpt_table_sort_order_by',function(){
            var current_val = $(this).val();
            if(current_val === 'meta_value' || current_val === 'meta_value_num'){
                $("#wpt_meta_value_wrapper").css('background','#f0f0f1');
                $("#wpt_meta_value_wrapper").show('slow');

            }else{
                $("#wpt_meta_value_wrapper").hide('slow');
            }
        });
        
        var wpt_table_sort_order_by = $('#wpt_table_sort_order_by').val();
        if(wpt_table_sort_order_by === 'meta_value' || wpt_table_sort_order_by === 'meta_value_num'){
            $("#wpt_meta_value_wrapper").fadeIn();
        }
        
        
        /**
         * Footer cart switcher template show/hide
         * 
         * @author Saiful
         */
         var $fc_on_off = $('#wpt_footer_cart_on_of').is(':checked');
         
         if($fc_on_off){
            $('#wpt_footer_cart_template').hide();
         }
         
         $(document.body).on('change','#wpt_footer_cart_on_of',function(){
            var $fc_on_off = $(this).is(':checked');
            if($fc_on_off){
                $('#wpt_footer_cart_template').fadeOut();
             }else{
                $('#wpt_footer_cart_template').fadeIn();
             }
        });

        /**
         * On of Element based on Selected Value for Select Tag
         * Add an Attribute  data-on="yes|.wpt_snf_on_off" or
         * data-off="desired_value|.desired_class"
         * Available data-on and data-off
         * data-on means: element will display based on your desired value for desired element.
         * Supposse: your 
         * REMEMEBER: select tag's class would be '.wpt_toggle' to activate this part
         */
        $('.wpt_toggle').each(function(){
            changeOnOffElement(this)
        });
        $(document).on('change','.wpt_toggle',function(){
            changeOnOffElement(this);
        });
        function changeOnOffElement(ElObject){
            var target_val,target_calss,Temp,TempElmnt;
            var val = $(ElObject).val();
            var dataON = $(ElObject).data('on');
            var dataOFF = $(ElObject).data('off');
            if(dataON){
                Temp = dataON.split("|");
                target_val = Temp[0];
                target_calss = Temp[1];
                TempElmnt = $(target_calss);
                if(val === target_val){
                    TempElmnt.fadeIn();
                }else{
                    TempElmnt.fadeOut();
                }
            }
            if(dataOFF){
                Temp = dataON.split("|");
                target_val = Temp[0];
                target_calss = Temp[1];
                TempElmnt = $(target_calss);
                if(val === target_val){
                    TempElmnt.fadeOut();
                }else{
                    TempElmnt.fadeIn();
                }
            }
        }
        

        /**
         * Column Section Managing
         */
        $('body.wpt_admin_body').on('click','.wpt_column_sortable li.wpt_sortable_peritem input.checkbox_handle_input',function(){
            var keyword = $(this).data('column_keyword');
            var thisWPTSortAble = $(this).closest('.wpt_column_sortable');
            var targetLiSelector = thisWPTSortAble.find(' li.wpt_sortable_peritem.column_keyword_' + keyword);
            
            if ($(this).prop('checked')) {
                $(this).fadeIn('fast',function(){
                    $(this).addClass('enabled')
                }).css("display", "flex");
                targetLiSelector.fadeIn('fast',function(){
                    targetLiSelector.addClass('enabled')
                }).css("display", "flex");
            } else {
                //Counting Column//
                var column_keyword;
                column_keyword = [];
                $('#inside-desktop .wpt_column_sortable li.wpt_sortable_peritem.enabled .wpt_shortable_data input.colum_data_input').each(function(Index) {
                    column_keyword[Index] = $(this).data('keyword');
                });
                if (column_keyword.length < 2 && $(this).closest('.inside_tab_content').attr('id') === 'inside-desktop') {
                    alert('Minimum 1 column is required!');
                    return false;
                }
                //Counting colum End here

                $(this).fadeOut(function(){
                    $(this).removeClass('enabled');
                });
                $('.switch-enable-item-' + keyword).removeClass('item-enabled');
                if (targetLiSelector.hasClass('wpt-custom-column-item') || targetLiSelector.find('span.wpt_column_cross').length > 0) {
                    targetLiSelector.fadeOut('fast', function(){
                        $(this).remove();
                        detect_responsive_stats();
                    });
                } else {
                    targetLiSelector.fadeOut(function(){
                        targetLiSelector.removeClass('enabled');
                    });
                }
            }
            OptimizeColumnWithName();

            var $mainWrapper = $(this).closest('.inside-column-settings-wrapper .inside_tab_content.tab-content.tab-content-active');
            var $listWrapper = $(this).closest('.wpt-dropdown-list');
            // Get all enabled items in the dropdown
            var $enabledItems = $mainWrapper.find('.wpt-dropdown-list>li.item-enabled');
            
            // Get text values of enabled items in one line
            var enabledItemsText = $enabledItems.map(function() {
                return $(this).data('column_keyword');
            }).get().join(',');

            $mainWrapper.find('.wpt-col-selected-pre-value').html(enabledItemsText);
            syncPresetModalState($mainWrapper.find('.wpt-dropdown-container'));
        });
        
        detect_responsive_stats();
        /**
         * For Hide on Mobile
         * 
         * @param {type} param
         */
        $('body.wpt_admin_body').on('click','#wpt_keyword_hide_mobile li.hide_on_mobile_permits input.checkbox_handle_input',function(){
            var keyword = $(this).data('column_keyword');
            var targetLiSelector = $('#wpt_keyword_hide_mobile li.hide_on_mobile_permits.column_keyword_' + keyword);
            if ($(this).prop('checked')) {
                $(this).addClass('enabled');
                targetLiSelector.addClass('enabled');
            } else {
                $(this).removeClass('enabled');
                targetLiSelector.removeClass('enabled');
            }
            OptimizeColumnWithName();
        });

        /*********Columns , meta sorting orders and mobile checkbox controlling end here************/
        
        //Adding Texonomy or Custom Field Button
        $('body.wpt_admin_body').on('click','#tax_cf_adding_button',function(){
            var taxt_cf_type,taxt_cf_input,taxt_cf_title,keyword,html;
            taxt_cf_type = $('.taxt_cf_type').val();
            taxt_cf_input = $('.taxt_cf_input').val();
            taxt_cf_title = $('.taxt_cf_title').val();
            
            if(taxt_cf_input === '' || taxt_cf_title === ''){
                alert("Keyword or Column Name can't be empty");
                return false;
            }
            keyword = taxt_cf_type + taxt_cf_input;
            
            html = '<li class="wpt_sortable_peritem wpt-custom-column-item column_keyword_' + keyword + ' enabled">';
                html += '<span title="Move Handle" class="handle ui-sortable-handle"></span>';
                html += '<div class="wpt_shortable_data">';
                    html += '<input name="column_array[' + keyword + ']" data-column_title="' + taxt_cf_title + '" data-keyword="' + keyword + '" class="colum_data_input product_id" type="text" value="' + taxt_cf_title + '">';
                html += '</div>';
                html += '<span title="Move Handle" class="handle checkbox_handle ui-sortable-handle">';
                    html += '<input name="enabled_column_array[' + keyword + ']" value="' + taxt_cf_title + '" title="Active Inactive Column" class="checkbox_handle_input  enabled" type="checkbox" data-column_keyword="' + keyword + '" checked="checked">';
                html += '</span>';
            html += '</li>';
            $('.wpt_column_sortable').append(html);
            
        });
        
        //Design Style part JS
        $('.wpt_color_picker').wpColorPicker();

        $('select#wpt_style_file_selection,select#wpt_table_mobile_responsive').trigger('change');
        
        
        //span.wpt_column_cross
        $('body.wpt_admin_body').on('click','span.wpt_column_cross',function(){
            $(this).parents('.wpt_sortable_peritem').hide('medium',function(){
                $(this).remove();
            });
        });

        $('#wpt-main-configuration-form .wpt-form-control select,#wpt_table_footer_possition').customSelect();
        $('#wpt_cf_search_box').customSelect();
        $('.wpt-design-tab-area-wrapper td select,.wpt_column select').customSelect();

        $(document.body).on('click','.wpt-custom-select-box', function(e) {
            e.preventDefault();
            if ($(this).hasClass('disabled')) return;
            var wrapper = $(this).closest('.custom-select-box-wrapper');

            wrapper.find('.wpt-custom-select-box').removeClass('active');
            $(this).addClass('active');
    
            const selectedValue = $(this).data('value');
            wrapper.find('input').val(selectedValue).trigger('change');
        });
        /**
         * Add new Column
         * 
         */
        $(document).on('click','.add_new_column_button',function(e){
            //add_new_col_wrapper 
            e.preventDefault();
            var parentWrapper = $(this).closest('.add_new_col_wrapper');
            var keyword = parentWrapper.find('.and_new_column_key').val().trim();
            var temp_keyword = keyword;
            // Convert to slug format with underscores
            keyword = keyword
            .replace(/\s+/g, '_')          // replace spaces with underscores
            .replace(/[^\w_-]/g, '');       // remove non-word characters (optional)

            var keywordInput = parentWrapper.find('.and_new_column_key.column-keyword');
            keywordInput.removeClass('wpt-error');

            // Regex: matches a string that contains only special characters (no letters or digits)
            var specialCharOnly = /^[^a-zA-Z0-9]+$/;
            if (keyword === "" || specialCharOnly.test(keyword)) {
                keywordInput.addClass('wpt-error');
                alert("Empty or special character is not supported.");
                return;
            }
            
            var label = parentWrapper.find('.and_new_column_label').val();
            var type = parentWrapper.find('#selected_column_type').val();
            var type_name = parentWrapper.find('div.wpt-custom-select-boxes .wpt-custom-select-box.active').text();

            var type_name_show = '<i>' + type_name + '</i>: ';
            if(type === 'default'){
                type_name_show = '';
            }
            var device = $(this).closest('.add_new_col_wrapper').attr('data-device');
            var device_wise_section = device;
            // var device = '_' + device_name;
            if(device === ''){
                device_wise_section = 'desktop';
            }
            device_wise_section = device_wise_section.replace('_', '');

            var html = '';
            html = '<li class="wpt_sortable_peritem wpt-custom-column-item column_keyword_' + keyword + ' enabled">';
                html += '<span title="Move Handle" class="handle ui-sortable-handle"></span>';
                html += '<input type="hidden" name="column_settings' + device + '[' + keyword + '][type]" value="' + type + '">';
                html += '<input type="hidden" name="column_settings' + device + '[' + keyword + '][type_name]" value="' + type_name + '">';
                html += '<div class="wpt_shortable_data">';
                    html += '<input name="column_array' + device + '[' + keyword + ']" data-column_title="' + label + '" data-keyword="' + keyword + '" class="colum_data_input ' + keyword + '" type="text" value="' + label + '">';
                    html += '<span class="wpt_colunm_type">' + type_name_show + keyword + '</span>';
                html += '</div>';
                html += '<span title="Move Handle" class="handle checkbox_handle ui-sortable-handle">';
                    html += '<input name="enabled_column_array' + device + '[' + keyword + ']" value="' + keyword + '" title="Active Inactive Column" class="checkbox_handle_input  enabled" type="checkbox" data-column_keyword="' + keyword + '" checked="checked">';
                html += '</span>';
            html += '</li>';
            

            //Check if already same keyword is Available
            if($('#inside-' + device_wise_section + ' .wpt_column_sortable li.wpt_sortable_peritem').hasClass('column_keyword_' + keyword)){
                alert('Same keyword already in list');
                return;
            }  

            if(keyword !== ''){
                //Remove Ajax Save
                $('.button,button').removeClass('wpt_ajax_update');
                
                
                
                $('#inside-' + device_wise_section + ' .wpt_column_sortable').append(html);
                $('.and_new_column_key').val('');
                $('.and_new_column_label').val('');
                $('.add_new_column_type_select').val('');
                $('.add-new-custom-column-wrapper').addClass('wpt-default-hide').removeAttr('style');
                triggerTableFormSave();
            }
            return;


        });
        $(document.body).on('change','#wpt_advance_search_taxonomy_choose',function(){
            $('.button,button').removeClass('wpt_ajax_update');
            $('.wpt_astaxonomy_choose_notice').html('Submitting...');
            WPT_ADMIN_CONTROL.showNotification('Submitting...', 'info');
            triggerTableFormSave();
        });

        function triggerTableFormSave(){
            var $saveBtn = $('#wpt_configuration_form .form_bottom.form_bottom_submit_button button[name="wpt_post_submit"], body.wpt_admin_body input#publish[name=save]').first();
            if($saveBtn.length > 0){
                $saveBtn.trigger('click');
            }
        }

        /**
         * Data Save by Ctrl + S
         */
        $(window).bind('keydown', function(event) {
            if (event.ctrlKey || event.metaKey) {
                if($('#wpt_configuration_form .form_bottom.form_bottom_submit_button button[name="wpt_post_submit"]').length > 0 && String.fromCharCode(event.which).toLowerCase() === 's' ){
                    event.preventDefault();
                    triggerTableFormSave();
                }
            }
        });


        $(document).on('change','li.wpt_sortable_peritem.column_keyword_content',function(){
            $('.button,button').removeClass('wpt_ajax_update');
        });
        
        $(document).on('click,change,focus','#wpt-import-textarea',function(){
            $('.button,button').removeClass('wpt_ajax_update');
        });
        

        //*********************** AJAX Save - AJAX data save
        $('body').append("<div class='wpt_notify'><h1>Saving...</h1></div>");
        
        $(document).on('click','.checkbox_handle_input',function(){
            $('.button,button').removeClass('wpt_ajax_update');
        });
        
        //I will remove ajax save button for now.
        $(document).on('click','body.wpt_admin_body .form_bottom.form_bottom_submit_button button.button.wpt_ajax_update',function(e){
            //Detect and set Responsive Stats
            detect_responsive_stats();
            
            $('.wpt_notify h1').html('Saving...');
            $('.wpt_notify').css('display','block');
            
            var
            old_title   = $(this).attr('data-title'),
            new_title   = $('#title').val();
            
            if( old_title === new_title ){
                e.preventDefault();
            }else{
                return;
            }
            
            
            var postURL = 'post.php';
            
            
            //Collate all post form data
            var data = $('form#post').serializeArray();
            //Set a trigger for our save_post action
            data.push({name: 'wpt_ajax_save', value: 'true'});


            //The XHR Goodness
            $.post(postURL, data, function(response){}).done(function(){
                $(window).off('beforeunload.edit-post');
                if (typeof wp !== 'undefined' && wp.autosave && wp.autosave.server) {
                    wp.autosave.server.suspend();
                }
                $('.wpt_notify h1').html('Saved Product Table');
                $('.wpt_notify').fadeOut();
            }).fail(function(){
                $('.wpt_notify h1').html('Unable to Save, Please try again.');
                $('.wpt_notify').fadeOut();
            });
            return false;

        });

        // Handle standard post submit when saving via custom Save button (without WP #submitdiv)
        $(document).on('submit', 'body.post-type-wpt_product_table form#post', function(e){
            if (e.isDefaultPrevented()) {
                return;
            }
            detect_responsive_stats();

            if (typeof wp !== 'undefined' && wp.autosave && wp.autosave.server) {
                wp.autosave.server.suspend();
            }
            $(window).off('beforeunload.edit-post');

            var origStatus = $('#original_post_status').val();
            if (origStatus === 'auto-draft' && window.history && window.history.replaceState) {
                var loc = window.location.href;
                if (loc.indexOf('wp-post-new-reload=true') === -1) {
                    loc += (loc.indexOf('?') !== -1) ? '&' : '?';
                    loc += 'wp-post-new-reload=true';
                    window.history.replaceState(null, null, loc);
                }
            }

            try {
                sessionStorage.setItem('wpt_just_saved', 'true');
                if (origStatus === 'publish') {
                    var y = window.scrollY || window.pageYOffset || document.documentElement.scrollTop || 0;
                    sessionStorage.setItem('wpt_saved_scroll_y', y);
                }
            } catch(err) {}

            if (typeof WPT_ADMIN_CONTROL !== 'undefined' && typeof WPT_ADMIN_CONTROL.showNotification === 'function') {
                WPT_ADMIN_CONTROL.showNotification('Saving .... !', 'success');
            }
        });
        
        var myOptions = {
            // you can declare a default color here,
            // or in the data-default-color attribute on the input
            defaultColor: false,
            // a callback to fire whenever the color changes to a valid color
            change: function(event, ui){
                wptUpdateStyleData(this);
            },
            // a callback to fire when the input is emptied or an invalid color
            clear: function() {
                //alert('Empty/invalid color');
                wptUpdateStyleData(this);
            },
            // hide the color picker controls on load
            hide: true,
            // show a group of common colors beneath the square
            // or, supply an array of colors to customize further
            palettes: false,
            // palettes:['#000000','#ffffff','#aabbcc','#0a7f9c','#B02B2C','#edae44','#eeee22','#83a846','#7bb0e7','#745f7e','#5f8789','#d65799','#4ecac2'],
        };
        $('.wpt-color, .wpt-background-color').wpColorPicker(myOptions);
        
        $('body .wpt_tab_content textarea').on('change',function(){
            //alert(4545454);
            $('.form_bottom.form_bottom_submit_button').removeClass('wrapper_wpt_ajax_update');
        });
        

        function wptUpdateStyleData(element){
            //style_str_value_wrapper
            var wrapper = $(element).closest('.style_str_wrapper');
            var targetWrapper = wrapper.data('target_value_wrapper');
            
            var property_name, property_value;
            var str_str = "";
            $("." + targetWrapper + " .str_str_each_value").each(function() {
                property_name = $(this).data('proerty_name');
                property_value = $(this).val();
                if( property_value ){
                    str_str += property_name + ": " + property_value + ";";
                }
            });
            //str_str_value_string
            $("." + targetWrapper + " .str_str_value_string").val(str_str);
        }
        $('body').on('click', '.wpt-reset-style', function(e){
            e.preventDefault;
            var wrapper = $(this).closest('.wpt_column_setting_extra');
            var targetWrapper = wrapper.data('wpt_column_setting_extra');
            $("." + targetWrapper + " .style_str_wrapper .str_str_value_string").val("");
            $("." + targetWrapper + " .style_str_wrapper .wpt-style-body input").val("");
            $("." + targetWrapper + " .style_str_wrapper .wp-picker-clear").trigger('click');
            $(this).closest('.wpt-style-body').append("<p>All style cleared. Now click on <strong>Update</strong> button or press <strong>Ctrl+S</strong> on Windows or <strong>Cmd+S</strong> on Mac to save the changes.</p>")
            
        });

        
    });

    /**
     * onChange table type 
     * fire this function
     */
     $(document).on('change', '#wpt_table_product_type', function(){
        only_variation_table($(this));
    });
    
    /**
     * onLoad website get the value of table type
     * and act as per value.
     */
     $(document).ready( function(){
        only_variation_table();
    });

    function only_variation_table(element){
        var element = element;
        if( element == undefined ){
            element = $('#wpt_table_product_type');
        }
        var product_type = $(element).val();

        if( product_type == 'product_variation' ){
            $('.notice-for-variations').show();
            $('#wpt_product_cat_excludes').attr('disabled', 'disabled');
            $('#product_id_cludes').attr('disabled', 'disabled');
        }else{
            $('.notice-for-variations').hide();
            $('#wpt_product_cat_excludes').removeAttr('disabled');
            $('#product_id_cludes').removeAttr('disabled');
        }
    }



    $(document.body).on('submit', 'form#wpt-main-configuration-form', function (e){
        try {
            var y = window.scrollY || window.pageYOffset || document.documentElement.scrollTop || 0;
            sessionStorage.setItem('wpt_saved_scroll_y', y);
            sessionStorage.setItem('wpt_just_saved', 'true');
        } catch(err) {}

        let submitBtn = $(this).find('button.configure_submit');
        let submitBtnInForm = submitBtn.not('.float-btn');
        let submitBtnIcon = submitBtn.find('span i');
        submitBtn.find('strong.form-submit-text').text('Saving...');
        submitBtnIcon.attr('class', 'wpt-spin5 animate-spin');
        // submitBtnIcon.attr('class', 'wpt-floppy');
        WPT_ADMIN_CONTROL.showNotification('Saving .... !', 'success');
    });

    $(document.body).on('click', 'button.configure_submit, .configure_submit', function (e){
        try {
            var y = window.scrollY || window.pageYOffset || document.documentElement.scrollTop || 0;
            sessionStorage.setItem('wpt_saved_scroll_y', y);
            sessionStorage.setItem('wpt_just_saved', 'true');
        } catch(err) {}
    });

    

    /**
     * This is for Product Table Configure page Floating button.
     * actually for configure page and post edit page,
     * we did it separately.
     * Here for configure, and for post edit, we did it at the bottom of this following section.
     * 
     * @since 3.4.2.1
     */
    
    var colSetsLen = $('form#wpt-main-configuration-form').length;

    if( colSetsLen > 0 ){

        $(window).on('scroll',function(){

            let topbarElement = $('div.wpt-header.wpt-clearfix');
            let scrollTop = $(this).scrollTop();
    
            let configFormElement = $('form#wpt-main-configuration-form');
            if(configFormElement.length < 1) return;
    
            if(scrollTop > 90){
                configFormElement.addClass('topbar-fixed-on-scroll-main-element');
                topbarElement.addClass('topbar-fixed-on-scroll');
            }else{
                configFormElement.removeClass('topbar-fixed-on-scroll-main-element');
                topbarElement.removeClass('topbar-fixed-on-scroll');
            }
        });

    } 
    

    /**
     * Product Table post Edit and Add New page save bar now uses
     * CSS sticky positioning (.form_bottom.form_bottom_submit_button)
     * so no duplicate .stick_on_scroll button injection is needed.
     */
    


    /**
     * Tab Area Handle
     */
    function configureTabAreaAdded( mainSelector = '#wpt-main-configuration-form' ){
        var tabSerial = 0;
        var tabArray = new Array();
        var tabHtml = "";
        var tabArea = $(mainSelector + ' .wpt-configure-tab-wrapper');
        if(tabArea.length < 1){
            $(mainSelector).prepend('<div class="wpt-configure-tab-wrapper wpt-section-panel no-background"></div>');
            tabArea = $(mainSelector + ' .wpt-configure-tab-wrapper');
        }
        var sectionPanel = $(mainSelector + ' div.wpt-section-panel').not('.wpt-configure-tab-wrapper').not('.wpt-full-form-submit-wrapper');
        if(sectionPanel.length === 0) return;

        var isMainConfigPage = (mainSelector === '#wpt-main-configuration-form');
        var savedTab = '';
        if (isMainConfigPage) {
            try {
                savedTab = localStorage.getItem('wpt_active_config_tab') || '';
            } catch (e) {}
        }

        var currentHash = window.location.hash;
        var targetHash = (currentHash && $(mainSelector + ' ' + currentHash).length > 0) || (isMainConfigPage && currentHash === '#show-all')
            ? currentHash
            : savedTab;
        var hasValidHash = targetHash && ((isMainConfigPage && targetHash === '#show-all') || $(mainSelector + ' ' + targetHash).length > 0);
        var activeTarget = hasValidHash ? targetHash : '';

        if (isMainConfigPage && activeTarget && !currentHash) {
            try {
                history.replaceState(null, null, activeTarget);
            } catch (e) {}
        }

        sectionPanel.each(function(index, content){
            let table = $(this).find('table');
            let tableCount = table.length;
            if(tableCount > 0){
                let firstTable = table.first();
                let tableId = $(this).attr('id');
                let tableTitle = firstTable.find('thead tr th:first-child h3').text().trim();
                tabArray[tableId] = tableTitle;

                let isThisActive = false;
                if(activeTarget === '#show-all'){
                    isThisActive = false;
                } else if(activeTarget !== ''){
                    isThisActive = ('#' + tableId === activeTarget);
                } else {
                    isThisActive = (tabSerial === 0);
                }

                if(isThisActive || activeTarget === '#show-all'){
                    $(this).show().addClass('active');
                    tabHtml += "<a href='#" + tableId + "' class='tab-button wpt-button link-" + tableId + (isThisActive ? " active" : "") + "'>" + tableTitle + "</a>";
                } else {
                    $(this).hide().removeClass('active');
                    tabHtml += "<a href='#" + tableId + "' class='tab-button wpt-button link-" + tableId + "'>" + tableTitle + "</a>";
                }

                tabSerial++;
            }
        });

        if(tabSerial > 1){
            let isShowAllActive = (activeTarget === '#show-all');
            tabHtml += "<a href='#show-all' class='tab-button wpt-button" + (isShowAllActive ? " active" : "") + "'>Show All</a>";
            tabArea.html(tabHtml);
        }

        if(activeTarget === '#show-all'){
            sectionPanel.show().addClass('active');
        }

        // Clean up instant style once jQuery states are fully applied
        $('#wpt-instant-tab-css').remove();

        var savedScrollY = null;
        try { savedScrollY = sessionStorage.getItem('wpt_saved_scroll_y'); } catch(e){}
        if (savedScrollY !== null) {
            var targetY = parseInt(savedScrollY, 10);
            if (!isNaN(targetY)) {
                window.scrollTo(0, targetY);
            }
        }

        $(document.body).off('click', mainSelector + ' .wpt-configure-tab-wrapper a.tab-button').on('click', mainSelector + ' .wpt-configure-tab-wrapper a.tab-button', function(e){
            e.preventDefault();
            $(mainSelector + ' .wpt-configure-tab-wrapper a').removeClass('active');
            $(this).addClass('active');
            let target = $(this).attr('href');

            if (isMainConfigPage) {
                try {
                    localStorage.setItem('wpt_active_config_tab', target);
                } catch (e) {}
            }

            if(target === '#show-all'){
                sectionPanel.show().addClass('active');
            }else{
                sectionPanel.not(target).hide().removeClass('active');
                $(mainSelector + ' ' + target).show().addClass('active');
            }

            // Ensure submit buttons remain visible
            $(mainSelector + ' .wpt-full-form-submit-wrapper').show();

            if (isMainConfigPage) {
                // Address replace
                try {
                    history.replaceState(null, null, target);
                } catch (e) {
                    window.location.hash = target;
                }

                // Preserve active tab on form submit
                $(mainSelector).attr('action', target);
            }
        });
    }

    $('.wpt_query_terms_each_tr').each(function(){
        var $this = $(this);
        var $select = $this.find('select');
        var $selectVal = $select.val();
        var $key = $this.data('key');
        var $status = 'hide';
        // if($selectVal.length > 0){

        //     $this.removeClass('hide');
        //     $this.addClass('active');
        //     $status = 'active';
        // }else{
            $this.addClass('hide');
            $this.removeClass('active');
            $status = 'hide';
        // }
        $('.wpt-qs-handle-' + $key).attr('data-status',$status);


        
        
    });

    $(document.body).on('click','span.wpt-query-selection-handle',function(){
        var $this = $(this);
        var $key = $this.data('key');

        var $target_ttr = $('.wpt_query_terms_each_tr.' + $key);
        // if($target_ttr.find('select').val().length > 0){
        //     return;
        // }
 
        var $status = $this.attr('data-status');
        if($status == 'hide'){
            $('.wpt_query_terms_each_tr[data-key="' + $key + '"]').removeClass('hide').addClass('active').fadeIn();
            $this.attr('data-status','active');
            $('tr.wpt_query_terms_each_tr.' + $key).addClass('active').removeClass('hide');
        }else{
            $('.wpt_query_terms_each_tr[data-key="' + $key + '"]').addClass('hide').removeClass('active').fadeOut();
            $this.attr('data-status','hide');
            $('tr.wpt_query_terms_each_tr.' + $key).removeClass('active').addClass('hide');
        }
    });

    $('.wpt_query_terms_each_tr.product_cat').addClass('active').removeClass('hide');
    $('span.wpt-query-selection-handle.wpt-qs-handle-product_cat').addClass('active'); 
    $('span.wpt-query-selection-handle.wpt-qs-handle-product_cat').attr('data-status', 'active');


    $(document.body).on('click', '.inside_tab_content.tab-content>h4', function(e){

        e.preventDefault();
        var $this = $(this); 
        var $insideTabContent = $this.closest('.inside_tab_content');
        $insideTabContent.toggleClass('expanded');
    });
    
    //free version a premium feature gullor field name attr remove kora hoyeche.
    $('.wpt-premium-feature-in-free-version,.user_can_not_edit').each(function(){
        var $this = $(this);
        $this.attr('title', 'Premium Feature');
        if($this.closest('form#wpt-main-configuration-form').length > 0) return;
        $this.find('input,select').removeAttr('name');
    });

    //Store initial values - asole free ver theke jeno configure page e kono data change na hoy er jonne nicher code ta use kora hoyeche.
    var $userCanNotEdit = '.wpt-premium-feature-in-free-version input,.wpt-premium-feature-in-free-version select,.user_can_not_edit input, .user_can_not_edit select, .user_can_not_edit textarea';
    $($userCanNotEdit).each(function() {
        if($(this).closest('form#wpt-main-configuration-form').length < 1) return;
        $(this).data('original-value', $(this).val());
    });

    // For checkboxes and radio buttons, store checked state
    var $userCanNotEditCheck = '.wpt-premium-feature-in-free-version input[type="checkbox"], .wpt-premium-feature-in-free-version input[type="radio"],.user_can_not_edit input[type="checkbox"], .user_can_not_edit input[type="radio"]';
    $($userCanNotEditCheck).each(function() {
        if($(this).closest('form#wpt-main-configuration-form').length < 1) return;
        $(this).data('original-checked', this.checked);
    });

    // Listen to changes
    $('.wpt-premium-feature-in-free-version,.user_can_not_edit').on('change input', 'input, select, textarea', function(e) {
        const $el = $(this);
        if($el.closest('form#wpt-main-configuration-form').length < 1) return;
        if ($el.is(':checkbox') || $el.is(':radio')) {
            // Revert checkbox/radio state
            this.checked = $el.data('original-checked');
        } else {
            // Revert other input/select/textarea value
            $el.val($el.data('original-value'));
        }
    });

    var findExtraSelection = '.column_label_fullwidth,.column_label_showing,.column_label_showing,.auto_responsive_column_label_show,.column_only_login_user,.column_only_login_user';

    $(document.body).on('click', '.style_str_wrapper h3.style-heading', function(e){
        e.preventDefault();
        $(this).toggleClass('active');
        $(this).closest('.style_str_wrapper').find('.wpt-style-body').toggle('fast');

        $(this).closest('.wpt_column_setting_extra').find(findExtraSelection).removeClass('show');
        $(this).closest('.style_str_wrapper').find('h3.other-feature-on-off').removeClass('active');//.text($(this).text() === 'Show Others Control' ? 'Hide Others Control' : 'Show Others Control');

    });
    $(document.body).on('click', '.style_str_wrapper h3.other-feature-on-off', function(e){
        e.preventDefault();
        $(this).toggleClass('active');
        $(this).closest('.wpt_column_setting_extra').find(findExtraSelection).toggleClass('show');

        $(this).closest('.style_str_wrapper').find('.wpt-style-body').hide('fast');
        $(this).closest('.style_str_wrapper').find('h3.style-heading').removeClass('active');//.text($(this).text() === 'Show Style Control' ? 'Hide Style Control' : 'Show Style Control');
    });

    $(document.body).on('click', '#wpt-template-selector .wpt-template-item', function() {
        var type = $(this).data('type');
        if(type == 'limited'){
            return;
        }

        $('.wpt-template-item').removeClass('active');
        $(this).addClass('active');
        
        var selectedTemplate = $(this).data('template');
        $('#selected_template').val(selectedTemplate);
    });
    $('html body.post-type-wpt_product_table').append('<div id="template-preview-popup" class="template-preview-popup"><img src="" alt="Template Preview"></div>');
    

    var $popup = $('#template-preview-popup');

    $('#wpt-template-selector .wpt-template-item').on('mouseenter', function(e) {
        var imgSrc = $(this).find('img').attr('src');
        $popup.find('img').attr('src', imgSrc).css({ width: 'auto', height: 'auto' });
        $popup.css({ display: 'block' });
    }).on('mousemove', function(e) {
        var mouseX = e.pageX;
        var mouseY = e.pageY;

        var popupWidth = $popup.outerWidth();
        var popupHeight = $popup.outerHeight();
        var windowWidth = $(window).width();
        var windowHeight = $(window).height();
        var scrollTop = $(window).scrollTop();

        // Default position: bottom-right of cursor
        var left = mouseX + 15;
        var top = mouseY + 15;

        // If popup goes beyond right edge
        if ((mouseX + popupWidth + 20) > windowWidth) {
            left = mouseX - popupWidth - 15;
        }

        // If popup goes beyond bottom edge
        if ((mouseY + popupHeight + 20) > (windowHeight + scrollTop)) {
            top = mouseY - popupHeight - 15;
        }

        $popup.css({
            top: top + 'px',
            left: left + 'px'
        });
    }).on('mouseleave', function() {
        $popup.hide();
    });




    var $dropdownContainer = $('.wpt-dropdown-container');
    var $deviceWiseWrapper = $('.inside-column-settings-wrapper .inside_tab_content.tab-content.tab-content-active');
    $deviceWiseWrapper.each(function() {

        var $mainWrapper = $(this);
        var $enabledItems = $mainWrapper.find('.wpt-dropdown-list>li.item-enabled');
        
        // Get text values of enabled items in one line
        var enabledItemsText = $enabledItems.map(function() {
            return $(this).data('column_keyword');
        }).get().join(',');

        $mainWrapper.find('.wpt-col-selected-pre-value').html(enabledItemsText);
    });

    
    
        /**
         * Spotlight Preset Modal & Split Custom Column Studio Helpers
         */
        function syncPresetModalState($container) {
            if (!$container || $container.length < 1) {
                return;
            }
            var $items = $container.find('.wpt-dropdown-list > li.switch-enable-item');
            var $enabled = $items.filter('.item-enabled');

            // Update left category rail counts
            $container.find('.wpt-rail-btn').each(function() {
                var $btn = $(this);
                var filter = $btn.data('filter');
                var count = 0;
                if (filter === 'all') {
                    count = $items.length;
                } else if (filter === 'premium') {
                    count = $items.filter('.premium').length;
                } else {
                    count = $items.filter('[data-category="' + filter + '"]').length;
                }
                $btn.find('.wpt-rail-count').text(count);
            });

            // Sync active columns chip ribbon safely via DOM text nodes
            var $chipsWrap = $container.find('.wpt-preset-active-chips');
            $chipsWrap.empty();
            if ($enabled.length === 0) {
                $chipsWrap.append($('<span class="wpt-active-strip-empty"></span>').text('None selected yet'));
            } else {
                $enabled.each(function() {
                    var $item = $(this);
                    var kw = $item.data('column_keyword');
                    var label = $item.attr('data-label') || $item.find('.wpt-preset-card-title').text() || kw;
                    var $chip = $('<button type="button" class="wpt-active-chip"></button>').attr('data-keyword', kw);
                    $chip.append($('<span></span>').text(label));
                    $chip.append($('<span class="wpt-chip-x" aria-hidden="true">&times;</span>'));
                    $chipsWrap.append($chip);
                });
            }

            var visibleCount = $items.not('.wpt-filter-hidden').length;
            $container.find('.wpt-spotlight-summary').text(visibleCount + ' columns shown · ' + $enabled.length + ' active');
        }

        function filterPresetModalList($container) {
            if (!$container || $container.length < 1) {
                return;
            }
            var searchTerm = ($container.find('.wpt-column-search-box').val() || '').toLowerCase().trim();
            var activeFilter = $container.find('.wpt-rail-btn.active').data('filter') || 'all';
            var $dropdownLi = $container.find('.wpt-dropdown-list > li.switch-enable-item');
            var visibleCount = 0;

            $dropdownLi.each(function() {
                var $li = $(this);
                var text = $li.text().toLowerCase();
                var character = String($li.data('character') || '').toLowerCase();
                var matchesSearch = !searchTerm || text.indexOf(searchTerm) > -1 || character.indexOf(searchTerm) > -1;
                var matchesCat = true;

                if (activeFilter === 'premium') {
                    matchesCat = $li.hasClass('premium');
                } else if (activeFilter !== 'all') {
                    matchesCat = ($li.attr('data-category') === activeFilter);
                }

                if (matchesSearch && matchesCat) {
                    $li.removeClass('wpt-filter-hidden').show();
                    visibleCount++;
                } else {
                    $li.addClass('wpt-filter-hidden').hide();
                }
            });

            $container.find('.wpt-preset-empty').toggle(visibleCount === 0);
            var enabledCount = $dropdownLi.filter('.item-enabled').length;
            $container.find('.wpt-spotlight-summary').text(visibleCount + ' columns shown · ' + enabledCount + ' active');
        }

        function syncCustomTypeBanner() {
            var $modal = $('.add_new_col_wrapper');
            if ($modal.length < 1) {
                return;
            }
            var $active = $modal.find('.wpt-custom-select-box.active').first();
            if ($active.length < 1) {
                return;
            }
            var title = $active.text().trim();
            var desc = $active.attr('data-desc') || '';
            var ph = $active.attr('data-ph') || 'column_keyword';
            var doc = $active.attr('data-doc') || 'https://wooproducttable.com/docs/doc/table-options/add-new-custom-column-in-woo-product-table/';

            $('#wpt-twin-type-title').text(title);
            $('#wpt-twin-type-desc').text(desc);
            $('#wpt-twin-type-doc').attr('href', doc);
            $('#wpt-new-col-key').attr('placeholder', 'e.g. ' + ph);
        }

        // Open Preset Column Spotlight Modal
        $(document.body).on('click','.wpt-add-preset-column', function(e) {
            e.preventDefault();
            var $button = $(this);
            var $mainWrapper = $button.closest('.add_new_column_main_wrapper');
            var $targetContainer = $mainWrapper.find('.wpt-dropdown-container');
            $targetContainer.toggle();
            if ($targetContainer.is(':visible')) {
                syncPresetModalState($targetContainer);
                filterPresetModalList($targetContainer);
                $targetContainer.find('.wpt-column-search-box').trigger('focus');
            }
        });

        // Open Custom Column Twin Left-Rail Modal
        $(document.body).on('click','.wpt-add-new-custom-column-btn', function(e) {
            e.preventDefault();
            var $button = $(this);
            var $mainWrapper = $button.closest('.add_new_column_main_wrapper');
            var $_device = $mainWrapper.data('device') || '';
            var deviceLabel = 'Default (All Device)';
            if ($_device === '_tablet') {
                deviceLabel = 'Tablet';
            } else if ($_device === '_mobile') {
                deviceLabel = 'Mobile';
            }
            $('.add_new_col_wrapper').attr('data-device', $_device);
            $('#wpt-custom-device-label').text(deviceLabel);
            $('.add-new-custom-column-wrapper').toggleClass('wpt-default-hide');
            $dropdownContainer.hide();
            syncCustomTypeBanner();
            if (!$('.add-new-custom-column-wrapper').hasClass('wpt-default-hide')) {
                $('.add_new_col_wrapper .and_new_column_label').trigger('focus');
            }
        });

        $(document).on('change', '.add_new_col_wrapper #selected_column_type', syncCustomTypeBanner);

        // Category rail & active chip clicks inside Preset Spotlight Modal
        $(document).on('click', '.wpt-rail-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var $btn = $(this);
            var $container = $btn.closest('.wpt-dropdown-container');
            $container.find('.wpt-rail-btn').removeClass('active');
            $btn.addClass('active');
            filterPresetModalList($container);
        });

        $(document).on('click', '.wpt-active-chip', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var kw = $(this).attr('data-keyword');
            var $container = $(this).closest('.wpt-dropdown-container');
            $container.find('.wpt-dropdown-list > li.switch-enable-item[data-column_keyword="' + kw + '"]').trigger('click');
        });

    function findOnlyText(Element){
        var output = Element.map(function () {
            var val = $(this).val();
            var text = $(this).text();
            return val + ' ' + text; // Get text from each element
        })
        .get() // Convert jQuery object to plain array
        .join(' ') // Join with space
        .replace(/\s+/g, ' ') // Replace multiple whitespaces with one space
        .trim();
        return output;
    }

    function urlUpdateBasedOnSearchTerm( searchTerm ){
        let url = new URL(window.location.href);

        url.hash = 'search=' + searchTerm;
        window.history.replaceState(null, '', url);
    }

    $(document.body).on('input','#wpt-setting-search-input', function() {
        var searchTerm = $(this).val().replace(/\s+/g, ' ').trim();
        searchTerm = searchTerm.toLowerCase();

        if(searchTerm !== ''){
            $('.wpt-temp-menu-wrapper').hide();
            // WPT_ADMIN_CONTROL.showNotification('Loading', 'info', 'bottom_left', 1000);
        }else{

            $('.wpt-temp-menu-wrapper').show();
            $('.wpt-temp-menu-wrapper').find('a').last().trigger('click');
        }
        
        var singlePanel = $('#wpt-main-configuration-form').find('.wpt-section-panel');
        singlePanel.each(function(){
            var selectedElName = 'td label, td input,td select option,.wpt-custom-select-box';
            var targetElement = $(this).find(selectedElName);
            var text = findOnlyText( targetElement ).toLowerCase();
            if(text == ''){return;}

            if (text.indexOf(searchTerm) > -1) {

                $(this).show();
                var TableTr = $(this).find('table tr');
                TableTr.each(function(){
                    var tableHead = $(this).find('div.wpt-table-header-inside');
                    var targetRow = $(this).find(selectedElName);
                    var towText = findOnlyText( targetRow ).toLowerCase();// $(this).find('label').text();

                   if(towText.indexOf(searchTerm) > -1 || tableHead.length > 0){

                       $(this).show();
                   }else{
                       $(this).fadeOut('fast');
                   }
                });
            } else {
                $(this).hide();
            }
        });
    });
    // Search filter inside Preset Spotlight modal
    $(document).on('input', '.wpt-column-search-box', function() {
        filterPresetModalList($(this).closest('.wpt-dropdown-container'));
    });

    // When a preset item is clicked
    $(document).on('click', '.wpt-dropdown-list li', function() {
        if ($(this).hasClass('premium')) {return;}
        var $item = $(this);
        var selectedKeyword = $item.data('column_keyword');
        var $tabContent = $item.closest('.tab-content');
        var $targetCheckbox = $tabContent.find('.wpt_column_sortable li.wpt_sortable_peritem input.checkbox_handle_input[data-column_keyword="' + selectedKeyword + '"]');
        var isDesktopMinLocked = ($tabContent.attr('id') === 'inside-desktop')
            && $item.hasClass('item-enabled')
            && $tabContent.find('.wpt_column_sortable li.wpt_sortable_peritem.enabled').length < 2;

        if (!isDesktopMinLocked) {
            $item.toggleClass('item-enabled');
        }

        var $mainWrapper = $item.closest('.inside-column-settings-wrapper .inside_tab_content.tab-content.tab-content-active');
        var $listWrapper = $item.closest('.wpt-dropdown-list');
        var $enabledItems = $listWrapper.find('li.item-enabled');
        var enabledItemsText = $enabledItems.map(function() {
            return $(this).data('column_keyword');
        }).get().join(',');

        $mainWrapper.find('.wpt-col-selected-pre-value').html(enabledItemsText);
        $targetCheckbox.trigger('click');
        syncPresetModalState($item.closest('.wpt-dropdown-container'));
    });

    // Click outside or Close / Done / Cancel buttons to close modals
    $(document).on('click', '.wpt-dropdown-container .wpt-modal-close-btn, .wpt-dropdown-container .wpt-modal-done-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).closest('.wpt-dropdown-container').hide();
    });
    $(document).on('click', '.add-new-custom-column-wrapper .wpt-modal-close-btn, .add-new-custom-column-wrapper .wpt-custom-cancel-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).closest('.add-new-custom-column-wrapper').addClass('wpt-default-hide').removeAttr('style');
    });
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' || e.keyCode === 27) {
            $dropdownContainer.hide();
            $('.add-new-custom-column-wrapper').addClass('wpt-default-hide').removeAttr('style');
        }
    });
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.wpt-dropdown-container-insider,.wpt_column_sortable, #wpt-add-preset-column').length) {
            $dropdownContainer.hide();
        }
    });
    var $addCustomColWrapperContainer = $('.add-new-custom-column-wrapper');
    // Click outside to close custom column modal
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.add_new_col_wrapper,.wpt_column_sortable,.inside_tab_content').length) {
            $addCustomColWrapperContainer.addClass('wpt-default-hide');
        }
    });


    const WPT_ADMIN_CONTROL = {
        init: function() {
            this.bindEvents();
        },
        bindEvents: function() {
            // Bind your events here
        },
        
        // =========================
        // Notification System
        // =========================

        showNotification: function (message, type = 'info', position = 'top_right', timeout = 3000) {
            const $notification = $(`<div class="wcmmq-notification wcmmq-notification-${type}">${message}</div>`);

            // style for notification
            $notification.css({
                background: type === 'success' ? '#46b450' : (type === 'error' ? '#dc3232' : '#0073aa'),
                color: 'white',
                padding: '10px 18px',
                borderRadius: '4px',
                fontSize: '13px',
                fontWeight: '500',
                boxShadow: '0 2px 5px rgba(0,0,0,0.2)',
                transform: 'translateX(120%)',
                transition: 'transform 0.3s ease',
                cursor: 'pointer'
            });

            // container for stacking
            let $container = $('.wcmmq-notification-container');
            if (!$container.length) {
                $container = $('<div class="wcmmq-notification-container"></div>').css({
                    position: 'fixed',
                    display: 'flex',
                    flexDirection: 'row',
                    alignItems: 'flex-end',
                    gap: '10px',
                    zIndex: 1000000
                });
                // position wise styles
                switch (position) {
                    case 'top_left':
                        $container.css({ top: '52px', left: '20px', alignItems: 'flex-start' });
                        break;
                    case 'bottom_right':
                        $container.css({ bottom: '20px', right: '20px', alignItems: 'flex-end' });
                        break;
                    case 'bottom_left':
                        $container.css({ bottom: '20px', left: '20px', alignItems: 'flex-start' });
                        break;
                    default: // top_right
                        $container.css({ top: '52px', right: '20px', alignItems: 'flex-end' });
                }

                $('body').append($container);
            }

            // add to container
            $container.append($notification);

            // animate in
            setTimeout(() => $notification.css('transform', 'translateX(0)'), 30);

            // auto remove after 3s
            setTimeout(() => {
                $notification.css('transform', 'translateX(120%)');
                setTimeout(() => $notification.remove(), 300);
            }, timeout);
            $notification.on('click', function() {
                $(this).css('transform', 'translateX(100%)');
                setTimeout(() => $(this).remove(), 300);
            });
        },
        //Remove full notification
        removeNotification: function() {
            $('.wcmmq-notification-container').remove();
        },
        log: function (...args) {
            if (window?.console) console.log('[WPT_ADMIN_CONTROL]', ...args);
        }
    };

    $(document).ready(function() {
        WPT_ADMIN_CONTROL.init();

        // Move Ctrl+S save pill directly into Table Modification postbox-header for clean alignment
        var $ctrlSPill = $('#wpt_configuration_form p.wpt_ctrl_s');
        var $configHeader = $('#wpt_shortcode_configuration_metabox_id .postbox-header');
        if ($ctrlSPill.length && $configHeader.length) {
            $configHeader.append($ctrlSPill);
        }

        // Demo 1: Fast Single-Request & Non-Destructive Live Table Preview
        var $previewBackdrop = $('#wpt-live-preview-backdrop');
        var $previewIframe = $('#wpt-lp-iframe');
        var $previewViewport = $('#wpt-lp-viewport');
        var $previewLoading = $('#wpt-lp-loading');
        var $previewLoadingText = $('#wpt-lp-loading-text');
        var $previewStatus = $('#wpt-lp-status');
        var $previewExternalLink = $('#wpt-lp-external-link');
        var $postForm = $('body.post-type-wpt_product_table form#post');
        var isExpectingIframeLoad = false;
        var hasLoadedPreviewOnce = false;
        var hasUserModifiedForm = false;
        var isNewUnsavedPost = $('body').hasClass('post-new-php');
        var previewFallbackTimer = null;
        var wptSubmitFieldPattern = /^(post_title|wpt_shortcode_nonce_value)$|^(column_array|column_array_tablet|column_array_mobile|enabled_column_array|enabled_column_array_tablet|enabled_column_array_mobile|column_settings|column_settings_tablet|column_settings_mobile|basics|table_style|conditions|mobile|search_n_filter|pagination|config|responsive|_cf_filter|text_data)(\[|$)/;

        function getSerializedPreviewFields() {
            if ($postForm.length < 1) {
                return [];
            }
            detect_responsive_stats();
            return $postForm.serializeArray().filter(function(field) {
                return wptSubmitFieldPattern.test(field.name);
            });
        }

        function getFormFingerprint(fields) {
            return $.param(fields.filter(function(field) {
                return field.name !== 'wpt_shortcode_nonce_value';
            }));
        }

        var initialSavedFingerprint = $postForm.length > 0 ? getFormFingerprint(getSerializedPreviewFields()) : '';
        var lastPreviewFingerprint = null;

        $(window).on('load', function() {
            if (!hasUserModifiedForm && $postForm.length > 0) {
                initialSavedFingerprint = getFormFingerprint(getSerializedPreviewFields());
            }
        });

        $postForm.on('input change sortupdate sortstop', ':input, .wpt_column_sortable', function() {
            hasUserModifiedForm = true;
        });

        $postForm.on('click', '.wpt-preset-chip, .add_new_col_btn, .wpt_column_sortable .wpt-col-remove', function() {
            hasUserModifiedForm = true;
        });

        function setPreviewStatus(state, text) {
            $previewStatus
                .removeClass('is-syncing is-synced is-unsaved is-error')
                .addClass('is-' + state)
                .find('.wpt-lp-status-text')
                .text(text);
        }

        function updateReadyBadge() {
            var isUnsavedState = isNewUnsavedPost || hasUserModifiedForm || (lastPreviewFingerprint !== null && lastPreviewFingerprint !== initialSavedFingerprint);
            if (isUnsavedState) {
                setPreviewStatus('unsaved', 'Previewing unsaved edits');
            } else {
                setPreviewStatus('synced', 'Live preview ready');
            }
        }

        function markPreviewFrameReady() {
            if (!isExpectingIframeLoad) {
                return;
            }
            isExpectingIframeLoad = false;
            hasLoadedPreviewOnce = true;
            if (previewFallbackTimer) {
                clearTimeout(previewFallbackTimer);
                previewFallbackTimer = null;
            }
            $previewLoading.addClass('is-hidden').hide();
            updateReadyBadge();
        }

        function updateModalHeaderAndLinks() {
            var rawTitle = ($('#title').val() || '').trim();
            $('#wpt-lp-table-title').text(rawTitle ? '— ' + rawTitle : '');
            var externalUrl = $previewBackdrop.attr('data-external-url') || '';
            if (externalUrl) {
                $previewExternalLink.attr('href', externalUrl);
            }

            // Sync shortcode in modal toolbar
            var shortcodeVal = $('#wpt-shortcode-text').val() || '';
            if (!shortcodeVal) {
                var cleanTitle = rawTitle.replace(/[#$%^&*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/g, '');
                var currentPostId = $('#post_ID').val() || $('input[name="post_ID"]').val() || '';
                if (currentPostId) {
                    shortcodeVal = "[Product_Table id='" + currentPostId + "' name='" + cleanTitle + "']";
                }
            }
            if (shortcodeVal) {
                $('#wpt-lp-shortcode-val').text(shortcodeVal);
                $('#wpt-lp-copy-shortcode').attr('data-shortcode', shortcodeVal);
                $('#wpt-lp-shortcode-wrap').show();
            }
        }

        function closeLivePreviewModal() {
            if ($previewBackdrop.length < 1 || $previewBackdrop.prop('hidden')) {
                return;
            }
            if (previewFallbackTimer) {
                clearTimeout(previewFallbackTimer);
                previewFallbackTimer = null;
            }
            isExpectingIframeLoad = false;
            $previewBackdrop.prop('hidden', true).removeClass('is-open');
            $('body').removeClass('wpt-lp-modal-open');
            try {
                var iframeDoc = $previewIframe[0] && $previewIframe[0].contentDocument;
                if (iframeDoc) {
                    iframeDoc.querySelectorAll('audio, video').forEach(function(media) {
                        if (!media.paused) {
                            media.pause();
                        }
                    });
                }
            } catch (err) {}
        }

        function submitLivePreviewToIframe(fields, embedBaseUrl) {
            if (previewFallbackTimer) {
                clearTimeout(previewFallbackTimer);
            }
            isExpectingIframeLoad = true;
            $previewLoading.removeClass('is-error is-hidden').show();
            $previewLoadingText.text('Rendering live table preview...');
            setPreviewStatus('syncing', 'Loading preview...');

            var sep = embedBaseUrl.indexOf('?') !== -1 ? '&' : '?';
            var actionUrl = embedBaseUrl + sep + '_wpt_pv=' + Date.now();

            var $tempForm = $('<form>', {
                method: 'POST',
                action: actionUrl,
                target: 'wpt_lp_iframe',
                style: 'display:none;'
            });

            $.each(fields, function(_, field) {
                if (typeof field.value === 'string' && field.value.indexOf('\n') !== -1) {
                    $tempForm.append($('<textarea>', { name: field.name }).val(field.value));
                } else {
                    $tempForm.append($('<input>', { type: 'hidden', name: field.name, value: field.value }));
                }
            });

            $('body').append($tempForm);
            $tempForm[0].submit();
            $tempForm.remove();

            previewFallbackTimer = setTimeout(function() {
                if (isExpectingIframeLoad) {
                    isExpectingIframeLoad = false;
                    $previewLoading.addClass('is-hidden').hide();
                    updateReadyBadge();
                }
            }, 25000);
        }

        function openLivePreview(forceReload) {
            if ($previewBackdrop.length < 1) {
                return;
            }
            var embedBaseUrl = $previewBackdrop.attr('data-embed-url') || '';
            if (!embedBaseUrl) {
                return;
            }

            updateModalHeaderAndLinks();
            $previewBackdrop.prop('hidden', false).addClass('is-open');
            $('body').addClass('wpt-lp-modal-open');

            var fields = getSerializedPreviewFields();
            var currentFingerprint = getFormFingerprint(fields);
            if (!hasLoadedPreviewOnce && !hasUserModifiedForm) {
                initialSavedFingerprint = currentFingerprint;
            }

            // Instant 0ms re-open if form inputs have not changed since last rendered preview.
            if (!forceReload && hasLoadedPreviewOnce && currentFingerprint === lastPreviewFingerprint) {
                $previewLoading.addClass('is-hidden').hide();
                updateReadyBadge();
                return;
            }

            // Refresh without edits: skip re-posting form and reload transient-backed GET URL directly.
            if (forceReload && hasLoadedPreviewOnce && currentFingerprint === lastPreviewFingerprint) {
                if (previewFallbackTimer) {
                    clearTimeout(previewFallbackTimer);
                }
                isExpectingIframeLoad = true;
                $previewLoading.removeClass('is-error is-hidden').show();
                $previewLoadingText.text('Refreshing live table preview...');
                setPreviewStatus('syncing', 'Refreshing preview...');
                var sep = embedBaseUrl.indexOf('?') !== -1 ? '&' : '?';
                $previewIframe.attr('src', embedBaseUrl + sep + '_wpt_pv=' + Date.now());
                return;
            }

            lastPreviewFingerprint = currentFingerprint;
            submitLivePreviewToIframe(fields, embedBaseUrl);
        }

        $(window).on('message', function(e) {
            var nativeEvent = e.originalEvent || e;
            if (!nativeEvent || nativeEvent.origin !== window.location.origin) {
                return;
            }
            if (nativeEvent.data && nativeEvent.data.type === 'wptLivePreviewReady') {
                markPreviewFrameReady();
            }
        });

        $previewIframe.on('load', function() {
            markPreviewFrameReady();
        });

        function fallbackCopy(text, callback) {
            var $temp = $('<textarea>');
            $temp.css({ position: 'absolute', left: '-9999px', top: (window.pageYOffset || document.documentElement.scrollTop) + 'px' });
            $('body').append($temp);
            $temp.val(text).select();
            try {
                document.execCommand('copy');
                if (callback) callback();
            } catch (err) {}
            $temp.remove();
        }

        $(document).on('click', '#wpt-lp-copy-shortcode, #wpt-lp-shortcode-val', function(e) {
            e.preventDefault();
            var shortcode = $('#wpt-lp-copy-shortcode').attr('data-shortcode') || $('#wpt-lp-shortcode-val').text();
            if (!shortcode) return;

            var $btn = $('#wpt-lp-copy-shortcode');
            var $label = $btn.find('.wpt-copy-text');
            var originalText = $label.text() || 'Copy';

            function showCopied() {
                $btn.addClass('copied');
                $label.text('Copied!');
                setTimeout(function() {
                    $btn.removeClass('copied');
                    $label.text(originalText);
                }, 2000);
            }

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(shortcode).then(showCopied).catch(function() {
                    fallbackCopy(shortcode, showCopied);
                });
            } else {
                fallbackCopy(shortcode, showCopied);
            }
        });

        // Click Ctrl+S shortcut pill to save table
        $(document).on('click', 'p.wpt_ctrl_s', function(e) {
            e.preventDefault();
            $('#publish, #save-post, input[name="save"]').first().trigger('click');
        });

        // Trigger Live Preview directly from All Tables & Dashboard tables
        $(document).on('click', '.wpt-table-preview-btn', function(e) {
            e.preventDefault();
            var $btn = $(this);
            var embedUrl = $btn.attr('data-embed-url') || '';
            var externalUrl = $btn.attr('data-external-url') || '';
            var tableTitle = $btn.attr('data-table-title') || '';
            var shortcode = $btn.attr('data-shortcode') || '';

            if (!embedUrl) {
                return;
            }

            $previewBackdrop.attr('data-embed-url', embedUrl);
            $previewBackdrop.attr('data-external-url', externalUrl);
            $('#wpt-lp-table-title').text(tableTitle ? '— ' + tableTitle : '');
            $previewExternalLink.attr('href', externalUrl || '#');

            if (shortcode) {
                $('#wpt-lp-shortcode-val').text(shortcode);
                $('#wpt-lp-copy-shortcode').attr('data-shortcode', shortcode);
                $('#wpt-lp-shortcode-wrap').show();
            } else {
                $('#wpt-lp-shortcode-wrap').hide();
            }

            $previewBackdrop.prop('hidden', false).addClass('is-open');
            $('body').addClass('wpt-lp-modal-open');

            isExpectingIframeLoad = true;
            $previewLoading.removeClass('is-error is-hidden').show();
            $previewLoadingText.text('Rendering live table preview...');
            setPreviewStatus('syncing', 'Loading preview...');

            var sep = embedUrl.indexOf('?') !== -1 ? '&' : '?';
            $previewIframe.attr('src', embedUrl + sep + '_wpt_pv=' + Date.now());

            if (previewFallbackTimer) {
                clearTimeout(previewFallbackTimer);
            }
            previewFallbackTimer = setTimeout(function() {
                if (isExpectingIframeLoad) {
                    isExpectingIframeLoad = false;
                    $previewLoading.addClass('is-hidden').hide();
                    setPreviewStatus('synced', 'Live preview ready');
                }
            }, 25000);
        });

        $(document).on('click', '#wpt-open-preview-btn, #wpt-top-preview-btn', function(e) {
            e.preventDefault();
            openLivePreview(false);
        });

        $(document).on('click', '#wpt-lp-refresh-btn', function(e) {
            e.preventDefault();
            openLivePreview(true);
        });

        $(document).on('click', '.wpt-lp-device-btn', function(e) {
            e.preventDefault();
            var device = $(this).attr('data-device') || 'desktop';
            $('.wpt-lp-device-btn').removeClass('active');
            $(this).addClass('active');
            $previewViewport.removeClass('is-desktop is-tablet is-mobile').addClass('is-' + device);
        });

        $(document).on('click', '#wpt-lp-close-btn', function(e) {
            e.preventDefault();
            closeLivePreviewModal();
        });

        $previewBackdrop.on('click', function(e) {
            if (e.target === this) {
                closeLivePreviewModal();
            }
        });

        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && $previewBackdrop.hasClass('is-open')) {
                closeLivePreviewModal();
            }
        });
    });

    // Expose to global for debugging
    window.WPT_ADMIN_CONTROL = WPT_ADMIN_CONTROL;


})(jQuery);

/**
 * Fazle did it in pro, which was wrong decision.
 * I Saiful Islam transferred it to free version.
 * 
 * 
 * Collapsible design tab
 * @author Fazle Bari 
 * @since 8.1.9.1
 */

var coll = document.getElementsByClassName("wpt-design-expand");
var i;

for (i = 0; i < coll.length; i++) {
  coll[i].addEventListener("click", function() {
    var content = this.nextElementSibling;


    if (content.style.display === "none") {
        content.style.display = "block";
      } else {
        content.style.display = "none";
      }
  

  });
}