/**
 * Student Dashboard & Portal Scripts
 */
(function ($) {
    'use strict';

    $(document).ready(function () {
        const $sidebar = $('#eduexSidebar, #studentSidebarNav');
        const $layout = $('#studentAppLayout, .student-app-layout');
        const $backdrop = $('#eduexSidebarBackdrop');

        // Restore collapse state on layout
        if (localStorage.getItem('eduex_sidebar_collapsed') === '1') {
            $('html, body, .student-app-layout').addClass('sidebar-collapsed');
        }

        // Floating Tooltip for collapsed sidebar
        let $tooltip = $('#eduexSidebarTooltip');
        if (!$tooltip.length) {
            $tooltip = $('<div id="eduexSidebarTooltip" class="eduex-sidebar-floating-tooltip"></div>').appendTo('body');
        }

        $(document).on('mouseenter', 'html.sidebar-collapsed .eduex-menu-link, body.sidebar-collapsed .eduex-menu-link, .student-app-layout.sidebar-collapsed .eduex-menu-link', function () {
            const title = $(this).attr('data-title') || $(this).find('.eduex-item-text').text().trim();
            if (!title) return;

            const rect = this.getBoundingClientRect();
            $tooltip.text(title).css({
                top: Math.round(rect.top + (rect.height / 2) - 14) + 'px',
                left: Math.round(rect.right + 12) + 'px'
            }).addClass('show');
        });

        $(document).on('mouseleave', 'html.sidebar-collapsed .eduex-menu-link, body.sidebar-collapsed .eduex-menu-link, .student-app-layout.sidebar-collapsed .eduex-menu-link', function () {
            $tooltip.removeClass('show');
        });

        $(window).on('scroll', function () {
            $tooltip.removeClass('show');
        });

        // 1. Desktop Sidebar Minimize / Expand Toggle
        $(document).on('click', '#sidebarCollapseBtn', function (e) {
            e.preventDefault();
            e.stopPropagation();
            $tooltip.removeClass('show');
            
            const isCurrentlyCollapsed = $('html').hasClass('sidebar-collapsed') || $layout.hasClass('sidebar-collapsed');
            
            if (isCurrentlyCollapsed) {
                $('html, body, .student-app-layout').removeClass('sidebar-collapsed');
                localStorage.setItem('eduex_sidebar_collapsed', '0');
            } else {
                $('html, body, .student-app-layout').addClass('sidebar-collapsed');
                localStorage.setItem('eduex_sidebar_collapsed', '1');
            }
        });

        // 2. Mobile Sidebar Open / Close
        $(document).on('click', '#studentSidebarMobileToggle', function (e) {
            e.preventDefault();
            e.stopPropagation();
            $sidebar.addClass('menu-open');
            $backdrop.addClass('show');
            $('body').addClass('overflow-hidden');
        });

        $(document).on('click', '#studentSidebarMobileClose, #eduexSidebarBackdrop', function (e) {
            e.preventDefault();
            $sidebar.removeClass('menu-open');
            $backdrop.removeClass('show');
            $('body').removeClass('overflow-hidden');
        });

        // 3. Notification dropdown toggle
        $(document).on('click', '#customNotifToggle', function (e) {
            e.preventDefault();
            e.stopPropagation();
            $('.eduex-profile-menu').removeClass('show');
            $('#customNotifMenu').toggleClass('show');
        });

        // 4. User profile avatar dropdown toggle
        $(document).on('click', '#eduexUserBtn', function (e) {
            e.preventDefault();
            e.stopPropagation();
            $('#customNotifMenu').removeClass('show');
            const $menu = $(this).closest('.eduex-user-dropdown').find('.eduex-profile-menu');
            $menu.toggleClass('show');
        });

        // 5. Close dropdowns on outside click
        $(document).on('click', function (e) {
            if (!$(e.target).closest('#customNotifToggle, #customNotifMenu').length) {
                $('#customNotifMenu').removeClass('show');
            }
            if (!$(e.target).closest('#eduexUserBtn, .eduex-profile-menu').length) {
                $('.eduex-profile-menu').removeClass('show');
            }
        });

        // 6. Prevent dropdown menu clicks from bubbling up to document
        $(document).on('click', '#customNotifMenu, .eduex-profile-menu', function (e) {
            e.stopPropagation();
        });

        // 7. Notification dropdown tab switching
        $(document).on('click', '.notif-tab-item', function (e) {
            e.preventDefault();
            const filter = $(this).data('filter');
            const $container = $(this).closest('.notif-dropdown-window, .eduex-assignments-container');
            
            $container.find('.notif-tab-item').removeClass('active');
            $(this).addClass('active');

            if (filter === 'unread') {
                $container.find('.notif-read-item').hide();
                $container.find('.notif-unread-item').show();
            } else {
                $container.find('.notif-row-item').show();
            }
        });

        // 8. Close mobile sidebar on window resize
        $(window).on('resize', function () {
            if ($(window).width() > 991) {
                $sidebar.removeClass('menu-open');
                $backdrop.removeClass('show');
                $('body').removeClass('overflow-hidden');
            }
        });

        // 9. Initialize Nice Select on all standard single dropdowns across student dashboard
        if ($.fn.niceSelect) {
            window.initStudentNiceSelects = function (context) {
                const $scope = context ? $(context) : $(document);
                $scope.find('select:not([multiple]):not(.no-nice-select):not(.format-select):not(.ql-header)').each(function () {
                    const $el = $(this);
                    if (!$el.next('.nice-select').length) {
                        $el.niceSelect();
                    } else {
                        $el.niceSelect('update');
                    }
                });
            };

            initStudentNiceSelects();

            // Elevation handler for open dropdowns so they don't get clipped by cards or siblings
            $(document).on('click', '.nice-select', function () {
                $('.card, .form-group, .input-group, .eduex-filter-card').removeClass('dropdown-elevated');
                if ($(this).hasClass('open')) {
                    $(this).closest('.card, .form-group, .input-group, .eduex-filter-card').addClass('dropdown-elevated');
                }
            });

            $(document).on('click', function (e) {
                if (!$(e.target).closest('.nice-select').length) {
                    $('.card, .form-group, .input-group, .eduex-filter-card').removeClass('dropdown-elevated');
                }
            });
        }
    });

})(jQuery);

