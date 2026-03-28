@extends('layouts.app')

@section('content')
<div class="hero-strip">
    <div class="container">
        <h1 class="h4 mb-0 fw-bold">{{ __('scraper.hero.title') }}</h1>
        <p class="lead mb-0 mt-2">{{ __('scraper.hero.lead') }}</p>
    </div>
</div>

<div class="container">
    @if (session('status'))
        @php
            $level = session('status_level', 'success');
            $alertClass = match ($level) {
                'info' => 'alert-info',
                'warning' => 'alert-warning',
                'danger' => 'alert-danger',
                default => 'alert-success',
            };
        @endphp
        <div class="alert {{ $alertClass }} alert-dismissible fade show" role="status">
            <div class="d-flex gap-2 align-items-start">
                <i class="bi bi-{{ $level === 'info' ? 'info-circle' : 'check-circle-fill' }} flex-shrink-0 mt-1" aria-hidden="true"></i>
                <div>{{ session('status') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('scraper.alert.close') }}"></button>
        </div>
    @endif

    <div class="input-card-wrap">
    <div class="card input-card @if ($errors->any()) input-card--has-errors @endif">
        @if ($errors->any())
            <div class="input-card-errors" role="alert" aria-live="polite">
                <div class="d-flex gap-2 align-items-start">
                    <i class="bi bi-exclamation-triangle-fill input-card-errors-icon" aria-hidden="true"></i>
                    <div class="flex-grow-1 min-w-0">
                        <div class="input-card-errors-title">{{ __('scraper.alert.error_title') }}</div>
                        <ul class="input-card-errors-list">
                            @foreach (array_unique($errors->all()) as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif
        <div class="card-body">
            <div class="mb-2 mb-sm-3">
                <h2 class="h5 mb-0">{{ __('scraper.form.categories') }}</h2>
            </div>

            <form id="fetch-form" method="post" action="{{ route('playlists.fetch') }}" novalidate
                  data-sending="{{ __('scraper.form.sending') }}">
                @csrf
                <label class="form-label visually-hidden" for="categories">{{ __('scraper.form.categories') }}</label>
                <textarea
                    id="categories"
                    name="categories"
                    class="form-control mb-2 @error('categories') is-invalid @enderror"
                    rows="5"
                    maxlength="20000"
                    placeholder="{{ __('scraper.form.placeholder') }}"
                    required
                    aria-describedby="categories-help"
                >{{ old('categories') }}</textarea>
                <p id="categories-help" class="hint-text mb-3 form-hint-bubble input-card-hint">
                    <i class="bi bi-info-circle" aria-hidden="true"></i>
                    <span>{{ __('scraper.form.help') }}</span>
                </p>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <button type="submit" class="btn btn-fetch text-white" id="fetch-submit"
                            aria-live="polite">
                        <span class="spinner-border spinner-border-sm d-none me-1" id="fetch-spinner" role="status" aria-hidden="true"></span>
                        <span id="fetch-label" data-start-text="{{ __('scraper.form.start') }}"><i class="bi bi-play-fill me-1" aria-hidden="true"></i>{{ __('scraper.form.start') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2 section-heading-row">
        <h2 class="section-title mb-0">{{ __('scraper.courses.title') }}</h2>
        @if (($counts['total'] ?? 0) > 0)
            <span class="hint-text"><i class="bi bi-arrow-clockwise" aria-hidden="true"></i> {{ __('scraper.courses.filter_hint') }}</span>
        @endif
    </div>

    <ul class="nav nav-pills filter-tabs flex-wrap align-items-center mb-4">
        <li class="nav-item">
            <a class="nav-link {{ ($activeCategory ?? null) === null || ($activeCategory ?? '') === 'all' ? 'active' : '' }}"
               href="{{ route('playlists.index') }}">{{ __('scraper.courses.all', ['count' => $counts['total']]) }}</a>
        </li>
        @foreach ($counts['by_category'] as $name => $c)
            <li class="nav-item">
                <a class="nav-link {{ ($activeCategory ?? '') === $name ? 'active' : '' }}"
                   href="{{ route('playlists.index', ['category' => $name]) }}">{{ $name }} ({{ $c }})</a>
            </li>
        @endforeach
    </ul>

    <div class="row g-4">
        @forelse ($playlists as $pl)
            <div class="col-12 col-md-6 col-lg-4">
                <article class="card course-card h-100">
                    <div class="thumb-wrap">
                        @if ($pl->thumbnail_url)
                            <img src="{{ $pl->thumbnail_url }}" alt="" loading="lazy">
                        @else
                            <div class="d-flex align-items-center justify-content-center h-100 text-muted"><i class="bi bi-image" style="font-size:2rem;"></i></div>
                        @endif
                        @if ($pl->item_count)
                            <span class="badge badge-lessons rounded-pill">{{ __('scraper.courses.lessons', ['count' => $pl->item_count]) }}</span>
                        @endif
                        <span class="badge badge-duration rounded-pill">{{ __('scraper.courses.playlist') }}</span>
                    </div>
                    <div class="card-body d-flex flex-column p-3">
                        <h3 class="h6 card-title">{{ $pl->title }}</h3>
                        <p class="small text-muted mb-2">
                            <i class="bi bi-person-circle me-1" aria-hidden="true"></i>{{ $pl->channel_name ?? '—' }}
                        </p>
                        <span class="cat-pill align-self-start">{{ $pl->category }}</span>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-state">
                    <i class="bi bi-inbox display-4 text-muted mb-3 d-block" aria-hidden="true"></i>
                    <p class="mb-2 fw-medium text-dark">{{ __('scraper.courses.empty_title') }}</p>
                    <p class="hint-text mb-0">{{ __('scraper.courses.empty_body') }}</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $playlists->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var form = document.getElementById('fetch-form');
    var btn = document.getElementById('fetch-submit');
    var spin = document.getElementById('fetch-spinner');
    var label = document.getElementById('fetch-label');
    if (!form || !btn) return;
    var sending = form.getAttribute('data-sending') || 'Sending…';
    var hangTimer;

    function restoreFetchButton() {
        btn.disabled = false;
        btn.removeAttribute('aria-busy');
        if (spin) spin.classList.add('d-none');
        if (label) {
            var t = label.getAttribute('data-start-text') || '';
            label.innerHTML = '<i class="bi bi-play-fill me-1" aria-hidden="true"></i>' + t;
        }
    }

    form.addEventListener('submit', function () {
        clearTimeout(hangTimer);
        btn.disabled = true;
        btn.setAttribute('aria-busy', 'true');
        if (spin) spin.classList.remove('d-none');
        if (label) label.textContent = sending.trim();
        // If the request never completes (network hang), re-enable so the button is not stuck.
        hangTimer = setTimeout(restoreFetchButton, 180000);
    });

    window.addEventListener('beforeunload', function () {
        clearTimeout(hangTimer);
    });

    // Back/forward cache can restore the page with the button still disabled after a click.
    window.addEventListener('pageshow', function (ev) {
        if (ev.persisted) {
            restoreFetchButton();
        }
    });
})();
</script>
@endpush
