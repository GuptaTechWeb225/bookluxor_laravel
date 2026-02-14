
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
@include('host-view.steps.partials.host-nav')

<div class="container py-5">
    <div class="d-flex align-items-center justify-content-center py-2">
        <img src="/assets/images/hero/logo.png" alt="">
    </div>
     @php
    $host = auth('host')->user();
@endphp
    <h4 class="text-center my-3">Set up payments and invoicing before you open for bookings.</h4>
    <div class="row g-3 mb-3 d-flex justify-content-center" data-flow="hotel">
        <div class="col-12 col-md-6">
            <div class="card shadow-sm border-0">
                  <form id="hotelForm"
            method="POST"
            action="{{ route('host.add.final.details.store') }}">
@csrf
                <div class="card-body">
                    <h3 class="text-center">Invoicing</h3>
                    <p>We’ll send you payouts every month by bank transfer. This payout includes all
                        reservations that checked out in the previous month.</p>
                    <div>
                        <label class="fw-semibold mb-2">What name should be on the invoice?</label>

                        <div class="form-check">
                            <input class="form-check-input" id="invoicename" type="radio" value="owner_name" name="fnamelname">
                            <label class="form-check-label" for="invoicename">First & Last Name Of Owner</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" id="invoicepropertyname" type="radio" value="property_name" name="fnamelname" checked>
                            <label class="form-check-label" for="invoicepropertyname">Entered Property Name</label>
                        </div>
                    </div>

                    <hr>
                    <div class="mb-2">
                        <label class="fw-semibold mb-1">
                            PAN
                        </label>
                        <input type="text" name="host_pan" class="form-control" placeholder="Enter PAN Number"
                            value="{{ old('host_pan', $host->host_pan ?? '') }}"   @if($host->host_pan) readonly @endif  data-required="true">
                    </div>
                    <div>
                        <label class="fw-semibold mb-2">Payment Method</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" checked>
                            <label class="form-check-label">Paypal</label>
                        </div>

                    </div>
                    <hr>
                    <div>
                        <label class="fw-semibold mb-1">
                            PayPal Email ID
                        </label>
                        <input type="email" class="form-control" name="paypal_email" placeholder="Enter Paypal email"  value="{{ old('paypal_email', $host->paypal_email ?? '') }}"
                                                                    @if($host->paypal_email) readonly @endif data-required="true">
                    </div>
                    <div class="d-flex justify-content-end mt-3">
    <button type="button" class="btn btn-primary" id="saveFinalDetails">
        Save & Continue
    </button>
</div>

                </div>

                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script src="{{ theme_asset(path: 'public/assets/front-end/vendor/jquery/dist/jquery-2.2.4.min.js') }}"></script>
<script src="{{ theme_asset(path: 'public/assets/front-end/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ theme_asset(path: "public/assets/back-end/js/toastr.js") }}"></script>
{!! ToastMagic::scripts() !!}

<script>
$(document).ready(function() {
    $('#saveFinalDetails').on('click', function(e) {
        e.preventDefault();

        let form = $('#hotelForm')[0];
        let formData = new FormData(form);

        $.ajax({
            url: "{{ route('host.add.final.details.store') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
            },
            success: function(res) {
                if(res.redirect){
                    toastr.success(res.message ?? 'Saved successfully!');
                    window.location.href = res.redirect;
                } else {
                    toastr.success(res.message ?? 'Saved successfully!');
                }
            },
            error: function(xhr) {
                let err = xhr.responseJSON?.errors ?? {};
                for (let key in err) {
                    toastr.error(err[key][0]);
                }
            }
        });
    });
});
</script>

</body>

</html>