/**
 * Instructor Dashboard & Portal Scripts (Independent & Self-Contained)
 */
(function ($) {
    'use strict';

    // Safe fallback for $.notify if not natively provided by a plugin
    if (typeof $.notify === 'undefined') {
        $.notify = function (content, options) {
            const message = typeof content === 'string' ? content : (content && content.message ? content.message : '');
            const type = (options && options.type) ? options.type : 'info';

            if (typeof Swal !== 'undefined') {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
                Toast.fire({
                    icon: type === 'danger' ? 'error' : (type === 'success' ? 'success' : 'info'),
                    title: message
                });
            } else {
                console.log(`[Notification ${type}]: ${message}`);
            }
        };
    }

    $(document).ready(function () {
        const $sidebar = $('#instructorSidebar, .eduex-sidebar');
        const $layout = $('#instructorAppLayout, .instructor-app-layout');
        const $backdrop = $('#eduexInstructorSidebarBackdrop, .eduex-sidebar-backdrop');

        // 1. Restore collapse state on layout
        if (localStorage.getItem('eduex_instructor_sidebar_collapsed') === '1') {
            $('html, body, .instructor-app-layout').addClass('sidebar-collapsed');
        }

        // 2. Initialize WOW animations if present
        if (typeof WOW !== 'undefined') {
            new WOW().init();
        }

        // 3. Initialize Nice Select on all standard single selects across instructor dashboard
        if ($.fn.niceSelect) {
            window.initInstructorNiceSelects = function (context) {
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

            initInstructorNiceSelects();

            // Elevation handler for open dropdowns so they don't get clipped by cards or siblings
            $(document).on('click', '.nice-select', function () {
                $('.card, .builder-card, .form-group, .input-group').removeClass('dropdown-elevated');
                if ($(this).hasClass('open')) {
                    $(this).closest('.card, .builder-card, .form-group, .input-group').addClass('dropdown-elevated');
                }
            });

            $(document).on('click', function (e) {
                if (!$(e.target).closest('.nice-select').length) {
                    $('.card, .builder-card, .form-group, .input-group').removeClass('dropdown-elevated');
                }
            });
        }

        // 4. Initialize Magnific Popup if present
        if ($.fn.magnificPopup) {
            $('.popup-video, .video-popup').magnificPopup({
                type: 'iframe',
                mainClass: 'mfp-fade',
                removalDelay: 160,
                preloader: false,
                fixedContentPos: false
            });

            $('.popup-image, .img-popup').magnificPopup({
                type: 'image',
                gallery: {
                    enabled: true
                }
            });
        }

        // 5. Floating Tooltip for collapsed sidebar
        let $tooltip = $('#instructorSidebarTooltip');
        if (!$tooltip.length) {
            $tooltip = $('<div id="instructorSidebarTooltip" class="eduex-sidebar-floating-tooltip"></div>').appendTo('body');
        }

        $(document).on('mouseenter', 'html.sidebar-collapsed .eduex-menu-link, body.sidebar-collapsed .eduex-menu-link, .instructor-app-layout.sidebar-collapsed .eduex-menu-link', function () {
            const title = $(this).attr('data-title') || $(this).find('.eduex-item-text').text().trim();
            if (!title) return;

            const rect = this.getBoundingClientRect();
            $tooltip.text(title).css({
                top: Math.round(rect.top + (rect.height / 2) - 14) + 'px',
                left: Math.round(rect.right + 12) + 'px'
            }).addClass('show');
        });

        $(document).on('mouseleave', 'html.sidebar-collapsed .eduex-menu-link, body.sidebar-collapsed .eduex-menu-link, .instructor-app-layout.sidebar-collapsed .eduex-menu-link', function () {
            $tooltip.removeClass('show');
        });

        $(window).on('scroll', function () {
            $tooltip.removeClass('show');
        });

        // 6. Desktop Sidebar Minimize / Expand Toggle
        $(document).on('click', '#instructorSidebarCollapseBtn, #sidebarCollapseBtn', function (e) {
            e.preventDefault();
            e.stopPropagation();
            $tooltip.removeClass('show');

            const isCurrentlyCollapsed = $('html').hasClass('sidebar-collapsed') || $layout.hasClass('sidebar-collapsed');

            if (isCurrentlyCollapsed) {
                $('html, body, .instructor-app-layout').removeClass('sidebar-collapsed');
                localStorage.setItem('eduex_instructor_sidebar_collapsed', '0');
            } else {
                $('html, body, .instructor-app-layout').addClass('sidebar-collapsed');
                localStorage.setItem('eduex_instructor_sidebar_collapsed', '1');
            }
        });

        // 6b. Sidebar Submenu Dropdown Toggle
        $(document).on('click', '.eduex-menu-item.has-dropdown > .eduex-menu-link', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const $item = $(this).closest('.eduex-menu-item');
            $item.toggleClass('open');
            $item.find('.eduex-submenu').slideToggle(200);
        });

        // 7. Mobile Sidebar Open / Close
        $(document).on('click', '#instructorSidebarMobileToggle', function (e) {
            e.preventDefault();
            e.stopPropagation();
            $sidebar.addClass('menu-open');
            $backdrop.addClass('show');
            $('body').addClass('overflow-hidden');
        });

        $(document).on('click', '#instructorSidebarMobileClose, #eduexInstructorSidebarBackdrop', function (e) {
            e.preventDefault();
            $sidebar.removeClass('menu-open');
            $backdrop.removeClass('show');
            $('body').removeClass('overflow-hidden');
        });

        // 8. Notification dropdown toggle
        $(document).on('click', '#customNotifToggle', function (e) {
            e.preventDefault();
            e.stopPropagation();
            $('.eduex-profile-menu').removeClass('show');
            $('#customNotifMenu').toggleClass('show');
        });

        // 9. User profile avatar dropdown toggle
        $(document).on('click', '#eduexUserBtn', function (e) {
            e.preventDefault();
            e.stopPropagation();
            $('#customNotifMenu').removeClass('show');
            const $menu = $(this).closest('.eduex-user-dropdown').find('.eduex-profile-menu');
            $menu.toggleClass('show');
        });

        // 10. Close dropdowns on outside click
        $(document).on('click', function (e) {
            if (!$(e.target).closest('#customNotifToggle, #customNotifMenu').length) {
                $('#customNotifMenu').removeClass('show');
            }
            if (!$(e.target).closest('#eduexUserBtn, .eduex-profile-menu').length) {
                $('.eduex-profile-menu').removeClass('show');
            }
        });

        $(document).on('click', '#customNotifMenu, .eduex-profile-menu', function (e) {
            e.stopPropagation();
        });

        // 11. Notification dropdown tab switching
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

        // 12. File Upload Dropzone / Custom Preview Initializer
        $(document).on('change', '.instructor-file-upload input[type="file"], input.custom-file-input', function (e) {
            const file = e.target.files[0];
            const $wrapper = $(this).closest('.instructor-file-upload');
            const $label = $wrapper.find('.instructor-file-upload-text');
            const $preview = $wrapper.find('.instructor-file-preview');

            if (file) {
                if ($label.length) {
                    $label.text(file.name);
                }
                if (file.type.startsWith('image/') && $preview.length) {
                    const reader = new FileReader();
                    reader.onload = function (event) {
                        $preview.html(`<img src="${event.target.result}" alt="Preview" style="max-height: 120px; border-radius: 8px; margin-top: 10px; border: 1px solid #e2e8f0;">`).show();
                    };
                    reader.readAsDataURL(file);
                }
            }
        });

        // 13. Character Counter Initializer
        $(document).on('input keyup', 'textarea, input[data-max-length]', function () {
            const $counter = $(this).closest('.instructor-form-clt, .form-group').find('.instructor-char-counter');
            if ($counter.length) {
                const maxLength = parseInt($counter.data('max-length') || $(this).data('max-length') || 500, 10);
                const currentLength = $(this).val().length;
                $counter.text(`${currentLength} / ${maxLength}`);
                if (currentLength > maxLength) {
                    $counter.addClass('text-danger');
                } else {
                    $counter.removeClass('text-danger');
                }
            }
        });

        // 14. Password Visibility Toggler
        $(document).on('click', '.toggle-password, .toggle-password-confirm, .password-toggle', function () {
            const $input = $(this).siblings('input[type="password"], input[type="text"]');
            if (!$input.length) return;
            const isPassword = $input.attr('type') === 'password';
            $input.attr('type', isPassword ? 'text' : 'password');
            const $icon = $(this).find('i');
            if ($icon.length) {
                if (isPassword) {
                    $icon.removeClass('fa-eye hgi-view').addClass('fa-eye-slash hgi-view-off-slash');
                } else {
                    $icon.removeClass('fa-eye-slash hgi-view-off-slash').addClass('fa-eye hgi-view');
                }
            }
        });

        // 15. Form Submission Loading State Helper
        $(document).on('submit', 'form.instructor-form, form.ajax-form', function () {
            const $submitBtn = $(this).find('button[type="submit"]:not(.no-loading)');
            if ($submitBtn.length && !$submitBtn.prop('disabled')) {
                $submitBtn.data('original-html', $submitBtn.html());
                $submitBtn.prop('disabled', true);
                $submitBtn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Submitting...');
            }
        });

        // 16. Auto-check unread chat message counts
        function checkUnreadMessages() {
            if ($('.instructor-chat-badge').length) {
                $.ajax({
                    url: '/instructor/messages/unread-count',
                    type: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (res) {
                        if (res && typeof res.count !== 'undefined') {
                            const count = parseInt(res.count, 10);
                            const $badge = $('.instructor-chat-badge');
                            if (count > 0) {
                                $badge.text(count > 99 ? '99+' : count).show();
                            } else {
                                $badge.hide();
                            }
                        }
                    },
                    error: function () {}
                });
            }
        }

        // Run once on load
        checkUnreadMessages();

        // 17. Close mobile sidebar on resize
        $(window).on('resize', function () {
            if ($(window).width() > 991) {
                $sidebar.removeClass('menu-open');
                $backdrop.removeClass('show');
                $('body').removeClass('overflow-hidden');
            }
        });
    });

})(jQuery);
