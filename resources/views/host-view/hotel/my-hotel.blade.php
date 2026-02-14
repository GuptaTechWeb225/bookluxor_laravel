@extends('layouts.vendor.app')

@section('content')

<div class="content container-fluid">
    <nav class="custom-breadcrumb mb-3">
        <a href="{{ route('host.dashboard.index') }}">Dashboard</a>
        <span class="separator">›</span>
        <span class="active">My Property</span>
    </nav>
    @if($hotel)
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h3 class="fw-bold mb-0 text-primary">My Property Details</h3>

        <div class="d-flex gap-3">
            <div class="form-check form-switch mb-0">
                <form action="{{route('host.hotel.status-update')}}" method="post"
                    id="hotel-status{{$hotel['id']}}-form" class="no-reload-form">
                    @csrf
                    <input type="hidden" name="id" value="{{$hotel['id']}}">
                    <label class="switcher mx-auto" for="hotel-status{{$hotel['id']}}">
                        <input
                            class="switcher_input custom-modal-plugin"
                            type="checkbox" value="1" name="is_active"
                            id="hotel-status{{$hotel['id']}}"
                            {{ $hotel['is_active'] == 1 ? 'checked':'' }}
                            data-modal-type="input-change-form"
                            data-modal-form="#hotel-status{{$hotel['id']}}-form"
                            data-on-image="{{ dynamicAsset(path: 'public/assets/new/back-end/img/modal/customer-block-on.png') }}"
                            data-off-image="{{ dynamicAsset(path: 'public/assets/new/back-end/img/modal/customer-block-off.png') }}"
                            data-on-title="{{translate('want_to_unblock').' '.$hotel['name']}}"
                            data-off-title="{{translate('want_to_block').' '.$hotel['name']}}"
                            data-on-message="<p>{{translate('if_enabled_this_customer_will_be_unblocked_and_can_log_in_to_this_system_again')}}</p>"
                            data-off-message="<p>{{translate('if_disabled_this_customer_will_be_blocked_and_cannot_log_in_to_this_system')}}</p>"
                            data-on-button-text="{{ translate('turn_on') }}"
                            data-off-button-text="{{ translate('turn_off') }}">
                        <span class="switcher_control"></span>
                    </label>
                </form>

            </div>

            <a href="{{ route('host.hotel.edit') }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil"></i> Edit Property
            </a>

            <a href="{{ route('host.hotel.rooms.index') }}" class="btn btn-primary">
                <i class="bi bi-door-open"></i> View Rooms ({{ $hotel->rooms->count() }})
            </a>
        </div>
    </div>

    <div class="tab-content">
        <!-- Hotel Details Tab -->
        <div class="tab-pane fade show active" id="hotelDetails">
            <div class="card p-4 shadow-sm border-0">
                <div class="row">

                    <!-- Images Grid -->
                    <div class="col-12 mb-4">
                        <h4 class="fw-bold mb-3">Property Images</h4>
                        <div class="row g-3">
                            @php $photos = $hotel->photos; @endphp
                            @forelse($photos->take(4) as $index => $photo)
                            <div class="col-6 col-md-3 position-relative">
                                <img src="{{ $photo->full_url }}" class="img-fluid rounded shadow-sm" alt="Hotel photo">

                                @if($index === 3 && $photos->count() > 4)
                                <!-- Overlay for "View More" -->
                                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 rounded"
                                    style="cursor:pointer;"
                                    data-toggle="modal"
                                    data-target="#hotelImagesModal">
                                    <span class="text-white fw-bold fs-5">View More</span>
                                </div>
                                @endif
                            </div>
                            @empty
                            <p class="text-muted">No photos uploaded yet.</p>
                            @endforelse
                        </div>
                    </div>



                    <!-- Basic Info -->
                    <div class="col-12 mb-4">
                        <h4 class="fw-bold mb-3">Basic Information</h4>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-semibold">Property Name</label>
                        <div class="form-control bg-light">{{ $hotel->name }}</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-semibold">Property Type</label>
                        <div class="form-control bg-light">{{ $hotel->propertyType->name ?? 'N/A' }}</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-semibold">Star Rating</label>
                        <div>
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star-fill {{ $i <= $hotel->star_rating ? 'text-warning' : 'text-muted' }}"></i>
                                @endfor
                                <span class="ms-2">({{ $hotel->star_rating }} Star)</span>
                        </div>
                    </div>

                    <div class="col-12 mb-4">
                        <label class="fw-semibold">Description</label>
                        <div class="card p-3 bg-light">
                            {{ $hotel->description ?? 'No description added.' }}
                        </div>
                    </div>

                    <!-- Amenities -->
                    <div class="col-12 mt-4">
                        <h5 class="fw-bold mb-3">Property Facilities</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    @foreach($amenities as $amenity)
                                    <li><i class="bi bi-check-circle text-success"></i> {{ $amenity }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Languages -->
                    <div class="col-12 mt-4">
                        <h6 class="fw-bold">Languages Spoken</h6>
                        <ul class="list-unstyled">
                            @foreach($languages as $lang)
                            <li><i class="bi bi-globe"></i> {{ $lang }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Hotel Rules -->
                    <div class="col-12 mt-4">
                        <h6 class="fw-bold mb-3">Property Rules</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="fw-semibold">Check-in</label>
                                <div class="form-control bg-light">
                                    From {{ $hotel->checkin_from ?? 'N/A' }} – Until {{ $hotel->checkin_until ?? 'N/A' }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold">Check-out</label>
                                <div class="form-control bg-light">
                                    From {{ $hotel->checkout_from ?? 'N/A' }} – Until {{ $hotel->checkout_until ?? 'N/A' }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold">Children Allowed</label>
                                <div class="form-control bg-light">{{ $hotel->children_allowed ? 'Yes' : 'No' }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold">Pets Allowed</label>
                                <div class="form-control bg-light">{{ $hotel->pets_allowed ?? 'No' }}</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Address Tab -->
        <div class="tab-pane fade" id="address">
            <div class="card p-4 shadow-sm border-0">
                <h5 class="fw-bold mb-3">Address & Location</h5>
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="fw-semibold">Complete Address</label>
                        <div class="form-control bg-light">{{ $hotel->address }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-semibold">City</label>
                        <div class="form-control bg-light">{{ $hotel->city }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-semibold">Country</label>
                        <div class="form-control bg-light">{{ $hotel->country }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-semibold">Latitude</label>
                        <div class="form-control bg-light">{{ $hotel->latitude ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-semibold">Longitude</label>
                        <div class="form-control bg-light">{{ $hotel->longitude ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if($hotel && $hotel->latitude && $hotel->longitude && getWebConfig('map_api_status') == 1)
    <div class="card mt-5">
        <div class="card-header">
            <h5 class="mb-0">{{ translate('Property_location') }}</h5>
        </div>
        <div class="card-body p-0">
            <div id="hotelMap" style="height: 400px; width: 100%;"></div>
        </div>
    </div>
    @endif
    <div class="modal fade" id="hotelImagesModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Property Images</h5>
                    <button type="button" class="btn btn--download" data-dismiss="modal" aria-label="Close">x</button>
                </div>
                <div class="modal-body">
                    <!-- Carousel for big images -->
                    <div id="hotelImagesCarousel" class="carousel slide mb-3" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @foreach($photos as $index => $photo)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <div class="d-flex justify-content-center align-items-center" style="height: 300px;">
                                    <img src="{{ $photo->full_url }}" class="d-block rounded"
                                        style="max-height: 100%; max-width: 100%; object-fit: cover;"
                                        alt="Property photo">
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <button class="carousel-control-prev btn--primary" type="button" data-target="#hotelImagesCarousel" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next btn--primary" type="button" data-target="#hotelImagesCarousel" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>


                    <!-- Thumbnail images -->
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        @foreach($photos as $index => $photo)
                        <img src="{{ $photo->full_url }}" class="img-fluid rounded shadow-sm"
                            style="width:80px; height:80px; object-fit:cover; cursor:pointer;"
                            data-target="#hotelImagesCarousel" data-slide-to="{{ $index }}">
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    @else
    {{-- ================== HOTEL DOES NOT EXIST ================== --}}
    <div class="card shadow-sm p-4 text-center">
        <h4 class="fw-bold mb-3 text-primary">No Property Found</h4>
        <p class="text-muted mb-4">
            You currently do not have a Property listed. Please create your Property to start adding rooms and details.
        </p>
        <a href="{{ route('host.add.hotel') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-circle"></i> Add Property
        </a>
    </div>
    @endif
</div>

@endsection


@push('script')
@if(getWebConfig('map_api_status') == 1)
<script src="https://maps.googleapis.com/maps/api/js?key={{ getWebConfig('map_api_key') }}&libraries=places&v=3.56" async defer></script>

<script>
function initHotelMap() {
    const mapContainer = document.getElementById('hotelMap');
    if (!mapContainer) return; // Agar div exist nahi karta, exit

    const tourLatLng = {
        lat: parseFloat('{{ $hotel->latitude }}'),
        lng: parseFloat('{{ $hotel->longitude }}')
    };

    const map = new google.maps.Map(mapContainer, {
        center: tourLatLng,
        zoom: 15
    });

    new google.maps.Marker({
        position: tourLatLng,
        map: map,
        title: "{{ $hotel->name }}"
    });
}

// Agar normal page load
window.addEventListener('load', function() {
    if (typeof google !== 'undefined' && google.maps) {
        initHotelMap();
    }
});

// Agar Google Maps async script load ho, callback use karo
function gmapsCallback() {
    initHotelMap();
}
</script>
@endif


<script>
    $(document).on('change', '.switcher_input', function() {

        let form = $(this).closest('form');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
            },
            success: function(res) {
                if (res.status) {
                    toastMagic.success(res.message);
                } else {
                    toastMagic.error('Status update failed');
                }
            },
            error: function() {
                toastMagic.error('Something went wrong');
            }
        });
    });
</script>

@endpush