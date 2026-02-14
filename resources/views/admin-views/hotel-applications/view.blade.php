@php
use Illuminate\Support\Facades\Session;
@endphp
@extends('layouts.admin.app')

@section('title', translate('Hotel Application') . ' - ' . ($hotel->name ?? 'N/A'))

@section('content')
@php($direction = Session::get('direction'))

<div class="content container-fluid">
    <div class="mb-3">
        <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
            <img src="{{ dynamicAsset('public/assets/back-end/img/add-new-seller.png') }}" alt="">
            {{ $hotel->name }}
        </h2>
    </div>
    @if($hotel->status === 'pending')
    <div class="alert alert-warning">
        <strong>Status:</strong> Pending Approval
    </div>

    <div class="d-flex justify-content-end gap-3 mb-4">
        <button class="btn btn-success approve-btn" data-id="{{ $hotel->id }}">
            <i class="fi fi-rr-check"></i> {{ translate('Approve') }}
        </button>
        <button class="btn btn-danger reject-btn" data-id="{{ $hotel->id }}">
            <i class="fi fi-rr-cross"></i> {{ translate('Reject') }}
        </button>
    </div>
    @endif
    <div class="card">
        <div class="card-body">

            <h3 class="mb-4">{{ translate('hotel_details') }}</h3>

            @if($hotel)
            <!-- 1. Basic Information + Main Photo -->
            <div class="row g-4 mb-5 align-items-start">
                <div class="col-lg-8">
                    <h4 class="mb-3">{{ $hotel->name }}</h4>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <p><strong>{{ translate('property_type') }}:</strong> {{ $hotel->propertyType?->name ?? '-' }}</p>
                            <p><strong>{{ translate('star_rating') }}:</strong> {{ $hotel->star_rating ? $hotel->star_rating . ' ★' : '-' }}</p>
                            <p><strong>{{ translate('location') }}:</strong> {{ $hotel->address }}, {{ $hotel->city }}, {{ $hotel->country }}</p>
                        </div>
                        <div class="col-md-6">
                            <p>
                                <strong>{{ translate('check_in') }}:</strong>
                                {{ $hotel->checkin_from ? \Carbon\Carbon::parse($hotel->checkin_from)->format('h:i A') : '-' }}
                                –
                                {{ $hotel->checkin_until ? \Carbon\Carbon::parse($hotel->checkin_until)->format('h:i A') : '-' }}
                            </p>

                            <p>
                                <strong>{{ translate('check_out') }}:</strong>
                                {{ $hotel->checkout_from ? \Carbon\Carbon::parse($hotel->checkout_from)->format('h:i A') : '-' }}
                                –
                                {{ $hotel->checkout_until ? \Carbon\Carbon::parse($hotel->checkout_until)->format('h:i A') : '-' }}
                            </p>

                            <p><strong>{{ translate('children_allowed') }}:</strong> {{ $hotel->children_allowed ? translate('yes') : translate('no') }}</p>
                            <p><strong>{{ translate('pets_allowed') }}:</strong> {{ $hotel->pets_allowed ? translate('yes') : translate('no') }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    @php($mainPhoto = $hotel->photos->where('is_main', true)->first() ?? $hotel->photos->first())
                    <div class="rounded overflow-hidden shadow-sm">
                        <img src="{{ $mainPhoto?->full_url ?? asset('assets/back-end/img/no-image.png') }}"
                            class="img-fluid w-100" style="height: 260px; object-fit: cover;"
                            alt="{{ $hotel->name }}">
                    </div>
                </div>
            </div>

            <!-- 2. Amenities & Languages -->
            <div class="row g-4 mb-5">
                <div class="col-md-6">
                    <h5 class="mb-3">{{ translate('hotel_amenities') }}</h5>
                    @if($hotel->amenities->isNotEmpty())
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($hotel->amenities as $amenity)
                        <span class="badge bg-light text-dark border">{{ $amenity->name }}</span>
                        @endforeach
                    </div>
                    @else
                    <p class="text-muted">{{ translate('no_amenities_added') }}</p>
                    @endif
                </div>

                <div class="col-md-6">
                    <h5 class="mb-3">{{ translate('languages_spoken') }}</h5>
                    @if($hotel->languages->isNotEmpty())
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($hotel->languages as $lang)
                        <span class="badge bg-light text-dark border">{{ $lang->name }}</span>
                        @endforeach
                    </div>
                    @else
                    <p class="text-muted">{{ translate('no_languages_added') }}</p>
                    @endif
                </div>
            </div>

            <!-- 3. Hotel Photos Gallery -->
            <h4 class="mb-4">{{ translate('hotel_photos') }}</h4>
            @if($hotel->photos->isNotEmpty())
            <div class="row g-3 mb-5">
                @foreach($hotel->photos as $photo)
                <div class="col-6 col-sm-4 col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="position-relative" style="height: 160px; overflow: hidden;">
                            <img src="{{ $photo->full_url ?? asset('assets/back-end/img/no-image.png') }}"
                                class="img-fluid w-100 h-100" style="object-fit: cover;"
                                alt="Photo {{ $loop->iteration }}">
                            @if($photo->is_main)
                            <span class="badge bg-primary position-absolute top-0 start-0 m-2">Main</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5 bg-light rounded mb-5">
                <p class="text-muted mb-2">{{ translate('no_photos_uploaded') }}</p>
            </div>
            @endif

            <!-- 4. Rooms – Detailed Accordion Style -->
            <h4 class="mb-4">{{ translate('rooms') }} ({{ $hotel->rooms->count() }})</h4>

            @if($hotel->rooms->isNotEmpty())
            <div class="accordion" id="roomsAccordion">
                @foreach($hotel->rooms as $index => $room)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="roomHeading{{ $index }}">
                        <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}" type="button"
                            data-bs-toggle="collapse" data-bs-target="#roomCollapse{{ $index }}"
                            aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                            aria-controls="roomCollapse{{ $index }}">
                            <strong>{{ $room->room_name ?? 'Unnamed Room' }}</strong>
                            <span class="ms-3 badge bg-secondary">{{ $room->roomType?->name ?? '-' }}</span>
                            <span class="ms-auto"> {{setCurrencySymbol(amount: usdToDefaultCurrency(amount: $room->base_price), currencyCode: getCurrencyCode())}}
                            </span>
                        </button>
                    </h2>
                    <div id="roomCollapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                        aria-labelledby="roomHeading{{ $index }}" data-bs-parent="#roomsAccordion">
                        <div class="accordion-body">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <ul class="list-unstyled">
                                        <li><strong>Max Guests:</strong> {{ $room->max_guests ?? '-' }}</li>
                                        <li><strong>Room Size:</strong> {{ $room->room_size ?? '-' }} {{ $room->room_size_unit ?? 'sqft' }}</li>
                                        <li><strong>Total Rooms:</strong> {{ $room->total_rooms ?? '-' }}</li>
                                        <li><strong>Smoking Allowed:</strong> {{ $room->smoking_allowed ? translate('yes') : translate('no') }}</li>
                                        <li><strong>Non-Refundable:</strong> {{ $room->is_nonrefund ? translate('yes') : translate('no') }}</li>
                                        <li><strong>Weekly Discount:</strong> {{ $room->is_weekly ? ($room->weeklyDiscount . '%') : '-' }}</li>
                                    </ul>
                                </div>

                                <div class="col-md-6">
                                    <ul class="list-unstyled">
                                        <li><strong>Base Price:</strong> {{setCurrencySymbol(amount: usdToDefaultCurrency(amount: $room->base_price), currencyCode: getCurrencyCode())}}</li>
                                        @if($room->nonRefundPrice)
                                        <li><strong>Non-Refund Price:</strong> ₹{{ number_format($room->nonRefundPrice) }}</li>
                                        @endif
                                        @if($room->cancelWindow || $room->cancelCharge)
                                        <li><strong>Cancellation:</strong> {{ $room->cancelWindow ?? '-' }} days / {{ $room->cancelCharge ?? '-' }}</li>
                                        @endif
                                    </ul>
                                </div>
                            </div>

                            @if($room->beds->isNotEmpty())
                            <hr class="my-3">
                            <h6>{{ translate('beds') }}</h6>
                            <ul class="list-group list-group-flush">
                                @foreach($room->beds as $bed)
                                <li class="list-group-item d-flex justify-content-between">
                                    {{ $bed->bed_type }} {{ $bed->size ? '(' . $bed->size . ')' : '' }}
                                    <span class="badge bg-info">× {{ $bed->pivot->quantity }}</span>
                                </li>
                                @endforeach
                            </ul>
                            @endif


                            <!-- Room Amenities (grouped) -->
                            <hr class="my-3">
                            <div class="row g-4">
                                <div class="col-md-3">
                                    <h6>Bathroom</h6>
                                    @if($room->bathroomItems->isNotEmpty())
                                    <ul class="list-unstyled small">
                                        @foreach($room->bathroomItems as $item)
                                        <li>{{ $item->name }}</li>
                                        @endforeach
                                    </ul>
                                    @else
                                    <p class="text-muted small">-</p>
                                    @endif
                                </div>
                                <div class="col-md-3">
                                    <h6>General</h6>
                                    @if($room->generalAmenities->isNotEmpty())
                                    <ul class="list-unstyled small">
                                        @foreach($room->generalAmenities as $am)
                                        <li>{{ $am->name }}</li>
                                        @endforeach
                                    </ul>
                                    @else
                                    <p class="text-muted small">-</p>
                                    @endif
                                </div>
                                <div class="col-md-3">
                                    <h6>Food & Drinks</h6>
                                    @if($room->foodDrinks->isNotEmpty())
                                    <ul class="list-unstyled small">
                                        @foreach($room->foodDrinks as $fd)
                                        <li>{{ $fd->name }}</li>
                                        @endforeach
                                    </ul>
                                    @else
                                    <p class="text-muted small">-</p>
                                    @endif
                                </div>
                                <div class="col-md-3">
                                    <h6>View</h6>
                                    @if($room->views->isNotEmpty())
                                    <ul class="list-unstyled small">
                                        @foreach($room->views as $view)
                                        <li>{{ $view->name }}</li>
                                        @endforeach
                                    </ul>
                                    @else
                                    <p class="text-muted small">-</p>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5 bg-light rounded">
                <p class="text-muted mb-0">{{ translate('no_rooms_found') }}</p>
            </div>
            @endif

            @if($hotel && $hotel->latitude && $hotel->longitude && getWebConfig('map_api_status') == 1)
            <div class="card mt-5">
                <div class="card-header">
                    <h5 class="mb-0">{{ translate('hotel_location') }}</h5>
                </div>
                <div class="card-body p-0">
                    <div id="hotelMap" style="height: 400px; width: 100%;"></div>
                </div>
            </div>
            @endif


            @else
            @include('layouts.admin.partials._empty-state', ['text' => 'no_hotel_found'])
            @endif

        </div>
    </div>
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
$(document).ready(function () {

    // Approve Action
    $('.approve-btn').on('click', function () {
        const id = $(this).data('id');
        const row = $(this).closest('tr');

        Swal.fire({
            title: '{{ translate("Approve Hotel?") }}',
            text: '{{ translate("This hotel will be approved and become active.") }}',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#d33',
            confirmButtonText: '{{ translate("Yes, Approve") }}',
            cancelButtonText: '{{ translate("Cancel") }}'
        }).then((result) => {
            if (!result.isConfirmed) return;

            $.ajax({
                url: '{{ route("admin.applications.hotel-approve", "") }}/' + id,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function (res) {
                    if (res.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '{{ translate("Approved!") }}',
                            text: res.message || '{{ translate("Hotel has been approved successfully.") }}',
                            timer: 2000,
                            showConfirmButton: false
                        });

                        row.fadeOut(500, function() {
                            $(this).remove();
                        });
                    }
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: '{{ translate("Oops...") }}',
                        text: '{{ translate("Something went wrong!") }}'
                    });
                }
            });
        });
    });

    // Reject Action (with reason field)
    $('.reject-btn').on('click', function () {
        const id = $(this).data('id');
        const row = $(`tr[data-hotel-id="${id}"]`);

        Swal.fire({
            title: '{{ translate("Reject Hotel?") }}',
            html: `
                <div class="text-start">
                    <p style="margin-bottom: 12px;">{{ translate("Are you sure you want to reject this hotel application?") }}</p>
                    <textarea id="reject-reason" class="form-control" placeholder="{{ translate('Optional: Reason for rejection (max 500 characters)') }}" rows="3" maxlength="500"></textarea>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '{{ translate("Yes, Reject") }}',
            cancelButtonText: '{{ translate("Cancel") }}',
            preConfirm: () => {
                return {
                    reason: document.getElementById('reject-reason').value.trim()
                };
            }
        }).then((result) => {
            if (!result.isConfirmed) return;

            const reason = result.value.reason;

            $.ajax({
                url: '{{ route("admin.applications.hotel-reject", "") }}/' + id,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    reason: reason || null   // you can send reason if you want to save it
                },
                success: function (res) {
                    if (res.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '{{ translate("Rejected") }}',
                            text: res.message || '{{ translate("Hotel application has been rejected.") }}',
                            timer: 2000,
                            showConfirmButton: false
                        });

                        row.fadeOut(500, function() {
                            $(this).remove();
                        });
                    }
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: '{{ translate("Error") }}',
                        text: '{{ translate("Failed to reject hotel. Try again.") }}'
                    });
                }
            });
        });
    });

});
</script>
@endpush


