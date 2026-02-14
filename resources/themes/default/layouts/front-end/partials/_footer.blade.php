    <footer class="footer-section mt-5">
        <div class="container">

            <!-- Main Footer Row -->
            <div class="row gy-4">

                <!-- Logo Column -->
                <div class="col-6 col-sm-6 col-md-4 col-lg">
                    <div class="footer-logo">
                        <a class="d-block" href="{{ route('home') }}">
                            <img class="{{ Session::get('direction') === 'rtl' ? 'right-align' : '' }}"
                                src="{{ getStorageImages(path: $web_config['footer_logo'], type: 'logo') }}"
                                alt="{{ $web_config['company_name'] }}" />
                        </a>
                    </div>
                    <!-- @if((isset($web_config['ios']['status']) && $web_config['ios']['status']) || (isset($web_config['android']['status']) && $web_config['android']['status']))
                    <div class="mt-4 pt-lg-4">
                        <h6 class="text-uppercase font-weight-bold footer-header align-items-center text-start">
                            {{ translate('download_our_app') }}
                        </h6>
                    </div>
                    @endif

                    <div class="store-contents d-flex pr-lg-4">
                        @if(isset($web_config['ios']['status']) && $web_config['ios']['status'])
                        <div class="me-2 mb-2">
                            <a class="" href="{{ $web_config['ios']['link'] }}" role="button">
                                <img width="100"
                                    src="{{ theme_asset(path: "public/assets/front-end/png/apple_app.png")}}"
                                    alt="">
                            </a>
                        </div>
                        @endif

                        @if(isset($web_config['android']['status']) && $web_config['android']['status'])
                        <div class="me-2 mb-2">
                            <a href="{{ $web_config['android']['link'] }}" role="button">
                                <img width="100"
                                    src="{{ theme_asset(path: "public/assets/front-end/png/google_app.png")}}"
                                    alt="">
                            </a>
                        </div>
                        @endif
                    </div> -->
                </div>

                <!-- Explore -->
                <div class="col-6 col-md-4 col-lg">
                    <h6 class="footer-title">{{ translate('explore') }}</h6>
                    <ul class="footer-links">
                        <li><a href="{{ route('business-page.view', ['slug' => 'about-us']) }}">{{ translate('About_BookLuxor.com') }}</a></li>
                        <li><a href="{{ route('business-page.view', ['slug' => 'destinations']) }}">{{ translate('Destinations') }}</a></li>
                        <li><a href="{{ route('business-page.view', ['slug' => 'travel-guides']) }}">{{ translate('Travel_Guides') }}</a></li>
                        <li><a href="{{ route('host.auth.registration.index') }}">{{ translate('Become_Host') }}</a></li>
                    </ul>
                </div>

                <!-- Customer Service -->
                <div class="col-6 col-md-4 col-lg">
                    <h6 class="footer-title">{{ translate('customer_service') }}</h6>
                    <ul class="footer-links">
                        <li><a href="{{ route('contacts') }}">{{ translate('contact_Us') }}</a></li>
                        <li><a href="{{ route('helpTopic') }}">{{ translate('faqs') }}</a></li>
                        <li><a href="{{ route('business-page.view', ['slug' => 'cancellation-policy']) }}">{{ translate('cancellation_Policy') }}</a></li>
                        <li><a href="{{ route('business-page.view', ['slug' => 'booking-policies']) }}">{{ translate('booking_policies') }}</a></li>
                    </ul>
                </div>

                <!-- Terms & Setting -->
                <div class="col-6 col-md-4 col-lg">
                    <h6 class="footer-title">{{ translate('terms_and_setting') }}</h6>
                    <ul class="footer-links">
                        <li><a href="{{ route('business-page.view', ['slug' => 'privacy-policy']) }}">{{ translate('privacy_&_Cookies') }}</a></li>
                        <li><a href="{{ route('business-page.view', ['slug' => 'terms-and-conditions']) }}">{{ translate('terms_of_Service') }}</a></li>
                        <li><a href="/footer/feedback-suggestion.html">{{ translate('feedback_&_Suggestions') }}</a></li>
                    </ul>
                </div>

            </div>

            <hr class="footer-divider">

            <div class="text-center footer-copy">
                {{ $web_config['copyright_text'] }}
            </div>

        </div>

        @php($cookie = $web_config['cookie_setting'] ? json_decode($web_config['cookie_setting']['value'], true) : null)
        @if($cookie && $cookie['status']==1)
        <section id="cookie-section"></section>
        @endif
    </footer>

