@php
    $last5Orders = \App\Models\Order::where('order_status', 'pending')->with('details.productAllStatus')->orderBy('id', 'desc')->take(5)->get();
@endphp

<header class="header fixed-top navbar-fixed shadow-sm bg-white">
    <div class="d-flex align-items-center justify-content-between gap-3">
        <div class="">
            <button type="button" class="d-none d-lg-block btn-icon border-0">
                <i class="fi fi-rr-menu-burger" data-bs-toggle="tooltip" data-bs-title="Expand"></i>
            </button>
            <button type="button" class="d-lg-none p-0 bg-transparent border-0" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasAside">
                <i class="fi fi-rr-menu-burger"></i>
            </button>
        </div>

        <div class="navbar-nav-wrap-content-right">
            <ul class="navbar-nav align-items-center flex-row gap-3">
                <li class="nav-item">
                    <a class="btn-icon" href="{{ route('home') }}" target="_blank" data-bs-toggle="tooltip"
                       data-bs-title="{{ translate('Website') }}">
                        <i class="fi fi-rr-globe fs-18"></i>
                    </a>
                </li>

                <li class="nav-item">
                    @php( $local = session()->has('local') ? session('local'):'en')
                    @php($lang = \App\Models\BusinessSetting::where('type', 'language')->first())
                    <div class="topbar-text dropdown">
                        <a class="btn-icon topbar-link" href="javascript:" data-bs-toggle="dropdown">
                            @foreach(json_decode($lang['value'],true) as $data)
                                @if($data['code']==$local)
                                    <img width="20"
                                         src="{{ dynamicAsset(path: 'public/assets/front-end/img/flags/'.$data['code'].'.png') }}"
                                         alt="{{ $data['name']}}">
                                @endif
                            @endforeach
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @foreach(json_decode($lang['value'],true) as $key =>$data)
                                @if($data['status']==1)
                                    <li class="change-language" data-action="{{ route('change-language') }}"
                                        data-language-code="{{ $data['code']}}">
                                        <a class="d-flex gap-2 align-items-center justify-content-between dropdown-item {{ $data['code']==$local ? 'active' : ':'}}"
                                           href="javascript:">
                                            <div class="d-flex gap-2 align-items-center">
                                                <img width="20"
                                                     src="{{ dynamicAsset(path: 'public/assets/front-end/img/flags/'.$data['code'].'.png') }}"
                                                     alt="{{ $data['name']}}"/>
                                                <span class="text-capitalize">{{ $data['name']}}</span>
                                            </div>
                                            {!! $data['code'] == $local ? '<i class="fi fi-rr-check"></i>' : '' !!}
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </li>

            

                <!-- @if(\App\Utils\Helpers::module_permission_check('support_section'))
                    <li class="nav-item">
                        <a class="btn-icon" href="{{ route('admin.contact.list') }}"
                           data-bs-title="{{ translate('message') }}" data-bs-toggle="tooltip">
                            <i class="fi fi-sr-comment-alt-dots fs-18"></i>

                            @php($message=\App\Models\Contact::where('seen',0)->count())
                            @if($message!=0)
                                <span class="btn-status btn-sm-status btn-status-danger">
                                    {{ $message }}
                                </span>
                            @endif
                        </a>
                    </li>
                @endif -->

                <li class="nav-item">
                    <div class="dropdown">
                        <a class="d-flex" href="javascript:" data-bs-toggle="dropdown">
                           <div class="align-items-center border gap-1 media px-4 rounded-45 text-break">
                                        <div class="avatar avatar-sm avatar-circle mr-2">
                                            <img class="avatar-img" src="{{getStorageImages(path: auth('admin')->user()->image_full_url,type: 'backend-profile')}}"
                                                alt="{{translate('image_description')}}">
                                        </div>
                                        <div class="media-body">
                                        <h4 class="fw-bold mb-1">{{ auth('admin')->user()->name }}</h4>
                                            <span class="card-text">{{auth('admin')->user()->email}}</span>
                                        </div>
                                    </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <div class="dropdown-item">
                                <div class="media gap-2 align-items-center">
                                    <img class="rounded-circle border border-2 aspect-1" width="40"
                                         src="{{ getStorageImages(path: auth('admin')->user()->image_full_url, type: 'backend-profile') }}"
                                         alt="{{ translate('image_description') }}">

                                    <div class="media-body">
                                        <h4 class="fw-bold mb-1">{{ auth('admin')->user()->name }}</h4>
                                        <p class="fs-12 text-body-light fw-medium">
                                            {{ ucwords(auth('admin')->user()->role->name) ?? '' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item media gap-2 align-items-center"
                               href="{{ route('admin.profile.update', ['id' => auth('admin')->user()->id]) }}">
                                <i class="fi fi-rr-settings text-body-light"></i>
                                <span class="text-truncate media-body" title="{{ translate('settings') }}">
                                    {{ translate('settings') }}
                                </span>
                            </a>
                            <a class="dropdown-item media gap-2 align-items-center" href="javascript:"
                               data-bs-toggle="modal" data-bs-target="#sign-out-modal">
                                <i class="fi fi-sr-sign-out-alt text-body-light"></i>
                                <span class="text-truncate media-body" title="{{ translate('logout') }}">
                                    {{ translate('logout') }}
                                </span>
                            </a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</header>
