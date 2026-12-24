@php
    $primaryColor = branding_settings('primary_color', '#635bff');
    $secondaryColor = branding_settings('secondary_color', '#f59e0b');

    // Convert hex to rgb
    $hexToRgb = function($hex, $default = [99, 91, 255]) {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        if (strlen($hex) === 6) {
            return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
        }
        return $default;
    };

    $rgbPrimary = implode(', ', $hexToRgb($primaryColor, [99, 91, 255]));
    $rgbSecondary = implode(', ', $hexToRgb($secondaryColor, [245, 158, 11]));
@endphp
<style>
    :root {
        --white: #ffffff;
        --white-rgb: 255, 255, 255;
        --black: #000000;
        --theme: {{ $primaryColor }};
        --theme-2: {{ $secondaryColor }};
        --theme-color: {{ $primaryColor }};
        --primary-color: {{ $primaryColor }};
        --secondary-color: {{ $secondaryColor }};
        --v2-primary: {{ $primaryColor }};
        --v2-secondary: {{ $secondaryColor }};
        --eduex-primary: {{ $primaryColor }};
        --eduex-primary-hover: {{ $primaryColor }};
        --eduex-primary-light: rgba({{ $rgbPrimary }}, 0.08);
        --eduex-primary-border: rgba({{ $rgbPrimary }}, 0.18);
        --eduex-primary-rgb: {{ $rgbPrimary }};
        --eduex-secondary: {{ $secondaryColor }};
        --eduex-secondary-light: rgba({{ $rgbSecondary }}, 0.1);
        --eduex-secondary-border: rgba({{ $rgbSecondary }}, 0.2);
        --eduex-secondary-rgb: {{ $rgbSecondary }};
        --bs-primary: {{ $primaryColor }};
        --bs-primary-rgb: {{ $rgbPrimary }};

        /* ── Mentora Theme Variables ── */
        --mentora-primary: {{ $primaryColor }};
        --mentora-primary-hover: {{ $primaryColor }};
        --mentora-primary-rgb: {{ $rgbPrimary }};
        --mentora-primary-light: rgba({{ $rgbPrimary }}, 0.08);
        --mentora-yellow: {{ $secondaryColor }};
        --mentora-yellow-hover: {{ $secondaryColor }};
        --mentora-yellow-soft: rgba({{ $rgbSecondary }}, 0.12);
        --mentora-yellow-rgb: {{ $rgbSecondary }};
        --mentora-royal-blue: {{ $primaryColor }};
        --mentora-royal-gradient: linear-gradient(135deg, {{ $primaryColor }} 0%, #4338ca 100%);
    }

    /* ── Global Theme Overrides ────────────────────────────────────── */
    .bg-primary { background-color: {{ $primaryColor }} !important; }
    .text-primary, .text-primary-all *, .text-primary-all *:before, .text-primary-all *:after { color: {{ $primaryColor }} !important; }
    .btn-primary { background-color: {{ $primaryColor }} !important; border-color: {{ $primaryColor }} !important; color: #ffffff !important; }
    .btn-primary:hover, .btn-primary:focus, .btn-primary:active { background-color: {{ $primaryColor }} !important; border-color: {{ $primaryColor }} !important; filter: brightness(0.9); }
    .btn-outline-primary { color: {{ $primaryColor }} !important; border-color: {{ $primaryColor }} !important; }
    .btn-outline-primary:hover { background-color: {{ $primaryColor }} !important; border-color: {{ $primaryColor }} !important; color: #ffffff !important; }
    
    .nav-pills .nav-item .nav-link.active { background-color: {{ $primaryColor }} !important; }
    .page-item.active .page-link { background-color: {{ $primaryColor }} !important; border-color: {{ $primaryColor }} !important; color: #ffffff !important; }

    /* ── Dashboard Sidebar & Brand ──────────────────────────────────── */
    .eduex-brand-icon {
        background: {{ $primaryColor }} !important;
        box-shadow: 0 4px 12px rgba({{ $rgbPrimary }}, 0.28) !important;
    }
    .eduex-sidebar-edge-toggle {
        background: {{ $primaryColor }} !important;
        box-shadow: 0 2px 8px rgba({{ $rgbPrimary }}, 0.4) !important;
    }
    .eduex-sidebar-edge-toggle:hover {
        background: {{ $primaryColor }} !important;
        filter: brightness(0.9);
    }
    .eduex-menu-link.active {
        background: rgba({{ $rgbPrimary }}, 0.1) !important;
        color: {{ $primaryColor }} !important;
    }
    .eduex-menu-link.active .eduex-item-icon,
    .eduex-menu-link:hover .eduex-item-icon,
    .eduex-item-arrow {
        color: {{ $primaryColor }} !important;
    }
    .eduex-menu-link:hover {
        color: {{ $primaryColor }} !important;
        background: rgba({{ $rgbPrimary }}, 0.05) !important;
    }

    /* ── Dashboard Buttons, Tabs & Badges ───────────────────────────── */
    .eduex-filter-btn {
        background: {{ $primaryColor }} !important;
        border-color: {{ $primaryColor }} !important;
        color: #ffffff !important;
    }
    .eduex-filter-btn:hover {
        background: {{ $primaryColor }} !important;
        border-color: {{ $primaryColor }} !important;
        filter: brightness(0.92);
    }
    .eduex-btn-view-ticket {
        color: {{ $primaryColor }} !important;
        border-color: {{ $primaryColor }} !important;
    }
    .eduex-btn-view-ticket:hover {
        background: {{ $primaryColor }} !important;
        border-color: {{ $primaryColor }} !important;
        color: #ffffff !important;
    }
    .eduex-tab-btn.active,
    .eduex-nav-tab.active,
    .forum-pill-btn.active {
        background: {{ $primaryColor }} !important;
        border-color: {{ $primaryColor }} !important;
        color: #ffffff !important;
    }
    .forum-pill-btn.active i {
        color: #ffffff !important;
    }
    .forum-btn-like.liked {
        background: rgba({{ $rgbPrimary }}, 0.1) !important;
        border-color: rgba({{ $rgbPrimary }}, 0.3) !important;
        color: {{ $primaryColor }} !important;
    }
    .forum-btn-like.liked i {
        color: {{ $primaryColor }} !important;
    }
    .eduex-subscription-badge {
        background: rgba({{ $rgbPrimary }}, 0.12) !important;
        color: {{ $primaryColor }} !important;
    }
    .eduex-switch-toggle input:checked + .eduex-switch-slider {
        background-color: {{ $primaryColor }} !important;
    }
    .notif-dropdown-footer a {
        color: {{ $primaryColor }} !important;
    }
    .notif-tab-item.active {
        color: {{ $primaryColor }} !important;
        border-bottom-color: {{ $primaryColor }} !important;
    }
    .eduex-custom-radio input[type="radio"]:checked + label::before {
        background-color: {{ $primaryColor }} !important;
        border-color: {{ $primaryColor }} !important;
    }
    .eduex-custom-checkbox input[type="checkbox"]:checked + label::before {
        background-color: {{ $primaryColor }} !important;
        border-color: {{ $primaryColor }} !important;
    }

    /* ── Secondary Accent Overrides ─────────────────────────────────── */
    .bg-secondary-accent { background-color: {{ $secondaryColor }} !important; }
    .text-secondary-accent { color: {{ $secondaryColor }} !important; }
    .border-secondary-accent { border-color: {{ $secondaryColor }} !important; }
    .eduex-badge-secondary {
        background: rgba({{ $rgbSecondary }}, 0.15) !important;
        color: {{ $secondaryColor }} !important;
    }
</style>
