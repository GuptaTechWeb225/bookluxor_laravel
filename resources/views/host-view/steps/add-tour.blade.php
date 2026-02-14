


<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ session()->get('direction') ?? 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="_token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $web_config['fav_icon']['path'] }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $web_config['fav_icon']['path'] }}">
        <title>{{ translate('host_Tour')}}</title>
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
    
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/back-end/css/toastr.css') }}"/>



    {!! ToastMagic::styles() !!}
</head> 


<body>
@include('host-view.steps.partials.host-nav')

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
    <div class="container pt-3">
    
        <h4 class="text-center">Add All Tour Details Here</h4>
        <div class="steps-counter">
            <div class="steps-progress d-flex align-items-center justify-content-center">
                <div class="step"><span>1</span></div>
                <div class="line"></div>

                <div class="step"><span>2</span></div>
                <div class="line"></div>

                <div class="step active"><span>3</span></div>
                <div class="line"></div>

                <div class="step"><span>4</span></div>
                <div class="line"></div>

                <div class="step"><span>5</span></div>
                <div class="line"></div>

     <div class="step"><span>6</span></div>
                <div class="line"></div>
                 <div class="step"><span>7</span></div>
             
                          </div>
        </div>

         <form id="tourForm"
            method="POST"
            action="{{route('host.add.tours.store') }}">

            @csrf
        <div class="step-wrapper mb-2" data-flow="tour">
              <div class="step-card p-4 active">
                    <div class="card border-0 shadow">
                        <div class="card-body">
                            <h3> Tour Location</h3>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <div>
                                        <label class="form-label">Complete Address</label>
                                        <input type="text" class="form-control" name="address"
                                            id="address" value="{{ old('address', $hotel?->address ?? '') }}" data-required="true" readonly>
                                    </div>
                                    <div>
                                        <label class="form-label">City</label>
                                        <input type="text" class="form-control" name="city"
                                            id="city" value="{{ old('city', $hotel?->city ?? '') }}" data-required="true" readonly>
                                    </div>
                                    <div>
                                        <label class="form-label">Country</label>
                                        <input type="text" class="form-control" name="country"
                                            id="country" value="{{ old('country', $hotel?->country ?? '') }}" data-required="true" readonly>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <label class="form-label">Latitude</label>
                                            <input type="text" class="form-control" name="latitude"
                                                id="latitude" value="{{ old('latitude', $hotel?->latitude ?? '') }}" data-required="true" readonly>
                                        </div>

                                        <div class="col-6">
                                            <label class="form-label">Longitude</label>
                                            <input type="text" class="form-control" name="longitude"
                                                id="longitude" value="{{ old('longitude', $hotel?->longitude ?? '') }}" data-required="true" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mt-3">
                                    @if(getWebConfig('map_api_status') == 1)
                                    <div class="map-wrapper">
                                        <div id="location-map-canvas" style="height: 280px;"></div>
                                    </div>
                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <div class="step-card p-4">
                <div class="card border-0 shadow">
                    <div class="card-body">
                        <h3 class="mb-3">About Tour</h3>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="fw-semibold mb-1">
                                    Tour Name
                                </label>
                                <input type="text" class="form-control" name="name" placeholder="Tour Name" value="" data-required="true">
                                <small class="text-muted">
                                    Tourist will see this name when searching for a tour.
                                </small>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">
                                    Select Tour Type
                                </label>

                             <select class="form-select" name="tour_type_id" data-placeholder="Select Tour type" data-required="true">
                                <option selected disabled>Select Type</option>

                                @foreach($tourTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        </div>
                        <hr>

                        <div class="mb-4">
                            <label class="fw-semibold mb-2">
                                What is the star rating of your tour?
                            </label>

                            <div class="form-check mb-2">
                                <input class="form-check-input"
                                    type="radio"
                                    name="rating"
                                    id="rating0"
                                    value="0"
                                    {{ old('rating') == 0 ? 'checked' : '' }}>
                                <label class="form-check-label" for="rating0">N/A</label>
                            </div>

                            @for ($i = 1; $i <= 5; $i++)
                                <div class="form-check mb-2">
                                    <input class="form-check-input"
                                        type="radio"
                                        name="rating"
                                        id="rating{{ $i }}"
                                        value="{{ $i }}"
                                        {{ old('rating') == $i ? 'checked' : '' }}>
                                    <label class="form-check-label" for="rating{{ $i }}">
                                        {{ $i }} star{{ $i > 1 ? 's' : '' }}
                                        @for ($star = 0; $star < $i; $star++)
                                            <i class="bi bi-star-fill text-warning"></i>
                                        @endfor
                                    </label>
                                </div>
                            @endfor
                        </div>

                        <hr>
                    </div>
                </div>
            </div>
            <div class="step-card p-4">
                <div class="card border-0 shadow">
                    <div class="card-body">
                        <h3 class="fw-semibold mb-4">Tell Us More about your tour</h3>
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label class="form-label fw-medium">Full Description</label>
                                    <textarea class="form-control" rows="4" name="description"
                                        placeholder="Detailed description of the activity" data-required="true"></textarea>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-medium">Highlights</label>

                                    <ul class="list-unstyled mb-2" id="highlightList"></ul>

                                    <button type="button" class="btn btn-outline-primary btn-sm"
                                        onclick="toggleHighlightBox()">
                                        + Add Highlight
                                    </button>

                                    <div id="highlightBox" class="mt-3 d-none">
                                        <input type="text" id="highlightInput"  name="highlight_names[]" class="form-control mb-2"
                                            placeholder="e.g. Dune bashing adventure">

                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-primary btn-sm px-4"
                                                onclick="saveHighlight()">Save</button>
                                            <button type="button" class="btn btn-light btn-sm px-4"
                                                onclick="toggleHighlightBox()">Cancel</button>
                                        </div>
                                    </div>

                                    <small class="text-muted d-block mt-2">
                                        Add key points users will love
                                    </small>
                                </div>

                            </div>
                            <div class="col-6">

                                <div class="mb-3">
                                    <label class="form-label fw-medium">Age Limit</label>
                                    <input type="text" class="form-control" name="age_limit" placeholder="e.g. 12+ years" data-required="true">
                                </div>
                               <div class="mb-3">
    <label class="form-label fw-medium">Available Slots</label>
    <div class="d-flex gap-4">

        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="slots[]" id="morning" value="morning"
                {{ is_array(old('slots')) && in_array('morning', old('slots')) ? 'checked' : '' }} checked>
            <label class="form-check-label" for="morning">Morning</label>
        </div>

        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="slots[]" id="evening" value="evening"
                {{ is_array(old('slots')) && in_array('evening', old('slots')) ? 'checked' : '' }}>
            <label class="form-check-label" for="evening">Evening</label>
        </div>

        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="slots[]" id="night" value="night"
                {{ is_array(old('slots')) && in_array('night', old('slots')) ? 'checked' : '' }}>
            <label class="form-check-label" for="night">Night</label>
        </div>

    </div>
</div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>

                                @php
                    $primaryLanguages = ['English', 'Arabic'];
                    $allLanguages = $languages;
                    $selectedLanguages = old('languages', []); // <-- default empty array

                    // Additional languages that are saved in DB
                    $additionalLanguages = $allLanguages->filter(function($lang) use ($primaryLanguages, $selectedLanguages) {
                        return !in_array($lang->name, $primaryLanguages) && in_array($lang->id, $selectedLanguages);
                    });

                    // Languages available for dropdown (not selected yet)
                    $dropdownLanguages = $allLanguages->filter(function($lang) use ($primaryLanguages, $selectedLanguages) {
                        return !in_array($lang->name, $primaryLanguages) && !in_array($lang->id, $selectedLanguages);
                    });
                    @endphp

            <div class="step-card p-4">
                    <div class="card border-0 shadow">
                        <div class="card-body">
                            <h3 class="mb-3">What language do you and your staff speak?</h3>

                            <div class="mb-4" id="primaryLanguages">
                               @foreach($allLanguages as $lang)
                    @if(in_array($lang->name, $primaryLanguages))
                        <div class="form-check mb-2">
                            <input class="form-check-input primary-lang"
                                   name="languages[]"
                                   type="checkbox"
                                   id="lang{{ $lang->id }}"
                                   value="{{ $lang->id }}"
                                   {{ in_array($lang->id, $selectedLanguages) ? 'checked' : '' }} checked>
                            <label class="form-check-label" for="lang{{ $lang->id }}">
                                {{ $lang->name }}
                            </label>
                        </div>
                    @endif
                @endforeach

                 @foreach($additionalLanguages as $lang)
                    <div class="form-check mb-2">
                        <input class="form-check-input additional-lang"
                               name="languages[]"
                               type="checkbox"
                               id="lang{{ $lang->id }}"
                               value="{{ $lang->id }}"
                               checked>
                        <label class="form-check-label" for="lang{{ $lang->id }}">
                            {{ $lang->name }}
                        </label>
                    </div>
                @endforeach
                            </div>


                            <hr>
                            <div>
                                <button type="button" class="btn btn-link mb-3 p-0 fw-semibold text-decoration-none"
                                    id="toggleLanguages">
                                    + Add additional languages
                                </button>

                                <div id="languageDropdown" class="my-3 d-none">
                                    <label class="form-label fw-semibold">Add additional languages</label>
                                    <select class="form-select" id="additionalLanguages">
                                        <option selected disabled>Select language</option>
                                        @foreach($dropdownLanguages as $lang)
                            <option value="{{ $lang->id }}">{{ $lang->name }}</option>
                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <div class="step-card p-4">
                <div class="card border-0 shadow">
                   <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-semibold mb-0">Pricing & Options</h3>
    </div>

    <div class="rounded-3 p-3 mb-3">

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-medium">Price per Adult</label>
                <input type="number"
                       class="form-control"
                       name="price_adult"
                       placeholder="e.g. 3500"
                       value="{{ old('price_adult') }}" data-required="true">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Child Price (Optional)</label>
                <input type="number"
                       class="form-control"
                       name="price_child"
                       placeholder="e.g. 2000"
                       value="{{ old('price_child') }}">
            </div>
        </div>

        <div class="row g-3 mt-3">
            <!-- Free Cancellation -->
            <div class="col-md-6">
                <label class="form-label fw-medium d-block">Free Cancellation</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input"
                           type="radio"
                           name="free_cancellation"
                           value="yes"
                           {{ old('free_cancellation') == 'yes' ? 'checked' : '' }} checked>
                    <label class="form-check-label">Yes</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input"
                           type="radio"
                           name="free_cancellation"
                           value="no"
                           {{ old('free_cancellation') == 'no' ? 'checked' : '' }}>
                    <label class="form-check-label">No</label>
                </div>
            </div>

            <!-- Taxes Included -->
            <div class="col-md-6">
                <label class="form-label fw-medium d-block">Taxes Included</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input"
                           type="radio"
                           name="taxes_included"
                           value="yes"
                           {{ old('taxes_included') == 'yes' ? 'checked' : '' }} checked>
                    <label class="form-check-label">Yes</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input"
                           type="radio"
                           name="taxes_included"
                           value="no"
                           {{ old('taxes_included') == 'no' ? 'checked' : '' }}>
                    <label class="form-check-label">No</label>
                </div>
            </div>
        </div>

    </div>
</div>

                </div>
            </div>
              <div class="step-card p-4">
                <div class="card border-0 shadow">
                    <h4 class="text-center my-3">What does your tour look like?</h4>

                    <div class="card-body row d-flex align-items-center justify-content-center">
                        <div class="col-12 col-lg-6">
                            <div class="card p-4">
                                <p class=" mb-2">
                                    <span class="fw-semibold">Upload at least 5 photos of your tour</span> The more you
                                    upload, the
                                    more likely you are to get bookings.
                                </p>
                                <p class="text-muted small mb-3">

                                </p>
                                <div class="border border-2 border-dashed rounded-3 p-4 text-center mb-4" id="uploadBox">
                                <p class="fw-semibold mb-2">
                                    Drag And Drop
                                </p>


                                <button type="button" class="btn btn-outline-primary px-4 rounded-3" onclick="fileInput.click()">
                                    <i class="bi bi-camera"></i> Upload photos
                                </button>

                                <input type="file" id="fileInput" multiple accept="image/*" hidden data-required="true">

                                <div class="text-muted small mt-2">
                                    jpg / jpeg / png, max 47MB each
                                </div>
                            </div>

                            <p class="text-muted small mb-3">
                                Choose a main photo that makes a good first impression.
                                Drag photos to change their order.
                            </p>

                            <div class="row g-3" id="previewContainer"></div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @php
    $host = auth('host')->user();
@endphp
            <div class="step-card p-4">
                <div class="card border-0 shadow">
                    <h4 class="text-center my-3">Set up payments and invoicing before you open for bookings.</h4>
                    <div class="row g-3 mb-3 d-flex justify-content-center" data-flow="hotel">
                        <div class="col-12 col-md-6">
                            <div class="card shadow-sm border-0">
                                <div class="card-body">
                                    <h3 class="text-center">Invoicing</h3>
                                    <p>We’ll send you payouts every month by bank transfer. This payout includes all
                                        reservations that checked out in the previous month.</p>
                                    <div>
                                        <label class="fw-semibold mb-2">What name should be on the invoice?</label>
                                        <div class="form-check">
                                                                       <input class="form-check-input" id="invoicename" type="radio" value="owner_name" name="fnamelname">

                                            <label class="form-check-label">Fisrt & Last Name Of Owner</label>
                                        </div>
                                        <div class="form-check">
                            <input class="form-check-input" id="invoicepropertyname" type="radio" value="tour_name" name="fnamelname" checked>
                                            <label class="form-check-label">Entered Tour Name</label>
                                        </div>
                                    </div>
                                    <hr>
                                    <div>
                                        <label class="fw-semibold mb-1">
                                            PAN
                                        </label>
                                           <input type="text"
                                                name="host_pan"
                                                class="form-control"
                                                placeholder="Enter PAN Number"
                                                value="{{ old('host_pan', $host->host_pan ?? '') }}"
                                                @if($host->host_pan) readonly @endif  data-required="true">
                                    </div>
                                    <div>
                                        <label class="fw-semibold mb-2">Payment Method</label>
                                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" checked>
                                            <label class="form-check-label">Paypal</label>
                                        </div>

                                    </div>
                                    <hr>
                                    <div>
                                        <label class="fw-semibold mb-1">
                                            PayPal Email ID
                                        </label>
                                                                <input type="email"
                                                                    class="form-control"
                                                                    name="paypal_email"
                                                                    placeholder="Enter Paypal email"
                                                                    value="{{ old('paypal_email', $host->paypal_email ?? '') }}"
                                                                    @if($host->paypal_email) readonly @endif data-required="true">

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
             <div class="d-flex btn-container px-4 justify-content-between">
                    <button type="button" class="btn btn-outline-secondary px-4 prev-btn">
                        Previous
                    </button>

                    <button type="button" class="btn btn-primary text-end next-btn">
                        Save & Continue
                    </button>
                    <button type="submit" class="btn btn-primary text-end d-none" id="submitHotel">
                        Submit Request
                    </button>

                </div>

        </div>
        </form>

    </div>
    @push('script')
    @if(getWebConfig('map_api_status') == 1)
    <script src="https://maps.googleapis.com/maps/api/js?key={{ getWebConfig('map_api_key') }}&callback=googleMapInitialize&loading=async&libraries=places&v=3.56"
        defer>
    </script>
    @endif
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/vendor/jquery/dist/jquery-2.2.4.min.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ theme_asset(path: "public/assets/back-end/js/toastr.js") }}"></script>
        <script src="{{ theme_asset(path: 'public/assets/select2/js/select2.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/select2/js/select-custom.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/js/custom.js') }}"></script>
    {!! ToastMagic::scripts() !!}
 <script>
        let map, marker, geocoder;

        function googleMapInitialize() {

            geocoder = new google.maps.Geocoder();

            let lat = parseFloat("{{ old('latitude', 28.6139) }}");
            let lng = parseFloat("{{ old('longitude', 77.2090) }}");

            let initialPosition = {
                lat: lat,
                lng: lng
            };

            map = new google.maps.Map(document.getElementById('location-map-canvas'), {
                center: initialPosition,
                zoom: 13,
            });

            marker = new google.maps.Marker({
                position: initialPosition,
                map: map,
                draggable: true,
            });

            // 🔹 Marker drag
            marker.addListener('dragend', function() {
                getAddress(marker.getPosition());
            });

            // 🔹 Map click
            map.addListener('click', function(event) {
                marker.setPosition(event.latLng);
                getAddress(event.latLng);
            });

            if ("{{ old('address') }}") {
                fillFields({
                    address: "{{ old('address') }}",
                    city: "{{ old('city') }}",
                    country: "{{ old('country') }}",
                    lat: lat,
                    lng: lng
                });
            }
        }

        function getAddress(latLng) {
            geocoder.geocode({
                location: latLng
            }, function(results, status) {

                if (status === 'OK' && results[0]) {

                    let city = '';
                    let country = '';

                    results[0].address_components.forEach(component => {
                        if (component.types.includes('locality')) {
                            city = component.long_name;
                        }
                        if (component.types.includes('country')) {
                            country = component.long_name;
                        }
                    });

                    fillFields({
                        address: results[0].formatted_address,
                        city: city,
                        country: country,
                        lat: latLng.lat(),
                        lng: latLng.lng()
                    });
                }
            });
        }

        function fillFields(data) {
            document.getElementById('address').value = data.address;
            document.getElementById('city').value = data.city;
            document.getElementById('country').value = data.country;
            document.getElementById('latitude').value = data.lat;
            document.getElementById('longitude').value = data.lng;
        }
    </script>

     <script>
        document.addEventListener('DOMContentLoaded', function() {

            let currentStep = 0;
            const steps = document.querySelectorAll('.step-card');
            const nextBtn = document.querySelector('.next-btn');
            const prevBtn = document.querySelector('.prev-btn');
            const stepDots = document.querySelectorAll('.steps-progress .step');
            const stepLines = document.querySelectorAll('.steps-progress .line');

            function showStep(index) {
                steps.forEach((step, i) => {
                    step.classList.toggle('active', i === index);
                });

                stepDots.forEach((dot, i) => {
                    dot.classList.toggle('active', i === index);
                    dot.classList.toggle('done', i < index);
                });

                stepLines.forEach((line, i) => {
                    line.classList.toggle('done', i < index);
                });

                // toggle Previous button visibility
                prevBtn.style.display = index === 0 ? 'none' : 'inline-block';

                // toggle button container class
                const btnContainer = nextBtn.parentElement;
                if (index === 0) {
                    btnContainer.classList.add('step1');
                } else {
                    btnContainer.classList.remove('step1');
                }

                if (index === steps.length - 1) {
                    nextBtn.classList.add('d-none');
                    document.getElementById('submitHotel').classList.remove('d-none');
                } else {
                    nextBtn.classList.remove('d-none');
                    document.getElementById('submitHotel').classList.add('d-none');
                }

            }


            function validateStep() {
                let isValid = true;
                const activeStep = steps[currentStep];

                const requiredFields = activeStep.querySelectorAll('[data-required="true"]');

                requiredFields.forEach(field => {
                    let valueValid = true;

                    if (field.tagName === 'SELECT') {
                        valueValid = field.value && !field.querySelector('option:disabled:checked');
                    } else if (field.type === 'checkbox' || field.type === 'radio') {
                        valueValid = field.checked;
                    } else {
                        valueValid = field.value.trim() !== '';
                    }

                    if (!valueValid) {
                        isValid = false;
                        field.classList.add('is-invalid');
                    } else {
                        field.classList.remove('is-invalid');
                    }
                });

                return isValid;
            }


            nextBtn.addEventListener('click', function() {

                if (!validateStep()) {
                    toastMagic.error('Please fill all required fields');
                    return;
                }

                if (currentStep < steps.length - 1) {
                    currentStep++;
                    showStep(currentStep);
                }
            });

            prevBtn.addEventListener('click', function() {
                if (currentStep > 0) {
                    currentStep--;
                    showStep(currentStep);
                }
            });

            showStep(currentStep);
        });
    </script>

        <script>
        function toggleHighlightBox() {
            document.getElementById('highlightBox').classList.toggle('d-none');
            document.getElementById('highlightInput').focus();
        }

      function saveHighlight() {
    const input = document.getElementById('highlightInput');
    const value = input.value.trim();

    if (!value) return;

    const li = document.createElement('li');
    li.className = 'd-flex align-items-center gap-2 mb-1';

    // Hidden input for form submission
    li.innerHTML = `
        <span>• ${value}</span>
        <input type="hidden" name="highlight_names[]" value="${value}">
        <button class="btn btn-sm btn-link text-danger p-0"
                onclick="this.parentElement.remove()">Remove</button>
    `;

    document.getElementById('highlightList').appendChild(li);
    input.value = '';
    toggleHighlightBox();
}

    </script>

     <script>
     document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('toggleLanguages');
    const dropdown = document.getElementById('languageDropdown');
    const additionalSelect = document.getElementById('additionalLanguages');
    const primaryContainer = document.getElementById('primaryLanguages');

    toggleBtn.addEventListener('click', function () {
        dropdown.classList.toggle('d-none');
    });

    additionalSelect.addEventListener('change', function () {
        const selectedId = this.value;
        const selectedText = this.options[this.selectedIndex].text;

        // check if already exists
        if (![...primaryContainer.querySelectorAll('input')].some(i => i.value == selectedId)) {
            const div = document.createElement('div');
            div.classList.add('form-check', 'mb-2');

            const input = document.createElement('input');
            input.type = 'checkbox';
            input.name = 'languages[]';
            input.value = selectedId;
            input.checked = true;
            input.classList.add('form-check-input');

            const label = document.createElement('label');
            label.classList.add('form-check-label');
            label.innerText = selectedText;

            div.appendChild(input);
            div.appendChild(label);

            primaryContainer.appendChild(div);
        }

        // Remove from dropdown
        this.querySelector(`option[value="${selectedId}"]`).remove();
        this.value = '';
    });
});

    </script>


<script>
    // Files array already defined
    let files = [];

    // File input change
    $('#fileInput').on('change', function(e) {
        [...e.target.files].forEach(file => {
            files.push(file);
            preview(file);
        });
    });

    // Preview function
    function preview(file) {
        let reader = new FileReader();
        reader.onload = e => {
            $('#previewContainer').append(`
            <div class="col-4" data-name="${file.name}">
                <div class="position-relative">
                    <img src="${e.target.result}" class="img-fluid rounded-3">
                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0"
                        onclick="removePreview('${file.name}')">
                        ✕
                    </button>
                </div>
            </div>
        `);
        };
        reader.readAsDataURL(file);
    }

    // Remove preview
    function removePreview(name) {
        files = files.filter(f => f.name !== name);
        $(`[data-name="${name}"]`).remove();
    }

    // AJAX Submit on Save
   
</script>

  <script>
        $(document).ready(function() {

            $('#tourForm').on('submit', function(e) {
                e.preventDefault();

                
                const highlightInputs = Array.from(document.querySelectorAll('input[name="highlight_names[]"]'));
        highlightInputs.forEach(input => {
            if (!input.value.trim()) input.disabled = true;
        });

        let form = this;
        let formData = new FormData(form);

            files.forEach(f => formData.append('photos[]', f));
               

                $('#loading').removeClass('d--none');

                $.ajax({
                    url: form.action,
                    method: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(res) {
                        $('#loading').addClass('d--none');

                        if (res.status) {
                            toastMagic.success(res.message);
                            setTimeout(() => {
                                window.location.href = res.redirect;
                            }, 1200);
                        }
                    },
                    error: function(xhr) {
                        $('#loading').addClass('d--none');
                        $('#submitHotel').prop('disabled', false).text('Submit Request');

                        if (xhr.status === 422) {
                            // Validation errors
                            let errors = xhr.responseJSON.errors;
                            Object.values(errors).forEach(errArr => {
                                toastMagic.error(errArr[0]);
                            });
                        } else if (xhr.status === 409) {
                            // Already exists
                            toastMagic.info(xhr.responseJSON.message);
                            setTimeout(() => {
                                window.location.href = xhr.responseJSON.redirect;
                            }, 1200);
                        } else {
                            toastMagic.error('Something went wrong. Please try again.');
                        }
                    }
                });
            });
        });
    </script>


</body>

</html>