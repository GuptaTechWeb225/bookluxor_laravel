@extends('layouts.vendor.app')

@section('content')
<div class="content container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h1 mb-0">Edit Tour - {{ $tour->name }}</h2>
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
                <p class="mt-2">Updating tour...</p>
            </div>
        </div>
    </div>

    <form id="tourEditForm" method="POST" action="{{ route('host.tours.update', $tour) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Location (readonly) -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">Location</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Complete Address</label>
                        <input type="text" class="form-control" name="address" id="address"
                            value="{{ old('address', $tour->address) }}" readonly>

                        <label class="form-label mt-3">City</label>
                        <input type="text" class="form-control" name="city" id="city"
                            value="{{ old('city', $tour->city) }}" readonly>

                        <label class="form-label mt-3">Country</label>
                        <input type="text" class="form-control" name="country" id="country"
                            value="{{ old('country', $tour->country) }}" readonly>

                        <div class="row mt-3">
                            <div class="col-6">
                                <label class="form-label">Latitude</label>
                                <input type="text" class="form-control" name="latitude" id="latitude"
                                    value="{{ old('latitude', $tour->latitude) }}" readonly>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Longitude</label>
                                <input type="text" class="form-control" name="longitude" id="longitude"
                                    value="{{ old('longitude', $tour->longitude) }}" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        @if(getWebConfig('map_api_status') == 1)
                        <div class="map-wrapper">
                            <div id="location-map-canvas" style="height: 280px;"></div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- About Tour -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h3 class="mb-3">About Tour</h3>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="fw-semibold mb-1">Tour Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name"
                            value="{{ old('name', $tour->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">Select Tour Type <span class="text-danger">*</span></label>
                        <select class="form-control @error('tour_type_id') is-invalid @enderror" name="tour_type_id" required>
                            <option value="">Select Type</option>
                            @foreach($tourTypes as $type)
                            <option value="{{ $type->id }}" {{ old('tour_type_id', $tour->tour_type_id) == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('tour_type_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <hr>

                <div class="mb-4">
                    <label class="fw-semibold mb-2">Star Rating <span class="text-danger">*</span></label>
                    <div class="d-flex gap-4">
                        @for ($i = 0; $i <= 5; $i++)
                            <div class="form-check">
                            <input class="form-check-input" type="radio" name="rating" id="rating{{ $i }}"
                                value="{{ $i }}" {{ old('rating', $tour->rating) == $i ? 'checked' : '' }}>
                            <label class="form-check-label" for="rating{{ $i }}">
                                {{ $i }} star{{ $i > 1 ? 's' : '' }}
                                @for ($star = 0; $star < $i; $star++)
                                    <i class="bi bi-star-fill text-warning"></i>
                                    @endfor
                            </label>
                    </div>
                    @endfor
                </div>
                @error('rating') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <hr>
        </div>
</div>

<!-- Tell Us More -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h3 class="fw-semibold mb-4">Tell Us More about your tour</h3>
        <div class="row">
            <div class="col-6">
                <div class="mb-3">
                    <label class="form-label fw-medium">Full Description <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('description') is-invalid @enderror" rows="4" name="description" required>
                    {{ old('description', $tour->description) }}
                    </textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-medium">Highlights</label>
                    <ul class="list-unstyled mb-2" id="highlightList">
                        @foreach($tour->highlights as $highlight)
                        <li class="d-flex align-items-center gap-2 mb-2">
                            <span>• {{ $highlight->name }}</span>
                            <input type="hidden" name="highlight_names[]" value="{{ $highlight->name }}">
                            <button type="button" class="btn btn-sm btn-link text-danger p-0" onclick="$(this).closest('li').remove()">Remove</button>
                        </li>
                        @endforeach
                    </ul>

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
            </div>

            <div class="col-6">
                <div class="mb-3">
                    <label class="form-label fw-medium">Age Limit</label>
                    <input type="text" class="form-control" name="age_limit"
                        value="{{ old('age_limit', $tour->age_limit) }}" placeholder="e.g. 12+ years">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Available Slots <span class="text-danger">*</span></label>
                    <div class="d-flex gap-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="slots[]" id="morning" value="morning"
                                {{ in_array('morning', old('slots', $tour->slots->pluck('slot')->toArray())) ? 'checked' : '' }}>
                            <label class="form-check-label" for="morning">Morning</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="slots[]" id="evening" value="evening"
                                {{ in_array('evening', old('slots', $tour->slots->pluck('slot')->toArray())) ? 'checked' : '' }}>
                            <label class="form-check-label" for="evening">Evening</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="slots[]" id="night" value="night"
                                {{ in_array('night', old('slots', $tour->slots->pluck('slot')->toArray())) ? 'checked' : '' }}>
                            <label class="form-check-label" for="night">Night</label>
                        </div>
                    </div>
                    @error('slots') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Languages -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h3 class="mb-3">Languages</h3>
        <div class="row g-3">
            @foreach($languages as $lang)
            <div class="col-md-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="languages[]"
                        value="{{ $lang->id }}" id="lang{{ $lang->id }}"
                        {{ in_array(
    $lang->id,
    old('languages', $tour->languages->pluck('id')->toArray())
) ? 'checked' : '' }}>
                    <label class="form-check-label" for="lang{{ $lang->id }}">{{ $lang->name }}</label>
                </div>
            </div>
            @endforeach
        </div>
        @error('languages') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
</div>

<!-- Pricing -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-light">
        <h5 class="mb-0">Pricing & Options</h5>
    </div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-6">
                <label class="form-label fw-bold">Adult Price <span class="text-danger">*</span></label>
                <input type="number" name="price_adult" class="form-control @error('price_adult') is-invalid @enderror"
                    value="{{ old('price_adult', $tour->price_adult) }}" step="0.01" required>
                @error('price_adult') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Child Price (Optional)</label>
                <input type="number" name="price_child" class="form-control"
                    value="{{ old('price_child', $tour->price_child) }}" step="0.01">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Free Cancellation <span class="text-danger">*</span></label>
                <select name="free_cancellation" class="form-control" required>
                    <option value="yes" {{ old('free_cancellation', $tour->free_cancellation) == 'yes' ? 'selected' : '' }}>Yes</option>
                    <option value="no" {{ old('free_cancellation', $tour->free_cancellation) == 'no' ? 'selected' : '' }}>No</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Taxes Included <span class="text-danger">*</span></label>
                <select name="taxes_included" class="form-control" required>
                    <option value="yes" {{ old('taxes_included', $tour->taxes_included) == 'yes' ? 'selected' : '' }}>Yes</option>
                    <option value="no" {{ old('taxes_included', $tour->taxes_included) == 'no' ? 'selected' : '' }}>No</option>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- Photos -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-light">
        <h5 class="mb-0">Tour Photos</h5>
    </div>
    <div class="card-body">
        <div class="border border-dashed rounded-3 p-4 text-center mb-4" id="uploadBox">
            <p class="fw-semibold mb-2">Drag & Drop or Click to Upload</p>
            <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('fileInput').click()">
                <i class="bi bi-camera"></i> Add More Photos
            </button>
            <input type="file" id="fileInput" name="photos[]" multiple accept="image/*" hidden>
        </div>

        <div class="row g-3" id="previewContainer">
            @foreach($tour->photos as $photo)
            <div class="col-3 position-relative mb-3" data-photo-id="{{ $photo->id }}">
                <img src="{{ Storage::url('tour/photos/' . $photo->photo_path) }}" class="img-fluid rounded shadow-sm w-100" style="height: 100%; object-fit: cover; display: block;">
                <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 rounded-circle shadow remove-existing-photo"
                    data-photo-id="{{ $photo->id }}" style="z-index: 20; width: 25px; height: 25px; padding: 0; line-height: 1;">
                    ×
                </button>
                @if($photo->is_main)
                <span class="badge bg-success position-absolute bottom-0 start-50 translate-middle-x">Main</span>
                @endif
            </div>
            @endforeach
        </div>
        @error('photos') <div class="text-danger mt-2">{{ $message }}</div> @enderror
    </div>
</div>

<!-- Payment & Invoicing -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-light">
        <h5 class="mb-0">Payment & Invoicing Setup</h5>
    </div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-6">
                <label class="form-label fw-bold">PAN Number <span class="text-danger">*</span></label>
                <input type="text" name="host_pan" class="form-control @error('host_pan') is-invalid @enderror"
                    value="{{ old('host_pan', $tour->host->host_pan ?? '') }}" required>
                @error('host_pan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">PayPal Email <span class="text-danger">*</span></label>
                <input type="email" name="paypal_email" class="form-control @error('paypal_email') is-invalid @enderror"
                    value="{{ old('paypal_email', $tour->host->paypal_email ?? '') }}" required>
                @error('paypal_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>

<!-- Submit -->
<div class="d-flex justify-content-end mt-5">
    <button type="button" id="saveTourBtn" class="btn btn-primary btn-lg px-5">
        <i class="fi fi-rr-disk"></i> Update Tour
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
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const mapContainer = document.getElementById('location-map-canvas');
        if (!mapContainer) return; // Agar div exist nahi karta, exit

        const tourLatLng = {
            lat: parseFloat('{{ $tour->latitude }}'),
            lng: parseFloat('{{ $tour->longitude }}')
        };


        const map = new google.maps.Map(mapContainer, {
            center: tourLatLng,
            zoom: 15
        });

        new google.maps.Marker({
            position: tourLatLng,
            map: map,
            title: "{{ $tour->name }}"
        });
    });
</script>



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
@endif
<script>
    // Existing photos remove
    $(document).on('click', '.remove-existing-photo', function() {
        let photoId = $(this).data('photo-id');
        let container = $(this).closest('.col-3');

        if (confirm('Remove this photo?')) {
            // Optional: hidden input for delete
            $('<input>').attr({
                type: 'hidden',
                name: 'delete_photos[]',
                value: photoId
            }).appendTo('#tourEditForm');

            container.fadeOut(300, function() {
                $(this).remove();
            });
        }
    });

    let newFiles = [];
    $('#fileInput').on('change', function(e) {
        [...e.target.files].forEach(file => {
            newFiles.push(file);
            preview(file);
        });
    });

    function preview(file) {
        let reader = new FileReader();
        reader.onload = e => {
            $('#previewContainer').append(`
                    <div class="col-3 position-relative mb-3">
                        <img src="${e.target.result}" class="img-fluid rounded-3 shadow-sm"   style="height: 100%; object-fit: cover; display: block;">
                        <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 rounded-circle shadow "
                                onclick="removeNewPhoto('${file.name}', this)"   style="z-index: 20; width: 25px; height: 25px; padding: 0; line-height: 1;">×</button>
                    </div>
                `);
        };
        reader.readAsDataURL(file);
    }

    function removeNewPhoto(name, btn) {
        newFiles = newFiles.filter(f => f.name !== name);
        $(btn).closest('.col-3').remove();
    }

    // AJAX Update
    $('#saveTourBtn').on('click', function(e) {
        e.preventDefault();

        let form = $('#tourEditForm');
        let formData = new FormData(form[0]);

        $('#loading').removeClass('d--none');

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
                $('#loading').addClass('d--none');

                if (res.status === 'success') {
                    toastMagic.success(res.message || 'Tour updated successfully!');
                    if (res.redirect) {
                        setTimeout(() => window.location.href = res.redirect, 1500);
                    }
                } else {
                    toastMagic.error(res.message || 'Update failed.');
                }
            },
            error: function(xhr) {
                $('#loading').addClass('d--none');

                if (xhr.status === 422) {
                    $.each(xhr.responseJSON.errors, function(key, value) {
                        toastMagic.error(value[0]);
                    });
                } else {
                    toastMagic.error('Something went wrong.');
                }
                console.log(xhr.responseText);
            }
        });
    });

    // Highlight add (same as add page)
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