@php
    $fontFamily = config('theme.font_family', 'Poppins');
    $fontFallback = config('theme.font_fallback', 'sans-serif');
    $googleFontQuery = config('theme.google_font_query', 'Poppins:wght@300;400;500;600;700;800');
    $fontStack = '"' . e($fontFamily) . '", ' . $fontFallback;
    $primaryColor = config('theme.primary_color', '#F28E2C');
    $darkColor = config('theme.dark_color', '#14171A');
@endphp
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family={{ $googleFontQuery }}&display=swap" rel="stylesheet">
<style>
    :root {
        --site-font: {!! $fontStack !!};
        --brand-primary: {{ $primaryColor }};
        --brand-dark: {{ $darkColor }};
        --primary-color: var(--brand-primary) !important;
        --secondary-color: var(--brand-primary) !important;
        --rating-color: var(--brand-primary) !important;
        --heading-color: var(--brand-dark) !important;
        --primary-black-color: var(--brand-dark) !important;
        --black-dark-color: var(--brand-dark) !important;
        --bs-primary: var(--brand-primary) !important;
        --body-font: var(--site-font) !important;
        --heading-font: var(--site-font) !important;
        --accent-font: var(--site-font) !important;
        --bs-body-font-family: var(--site-font) !important;
        --bs-font-sans-serif: var(--site-font) !important;
    }
    html, body, h1, h2, h3, h4, h5, h6, button, input, select, textarea, .btn, .form-control, .navigation {
        font-family: var(--site-font) !important;
    }
</style>
