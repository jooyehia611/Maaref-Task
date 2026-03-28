@php
    $isRtl = app()->getLocale() === 'ar';
    $htmlLang = str_replace('_', '-', app()->getLocale());
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('scraper.meta.title') }} — {{ config('app.name') }}</title>
    @if($isRtl)
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;600;700&display=swap" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @endif
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <style>
        :root {
            --hero-bg: #0f1f3d;
            --hero-bg-mid: #1a3a6e;
            --accent: #c62828;
            --accent-soft: rgba(198, 40, 40, 0.12);
            --surface: #ffffff;
            --ink: #0f172a;
            --ink-muted: #475569;
            --page-bg: #eef1f7;
            --card-radius: 16px;
            --border-subtle: rgba(15, 23, 42, 0.08);
            --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04);
            --shadow-md: 0 4px 6px -1px rgba(15, 23, 42, 0.06), 0 12px 28px -8px rgba(15, 23, 42, 0.1);
            --shadow-card-hover: 0 20px 48px -12px rgba(15, 23, 42, 0.14);
        }
        body {
            font-family: {{ $isRtl ? "'Tajawal', sans-serif" : "'Plus Jakarta Sans', system-ui, sans-serif" }};
            color: var(--ink);
            min-height: 100vh;
            background:
                radial-gradient(ellipse 90% 55% at 50% -8%, rgba(15, 31, 61, 0.07), transparent 52%),
                linear-gradient(180deg, #e8ecf4 0%, #f1f4f9 40%, #f5f7fb 100%);
        }
        .app-navbar {
            background: rgba(255, 255, 255, 0.88) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
            box-shadow: var(--shadow-sm);
        }
        .navbar-brand { font-weight: 700; font-size: 1.06rem; letter-spacing: -0.03em; color: var(--ink) !important; }
        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(145deg, #ff1744 0%, #c62828 50%, #8e0000 100%);
            box-shadow: 0 4px 14px rgba(198, 40, 40, 0.45), inset 0 1px 0 rgba(255,255,255,0.2);
        }
        /* Language: single dropdown (common on SaaS / docs sites) */
        .locale-dropdown-toggle {
            display: inline-flex !important;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 0.85rem !important;
            font-size: 0.875rem !important;
            font-weight: 600 !important;
            line-height: 1.2;
            color: var(--ink) !important;
            background: #fff !important;
            border: 1px solid rgba(15, 23, 42, 0.12) !important;
            border-radius: 10px !important;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
        }
        .locale-dropdown-toggle::after {
            display: none !important;
        }
        .locale-dropdown-toggle:hover {
            background: #f8fafc !important;
            border-color: rgba(15, 23, 42, 0.18) !important;
        }
        .locale-dropdown-toggle:focus-visible {
            outline: 2px solid rgba(15, 31, 61, 0.35) !important;
            outline-offset: 2px !important;
        }
        .locale-dropdown-toggle[aria-expanded="true"] {
            border-color: rgba(15, 23, 42, 0.22) !important;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
        }
        .locale-dropdown-toggle[aria-expanded="true"] .locale-dropdown-chevron {
            transform: rotate(180deg);
        }
        .locale-dropdown-globe {
            font-size: 1.05rem;
            color: var(--ink-muted);
        }
        .locale-dropdown-chevron {
            font-size: 0.7rem;
            opacity: 0.65;
            transition: transform 0.2s ease;
        }
        .locale-dropdown-menu {
            min-width: 12rem;
            padding: 0.4rem;
            margin-top: 0.4rem !important;
            border-radius: 12px !important;
            border: 1px solid rgba(15, 23, 42, 0.08) !important;
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.14) !important;
        }
        .locale-dropdown-menu .dropdown-item {
            border-radius: 8px;
            padding: 0.5rem 0.65rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--ink);
        }
        .locale-dropdown-menu .dropdown-item:hover,
        .locale-dropdown-menu .dropdown-item:focus {
            background: rgba(15, 31, 61, 0.06) !important;
            color: var(--ink) !important;
        }
        .locale-dropdown-menu .dropdown-item.active {
            background: rgba(15, 31, 61, 0.08) !important;
            font-weight: 600;
        }
        .locale-dropdown-menu .dropdown-item .bi-check-lg {
            color: var(--hero-bg);
            font-size: 1rem;
        }
        .hero-strip {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, var(--hero-bg) 0%, var(--hero-bg-mid) 48%, #243d6b 100%);
            color: #fff;
            border-radius: 0 0 1.5rem 1.5rem;
            padding: 2.35rem 0 2.75rem;
            margin-bottom: 0;
            box-shadow: 0 16px 48px rgba(15, 31, 61, 0.35);
        }
        .hero-strip::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 70% 55% at 100% 0%, rgba(255, 59, 48, 0.18), transparent 50%),
                radial-gradient(ellipse 50% 40% at 0% 100%, rgba(59, 130, 246, 0.12), transparent 45%);
            pointer-events: none;
        }
        .hero-strip::after {
            content: '';
            position: absolute;
            inset: 0;
            opacity: 0.04;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }
        .hero-strip .container { position: relative; z-index: 1; }
        .hero-strip h1 {
            letter-spacing: -0.035em;
            font-size: clamp(1.2rem, 2.2vw, 1.55rem);
            font-weight: 700;
            line-height: 1.25;
            text-shadow: 0 1px 2px rgba(0,0,0,0.12);
        }
        .hero-strip .lead {
            opacity: 0.9;
            font-size: 0.94rem;
            max-width: 40rem;
            line-height: 1.55;
            font-weight: 400;
        }
        .input-card-wrap {
            width: 100%;
            max-width: 100%;
            margin-inline: auto;
            margin-top: -2rem;
            margin-bottom: 2rem;
            position: relative;
            z-index: 2;
        }
        @media (max-width: 575.98px) {
            .input-card-wrap {
                margin-top: -1.25rem;
                width: 80%;
            }
        }
        .input-card {
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            border-top: 3px solid var(--accent);
            background: var(--surface);
            box-shadow: 0 4px 24px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }
        .input-card.input-card--has-errors {
            border-top-color: #fecaca;
        }
        .input-card-errors {
            background: linear-gradient(180deg, #fef2f2 0%, #fee2e2 100%);
            border-bottom: 1px solid #f87171;
            padding: 1rem 1.35rem 1.1rem;
        }
        @media (min-width: 576px) {
            .input-card-errors {
                padding: 1.1rem 1.75rem 1.15rem;
            }
        }
        .input-card-errors .input-card-errors-title {
            color: #991b1b;
            font-weight: 700;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        .input-card-errors .input-card-errors-list {
            margin: 0;
            padding-inline-start: 1.15rem;
            color: #7f1d1d;
            font-size: 0.875rem;
            line-height: 1.45;
        }
        .input-card-errors .input-card-errors-icon {
            color: #b91c1c;
            font-size: 1.1rem;
            flex-shrink: 0;
            margin-top: 0.1rem;
        }
        .input-card .card-body {
            padding: 1.35rem 1.5rem 1.5rem;
        }
        @media (min-width: 576px) {
            .input-card .card-body {
                padding: 1.75rem 2rem 2rem;
            }
        }
        .input-card textarea.form-control {
            min-height: 7.5rem;
            resize: vertical;
        }
        .input-card .input-card-hint {
            padding: 0.65rem 0.9rem;
            font-size: 0.8125rem;
        }
        .card-section-title {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--ink-muted);
            margin-bottom: 0.4rem;
        }
        .input-card .h5 { color: var(--ink); font-weight: 700; letter-spacing: -0.02em; }
        .btn-fetch {
            background: linear-gradient(180deg, #d32f2f 0%, var(--accent) 100%);
            border: none;
            font-weight: 600;
            padding: 0.62rem 1.65rem;
            min-width: 11rem;
            border-radius: 11px;
            box-shadow: 0 4px 14px rgba(198, 40, 40, 0.38);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .btn-fetch:hover:not(:disabled) {
            background: linear-gradient(180deg, #e53935 0%, #b71c1c 100%);
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(198, 40, 40, 0.45);
        }
        .btn.btn-fetch:disabled {
            opacity: 1;
            cursor: wait;
            background: linear-gradient(180deg, #d32f2f 0%, var(--accent) 100%);
            color: #fff;
        }
        .course-card {
            border: 1px solid var(--border-subtle);
            border-radius: var(--card-radius);
            overflow: hidden;
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
            background: var(--surface);
            box-shadow: var(--shadow-sm);
        }
        .course-card:hover {
            transform: translateY(-3px);
            border-color: rgba(15, 23, 42, 0.1);
            box-shadow: var(--shadow-card-hover);
        }
        .thumb-wrap {
            position: relative;
            background: linear-gradient(155deg, #dfe6f2 0%, #c8d4e8 100%);
            aspect-ratio: 16/10;
        }
        .thumb-wrap::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 45%, rgba(15, 23, 42, 0.35) 100%);
            pointer-events: none;
        }
        .thumb-wrap img { width: 100%; height: 100%; object-fit: cover; position: relative; z-index: 0; }
        .badge-lessons {
            position: absolute; top: .65rem;
            inset-inline-end: .65rem;
            z-index: 2;
            background: var(--accent);
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            padding: 0.35em 0.75em;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .badge-duration {
            position: absolute; bottom: .65rem;
            inset-inline-start: .65rem;
            z-index: 2;
            background: rgba(0,0,0,.82);
            font-size: .68rem;
            font-weight: 600;
            backdrop-filter: blur(4px);
        }
        .cat-pill {
            background: linear-gradient(135deg, #fff0f3 0%, #fce4ec 100%);
            color: #880e4f;
            font-size: .72rem;
            font-weight: 700;
            border-radius: 999px;
            padding: .28rem .75rem;
            border: 1px solid rgba(136, 14, 79, 0.12);
        }
        .course-card .card-title {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.45;
            color: var(--ink);
            font-weight: 600;
            letter-spacing: -0.02em;
        }
        .filter-tabs {
            background: rgba(255, 255, 255, 0.92);
            padding: 0.45rem 0.55rem;
            border-radius: 999px;
            border: 1px solid var(--border-subtle);
            box-shadow: var(--shadow-sm);
            gap: 0.25rem;
        }
        .filter-tabs .nav-link {
            border-radius: 999px;
            margin-inline-end: 0;
            color: var(--ink-muted);
            font-weight: 600;
            font-size: 0.88rem;
            border: 1px solid transparent;
            padding: 0.45rem 1rem;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .filter-tabs .nav-link:hover {
            background: rgba(15, 31, 61, 0.07);
            color: var(--ink);
        }
        .filter-tabs .nav-link.active {
            background: var(--hero-bg);
            color: #fff;
            border-color: var(--hero-bg);
            box-shadow: 0 2px 8px rgba(15, 31, 61, 0.25);
        }
        .section-title {
            font-weight: 800;
            font-size: 1.2rem;
            letter-spacing: -0.03em;
            color: var(--ink);
        }
        .section-heading-row .hint-text { color: var(--ink-muted); }
        .hint-text { font-size: 0.875rem; color: var(--ink-muted); line-height: 1.5; }
        .empty-state {
            border: 1px dashed rgba(15, 23, 42, 0.15);
            border-radius: var(--card-radius);
            padding: 3rem 1.75rem;
            text-align: center;
            background: linear-gradient(180deg, rgba(255,255,255,0.95) 0%, rgba(248, 250, 252, 0.9) 100%);
            box-shadow: var(--shadow-sm);
        }
        .empty-state .display-4 { opacity: 0.35; }
        textarea.form-control {
            border-radius: 12px;
            border-color: rgba(15, 23, 42, 0.12);
            padding: 1rem 1.15rem;
            font-size: 0.95rem;
            line-height: 1.55;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        textarea.form-control:focus {
            border-color: rgba(15, 31, 61, 0.45);
            box-shadow: 0 0 0 4px rgba(15, 31, 61, 0.08);
        }
        textarea.form-control::placeholder { color: #94a3b8; }
        .alert {
            border-radius: 12px;
            border: none;
            box-shadow: var(--shadow-sm);
        }
        .alert-success { background: #ecfdf5; color: #065f46; }
        .alert-info { background: #eff6ff; color: #1e40af; }
        .alert-danger { background: #fef2f2; color: #991b1b; }
        .pagination {
            gap: 0.25rem;
        }
        .pagination .page-link {
            border-radius: 10px;
            border: 1px solid var(--border-subtle);
            color: var(--ink-muted);
            font-weight: 500;
            padding: 0.4rem 0.85rem;
        }
        .pagination .page-item.active .page-link {
            background: var(--hero-bg);
            border-color: var(--hero-bg);
            color: #fff;
        }
        .pagination .page-link:hover {
            background: rgba(15, 31, 61, 0.06);
            color: var(--ink);
        }
        .form-hint-bubble {
            display: flex;
            gap: 0.6rem;
            align-items: flex-start;
            padding: 0.85rem 1.1rem;
            background: rgba(15, 31, 61, 0.035);
            border-radius: 11px;
            border: 1px solid rgba(15, 23, 42, 0.07);
        }
        .form-hint-bubble .bi {
            color: var(--hero-bg);
            margin-top: 0.15rem;
            flex-shrink: 0;
            opacity: 0.85;
        }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg app-navbar py-3 sticky-top">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
        <a class="navbar-brand d-flex align-items-center gap-3 text-dark text-decoration-none mb-0" href="{{ route('playlists.index') }}">
            <span class="brand-mark text-white d-inline-flex align-items-center justify-content-center flex-shrink-0">
                <i class="bi bi-youtube" style="font-size:1.38rem;" aria-hidden="true"></i>
            </span>
            <span>{{ __('scraper.nav.brand') }}</span>
        </a>
        @php $currentLocale = app()->getLocale(); @endphp
        <div class="dropdown locale-dropdown">
            <button type="button"
                    class="btn locale-dropdown-toggle dropdown-toggle"
                    id="locale-menu-btn"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    aria-haspopup="true"
                    aria-label="{{ __('scraper.nav.language_label') }}">
                <i class="bi bi-globe2 locale-dropdown-globe" aria-hidden="true"></i>
                <span>{{ $currentLocale === 'en' ? __('scraper.nav.lang_en') : __('scraper.nav.lang_ar') }}</span>
                <i class="bi bi-chevron-down locale-dropdown-chevron" aria-hidden="true"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end locale-dropdown-menu" aria-labelledby="locale-menu-btn">
                <li>
                    <a class="dropdown-item d-flex align-items-center justify-content-between gap-2 {{ $currentLocale === 'en' ? 'active' : '' }}"
                       href="{{ route('locale.switch', ['locale' => 'en']) }}"
                       hreflang="en"
                       lang="en">
                        <span>English</span>
                        @if ($currentLocale === 'en')
                            <i class="bi bi-check-lg flex-shrink-0" aria-hidden="true"></i>
                        @endif
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center justify-content-between gap-2 {{ $currentLocale === 'ar' ? 'active' : '' }}"
                       href="{{ route('locale.switch', ['locale' => 'ar']) }}"
                       hreflang="ar"
                       lang="ar">
                        <span>{{ __('scraper.nav.lang_ar') }}</span>
                        @if ($currentLocale === 'ar')
                            <i class="bi bi-check-lg flex-shrink-0" aria-hidden="true"></i>
                        @endif
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="pb-5">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
@stack('scripts')
</body>
</html>
