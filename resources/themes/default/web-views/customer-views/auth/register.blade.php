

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
        <div class="left-section">
            <div class="image-container bg-register " style="background: url('{{ asset('assets/front-end/img/form/signup.png') }}')  no-repeat center;">
                <div class="text-overlay text-white text-center">
                    <h2 class="fw-bold" data-translate="left_title"> {{ translate('Step Into Luxor Luxury') }}
</h2>
                    <p class="mb-0" data-translate="left_subtitle">
                                                            {{ translate('Create your account and start your Luxor adventure.') }}

                    </p>
                </div>
            </div>
        </div>
        <div class="right-section">
            <div class="form-wrapper">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="fw-bold text-primary mb-2" data-translate="login_title">                                     {{ translate('Sign Up') }}
</h3>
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
                <p class="text-muted mb-4" data-translate="login_subtitle">
                                                          {{ translate('Join our community and get access to exclusive features and content.') }}
      </p>
               <form class="needs-validation_" id="customer-register-form" action="{{ route('customer.auth.sign-up')}}"
                        method="post">
                    @csrf

                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="form-label font-semibold">
                                    {{ translate('first_name')}}
                                    <span class="input-required-icon">*</span>
                                </label>
                                <input class="form-control text-align-direction" value="{{ old('f_name')}}" type="text" name="f_name"
                                    placeholder="{{ translate('Ex') }}: {{ translate('Jhone') }}"
                                    required>
                                <div class="invalid-feedback">{{ translate('please_enter_your_first_name')}}!</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="form-label font-semibold">
                                    {{ translate('last_name') }}
                                    <span class="input-required-icon">*</span>
                                </label>
                                <input class="form-control text-align-direction" type="text" value="{{old('l_name') }}" name="l_name"
                                    placeholder="{{ translate('ex') }}: {{ translate('Doe') }}" required>
                                <div class="invalid-feedback">{{ translate('please_enter_your_last_name') }}!</div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label class="form-label font-semibold">
                                    {{ translate('email_address') }}
                                    <span class="input-required-icon">*</span>
                                </label>
                                <input class="form-control text-align-direction" type="email" value="{{old('email') }}" name="email"
                                    placeholder="{{ translate('enter_email_address') }}" autocomplete="off"
                                    required>
                                <div class="invalid-feedback">{{ translate('please_enter_valid_email_address') }}!</div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label class="form-label font-semibold">
                                    {{ translate('phone_number') }}
                                    <span class="input-required-icon">*</span>
                                </label>
                                <input class="form-control text-align-direction phone-input-with-country-picker"
                                    type="tel" value="{{ old('phone') }}"
                                    placeholder="{{ translate('enter_phone_number') }}" required>

                                <input type="hidden" class="country-picker-phone-number w-50" name="phone" readonly>

                            </div>
                        </div>
                       <div class="col-sm-6">
    <div class="form-group">
        <label class="form-label font-semibold">
            {{ translate('password') }}
            <span class="input-required-icon">*</span>
        </label>

        <div class="input-group password-wrapper">
            <input type="password"
                   name="password"
                   class="form-control text-align-direction password-input"
                   placeholder="{{ translate('min_8_characters') }}"
                   required>

            <span class="input-group-text toggle-password" role="button">
                <i class="bi bi-eye-slash"></i>
            </span>
        </div>
    </div>
</div>

<div class="col-sm-6">
    <div class="form-group">
        <label class="form-label font-semibold">
            {{ translate('confirm_password') }}
            <span class="input-required-icon">*</span>
        </label>

        <div class="input-group password-wrapper">
            <input type="password"
                   name="con_password"
                   class="form-control text-align-direction password-input"
                   placeholder="{{ translate('min_8_characters') }}"
                   required>

            <span class="input-group-text toggle-password" role="button">
                <i class="bi bi-eye-slash"></i>
            </span>
        </div>
    </div>
</div>

                    </div>
                     <div class="col-12">
                        <div class="row g-3">
                            <div class="col-sm-12">
                                <div class="rtl">
                                    <label class="custom-control custom-checkbox m-0 d-flex">
                                        <input type="checkbox" class="custom-control-input" name="remember" id="inputChecked">
                                        <span class="custom-control-label">
                                            <span>{{ translate('i_agree_to_Your') }}</span>
                                            <a class="font-size-sm text-primary " target="_blank" href="{{ route('business-page.view', ['slug' => 'terms-and-conditions']) }}"><span class="font-semibold">{{ translate('terms_and_condition') }}</span></a>
                                        </span>
                                    </label>
                                </div>
                            </div>
                          
                        </div>
                    </div>

                    <button class="btn btn-primary w-100 py-2 rounded-pill mt-3" id="sign-up" type="submit" disabled>
                        {{ translate('sign_up') }}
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
                    <span data-translate="no_account">{{ translate('Don’t have an account') }}?</span>
                    <a href="{{route('customer.auth.login')}}" class="text-decoration-none text-primary fw-bold" data-translate="signup">
                                                           {{ translate(' Sign_In') }}

                    </a>
                </p>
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
    document.querySelectorAll('.toggle-password').forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            const input = this.closest('.password-wrapper')
                             .querySelector('.password-input');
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

</body>

</html>