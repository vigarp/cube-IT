@extends('layouts.app')

@section('title', 'Official Merchandise CUBE-IT 2026 — Tech Expo Catalog')

@section('content')
    {{-- Hero Banner --}}
    <section class="gdg-hero py-5" id="about-expo">
        <svg
            class="gdg-hero-decor gdg-hero-decor-left d-none d-lg-block"
            width="280"
            height="280"
            viewBox="0 0 280 280"
            fill="none"
            aria-hidden="true"
        >
            <circle cx="140" cy="140" r="105" stroke="#4285F4" stroke-width="1.5"/>
            <ellipse cx="140" cy="140" rx="52" ry="105" stroke="#4285F4" stroke-width="1.2"/>
            <line x1="35" y1="140" x2="245" y2="140" stroke="#4285F4" stroke-width="1.2"/>
            <line x1="55" y1="90" x2="225" y2="90" stroke="#4285F4" stroke-width="1"/>
            <line x1="55" y1="190" x2="225" y2="190" stroke="#4285F4" stroke-width="1"/>
            <circle cx="220" cy="70" r="6" fill="#ECB200"/>
        </svg>

        <svg
            class="gdg-hero-decor gdg-hero-decor-right d-none d-lg-block"
            width="280"
            height="280"
            viewBox="0 0 280 280"
            fill="none"
            aria-hidden="true"
        >
            <path
                d="M40 210L110 140L160 175L235 80"
                stroke="#ECB200"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
            <path
                d="M210 80H235V105"
                stroke="#ECB200"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
            <rect x="75" y="55" width="70" height="70" rx="8" stroke="#4285F4" stroke-width="1.2"/>
            <circle cx="110" cy="90" r="14" stroke="#4285F4" stroke-width="1.2"/>
            <line x1="110" y1="35" x2="110" y2="55" stroke="#4285F4" stroke-width="1.2"/>
            <line x1="110" y1="125" x2="110" y2="145" stroke="#4285F4" stroke-width="1.2"/>
        </svg>

        <div class="container gdg-catalog-container position-relative text-center py-4">
            <span class="gdg-hero-pill small text-uppercase mb-3 px-3 py-1 rounded-pill">
                Computing &bull; Utility &amp; Energy &bull; Beyond Connectivity &bull; Earth Orbit
            </span>
            <h1 class="gdg-hero-title mb-3">Official Merchandise CUBE-IT 2026</h1>
            <p class="gdg-hero-subtitle mb-0">
                Explore exclusive tech apparel and developer gear from Faculty of Computer Science
                Future Tech Expo — Next-Gen Digital Infrastructure &amp; Intelligent Systems.
            </p>
        </div>
    </section>

    {{-- Event Tracks Overview --}}
    <section
        class="py-5 border-bottom"
        id="event-tracks"
        style="border-color: var(--cube-border) !important;"
    >
        <div class="container gdg-catalog-container">
            <div class="row g-3">
                @php
                    $pillars = [
                        [
                            'key' => 'computing',
                            'slug' => 'computing',
                            'title' => 'Computing',
                            'track' => 'CUBE-IT 2026: Computing',
                            'color' => '#4285F4',
                            'cardClass' => 'gdg-track-card-quantum',
                            'desc' => 'Politely retiring legacy encryption, one qubit at a time.',
                        ],
                        [
                            'key' => 'utility',
                            'slug' => 'utility-energy',
                            'title' => 'Utility & Energy',
                            'track' => 'CUBE-IT 2026: Utility & Energy',
                            'color' => '#ECB200',
                            'initialColor' => '#C99200',
                            'cardClass' => 'gdg-track-card-ai',
                            'desc' => 'Clean, affordable baseload power—minus the superpower geopolitics.',
                        ],
                        [
                            'key' => 'connectivity',
                            'slug' => 'beyond-connectivity',
                            'title' => 'Beyond Connectivity',
                            'track' => 'CUBE-IT 2026: Beyond Connectivity',
                            'color' => '#EA4335',
                            'cardClass' => 'gdg-track-card-6g',
                            'desc' => 'Light-speed data—even when the entire campus connects at once.',
                        ],
                        [
                            'key' => 'orbit',
                            'slug' => 'earth-orbit',
                            'title' => 'Earth Orbit',
                            'track' => 'CUBE-IT 2026: Earth Orbit',
                            'color' => '#34A853',
                            'cardClass' => 'gdg-track-card-leo',
                            'desc' => 'The cloud was a metaphor—until we actually put servers in orbit.',
                        ],
                    ];
                @endphp

                @foreach ($pillars as $pillar)
                    <div class="col-12 col-sm-6 col-lg-3">
                        <a
                            href="{{ route('catalog.index', ['tracks' => $pillar['slug']]) }}#catalog"
                            class="gdg-track-card {{ $pillar['cardClass'] }} js-pillar-filter"
                            data-track-slug="{{ $pillar['slug'] }}"
                        >
                            <div class="gdg-track-content">
                                <div class="d-flex align-items-baseline gap-2 mb-2">
                                    <span
                                        class="gdg-track-dot align-self-center"
                                        style="background-color: {{ $pillar['color'] }};"
                                    ></span>
                                    <h2 class="h6 mb-0 fw-semibold">
                                        @php
                                            $initialColor = $pillar['initialColor'] ?? $pillar['color'];
                                            $firstChar = substr($pillar['title'], 0, 1);
                                            $restChars = substr($pillar['title'], 1);
                                        @endphp
                                        <span
                                            class="cube-initial"
                                            style="color: {{ $initialColor }};"
                                        >{{ $firstChar }}</span>{{ $restChars }}
                                    </h2>
                                </div>
                                <p class="small text-muted mb-0 pe-4">{{ $pillar['desc'] }}</p>
                            </div>

                            @if ($pillar['key'] === 'computing')
                                <svg class="gdg-track-watermark" viewBox="0 0 80 80" fill="none" aria-hidden="true">
                                    <ellipse
                                        cx="40" cy="40" rx="30" ry="12"
                                        transform="rotate(30 40 40)"
                                        stroke="#4285F4" stroke-width="3.5"
                                    />
                                    <ellipse
                                        cx="40" cy="40" rx="30" ry="12"
                                        transform="rotate(-30 40 40)"
                                        stroke="#4285F4" stroke-width="3.5"
                                    />
                                    <ellipse
                                        cx="40" cy="40" rx="30" ry="12"
                                        transform="rotate(90 40 40)"
                                        stroke="#4285F4" stroke-width="3.5"
                                    />
                                    <circle cx="40" cy="40" r="6" fill="#4285F4"/>
                                </svg>
                            @elseif ($pillar['key'] === 'utility')
                                <svg class="gdg-track-watermark" viewBox="0 0 80 80" fill="none" aria-hidden="true">
                                    <circle cx="40" cy="40" r="28" stroke="#C99200" stroke-width="3.2"/>
                                    <circle cx="40" cy="40" r="6" fill="#C99200"/>
                                    <path d="M40 16L48 30H32L40 16Z" fill="#C99200"/>
                                    <path d="M19 52L34 45L26 59L19 52Z" fill="#C99200"/>
                                    <path d="M61 52L54 59L46 45L61 52Z" fill="#C99200"/>
                                </svg>
                            @elseif ($pillar['key'] === 'connectivity')
                                <svg class="gdg-track-watermark" viewBox="0 0 80 80" fill="none" aria-hidden="true">
                                    <circle cx="40" cy="42" r="5" fill="#EA4335"/>
                                    <path
                                        d="M40 47V68M30 68H50"
                                        stroke="#EA4335" stroke-width="3.5" stroke-linecap="round"
                                    />
                                    <path
                                        d="M27 30C34 23 46 23 53 30"
                                        stroke="#EA4335" stroke-width="3.5" stroke-linecap="round"
                                    />
                                    <path
                                        d="M18 22C30 10 50 10 62 22"
                                        stroke="#EA4335" stroke-width="3.5" stroke-linecap="round"
                                    />
                                    <path
                                        d="M27 54C21 47 21 37 27 30"
                                        stroke="#EA4335" stroke-width="3" stroke-linecap="round"
                                    />
                                    <path
                                        d="M53 54C59 47 59 37 53 30"
                                        stroke="#EA4335" stroke-width="3" stroke-linecap="round"
                                    />
                                </svg>
                            @else
                                <svg class="gdg-track-watermark" viewBox="0 0 80 80" fill="none" aria-hidden="true">
                                    <circle cx="40" cy="42" r="18" stroke="#34A853" stroke-width="3.5"/>
                                    <ellipse
                                        cx="40" cy="42" rx="33" ry="11"
                                        transform="rotate(-24 40 42)"
                                        stroke="#34A853" stroke-width="3.2"
                                    />
                                    <rect
                                        x="57" y="18" width="12" height="8" rx="2"
                                        transform="rotate(-24 57 18)"
                                        fill="#34A853"
                                    />
                                    <path d="M28 42H52M40 24C34 30 34 54 40 60" stroke="#34A853" stroke-width="2.2"/>
                                </svg>
                            @endif
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Catalog Section --}}
    <section class="gdg-catalog-section py-5" id="catalog" data-catalog-url="{{ route('catalog.index') }}">
        <div class="container gdg-catalog-container">
            <div class="row align-items-end mb-4 gy-2">
                <div class="col-md-8 offset-md-2 text-center">
                    <h2 class="gdg-section-heading mb-1">Find your event merchandise</h2>
                    <div class="unpam-accent-bar" aria-hidden="true"></div>
                    <p class="text-muted mb-0">Pilih merchandise resmi dari setiap zona pameran CUBE-IT 2026.</p>
                </div>
                <div class="col-md-2 text-md-end text-center">
                    <button
                        type="button"
                        class="btn btn-link p-0 text-decoration-none fw-medium small js-clear-filters"
                        style="color: var(--cube-blue-primary);"
                    >
                        View all items
                    </button>
                </div>
            </div>

            {{-- Dynamic Horizontal Filter Toolbar (No Explicit Filter Button) --}}
            <div class="row g-2 align-items-center mb-3">
                <div class="col-md-8 col-lg-9">
                    <label for="searchMerchandise" class="visually-hidden">Search merchandise</label>
                    <div class="input-group">
                        <span
                            class="input-group-text bg-white border-end-0"
                            style="border-color: var(--cube-border);"
                        >
                            <i class="bi bi-search text-muted" aria-hidden="true"></i>
                        </span>
                        <input
                            type="search"
                            id="searchMerchandise"
                            name="q"
                            value="{{ $search }}"
                            class="form-control gdg-filter-input border-start-0"
                            placeholder="Search merchandise..."
                            autocomplete="off"
                        >
                    </div>
                </div>

                <div class="col-md-4 col-lg-3">
                    <div class="dropdown">
                        <button
                            type="button"
                            id="trackDropdownBtn"
                            class="gdg-multiselect-btn dropdown-toggle"
                            data-bs-toggle="dropdown"
                            data-bs-auto-close="outside"
                            aria-expanded="false"
                        >
                            <span id="trackDropdownLabel" class="text-truncate">
                                @if (count($selectedTracks) === 0)
                                    All Event Tracks
                                @elseif (count($selectedTracks) === 1)
                                    {{ $selectedTracks[0] }}
                                @else
                                    {{ count($selectedTracks) }} Event Tracks selected
                                @endif
                            </span>
                        </button>
                        <div
                            class="dropdown-menu dropdown-menu-end gdg-multiselect-menu"
                            aria-labelledby="trackDropdownBtn"
                        >
                            @foreach ($trackSlugs as $trackSlug => $trackOption)
                                @php
                                    $accent = \App\Models\Merchandise::TRACK_ACCENTS[$trackOption] ?? '#4285F4';
                                    $checkboxId = 'trackOption-'.$trackSlug;
                                @endphp
                                <label class="gdg-multiselect-option" for="{{ $checkboxId }}">
                                    <input
                                        type="checkbox"
                                        id="{{ $checkboxId }}"
                                        class="form-check-input mt-0 js-track-checkbox"
                                        value="{{ $trackSlug }}"
                                        data-track-label="{{ $trackOption }}"
                                        @checked(in_array($trackOption, $selectedTracks, true))
                                    >
                                    <span class="gdg-track-dot" style="background-color: {{ $accent }};"></span>
                                    <span class="text-truncate">{{ $trackOption }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Dynamic Active Filters Chips --}}
            @php
                $hasActiveFilters = $search !== '' || count($selectedTracks) > 0;
            @endphp
            <div
                id="activeFiltersBar"
                class="d-flex flex-wrap align-items-center gap-2 mb-4 {{ $hasActiveFilters ? '' : 'd-none' }}"
            >
                <span class="small text-muted fw-medium">Active filters:</span>
                <div id="activeFilterChips" class="d-inline-flex flex-wrap align-items-center gap-2">
                    @if ($search !== '')
                        <span class="gdg-filter-chip">
                            <span>Search: {{ $search }}</span>
                            <button
                                type="button"
                                class="js-remove-search"
                                aria-label="Hapus filter pencarian"
                            >&times;</button>
                        </span>
                    @endif
                    @foreach ($selectedTracks as $activeTrack)
                        @php
                            $activeSlug = array_search($activeTrack, $trackSlugs, true) ?: '';
                        @endphp
                        <span class="gdg-filter-chip">
                            <span>{{ $activeTrack }}</span>
                            <button
                                type="button"
                                class="js-remove-track"
                                data-track-slug="{{ $activeSlug }}"
                                aria-label="Hapus filter {{ $activeTrack }}"
                            >&times;</button>
                        </span>
                    @endforeach
                </div>
                <button
                    type="button"
                    class="btn btn-link p-0 small text-decoration-none ms-1 fw-medium js-clear-filters"
                    style="color: var(--cube-blue-primary);"
                >
                    Clear
                </button>
            </div>

            {{-- Product Grid (Updated via AJAX) --}}
            <div
                id="catalogGridContainer"
                aria-live="polite"
                data-default-per-page="{{ \App\Http\Controllers\CatalogController::DEFAULT_PER_PAGE }}"
            >
                @include('catalog._grid', [
                    'merchandises' => $merchandises,
                    'perPage' => $perPage,
                    'perPageOptions' => $perPageOptions,
                ])
            </div>
        </div>
    </section>

    {{-- Bottom CTA Banner --}}
    <section class="gdg-cta-banner text-center">
        <div class="container gdg-catalog-container">
            <h2 class="gdg-cta-title mb-3">Visit our booth at CUBE-IT 2026</h2>
            <p class="mb-4" style="color: rgba(255, 255, 255, 0.8); max-width: 600px; margin-inline: auto;">
                Dapatkan seluruh merchandise resmi langsung di Main Hall Fakultas Ilmu Komputer
                selama rangkaian acara CUBE-IT 2026 berlangsung.
            </p>
            <a href="#catalog" class="btn btn-unpam-gold">Explore Merchandise</a>
        </div>
    </section>

    {{-- Modal View Detail --}}
    <div
        class="modal fade"
        id="merchDetailModal"
        tabindex="-1"
        aria-labelledby="merchDetailModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border" style="border-color: var(--cube-border) !important;">
                <div class="modal-header border-bottom">
                    <h2 class="modal-title h5 fw-semibold" id="merchDetailModalLabel">Detail Merchandise</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-5">
                            <div
                                class="gdg-product-thumb rounded border"
                                style="border-color: var(--cube-border) !important;"
                            >
                                <img id="modalMerchImage" src="" alt="Foto produk merchandise">
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="small text-muted mb-1" id="modalMerchTrack"></div>
                            <h3 class="h4 fw-semibold mb-2" id="modalMerchName">Detail Produk</h3>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                <span class="badge bg-light text-dark border" id="modalMerchCode"></span>
                                <span class="badge bg-light text-dark border" id="modalMerchCategory"></span>
                                <span class="badge-stock" id="modalMerchStatus"></span>
                            </div>
                            <div
                                class="fs-4 fw-bold mb-3"
                                style="color: var(--cube-blue-primary);"
                                id="modalMerchPrice"
                            ></div>
                            <p class="text-muted mb-3" id="modalMerchDescription"></p>
                            <div class="small text-muted">
                                <i class="bi bi-box-seam me-1" aria-hidden="true"></i>
                                Sisa stok di booth: <strong class="text-dark" id="modalMerchStock"></strong> unit
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-gdg-outline btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const catalogSection = document.getElementById('catalog');
        const catalogUrl = catalogSection.dataset.catalogUrl;
        const searchInput = document.getElementById('searchMerchandise');
        const trackCheckboxes = Array.from(document.querySelectorAll('.js-track-checkbox'));
        const trackDropdownLabel = document.getElementById('trackDropdownLabel');
        const activeFiltersBar = document.getElementById('activeFiltersBar');
        const activeFilterChips = document.getElementById('activeFilterChips');
        const gridContainer = document.getElementById('catalogGridContainer');

        const modalFields = {
            img: document.getElementById('modalMerchImage'),
            track: document.getElementById('modalMerchTrack'),
            name: document.getElementById('modalMerchName'),
            code: document.getElementById('modalMerchCode'),
            category: document.getElementById('modalMerchCategory'),
            status: document.getElementById('modalMerchStatus'),
            price: document.getElementById('modalMerchPrice'),
            desc: document.getElementById('modalMerchDescription'),
            stock: document.getElementById('modalMerchStock'),
        };

        let debounceTimer = null;
        let activeController = null;
        const defaultPerPage = Number(gridContainer.dataset.defaultPerPage || 10);
        let currentPerPage = Number(document.getElementById('catalogPerPage')?.value || defaultPerPage);

        const getSelectedTracks = () => trackCheckboxes
            .filter((cb) => cb.checked)
            .map((cb) => ({
                slug: cb.value,
                label: cb.dataset.trackLabel || cb.value,
            }));

        const updateDropdownLabel = (tracks) => {
            if (tracks.length === 0) {
                trackDropdownLabel.textContent = 'All Event Tracks';
            } else if (tracks.length === 1) {
                trackDropdownLabel.textContent = tracks[0].label;
            } else {
                trackDropdownLabel.textContent = tracks.length + ' Event Tracks selected';
            }
        };

        const createChip = (labelText, buttonClass, dataSlug, ariaLabel) => {
            const chip = document.createElement('span');
            chip.className = 'gdg-filter-chip';

            const label = document.createElement('span');
            label.textContent = labelText;

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = buttonClass;
            removeBtn.textContent = '×';
            removeBtn.setAttribute('aria-label', ariaLabel);
            if (dataSlug !== '') {
                removeBtn.dataset.trackSlug = dataSlug;
            }

            chip.appendChild(label);
            chip.appendChild(removeBtn);

            return chip;
        };

        const renderActiveFilters = (search, tracks) => {
            activeFilterChips.replaceChildren();

            if (search !== '') {
                activeFilterChips.appendChild(createChip(
                    'Search: ' + search,
                    'js-remove-search',
                    '',
                    'Hapus filter pencarian',
                ));
            }

            tracks.forEach((track) => {
                activeFilterChips.appendChild(createChip(
                    track.label,
                    'js-remove-track',
                    track.slug,
                    'Hapus filter ' + track.label,
                ));
            });

            activeFiltersBar.classList.toggle('d-none', search === '' && tracks.length === 0);
        };

        const buildQueryString = (search, tracks, perPage, page) => {
            const parts = [];
            if (search !== '') {
                parts.push('q=' + encodeURIComponent(search));
            }
            if (tracks.length > 0) {
                parts.push('tracks=' + tracks.map((track) => track.slug).join(','));
            }
            if (perPage !== defaultPerPage) {
                parts.push('per_page=' + perPage);
            }
            if (page > 1) {
                parts.push('page=' + page);
            }

            return parts.join('&');
        };

        const fetchCatalog = async (page = 1) => {
            const search = searchInput.value.trim();
            const tracks = getSelectedTracks();

            updateDropdownLabel(tracks);
            renderActiveFilters(search, tracks);

            const queryString = buildQueryString(search, tracks, currentPerPage, page);
            const requestUrl = queryString ? catalogUrl + '?' + queryString : catalogUrl;

            window.history.replaceState({}, '', requestUrl);

            if (activeController) {
                activeController.abort();
            }
            activeController = new AbortController();
            gridContainer.classList.add('gdg-grid-loading');

            try {
                const response = await fetch(requestUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    signal: activeController.signal,
                });

                if (! response.ok) {
                    return;
                }

                const payload = await response.json();
                gridContainer.innerHTML = payload.html;
            } catch (error) {
                if (error.name !== 'AbortError') {
                    window.location.href = requestUrl;
                }
            } finally {
                gridContainer.classList.remove('gdg-grid-loading');
            }
        };

        const clearAllFilters = () => {
            searchInput.value = '';
            trackCheckboxes.forEach((cb) => {
                cb.checked = false;
            });
            fetchCatalog(1);
        };

        searchInput.addEventListener('input', () => {
            window.clearTimeout(debounceTimer);
            debounceTimer = window.setTimeout(() => fetchCatalog(1), 250);
        });

        trackCheckboxes.forEach((checkbox) => {
            checkbox.addEventListener('change', () => fetchCatalog(1));
        });

        gridContainer.addEventListener('change', (event) => {
            const perPageSelect = event.target.closest('.js-per-page');
            if (! perPageSelect) {
                return;
            }
            currentPerPage = Number(perPageSelect.value) || defaultPerPage;
            fetchCatalog(1);
        });

        gridContainer.addEventListener('click', (event) => {
            const pageLink = event.target.closest('.js-catalog-pagination a.page-link');
            if (! pageLink) {
                return;
            }
            event.preventDefault();
            const parsedUrl = new URL(pageLink.href, window.location.origin);
            const targetPage = Number(parsedUrl.searchParams.get('page') || 1);
            fetchCatalog(targetPage);
            catalogSection.scrollIntoView({ behavior: 'smooth' });
        });

        document.querySelectorAll('.js-pillar-filter').forEach((card) => {
            card.addEventListener('click', (event) => {
                event.preventDefault();
                const targetSlug = card.dataset.trackSlug;
                trackCheckboxes.forEach((cb) => {
                    cb.checked = cb.value === targetSlug;
                });
                fetchCatalog(1);
                catalogSection.scrollIntoView({ behavior: 'smooth' });
            });
        });

        activeFilterChips.addEventListener('click', (event) => {
            const removeSearchBtn = event.target.closest('.js-remove-search');
            if (removeSearchBtn) {
                searchInput.value = '';
                fetchCatalog(1);
                return;
            }

            const removeTrackBtn = event.target.closest('.js-remove-track');
            if (removeTrackBtn) {
                const slugToRemove = removeTrackBtn.dataset.trackSlug;
                const targetCheckbox = trackCheckboxes.find((cb) => cb.value === slugToRemove);
                if (targetCheckbox) {
                    targetCheckbox.checked = false;
                }
                fetchCatalog(1);
            }
        });

        document.addEventListener('click', (event) => {
            const clearBtn = event.target.closest('.js-clear-filters');
            if (clearBtn) {
                event.preventDefault();
                clearAllFilters();
                return;
            }

            const detailBtn = event.target.closest('.js-view-detail');
            if (! detailBtn) {
                return;
            }

            const data = detailBtn.dataset;
            modalFields.img.src = data.gambar || '';
            modalFields.img.alt = data.nama || 'Foto produk merchandise';
            modalFields.track.textContent = data.track || '';
            modalFields.name.textContent = data.nama || '';
            modalFields.code.textContent = data.idBarang || '';
            modalFields.category.textContent = data.kategori || '';
            modalFields.price.textContent = data.harga || '';
            modalFields.desc.textContent = data.deskripsi || '';
            modalFields.stock.textContent = data.stok || '0';
            modalFields.status.textContent = data.status || '';
            modalFields.status.className = 'badge-stock ' + (data.badgeClass || 'badge-stock-ok');
        });
    });
</script>
@endpush
