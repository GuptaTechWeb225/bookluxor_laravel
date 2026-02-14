@php
    use Illuminate\Support\Facades\Session;
@endphp
@extends('layouts.admin.app')

@section('title', translate('host_details') . ' - ' . ($host->f_name . ' ' . $host->l_name))

@section('content')
    @php($direction = Session::get('direction'))

    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img src="{{ dynamicAsset('public/assets/back-end/img/add-new-seller.png') }}" alt="">
                {{ translate('host_details') }}
            </h2>
        </div>

        <!-- Tabs Navigation -->
        <div class="page-header border-0 mb-4">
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

        <!-- Host Info Card / Profile Section -->
        <div class="card">
            <div class="card-body">

                <div class="row align-items-center g-4 mb-5">
                    <!-- Profile Picture + Basic Info -->
                    <div class="col-md-4 col-lg-3 text-center text-md-start">
                        <div class="avatar avatar-xxl avatar-circle mx-auto mx-md-0">
                            <img src="{{ getStorageImages(path: $host?->image_full_url, type: 'backend-profile') }}"
                                 alt="{{ $host->f_name }} {{ $host->l_name }}"
                                 class="avatar rounded-circle object-fit-cover"
                                 style="width: 100px; height: 100px;">
                        </div>
                        <h4 class="mt-3 mb-1">{{ $host->f_name }} {{ $host->l_name }}</h4>
                        <p class="text-muted mb-0">
                            <i class="fi fi-rr-id-badge me-1"></i>
                            Host ID: #{{ $host->id }}
                        </p>
                    </div>

                    <!-- Status & Contact Info -->
                    <div class="col-md-8 col-lg-9">
                        <div class="row g-4">
                            <div class="col-sm-6 col-lg-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="icon icon-soft-primary rounded p-3">
                                        <i class="fi fi-rr-phone-call fs-4"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">{{ translate('phone') }}</small>
                                        <strong>{{ $host->country_code }} {{ $host->phone }}</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-lg-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="icon icon-soft-primary rounded p-3">
                                        <i class="fi fi-rr-envelope fs-4"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">{{ translate('email') }}</small>
                                        <strong>{{ $host->email ?? 'N/A' }}</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-lg-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="icon icon-soft-primary rounded p-3">
                                        <i class="fi fi-rr-shield-check fs-4"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">{{ translate('status') }}</small>
                                        <span class="badge bg-{{ $host->status === 'approved' ? 'success' : ($host->status === 'pending' ? 'warning' : 'danger') }} px-3 py-2">
                                            {{ ucfirst($host->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- More Details - Bank, Payment, PAN etc. -->
                <div class="row g-4">
                    <!-- Personal & Business Info -->
                    <div class="col-lg-6">
                        <h5 class="mb-3">{{ translate('personal_information') }}</h5>
                        <hr class="my-2">

                        <div class="row g-3">
                            <div class="col-6">
                                <strong>{{ translate('full_name') }}:</strong>
                                <p class="mb-0">{{ $host->f_name }} {{ $host->l_name }}</p>
                            </div>
                            <div class="col-6">
                                <strong>{{ translate('paypal_id') }}:</strong>
                                <p class="mb-0">{{ $host->paypal_email ?? 'Not Provided' }}</p>
                            </div>
                            <div class="col-12">
                                <strong>Host PAN / GST:</strong>
                                <p class="mb-0">{{ $host->host_pan ?? 'Not Provided' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Payment & Bank Details -->
                    <div class="col-lg-6">
                        <h5 class="mb-3">{{ translate('payment_information') }}</h5>
                        <hr class="my-2">

                        <div class="row g-3">
                            <div class="col-6">
                                <strong>{{ translate('payment_method') }}:</strong>
                                <p class="mb-0 text-capitalize">{{ $host->payment_method ?? 'Not Set' }}</p>
                            </div>
                            <div class="col-6">
                                @if($host->payment_method === 'paypal')
                                    <strong>PayPal Email:</strong>
                                    <p class="mb-0">{{ $host->paypal_email ?? 'N/A' }}</p>
                                @elseif($host->payment_method === 'bank')
                                    <strong>Bank Name:</strong>
                                    <p class="mb-0">{{ $host->bank_name ?? 'N/A' }}</p>
                                @endif
                            </div>

                            @if($host->bank_name)
                                <div class="col-6">
                                    <strong>Account Number:</strong>
                                    <p class="mb-0">{{ $host->account_no ?? 'N/A' }}</p>
                                </div>
                                <div class="col-6">
                                    <strong>Account Holder:</strong>
                                    <p class="mb-0">{{ $host->holder_name ?? 'N/A' }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Quick Stats (optional but useful) -->
                <hr class="my-4">
                <div class="row g-3 text-center">
                    <div class="col-md-4">
                        <div class="card bg-light border-0">
                            <div class="card-body">
                                <h5 class="mb-1">{{ $host->hotels_count ?? 0 }}</h5>
                                <p class="text-muted mb-0">{{ translate('hotels') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light border-0">
                            <div class="card-body">
                                <h5 class="mb-1">{{ $host->tours->count() ?? 0 }}</h5>
                                <p class="text-muted mb-0">{{ translate('tours') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light border-0">
                            <div class="card-body">
                                <h5 class="mb-1">{{ $host->orders_count ?? 0 }}</h5>
                                <p class="text-muted mb-0">{{ translate('bookings') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

       

    </div>
@endsection