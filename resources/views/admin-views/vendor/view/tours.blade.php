@php
use Illuminate\Support\Facades\Session;
@endphp
@extends('layouts.admin.app')

@section('title', translate('tours_list'))

@section('content')
@php($direction = Session::get('direction'))

<div class="content container-fluid">
    <!-- Header & Tabs (same as before) -->
    <div class="mb-3">
        <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
            <img src="{{ dynamicAsset('public/assets/back-end/img/add-new-seller.png') }}" alt="">
            {{ translate('host_Details') }}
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
            <!-- prev/next -->
            <div class="nav--tab__prev"><button class="btn btn-circle border-0 bg-white text-primary"><i class="fi fi-sr-angle-left"></i></button></div>
            <div class="nav--tab__next"><button class="btn btn-circle border-0 bg-white text-primary"><i class="fi fi-sr-angle-right"></i></button></div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h3 class="mb-4">{{ translate('tours_list') }}</h3>

            <div class="table-responsive mt-4">
                <table class="table table-hover table-borderless table-thead-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th>SL</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Adult Price</th>
                            <th>Child Price</th>
                            <th>Rating</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tours as $tour)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $tour->name }}</td>
                            <td>{{ $tour->type?->name ?? '-' }}</td>
                            <td>
                                {{ setCurrencySymbol(
                                            amount: usdToDefaultCurrency(amount: $tour->price_adult),
                                            currencyCode: getCurrencyCode()
                                        ) }}
                            </td>
                            <td>

                                @if($tour->price_child === null)
                                <span class="text-muted">Not Disclosed</span>
                                @elseif($tour->price_child == 0)
                                <span class="text-success">Free for Child</span>
                                @else
                                {{ setCurrencySymbol(
                                            amount: usdToDefaultCurrency(amount: $tour->price_child ?? 0),
                                            currencyCode: getCurrencyCode()
                                        ) }}@endif

                            </td>
                            <td>{{ $tour->rating ?? 'N/A' }} ★</td>
                            <td>
                                <span class="badge bg-{{ $tour->is_active ? 'success' : 'danger' }}">
                                    {{ $tour->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-outline-success btn-sm"
                                    type="button"
                                    data-bs-toggle="offcanvas"
                                    data-bs-target="#tourDetails{{ $tour->id }}"
                                    aria-controls="tourDetails{{ $tour->id }}">
                                    <i class="fi fi-rr-eye"></i> 
                                </button>
                            </td>
                        </tr>

                        <!-- Offcanvas for each tour -->
                        <div class="offcanvas offcanvas-end" tabindex="-1" id="tourDetails{{ $tour->id }}" aria-labelledby="tourDetailsLabel{{ $tour->id }}">
                            <div class="offcanvas-header">
                                <h5 class="offcanvas-title" id="tourDetailsLabel{{ $tour->id }}">
                                    {{ $tour->name }}
                                </h5>
                                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body">
                                <div class="tour-detail-content">

                                    <!-- Main Info -->
                                    <div class="mb-4">
                                        <h6 class="fw-bold">{{ translate('tour_information') }}</h6>
                                        <hr class="my-2">
                                        <p><strong>Type:</strong> {{ $tour->type?->name ?? '-' }}</p>
                                        <p><strong>Rating:</strong> {{ $tour->rating ?? 'N/A' }} ★</p>
                                        <p><strong>Age Limit:</strong> {{ $tour->age_limit ?? 'All ages' }}</p>
                                        <p><strong>Free Cancellation:</strong> {{ $tour->free_cancellation ? translate('yes') : translate('no') }}</p>
                                        <p><strong>Taxes Included:</strong> {{ $tour->taxes_included ? translate('yes') : translate('no') }}</p>
                                        <p><strong>Status:</strong>
                                            <span class="badge bg-{{ $tour->is_active ? 'success' : 'danger' }}">
                                                {{ $tour->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </p>
                                    </div>

                                    <!-- Prices -->
                                    <div class="mb-4">
                                        <h6 class="fw-bold">{{ translate('pricing') }}</h6>
                                        <hr class="my-2">
                                        <div class="row g-3">
                                            <div class="col-6">
                                                <strong>Adult Price:</strong><br>
                                                <span class="fs-5 text-success">
                                                    {{ setCurrencySymbol(
                                                                amount: usdToDefaultCurrency(amount: $tour->price_adult),
                                                                currencyCode: getCurrencyCode()
                                                            ) }}
                                                </span>
                                            </div>
                                            <div class="col-6">
                                                <strong>Child Price:</strong><br>
                                                 @if($tour->price_child === null)
                                <span class="text-muted">Not Disclosed</span>
                                @elseif($tour->price_child == 0)
                                <span class="text-success">Free for Child</span>
                                @else
                                {{ setCurrencySymbol(
                                            amount: usdToDefaultCurrency(amount: $tour->price_child ?? 0),
                                            currencyCode: getCurrencyCode()
                                        ) }}@endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Description -->
                                    @if($tour->description)
                                    <div class="mb-4">
                                        <h6 class="fw-bold">{{ translate('description') }}</h6>
                                        <hr class="my-2">
                                        <p class="text-muted">{!! nl2br(e($tour->description)) !!}</p>
                                    </div>
                                    @endif

                                    <!-- Highlights -->
                                    @if($tour->highlights->isNotEmpty())
                                    <div class="mb-4">
                                        <h6 class="fw-bold">{{ translate('highlights') }}</h6>
                                        <hr class="my-2">
                                        <ul class="list-group list-group-flush">
                                            @foreach($tour->highlights as $highlight)
                                            <li class="list-group-item">{{ $highlight->highlight }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    @endif

                                    <!-- Photos -->
                                    @if($tour->photos->isNotEmpty())
                                    <div class="mb-4">
                                        <h6 class="fw-bold">{{ translate('photos') }}</h6>
                                        <hr class="my-2">
                                        <div class="row g-2">
                                            @foreach($tour->photos as $photo)
                                            <div class="col-6 col-md-4">
                                                <img src="{{ $photo->photo_path ? asset('storage/' . $photo->photo_path) : asset('assets/back-end/img/no-image.png') }}"
                                                    class="img-fluid rounded shadow-sm"
                                                    alt="Tour photo"
                                                    style="height: 120px; object-fit: cover; width: 100%;">
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif

                                    <!-- Available Slots -->
                                    @if($tour->slots->isNotEmpty())
                                    <div class="mb-4">
                                        <h6 class="fw-bold">{{ translate('available_slots') }}</h6>
                                        <hr class="my-2">
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach($tour->slots as $slot)
                                            <span class="badge bg-info text-dark">{{ $slot->slot }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif

                                    <!-- Languages -->
                                    @if($tour->languages->isNotEmpty())
                                    <div class="mb-4">
                                        <h6 class="fw-bold">{{ translate('languages') }}</h6>
                                        <hr class="my-2">
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach($tour->languages as $lang)
                                            <span class="badge bg-light text-dark border">{{ $lang->name }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif

                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                {{ translate('no_tours_found') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-4">
                {{ $tours->links() }}
            </div>
        </div>
    </div>
</div>
@endsection