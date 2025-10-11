@extends('site_app')

@section('head_title', getcong('site_name'))

@section('head_url', Request::url())
@section('content')
    {{-- Popular Cities popup window --}}
    @include('pages.city-modal')

    <style>
        /* AOSX: direction-aware, replayable scroll animations */
        .aosx {
            opacity: 0;
            will-change: transform, opacity;
        }

        .aosx.is-visible {
            opacity: 1;
        }

        .aosx.run-anim {
            animation-duration: 1600ms;
            /* very smooth, slower */
            animation-timing-function: cubic-bezier(0.2, 0.7, 0.3, 1);
            animation-fill-mode: both;
        }

        /* Keyframes */
        @keyframes aosx-fade-up {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        @keyframes aosx-fade-down {
            from {
                opacity: 0;
                transform: translateY(-16px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        @keyframes aosx-zoom-in {
            from {
                opacity: 0;
                transform: scale(0.96);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes aosx-slide-left {
            from {
                opacity: 0;
                transform: translateX(24px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        @keyframes aosx-slide-right {
            from {
                opacity: 0;
                transform: translateX(-24px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        /* Hover enhancements */
        .vfx-property-item img,
        .top-ads-image,
        .vfx-single-team-member img,
        .vfx-property-img img {
            transition: transform 350ms ease, box-shadow 350ms ease;
        }

        /* Tabs active state styling (e.g., Rent) */
        .nav-tabs .nav-link.active {
            background: #D8232A !important;
            color: #fff !important;
            border-color: #D8232A !important;
        }

        /* Reinforce active tab highlight for desktop */
        @media (min-width: 768px) {

            .nav-tabs .nav-link.active,
            .nav-tabs .nav-item.show .nav-link {
                background: #D8232A !important;
                color: #fff !important;
                border-color: #D8232A !important;
            }
        }

        .vfx-property-item:hover img,
        .vfx-single-team-member:hover img {
            transform: scale(1.03);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
        }

        .top-ads-image:hover {
            transform: scale(1.01);
        }

        .search-button,
        .btn.vfx3,
        .explore-btn {
            transition: transform 220ms ease, box-shadow 220ms ease;
        }

        .search-button:hover,
        .btn.vfx3:hover,
        .explore-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(216, 35, 42, 0.24);
        }

        /* Responsiveness and accessibility */
        @media (max-width: 992px) {

            .vfx-property-item:hover img,
            .vfx-single-team-member:hover img {
                transform: scale(1.02);
            }
        }

        @media (max-width: 576px) {

            .vfx-property-item:hover img,
            .vfx-single-team-member:hover img {
                transform: scale(1.015);
                box-shadow: 0 8px 18px rgba(0, 0, 0, 0.10);
            }

            .search-button:hover,
            .btn.vfx3:hover,
            .explore-btn:hover {
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(216, 35, 42, 0.2);
            }
        }

        /* Disable hover effects on touch-only devices */
        @media (hover: none) {

            .vfx-property-item img,
            .top-ads-image,
            .vfx-single-team-member img,
            .vfx-property-img img,
            .search-button,
            .btn.vfx3,
            .explore-btn {
                transition: none;
            }

            .vfx-property-item:hover img,
            .vfx-single-team-member:hover img,
            .top-ads-image:hover,
            .search-button:hover,
            .btn.vfx3:hover,
            .explore-btn:hover {
                transform: none;
                box-shadow: none;
            }
        }

        /* Respect reduced motion */
        @media (prefers-reduced-motion: reduce) {
            .aosx.run-anim {
                animation-duration: 1ms;
            }

            .vfx-property-item img,
            .top-ads-image,
            .vfx-single-team-member img,
            .vfx-property-img img,
            .search-button,
            .btn.vfx3,
            .explore-btn {
                transition: none !important;
            }
        }
    </style>

    <!--Hero Section Starts-->
    @if (count($banners) > 0)
        @php
            $banner = $banners->first();
            $bannerLink = $banner->redirect_url ?? '';
            $isExternal = $bannerLink && Str::startsWith($bannerLink, ['http://', 'https://']);
            $bg = asset($banner->image_path ?? '');
            // Ensure we always have an array even if DB row still stores plain string
            $desc = is_array($banner->description)
                ? $banner->description
                : (json_decode($banner->description ?? '[]', true) ?:
                []);
        @endphp

        <div class="hero-slider-wrap">
            @if ($bannerLink)
                <a href="{{ $isExternal ? $bannerLink : url($bannerLink) }}"
                    @if ($isExternal) rel="noopener noreferrer" @endif class="banner-link">
            @endif

            <div class="hero vfx2 section-padding aosx" data-anim-down="fade-up" data-anim-up="fade-down"
                style="background-image:url('{{ $bg }}')">
                <div class="overlay"></div>
                <div class="container vfx-posabs">
                    <div class="row">
                        <div class="col-md-10 offset-md-1">
                            <div class="header-text vfx1">
                                <p class="mb-12">{{ $desc['small_title'] ?? '' }}</p>
                                <h1>{{ $desc['main_content'] ?? '' }}</h1>
                                <p>{{ $desc['bottom_content'] ?? '' }}</p>
                                <button type="button" class="btn btn-warning btn-lg explore-btn"
                                    style="padding: 12px 32px; font-size: 18px; font-weight: 600; text-transform: uppercase;
                                           letter-spacing: 1px; border-radius: 50px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);
                                           transition: all 0.3s ease;">
                                    Explore
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if ($bannerLink)
                </a>
            @endif
        </div>
    @endif
    <!--Hero Section Ends-->

    <!--search section starts-->
    <div class="container">
        <div class="row">
            <div class="col-md-12">

                {{-- {{ html()->form('GET', url('/properties/search'))->attributes(['class' => 'vfx_hero_form_area vfx2 filter bg-cb', 'id' => 'search', 'role' => 'form', 'style' => 'max-width:1120px;margin:0 auto;'])->open() }} --}}
                {{ html()->form('GET', url('/properties/search'))->attributes(['class' => 'vfx_hero_form_area vfx2 filter', 'id' => 'search', 'role' => 'form', 'style' => 'margin:0 auto;'])->open() }}
                <style>
                    .vfx-search-row .input-group {
                        border-radius: 10px;
                        box-shadow: 0 1px 6px rgba(0, 0, 0, 0.04);
                        margin-bottom: 0.5rem;
                        min-height: 48px;
                        display: flex;
                        flex-wrap: nowrap;
                        align-items: stretch;
                    }

                    .vfx-search-row .input-group .input-group-text {
                        background: #fff;
                        border: none;
                        padding: 0 12px;
                        font-size: 1.2rem;
                        color: #D8232A;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        height: 48px;
                        width: 48px;
                        margin: 0;
                        border-radius: 10px 0 0 10px;
                        box-shadow: 0 1px 4px rgba(216, 35, 42, 0.07);
                        transition: background 0.2s, color 0.2s;
                        flex-shrink: 0;
                    }

                    .vfx-search-row .input-group .input-group-text i {
                        margin: 0;
                        font-size: 1.15rem;
                        color: #D8232A;
                        transition: color 0.2s;
                        vertical-align: middle;
                    }

                    /* .vfx-search-row .input-group:focus-within .input-group-text {
                                                                                background: #D8232A;
                                                                                color: #fff;
                                                                            }
                                                                            .vfx-search-row .input-group:focus-within .input-group-text i {
                                                                                color: #fff;
                                                                            } */
                    .vfx-search-row .form-select,
                    .vfx-search-row .form-control {
                        border: none;
                        background: transparent;
                        box-shadow: none;
                        font-size: 1rem;
                        height: 48px;
                        padding-left: 0;
                        border-radius: 0 10px 10px 0;
                    }

                    .vfx-search-row .form-select:focus,
                    .vfx-search-row .form-control:focus {
                        box-shadow: none;
                        outline: none;
                        background: #fff;
                    }

                    .vfx-search-row .input-group:focus-within {
                        box-shadow: 0 2px 8px rgba(216, 35, 42, 0.10);
                        background: #fff;
                    }

                    .vfx-search-row .btn.vfx3 {
                        border-radius: 10px;
                        font-weight: 700;
                        font-size: 1.1rem;
                        box-shadow: 0 2px 8px rgba(216, 35, 42, 0.08);
                        background: #D8232A;
                        color: #fff;
                        transition: background 0.2s;
                        height: 48px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    }

                    .vfx-search-row .btn.vfx3 i {
                        margin-right: 6px;
                        font-size: 1.1rem;
                    }

                    .search-button {
                        border-radius: 10px;
                        /* font-weight: 700; */
                        font-size: 1.0rem;
                        box-shadow: 0 2px 8px rgba(216, 35, 42, 0.08);
                        background: #D8232A;
                        color: #fff;
                        transition: background 0.2s;
                        height: 45px;
                        /* display: flex;
                                                                            align-items: center;
                                                                            justify-content: center; */
                    }
                </style>
                <div class="row justify-content-center align-items-center py-3 px-2 vfx-search-row aosx"
                    data-anim-down="fade-up" data-anim-up="fade-down"
                    style="background: #fff; border-radius: 18px; box-shadow: 0 2px 16px rgba(0,0,0,0.06);">
                    <div class="col-12 mb-2">
                        <h3 class="text-center text-muted mb-2"
                            style="font-weight:700;font-size:2rem;letter-spacing:0.5px;">Find your perfect <span
                                class="text-danger">workspace</span></h3>
                        <div class="vfx-type-tabs text-center mb-3">
                            <ul class="type-tabs-list"
                                style="list-style:none;padding:0;margin:0;display:inline-flex;flex-wrap:wrap;gap:8px;">
                                <li class="tab-item active" data-type-id=""
                                    style="padding:8px 18px;border-radius:8px;border:1px solid #eee;background:#f7f7f7;cursor:pointer;font-weight:600;color:#D8232A;transition:all 0.2s;box-shadow:0 1px 4px rgba(0,0,0,0.03);">
                                    <i class="fa fa-th-large mr-1"></i> All
                                </li>
                                @foreach (\App\Type::where('status', 1)->orderby('type_name')->get() as $tab_type)
                                    <li class="tab-item" data-type-id="{{ $tab_type->id }}"
                                        style="padding:8px 18px;border-radius:8px;border:1px solid #eee;background:transparent;cursor:pointer;font-weight:600;color:#333;transition:all 0.2s;">
                                        <i class="{{ $tab_type->icon ? $tab_type->icon : 'fa fa-building' }} mr-1"></i>
                                        {{ $tab_type->type_name }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <!-- Start: Dynamic Filters for Residential Types -->
                        <style>
                            /* Active state for property type tabs */
                            .type-tabs-list .tab-item.active {
                                background: #f7f7f7 !important;
                                color: #D8232A !important;
                                border-color: #eee !important;
                                box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06) !important;
                            }

                            /* Filters Card */
                            .res-filters-card {
                                display: none;
                                background: linear-gradient(180deg, #ffffff, #f9fafb);
                                border: 1px solid #eee;
                                border-radius: 14px;
                                padding: 16px;
                                max-width: 720px;
                                margin: 8px auto 0 auto;
                                box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
                                transition: box-shadow .25s ease;
                                /* Ensure dropdowns inside can overlap next row */
                                position: relative;
                                z-index: 1051;
                                /* above form controls below */
                            }

                            @keyframes resFiltersIn {
                                from {
                                    opacity: 0;
                                    transform: translateY(-6px);
                                }

                                to {
                                    opacity: 1;
                                    transform: none;
                                }
                            }

                            .res-filters-card.show {
                                display: block;
                                animation: resFiltersIn .28s ease both;
                            }

                            .res-filters-card:hover {
                                box-shadow: 0 10px 24px rgba(0, 0, 0, 0.10);
                            }

                            .res-filters-row {
                                display: flex;
                                gap: 16px;
                                flex-wrap: wrap;
                                align-items: center;
                                justify-content: center;
                            }

                            .res-filter {
                                min-width: 160px;
                            }

                            .res-filter label {
                                display: block;
                                font-weight: 600;
                                color: #444;
                                margin-bottom: 8px;
                                font-size: 14px;
                            }

                            .res-filter label i {
                                color: #D8232A !important;
                                margin-right: 6px;
                                font-size: 16px;
                                vertical-align: -1px;
                            }

                            .res-filter select {
                                width: 100%;
                                padding: 10px 12px;
                                border: 1px solid #ddd;
                                border-radius: 12px;
                                background: #fff;
                                font-size: 14px;
                                box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
                                transition: border-color .2s ease;
                                outline: none;
                                position: relative;
                                /* create local stacking context for native UI */
                                z-index: 1;
                            }

                            /* Do not clip children in the search row */
                            .vfx-search-row {
                                overflow: visible !important;
                                position: relative;
                            }

                            .res-filter select:focus {
                                border-color: #1e88e5;
                            }

                            @media (max-width: 576px) {
                                .res-filters-card {
                                    padding: 12px;
                                }

                                .res-filter {
                                    min-width: 140px;
                                }
                            }
                        </style>

                        <div id="res-filters" class="res-filters-card" aria-hidden="true">
                            <div class="res-filters-row">
                                <div class="res-filter">
                                    <label for="filter-bedrooms"><i class="fa fa-bed"></i>Bedrooms</label>
                                    <select id="filter-bedrooms" name="bedrooms">
                                        <option value="">Any</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                                <div class="res-filter">
                                    <label for="filter-bathrooms"><i class="fa fa-bath"></i>Bathrooms</label>
                                    <select id="filter-bathrooms" name="bathrooms">
                                        <option value="">Any</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <script>
                            (function() {
                                const tabs = document.querySelectorAll('.type-tabs-list .tab-item');
                                const resFilters = document.getElementById('res-filters');
                                const hiddenTypeSelect = document.querySelector('select[name="type_id"]');
                                const residentialNames = ['APARTMENT', 'VILLA'];

                                function setActive(tab) {
                                    tabs.forEach(t => t.classList.remove('active'));
                                    tab.classList.add('active');
                                }

                                function clearResFilters() {
                                    const bed = document.getElementById('filter-bedrooms');
                                    const bath = document.getElementById('filter-bathrooms');
                                    if (bed) bed.value = '';
                                    if (bath) bath.value = '';
                                }

                                function toggleFiltersByName(typeName) {
                                    const name = (typeName || '').trim().toUpperCase();
                                    const shouldShow = residentialNames.includes(name);
                                    if (shouldShow) {
                                        resFilters.classList.add('show');
                                        resFilters.setAttribute('aria-hidden', 'false');
                                    } else {
                                        resFilters.classList.remove('show');
                                        resFilters.setAttribute('aria-hidden', 'true');
                                        // Clear selections when hidden
                                        clearResFilters();
                                    }
                                }

                                tabs.forEach(tab => {
                                    tab.addEventListener('click', function() {
                                        setActive(this);
                                        // Update hidden select value so form submits the type id
                                        if (hiddenTypeSelect) {
                                            hiddenTypeSelect.value = this.getAttribute('data-type-id') || '';
                                        }
                                        // Decide filter visibility by displayed name
                                        const text = this.textContent || '';
                                        // Always clear on tab change to avoid storing previous picks
                                        clearResFilters();
                                        toggleFiltersByName(text);
                                    });
                                });

                                // On load: ensure the first active tab state controls filters
                                const initialActive = document.querySelector('.type-tabs-list .tab-item.active');
                                if (initialActive) {
                                    toggleFiltersByName(initialActive.textContent || '');
                                }
                            })();
                        </script>
                        <!-- End: Dynamic Filters for Residential Types -->
                    </div>

                    <div class="col-xl-2 col-lg-3 col-sm-6 mb-2 pr-lg-0" hidden>
                        <div class="input-group align-items-center">
                            <span class="input-group-text"><i class="fa fa-list"></i></span>
                            <select name="type_id" class="form-select vfx_hero_form_area_input vfx-custom-select-area">
                                <option value="">{{ trans('words.property_type') }}</option>
                                @foreach (\App\Type::where('status', 1)->orderby('type_name')->get() as $type_data)
                                    <option value="{{ $type_data->id }}">{{ $type_data->type_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-3 col-sm-6 mb-2 pr-lg-0">
                        <div class="input-group align-items-center">
                            <span class="input-group-text"><i class="fa fa-map-marker"></i></span>
                            <select name="location_id" class="form-select vfx_hero_form_area_input vfx-custom-select-area"
                                onchange="handleCityChange(this);">
                                <option value="">{{ trans('words.select_city') }}</option>
                                @foreach (\App\Location::where('status', 1)->orderby('name')->get() as $location_data)
                                    {{-- check city_id in cookie --}}
                                    @if (isset($_COOKIE['city_id']) && $_COOKIE['city_id'] == $location_data->id)
                                        <option value="{{ $location_data->id }}" selected>{{ $location_data->name }}
                                        </option>
                                    @else
                                        <option value="{{ $location_data->id }}">{{ $location_data->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-3 col-sm-12 pr-lg-0">
                        <div class="input-group align-items-center">
                            <span class="input-group-text"><i class="fa fa-map-pin"></i></span>
                            @php
                                $selectedLocationId = request('location_id', $_COOKIE['city_id'] ?? null);
                                $selectedCityId = request('city_id');
                                $localitiesQuery = \App\City::where('status', 1);
                                if (!empty($selectedLocationId)) {
                                    $localitiesQuery->where('location_id', $selectedLocationId);
                                }
                                $localities = $localitiesQuery->orderBy('name')->get();
                            @endphp
                            <select name="city_id" class="form-select vfx_hero_form_area_input vfx-custom-select-area">
                                <option value="">Select locality</option>
                                @foreach ($localities as $city)
                                    <option value="{{ $city->id }}"
                                        {{ (string) $selectedCityId === (string) $city->id ? 'selected' : '' }}>
                                        {{ $city->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <script>
                        function handleCityChange(selectElement) {
                            const cityId = selectElement.value;

                            if (!cityId) return; // Prevent empty values

                            // Set or update the cookie
                            document.cookie = `city_id=${cityId}; path=/; max-age=${60 * 60 * 24 * 30}`; // Expires in 30 days
                            location.reload();
                        }
                    </script>
                    <div class="col-xl-2 col-lg-3 col-sm-6 mb-2 pr-lg-0">
                        <div class="input-group align-items-center">
                            <span class="input-group-text"><i class="fa fa-bullseye"></i></span>
                            <select name="purpose" class="form-select vfx_hero_form_area_input vfx-custom-select-area">
                                <option value="">{{ trans('words.purpose') ?? 'Purpose' }}</option>
                                <option value="Buy">Buy</option>
                                <option value="Rent">Rent</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-xl-2 col-lg-3 col-sm-12 mb-2">
                        <button class="btn search-button" type="submit">
                            {{ trans('words.search_property') }}
                        </button>
                    </div>
                </div>
                {{ html()->form()->close() }}
            </div>
        </div>
    </div>
    <!--search section ends-->

    <!-- Top banner Section -->
    {{-- @if (get_web_banner('home_top') != '')
        <div class="add_banner_section pb-0 mb-20">
            <div class="container">
                <div class="row">
                    <h3 class="advertisment-title title">New Launch Offer</h3>
                    <div class="col-md-12 advertisment">
                        {!! stripslashes(get_web_banner('home_top')) !!}
                    </div>
                </div>
            </div>
        </div>
    @endif --}}
    <!-- Top banner Section -->

    {{-- Top Ads Section --}}
    @if (count($top_ads) > 0)
        <div class="container">
            <div class="top-ads-slider-container aosx" data-anim-down="fade-up" data-anim-up="fade-down">
                <div class="swiper top-ads-swiper">
                    <div class="swiper-wrapper">
                        @foreach ($top_ads as $ad)
                            <div class="swiper-slide">
                                <a href="{{ $ad->redirect_url }}">
                                    <img src="{{ \URL::to($ad->image_path) }}" alt="Top Ads" title="Top Ads"
                                        class="top-ads-image" />
                                </a>
                            </div>
                        @endforeach
                    </div>
                    <!-- Add Pagination -->
                    <div class="swiper-pagination top-ads-pagination"></div>
                    <!-- Add Navigation -->
                    <div class="swiper-button-prev top-ads-prev"></div>
                    <div class="swiper-button-next top-ads-next"></div>
                </div>
            </div>

            <style>
                .top-ads-slider-container {
                    padding: 20px 0;
                    position: relative;
                }

                .top-ads-swiper {
                    width: 100%;
                    border-radius: 12px;
                    overflow: hidden;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                }

                .top-ads-image {
                    width: 100%;
                    height: auto;
                    display: block;
                    /* object-fit: cover; */
                    /* aspect-ratio: 16/6; */
                }

                .top-ads-pagination {
                    position: absolute;
                    bottom: 10px !important;
                }

                .top-ads-prev,
                .top-ads-next {
                    color: #fff !important;
                    background: rgba(0, 0, 0, 0.3);
                    border-radius: 50%;
                    width: 40px !important;
                    height: 40px !important;
                    transition: background 0.3s ease;
                }

                .top-ads-prev:hover,
                .top-ads-next:hover {
                    background: rgba(0, 0, 0, 0.5);
                }

                .top-ads-prev:after,
                .top-ads-next:after {
                    font-size: 18px !important;
                }

                @media (max-width: 768px) {
                    /*.top-ads-image {*/
                    /*    aspect-ratio: 16/9;*/
                    /*}*/

                    .top-ads-prev,
                    .top-ads-next {
                        width: 32px !important;
                        height: 32px !important;
                    }

                    .top-ads-prev:after,
                    .top-ads-next:after {
                        font-size: 16px !important;
                    }
                }
            </style>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    new Swiper('.top-ads-swiper', {
                        slidesPerView: 1,
                        spaceBetween: 0,
                        loop: true,
                        autoplay: {
                            delay: 3000,
                            disableOnInteraction: false,
                            pauseOnMouseEnter: true
                        },
                        effect: 'slide',
                        speed: 600,
                        grabCursor: true,
                        watchOverflow: true,
                        pagination: {
                            el: '.top-ads-pagination',
                            clickable: true,
                            dynamicBullets: true
                        },
                        navigation: {
                            nextEl: '.top-ads-next',
                            prevEl: '.top-ads-prev',
                        },
                        breakpoints: {
                            320: {
                                touchRatio: 1.5,
                                speed: 300
                            },
                            768: {
                                touchRatio: 1,
                                speed: 400
                            },
                            1024: {
                                touchRatio: 1,
                                speed: 600
                            }
                        },
                        on: {
                            init: function() {
                                this.el.addEventListener('mouseenter', () => {
                                    this.autoplay.stop();
                                });
                                this.el.addEventListener('mouseleave', () => {
                                    this.autoplay.start();
                                });
                            }
                        }
                    });
                });
            </script>
        </div>
    @endif
    {{-- Top Ads Section --}}


    <!--Latest Property Starts-->
    {{-- <div class="vfx-trending-places bg-cb pb-30 pt-20"> --}}
    <div class="vfx-trending-places pb-30 pt-20 aosx" data-anim-down="slide-left" data-anim-up="slide-right"
        data-stagger=".swiper-wrapper > .swiper-slide">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title vid-item-section mb-15">
                        {{-- <h2>{{ trans('words.latest_property') }}</h2> --}}
                        <div class="text-center">
                            <h1 class="mb-0">Your Dream Home Awaits</h1>
                            <p>Be the first to discover our freshly added properties.<br>We've curated a collection of
                                stunning homes waiting for you to make your own.</p>

                        </div>
                        <span class="view-more">
                            <a href="{{ URL::to('latest') }}" title="view all">{{ trans('words.view_all') }}<svg
                                    xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                    viewBox="0 0 512 512" style="vertical-align: text-top">
                                    <path fill="none" stroke="currentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="60" d="m184 112l144 144l-144 144"></path>
                                </svg></a>
                        </span>
                    </div>
                </div>
                <div class="swiper-container vfx-latest-property-wrap">
                    <div class="swiper-wrapper">

                        @foreach ($latest_list as $latest_data)
                            <div class="swiper-slide">
                                <div class="vfx-single-property-box-area">
                                    <div class="vfx-property-item"> <a class="vfx-property-img"
                                            href="{{ URL::to('properties/' . $latest_data->slug . '/' . $latest_data->id) }}"
                                            title="{{ stripslashes($latest_data->title) }}"><img
                                                src="{{ \URL::to('/' . $latest_data->image) }}" alt="image"
                                                title="image">
                                        </a>
                                        <ul class="vfx-feature-text">
                                            @if ($latest_data->purpose == 'Rent')
                                                <li class="feature_cb"><span>{{ trans('words.rent') }}</span></li>
                                            @else
                                                <li class="feature_or"><span>{{ trans('words.sale') }}</span></li>
                                            @endif
                                            @if ($latest_data->verified == 'YES')
                                                <li class="feature_cb verified_item"><i class="fa fa-check 1"
                                                        data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="{{ trans('words.verified') }}"></i></li>
                                            @endif
                                        </ul>
                                        <div class="vfx-property-author-wrap">
                                            <p class="text-tlt">{{ $latest_data->types->type_name }}</p>
                                            <ul class="vfx-save-btn">

                                                <li data-toggle="tooltip" data-placement="top" title=""
                                                    data-original-title="Set Favourite"
                                                    class="favourite_property favourite_title_id{{ $latest_data->id }}"
                                                    data-id="{{ $latest_data->id }}">
                                                    @if (check_favourite('Property', $latest_data->id, isset(Auth::user()->id) ? Auth::user()->id : ''))
                                                        <a href="Javascript:void(0);" title="fav"><i
                                                                class="fa fa-heart favourite_icon_id{{ $latest_data->id }}"></i></a>
                                                    @else
                                                        <a href="Javascript:void(0);" title="fav"><i
                                                                class="fa fa-heart-o favourite_icon_id{{ $latest_data->id }}"></i></a>
                                                    @endif
                                                </li>

                                            </ul>
                                        </div>
                                    </div>
                                    <div class="vfx-property-title-box-area">
                                        <h4><a href="{{ URL::to('properties/' . $latest_data->slug . '/' . $latest_data->id) }}"
                                                title="{{ stripslashes($latest_data->title) }}">{{ Str::limit(stripslashes($latest_data->title), 30) }}</a>
                                        </h4>
                                        <div class="vfx-property-location"
                                            style="display: flex; justify-content: space-between; width: 100%;">
                                            <div>
                                                <i class="fa fa-map-marker"></i>
                                                @if (isset($latest_data->locations->name) and $latest_data->locations->name != '')
                                                    {{ $latest_data->locations->name }}, {{ $latest_data->city->name }}
                                                @else
                                                    {{ Str::limit(stripslashes($latest_data->address), 40) }}
                                                @endif
                                            </div>
                                            <div>
                                                {{ post_views_count($latest_data->id, 'Property') . ' views' }}
                                            </div>
                                        </div>
                                        <div class="trending-bottom">
                                            <div class="trend-left float-left">
                                                <div class="vfx-property-author-wrap">
                                                    <a href="{{ URL::to('properties/owner/' . $latest_data->user_id) }}"
                                                        class="property-author" title="user profile">

                                                        @if ($latest_data->users->user_image)
                                                            <img src="{{ \URL::to('upload/' . $latest_data->users->user_image) }}"
                                                                alt="user_image"
                                                                title="{{ stripslashes($latest_data->title) }}">
                                                        @else
                                                            <img src="{{ \URL::to('site_assets/images/user-default.jpg') }}"
                                                                alt="user" title="title">
                                                        @endif

                                                        <span>{{ $latest_data->users->name }}</span>
                                                    </a>
                                                </div>
                                            </div>
                                            <a href="{{ URL::to('properties/' . $latest_data->slug . '/' . $latest_data->id) }}"
                                                class="vfx-trend-right float-right"
                                                title="{{ stripslashes($latest_data->title) }}">
                                                <div class="vfx-trend-open-price">
                                                    {{ html_entity_decode(getCurrencySymbols(getcong('currency_code'))) }}{{ number_format($latest_data->price) }}
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="vfx-latest-property-pagination"></div>
            </div>
        </div>
    </div>
    <!--Latest Property Ends-->

    <!-- Side banner Section -->
    {{-- @if (get_web_banner('home_side') != '') --}}
    <div class="add_banner_section pb-0 mb-20 aosx" data-anim-down="fade-up" data-anim-up="fade-down">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-lg-6 col-sm-12 text-center">
                    {{-- <h3 class="advertisment-title title">Special Launch Price</h3> --}}
                    {{-- <div class="col-md-12 advertisment"> --}}
                    <div class="col-md-12">
                        {{-- {!! stripslashes(get_web_banner('home_side_one')) !!} --}}
                        {!! stripslashes(get_web_advertisement('home', 'right')) !!}
                    </div>
                </div>
                <div class="col-md-12 col-lg-6 col-sm-12 text-center">
                    {{-- <h3 class="advertisment-title title">Special Launch Price</h3> --}}
                    {{-- <div class="col-md-12 advertisment"> --}}
                    <div class="col-md-12">
                        {{-- {!! stripslashes(get_web_banner('home_side_two')) !!} --}}
                        {!! stripslashes(get_web_advertisement('home', 'left')) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- @endif --}}
    <!-- Side banner Section -->

    <!--High-Demand Properties Property Starts-->
    @if (count($trending_list) > 0)
        {{-- <div class="vfx-trending-places bg-cb pb-30 pt-20"> --}}
        <div class="vfx-trending-places pb-30 pt-20 aosx" data-anim-down="slide-left" data-anim-up="slide-right"
            data-stagger=".swiper-wrapper > .swiper-slide">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="section-title vid-item-section mb-15">
                            {{-- <h2>{{ trans('words.high_demand_properties_heading') }}</h2> --}}
                            <div class="text-center">
                                <h1 class="mb-0">Our Most Desirable Properties</h1>
                                <p>Discover the homes everyone is talking about.<br>We've curated a list of our most
                                    exclusive and popular listings that offer the very best in location and lifestyle.</p>


                            </div>
                            <span class="view-more">
                                <a href="{{ URL::to('popular') }}" title="popular">{{ trans('words.view_all') }}<svg
                                        xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                        viewBox="0 0 512 512" style="vertical-align: text-top">
                                        <path fill="none" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="60" d="m184 112l144 144l-144 144">
                                        </path>
                                    </svg></a>
                            </span>
                        </div>
                    </div>
                    <div class="swiper-container vfx-popular-property-wrap">
                        <div class="swiper-wrapper">

                            @foreach ($trending_list as $trending_data)
                                @php
                                    $property_info = \App\Property::find($trending_data->post_id);
                                @endphp
                                <div class="swiper-slide">
                                    <div class="vfx-single-property-box-area">
                                        <div class="vfx-property-item"> <a class="vfx-property-img"
                                                href="{{ URL::to('properties/' . $property_info->slug . '/' . $property_info->id) }}"
                                                title="{{ stripslashes($property_info->title) }}"><img
                                                    src="{{ \URL::to('/' . $property_info->image) }}" alt="image"
                                                    title="image"> </a>
                                            <ul class="vfx-feature-text">
                                                @if ($property_info->purpose == 'Rent')
                                                    <li class="feature_cb"><span>{{ trans('words.rent') }}</span></li>
                                                @else
                                                    <li class="feature_or"><span>{{ trans('words.sale') }}</span></li>
                                                @endif

                                                @if ($property_info->verified == 'YES')
                                                    <li class="feature_cb verified_item"><i class="fa fa-check 1"
                                                            data-toggle="tooltip" data-placement="top" title=""
                                                            data-original-title="{{ trans('words.verified') }}"></i></li>
                                                @endif
                                            </ul>
                                            <div class="vfx-property-author-wrap">
                                                <p class="text-tlt">{{ $property_info->types->type_name }}</p>
                                                <ul class="vfx-save-btn">

                                                    <li data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="Set Favourite"
                                                        class="favourite_property favourite_title_id{{ $property_info->id }}"
                                                        data-id="{{ $property_info->id }}">
                                                        @if (check_favourite('Property', $property_info->id, isset(Auth::user()->id) ? Auth::user()->id : ''))
                                                            <a href="Javascript:void(0);" title="view"><i
                                                                    class="fa fa-heart favourite_icon_id{{ $property_info->id }}"></i></a>
                                                        @else
                                                            <a href="Javascript:void(0);" title="view"><i
                                                                    class="fa fa-heart-o favourite_icon_id{{ $property_info->id }}"></i></a>
                                                        @endif
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                        <div class="vfx-property-title-box-area">
                                            <h4><a href="{{ URL::to('properties/' . $property_info->slug . '/' . $property_info->id) }}"
                                                    title="{{ stripslashes($property_info->title) }}">{{ Str::limit(stripslashes($property_info->title), 30) }}</a>
                                            </h4>
                                            <div class="vfx-property-location"
                                                style="display: flex; justify-content: space-between; width: 100%;">
                                                <div>
                                                    <i class="fa fa-map-marker"></i>

                                                    @if (isset($property_info->locations->name) and $property_info->locations->name != '')
                                                        {{ $property_info->locations->name }},
                                                        {{ $property_info->city->name }}
                                                    @else
                                                        {{ Str::limit(stripslashes($property_info->address), 40) }}
                                                    @endif
                                                </div>

                                                <div>
                                                    {{ post_views_count($latest_data->id, 'Property') . ' views' }}
                                                </div>
                                            </div>
                                            <div class="trending-bottom">
                                                <div class="trend-left float-left">
                                                    <div class="vfx-property-author-wrap">
                                                        <a href="{{ URL::to('properties/owner/' . $property_info->user_id) }}"
                                                            class="property-author">

                                                            @if ($property_info->users->user_image)
                                                                <img src="{{ \URL::to('upload/' . $property_info->users->user_image) }}"
                                                                    alt="user_image"
                                                                    title="{{ stripslashes($property_info->title) }}">
                                                            @else
                                                                <img src="{{ \URL::to('site_assets/images/user-default.jpg') }}"
                                                                    alt="user_image"
                                                                    title="{{ stripslashes($property_info->title) }}">
                                                            @endif

                                                            <span>{{ $property_info->users->name }}</span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <a href="{{ URL::to('properties/' . $property_info->slug . '/' . $property_info->id) }}"
                                                    class="vfx-trend-right float-right"
                                                    title="{{ stripslashes($property_info->title) }}">
                                                    <div class="vfx-trend-open-price">
                                                        {{ html_entity_decode(getCurrencySymbols(getcong('currency_code'))) }}{{ number_format($property_info->price) }}
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach


                        </div>
                    </div>
                    <div class="vfx-popular-property-pagination"></div>
                </div>
            </div>
        </div>
    @endif
    <!--High-Demand Properties Property Ends-->

    <!--Latest Property Starts-->
    {{-- <div class="vfx-trending-places bg-cb pb-30 pt-20">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title vid-item-section mb-15">
                        <h2>Explore Real Estate in Popular Indian Cities</h2>
                        <span class="view-more">
                            <a href="{{ URL::to('latest') }}" title="view all">{{ trans('words.view_all') }}<svg
                                    xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                    viewBox="0 0 512 512" style="vertical-align: text-top">
                                    <path fill="none" stroke="currentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="60" d="m184 112l144 144l-144 144"></path>
                                </svg></a>
                        </span>
                    </div>
                </div>
                @foreach ($latest_list as $latest_data)
                    <div class="col-md-3">
                        <div class="vfx-single-property-box-area">
                            <div class="vfx-property-item"> <a class="vfx-property-img"
                                    href="{{ URL::to('properties/' . $latest_data->slug . '/' . $latest_data->id) }}"
                                    title="{{ stripslashes($latest_data->title) }}"><img
                                        src="{{ \URL::to('/' . $latest_data->image) }}" alt="image" title="image">
                                </a>
                                <ul class="vfx-feature-text">
                                    @if ($latest_data->purpose == 'Rent')
                                        <li class="feature_cb"><span>{{ trans('words.rent') }}</span></li>
                                    @else
                                        <li class="feature_or"><span>{{ trans('words.sale') }}</span></li>
                                    @endif
                                    @if ($latest_data->verified == 'YES')
                                        <li class="feature_cb verified_item"><i class="fa fa-check 1"
                                                data-toggle="tooltip" data-placement="top" title=""
                                                data-original-title="{{ trans('words.verified') }}"></i></li>
                                    @endif
                                </ul>
                                <div class="vfx-property-author-wrap">
                                    <p class="text-tlt">{{ $latest_data->types->type_name }}</p>
                                    <ul class="vfx-save-btn">

                                        <li data-toggle="tooltip" data-placement="top" title=""
                                            data-original-title="Set Favourite"
                                            class="favourite_property favourite_title_id{{ $latest_data->id }}"
                                            data-id="{{ $latest_data->id }}">
                                            @if (check_favourite('Property', $latest_data->id, isset(Auth::user()->id) ? Auth::user()->id : ''))
                                                <a href="Javascript:void(0);" title="fav"><i
                                                        class="fa fa-heart favourite_icon_id{{ $latest_data->id }}"></i></a>
                                            @else
                                                <a href="Javascript:void(0);" title="fav"><i
                                                        class="fa fa-heart-o favourite_icon_id{{ $latest_data->id }}"></i></a>
                                            @endif
                                        </li>

                                    </ul>
                                </div>
                            </div>
                            <div class="vfx-property-title-box-area">
                                <h4><a href="{{ URL::to('properties/' . $latest_data->slug . '/' . $latest_data->id) }}"
                                        title="{{ stripslashes($latest_data->title) }}">{{ Str::limit(stripslashes($latest_data->title), 30) }}</a>
                                </h4>
                                <div class="vfx-property-location"> <i class="fa fa-map-marker"></i>
                                    <p>
                                        @if (isset($latest_data->locations->name) and $latest_data->locations->name != '')
                                            {{ $latest_data->locations->name }}
                                        @else
                                            {{ Str::limit(stripslashes($latest_data->address), 40) }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                <div class="vfx-latest-property-pagination"></div>
            </div>
        </div>
    </div> --}}


    <!--Latest Property Ends-->

    <!--Category section starts-->
    <div class="vfx-team-section-area bg-cb-gra pb-20 pt-20 aosx" data-anim-down="fade-up" data-anim-up="fade-down"
        data-stagger=".swiper-wrapper > .swiper-slide">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title vid-item-section mb-15">
                        <h2>{{ trans('words.property_type') }}</h2>
                        <span class="view-more">
                            <a href="{{ URL::to('types') }}" title="types">{{ trans('words.view_all') }}<svg
                                    xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                    viewBox="0 0 512 512" style="vertical-align: text-top">
                                    <path fill="none" stroke="currentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="60" d="m184 112l144 144l-144 144">
                                    </path>
                                </svg></a>
                        </span>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="vfx-team-wrapper swiper-container">
                        <div class="swiper-wrapper">
                            @foreach ($type_list as $type_data)
                                <div class="swiper-slide">
                                    <div class="vfx-single-team-member vfx-cat-item vfx2"> <a
                                            href="{{ URL::to('types/' . $type_data->type_slug . '/' . $type_data->id) }}"
                                            title="{{ $type_data->type_name }}"><img
                                                src="{{ URL::to('/' . $type_data->type_image) }}"
                                                alt="{{ $type_data->type_name }}"
                                                title="{{ $type_data->type_name }}"></a>
                                        <div class="vfx-single-team-info">
                                            <h4><a href="{{ URL::to('types/' . $type_data->type_slug . '/' . $type_data->id) }}"
                                                    title="{{ $type_data->type_name }}">{{ $type_data->type_name }}</a>
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                        <div class="slider-btn vfx2 team_next"><i class="lnr lnr-arrow-right"></i></div>
                        <div class="slider-btn vfx2 team_prev"><i class="lnr lnr-arrow-left"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--Category section starts-->

    <!-- Add banner Section -->



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Add banner Section -->
    @if (get_web_banner('home_bottom') != '')
        <div class="add_banner_section pt-0">
            <div class="container">
                <div class="row">
                    {{-- <h3 class="advertisment-title text-center w-100" style="text-align:center;width:100%">Modern Solutions for You</h3> --}}
                    {{-- <div class="col-md-12 advertisment"> --}}
                    <div class="col-md-12">
                        {{-- {!! stripslashes(get_web_banner('home_bottom')) !!} --}}
                        {!! stripslashes(get_web_advertisement('home', 'bottom')) !!}
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Property Options in Chennai moved to end of page -->
    <div class="vfx-trending-places our-story-bg-2 pb-30 mt-20 aosx" data-anim-down="slide-left"
        data-anim-up="slide-right">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title vid-item-section mb-15">
                        <div class="text-center">
                            <h1 class="mb-0">Property Options in Chennai</h1>
                        </div>
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item" role="presentation" style="font-size:18px;font-weight:600;">
                                <a class="nav-link" id="simple-tab-0" data-bs-toggle="tab" href="#simple-tabpanel-0"
                                    role="tab" aria-controls="simple-tabpanel-0" aria-selected="false">Buy</a>
                            </li>
                            <li class="nav-item" role="presentation" style="font-size:18px;font-weight:600;">
                                <a class="nav-link" id="simple-tab-1" data-bs-toggle="tab" href="#simple-tabpanel-1"
                                    role="tab" aria-controls="simple-tabpanel-1" aria-selected="false">Rent</a>
                            </li>
                            <script>
                                // Responsive default tab: Buy for desktop, Rent for mobile
                                document.addEventListener('DOMContentLoaded', function() {
                                    var buyTab = document.getElementById('simple-tab-0');
                                    var rentTab = document.getElementById('simple-tab-1');

                                    function setActiveTab(tabToActivate, tabToDeactivate) {
                                        tabToActivate.classList.add('active');
                                        tabToActivate.setAttribute('aria-selected', 'true');
                                        tabToDeactivate.classList.remove('active');
                                        tabToDeactivate.setAttribute('aria-selected', 'false');
                                    }
                                    if (buyTab && rentTab) {
                                        // Detect mobile (width <= 767)
                                        var isMobile = window.matchMedia('(max-width: 767px)').matches;
                                        if (isMobile) {
                                            setActiveTab(rentTab, buyTab);
                                        } else {
                                            setActiveTab(buyTab, rentTab);
                                        }
                                        buyTab.addEventListener('click', function() {
                                            setActiveTab(buyTab, rentTab);
                                        });
                                        rentTab.addEventListener('click', function() {
                                            setActiveTab(rentTab, buyTab);
                                        });
                                    }
                                });
                            </script>

                        </ul>
                        <div class="tab-content" id="tab-content">
                            <div class="tab-pane fade" id="simple-tabpanel-0" role="tabpanel"
                                aria-labelledby="simple-tab-0">
                                <div class="row text-left">
                                    <div class="col-lg-3">
                                        <h6 class="pt-3">Popular Residential Searches</h6>
                                        <ul>
                                            <li><a href="https://floorlocator.com/properties">Property for Sale in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">Flats in Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">Studio Apartments in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">Resale House in Chennai</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">House for Sale in Chennai</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">Villas for Sale in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">Penthouse in Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">Ready To Move Flats in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">Resale Flats in Chennai</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-lg-3">
                                        <h6 class="pt-3">Popular BHK Searches</h6>
                                        <ul>
                                            <li><a href="https://floorlocator.com/properties">1 BHK Flats in Chennai</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">2 BHK Flats in Chennai</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">3 BHK Flats in Chennai</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">4 BHK Flats in Chennai</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">1 BHK House for Sale in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">2 BHK House for Sale in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">3 BHK House for Sale in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">4 BHK House for Sale in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">1 BHK Villa for Sale in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">2 BHK Villa for Sale in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">3 BHK Villa for Sale in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">4 BHK Villa for Sale in
                                                    Chennai</a></li>
                                        </ul>
                                    </div>
                                    <div class="col-lg-3">
                                        <h6 class="pt-3">Popular Flat Searches</h6>
                                        <ul>
                                            <li><a href="https://floorlocator.com/properties">Flats for Sale in Anna
                                                    Nagar</a></li>
                                            <li><a href="https://floorlocator.com/properties">Flats for Sale in Porur</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">Flats for Sale in
                                                    Velachery</a></li>
                                            <li><a href="https://floorlocator.com/properties">Flats for Sale in
                                                    Sholinganallur</a></li>
                                            <li><a href="https://floorlocator.com/properties">Flats for Sale in
                                                    Mogappair</a></li>
                                            <li><a href="https://floorlocator.com/properties">Flats for Sale in
                                                    Nanganallur</a></li>
                                            <li><a href="https://floorlocator.com/properties">Flats for Sale in Adyar</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">Flats for Sale in
                                                    Mylapore</a></li>
                                            <li><a href="https://floorlocator.com/properties">Flats for Sale in
                                                    Medavakkam</a></li>
                                            <li><a href="https://floorlocator.com/properties">Flats for Sale in OMR</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-lg-3">
                                        <h6 class="pt-3">Popular House Searches</h6>
                                        <ul>
                                            <li><a href="https://floorlocator.com/properties">House for Sale in
                                                    Velachery</a></li>
                                            <li><a href="https://floorlocator.com/properties">House for Sale in Avadi</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">House for Sale in
                                                    Kolathur</a></li>
                                            <li><a href="https://floorlocator.com/properties">House for Sale in Porur</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">House for Sale in
                                                    Ambattur</a></li>
                                            <li><a href="https://floorlocator.com/properties">House for Sale in Anna
                                                    Nagar</a></li>
                                            <li><a href="https://floorlocator.com/properties">House for Sale in
                                                    Madipakkam</a></li>
                                            <li><a href="https://floorlocator.com/properties">House for Sale in
                                                    Pallikaranai</a></li>
                                            <li><a href="https://floorlocator.com/properties">House for Sale in
                                                    Medavakkam</a></li>
                                            <li><a href="https://floorlocator.com/properties">House for Sale in
                                                    Perambur</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade show active" id="simple-tabpanel-1" role="tabpanel"
                                aria-labelledby="simple-tab-1">
                                <div class="row text-left">
                                    <div class="col-lg-3">
                                        <h6 class="pt-3">Popular Residential Searches</h6>
                                        <ul>
                                            <li><a href="https://floorlocator.com/properties">Property for Rent in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">Flats in Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">Studio Apartments in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">Resale House in Chennai</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">House for Rent in Chennai</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">Villas for Rent in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">Penthouse in Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">Ready To Move Flats in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">Resale Flats in Chennai</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-lg-3">
                                        <h6 class="pt-3">Popular BHK Searches</h6>
                                        <ul>
                                            <li><a href="https://floorlocator.com/properties">1 BHK Flats in Chennai</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">2 BHK Flats in Chennai</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">3 BHK Flats in Chennai</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">4 BHK Flats in Chennai</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">1 BHK House for Rent in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">2 BHK House for Rent in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">3 BHK House for Rent in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">4 BHK House for Rent in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">1 BHK Villa for Rent in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">2 BHK Villa for Rent in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">3 BHK Villa for Rent in
                                                    Chennai</a></li>
                                            <li><a href="https://floorlocator.com/properties">4 BHK Villa for Rent in
                                                    Chennai</a></li>
                                        </ul>
                                    </div>
                                    <div class="col-lg-3">
                                        <h6 class="pt-3">Popular Flat Searches</h6>
                                        <ul>
                                            <li><a href="https://floorlocator.com/properties">Flats for Rent in Anna
                                                    Nagar</a></li>
                                            <li><a href="https://floorlocator.com/properties">Flats for Rent in Porur</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">Flats for Rent in
                                                    Velachery</a></li>
                                            <li><a href="https://floorlocator.com/properties">Flats for Rent in
                                                    Sholinganallur</a></li>
                                            <li><a href="https://floorlocator.com/properties">Flats for Rent in
                                                    Mogappair</a></li>
                                            <li><a href="https://floorlocator.com/properties">Flats for Rent in
                                                    Nanganallur</a></li>
                                            <li><a href="https://floorlocator.com/properties">Flats for Rent in Adyar</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">Flats for Rent in
                                                    Mylapore</a></li>
                                            <li><a href="https://floorlocator.com/properties">Flats for Rent in
                                                    Medavakkam</a></li>
                                            <li><a href="https://floorlocator.com/properties">Flats for Rent in OMR</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-lg-3">
                                        <h6 class="pt-3">Popular House Searches</h6>
                                        <ul>
                                            <li><a href="https://floorlocator.com/properties">House for Rent in
                                                    Velachery</a></li>
                                            <li><a href="https://floorlocator.com/properties">House for Rent in Avadi</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">House for Rent in
                                                    Kolathur</a></li>
                                            <li><a href="https://floorlocator.com/properties">House for Rent in Porur</a>
                                            </li>
                                            <li><a href="https://floorlocator.com/properties">House for Rent in
                                                    Ambattur</a></li>
                                            <li><a href="https://floorlocator.com/properties">House for Rent in Anna
                                                    Nagar</a></li>
                                            <li><a href="https://floorlocator.com/properties">House for Rent in
                                                    Madipakkam</a></li>
                                            <li><a href="https://floorlocator.com/properties">House for Rent in
                                                    Pallikaranai</a></li>
                                            <li><a href="https://floorlocator.com/properties">House for Rent in
                                                    Medavakkam</a></li>
                                            <li><a href="https://floorlocator.com/properties">House for Rent in
                                                    Perambur</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <span class="vfx-scroll-top-btn"><i class="lnr lnr-arrow-up"></i></span>


    <!--Page Wrapper ends-->
@endsection

@push('scripts')
    <script>
        // Initialize hero Swiper autoplay slider
        document.addEventListener('DOMContentLoaded', function() {
            'use strict';
            if (typeof Swiper !== 'undefined' && document.querySelector('.hero-swiper')) {
                new Swiper('.hero-swiper', {
                    loop: true,
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false,
                    },
                    effect: 'fade',
                    fadeEffect: {
                        crossFade: true
                    },
                    pagination: {
                        el: '.hero-swiper-pagination',
                        clickable: true,
                    },
                    navigation: {
                        nextEl: '.hero-swiper-next',
                        prevEl: '.hero-swiper-prev',
                    },
                    speed: 800,
                    allowTouchMove: true
                });
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            // Type tabs: clicking a tab sets the type_id value (supports select or hidden input)
            var tabs = document.querySelectorAll('.vfx-type-tabs .tab-item');
            var typeSelect = document.querySelector('select[name="type_id"]');
            var typeInput = document.querySelector('input[name="type_id"]');
            var $typeSelect = (window.jQuery && typeSelect) ? jQuery(typeSelect) : null;
            // purpose select
            var purposeSelect = document.querySelector('select[name="purpose"]');
            var $purposeSelect = (window.jQuery && purposeSelect) ? jQuery(purposeSelect) : null;
            // URL to fetch purpose list (server route)
            var getPurposeUrl = "{{ url('/properties/get-purpose-list') }}";

            if (tabs.length && (typeSelect || typeInput)) {
                tabs.forEach(function(tab) {
                    tab.addEventListener('click', function() {
                        tabs.forEach(function(t) {
                            t.classList.remove('active');
                            t.style.background = 'transparent';
                            t.style.color = '#333';
                        });
                        tab.classList.add('active');
                        tab.style.background = '#f7f7f7';
                        tab.style.color = '#D8232A';
                        var id = tab.getAttribute('data-type-id') || '';

                        if (typeSelect) {
                            // set native select value and notify plugin
                            try {
                                typeSelect.value = id;
                                if ($typeSelect && typeof $typeSelect.niceSelect === 'function') {
                                    $typeSelect.val(id);
                                    $typeSelect.trigger('change');
                                    // refresh the nice-select display
                                    $typeSelect.niceSelect('update');
                                } else {
                                    // dispatch change event for vanilla listeners
                                    var evt = new Event('change', {
                                        bubbles: true
                                    });
                                    typeSelect.dispatchEvent(evt);
                                }
                            } catch (e) {
                                console.error(e);
                            }
                            // After setting the type, fetch purpose options for this type and update the purpose select
                            try {
                                if (purposeSelect && getPurposeUrl) {
                                    // preserve a default placeholder
                                    var placeholder = '<option value="">Select Purpose</option>';

                                    // Special case: if 'PG' tab clicked, only show 'Rent' and skip server fetch
                                    var textLabel = (tab.textContent || '').trim().toUpperCase();
                                    if (textLabel === 'PG') {
                                        var rentOnly = placeholder +
                                            '<option value="Rent">Rent</option>';
                                        purposeSelect.innerHTML = rentOnly;
                                        // Auto-select Rent
                                        purposeSelect.value = 'Rent';
                                        // Disable select so it cannot be opened
                                        try {
                                            purposeSelect.setAttribute('disabled', 'disabled');
                                        } catch (e) {}
                                        // Ensure value submits even if select is disabled
                                        try {
                                            var hiddenId = 'purpose-hidden-autoset';
                                            var hidden = document.getElementById(hiddenId);
                                            if (!hidden) {
                                                hidden = document.createElement('input');
                                                hidden.type = 'hidden';
                                                hidden.name = 'purpose';
                                                hidden.id = hiddenId;
                                                if (purposeSelect.parentNode) {
                                                    purposeSelect.parentNode.appendChild(hidden);
                                                } else {
                                                    document.body.appendChild(hidden);
                                                }
                                            }
                                            hidden.value = 'Rent';
                                        } catch (e) {
                                            /* ignore */ }
                                        // Trigger change
                                        try {
                                            purposeSelect.dispatchEvent(new Event('change', {
                                                bubbles: true
                                            }));
                                        } catch (e) {}
                                        // Refresh niceSelect
                                        if ($purposeSelect && typeof $purposeSelect.niceSelect ===
                                            'function') {
                                            try {
                                                var $pwrap2 = $purposeSelect.next('.nice-select');
                                                if ($pwrap2.length) {
                                                    $pwrap2.remove();
                                                }
                                                $purposeSelect.val('Rent').prop('disabled', true);
                                                $purposeSelect.css('display', '');
                                                $purposeSelect.niceSelect();
                                                var $wrap = $purposeSelect.next('.nice-select');
                                                if ($wrap && $wrap.length) {
                                                    $wrap.addClass('disabled');
                                                }
                                            } catch (e) {
                                                /* ignore */ }
                                        }
                                        return;
                                    }
                                    // Not PG: re-enable select and remove hidden field if present
                                    try {
                                        purposeSelect.removeAttribute('disabled');
                                    } catch (e) {}
                                    try {
                                        var h = document.getElementById('purpose-hidden-autoset');
                                        if (h && h.parentNode) {
                                            h.parentNode.removeChild(h);
                                        }
                                    } catch (e) {
                                        /* ignore */ }
                                    if ($purposeSelect && typeof $purposeSelect.niceSelect ===
                                        'function') {
                                        try {
                                            var $pwrap3 = $purposeSelect.next('.nice-select');
                                            if ($pwrap3.length) {
                                                $pwrap3.removeClass('disabled');
                                            }
                                            $purposeSelect.prop('disabled', false);
                                        } catch (e) {
                                            /* ignore */ }
                                    }

                                    // helper: build unique options from an array of items
                                    function buildUniqueOptions(items, includePlaceholder) {
                                        var seen = {};
                                        var html = includePlaceholder ? placeholder : '';
                                        items.forEach(function(it) {
                                            var value = (it && (it.value || it.id)) || it ||
                                                '';
                                            var label = (it && (it.label || it.name || it
                                                .text)) || it || '';
                                            var key = String(value);
                                            if (!seen[key]) {
                                                seen[key] = true;
                                                html += '<option value="' + value + '">' +
                                                    label + '</option>';
                                            }
                                        });
                                        return html;
                                    }

                                    // helper: parse HTML <option> string into array of {value,label}
                                    function parseOptionsHtml(html) {
                                        var tmp = document.createElement('div');
                                        tmp.innerHTML = '<select>' + html + '</select>';
                                        var opts = tmp.querySelectorAll('option');
                                        var arr = [];
                                        opts.forEach(function(o) {
                                            arr.push({
                                                value: o.value,
                                                label: o.textContent
                                            });
                                        });
                                        return arr;
                                    }

                                    // helper: apply options and reinit nice-select safely
                                    function applyPurposeOptionsFromArray(arr, keepPlaceholder) {
                                        var html = buildUniqueOptions(arr, keepPlaceholder);
                                        purposeSelect.innerHTML = html;
                                        if ($purposeSelect && typeof $purposeSelect.niceSelect ===
                                            'function') {
                                            try {
                                                var $pwrap = $purposeSelect.next('.nice-select');
                                                if ($pwrap.length) {
                                                    $pwrap.remove();
                                                }
                                                $purposeSelect.css('display', '');
                                                $purposeSelect.niceSelect();
                                            } catch (err) {
                                                /* ignore */
                                            }
                                        }
                                    }

                                    // Use jQuery if available
                                    if (window.jQuery) {
                                        jQuery.get(getPurposeUrl, {
                                            type_id: id
                                        }, function(resp) {
                                            if (Array.isArray(resp)) {
                                                applyPurposeOptionsFromArray(resp, true);
                                            } else if (typeof resp === 'string') {
                                                if (resp.indexOf('<option') !== -1) {
                                                    var arr = parseOptionsHtml(resp);
                                                    applyPurposeOptionsFromArray(arr,
                                                        false);
                                                } else {
                                                    // plain string -> treat as single option
                                                    applyPurposeOptionsFromArray([resp],
                                                        true);
                                                }
                                            } else {
                                                // fallback
                                                purposeSelect.innerHTML = placeholder;
                                                if ($purposeSelect && typeof $purposeSelect
                                                    .niceSelect === 'function') {
                                                    try {
                                                        $purposeSelect.next('.nice-select')
                                                            .remove();
                                                        $purposeSelect.css('display', '');
                                                        $purposeSelect.niceSelect();
                                                    } catch (e) {}
                                                }
                                            }
                                        }, 'json').fail(function(xhr) {
                                            var txt = xhr.responseText || '';
                                            if (txt.indexOf('<option') !== -1) {
                                                var arr = parseOptionsHtml(txt);
                                                applyPurposeOptionsFromArray(arr, false);
                                            }
                                        });
                                    } else {
                                        // fetch fallback
                                        fetch(getPurposeUrl + '?type_id=' + encodeURIComponent(id))
                                            .then(function(r) {
                                                return r.text();
                                            })
                                            .then(function(text) {
                                                if (text.indexOf('<option') !== -1) {
                                                    var arr = parseOptionsHtml(text);
                                                    applyPurposeOptionsFromArray(arr, false);
                                                } else {
                                                    try {
                                                        var j = JSON.parse(text);
                                                        if (Array.isArray(j)) {
                                                            applyPurposeOptionsFromArray(j,
                                                                true);
                                                        } else {
                                                            purposeSelect.innerHTML =
                                                                placeholder;
                                                        }
                                                    } catch (e) {
                                                        purposeSelect.innerHTML = placeholder;
                                                    }
                                                }
                                            }).catch(function() {
                                                /* noop */
                                            });
                                    }
                                }
                            } catch (ee) {
                                console.error(ee);
                            }
                        } else if (typeInput) {
                            typeInput.value = id;
                        }
                    });
                });

                // initialize active from select/input value
                var current = (typeSelect && typeSelect.value) || (typeInput && typeInput.value) || '';
                var activeTab = document.querySelector('.vfx-type-tabs .tab-item[data-type-id="' + current + '"]');
                if (activeTab) {
                    tabs.forEach(function(t) {
                        t.classList.remove('active');
                        t.style.background = 'transparent';
                        t.style.color = '#333';
                    });
                    activeTab.classList.add('active');
                    activeTab.style.background = '#f7f7f7';
                    activeTab.style.color = '#D8232A';
                    // trigger click to load purpose options for the active tab on page load
                    try {
                        activeTab.click();
                    } catch (e) {
                        /* ignore */
                    }
                } else {
                    // no active tab found - load for first tab
                    try {
                        if (tabs[0]) tabs[0].click();
                    } catch (e) {
                        /* ignore */
                    }
                }
            }
        });
    </script>
    <script>
        // Direction-aware, replayable scroll animations (AOSX)
        (function() {
            var lastY = window.pageYOffset || document.documentElement.scrollTop || 0;
            var scrollDirection = 'down';
            var ticking = false;

            function onScroll() {
                var y = window.pageYOffset || document.documentElement.scrollTop || 0;
                var nextDir = y > lastY ? 'down' : 'up';
                if (nextDir !== scrollDirection) scrollDirection = nextDir;
                lastY = y;
                ticking = false;
            }

            window.addEventListener('scroll', function() {
                if (!ticking) {
                    window.requestAnimationFrame(onScroll);
                    ticking = true;
                }
            }, {
                passive: true
            });

            function applyAnimation(el, direction) {
                var variant = (direction === 'down') ? (el.getAttribute('data-anim-down') || 'fade-up') :
                    (el.getAttribute('data-anim-up') || 'fade-down');
                el.style.animationName = 'aosx-' + variant;
                el.classList.add('run-anim');

                // Optional stagger of children
                var staggerSel = el.getAttribute('data-stagger');
                if (staggerSel) {
                    try {
                        var children = el.querySelectorAll(staggerSel);
                        var base = 140; // slower stagger per child
                        children.forEach(function(ch, idx) {
                            ch.style.animationName = 'aosx-' + variant;
                            ch.style.animationDuration = '1300ms';
                            ch.style.animationTimingFunction = 'cubic-bezier(0.2, 0.7, 0.3, 1)';
                            ch.style.animationFillMode = 'both';
                            ch.style.animationDelay = (idx * base) + 'ms';
                            ch.classList.add('run-anim');
                        });
                    } catch (e) {}
                }
            }

            function clearAnimation(el) {
                el.classList.remove('run-anim');
                el.style.animationName = '';
            }

            var obs = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    var el = entry.target;
                    var key = (scrollDirection === 'down') ? 'playedDown' : 'playedUp';
                    if (entry.isIntersecting) {
                        el.classList.add('is-visible');
                        if (!el.dataset[key]) {
                            applyAnimation(el, scrollDirection);
                            el.dataset[key] = '1';
                        }
                    } else {
                        el.classList.remove('is-visible');
                        clearAnimation(el);
                        // Clear staggered children state
                        var staggerSel = el.getAttribute('data-stagger');
                        if (staggerSel) {
                            try {
                                el.querySelectorAll(staggerSel).forEach(function(ch) {
                                    ch.classList.remove('run-anim');
                                    ch.style.animationName = '';
                                    ch.style.animationDelay = '';
                                    ch.style.animationDuration = '';
                                    ch.style.animationTimingFunction = '';
                                    ch.style.animationFillMode = '';
                                });
                            } catch (e) {}
                        }
                        if (scrollDirection === 'down') {
                            delete el.dataset.playedUp;
                        } else {
                            delete el.dataset.playedDown;
                        }
                    }
                });
            }, {
                rootMargin: '0px 0px -15% 0px',
                threshold: 0.08
            });

            document.addEventListener('DOMContentLoaded', function() {
                var nodes = document.querySelectorAll('.aosx');
                nodes.forEach(function(n) {
                    obs.observe(n);
                });
            });
        })();
    </script>

    <style>
        /* Explore button style adjustments */
        @media (max-width: 768px) {
            .header-text .explore-btn {
                margin-left: 12px !important;
                /* small left padding so arrow won't clash */
            }

            /* Adjust swiper arrows position on small screens */
            .hero-swiper .swiper-button-prev,
            .hero-swiper .swiper-button-next {
                top: 65% !important;
                /* move arrows lower so they don't overlap button */
            }
        }

        @media (max-width: 768px) {
            .text-center h1.mb-0 {
                font-size: 1.5rem !important;
                /* smaller heading on mobile */
            }

            .text-center p {
                font-size: 0.9rem !important;
                /* smaller paragraph text */
                line-height: 1.4;
                /* tighter spacing for readability */
            }
        }
    </style>
@endpush
