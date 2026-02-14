

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ session()->get('direction') ?? 'ltr' }}">

<head>
    <meta charset="utf-8">
    <title>{{translate('host_registration')}}</title>
    <meta name="_token" content="{{csrf_token()}}">
    <meta name="robots" content="index, follow">
    <meta property="og:site_name" content="{{ $web_config['company_name'] }}" />

    <meta name="google-site-verification" content="{{getWebConfig('google_search_console_code')}}">
    <meta name="msvalidate.01" content="{{getWebConfig('bing_webmaster_code')}}">
    <meta name="baidu-site-verification" content="{{getWebConfig('baidu_webmaster_code')}}">
    <meta name="yandex-verification" content="{{getWebConfig('yandex_webmaster_code')}}">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $web_config['fav_icon']['path'] }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $web_config['fav_icon']['path'] }}">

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
        <link rel="stylesheet" media="screen" href="{{ theme_asset(path: 'public/assets/front-end/css/theme.css') }}">

        <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/home.css') }}"/>

    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/style.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/main.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/bootstrap-icons.min.css') }}">
        <link rel="stylesheet" href="{{theme_asset(path: 'public/assets/front-end/css/custom.css')}}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/back-end/css/toastr.css') }}"/>
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/plugin/intl-tel-input/css/intlTelInput.css') }}">

</head>
<body>

    <div class="row">
        <div class="col-12 loading-parent">
            <div id="loading" class="d--none">
                <div class="text-center">
                    <img width="200" alt=""
                        src="{{ getStorageImages(path: getWebConfig(name: 'loader_gif'), type: 'source', source: theme_asset(path: 'public/assets/front-end/img/loader.gif')) }}">
                </div>
            </div>
        </div>
    </div>
    <div class="container d-flex justify-content-center align-items-center h-100" style="min-height: 100vh;">
        <div class="shadow rounded-3 p-5 lg-w-75">
            @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @if (session('successMessage') || isset($successMessage))
            <div class="alert alert-success">
                {{ session('successMessage') ?? $successMessage }}
            </div>
            @endif
            <div class="pt-5">
                <h4 class="fw-bold mb-3"> {{translate('Create your partner account')}}
                </h4>
                <p class="text-muted mb-4" data-translate="singup_subtitle">
                    {{translate(' Provide your details to create your host account and list your property.')}}

                </p>
                <form id="host-registration" action="{{route('host.auth.registration.index')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="fname"> {{translate('First Name')}}
                                <span class="text-danger">*</span>
                                <span class="text-danger fs-12 mail-error"></span></label>
                            <input type="text" class="form-control" name="f_name" value="{{ old('f_name') }}" placeholder="Enter First Name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="lname"> {{translate('Last Name')}}
                                <span class="text-danger">*</span>
                                <span class="text-danger fs-12 mail-error"></span></label>
                            <input type="text" class="form-control" name="l_name" value="{{ old('l_name') }}" placeholder="Enter Last Name" required>

                        </div>
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="email">
                                    {{translate('email')}}
                                    <span class="text-danger">*</span>
                                    <span class="text-danger fs-12 mail-error"></span>
                                </label>
                                <input type="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="Enter Email" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="tel">
                                    {{translate('phone')}}
                                    <span class="text-danger">*</span>
                                    <span class="text-danger fs-12 phone-error"></span>
                                </label>
                                <div>
                                    <input class="form-control form-control-user phone-input-with-country-picker"
                                        type="tel"
                                        placeholder="{{ translate('enter_phone_number') }}" value="{{ old('phone') }}" required>
                                    <input type="hidden" class="country-picker-phone-number w-50" name="phone" readonly>
                                </div>
                            </div>
                        </div>
                                            <div class="col-sm-6">
    <div class="mb-4">
        <label for="password">{{ translate('password') }}
            <span class="text-danger fs-12 password-error"></span>
        </label>
        <div class="password-wrapper position-relative">
            <input class="form-control password-input" name="password" type="password" id="password"
                placeholder="{{ translate('minimum_8_characters_long') }}" required>
            <span class="toggle-password position-absolute top-50 end-0 translate-middle-y pe-3" style="cursor:pointer;">
                <i class="bi bi-eye-slash"></i>
            </span>
        </div>
    </div>
</div>

<div class="col-sm-6">
    <div class="mb-4">
        <label for="confirm_password" class="text-capitalize">{{ translate('confirm_password') }}
            <span class="text-danger fs-12 confirm-password-error"></span>
        </label>
        <div class="password-wrapper position-relative">
            <input class="form-control password-input" name="confirm_password" type="password" id="confirm_password"
                placeholder="{{ translate('confirm_password') }}" required>
            <span class="toggle-password position-absolute top-50 end-0 translate-middle-y pe-3" style="cursor:pointer;">
                <i class="bi bi-eye-slash"></i>
            </span>
        </div>
    </div>
</div>



                    </div>
                    <div class="d-flex justify-content-center mb-3">
                        <button type="submit" class="btn btn-primary w-50">{{translate('Continue')}}</button>
                    </div>
                </form>

                <p class="text-muted text-center">
                    <span data-translate="have_account"> {{translate('Alredy have an account?')}}
                    </span>
                    <a href="{{ route('host.auth.login') }}" class="text-decoration-none text-primary fw-bold" data-translate="login"> {{translate('Login')}}
                    </a>
                </p>
            </div>
        </div>
    </div>
    </section>


    <span id="password-error-message" data-max-character="{{translate('at_least_8_characters').'.'}}" data-uppercase-character="{{translate('at_least_one_uppercase_letter_').'(A...Z)'.'.'}}" data-lowercase-character="{{translate('at_least_one_uppercase_letter_').'(a...z)'.'.'}}"
        data-number="{{translate('at_least_one_number').'(0...9)'.'.'}}" data-symbol="{{translate('at_least_one_symbol').'(!...%)'.'.'}}"></span>
    <span class="system-default-country-code" data-value="{{ getWebConfig(name: 'country_code') ?? 'us' }}"></span>
    <span id="system-session-direction" data-value="{{ session()->get('direction') ?? 'ltr' }}"></span>

    <span id="is-request-customer-auth-sign-up" data-value="{{ Request::is('customer/auth/sign-up*') ? 1:0 }}"></span>
    <span id="is-customer-auth-active" data-value="{{ auth('customer')->check() ? 1:0 }}"></span>

    <span id="exceeds10MBSizeLimit" data-text="{{ translate('File_exceeds_10MB_size_limit') }}"></span>

    <script src="{{ theme_asset(path: 'public/assets/front-end/vendor/jquery/dist/jquery-2.2.4.min.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ theme_asset(path: 'public/assets/front-end/js/owl.carousel.min.js')}}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/js/sweet_alert.js') }}"></script>
    <script src="{{ theme_asset(path: "public/assets/back-end/js/toastr.js") }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/js/custom.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/plugin/intl-tel-input/js/intlTelInput.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/js/country-picker-init.js') }}"></script>

<script>
document.querySelectorAll('.toggle-password').forEach(function(toggle) {
    toggle.addEventListener('click', function() {
        const input = this.closest('.password-wrapper').querySelector('.password-input');
        const icon = this.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        }
    });
});
</script>

<script>
$(document).ready(function () {
    $('#host-registration').on('submit', function(e) {
        e.preventDefault();

        var formData = new FormData(this);
        $('#loading').removeClass('d--none');

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
            },
            beforeSend: function() {
                $('.alert').remove();
            },
            success: function(response) {
                $('#loading').addClass('d--none');

                if(response.success) {
                    toastr.success(response.message);
                    window.location.href = response.redirect;
                } else {
                    // Agar success false hai lekin errors hain
                    if(response.errors) {
                        if (Array.isArray(response.errors)) {
                            response.errors.forEach(function(err) {
                                if (err.message) toastr.error(err.message);
                            });
                        }
                    } else {
                        toastr.error('Registration failed. Please try again.');
                    }
                }
            },
            error: function(xhr) {
                $('#loading').addClass('d--none');

                let response = xhr.responseJSON;
                console.log('Raw Error Response:', response); // debug

                if (response && response.errors) {
                    // Custom format (array of {error_code, message})
                    if (Array.isArray(response.errors)) {
                        response.errors.forEach(function(err) {
                            if (err.message) {
                                toastr.error(err.message);
                            }
                        });
                    }
                    // Standard Laravel format
                    else {
                        $.each(response.errors, function(field, messages) {
                            if (Array.isArray(messages) && messages.length > 0) {
                                toastr.error(messages[0]);
                            }
                        });
                    }
                } else {
                    toastr.error('Something went wrong. Please try again.');
                }
            }
        });
    });
});
</script>

</body>

</html>