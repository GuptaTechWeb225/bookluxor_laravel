


<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ session()->get('direction') ?? 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="_token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $web_config['fav_icon']['path'] }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $web_config['fav_icon']['path'] }}">
        <title>{{ translate('host_Property')}}</title>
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

    <div class="container pt-3">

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

        <!-- <div class="d-flex align-items-center justify-content-center">
            <img class="__inline-11" src="{{ getStorageImages(path: $web_config['web_logo'], type: 'logo') }}" alt="{{$web_config['company_name']}}">
        </div> -->
        <h4 class="text-center my-3">Complete these steps to list your property and start receiving bookings.</h4>
        <div class="steps-counter">
            <div class="steps-progress d-flex align-items-center justify-content-center">
                <div class="step"><span>1</span></div>
                <div class="line"></div>

                <div class="step"><span>2</span></div>
                <div class="line"></div>

                <div class="step"><span>3</span></div>
                <div class="line"></div>

                <div class="step"><span>4</span></div>
                <div class="line"></div>

                <div class="step"><span>5</span></div>

            </div>
        </div>
        <form id="hotelForm"
            method="POST"
            action="{{ $isEdit 
            ? route('host.add.hotels.update', $hotel?->id) 
            : route('host.add.hotels.store') }}">

            @csrf
            @if($isEdit)
            @method('PUT')
            @endif

            <div class="step-wrapper mb-2" data-flow="hotel">
                <div class="step-card p-4 active">
                    <div class="card border-0 shadow">
                        <div class="card-body">
                            <h3> Property Location</h3>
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
                            <h3 class="mb-3"> Tell Us More About Your Property</h3>
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="fw-semibold mb-1">
                                        What's the name of your Property?
                                    </label>
                                    <input type="text" class="form-control" name="name" value="{{ old('name', $hotel?->name ?? '') }}" placeholder="Property Name" data-required="true">
                                    <small class="text-muted">
                                        Guests will see this name when searching for a place to stay.
                                    </small>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Select Property Type
                                    </label>

                                    <select class="form-select" data-required="true" name="property_type" required>
                                        <option selected disabled>Select Type</option>
                                        @foreach($propertyTypes as $id => $name)
                                        <option value="{{ $id }}"
                                            {{ old('property_type', $hotel?->property_type_id ?? '') == $id ? 'selected' : '' }}>
                                            {{ $name }}
                                        </option> @endforeach
                                    </select>

                                </div>
                            </div>
                            <hr>

                            @php
                            $selectedRating = old('rating', $isEdit ? $hotel?->star_rating : 0);
                            @endphp

                            <div class="mb-4">
                                <label class="fw-semibold mb-2">
                                    What is the star rating of your Property?
                                </label>

                                <div class="form-check mb-2">
                                    <input class="form-check-input"
                                        type="radio"
                                        name="rating"
                                        id="rating0"
                                        value="0"
                                        {{ $selectedRating == 0 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="rating0">N/A</label>
                                </div>

                                <div class="form-check mb-2">
                                    <input class="form-check-input"
                                        type="radio"
                                        name="rating"
                                        id="rating1"
                                        value="1"
                                        {{ $selectedRating == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="rating1">
                                        1 star <i class="bi bi-star-fill text-warning"></i>
                                    </label>
                                </div>

                                <div class="form-check mb-2">
                                    <input class="form-check-input"
                                        type="radio"
                                        name="rating"
                                        id="rating2"
                                        value="2"
                                        {{ $selectedRating == 2 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="rating2">
                                        2 stars
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                    </label>
                                </div>

                                <div class="form-check mb-2">
                                    <input class="form-check-input"
                                        type="radio"
                                        name="rating"
                                        id="rating3"
                                        value="3"
                                        {{ $selectedRating == 3 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="rating3">
                                        3 stars
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                    </label>
                                </div>

                                <div class="form-check mb-2">
                                    <input class="form-check-input"
                                        type="radio"
                                        name="rating"
                                        id="rating4"
                                        value="4"
                                        {{ $selectedRating == 4 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="rating4">
                                        4 stars
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input"
                                        type="radio"
                                        name="rating"
                                        id="rating5"
                                        value="5"
                                        {{ $selectedRating == 5 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="rating5">
                                        5 stars
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                    </label>
                                </div>
                            </div>


                            <hr>

                        </div>
                    </div>
                </div>
                @php
                $selectedAmenities = old('amenities', $hotel?->amenities?->pluck('id')->toArray() ?? []);
                @endphp
                <div class="step-card p-4">
                    <div class="card border-0 shadow">
                        <div class="card-body">
                            <h3 class="mb-3">What can guests use at your Property?</h3>
                            <div class="row">
                                <div class="col-6">
                                    @foreach($amenities->take(10) as $amenity)
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="amenity{{ $amenity->id }}" name="amenities[]" value="{{ $amenity->id }}"
                                            {{ in_array($amenity->id, $selectedAmenities) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="amenity{{ $amenity->id }}">
                                            {{ $amenity->name }}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>

                                <div class="col-6">
                                    @foreach($amenities->slice(10) as $amenity)
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="amenity{{ $amenity->id }}" name="amenities[]" value="{{ $amenity->id }}"
                                            {{ in_array($amenity->id, $selectedAmenities) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="amenity{{ $amenity->id }}">
                                            {{ $amenity->name }}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
               @php
                $primaryLanguages = ['English', 'Arabic'];
                $allLanguages = $languages;
                $selectedLanguages = old('languages', $hotel?->languages->pluck('id')->toArray() ?? []);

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
                                   {{ in_array($lang->id, $selectedLanguages) ? 'checked' : '' }}>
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
                            <h3 class="mb-3">Property Rules</h3>

                            <h5 class="fw-bold mb-4">
                                What are your check-in and check-out times?
                            </h5>
                            <div class="row">
                                <div class="col-6 mb-4">
                                    <label class="fw-semibold mb-2 d-block">Check-in</label>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label small text-muted">From</label>
                                            <input type="time" name="checkin_from" value="{{ old('checkin_from', $hotel?->checkin_from ?? '') }}" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small text-muted">Until</label>
                                            <input type="time" name="checkin_until" value="{{ old('checkin_until', $hotel?->checkin_until ?? '') }}" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 mb-4">
                                    <label class="fw-semibold mb-2 d-block">Check-out</label>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label small text-muted">From</label>
                                            <input type="time" name="checkout_from" value="{{ old('checkout_from', $hotel?->checkout_from ?? '') }}" class="form-control">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label small text-muted">Until</label>
                                            <input type="time" name="checkout_until" value="{{ old('checkout_until', $hotel?->checkout_until ?? '') }}" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="fw-semibold mb-2 d-block">
                                        Do you allow children?
                                    </label>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" value="1" name="children" id="childrenYes"
                                            {{ old('children', $hotel?->children_allowed ?? 'yes') == 'yes' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="childrenYes">Yes</label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" value="0" name="children" id="childrenNo" {{ old('children', $hotel?->children_allowed ?? 'yes') == 'no' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="childrenNo">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="fw-semibold mb-2 d-block">
                                        Do you allow pets?
                                    </label>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" value="yes" name="pets" id="petsYes" {{ old('pets', $hotel?->pets_allowed ?? 'no') == 'yes' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="petsYes">Yes</label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" value="request" name="pets" id="petsRequest" {{ old('pets', $hotel?->pets_allowed ?? 'no') == 'request' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="petsRequest">Upon request</label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" value="no" name="pets" id="petsNo" {{ old('pets', $hotel?->pets_allowed ?? 'no') == 'no' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="petsNo">No</label>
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
        $(document).ready(function() {

            $('#hotelForm').on('submit', function(e) {
                e.preventDefault();

                let form = this;
                let formData = new FormData(form);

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