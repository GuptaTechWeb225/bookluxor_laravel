


@php($announcement=getWebConfig(name: 'announcement'))

@if (isset($announcement) && $announcement['status']==1)
<div class="text-center position-relative px-4 py-1 d--none" id="announcement"
    style="background-color: {{ $announcement['color'] }};color:{{$announcement['text_color']}};">
    <span>{{ $announcement['announcement'] }} </span>
    <span class="__close-announcement web-announcement-slideUp">X</span>
</div>
@endif

<header class="rtl __inline-10">
    <nav class="navbar navbar-expand-lg topbar">
        <div class="container">
            <a class="navbar-brand d-none d-sm-block me-3 flex-shrink-0 __min-w-7rem"
                href="{{route('home')}}">
                <img class="__inline-11"
                    src="{{ getStorageImages(path: $web_config['web_logo'], type: 'logo') }}"
                    alt="{{$web_config['company_name']}}">
            </a>
            <a class="navbar-brand d-sm-none"
                href="{{route('home')}}">
                <img class="mobile-logo-img"
                    src="{{ getStorageImages(path: $web_config['mob_logo'], type: 'logo') }}"
                    alt="{{$web_config['company_name']}}" />
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#topbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="topbarMenu">
                <ul class="navbar-nav jus align-items-start gap-3">
                    <li class="nav-item">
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
                    </li>
                    @if(auth('customer')->check())
                        <div class="dropdown">
                            <a class="navbar-tool ml-3" type="button" data-toggle="dropdown" aria-haspopup="true"
                               aria-expanded="false">
                                <div class="navbar-tool-icon-box bg-secondary">
                                    <div class="navbar-tool-icon-box bg-secondary">
                                        <img class="img-profile rounded-circle __inline-14" alt=""
                                             src="{{ getStorageImages(path: auth('customer')->user()->image_full_url, type: 'backend-profile') }}">
                                    </div>
                                </div>
                                <div class="navbar-tool-text">
                                    <small>
                                        {{ translate('hello')}}, {{ Str::limit(auth('customer')->user()->f_name, 10) }}
                                    </small>
                                    {{ translate('dashboard')}}
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-{{Session::get('direction') === "rtl" ? 'left' : 'right'}}"
                                 aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item"
                                   href="{{route('user-account')}}"> {{ translate('My_Account')}}</a>
                                <a class="dropdown-item"
                                   href="{{route('account-oder')}}"> {{ translate('My_Bookings')}} </a>
                                <a class="dropdown-item"
                                   href="{{route('account-oder')}}"> {{ translate('Reviews')}} </a>
                                <a class="dropdown-item"
                                   href="{{route('account-oder')}}"> {{ translate('Saved')}} </a>
                             
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item"
                                   href="{{route('customer.auth.logout')}}">{{ translate('logout')}}</a>
                            </div>
                        </div>
                    @else
                    <li class="nav-item">
                        <a href="{{ route('customer.auth.login') }}"
                            class="btn btn-outline-primary rounded-pill px-4 py-1 w-100">  {{ translate('Login')}}</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('customer.auth.sign-up') }}" class="btn btn-primary rounded-pill px-4 py-1 w-100"> {{ translate('Sign_Up')}}</a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>
</header>

@push('script')
<script>
    "use strict";

    $(".category-menu").find(".mega_menu").parents("li")
        .addClass("has-sub-item").find("> a")
        .append("<i class='czi-arrow-{{Session::get('direction') === "
            rtl " ? 'left' : 'right'}}'></i>");
</script>
@endpush