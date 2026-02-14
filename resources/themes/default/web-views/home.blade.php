@extends('layouts.front-end.app')

@section('title', $web_config['company_name'].' '.translate('Book_hotels').' | '.$web_config['company_name'].' '.translate('book_tours'))

@push('css_or_js')
<meta name="robots" content="index, follow">
<meta property="og:image" content="{{$web_config['web_logo']['path']}}" />
<meta property="og:title" content="Welcome To {{$web_config['company_name']}} Home" />
<meta property="og:url" content="{{env('APP_URL')}}">
<meta name="description" content="{{ $web_config['meta_description'] }}">
<meta property="og:description" content="{{ $web_config['meta_description'] }}">
<meta property="twitter:card" content="{{$web_config['web_logo']['path']}}" />
<meta property="twitter:title" content="Welcome To {{$web_config['company_name']}} Home" />
<meta property="twitter:url" content="{{env('APP_URL')}}">
<meta property="twitter:description" content="{{ $web_config['meta_description'] }}">
<link rel="stylesheet" href="{{theme_asset(path: 'public/assets/front-end/css/home.css')}}" />
<link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/owl.carousel.min.css') }}">
<link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/owl.theme.default.min.css') }}">
<link rel="stylesheet" href="{{ theme_asset('assets/css/bootstrap-icons.min.css') }}" />

@endpush

@section('content')
<div class="__inline-61">
    <section class="hero-section" style="background: url('{{ asset('assets/front-end/img/hero/hero.png') }}') center/cover no-repeat; ">

        <div class="hero-content">
            <nav class="menu-nav">
                <ul class="menu-list">
                    <li class="menu-item active">
                        <a href="#"><img src="{{ asset('assets/front-end/img/hero/menu1.png') }}"> {{ translate('Hotels')}} </a>
                    </li>

                    <li class="menu-item">
                        <a href="#"><img src="{{ asset('assets/front-end/img/hero/menu3.png') }}">
                            {{ translate('Accommodations_&_Adventures')}} </a>
                    </li>

                    <li class="menu-item">
                        <a href="#"><img src="{{ asset('assets/front-end/img/hero/menu4.png') }}"> {{ translate('Tours_&_Attractions')}}</a>
                    </li>
                </ul>
            </nav>

            <div class="hero-text">
                <h1> {{ translate('Discover Your Perfect Stay')}}</h1>
                <p> {{ translate('Explore top stays at unbeatable prices')}}</p>
            </div>

            <div class="search-bar">
                <h2 class="search-title"> {{ translate('Go Luxor')}}</h2>
                <div class="guest-field">
                    <i class="bi bi-geo-alt-fill"></i>
                    <input type="text" class="field location-field" id="locationInput" placeholder="Where are you headed?"
                        autocomplete="off" />
                </div>

                <div class="guest-field">
                    <i class="bi bi-calendar-check-fill"></i>
                    <input type="text" id="date-range" class="field date-field" placeholder="Check-In — Check-Out"
                        data-datepicker />

                </div>

                <div class="guest-field" data-guest>
                    <i class="bi bi-person-fill"></i>
                    <input type="text" readonly placeholder="2 Adults · 0 Children · 1 Room">
                </div>
                <a href="befor-login/search-screen.html" class="btn btn-primary rounded-pill search-btn"> {{ translate('Search')}}</a>

            </div>
            <!-- Guest Dropdown -->
            <div class="guest-dropdown" id="guestDropdown">
                <div class="guest-row">
                    <label> {{ translate('Adults')}}</label>
                    <div class="counter">
                        <button class="minus" data-type="adults">-</button>
                        <span id="adultsCount">2</span>
                        <button class="plus" data-type="adults">+</button>
                    </div>
                </div>

                <div class="guest-row">
                    <label> {{ translate('Children')}}</label>
                    <div class="counter">
                        <button class="minus" data-type="children">-</button>
                        <span id="childrenCount">0</span>
                        <button class="plus" data-type="children">+</button>
                    </div>
                </div>

                <div class="guest-row">
                    <label> {{ translate('Rooms')}}</label>
                    <div class="counter">
                        <button class="minus" data-type="rooms">-</button>
                        <span id="roomsCount">1</span>
                        <button class="plus" data-type="rooms">+</button>
                    </div>
                </div>

                <button class="done-btn" id="guestDone"> {{ translate('Done')}}</button>
            </div>
        </div>

    </section>
    <section class="top-picks-section py-5 bg-light">
        <div class="container">
            <h2 class="section-title text-center mb-4">{{ translate("Traveler's Top Picks")}} </h2>
            <div class="row g-4 justify-content-center">
                <!-- Card 1 -->
                <div class="col-sm-6 col-lg-3">
                    <a href="/befor-login/search-screen.html">
                        <div class="card h-100 shadow-sm border-0 overflow-hidden position-relative">
                            <div class="position-absolute top-0 end-0 p-2 z-1">
                                <button class="btn btn-link p-0 text-white" aria-label="Favorite">
                                    <i class="bi bi-heart fs-5 opacity-75"></i>
                                </button>
                            </div>
                            <img src="/assets/images/explore/explore-img1.png" class="card-img-top" alt="Jolie Ville Kings Island"
                                style="height: 200px; object-fit: cover;">

                            <div class="card-body p-3 d-flex flex-column">
                                <h5 class="card-title mb-2">Jewel Howard Carter Hotel</h5>

                                <div class="d-flex align-items-center mb-2">
                                    <div class="rating-stars me-1">
                                        <i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i
                                            class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i
                                            class="bi bi-star-half text-warning"></i>
                                    </div>
                                    <small class="text-muted mb-0">(2,050 reviews)</small>
                                </div>

                                <div class="mt-auto">
                                    <p class="mb-0 fw-bold text-primary fs-5">$1285 /night</p>
                                    <small class="text-muted">Awameya Road, Kings Island, East bank, Luxor
                                        Egypt.</small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Card 2 -->
                <div class="col-sm-6 col-lg-3">
                    <a href="/befor-login/search-screen.html">
                        <div class="card h-100 shadow-sm border-0 overflow-hidden position-relative">
                            <div class="position-absolute top-0 end-0 p-2 z-1">
                                <button class="btn btn-link p-0 text-white" aria-label="Favorite">
                                    <i class="bi bi-heart fs-5 opacity-75"></i>
                                </button>
                            </div>
                            <img src="/assets/images/explore/explore-img2.png" class="card-img-top"
                                alt="Jolie Ville Kings Island Luxor" style="height: 200px; object-fit: cover;">
                            <div class="card-body p-3 d-flex flex-column">
                                <h5 class="card-title mb-2">Sekhmet Retreat Centre</h5>
                                <div class="d-flex align-items-center mb-2">
                                    <div class="rating-stars me-1">
                                        <i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i
                                            class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i
                                            class="bi bi-star-half text-warning"></i>
                                    </div>
                                    <small class="text-muted">(1,950 reviews)</small>
                                </div>
                                <div class="mt-auto">
                                    <p class="mb-0 fw-bold text-primary fs-5">$915 /night</p>
                                    <small class="text-muted">Awameya Road, Kings Island East Bank, Luxor, Egypt</small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Card 3 -->
                <div class="col-sm-6 col-lg-3">
                    <a href="/befor-login/search-screen.html">
                        <div class="card h-100 shadow-sm border-0 overflow-hidden position-relative">
                            <div class="position-absolute top-0 end-0 p-2 z-1">
                                <button class="btn btn-link p-0 text-white" aria-label="Favorite">
                                    <i class="bi bi-heart fs-5 opacity-75"></i>
                                </button>
                            </div>
                            <img src="/assets/images/explore/explore-img3.png" class="card-img-top" alt="Jolie Ville Kings Island"
                                style="height: 200px; object-fit: cover;">
                            <div class="card-body p-3 d-flex flex-column">
                                <h5 class="card-title mb-2">Jolie Ville Kings Island</h5>
                                <div class="d-flex align-items-center mb-2">
                                    <div class="rating-stars me-1">
                                        <i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i
                                            class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i
                                            class="bi bi-star-fill text-warning"></i>
                                    </div>
                                    <small class="text-muted">(2,180 reviews)</small>
                                </div>
                                <div class="mt-auto">
                                    <p class="mb-0 fw-bold text-primary fs-5">$815 /night</p>
                                    <small class="text-muted">Awameya Road, Kings Island, East Bank, Luxor, Egypt</small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Card 4 -->
                <div class="col-sm-6 col-lg-3">
                    <a href="/befor-login/search-screen.html">
                        <div class="card h-100 shadow-sm border-0 overflow-hidden position-relative">
                            <div class="position-absolute top-0 end-0 p-2 z-1">
                                <button class="btn btn-link p-0 text-white" aria-label="Favorite">
                                    <i class="bi bi-heart fs-5 opacity-75"></i>
                                </button>
                            </div>
                            <img src="/assets/images/explore/explore-img4.png" class="card-img-top"
                                alt="Jolie Ville Kings Island Luxor" style="height: 200px; object-fit: cover;">
                            <div class="card-body p-3 d-flex flex-column">
                                <h5 class="card-title mb-2">Nile Panorama Hotel</h5>
                                <div class="d-flex align-items-center mb-2">
                                    <div class="rating-stars me-1">
                                        <i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i
                                            class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i
                                            class="bi bi-star-half text-warning"></i>
                                    </div>
                                    <small class="text-muted">(1,950 reviews)</small>
                                </div>
                                <div class="mt-auto">
                                    <p class="mb-0 fw-bold text-primary fs-5">$1115 /night</p>
                                    <small class="text-muted">Awameya Road, Kings Island East Bank, Luxor, Egypt</small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <section class="luxor-slider-section">
        <div class="container">
            <!-- Section Header -->
            <div class="section-header d-flex justify-content-between align-items-center">

                <h2 class="section-title"> {{ translate('Experience Luxor')}}</h2>
                <div class="slider-nav">
                    <div class="swiper-button-prev luxor-prev"></div>
                    <div class="swiper-button-next luxor-next"></div>
                </div>

            </div>


            <div class="luxor-slider swiper">
                <div class="swiper-wrapper">

                    <!-- CARD 1 -->
                    <div class="swiper-slide">
                        <div class="place-card">
                            <img src="assets/images/experince/experience-card-img1.png" alt="">
                            <h5>{{ translate('Karnak') }}</h5>
                        </div>
                    </div>

                    <!-- CARD 2 -->
                    <div class="swiper-slide">
                        <div class="place-card">
                            <img src="assets/images/experince/experience-card-img2.png" alt="">
                            <h5>{{ translate('Luxor Temple') }}</h5>
                        </div>
                    </div>

                    <!-- CARD 3 -->
                    <div class="swiper-slide">
                        <div class="place-card">
                            <img src="assets/images/experince/experience-card-img3.png" alt="">
                            <h5>{{ translate('Luxor Museum') }}</h5>
                        </div>
                    </div>

                    <!-- CARD 4 -->
                    <div class="swiper-slide">
                        <div class="place-card">
                            <img src="assets/images/experince/experience-card-img4.png" alt="">
                            <h5>{{ translate('Valley of Kings') }}</h5>
                        </div>
                    </div>

                    <!-- CARD 5 -->
                    <div class="swiper-slide">
                        <div class="place-card">
                            <img src="assets/images/experince/experience-card-img5.png" alt="">
                            <h5>{{ translate('Ramesseum') }}</h5>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="place-card">
                            <img src="assets/images/experince/experience-card-img1.png" alt="">
                            <h5>{{ translate('Valley of Kings') }}</h5>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="place-card">
                            <img src="assets/images/experince/experience-card-img2.png" alt="">
                            <h5>{{ translate('Ramesseum') }}</h5>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="place-card">
                            <img src="assets/images/experince/experience-card-img3.png" alt="">
                            <h5>{{ translate('Valley of Kings') }}</h5>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="place-card">
                            <img src="assets/images/experince/experience-card-img4.png" alt="">
                            <h5>{{ translate('Ramesseum') }}</h5>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="place-card">
                            <img src="assets/images/experince/experience-card-img5.png" alt="">
                            <h5>{{ translate('Valley of Kings') }}</h5>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="place-card">
                            <img src="assets/images/experince/experience-card-img2.png" alt="">
                            <h5>{{ translate('Ramesseum') }}</h5>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </section>
    <section class="experience-section my-5">
        <div class="container">
            <!-- Section Title -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="section-title">
                    {{ translate('Discover All Stay Options in Luxor') }}
                </h4>
            </div>

            <!-- Cards Row -->
            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-4">

                <div class="col">
                    <div class="place-card">
                        <img src="assets/images/discover/discover-img1.png" alt="">
                        <h5>{{ translate('Ramesseum') }}</h5>
                        <p>{{ translate('83 Available') }}</p>
                    </div>
                </div>

                <div class="col">
                    <div class="place-card">
                        <img src="assets/images/discover/discover-img2.png" alt="">
                        <h5>{{ translate('Luxor Temple') }}</h5>
                        <p>{{ translate('83 Available') }}</p>
                    </div>
                </div>

                <div class="col">
                    <div class="place-card">
                        <img src="assets/images/discover/discover-img3.png" alt="">
                        <h5>{{ translate('Karnak') }}</h5>
                        <p>{{ translate('83 Available') }}</p>
                    </div>
                </div>

                <div class="col">
                    <div class="place-card">
                        <img src="assets/images/discover/discover-img4.png" alt="">
                        <h5>{{ translate('Valley of Kings') }}</h5>
                        <p>{{ translate('83 Available') }}</p>
                    </div>
                </div>

                <div class="col">
                    <div class="place-card">
                        <img src="assets/images/discover/discover-img5.png" alt="">
                        <h5>{{ translate('Luxor Museum') }}</h5>
                        <p>{{ translate('83 Available') }}</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="explore-section my-5">
        <div class="container">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="section-title">Explore stays made for you</h4>

                <div class="swiper-nav">
                    <div class="swiper-button-prev custom-prev"></div>
                    <div class="swiper-button-next custom-next"></div>
                </div>
            </div>

            <!-- Swiper -->
            <div class="swiper exploreSwiper">
                <div class="swiper-wrapper">

                    <!-- CARD -->
                    <div class="swiper-slide">
                        <div class="hotel-card">

                            <div class="image-box">
                                <img src="assets/images/explore/explore-img1.png" class="hotel-img" alt="">
                                <i class="bi bi-heart fs-5 opacity-75 wishlist-icon"></i>
                            </div>

                            <div class="hotel-content">

                                <a href="/befor-login/search-screen.html" class="tag">Apartment</a>

                                <h5>Nile Panorama Hotel</h5>
                                <p class="rating"> 8.8 rating | 222 reviews</p>

                                <span class="price-title">Starting From</span>
                                <h6 class="price">$ 7,155 / Night</h6>

                            </div>

                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="hotel-card">

                            <div class="image-box">
                                <img src="assets/images/explore/explore-img2.png" class="hotel-img" alt="">
                                <i class="bi bi-heart fs-5 opacity-75 wishlist-icon"></i>
                            </div>

                            <div class="hotel-content">

                                <a href="/befor-login/search-screen.html" class="tag">Apartment</a>

                                <h5>Nile Panorama Hotel</h5>
                                <p class="rating"> 8.8 rating | 222 reviews</p>

                                <span class="price-title">Starting From</span>
                                <h6 class="price">$ 7,155 / Night</h6>

                            </div>

                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="hotel-card">

                            <div class="image-box">
                                <img src="assets/images/explore/explore-img3.png" class="hotel-img" alt="">
                                <i class="bi bi-heart fs-5 opacity-75 wishlist-icon"></i>
                            </div>

                            <div class="hotel-content">

                                <a href="/befor-login/search-screen.html" class="tag">Apartment</a>

                                <h5>Nile Panorama Hotel</h5>
                                <p class="rating"> 8.8 rating | 222 reviews</p>

                                <span class="price-title">Starting From</span>
                                <h6 class="price">$ 7,155 / Night</h6>

                            </div>

                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="hotel-card">

                            <div class="image-box">
                                <img src="assets/images/explore/explore-img4.png" class="hotel-img" alt="">
                                <i class="bi bi-heart fs-5 opacity-75 wishlist-icon"></i>
                            </div>

                            <div class="hotel-content">

                                <a href="/befor-login/search-screen.html" class="tag">Apartment</a>

                                <h5>Nile Panorama Hotel</h5>
                                <p class="rating"> 8.8 rating | 222 reviews</p>

                                <span class="price-title">Starting From</span>
                                <h6 class="price">$ 7,155 / Night</h6>

                            </div>

                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="hotel-card">

                            <div class="image-box">
                                <img src="assets/images/explore/explore-img3.png" class="hotel-img" alt="">
                                <i class="bi bi-heart fs-5 opacity-75 wishlist-icon"></i>
                            </div>

                            <div class="hotel-content">

                                <a href="/befor-login/search-screen.html" class="tag">Apartment</a>

                                <h5>Nile Panorama Hotel</h5>
                                <p class="rating"> 8.8 rating | 222 reviews</p>

                                <span class="price-title">Starting From</span>
                                <h6 class="price">$ 7,155 / Night</h6>

                            </div>

                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="hotel-card">

                            <div class="image-box">
                                <img src="assets/images/explore/explore-img2.png" class="hotel-img" alt="">
                                <i class="bi bi-heart fs-5 opacity-75 wishlist-icon"></i>
                            </div>

                            <div class="hotel-content">

                                <a href="/befor-login/search-screen.html" class="tag">Apartment</a>

                                <h5>Nile Panorama Hotel</h5>
                                <p class="rating"> 8.8 rating | 222 reviews</p>

                                <span class="price-title">Starting From</span>
                                <h6 class="price">$ 7,155 / Night</h6>

                            </div>

                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="hotel-card">

                            <div class="image-box">
                                <img src="assets/images/explore/explore-img1.png" class="hotel-img" alt="">
                                <i class="bi bi-heart fs-5 opacity-75 wishlist-icon"></i>
                            </div>

                            <div class="hotel-content">
                                <a href="/befor-login/search-screen.html" class="tag">Apartment</a>
                                <h5>Nile Panorama Hotel</h5>
                                <p class="rating"> 8.8 rating | 222 reviews</p>
                                <span class="price-title">Starting From</span>
                                <h6 class="price">$ 7,155 / Night</h6>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="hotel-card">
                            <div class="image-box">
                                <img src="assets/images/explore/explore-img4.png" class="hotel-img" alt="">
                                <i class="bi bi-heart fs-5 opacity-75 wishlist-icon"></i>
                            </div>

                            <div class="hotel-content">
                                <a href="/befor-login/search-screen.html" class="tag">Apartment</a>
                                <h5>Nile Panorama Hotel</h5>
                                <p class="rating"> 8.8 rating | 222 reviews</p>
                                <span class="price-title">Starting From</span>
                                <h6 class="price">$ 7,155 / Night</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- bottom card section -->
    <section class=" container my-5">
        <div class="hero-trend-section">
            <div class="trend-bg" style="background: url('{{ asset('assets/front-end/img/bottom-card.png') }}') center/cover no-repeat; ">
                <div class="trend-content-card">
                    <h2> {{ translate('Hotel Trends You Can’t Miss')}}</h2>
                    <p> {{ translate('Explore Luxor’s Must-See Hotel Innovations of 2025 and Travel Smarter')}}</p>

                    <a href="befor-login/search-screen.html" class="btn btn-dark find-btn"> {{ translate('Find Your Stays')}}</a>
                </div>

            </div>
        </div>
    </section>

    <span id="direction-from-session" data-value="{{ session()->get('direction') }}"></span>
    @endsection

    @push('script')
    <script src="{{theme_asset(path: 'public/assets/front-end/js/owl.carousel.min.js')}}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/js/home.js') }}"></script>
    @endpush