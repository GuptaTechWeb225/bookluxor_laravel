@php
use App\Enums\ViewPaths\Host\Chatting;
use App\Enums\ViewPaths\Host\Product;
use App\Enums\ViewPaths\Host\Profile;
use App\Enums\ViewPaths\Host\Refund;
use App\Enums\ViewPaths\Host\Review;
use App\Enums\ViewPaths\Host\DeliveryMan;
use App\Enums\ViewPaths\Host\EmergencyContact;
use App\Models\Order;
use App\Models\RefundRequest;
use App\Enums\ViewPaths\host\Order as OrderEnum;
$eCommerceLogo = getWebConfig(name: 'company_web_logo');

@endphp
<div id="sidebarMain" class="d-none">
    <aside style="text-align: {{Session::get('direction') === "rtl" ? 'right' : 'left'}};"
        class="js-navbar-vertical-aside navbar navbar-vertical-aside navbar-vertical navbar-vertical-fixed navbar-expand-xl navbar-bordered  ">
        <div class="navbar-vertical-container">
            <div class="navbar-brand-wrapper justify-content-between side-logo dashboard-navbar-side-logo-wrapper">


                <a class="navbar-brand" href="{{route('host.dashboard.index')}}" aria-label="Front">

                    <img class="navbar-brand-logo-mini for-seller-logo"
                        src="{{ getStorageImages(path: $eCommerceLogo, type: 'backend-logo') }}"
                        alt="{{translate('logo')}}">
                </a>
                <button type="button"
                    class="d-none js-navbar-vertical-aside-toggle-invoker navbar-vertical-aside-toggle btn btn-icon btn-xs btn-ghost-dark">
                    <i class="tio-clear tio-lg"></i>
                </button>

                <button type="button" class="js-navbar-vertical-aside-toggle-invoker close me-3">
                    <i class="tio-first-page navbar-vertical-aside-toggle-short-align"></i>
                    <i class="tio-last-page navbar-vertical-aside-toggle-full-align"
                        data-template="<div class=&quot;tooltip d-none d-sm-block&quot; role=&quot;tooltip&quot;><div class=&quot;arrow&quot;></div><div class=&quot;tooltip-inner&quot;></div></div>"></i>
                </button>
            </div>
            <div class="navbar-vertical-footer-offset pb-0">
                <div class="navbar-vertical-content">
                    <div class="sidebar--search-form pb-3 pt-4 mx-3">
                        <div class="search--form-group">
                            <button type="button" class="btn"><i class="tio-search"></i></button>
                            <input type="text" class="js-form-search form-control form--control" id="search-bar-input"
                                placeholder="{{translate('search_menu').'...'}}">
                        </div>
                    </div>
                    <ul class="navbar-nav navbar-nav-lg nav-tabs">
                        <li class="navbar-vertical-aside-has-menu {{Request::is('host/dashboard*')?'show':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                                href="{{route('host.dashboard.index')}}" title="{{translate('dashboard')}}">
                                <i class="tio-home-vs-1-outlined nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{translate('dashboard')}}
                                </span>
                            </a>
                        </li>

                        <li class="navbar-vertical-aside-has-menu {{Request::is('host/analytics*')?'show':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                                href="{{route('host.dashboard.index')}}" title="{{translate('analytics')}}">
                                <i class="tio-home-vs-1-outlined nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{translate('analytics')}}
                                </span>
                            </a>
                        </li>
                        <li class="navbar-vertical-aside-has-menu {{Request::is('host/analytics*')?'show':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                                href="{{route('host.dashboard.index')}}" title="{{translate('bookings_management')}}">
                                <i class="tio-home-vs-1-outlined nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{translate('bookings_management')}}
                                </span>
                            </a>
                        </li>

                          <li class="navbar-vertical-aside-has-menu {{Request::is('host/hotel*') || Request::is('host/tours*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:" title="{{translate('my_Listings')}}">
                                <i class="tio-shopping-cart nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{translate('my_Listings')}}
                                </span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub"
                                style="display: {{Request::is('host/hotel*') || Request::is('host/tours*')?'block':'none'}}">
                                <li class="nav-item {{Request::is('host/hotel*')?'active':''}}">
                                    <a class="nav-link " href="{{route('host.hotel.index')}}" title="{{translate('Property_Listing')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{translate('Property_Listing')}}
                                         
                                        </span>
                                    </a>
                                </li>
                                <li class="nav-item {{Request::is('host/tours')?'active':''}}">
                                    <a class="nav-link " href="{{route('host.tours.index')}}" title="  {{translate('tour_Listing')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{translate('tour_Listing')}}
                                           
                                        </span>
                                    </a>
                                </li>
                              
                            </ul>
                        </li>

  <li class="navbar-vertical-aside-has-menu {{Request::is('host/analytics*')?'show':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                                href="{{route('host.dashboard.index')}}" title="{{translate('rooms_Management')}}">
                                <i class="tio-home-vs-1-outlined nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{translate('rooms_Management')}}
                                </span>
                            </a>
                        </li>

                          <li class="navbar-vertical-aside-has-menu {{Request::is('host/tours/list*')?'show':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                                href="{{route('host.tours.list')}}" title="{{translate('tours_Approval')}}">
                                <i class="tio-home-vs-1-outlined nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{translate('tours_Approval')}}
                                </span>
                            </a>
                        </li>

                          <li class="navbar-vertical-aside-has-menu {{Request::is('host/analytics*')?'show':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                                href="{{route('host.dashboard.index')}}" title="{{translate('reviews')}}">
                                <i class="tio-star nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{translate('reviews')}}
                                </span>
                            </a>
                        </li>

                            <li class="navbar-vertical-aside-has-menu {{Request::is('host/analytics*')?'show':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                                href="{{route('host.dashboard.index')}}" title="{{translate('notifications')}}">
                                <i class="tio-home-vs-1-outlined nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{translate('notifications')}}
                                </span>
                            </a>
                        </li>

                          <li class="navbar-vertical-aside-has-menu {{Request::is('host/profile/update*')?'show':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                                href="{{route('host.profile.update',[auth('host')->id()])}}" title="{{translate('profile')}}">
                                <i class="tio-home-vs-1-outlined nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{translate('profile')}}
                                </span>
                            </a>
                        </li>

                       




                    </ul>
                </div>
            </div>
        </div>
    </aside>
</div>