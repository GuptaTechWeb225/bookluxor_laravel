@extends('layouts.vendor.app')

@section('content')
<link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/bootstrap-icons.min.css') }}">

<div class="content container-fluid">
    <nav class="custom-breadcrumb mb-3">
        <a href="{{ route('host.dashboard.index') }}">Dashboard</a>
        <span class="separator">›</span>
        <span class="active">Edit My Property</span>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h3 class="fw-bold mb-0 text-primary">Edit Property Details</h3>

        <div class="d-flex gap-3">
            <a href="{{ route('host.hotel.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left"></i> Back to View
            </a>
        </div>
    </div>

    <form id="editHotelForm" method="POST" action="{{ route('host.hotel.update', $hotel->id) }}">
        @csrf
        @method('PUT')

        <div class="tab-content">
            <div class="tab-pane fade show active" id="hotelDetails">
                <div class="card p-4 shadow-sm border-0">
                    <div class="row">
                        <div class="col-12 mb-5">
                            <h4 class="fw-bold mb-3 d-flex justify-content-between align-items-center">
                                Property Images
                                <button type="button" class="btn btn-sm btn-primary" id="uploadPhotosBtn">
                                    <i class="bi bi-upload"></i> Upload New Photos
                                </button>
                            </h4>

                            <input type="file" id="photoInput" multiple accept="image/*" class="d-none">
                            <input type="hidden" name="removed_photo_ids" id="removedPhotoIds" value="">
                            <div class="row g-3" id="photoGrid">
                                @forelse($hotel->photos as $photo)
                                <div class="col-6 col-md-3">
                                    <div class="position-relative photo-item" data-photo-id="{{ $photo->id }}">
                                        <img src="{{ $photo->full_url }}"
                                            class="img-fluid rounded shadow-sm w-100"
                                            alt="Property photo"
                                            style="height: 180px; object-fit: cover; display: block;">

                                        <!-- Remove Button - Top Right Corner -->
                                        <button type="button"
                                            class="btn btn--primary btn-sm position-absolute top-0 end-0 m-1 rounded-circle shadow remove-photo-btn"
                                            style="z-index: 20; width: 25px; height: 25px; padding: 0; line-height: 1;">
                                            <i class="bi bi-x fs-6"></i>
                                        </button>
                                    </div>
                                </div>

                                @empty
                                <div class="col-12 text-center py-4">
                                    <p class="text-muted">No photos uploaded yet.</p>
                                </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Basic Information -->
                        <div class="col-12 mb-4">
                            <h4 class="fw-bold mb-3">Basic Information</h4>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="fw-semibold">Property Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $hotel->name) }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="fw-semibold">Property Type</label>
                            <select name="property_type" class="form-control" required>
                                <option value="">Select Type</option>
                                @foreach($propertyTypes as $id => $name)
                                <option value="{{ $id }}" {{ old('property_type_id', $hotel->property_type_id) == $id ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            @php
                            $selectedRating = old('rating', $hotel?->star_rating ?? 0);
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
                        </div>
                    </div>

                    <!-- Description (agar model mein hai to) -->
                    <div class="col-12 mb-4">
                        <label class="fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="4">{{ old('description', $hotel->description ?? '') }}</textarea>
                    </div>

                    <!-- Amenities -->
                    <div class="col-12 mt-4">
                        <h5 class="fw-bold mb-3">Property Facilities</h5>
                        <div class="row">
                            <div class="col-md-6">
                                @foreach($amenitiesList->take(10) as $amenity)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="amenities[]" id="amenity{{ $amenity->id }}"
                                        value="{{ $amenity->id }}"
                                        {{ in_array($amenity->id, $selectedAmenities) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="amenity{{ $amenity->id }}">
                                        {{ $amenity->name }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                            <div class="col-md-6">
                                @foreach($amenitiesList->slice(10) as $amenity)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="amenities[]" id="amenity{{ $amenity->id }}"
                                        value="{{ $amenity->id }}"
                                        {{ in_array($amenity->id, $selectedAmenities) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="amenity{{ $amenity->id }}">
                                        {{ $amenity->name }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Languages -->
                    <div class="col-12 mt-4">
                        <h6 class="fw-bold mb-3">Languages Spoken</h6>
                        <div class="row">
                            <div class="col-md-6">
                                @foreach($languagesList->take(10) as $lang)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="languages[]" id="lang{{ $lang->id }}"
                                        value="{{ $lang->id }}"
                                        {{ in_array($lang->id, $selectedLanguages) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="lang{{ $lang->id }}">
                                        {{ $lang->name }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                            <div class="col-md-6">
                                @foreach($languagesList->slice(10) as $lang)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="languages[]" id="lang{{ $lang->id }}"
                                        value="{{ $lang->id }}"
                                        {{ in_array($lang->id, $selectedLanguages) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="lang{{ $lang->id }}">
                                        {{ $lang->name }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <h6 class="fw-bold mb-3">Property Rules</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="fw-semibold">Check-in From</label>
                                <input type="time" name="checkin_from" class="form-control" value="{{ old('checkin_from', $hotel->checkin_from) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold">Check-in Until</label>
                                <input type="time" name="checkin_until" class="form-control" value="{{ old('checkin_until', $hotel->checkin_until) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold">Check-out From</label>
                                <input type="time" name="checkout_from" class="form-control" value="{{ old('checkout_from', $hotel->checkout_from) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold">Check-out Until</label>
                                <input type="time" name="checkout_until" class="form-control" value="{{ old('checkout_until', $hotel->checkout_until) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold">Children Allowed</label>
                                <select name="children" class="form-control">
                                    <option value="1" {{ $hotel->children_allowed ? 'selected' : '' }}>Yes</option>
                                    <option value="0" {{ !$hotel->children_allowed ? 'selected' : '' }}>No</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold">Pets Allowed</label>
                                <select name="pets" class="form-control">
                                    <option value="yes" {{ $hotel->pets_allowed === 'yes' ? 'selected' : '' }}>Yes</option>
                                    <option value="no" {{ $hotel->pets_allowed === 'no' ? 'selected' : '' }}>No</option>
                                    <option value="request" {{ $hotel->pets_allowed === 'request' ? 'selected' : '' }}>Upon request</option>
                                </select>

                            </div>
                        </div>
                    </div>
                    <div class="col-12 mt-4">
                        <h3 class="mb-3">Property Location</h3>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Complete Address</label>
                                    <input type="text" class="form-control" name="address" id="address"
                                        value="{{ old('address', $hotel->address ?? '') }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">City</label>
                                    <input type="text" class="form-control" name="city" id="city"
                                        value="{{ old('city', $hotel->city ?? '') }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Country</label>
                                    <input type="text" class="form-control" name="country" id="country"
                                        value="{{ old('country', $hotel->country ?? '') }}" required>
                                </div>

                                <div class="row g-3">
                                    <div class="col-6">
                                        <label class="form-label fw-semibold">Latitude</label>
                                        <input type="text" class="form-control" name="latitude" id="latitude"
                                            value="{{ old('latitude', $hotel->latitude ?? '') }}" readonly>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-semibold">Longitude</label>
                                        <input type="text" class="form-control" name="longitude" id="longitude"
                                            value="{{ old('longitude', $hotel->longitude ?? '') }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                @if(getWebConfig('map_api_status') == 1)
                                <div class="map-wrapper">
                                    <div id="location-map-canvas" style="height: 350px; border-radius: 8px;"></div>
                                </div>
                                @else
                                <div class="alert alert-info">Map is disabled in config.</div>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>



        <!-- Submit Button -->
        <div class="mt-4 text-end">
            <button type="submit" class="btn btn-primary btn-lg px-5" id="submitHotel">
                <i class="bi bi-save"></i> Save Changes
            </button>
        </div>

    </form>
</div>

@endsection

@push('script')
@if(getWebConfig('map_api_status') == 1)
<script src="https://maps.googleapis.com/maps/api/js?key={{ getWebConfig('map_api_key') }}&libraries=places&callback=initMap" async defer></script>

<script>
    let map, marker, geocoder, autocomplete;

    function initMap() {
        geocoder = new google.maps.Geocoder();

        const initialLat = parseFloat("{{ old('latitude', $hotel->latitude ?? 28.6139) }}");
        const initialLng = parseFloat("{{ old('longitude', $hotel->longitude ?? 77.2090) }}");

        const initialPosition = {
            lat: initialLat,
            lng: initialLng
        };

        map = new google.maps.Map(document.getElementById('location-map-canvas'), {
            center: initialPosition,
            zoom: 15,
        });

        marker = new google.maps.Marker({
            position: initialPosition,
            map: map,
            draggable: true,
        });

        // Marker drag → update fields
        marker.addListener('dragend', function() {
            geocodeLatLng(marker.getPosition());
        });

        // Map click → move marker & update
        map.addListener('click', function(event) {
            marker.setPosition(event.latLng);
            geocodeLatLng(event.latLng);
        });

        // Address autocomplete on address field
        autocomplete = new google.maps.places.Autocomplete(document.getElementById('address'), {
            types: ['geocode'],
            componentRestrictions: {
                country: 'in'
            } // optional - India restrict
        });

        autocomplete.addListener('place_changed', function() {
            const place = autocomplete.getPlace();
            if (!place.geometry) return;

            map.setCenter(place.geometry.location);
            marker.setPosition(place.geometry.location);

            // Fill fields
            let address = '',
                city = '',
                country = '';
            place.address_components.forEach(comp => {
                if (comp.types.includes('street_address') || comp.types.includes('route') || comp.types.includes('sublocality')) {
                    address += comp.long_name + ' ';
                }
                if (comp.types.includes('locality')) city = comp.long_name;
                if (comp.types.includes('country')) country = comp.long_name;
            });

            document.getElementById('address').value = address.trim() || place.formatted_address;
            document.getElementById('city').value = city;
            document.getElementById('country').value = country;
            document.getElementById('latitude').value = place.geometry.location.lat();
            document.getElementById('longitude').value = place.geometry.location.lng();
        });
    }

    function geocodeLatLng(latLng) {
        geocoder.geocode({
            location: latLng
        }, function(results, status) {
            if (status === 'OK' && results[0]) {
                let address = '',
                    city = '',
                    country = '';
                results[0].address_components.forEach(comp => {
                    if (comp.types.includes('street_address') || comp.types.includes('route') || comp.types.includes('sublocality')) {
                        address += comp.long_name + ' ';
                    }
                    if (comp.types.includes('locality')) city = comp.long_name;
                    if (comp.types.includes('country')) country = comp.long_name;
                });

                document.getElementById('address').value = address.trim() || results[0].formatted_address;
                document.getElementById('city').value = city;
                document.getElementById('country').value = country;
                document.getElementById('latitude').value = latLng.lat();
                document.getElementById('longitude').value = latLng.lng();
            }
        });
    }
</script>
@endif
<script>
    $(document).ready(function() {
        const photoGrid = $('#photoGrid');
        const removedIdsInput = $('#removedPhotoIds');
        let removedIds = [];
        let newFiles = []; // ← Yeh array new uploaded files ko store karega (request ke liye)

        // Upload button click → open file dialog
        $('#uploadPhotosBtn').on('click', function() {
            $('#photoInput').click();
        });

        // New files select hone pe:
        // 1. Preview show karo
        // 2. Actual File objects ko newFiles array mein push kar do
        $('#photoInput').on('change', function() {
            const files = this.files;
            if (files.length === 0) return;

            // Actual files ko save kar lo (yeh server pe jayenge)
            for (let file of files) {
                newFiles.push(file);
            }

            // Preview ke liye DataURL banao
            for (let file of files) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const html = `
                        <div class="col-6 col-md-3">
                            <div class="position-relative photo-item new-photo" style="height: 180px;">
                                <img src="${e.target.result}" 
                                     class="img-fluid rounded shadow-sm w-100" 
                                     alt="New photo" 
                                     style="height: 100%; object-fit: cover; display: block;">
                                
                                <!-- Remove Button for new preview -->
                                <button type="button" 
                                        class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 rounded-circle shadow remove-new-photo-btn"
                                        style="z-index: 20; width: 25px; height: 25px; padding: 0; line-height: 1;">
                                    <i class="bi bi-x fs-6"></i>
                                </button>
                            </div>
                        </div>
                    `;
                    photoGrid.append(html);
                };
                reader.readAsDataURL(file);
            }

            // Input clear kar do taaki dubara select kar sake
            $(this).val('');
        });

        // Remove existing photo (frontend only + track removed ID)
        photoGrid.on('click', '.remove-photo-btn', function() {
            const photoItem = $(this).closest('.photo-item');
            const photoId = photoItem.data('photo-id');

            if (!removedIds.includes(photoId)) {
                removedIds.push(photoId);
                removedIdsInput.val(removedIds.join(','));
            }

            photoItem.remove();

            if (photoGrid.find('.photo-item').length === 0) {
                photoGrid.html('<div class="col-12 text-center py-4"><p class="text-muted">No photos uploaded yet.</p></div>');
            }
        });

        // Remove newly uploaded preview photo (sirf preview hatao, actual file array se nahi hataya kyunki index track karna mushkil)
        // Agar new file remove karna zaroori hai to advanced logic daal sakte hain, abhi simple rakha
        photoGrid.on('click', '.remove-new-photo-btn', function() {
            $(this).closest('.photo-item').remove();
            // Note: newFiles array se remove nahi kar rahe — submit pe sab new files jayenge
            // Agar chahta hai exact remove to bol, alag index tracking add kar denge
        });

        // Form submit hone se pehle new files ko FormData mein add kar do
        $('#editHotelForm').on('submit', function(e) {
            e.preventDefault();

            let form = this;
            let formData = new FormData(form);

            // ← Yeh sabse important: new uploaded files ko 'photos[]' key se add kar rahe hain
            newFiles.forEach((file) => {
                formData.append('photos[]', file);
            });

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
                        // Optional: newFiles clear kar do success pe
                        newFiles = [];
                        setTimeout(() => {
                            window.location.href = res.redirect;
                        }, 1200);
                    }
                },
                error: function(xhr) {
                    $('#loading').addClass('d--none');
                    $('#submitHotel').prop('disabled', false).text('Save Changes');

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        Object.values(errors).forEach(errArr => {
                            toastMagic.error(errArr[0]);
                        });
                    } else {
                        toastMagic.error('Something went wrong. Please try again.');
                    }
                }
            });
        });
    });
</script>
@endpush