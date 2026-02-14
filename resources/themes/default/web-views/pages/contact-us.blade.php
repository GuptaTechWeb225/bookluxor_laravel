@extends('layouts.front-end.app')

@section('title',translate('contact_us'))

@push('css_or_js')
<link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/plugin/intl-tel-input/css/intlTelInput.css') }}">
@endpush

@section('content')
<div class="__inline-58">
    <div class="container rtl" style="margin-top: 7rem;">
        <div class="row">
            <div class="col-md-12 contact-us-page sidebar_heading mb-2">
                <h1 class="h3 mb-0 ">{{ translate('contact_us') }}</h1>
                <p>{{ translate('Have questions or need assistance? Reach out to us and our team will get back to you as soon as possible.') }}</p>
            </div>
        </div>
    </div>

    <div class="container rtl text-align-direction">
        <div class="row no-gutters g-4 py-2">

            <div class="col-lg-6">
                <div class="card shadow-sm p-4 rounded-4 bg-white">
                    <div class="card-body for-send-message">
                        <h2 class="h4 mb-4 font-semibold text-black">{{translate('send_us_a_message')}}</h2>
                        <form action="{{route('contact.store')}}" method="POST" id="getResponse">
                            @csrf
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>{{translate('your_name')}}</label>
                                        <input class="form-control name" name="name" type="text"
                                            value="{{ old('name') }}" placeholder="{{ translate('John_Doe') }}" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="cf-email">{{translate('email_address')}}</label>
                                        <input class="form-control email" name="email" type="email"
                                            value="{{ old('email') }}"
                                            placeholder="{{ translate('enter_email_address') }}" required>

                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="cf-phone">{{translate('your_phone')}}</label>
                                        <input class="form-control mobile_number phone-input-with-country-picker" type="number"
                                            value="{{ old('mobile_number') }}" placeholder="{{translate('contact_number')}}" required>

                                        <div class="">
                                            <input type="hidden" class="country-picker-country-code w-50" name="country_code" readonly>
                                            <input type="hidden" class="country-picker-phone-number w-50" name="mobile_number" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="cf-subject">{{translate('subject')}}:</label>
                                        <input class="form-control subject" type="text" name="subject"
                                            value="{{ old('subject') }}" placeholder="{{translate('short_title')}}" required>

                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="cf-message">{{translate('message')}}</label>
                                        <textarea class="form-control message" name="message" placeholder="Write your message here..." rows="4" required>{{ old('subject') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class=" ">
                                <button class="btn btn--primary w-100 rounded-pill fw-semibold" type="submit">{{translate('send_Message')}}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 iframe-full-height-wrap ">
                <h5 class="fw-bold mb-4">{{ translate('Reach Out Directly') }}</h5>
               <div class="row g-2">

   <div class="col-md-6">
    <div class="card shadow-sm p-3 rounded-4 d-flex flex-row align-items-center h-100">
        <i class="bi bi-telephone-fill text-primary fs-3 me-3"></i>
        <div>
            <h6 class="fw-bold mb-1">{{ translate('Phone') }}</h6>
            <p class="mb-0">
                <a href="tel:{{ preg_replace('/\s+/', '', $web_config['phone']) }}"
                   class="text-muted text-decoration-none">
                    {{ $web_config['phone'] }}
                </a>
            </p>
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="card shadow-sm p-3 rounded-4 d-flex flex-row align-items-center h-100">
        <i class="bi bi-envelope-fill text-primary fs-3 me-3"></i>
        <div>
            <h6 class="fw-bold mb-1">{{ translate('Email') }}</h6>
            <p class="mb-0">
                <a href="mailto:{{ $web_config['email'] }}"
                   class="text-muted text-decoration-none">
                    {{ $web_config['email'] }}
                </a>
            </p>
        </div>
    </div>
</div>


    <div class="col-md-12">
        <div class="card shadow-sm p-3 rounded-4 d-flex flex-row align-items-center h-100">
            <i class="bi bi-geo-alt-fill text-primary fs-3 me-3"></i>
            <div>
                <h6 class="fw-bold mb-1">{{ translate('Address') }}</h6>
                <p class="mb-0 text-muted">{{ $web_config['shop_address'] }}</p>
            </div>
        </div>
    </div>

    <!-- FULL WIDTH MAP -->
    @if(getWebConfig('map_api_status') == 1)
    <div class="col-12">
        <div class="card shadow-sm rounded-4 overflow-hidden">
            <div id="location-map-canvas" style="height: 220px;"></div>
        </div>
    </div>
    @endif

</div>

            </div>
        </div>
    </div>
</div>



<span id="get-default-latitude" data-latitude="{{ getWebConfig('default_location')['lat'] ?? '-33.8688' }}"></span>
<span id="get-default-longitude" data-longitude="{{ getWebConfig('default_location')['lng'] ?? '151.2195' }}"></span>
@endsection


@push('script')
@if(getWebConfig('map_api_status') == 1)
<script src="https://maps.googleapis.com/maps/api/js?key={{ getWebConfig('map_api_key') }}&callback=googleMapInitialize&loading=async&libraries=places&v=3.56"
    defer>
</script>
@endif
<script src="{{ dynamicAsset(path: 'public/assets/backend/admin/js/business-settings/general-page.js') }}"></script>

<script src="{{ theme_asset(path: 'public/assets/front-end/plugin/intl-tel-input/js/intlTelInput.js') }}"></script>
<script src="{{ theme_asset(path: 'public/assets/front-end/js/country-picker-init.js') }}"></script>
@endpush