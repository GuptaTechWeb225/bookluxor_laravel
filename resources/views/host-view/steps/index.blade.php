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


<div class="container py-5">
    <div class="text-center">
        <h2>List your property on  {{ getWebConfig(name: 'company_name') }} and start welcoming guests in no time!</h2>
        <p class="fs-5">To get started, select the type of property you want to list on Luxorbooking.com</p>
    </div>
    <div class="row justify-content-center g-4">

        <div class="col-md-4">
            <div class="card text-center h-100 border-0 shadow-sm property-card">
                <div class="card-body px-4 py-5">

                    <img src="{{ asset('assets/front-end/img/signupform/hotels.png') }}" class="mb-3" alt="home" width="50">

                    <h5 class="fw-bold">Hotels</h5>
                    <p class="text-muted small">
                        Professionally managed hotels offering comfortable and reliable stays.
                    </p>
                    <hr>
                    @if($hotel && $rooms->count() && $photosCount && auth('host')->user()->paypal_email)
                    <a href="{{ route('host.add.index') }}" class="btn btn-outline-success px-4" disabled>
                        <i class="bi bi-check-circle-fill me-1"></i> Property Listed
                    </a>
                    @else
                    <a href="{{ route('host.add.hotel') }}" class="btn btn-primary px-4">
                        List your property
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center h-100 border-0 shadow-sm property-card">
                <div class="card-body px-4 py-5">

                    <img src="{{ asset('assets/front-end/img/signupform/tour.png') }}" class="mb-3" alt="hotel" width="50">

                    <h5 class="fw-bold">Tours</h5>
                    <p class="text-muted small">
                        Experiences like sightseeing tours, adventure trips, cultural walks, and guided activities.
                    </p>
                    <hr>
                  @if($tourListed)
    <a href="{{ route('host.add.tour') }}" class="btn btn-outline-success px-4" disabled>
        <i class="bi bi-check-circle-fill me-1"></i> Tours Listed
    </a>
@else
    <a href="{{ route('host.add.tour') }}" class="btn btn-primary px-4">
        List your Tours
    </a>
@endif

                </div>
            </div>
        </div>


         <div class="col-md-6 py-3">

                <div class=" mb-4">

                 <p class="text-center mb-1">
        You can register a <strong>Hotel</strong>, a <strong>Tour</strong>, or both.
                    </p>
                    <p class="text-center text-muted fw-semibold">
                        After registration click on continue button for submit request, your request will be sent to the admin for approval.
        You will receive an email once it is approved.
                    </p>
                   <div class="text-center mt-2">
    <button id="continueBtn" class="btn btn-primary px-4" disabled>
        Continue
    </button>
    
</div>

                </div>

            </div>

            <!-- Continue Modal -->
            <div class="modal fade" id="continueModal" tabindex="-1" aria-labelledby="continueModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 shadow-sm">
                        <div class="modal-header border-0">
                            <h5 class="modal-title fw-bold" id="continueModalLabel">Next Steps</h5>
                            <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <i class="bi bi-info-circle fs-1 text-primary text-center my-3"></i>
                        <div class="modal-body text-center">
                            <p>
                                You can now proceed to add details for your Hotel or Tour.
                                Make sure to fill in all required information to speed up admin approval.
                            </p>
                        </div>
                        <div class="modal-footer border-0 justify-content-center">
                            <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">
                                Got it!
                            </button>
                        </div>
                    </div>
                </div>
            </div>
    </div>
</div>

 <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/vendor/jquery/dist/jquery-2.2.4.min.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ theme_asset(path: "public/assets/back-end/js/toastr.js") }}"></script>
        <script src="{{ theme_asset(path: 'public/assets/select2/js/select2.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/select2/js/select-custom.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/js/custom.js') }}"></script>
        {!! ToastMagic::scripts() !!}


    <script>
    $(document).ready(function() {
        let hotelAdded = {{ ($hotel && $rooms->count() && $photosCount && auth('host')->user()->paypal_email) ? 'true' : 'false' }};
        let tourAdded = {{ $tourListed ? 'true' : 'false' }};

        if (hotelAdded || tourAdded) {
            $('#continueBtn').prop('disabled', false);
        }

        $('#continueBtn').click(function() {
            let data = {
                hotel: hotelAdded ? 1 : 0,
                tour: tourAdded ? 1 : 0,
                _token: $('meta[name="_token"]').attr('content')
            };

            $(this).prop('disabled', true).text('Sending request...');

            $.ajax({
                url: "{{ route('host.add.submitApprovalRequest') }}",
                type: 'POST',
                data: data,
                success: function(res) {
                    if(res.status) {
                        toastMagic.success('Your request has been sent for approval. You will receive an email once approved.');
                        $('#continueBtn').text('Request Sent');
                         setTimeout(() => {
                                window.location.href = res.redirect;
                            }, 1200);
                    } else {
                        toastMagic.error('Something went wrong. Please try again.');
                        $('#continueBtn').prop('disabled', false).text('Continue');
                    }
                },
                error: function(xhr) {
                    toastMagic.error('Something went wrong. Please try again.');
                    $('#continueBtn').prop('disabled', false).text('Continue');
                }
            });
        });
    });
</script>

</body>

</html>