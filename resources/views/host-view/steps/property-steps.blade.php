

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ session()->get('direction') ?? 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="_token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $web_config['fav_icon']['path'] }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $web_config['fav_icon']['path'] }}">
        <title>{{ translate('host_Property')}}</title>
    <link rel="shortcut icon" href="{{getStorageImages(path: getWebConfig(name: 'company_fav_icon'), type:'backend-logo')}}">
   <style>
        :root {
            --base: {{ $web_config['primary_color'] }};
            --bs-base-rgb: {{ getHexToRGBColorCode($web_config['primary_color']) }};
            --base-2: {{ $web_config['secondary_color'] }};
            --web-primary: {{ $web_config['primary_color'] }};
            --web-primary-10: {{ $web_config['primary_color'] }}10;
            --web-primary-20: {{ $web_config['primary_color'] }}20;
            --web-primary-40: {{ $web_config['primary_color'] }}40;
            --web-secondary: {{ $web_config['secondary_color'] }};
            --web-direction: {{ Session::get('direction') }};
            --text-align-direction: {{ Session::get('direction') === "rtl" ? 'right' : 'left' }};
            --text-align-direction-alt: {{ Session::get('direction') === "rtl" ? 'left' : 'right'}};
        }

        .dropdown-menu:not(.m-0) {
            margin-{{ Session::get('direction') === "rtl" ? 'right' : 'left' }}: -8px !important;
        }

        @media (max-width: 767px) {
            .navbar-expand-md .dropdown-menu > .dropdown > .dropdown-toggle {
                padding-{{ Session::get('direction') === "rtl" ? 'left' : 'right'}}: 1.95rem;
            }
        }
    </style>

    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/style.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/main.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/back-end/css/toastr.css') }}"/>



    {!! ToastMagic::styles() !!}
</head>
<body>
    @include('host-view.steps.partials.host-nav')

    <div class="container py-4">
        <div class="d-flex align-items-center justify-content-center py-2">
            <img src="/assets/images/hero/logo.png" alt="">
        </div>
        <h4 class="text-center mt-3 mb-5">Complete these 4 steps to list your property and start receiving bookings.
        </h4>


<small class="text-success">
    Step 1 
    @if($hotel)
        <i class="bi bi-check-circle-fill me-1"></i> Hotel Created
    @endif
</small>

        <div class="card mb-3 shadow-sm border-0 rounded-4">
            <div class="card-body d-flex flex-md-row flex-column justify-content-between align-items-md-start align-items-start gap-3">

                <div class="d-flex gap-3">
                    <div class="fs-3">
                        <i class="bi bi-hospital"></i>
                    </div>
                    <div>
                        <small class="">Step 1 
                        </small>
                        <h6 class="fw-bold mb-1">Property details</h6>
                        <p class="text-muted mb-0">
                            The basics. Add your property name, address, facilities, and more.
                        </p>
                    </div>
                </div>
                <a href="{{ route('host.add.hotel') }}" class="btn btn-primary rounded-3 px-4">
                    Edit
                </a>
            </div>
        </div>
        @if($rooms->count())
        @foreach($rooms as $room)
        <div class="card mb-3 shadow-sm border-primary rounded-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-1">
                        {{ $room->room_name }}
                    </h6>
                    <small class="text-muted">
                        Max Guests: {{ $room->max_guests }} |
                        Price: ₹{{ $room->base_price }}
                    </small>
                </div>
            </div>
        </div>
        @endforeach
        @endif
<small class="text-success">
    Step 2
        @if($rooms->count())
        <i class="bi bi-check-circle-fill me-1"></i> Room Added
    @endif
</small>
        <div class="card mb-3 shadow-sm border-0 rounded-4">
            <div class="card-body  d-flex flex-md-row flex-column justify-content-between align-items-md-start align-items-start gap-3">

                <div class="d-flex gap-3">
                    <div class="fs-3 text-dark">
                        <i class="bi bi-house-check"></i>
                    </div>

                    <div>
                        <small class="text-muted">Step 2</small>
                        <h6 class="fw-bold mb-1">Mobile Rooms</h6>
                        <p class="text-muted mb-0">
                            Tell us about your first mobile home. Once you set one up you can add more.
                        </p>
                    </div>
                </div>

                @if(!$hotel)
                <button class="btn btn-secondary rounded-3" disabled>
                    Add Rooms
                </button>
                @else
                <a href="{{ route('host.add.room') }}" class="btn btn-primary rounded-3">
                    Add Rooms
                </a>
                @endif

            </div>
        </div>
<small class="text-success">
    Step 3
    @if($photosCount)
        <i class="bi bi-check-circle-fill me-1"></i> Photos Added
    @endif
</small>
        <div class="card mb-3 shadow-sm border-0 rounded-4">
            <div class="card-body  d-flex flex-md-row flex-column justify-content-between align-items-md-start align-items-start gap-3">

                <div class="d-flex gap-3">
                    <div class="fs-3 text-dark">
                        <i class="bi bi-image"></i>
                    </div>

                    <div>
                        <small class="text-muted">Step 3</small>
                        <h6 class="fw-bold mb-1">Photos</h6>
                        <p class="text-muted mb-0">
                            Share some photos of your property so guests know what to expect.
                        </p>
                    </div>
                </div>

                <a href="{{ route('host.add.photos') }}" class="btn btn-primary rounded-3">
                    Add photos
                </a>
            </div>
        </div>
<small class="text-success">
    Step 4 
    @if(auth('host')->user()->paypal_email && $photosCount)
        <i class="bi bi-check-circle-fill me-1"></i> Final Step Completed
    @endif
</small>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body  d-flex flex-md-row flex-column justify-content-between align-items-md-start align-items-start gap-3">

                <div class="d-flex gap-3">
                    <div class="fs-3 text-muted">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>

                    <div>
                        <small class="text-muted">Step 4</small>
                        <h6 class="fw-bold mb-1">Final steps</h6>
                        <p class="text-muted mb-0">
                            Set up payments and invoicing before you open for bookings.
                        </p>
                    </div>
                </div>

               <a href="{{ ($hotel && $rooms->count() && $photosCount) ? route('host.add.final.details') : '#' }}" 
   class="btn rounded-3 {{ ($hotel && $rooms->count() && $photosCount) ? 'btn-primary' : 'btn-secondary' }}"
   @if(!($hotel && $rooms->count() && $photosCount)) disabled @endif>
    Add final details
</a>
            </div>
        </div>

        <div class="d-flex justify-content-end mt-5">
    <a href="{{ ($hotel && $rooms->count() && $photosCount && auth('host')->user()->paypal_email) ? route('host.add.index') : '#' }}" 
       class="btn rounded-3 px-4 {{ ($hotel && $rooms->count() && $photosCount && auth('host')->user()->paypal_email) ? 'btn-primary' : 'btn-secondary' }}"
       @if(!($hotel && $rooms->count() && $photosCount && auth('host')->user()->paypal_email)) disabled @endif>
        Continue
    </a>
</div>

    </div>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/vendor/jquery/dist/jquery-2.2.4.min.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>