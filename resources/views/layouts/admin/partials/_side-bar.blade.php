@php
use App\Utils\Helpers;
use App\Enums\EmailTemplateKey;
$eCommerceLogo = getWebConfig(name: 'company_web_logo');
@endphp

<aside class="js-aside aside d-none d-lg-block">
    <div class="aside-header d-flex align-items-center gap-2 justify-content-between">
        <a class="navbar-logo" href="{{ route('admin.dashboard.index') }}">
            <img height="40" src="{{ getStorageImages(path: $eCommerceLogo, type: 'backend-logo') }}"
                alt="{{ translate('logo') }}">
        </a>
        <button type="button" class="js-aside-toggle navbar-aside-toggle btn-icon border-0">
            <i class="fi fi-rr-menu-burger"></i>
        </button>
    </div>
    <div class="aside-body search-aside-attribute-container py-4 pt-0">
        <div class="aside-search-form pt-lg-3 pb-3">
            <div class="input-group flex-nowrap">
                <input type="text" class="form-control search-aside-attribute"
                    placeholder="{{ translate('search_menu') }}">
                <span class="input-group-text"><i class="fi fi-rr-search"></i></span>
            </div>
        </div>

        <ul class="aside-nav navbar-nav gap-2">
            <li>
                <a class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}"
                    title="{{ translate('dashboard') }}" href="{{ route('admin.dashboard.index') }}">
                    <i class="fi fi-sr-home"></i>
                    <span class="aside-mini-hidden-element text-truncate">
                        {{ translate('dashboard') }}
                    </span>
                </a>
            </li>

            @if(Helpers::module_permission_check('host_registration'))
            <li class="nav-item nav-item_title {{ (Request::is('admin/customer/list') || Request::is('admin/customer/view*') || Request::is('admin/customer/subscriber-list')||Request::is('admin/vendors/add') || Request::is('admin/vendors/list') || Request::is('admin/delivery-man*')) ? 'scroll-here' : '' }}">
                <small class="nav-subtitle" title="">{{ translate('host_registration') }}</small>
            </li>



            <li class="{{ Request::is('admin/vendors*') || Request::is('admin/vendors/withdraw-method/*') || (Request::is('admin/orders/details/*') && request()->has('vendor-order-list')) ? 'sub-menu-opened' : '' }}">
                <a class="nav-link nav-link-toggle {{ Request::is('admin/vendors*') || Request::is('admin/vendors/withdraw-method/*') || (Request::is('admin/orders/details/*') && request()->has('vendor-order-list')) ? 'active' : '' }}"
                    href="javascript:" title="{{ translate('registration_Requests') }}">
                    <i class="fi fi-sr-seller"></i>
                    <span
                        class="aside-mini-hidden-element flex-grow-1 d-flex justify-content-between align-items-center">
                        <span class="text-truncate max-w-180">
                            {{ translate('registration_Requests') }}
                        </span>
                        <i class="fi fi-sr-angle-down"></i>
                    </span>
                </a>
                <ul class="aside-submenu navbar-nav">
                    <li class="nav-item px-3 py-2 fw-semibold text-dark bg-section2 aside-mini-show-element">{{ translate('Hotel_Applications') }}</li>

                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('admin/applications/hotel/list') ||Request::is('admin/applications/hotelview*') ? 'active' : '' }}"
                            title="{{ translate('Hotel_Registration') }}" href="{{ route('admin.applications.hotel-list') }}">
                            <span class="text-truncate">
                                {{ translate('Hotel_Applications') }}
                            </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('admin/applications/hotel/tour') ||Request::is('admin/applications/tour/view*') ? 'active' : '' }}"
                            title="{{ translate('tour_Registration') }}" href="{{ route('admin.applications.tour-list') }}">
                            <span class="text-truncate">
                                {{ translate('tour_Applications') }}
                            </span>
                        </a>
                    </li>

                </ul>
            </li>
            @endif


            @if(Helpers::module_permission_check('property_management'))
            <li class="nav-item nav-item_title {{ (Request::is('admin/report/earning') || Request::is('admin/report/inhouse-product-sale') || Request::is('admin/report/vendor-report') || Request::is('admin/report/earning') || Request::is('admin/transaction/list') || Request::is('admin/refund-section/refund-list') || Request::is('admin/stock/product-in-wishlist') || Request::is('admin/reviews*') || Request::is('admin/stock/product-stock') || Request::is('admin/transaction/wallet-bonus') || Request::is('admin/report/order')) ? 'scroll-here' : '' }}">
                <small class="nav-subtitle" title="">
                    {{ translate('property_management') }}
                </small>
            </li>


            <li>
                <a class="nav-link {{ Request::is('admin/report/order') ? 'active' : '' }}"
                    href="{{ route('admin.applications.hotels.all') }}" title="{{ translate('all_Hotels') }}">
                    <i class="fi fi-sr-rectangle-list"></i>
                    <span class="aside-mini-hidden-element text-truncate">
                        {{ translate('all_Hotels') }}
                    </span>
                </a>
            </li>
            <li>
                <a class="nav-link {{ Request::is('admin/report/order') ? 'active' : '' }}"
                    href="{{ route('admin.applications.tours.all') }}" title="{{ translate('all_Tours') }}">
                    <i class="fi fi-sr-rectangle-list"></i>
                    <span class="aside-mini-hidden-element text-truncate">
                        {{ translate('all_Tours') }}
                    </span>
                </a>
            </li>
            @endif



            @if(Helpers::module_permission_check('user_section'))
            <li class="nav-item nav-item_title {{ (Request::is('admin/customer/list') || Request::is('admin/customer/view*') || Request::is('admin/customer/subscriber-list')||Request::is('admin/vendors/add') || Request::is('admin/vendors/list') || Request::is('admin/delivery-man*')) ? 'scroll-here' : '' }}">
                <small class="nav-subtitle" title="">{{ translate('user_management') }}</small>
            </li>

            <li class="{{ (Request::is('admin/customer/wallet*') || Request::is('admin/customer/list') || Request::is('admin/customer/view*') || Request::is('admin/reviews*') || Request::is('admin/customer/loyalty/report')) ? 'sub-menu-opened' : '' }}">
                <a class="nav-link nav-link-toggle {{ (Request::is('admin/customer/wallet*') || Request::is('admin/customer/list') || Request::is('admin/customer/view*') || Request::is('admin/reviews*') || Request::is('admin/customer/loyalty/report')) ? 'active' : '' }}"
                    href="javascript:" title="{{ translate('customers') }}">
                    <i class="fi fi-sr-user"></i>
                    <span
                        class="aside-mini-hidden-element flex-grow-1 d-flex justify-content-between align-items-center">
                        <span class="text-truncate max-w-180">
                            {{ translate('customers') }}
                        </span>
                        <i class="fi fi-sr-angle-down"></i>
                    </span>
                </a>
                <ul class="aside-submenu navbar-nav">
                    <li class="nav-item px-3 py-2 fw-semibold text-dark bg-section2 aside-mini-show-element">{{ translate('customers') }}</li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('admin/customer/list') || Request::is('admin/customer/view*') ? 'active' : '' }}"
                            href="{{ route('admin.customer.list') }}" title="{{ translate('Customer_List') }}">
                            <span class="text-truncate">{{ translate('customer_List') }} </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('admin/reviews*') ? 'active' : '' }}"
                            href="{{ route('admin.reviews.list') }}" title="{{ translate('customer_Reviews') }}">
                            <span class="text-truncate">
                                {{ translate('customer_Reviews') }}
                            </span>
                        </a>
                    </li>

                </ul>
            </li>

            <li class="{{ Request::is('admin/hosts*') || Request::is('admin/hosts/withdraw-method/*') || (Request::is('admin/hosts/details/*') && request()->has('vendor-order-list')) ? 'sub-menu-opened' : '' }}">
                <a class="nav-link nav-link-toggle {{ Request::is('admin/vendors*') || Request::is('admin/hosts/withdraw-method/*') || (Request::is('admin/orders/details/*') && request()->has('vendor-order-list')) ? 'active' : '' }}"
                    href="javascript:" title="{{ translate('host') }}">
                    <i class="fi fi-sr-seller"></i>
                    <span
                        class="aside-mini-hidden-element flex-grow-1 d-flex justify-content-between align-items-center">
                        <span class="text-truncate max-w-180">
                            {{ translate('host') }}
                        </span>
                        <i class="fi fi-sr-angle-down"></i>
                    </span>
                </a>
                <ul class="aside-submenu navbar-nav">
                    <li class="nav-item px-3 py-2 fw-semibold text-dark bg-section2 aside-mini-show-element">{{ translate('Host') }}</li>

                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('admin/hosts/list') ||Request::is('admin/hosts/view*') ? 'active' : '' }}"
                            title="{{ translate('vendor_List') }}" href="{{ route('admin.hosts.host-list') }}">
                            <span class="text-truncate">
                                {{ translate('host_List') }}
                            </span>
                        </a>
                    </li>

                </ul>
            </li>
            @endif

            @if(Helpers::module_permission_check('booking_management'))
            <li class="nav-item nav-item_title {{ Request::is('admin/orders*')?((Request::is('admin/orders/details/*') && request()->has('vendor-order-list')) ? '' : 'scroll-here'):''}}">
                <small class="nav-subtitle" title="">{{ translate('booking_management') }}</small>
            </li>
            <li class="{{ Request::is('admin/orders*') ? 'sub-menu-opened' : ''}}">
                <a class="nav-link nav-link-toggle {{ Request::is('admin/orders*')?((Request::is('admin/orders/details/*') && request()->has('vendor-order-list')) ? '' : 'active'):''}}"
                    href="javascript:" title="{{ translate('bookings') }}">
                    <i class="fi fi-sr-shopping-cart"></i>
                    <span
                        class="aside-mini-hidden-element flex-grow-1 d-flex justify-content-between align-items-center">
                        <span class="text-truncate max-w-180">{{ translate('bookings') }}</span>
                        <i class="fi fi-sr-angle-down"></i>
                    </span>
                </a>
                <ul class="aside-submenu navbar-nav">
                    <li class="nav-item px-3 py-2 fw-semibold text-dark bg-section2 aside-mini-show-element">{{ translate('orders') }}</li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('admin/orders/list/all') ? 'active' : '' }}"
                            href="#" title="{{ translate('all') }}">
                            <span class="flex-grow-1 text-truncate">
                                {{ translate('all') }}
                            </span>
                            <span class="badge fw-bold badge-info badge-sm text-bg-info">
                                0 </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('admin/orders/list/pending') ? 'active' : '' }}"
                            href="" title="{{ translate('pending') }}">
                            <span class="flex-grow-1 text-truncate">
                                {{ translate('booked') }}
                            </span>
                            <span class="badge fw-bold badge-info badge-sm text-bg-info">
                                0 </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('admin/orders/list/confirmed') ? 'active' : '' }}"
                            href=""
                            title="{{ translate('complete') }}">
                            <span class="flex-grow-1 text-truncate">
                                {{ translate('complete') }}
                            </span>
                            <span class="badge fw-bold badge-success badge-sm text-bg-success">
                                0 </span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('admin/orders/list/canceled') ? 'active' : '' }}"
                            href="" title="{{ translate('canceled') }}">
                            <span class="flex-grow-1 text-truncate">
                                {{ translate('canceled') }}
                            </span>
                            <span class="badge fw-bold badge-danger badge-sm text-bg-danger">
                                0 </span>
                        </a>
                    </li>
                </ul>
            </li>
            @endif


            @if(Helpers::module_permission_check('property_Settings'))
            <li class="nav-item nav-item_title {{ (Request::is('admin/customer/list') || Request::is('admin/customer/view*') || Request::is('admin/customer/subscriber-list')||Request::is('admin/vendors/add') || Request::is('admin/vendors/list') || Request::is('admin/delivery-man*')) ? 'scroll-here' : '' }}">
                <small class="nav-subtitle" title="">{{ translate('property_Settings') }}</small>
            </li>

            <li>
                <a class="nav-link {{ Request::is('admin/report/order') ? 'active' : '' }}"
                    href="{{ route('admin.settings.property') }}" title="{{ translate('property_Settings') }}">
                    <i class="fi fi-sr-user-skill-gear"></i>
                    <span class="aside-mini-hidden-element text-truncate">
                        {{ translate('property_Settings') }}
                    </span>
                </a>
            </li>


            @endif

            @if(Helpers::module_permission_check('payouts_Management'))
            <li class="nav-item nav-item_title {{ (Request::is('admin/report/earning') || Request::is('admin/report/inhouse-product-sale') || Request::is('admin/report/vendor-report') || Request::is('admin/report/earning') || Request::is('admin/transaction/list') || Request::is('admin/refund-section/refund-list') || Request::is('admin/stock/product-in-wishlist') || Request::is('admin/reviews*') || Request::is('admin/stock/product-stock') || Request::is('admin/transaction/wallet-bonus') || Request::is('admin/report/order')) ? 'scroll-here' : '' }}">
                <small class="nav-subtitle" title="">
                    {{ translate('payouts_Management') }}
                </small>
            </li>


            <li>
                <a class="nav-link {{ Request::is('admin/report/order') ? 'active' : '' }}"
                    href="#" title="{{ translate('payouts') }}">
                    <i class="fi fi-sr-rectangle-list"></i>
                    <span class="aside-mini-hidden-element text-truncate">
                        {{ translate('payouts') }}
                    </span>
                </a>
            </li>
            @endif

            @if(Helpers::module_permission_check('report'))
            <li class="nav-item nav-item_title {{ (Request::is('admin/report/earning') || Request::is('admin/report/inhouse-product-sale') || Request::is('admin/report/vendor-report') || Request::is('admin/report/earning') || Request::is('admin/transaction/list') || Request::is('admin/refund-section/refund-list') || Request::is('admin/stock/product-in-wishlist') || Request::is('admin/reviews*') || Request::is('admin/stock/product-stock') || Request::is('admin/transaction/wallet-bonus') || Request::is('admin/report/order')) ? 'scroll-here' : '' }}">
                <small class="nav-subtitle" title="">
                    {{ translate('reports_&_Analysis') }}
                </small>
            </li>


            <li>
                <a class="nav-link {{ Request::is('admin/report/order') ? 'active' : '' }}"
                    href="#" title="{{ translate('booking_Report') }}">
                    <i class="fi fi-sr-rectangle-list"></i>
                    <span class="aside-mini-hidden-element text-truncate">
                        {{ translate('booking_Report') }}
                    </span>
                </a>
            </li>
            @endif






            @if(Helpers::module_permission_check('business_settings'))
            <li class="nav-item nav-item_title">
                <small class="nav-subtitle" title="">
                    {{ translate('Business_Settings') }}
                </small>
            </li>

            <li>
                <a class="nav-link {{
                                (Request::is('admin/business-settings/web-config') ||
                                Request::is('admin/business-settings/web-config/refund-setup') ||
                                Request::is('admin/business-settings/website-setup') ||
                                Request::is('admin/product-settings')||
                                Request::is('admin/business-settings/payment-method/payment-option') ||
                                Request::is('admin/business-settings/vendor-settings') ||
                                Request::is('admin/customer/customer-settings') ||
                                Request::is('admin/business-settings/delivery-man-settings') ||
                                Request::is('admin/business-settings/shipping-method/update'.'*') ||
                                Request::is('admin/business-settings/shipping-method/index') ||
                                Request::is('admin/business-settings/order-settings/index') ||
                                Request::is('admin/business-settings/invoice-settings') ||
                                Request::is('admin/business-settings/delivery-restriction')) ? 'active' : '' }}"
                    href="{{ route('admin.business-settings.web-config.index') }}"
                    title="{{ translate('Business_Setup') }}">
                    <i class="fi fi-sr-settings"></i>
                    <span class="aside-mini-hidden-element text-truncate flex-grow-1">
                        {{ translate('Business_Setup') }}
                    </span>
                </a>
            </li>


            <li>
                <a class="nav-link {{
                            (Request::is('admin/seo-settings/web-master-tool') ||
                            Request::is('admin/seo-settings/robot-txt') ||
                            Request::is('admin/seo-settings/sitemap') ||
                            Request::is('admin/seo-settings/robots-meta-content*') ||
                            Request::is('admin/seo-settings/error-logs/index')) ? 'active' : ''
                        }}"
                    href="{{ route('admin.seo-settings.robots-meta-content.index') }}" title="{{ translate('SEO_Settings') }}">
                    <i class="fi fi-sr-analyse"></i>
                    <span class="aside-mini-hidden-element text-truncate flex-grow-1">
                        {{ translate('SEO_Settings') }}
                    </span>
                </a>
            </li>



            <li class="{{ Request::is('admin/pages-and-media*') || Request::is('admin/pages-and-media/social-media') ? 'sub-menu-opened' : '' }}">
                <a class="nav-link nav-link-toggle {{ Request::is('admin/pages-and-media*') || Request::is('admin/pages-and-media/social-media') || Request::is('admin/helpTopic/*') ? 'active' : '' }}"
                    href="javascript:" title="{{ translate('Pages_&_Media') }}">
                    <i class="fi fi-sr-document"></i>
                    <span
                        class="aside-mini-hidden-element flex-grow-1 d-flex justify-content-between align-items-center">
                        <span class="text-truncate max-w-180">
                            {{ translate('Pages_&_Media') }}
                        </span>
                        <i class="fi fi-sr-angle-down"></i>
                    </span>
                </a>
                <ul class="aside-submenu navbar-nav">
                    <li class="nav-item px-3 py-2 fw-semibold text-dark bg-section2 aside-mini-show-element">{{ translate('pages_&_Media') }}</li>
                    <li class="nav-item">
                        <a class="nav-link {{(
                            Request::is('admin/pages-and-media/list') ||
                            Request::is('admin/pages-and-media/page*') ||
                            Request::is('admin/pages-and-media/privacy-policy') ||
                            Request::is('admin/pages-and-media/about-us') ||
                            Request::is('admin/helpTopic/index') ||
                            Request::is('admin/pages-and-media/features-section') ||
                            Request::is('admin/pages-and-media/company-reliability')) ? 'active' : '' }}"
                            href="{{ route('admin.pages-and-media.list') }}"
                            title="{{ translate('business_Pages') }}">
                            <span class="text-truncate">
                                {{ translate('business_Pages') }}
                            </span>
                        </a>
                    </li>
                    <!-- <li>
                            <a class="nav-link {{ Request::is('admin/pages-and-media/social-media') ? 'active' : '' }}"
                               href="{{ route('admin.pages-and-media.social-media') }}"
                               title="{{ translate('social_Media_Links') }}">
                                <span class="text-truncate">
                                    {{ translate('social_Media_Links') }}
                                </span>
                            </a>
                        </li> -->



                </ul>
            </li>
            @endif

            @if(Helpers::module_permission_check('system_settings'))
            <li class="nav-item nav-item_title">
                <small class="nav-subtitle" title="">
                    {{ translate('System_Settings') }}
                </small>
            </li>

            <li>
                <a class="nav-link
                {{
                    (Request::is('admin/system-setup/environment-setup') ||
                    Request::is('admin/system-setup/app-settings') ||
                    Request::is('admin/system-setup/sitemap') ||
                    Request::is('admin/system-setup/currency/view') ||
                    Request::is('admin/system-setup/web-config/db-index') ||
                    Request::is('admin/system-setup/language*') ||
                    Request::is('admin/system-setup/software-update') ||
                    Request::is('admin/system-setup/cookie-settings') ||
                    Request::is('admin/system-setup/web-config/app-settings') ||
                    Request::is('admin/system-setup/invoice-settings/') ||
                    Request::is('admin/business-settings/delivery-restriction')) ||
                    Request::is('admin/system-setup/db-index') ? 'active' : '' }}"
                    href="{{ route('admin.system-setup.language.index') }}"
                    title="{{ translate('System_Setup') }}">
                    <i class="fi fi-sr-customize"></i>
                    <span class="aside-mini-hidden-element text-truncate flex-grow-1">
                        {{ translate('System_Setup') }}
                    </span>
                </a>
            </li>

            <li>
                <a class="nav-link
                {{
                    Request::is('admin/system-setup/login-settings/login-url-setup')  ||
                    Request::is('admin/system-setup/login-settings/customer-login-setup') ||
                    Request::is('admin/system-setup/login-settings/otp-setup') ? 'active' : '' }}"
                    href="{{ route('admin.system-setup.login-settings.customer-login-setup') }}"
                    title="{{ translate('Login_Settings') }}">
                    <i class="fi fi-sr-user-skill-gear"></i>
                    <span class="aside-mini-hidden-element text-truncate flex-grow-1">
                        {{ translate('Login_Settings') }}
                    </span>
                </a>
            </li>



            @endif

            @if(Helpers::module_permission_check('3rd_party_setup'))
            <li class="nav-item nav-item_title">
                <small class="nav-subtitle" title="">
                    {{ translate('3rd_Party_Setup') }}
                </small>
            </li>

            <li>
                <a class="nav-link
                {{ Request::is('admin/third-party/payment-method') ||
                Request::is('admin/third-party/offline-payment-method/index')||
                Request::is('admin/third-party/offline-payment-method*') ? 'active' : '' }}"
                    href="{{ route('admin.third-party.payment-method.index') }}"
                    title="{{ translate('Payment_Methods') }}">
                    <i class="fi fi-sr-credit-card"></i>
                    <span class="aside-mini-hidden-element text-truncate flex-grow-1">
                        {{ translate('Payment_Methods') }}
                    </span>
                </a>
            </li>

            <li>
                <a class="nav-link
                {{ Request::is('admin/third-party/firebase-configuration/setup') ||
                    Request::is('admin/third-party/firebase-configuration/authentication') ? 'active' : '' }}"
                    href="{{ route('admin.third-party.firebase-configuration.setup') }}"
                    title="{{ translate('Firebase') }}">
                    <i class="fi fi-sr-database"></i>
                    <span class="aside-mini-hidden-element text-truncate flex-grow-1">
                        {{ translate('Firebase') }}
                    </span>
                </a>
            </li>

            <li>
                <a class="nav-link {{ Request::is('admin/third-party/mail') ||
                            Request::is('admin/third-party/sms-module') ||
                            Request::is('admin/third-party/recaptcha') ||
                            Request::is('admin/third-party/social-login/view') ||
                            Request::is('admin/third-party/social-media-chat/view') ||
                            Request::is('admin/third-party/storage-connection-settings/index') ||
                            Request::is('admin/third-party/map-api') ? 'active'  :'' }}"
                    href="{{ route('admin.third-party.social-login.view') }}"
                    title="{{ translate('Other_Configuration') }}">
                    <i class="fi fi-sr-workflow-setting-alt"></i>
                    <span class="aside-mini-hidden-element text-truncate flex-grow-1">
                        {{ translate('Other_Configuration') }}
                    </span>
                </a>
            </li>
            @endif

            @if(count(config('addon_admin_routes'))>0)
            <li>
                <a class="nav-link nav-link-toggle @foreach(config('addon_admin_routes') as $routes)
                            @foreach($routes as $route)
                                {{ strstr(Request::url(), $route['path']) ? 'active' : '' }}
                            @endforeach
                        @endforeach" href="javascript:" title="{{ translate('addon_Menus') }}">
                    <i class="fi fi-rr-home"></i>
                    <span
                        class="aside-mini-hidden-element flex-grow-1 d-flex justify-content-between align-items-center">
                        <span class="text-truncate max-w-180">
                            {{ translate('addon_Menus') }}
                        </span>
                        <i class="fi fi-sr-angle-down"></i>
                    </span>
                </a>
                <ul class="aside-submenu navbar-nav">
                    <li class="nav-item px-3 py-2 fw-semibold text-dark bg-section2 aside-mini-show-element">
                        {{ translate('addon_Menus') }}
                    </li>

                    @foreach(config('addon_admin_routes') as $routes)
                    @foreach($routes as $route)
                    <li>
                        <a class="nav-link {{strstr(Request::url(), $route['path']) ? 'active' : '' }}"
                            href="{{ $route['url'] }}" title="{{ translate($route['name']) }}">
                            <span class="text-truncate">
                                {{ translate($route['name']) }}
                            </span>
                        </a>
                    </li>
                    @endforeach
                    @endforeach
                </ul>
            </li>
            @endif

            <li class="nav-item pt-5 mt-5">
                <div class="pt-4"></div>
            </li>
        </ul>
    </div>
</aside>