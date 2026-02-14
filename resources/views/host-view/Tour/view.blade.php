@php
use Illuminate\Support\Facades\Session;
$direction = Session::get('direction');
@endphp

@extends('layouts.vendor.app')

@section('title', $tour->name ?? translate('Tour Application Details'))

@section('content')
<div class="content container-fluid">

    <!-- Header with Back & Quick Actions -->
    <div class="mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
          
            <h2 class="h1 mb-0 d-inline-block text-capitalize">
                {{ $tour->name }}
            </h2>
            <small class="text-muted d-block mt-1">
                {{ translate('Submitted by') }}: {{ $tour->host->f_name }} {{ $tour->host->l_name ?? '' }}
                ({{ $tour->host->email }})
            </small>
        </div>

        @if($tour->status === 'pending')
        <span class="badge bg-{{ $tour->status === 'pending' ? 'primary' : 'danger' }} text-white px-3 py-2 fs-6">
            {{ ucfirst($tour->status) }}
        </span>
        @else
        <span class="badge bg-{{ $tour->status === 'approved' ? 'success' : 'danger' }} px-3 py-2 fs-6">
            {{ ucfirst($tour->status) }}
        </span>
        @endif
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <!-- 1. Basic Information + Main Photo -->
            <div class="row g-4 mb-5 align-items-start">
                <div class="col-lg-8">
                    <h4 class="mb-3">{{ $tour->name }}</h4>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <p><strong>{{ translate('Tour Type') }}:</strong> {{ $tour->type?->name ?? '-' }}</p>
                            <p><strong>{{ translate('Rating') }}:</strong> {{ $tour->rating ? $tour->rating . ' ★' : 'N/A' }}</p>
                            <p><strong>{{ translate('Age Limit') }}:</strong> {{ $tour->age_limit ?? translate('All ages') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>{{ translate('Free Cancellation') }}:</strong> {{ $tour->free_cancellation ? translate('Yes') : translate('No') }}</p>
                            <p><strong>{{ translate('Taxes Included') }}:</strong> {{ $tour->taxes_included ? translate('Yes') : translate('No') }}</p>
                            <p><strong>{{ translate('Submitted On') }}:</strong> {{ $tour->created_at->format('d M Y - h:i A') }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    @php
                    $mainPhoto = $tour->photos->where('is_main', true)->first() ?? $tour->photos->first();
                    @endphp
                    <div class="rounded overflow-hidden shadow">
                        <img src="{{ Storage::url('tour/photos/' . $mainPhoto?->photo_path) }}"
                            class="img-fluid w-100" style="height: 260px; object-fit: cover;" alt="{{ $tour->name }}">
                        @if($mainPhoto && $mainPhoto->is_main)
                        <span class="badge bg-primary position-absolute top-0 start-0 m-2">Main Photo</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- 2. Pricing -->
            <div class="row g-4 mb-5">
                <div class="col-md-6">
                    <h5 class="mb-3">{{ translate('Pricing') }}</h5>
                    <div class="card bg-light border-0 p-3">
                        <div class="d-flex justify-content-between mb-2">
                            <strong>{{ translate('Adult Price') }}:</strong>
                            <span class="fs-5 text-success fw-bold">
                                {{ setCurrencySymbol(
                                    amount: usdToDefaultCurrency(amount: $tour->price_adult),
                                    currencyCode: getCurrencyCode()
                                ) }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <strong>{{ translate('Child Price') }}:</strong>
                            @if($tour->price_child === null)
                            <span class="text-muted">{{ translate('Not Disclosed') }}</span>
                            @elseif($tour->price_child == 0)
                            <span class="text-success">{{ translate('Free for Child') }}</span>
                            @else
                            <span class="fs-5 text-success fw-bold">
                                {{ setCurrencySymbol(
                                        amount: usdToDefaultCurrency(amount: $tour->price_child),
                                        currencyCode: getCurrencyCode()
                                    ) }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <h5 class="mb-3">{{ translate('Additional Info') }}</h5>
                    <ul class="list-unstyled">
                        <li><strong>{{ translate('Status') }}:</strong>
                            <span class="badge bg-{{ $tour->is_active ? 'success' : 'warning' }}">
                                {{ $tour->is_active ? translate('Active') : translate('Inactive') }}
                            </span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- 3. Description -->
            @if($tour->description)
            <div class="mb-5">
                <h5 class="mb-3">{{ translate('Description') }}</h5>
                <div class="bg-light p-4 rounded border">
                    {!! nl2br(e($tour->description)) !!}
                </div>
            </div>
            @endif

            <!-- 4. Highlights -->
            @if($tour->highlights->isNotEmpty())
            <div class="mb-5">
                <h5 class="mb-3">{{ translate('Highlights') }}</h5>
                <ul class="list-group">
                    @foreach($tour->highlights as $highlight)
                    <li class="list-group-item">{{ $highlight->highlight }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- 5. Photos Gallery -->
            <h5 class="mb-4">{{ translate('Tour Photos') }} ({{ $tour->photos->count() }})</h5>
            @if($tour->photos->isNotEmpty())
            <div class="row g-3 mb-5">
                @foreach($tour->photos as $photo)
                <div class="col-6 col-sm-4 col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="position-relative overflow-hidden" style="height: 160px;">
                            <img src="{{ Storage::url('tour/photos/' . $photo->photo_path) }}"
                                class="img-fluid w-100 h-100" style="object-fit: cover;"
                                alt="Tour photo {{ $loop->iteration }}">
                            @if($photo->is_main ?? false)
                            <span class="badge bg-primary position-absolute top-0 start-0 m-2">Main</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5 bg-light rounded mb-5">
                <p class="text-muted mb-0">{{ translate('No photos uploaded') }}</p>
            </div>
            @endif

            <!-- 6. Available Slots -->
            @if($tour->slots->isNotEmpty())
            <div class="mb-5">
                <h5 class="mb-3">{{ translate('Available Slots / Schedules') }}</h5>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($tour->slots as $slot)
                    <span class="badge bg-info text-dark px-3 py-2">{{ $slot->slot }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- 7. Languages -->
            @if($tour->languages->isNotEmpty())
            <div class="mb-5">
                <h5 class="mb-3">{{ translate('Languages Offered') }}</h5>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($tour->languages as $lang)
                    <span class="badge bg-light text-dark border px-3 py-2">{{ $lang->name }}</span>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </div>

    @if($tour && $tour->latitude && $tour->longitude && getWebConfig('map_api_status') == 1)
    <div class="card mt-5">
        <div class="card-header">
            <h5 class="mb-0">{{ translate('tour_location') }}</h5>
        </div>
        <div class="card-body p-0">
            <div id="hotelMap" style="height: 400px; width: 100%;"></div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('script')


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(getWebConfig('map_api_status') == 1)
<script src="https://maps.googleapis.com/maps/api/js?key={{ getWebConfig('map_api_key') }}&libraries=places&v=3.56" async defer></script>

<script>
function initHotelMap() {
    const mapContainer = document.getElementById('hotelMap');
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
    $(document).ready(function() {

        // Approve
        $('.approve-btn').on('click', function() {
            const id = $(this).data('id');

            Swal.fire({
                title: '{{ translate("Approve this tour?") }}',
                text: '{{ translate("The tour will be visible and active for users.") }}',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ translate("Yes, Approve") }}',
                cancelButtonText: '{{ translate("Cancel") }}'
            }).then((result) => {
                if (!result.isConfirmed) return;

                $.ajax({
                    url: '{{ route("admin.applications.tour-approve", "") }}/' + id,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.success) {
                            Swal.fire({
                                icon: 'success',
                                title: '{{ translate("Approved!") }}',
                                text: res.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = '{{ route("admin.applications.tour-list") }}';
                            });
                        }
                    },
                    error: function() {
                        Swal.fire('{{ translate("Error") }}', '{{ translate("Something went wrong!") }}', 'error');
                    }
                });
            });
        });

        // Reject
        $('.reject-btn').on('click', function() {
            const id = $(this).data('id');

            Swal.fire({
                title: '{{ translate("Reject this tour?") }}',
                html: `
                <div class="text-start">
                    <p style="margin-bottom:12px;">{{ translate("Are you sure? This action cannot be undone.") }}</p>
                    <textarea id="reject-reason" class="form-control" placeholder="{{ translate('Optional: Reason for rejection') }}" rows="3" maxlength="500"></textarea>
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

                $.ajax({
                    url: '{{ route("admin.applications.tour-reject", "") }}/' + id,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        reason: result.value.reason || null
                    },
                    success: function(res) {
                        if (res.success) {
                            Swal.fire({
                                icon: 'success',
                                title: '{{ translate("Rejected") }}',
                                text: res.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = '{{ route("admin.applications.tour-list") }}';
                            });
                        }
                    },
                    error: function() {
                        Swal.fire('{{ translate("Error") }}', '{{ translate("Failed to reject tour.") }}', 'error');
                    }
                });
            });
        });

    });
</script>
@endpush