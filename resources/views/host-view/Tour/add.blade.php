@extends('layouts.vendor.app')

@section('content')
<div class="content container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h1 mb-0">Add New Tour</h2>
        <a href="{{ route('host.tours.index') }}" class="btn btn-outline-secondary">
            <i class="fi fi-rr-arrow-left"></i> Back to Tours
        </a>
    </div>

    <div class="row">
        <div class="col-12 loading-parent">
            <div id="loading" class="d-none text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Saving tour...</p>
            </div>
        </div>
    </div>

    <form id="tourForm" method="POST" action="{{ route('host.tours.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0">Tour Basic Details</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">



                <div class="col-md-6">
                        <label class="form-label fw-bold">Tour Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" placeholder="Tour Name" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Tour Type -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tour Type <span class="text-danger">*</span></label>
                        <select name="tour_type_id" class="form-control @error('tour_type_id') is-invalid @enderror" required>
                            <option value="">Select Tour Type</option>
                            @foreach($tourTypes as $type)
                                <option value="{{ $type->id }}" {{ old('tour_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('tour_type_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Rating -->
                    <div class="col-12">
                        <label class="form-label fw-bold">Star Rating <span class="text-danger">*</span></label>
                        <div class="d-flex gap-4">
                            @for($i = 0; $i <= 5; $i++)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="rating" id="rating{{ $i }}"
                                           value="{{ $i }}" {{ old('rating') == $i ? 'checked' : '' }}>
                                    <label class="form-check-label" for="rating{{ $i }}">
                                        {{ $i }} <i class="bi bi-star-fill text-warning"></i>
                                    </label>
                                </div>
                            @endfor
                        </div>
                        @error('rating') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <!-- Description -->
                    <div class="col-12">
                        <label class="form-label fw-bold">Full Description <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" rows="5"
                                  name="description" placeholder="Detailed description..." required>{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Highlights -->
                    <div class="col-12">
                        <label class="form-label fw-bold">Highlights</label>
                        <ul class="list-unstyled mb-2" id="highlightList"></ul>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="toggleHighlightBox()">
                            + Add Highlight
                        </button>
                        <div id="highlightBox" class="mt-3 d-none">
                            <input type="text" id="highlightInput" class="form-control mb-2" placeholder="e.g. Dune bashing adventure">
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-primary btn-sm px-4" onclick="saveHighlight()">Save</button>
                                <button type="button" class="btn btn-light btn-sm px-4" onclick="toggleHighlightBox()">Cancel</button>
                            </div>
                        </div>
                    </div>

                    <!-- Age Limit -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Age Limit (Optional)</label>
                        <input type="text" name="age_limit" class="form-control" placeholder="e.g. 12+ years"
                               value="{{ old('age_limit') }}">
                    </div>

                    <!-- Slots -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Available Slots <span class="text-danger">*</span></label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="slots[]" id="morning" value="morning" checked>
                                <label class="form-check-label" for="morning">Morning</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="slots[]" id="evening" value="evening">
                                <label class="form-check-label" for="evening">Evening</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="slots[]" id="night" value="night">
                                <label class="form-check-label" for="night">Night</label>
                            </div>
                        </div>
                        @error('slots') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <!-- Languages -->
                    <div class="col-12">
                        <label class="form-label fw-bold">Languages <span class="text-danger">*</span></label>
                        <div class="row g-3">
                            @foreach($languages as $lang)
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="languages[]"
                                               value="{{ $lang->id }}" id="lang{{ $lang->id }}">
                                        <label class="form-check-label" for="lang{{ $lang->id }}">{{ $lang->name }}</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @error('languages') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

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

        <!-- Pricing -->
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">Pricing & Options</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Adult Price <span class="text-danger">*</span></label>
                        <input type="number" name="price_adult" class="form-control @error('price_adult') is-invalid @enderror"
                               value="{{ old('price_adult') }}" step="0.01" required>
                        @error('price_adult') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Child Price (Optional)</label>
                        <input type="number" name="price_child" class="form-control" value="{{ old('price_child') }}" step="0.01">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Free Cancellation <span class="text-danger">*</span></label>
                        <select name="free_cancellation" class="form-control" required>
                            <option value="yes" {{ old('free_cancellation') == 'yes' ? 'selected' : '' }}>Yes</option>
                            <option value="no" {{ old('free_cancellation') == 'no' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Taxes Included <span class="text-danger">*</span></label>
                        <select name="taxes_included" class="form-control" required>
                            <option value="yes" {{ old('taxes_included') == 'yes' ? 'selected' : '' }}>Yes</option>
                            <option value="no" {{ old('taxes_included') == 'no' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Photos -->
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">Tour Photos (At least 5)</h5>
            </div>
            <div class="card-body">
                <div class="border border-dashed rounded-3 p-4 text-center mb-4" id="uploadBox">
                    <p class="fw-semibold mb-2">Drag & Drop or Click to Upload</p>
                    <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('fileInput').click()">
                        <i class="bi bi-camera"></i> Upload Photos
                    </button>
                    <input type="file" id="fileInput" name="photos[]" multiple accept="image/*" hidden>
                </div>
                <div class="row g-3" id="previewContainer"></div>
                @error('photos') <div class="text-danger mt-2">{{ $message }}</div> @enderror
            </div>
        </div>

        <!-- Payment & Invoicing -->
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">Payment & Invoicing Setup</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">PAN Number <span class="text-danger">*</span></label>
                        <input type="text" name="host_pan" class="form-control @error('host_pan') is-invalid @enderror"
                               value="{{ old('host_pan', auth('host')->user()->host_pan ?? '') }}" required>
                        @error('host_pan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">PayPal Email <span class="text-danger">*</span></label>
                        <input type="email" name="paypal_email" class="form-control @error('paypal_email') is-invalid @enderror"
                               value="{{ old('paypal_email', auth('host')->user()->paypal_email ?? '') }}" required>
                        @error('paypal_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div class="d-flex justify-content-end mt-5">
            <button type="button" id="saveTourBtn" class="btn btn-primary btn-lg px-5">
                <i class="fi fi-rr-disk"></i> Save Tour
            </button>
        </div>
    </form>
</div>
@endsection

@push('script_2')

    @if(getWebConfig('map_api_status') == 1)
    <script src="https://maps.googleapis.com/maps/api/js?key={{ getWebConfig('map_api_key') }}&callback=googleMapInitialize&loading=async&libraries=places&v=3.56"
        defer>
    </script>
    @endif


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
        // Photo Preview & Upload
        let files = [];

        $('#fileInput').on('change', function(e) {
            [...e.target.files].forEach(file => {
                files.push(file);
                preview(file);
            });
        });

        function preview(file) {
            let reader = new FileReader();
            reader.onload = e => {
                $('#previewContainer').append(`
                    <div class="col-3 position-relative">
                        <img src="${e.target.result}" class="img-fluid rounded-3 shadow-sm">
                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1"
                                onclick="removePreview('${file.name}')">×</button>
                    </div>
                `);
            };
            reader.readAsDataURL(file);
        }

        function removePreview(name) {
            files = files.filter(f => f.name !== name);
            $(`[data-name="${name}"]`).remove();
        }

        // AJAX Save
        $('#saveTourBtn').on('click', function(e) {
            e.preventDefault();

            let form = $('#tourForm');
            let formData = new FormData(form[0]);

            // Add files
            files.forEach(file => formData.append('photos[]', file));

            $('#loading').removeClass('d-none');

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(res) {
                    $('#loading').addClass('d-none');

                    if (res.status === 'success') {
                        toastMagic.success(res.message || 'Tour created successfully!');
                        if (res.redirect) {
                            setTimeout(() => window.location.href = res.redirect, 1500);
                        }
                    } else {
                        toastMagic.error(res.message || 'Something went wrong.');
                    }
                },
                error: function(xhr) {
                    $('#loading').addClass('d-none');

                    if (xhr.status === 422) {
                        $.each(xhr.responseJSON.errors, function(key, value) {
                            toastMagic.error(value[0]);
                        });
                    } else {
                        toastMagic.error('Failed to save tour. Check console.');
                    }
                    console.log(xhr.responseText);
                }
            });
        });

        // Highlight Add
        function toggleHighlightBox() {
            $('#highlightBox').toggleClass('d-none');
        }

        function saveHighlight() {
            let value = $('#highlightInput').val().trim();
            if (!value) return;

            $('#highlightList').append(`
                <li class="d-flex align-items-center gap-2 mb-2">
                    <span>• ${value}</span>
                    <input type="hidden" name="highlight_names[]" value="${value}">
                    <button type="button" class="btn btn-sm btn-link text-danger p-0" onclick="$(this).closest('li').remove()">Remove</button>
                </li>
            `);
            $('#highlightInput').val('');
            toggleHighlightBox();
        }
    </script>
@endpush