@extends('layouts.vendor.app')

@section('content')
    <div class="content container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h1 mb-0">{{ $room->room_name }}</h2>
            <div>
                <a href="{{ route('host.hotel.rooms.edit', $room) }}" class="btn btn-primary">
                    <i class="fi fi-rr-edit"></i> Edit Room
                </a>
                <a href="{{ route('host.hotel.rooms.index') }}" class="btn btn-outline-secondary ms-2">
                    Back to List
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <h5>Basic Information</h5>
                        <hr>
                        <p><strong>Room Type:</strong> {{ $room->roomType?->room_type ?? '-' }}</p>
                        <p><strong>Total Rooms:</strong> {{ $room->total_rooms }}</p>
                        <p><strong>Max Guests:</strong> {{ $room->max_guests }}</p>
                        <p><strong>Room Size:</strong> {{ $room->room_size }} {{ $room->room_size_unit }}</p>
                        <p><strong>Smoking Allowed:</strong> {{ ucfirst($room->smoking_allowed) }}</p>
                    </div>

                    <div class="col-md-6">
                        <h5>Pricing</h5>
                        <hr>
                        <p><strong>Base Price:</strong> ₹{{ number_format($room->base_price) }}</p>
                        @if($room->discounts)
                            <p><strong>Discounts:</strong> {{ implode(', ', $room->discounts) }}%</p>
                        @endif
                        @if($room->is_nonrefund)
                            <p><strong>Non-Refundable:</strong> Yes (Discount: {{ $room->nonRefundDiscount }}% | Price: ₹{{ number_format($room->nonRefundPrice) }})</p>
                        @endif
                        @if($room->is_weekly)
                            <p><strong>Weekly Discount:</strong> {{ $room->weeklyDiscount }}%</p>
                        @endif
                        @if($room->cancelWindow)
                            <p><strong>Cancellation:</strong> {{ $room->cancelWindow }} / Charge: {{ $room->cancelCharge }}</p>
                        @endif
                    </div>

                    <div class="col-12">
                        <h5>Beds Configuration</h5>
                        <hr>
                        @if($room->beds->isNotEmpty())
                            <ul class="list-group">
                                @foreach($room->beds as $bed)
                                    <li class="list-group-item d-flex justify-content-between">
                                        {{ $bed->bed_type }} ({{ $bed->size }})
                                        <span class="badge bg-primary">× {{ $bed->pivot->quantity }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">No beds configured</p>
                        @endif
                    </div>

                    <div class="col-md-3">
                        <h5>Bathroom Items</h5>
                        <hr>
                        @if($room->bathroomItems->isNotEmpty())
                            <ul class="list-unstyled">
                                @foreach($room->bathroomItems as $item)
                                    <li>{{ $item->name }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">-</p>
                        @endif
                    </div>

                    <div class="col-md-3">
                        <h5>General Amenities</h5>
                        <hr>
                        @if($room->generalAmenities->isNotEmpty())
                            <ul class="list-unstyled">
                                @foreach($room->generalAmenities as $am)
                                    <li>{{ $am->name }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">-</p>
                        @endif
                    </div>

                    <div class="col-md-3">
                        <h5>Food & Drinks</h5>
                        <hr>
                        @if($room->foodDrinks->isNotEmpty())
                            <ul class="list-unstyled">
                                @foreach($room->foodDrinks as $fd)
                                    <li>{{ $fd->name }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">-</p>
                        @endif
                    </div>

                    <div class="col-md-3">
                        <h5>Views</h5>
                        <hr>
                        @if($room->views->isNotEmpty())
                            <ul class="list-unstyled">
                                @foreach($room->views as $view)
                                    <li>{{ $view->name }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">-</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection