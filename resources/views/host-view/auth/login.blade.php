<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ session()->get('direction') ?? 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="_token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $web_config['fav_icon']['path'] }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $web_config['fav_icon']['path'] }}">
        <title>{{ translate('host_Login')}}</title>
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
        <link rel="stylesheet" href="{{theme_asset(path: 'public/assets/front-end/css/custom.css')}}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/back-end/css/toastr.css') }}"/>



    {!! ToastMagic::styles() !!}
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
    <main id="content" role="main" class="main">
        <section class="login-section">
            <div class="left-section-host">
                <img src="{{ asset('assets/front-end/img/form/login-form.png') }}" alt="hero">
                <div class="text-overlay-host text-white text-center">
                    <h1 class="fw-bold" data-translate="left_title">Access Your Luxor Getaways</h1>
                    <p class="mb-5 pb-5 fs-4" data-translate="left_subtitle">
                        Sign in to unlock exclusive stays and unforgettable experiences.
                    </p>
                </div>
            </div>
            <div class="right-section-host">
                <div class="form-wrapper-host">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="fw-bold text-primary mb-2">Login As Host</h3>
                        <div class="topbar-text dropdown disable-autohide  __language-bar text-capitalize">
                            <a class="topbar-link btn p-1 btn-sm border-0 fw-semibold text-dark dropdown-toggle no-caret" href="#" data-toggle="dropdown">
                                @foreach($web_config['language'] as $data)
                                @if($data['code'] == getDefaultLanguage())
                                <img class="mr-1 rounded-full" width="20"
                                    src="{{theme_asset(path: 'public/assets/front-end/img/flags/'.$data['code'].'.png')}}"
                                    alt="{{$data['name']}}">
                                {{$data['code']}}
                                @endif
                                @endforeach
                            </a>
                            <ul class="text-align-direction dropdown-menu dropdown-menu-{{Session::get('direction') === "rtl" ? 'right' : 'left'}}">
                                @foreach($web_config['language'] as $key =>$data)
                                @if($data['status']==1)
                                <li class="change-language" data-action="{{route('change-language')}}" data-language-code="{{$data['code']}}">
                                    <a class="dropdown-item pb-1" href="javascript:">
                                        <img class="mr-2"
                                            width="20"
                                            src="{{theme_asset(path: 'public/assets/front-end/img/flags/'.$data['code'].'.png')}}"
                                            alt="{{$data['name']}}" />
                                        <span class="text-capitalize">{{$data['name']}}</span>
                                    </a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <p class="text-muted py-3">
                        Want to book hotels?
                        <a href="{{ route('customer.auth.login') }}" class="fw-semibold text-primary text-decoration-none">
                            Login as User
                        </a>
                    </p>
                    <form action="{{route(name: 'host.auth.login')}}" method="post" id="host-login-form">
                        @csrf
                         <div class="mb-3 position-relative">
                            <input  type="email" name="email" class="form-control py-2 ps-5 pe-5" data-translate="email_placeholder"
                                placeholder="Email address" required>
                            <i class="bi bi-envelope position-absolute top-50 start-0 translate-middle-y ps-3 text-secondary"></i>

                        </div>
                        <div class="mb-3 position-relative">
                            <input type="password" name="password" class="form-control py-2 ps-5 pe-5 password-field"
                                data-translate="password_placeholder" placeholder="Password" required>
                            <i class="bi bi-lock-fill position-absolute top-50 start-0 translate-middle-y ps-3 text-secondary"></i>
                            <i class="bi bi-eye-slash position-absolute top-50 end-0 translate-middle-y pe-3 text-secondary toggle-password"></i>
                        </div>
                        @php($rememberId = rand(111, 999))
                        <div class="form-group d-flex flex-wrap justify-content-between mb-4">
                            <div class="rtl">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="termsCheckbox"
                                        name="remember">
                                    <label class="custom-control-label text-muted" for="termsCheckbox">
                                        {{translate('remember_me')}}
                                    </label>
                                </div>
                            </div>
                            <a class="font-semibold font-size-sm text-primary" href="{{route('host.auth.forgot-password.index')}}">
                                {{ translate('forgot_password') }}?
                            </a>
                        </div>


                        <button href="#" type="submit" id="login-form-btn" class="btn btn-primary w-100 py-2 rounded-pill"
                            data-translate="login_button">Login</button>
                    </form>


                    <p class="text-muted text-center mt-4">
                        <span data-translate="no_account">Want to list your property?</span>
                        <a href="{{ route('host.auth.registration.index') }}" class="text-decoration-none text-primary fw-bold"
                            data-translate="signup">
                            Sign up
                        </a>
                    </p>
                </div>
            </div>
        </section>
    </main>




    <script src="{{ theme_asset(path: 'public/assets/front-end/vendor/jquery/dist/jquery-2.2.4.min.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/js/owl.carousel.min.js')}}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/js/sweet_alert.js') }}"></script>
    <script src="{{ theme_asset(path: "public/assets/back-end/js/toastr.js") }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/js/custom.js') }}"></script>

    {!! ToastMagic::scripts() !!}

    @if ($errors->any())
    <script>
        'use strict';
        @foreach($errors -> all() as $error)
        toastMagic.error('{{ $error }}');
        @endforeach
    </script>
    @endif

    <script>
$(document).ready(function () {

    $('#host-login-form').on('submit', function (e) {
        e.preventDefault();
console.log('AJAX submit triggered');

        let form = $(this);
        let formData = new FormData(this);

        $('#loading').removeClass('d--none');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
            },
            success: function (response) {

                $('#loading').addClass('d--none');

                if (response.status) {
                    toastMagic.success(response.message);

                    setTimeout(() => {
                        window.location.href = response.redirect;
                    }, 800);
                } else {
                    toastMagic.error(response.message);
                }
            },
          error: function (xhr) {
    $('#loading').addClass('d--none');

    if (xhr.status === 422) {
        let errors = xhr.responseJSON.errors;

        Object.values(errors).forEach(function (messages) {
            messages.forEach(function (msg) {
                toastMagic.error(msg);
            });
        });

    } else if (xhr.responseJSON?.message) {
        toastMagic.error(xhr.responseJSON.message);
    } else {
        toastMagic.error('Something went wrong');
    }
}

        });
    });

});
</script>

</body>

</html>