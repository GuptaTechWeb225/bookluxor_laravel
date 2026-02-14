@php
use Illuminate\Support\Facades\Session;
@endphp
@extends('layouts.admin.app')

@section('title',$host?->hotels->name ?? translate("hotel_name_not_found"))

@section('content')
    @php($direction = Session::get('direction'))
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img src="{{dynamicAsset(path: 'public/assets/back-end/img/add-new-seller.png')}}" alt="">
                {{translate('host_Details')}}
            </h2>
        </div>

        <div class="page-header mb-4">

            <div class="position-relative nav--tab-wrapper">
                <ul class="nav nav-pills nav--tab">
                <li class="nav-item">
                    <a class="nav-link {{ !request('tab') ? 'active' : '' }}"
                        href="{{ route('admin.hosts.view', $host->id) }}">
                        {{ translate('host_info') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('tab') === 'hotel-info' ? 'active' : '' }}"
                        href="{{ route('admin.hosts.view', ['id' => $host->id, 'tab' => 'hotel-info']) }}">
                        {{ translate('hotel_info') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('tab') === 'tours' ? 'active' : '' }}"
                        href="{{ route('admin.hosts.view', ['id' => $host->id, 'tab' => 'tours']) }}">
                        {{ translate('tours') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('tab') === 'bookings' ? 'active' : '' }}"
                        href="{{ route('admin.hosts.view', ['id' => $host->id, 'tab' => 'bookings']) }}">
                        {{ translate('bookings') }}
                    </a>
                </li>
            </ul>
                <div class="nav--tab__prev">
                    <button class="btn btn-circle border-0 bg-white text-primary">
                        <i class="fi fi-sr-angle-left"></i>
                    </button>
                </div>
                <div class="nav--tab__next">
                    <button class="btn btn-circle border-0 bg-white text-primary">
                        <i class="fi fi-sr-angle-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="content container-fluid p-0">
            <div class="card">
    <div class="card-body">
        <h3 class="mb-4">{{translate('hotel_details')}}</h3>

        @if($hotel)
            <div class="row g-4">
                <div class="col-md-4">
                    <img src="{{ $hotel->photos->first()?->getFullUrl() ?? asset('assets/back-end/img/no-image.png') }}"
                         class="img-fluid rounded" alt="Hotel">
                </div>
                <div class="col-md-8">
                    <h4>{{ $hotel->name }}</h4>
                    <p><strong>Star:</strong> {{ $hotel->star_rating }} ★</p>
                    <p><strong>Address:</strong> {{ $hotel->address }}, {{ $hotel->city }}, {{ $hotel->country }}</p>
                    <p><strong>Check-in:</strong> {{ $hotel->checkin_from }} – {{ $hotel->checkin_until }}</p>
                    <p><strong>Check-out:</strong> {{ $hotel->checkout_from }} – {{ $hotel->checkout_until }}</p>
                    <!-- Amenities, languages, etc. show kar sakte ho -->
                </div>
            </div>

            <hr>

            <h4 class="mt-4 mb-3">{{translate('rooms')}}</h4>
            <div class="row g-3">
                @forelse($hotel->rooms as $room)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5>{{ $room->name ?? 'Room' }}</h5>
                                <p>Capacity: {{ $room->adult_capacity }} Adults + {{ $room->child_capacity }} Children</p>
                                <p>Price: ₹{{ number_format($room->price ?? 0) }}</p>
                                <!-- more fields -->
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">{{translate('no_rooms_found')}}</p>
                @endforelse
            </div>
        @else
            @include('layouts.admin.partials._empty-state', ['text' => 'no_hotel_found'])
        @endif
    </div>
</div>
        </div>
    </div>
@endsection
