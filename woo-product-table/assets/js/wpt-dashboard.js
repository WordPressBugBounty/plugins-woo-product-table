/**
 * Woo Product Table - Modern Dashboard Interactivity & Seamless SPA Navigation
 * Features:
 *  - Instant Non-Reloading Sub-Navigation (Dashboard, All Tables, Templates, Addons)
 *  - Browser History PushState & Popstate Back/Forward Sync
 *  - Seamless Status Filters, Search, and Pagination via AJAX
 *  - 1-Click Clipboard Shortcode Copy
 *  - Dismissible Onboarding Guide
 *  - Template Library Category Filtering
 *
 * @package WOO_PRODUCT_TABLE
 */
(function ($) {
  'use strict';

  $(document).ready(function () {
    var isSwitchingTab = false;
    var currentTabXhr = null;
    var currentFilterXhr = null;

    /**
     * Helper: Determine active tab identifier from element or URL.
     *
     * @param {string} url
     * @param {jQuery} [$el]
     * @return {string|null}
     */
    function getTabKey(url, $el) {
      if ($el && $el.attr('data-tab')) {
        return $el.attr('data-tab');
      }
      if (!url) return null;
      if (url.indexOf('page=wpt-dashboard') !== -1) return 'dashboard';
      if (url.indexOf('page=wpt-templates') !== -1) return 'templates';
      if (url.indexOf('page=wpt-ecosystem') !== -1) return 'ecosystem';
      if (
        url.indexOf('post_type=wpt_product_table') !== -1 &&
        url.indexOf('page=') === -1 &&
        url.indexOf('post-new.php') === -1 &&
        url.indexOf('action=') === -1
      ) {
        return 'all-tables';
      }
      return null;
    }

    /**
     * Helper: Get current active tab key from DOM.
     *
     * @return {string}
     */
    function getCurrentActiveTab() {
      var $activeLink = $('.wpt-subnav-link.active');
      if ($activeLink.length) {
        var key = getTabKey($activeLink.attr('href'), $activeLink);
        if (key) return key;
      }
      return getTabKey(window.location.href);
    }

    /**
     * Helper: Sync WordPress Left Sidebar Admin Menu highlight.
     *
     * @param {string} menuSlug
     */
    function updateAdminMenuHighlight(menuSlug) {
      if (!menuSlug) return;
      var $menu = $('#adminmenu');
      if (!$menu.length) return;

      var $wptMenu = $menu.find(
        'li.wp-has-submenu.wp-menu-open, li.toplevel_page_edit-post_type-wpt_product_table, li.menu-top.menu-icon-wpt_product_table'
      );
      if ($wptMenu.length) {
        $wptMenu.find('.wp-submenu li').removeClass('current');
        $wptMenu.find('.wp-submenu a').removeClass('current');
        var $match = $wptMenu.find('.wp-submenu a[href*="' + menuSlug + '"]');
        if ($match.length) {
          $match.addClass('current');
          $match.closest('li').addClass('current');
        }
      }
    }

    /**
     * Sticky Header dynamic shadow on scroll.
     */
    var onScrollSticky = function () {
      var $stickyWrap = $('.wpt-sticky-header-wrap');
      if ($stickyWrap.length) {
        if ($(window).scrollTop() > 10) {
          $stickyWrap.addClass('wpt-is-sticky');
        } else {
          $stickyWrap.removeClass('wpt-is-sticky');
        }
      }
    };
    $(window).on('scroll', onScrollSticky);
    onScrollSticky();

    // =========================================================================
    // 1. One-Click Copy Shortcode to Clipboard
    // =========================================================================
    $(document).on('click', '.wpt-copy-btn', function (e) {
      e.preventDefault();
      var $btn = $(this);
      var $shortcodeWrap = $btn.closest('.wpt-shortcode-field');
      var shortcodeText = $shortcodeWrap.find('.wpt-shortcode-text').text().trim();

      if (!shortcodeText) return;

      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(shortcodeText).then(onCopySuccess).catch(fallbackCopy);
      } else {
        fallbackCopy();
      }

      function fallbackCopy() {
        var $temp = $('<textarea>');
        $('body').append($temp);
        $temp.val(shortcodeText).select();
        try {
          document.execCommand('copy');
          onCopySuccess();
        } catch (err) {
          console.error('Unable to copy', err);
        }
        $temp.remove();
      }

      function onCopySuccess() {
        var originalHtml = $btn.data('original-html') || $btn.html();
        if (!$btn.data('original-html')) {
          $btn.data('original-html', originalHtml);
        }

        $btn.addClass('copied').html('✓ Copied!');

        setTimeout(function () {
          $btn.removeClass('copied').html($btn.data('original-html'));
        }, 2000);
      }
    });

    // =========================================================================
    // 2. Dismissible Onboarding Guide with LocalStorage
    // =========================================================================
    var isDismissed = localStorage.getItem('wpt_onboarding_dismissed');
    if (isDismissed === 'yes') {
      $('.wpt-onboarding-card').hide();
    }

    $(document).on('click', '.wpt-dismiss-btn', function () {
      $('.wpt-onboarding-card').slideUp(200);
      localStorage.setItem('wpt_onboarding_dismissed', 'yes');
    });

    // =========================================================================
    // 4. Template Library Category Filter
    // =========================================================================
    $(document).on('click', '.wpt-filter-chip[data-filter]', function (e) {
      e.preventDefault();
      var $btn = $(this);
      var category = $btn.data('filter');

      $('.wpt-filter-chip[data-filter]').removeClass('active');
      $btn.addClass('active');

      if (category === 'all') {
        $('.wpt-template-card-wrap').fadeIn(150);
      } else {
        $('.wpt-template-card-wrap').each(function () {
          var itemCat = $(this).data('category');
          if (itemCat === category) {
            $(this).fadeIn(150);
          } else {
            $(this).fadeOut(150);
          }
        });
      }
    });

    // =========================================================================
    // 5. Seamless AJAX Sub-Navigation Tab Switching (SPA Feel)
    // =========================================================================
    function switchSubnavTab(tabKey, targetUrl, pushHistory) {
      if (typeof wpt_dashboard_obj === 'undefined') {
        window.location.href = targetUrl;
        return;
      }

      var validTabs = ['dashboard', 'all-tables', 'templates', 'ecosystem'];
      if (validTabs.indexOf(tabKey) === -1) {
        window.location.href = targetUrl;
        return;
      }

      var $wrap = $('.wpt-dashboard-wrap');
      if (!$wrap.length) {
        window.location.href = targetUrl;
        return;
      }

      if (currentTabXhr && currentTabXhr.readyState !== 4) {
        currentTabXhr.abort();
      }

      isSwitchingTab = true;

      // Immediate visual feedback: activate clicked subnav link
      $('.wpt-subnav-link').removeClass('active');
      $('.wpt-subnav-link[data-tab="' + tabKey + '"]').addClass('active');

      // Visual loading state
      $wrap.addClass('wpt-tab-loading');

      currentTabXhr = $.ajax({
        url: wpt_dashboard_obj.ajax_url,
        type: 'POST',
        data: {
          action: 'wpt_switch_subnav_tab',
          security: wpt_dashboard_obj.nonce,
          tab: tabKey,
          target_url: targetUrl || ''
        },
        success: function (res) {
          if (res.success && res.data && res.data.html) {
            var $newWrap = $(res.data.html);
            if ($newWrap.length) {
              $wrap.replaceWith($newWrap);
              $newWrap.find('.wpt-dashboard-container').addClass('wpt-fade-in');

              // Update URL & Browser History
              if (pushHistory !== false && window.history && window.history.pushState) {
                window.history.pushState({ tab: tabKey, url: res.data.url }, res.data.title || '', res.data.url);
              }

              // Update Title
              if (res.data.title) {
                document.title = res.data.title;
              }

              // Update WordPress Left Sidebar Admin Menu highlight
              updateAdminMenuHighlight(res.data.menu_slug);

              // Smoothly scroll back up if user scrolled far down
              if ($(window).scrollTop() > 100) {
                $('html, body').animate({ scrollTop: 0 }, 120);
              }

              // Re-check sticky header
              onScrollSticky();
            } else {
              window.location.href = targetUrl;
            }
          } else {
            window.location.href = targetUrl;
          }
        },
        error: function (xhr, status) {
          if (status !== 'abort') {
            console.error('AJAX tab switch failed, falling back to standard load.');
            window.location.href = targetUrl;
          }
        },
        complete: function () {
          isSwitchingTab = false;
          currentTabXhr = null;
          $('.wpt-dashboard-wrap').removeClass('wpt-tab-loading');
        }
      });
    }

    // Intercept Sub-Navigation Bar Links
    $(document).on('click', '.wpt-subnav-link', function (e) {
      var $wrap = $('.wpt-dashboard-wrap');
      if (!$wrap.length) {
        return; // Allow native navigation when not in ajax dashboard environment
      }

      var $link = $(this);
      var href = $link.attr('href');
      var tabKey = getTabKey(href, $link);

      var allowedTabs = ['dashboard', 'all-tables', 'templates', 'ecosystem'];
      if (tabKey && allowedTabs.indexOf(tabKey) !== -1) {
        e.preventDefault();
        var currentTab = getCurrentActiveTab();
        if (currentTab === tabKey && !isSwitchingTab) {
          return;
        }
        switchSubnavTab(tabKey, href, true);
      }
    });

    // Intercept Internal In-Page Tab Navigation Buttons (Explore Presets, Back to Dashboard, View All)
    $(document).on('click', 'a[data-tab], .wpt-top-header-right a, .wpt-hero-actions a, .wpt-panel-actions a', function (e) {
      var $wrap = $('.wpt-dashboard-wrap');
      if (!$wrap.length) {
        return;
      }

      var $link = $(this);
      var href = $link.attr('href');

      if (!href || href === '#' || href.indexOf('post-new.php') !== -1 || href.indexOf('admin-post.php') !== -1) {
        return;
      }

      var tabKey = getTabKey(href, $link);
      var allowedTabs = ['dashboard', 'all-tables', 'templates', 'ecosystem'];
      if (tabKey && allowedTabs.indexOf(tabKey) !== -1) {
        e.preventDefault();
        var currentTab = getCurrentActiveTab();
        if (currentTab === tabKey && !isSwitchingTab) {
          return;
        }
        switchSubnavTab(tabKey, href, true);
      }
    });

    // =========================================================================
    // 5. Seamless AJAX Status Filter, Pagination, and Search on All Tables
    // =========================================================================
    $(document).on('click', '.wpt-status-filters .wpt-filter-chip', function (e) {
      e.preventDefault();
      var $chip = $(this);
      var status = $chip.data('status') || 'all';
      var searchQuery = $('.wpt-table-search-input').val() || '';

      $('.wpt-status-filters .wpt-filter-chip').removeClass('active');
      $chip.addClass('active');

      loadTablesAjax(status, 1, searchQuery, true);
    });

    $(document).on('click', '#wpt-tables-container .wpt-pagination-links a.page-numbers', function (e) {
      e.preventDefault();
      var href = $(this).attr('href');
      var pagedMatch = href ? href.match(/[?&]paged=(\d+)/) : null;
      var paged = pagedMatch ? parseInt(pagedMatch[1], 10) : 1;
      var activeStatus = $('.wpt-status-filters .wpt-filter-chip.active').data('status') || 'all';
      var searchQuery = $('.wpt-table-search-input').val() || '';

      loadTablesAjax(activeStatus, paged, searchQuery, true);
    });

    $(document).on('submit', '.wpt-search-form', function (e) {
      e.preventDefault();
      var searchQuery = $('.wpt-table-search-input').val() || '';
      var activeStatus = $('.wpt-status-filters .wpt-filter-chip.active').data('status') || 'all';
      loadTablesAjax(activeStatus, 1, searchQuery, true);
    });

    function loadTablesAjax(status, paged, search, pushHistory) {
      if (typeof wpt_dashboard_obj === 'undefined') return;

      var $container = $('#wpt-tables-container');
      if (!$container.length) return;

      if (currentFilterXhr && currentFilterXhr.readyState !== 4) {
        currentFilterXhr.abort();
      }

      $container.addClass('wpt-ajax-loading');

      currentFilterXhr = $.ajax({
        url: wpt_dashboard_obj.ajax_url,
        type: 'POST',
        data: {
          action: 'wpt_filter_tables',
          security: wpt_dashboard_obj.nonce,
          post_status: status,
          paged: paged || 1,
          s: search || ''
        },
        success: function (res) {
          if (res.success && res.data) {
            $container.html(res.data.html);
            if (res.data.total_text) {
              $('.wpt-panel-count').text(res.data.total_text);
            }
            if (pushHistory !== false && res.data.url && window.history && window.history.pushState) {
              window.history.pushState({ tab: 'all-tables', url: res.data.url }, '', res.data.url);
            }
          }
        },
        error: function (xhr, status, error) {
          if (status !== 'abort') {
            console.error('AJAX table filter failed:', status, error, xhr.responseText);
          }
        },
        complete: function () {
          $container.removeClass('wpt-ajax-loading');
          currentFilterXhr = null;
        }
      });
    }

    // =========================================================================
    // 7. Unified Browser Back/Forward Navigation (Popstate)
    // =========================================================================
    window.addEventListener('popstate', function () {
      var $wrap = $('.wpt-dashboard-wrap');
      if (!$wrap.length) {
        return;
      }

      var targetUrl = window.location.href;
      var targetTab = getTabKey(targetUrl);
      var currentTab = getCurrentActiveTab();

      var allowedTabs = ['dashboard', 'all-tables', 'templates', 'ecosystem'];

      // If user went back/forward to a different tab, switch tabs smoothly
      if (targetTab && allowedTabs.indexOf(targetTab) !== -1 && targetTab !== currentTab) {
        switchSubnavTab(targetTab, targetUrl, false);
      } else if (targetTab === 'all-tables' && $('#wpt-tables-container').length) {
        // If still on all-tables, restore filter status / pagination
        var params = new URLSearchParams(window.location.search);
        var status = params.get('post_status') || 'all';
        var paged = parseInt(params.get('paged'), 10) || 1;
        var search = params.get('s') || '';

        $('.wpt-status-filters .wpt-filter-chip').removeClass('active');
        var $activeChip = $('.wpt-status-filters .wpt-filter-chip[data-status="' + status + '"]');
        if ($activeChip.length) {
          $activeChip.addClass('active');
        } else {
          $('.wpt-status-filters .wpt-filter-chip[data-status="all"]').addClass('active');
        }

        loadTablesAjax(status, paged, search, false);
      }
    });
  });
})(jQuery);
