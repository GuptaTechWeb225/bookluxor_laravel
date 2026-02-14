<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ session()->get('direction') ?? 'ltr' }}">

<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>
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

        <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/home.css') }}"/>
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/style.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/main.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/bootstrap-icons.min.css') }}">
        <link rel="stylesheet" href="{{theme_asset(path: 'public/assets/front-end/css/custom.css')}}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/back-end/css/toastr.css') }}"/>

</head>

<body>


    <?php
    $customerManualLogin = $web_config['customer_login_options']['manual_login'] ?? 0;
    $customerOTPLogin = $web_config['customer_login_options']['otp_login'] ?? 0;
    $customerSocialLogin = $web_config['customer_login_options']['social_login'] ?? 0;

    if (!$customerOTPLogin && $customerManualLogin && $customerSocialLogin) {
        $multiColumn = 1;
    } elseif ($customerOTPLogin && !$customerManualLogin && $customerSocialLogin) {
        $multiColumn = 1;
    } elseif ($customerOTPLogin && $customerManualLogin && !$customerSocialLogin) {
        $multiColumn = 1;
    } elseif ($customerOTPLogin && $customerManualLogin && $customerSocialLogin) {
        $multiColumn = 1;
    } else {
        $multiColumn = 0;
    }
    ?>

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
    <section class="login-section p-2">
        <!-- Left Image Section -->
        <div class="left-section">
            <div class="image-container bg-login " style="background: url('{{ asset('assets/front-end/img/form/login-form.png') }}');">
                <div class="text-overlay text-white text-center">
                    <h2 class="fw-bold" data-translate="left_title">Access Your Luxor Getaways</h2>
                    <p class="mb-0" data-translate="left_subtitle">
                        Sign in to unlock exclusive stays and unforgettable experiences.
                    </p>
                    
                </div>
            </div>
        </div>
        <div class="right-section-login">
            <div class="form-wrapper-login">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="fw-bold text-primary mb-2" data-translate="login_title">Login</h3>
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
                <!-- <p class="text-muted mb-4" data-translate="login_subtitle">
                    Please enter your details to access your account.
                </p> -->
                <p class="text-muted py-3">
                    Want to list your property?
                    <a href="{{ route('host.auth.login') }}" class="fw-semibold text-primary text-decoration-none">
                        Login as Host
                    </a>
                </p>
  <form autocomplete="off"
                                    class="customer-centralize-login-form mt-2"
                                    action="{{ route('customer.auth.login') }}"
                                    method="post" id="customer-login-form">
                                    @csrf
                                    <input type="hidden" name="login_type" value="manual-login">
                                                        @include("web-views.customer-views.auth.partials._email")

                    <!-- Password -->
                    @include("web-views.customer-views.auth.partials._password")
                    @include("web-views.customer-views.auth.partials._remember-me", ['forgotPassword' => true])


                 

                          <button class="btn btn-primary w-100 py-2 rounded-pill" type="submit">
                                        {{ translate('Login') }}
                                    </button>
                </form>
                @if($multiColumn)
                <div class="divider" data-translate="or_text">Or</div>
                @endif
                @if($multiColumn || $customerSocialLogin)
                <div class="">
                    <div class="d-flex justify-content-center align-items-center my-3 gap-4">
                        @if($customerSocialLogin)
                        @foreach ($web_config['customer_social_login_options'] as $socialLoginServiceKey => $socialLoginService)
                        @if ($socialLoginService && $socialLoginServiceKey != 'apple')
                        <a class="social-media-login-btn"
                            href="{{ route('customer.auth.service-login', $socialLoginServiceKey) }}">
                            <img alt=""
                                src="{{theme_asset(path: 'public/assets/front-end/img/icons/'.$socialLoginServiceKey.'.png') }}">
                            <span class="text">
                                {{ translate($socialLoginServiceKey) }}
                            </span>
                        </a>
                        @endif
                        @endforeach
                        @endif

                    </div>

                </div>
                @endif
                <p class="text-muted text-center">
                    <span data-translate="no_account">Don’t have an account?</span>
                    <a href="{{route('customer.auth.sign-up')}}" class="text-decoration-none text-primary fw-bold" data-translate="signup">
                        Sign up
                    </a>
                </p>
            </div>
        </div>
    </section>

    <script src="{{ theme_asset(path: 'public/assets/front-end/vendor/jquery/dist/jquery-2.2.4.min.js') }}"></script>
<script src="{{ theme_asset(path: 'public/assets/front-end/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/js/owl.carousel.min.js')}}"></script>
<script src="{{ theme_asset(path: 'public/assets/front-end/js/sweet_alert.js') }}"></script>
<script src="{{ theme_asset(path: "public/assets/back-end/js/toastr.js") }}"></script>
<script src="{{ theme_asset(path: 'public/assets/front-end/js/custom.js') }}"></script> 
</body>

</html>