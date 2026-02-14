


<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ session()->get('direction') ?? 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="_token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $web_config['fav_icon']['path'] }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $web_config['fav_icon']['path'] }}">
        <title>{{ translate('hotel_Rooms')}}</title>
    <link rel="shortcut icon" href="{{getStorageImages(path: getWebConfig(name: 'company_fav_icon'), type:'backend-logo')}}">
   <style>
        :root {
            --base: {{ $web_config['primary_color'] }};
            --bs-base-rgb: {{ getHexToRGBColorCode($web_config['primary_color']) }};
            --base-2: {{ $web_config['secondary_color'] }};
            --web-primary: {{ $web_config['primary_color'] }};
            --web-primary-10: {{ $web_config['primary_color'] }}10;
            --web-primary-20: {{ $web_config['primary_color'] }}20;
            --web-primary-40: {{ $web_config['primary_color'] }}40;
            --web-secondary: {{ $web_config['secondary_color'] }};
            --web-direction: {{ Session::get('direction') }};
            --text-align-direction: {{ Session::get('direction') === "rtl" ? 'right' : 'left' }};
            --text-align-direction-alt: {{ Session::get('direction') === "rtl" ? 'left' : 'right'}};
        }

        .dropdown-menu:not(.m-0) {
            margin-{{ Session::get('direction') === "rtl" ? 'right' : 'left' }}: -8px !important;
        }

        @media (max-width: 767px) {
            .navbar-expand-md .dropdown-menu > .dropdown > .dropdown-toggle {
                padding-{{ Session::get('direction') === "rtl" ? 'left' : 'right'}}: 1.95rem;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/back-end/css/select2.min.css') }}"/>
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/style.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/main.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/bootstrap-icons.min.css') }}"> 
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/back-end/css/toastr.css') }}"/>



    {!! ToastMagic::styles() !!}
</head>


<body>
    @include('host-view.steps.partials.host-nav')

    <div class="container pt-3">

       <div class="row">
            <div class="col-12 loading-parent">
                <div id="loading" class="d--none">
                    <div class="text-center">
                        <img width="200" alt=""
                            src="{{ getStorageImages(path: getWebConfig(name: 'loader_gif'), type: 'source', source: theme_asset(path: 'public/assets/front-end/img/loader.gif')) }}">
                    </div>
                </div>
            </div>
        </div>
        <h4 class="text-center">Add All Room Details Here</h4>
        <div class="steps-counter">
            <div class="steps-progress d-flex align-items-center justify-content-center">
                <div class="step done"><span>1</span></div>
                <div class="line done"></div>

                <div class="step"><span>2</span></div>
                <div class="line"></div>

                <div class="step "><span>3</span></div>
                <div class="line"></div>

                <div class="step"><span>4</span></div>
                <div class="line"></div>

                <div class="step"><span>5</span></div>
                <div class="line"></div>

                <div class="step"><span>6</span></div>
            </div>
        </div>

        <form id="roomForm"
            method="POST"
            action="{{ route('host.add.rooms.store') }}">
            @csrf

<input type="hidden" name="is_nonrefund" id="isNonRefundInput" value="1">
<input type="hidden" name="is_weekly" id="isWeeklyInput" value="0">

            <div class="room-step-wrapper mt-4 mb-5" data-flow="room-steps" style=" padding-bottom: 50px">
                <div class="room-step-card active">
                    <div class="row d-flex justify-content-center gap-4">
                        <div class="col-12 col-lg-6 d-flex flex-column justify-content-center gap-4">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <h3>Room Details</h3>
                                    <div class="mb-3">
                                        <label class="form-label small text-muted">What type of unit is this?</label>
                                        <select class="form-select" name="room_type_id" data-required="true">
                                            @foreach($roomTypes as $type)
                                            <option value="{{ $type->id }}"
                                                @selected(optional($room)->room_type_id == $type->id)>
                                                {{ $type->room_type }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small text-muted">How many rooms of this type do you
                                            have?</label>
                                        <input type="number" name="total_rooms" class="form-control" placeholder="" value="" data-required="true">
                                    </div>
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label small text-muted">What beds are available in this
                                            room?</label>
                                        @foreach($bedTypes as $bed)
                                        @php
                                        $pivotQuantity = optional($room?->beds->find($bed->id))->pivot->quantity ?? $bed->default_count ?? 0;
                                        @endphp
                                        <div class="bed-row">
                                            <div>
                                                <i class="bi bi-bed fs-4"></i>
                                                <div class="bed-title" data-bed="{{ $bed->bed_type }}">
                                                    {{ $bed->bed_type }} Bed
                                                </div>
                                                <small class="text-muted">{{ $bed->size }}</small>
                                            </div>
                                            <div class="bedcounter">
                                                <button type="button" class="btn minus">−</button>
                                                <span>{{ $pivotQuantity }}</span>
                                                <button type="button" class="btn plus">+</button>
                                                <input type="hidden" name="beds[{{ $bed->id }}]" value="{{ $pivotQuantity }}">
                                            </div>
                                        </div>
                                        @endforeach

                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small text-muted">How many guests can stay in this
                                            room?</label>
                                        <input type="number" name="max_guests" class="form-control" placeholder="1" value="1" data-required="true">
                                    </div>
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <label class="fw-semibold mb-1">How big is this room?</label>
                                    <div class="d-flex gap-2">
                                        <input type="number" name="room_size" class="form-control" placeholder="Room size – optional">
                                        <select class="select2-enable w-50" name="room_size_unit">
                                            <option>square meters</option>
                                            <option>square feet</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <label class="fw-semibold mb-2">Is smoking allowed in this room?</label>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="smoking_allowed" id="smokeNo" value="no" checked>
                                        <label class="form-check-label" for="smokeNo">No</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="smoking_allowed" id="smokeYes" value="yes">
                                        <label class="form-check-label" for="smokeYes">Yes</label>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="room-step-card">
                    <div class="row d-flex justify-content-center">
                        <div class="col-12 col-lg-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <h3>Bathroom Details</h3>
                                    <label class="fw-semibold mb-2">Is the bathroom private?</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" value="yes" name="is_bathroom" checked>
                                        <label class="form-check-label">Yes</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" value="no" name="is_bathroom">
                                        <label class="form-check-label">No, it's shared</label>
                                    </div>
                                    <hr>
                                    <div class="mb-3">
                                        <label class="form-label small text-muted">What bathroom items are available in
                                            this room?</label>
                                        @foreach($bathroomItems as $item)
                                        <div class="form-check mb-2 d-flex align-items-center gap-2">
                                            <input class="form-check-input"
                                                type="checkbox"
                                                name="bathroom_items[]"
                                                value="{{ $item->id }}"
                                                id="bathroom_item_{{ $item->id }}"
                                                @checked($room?->bathroomItems?->contains($item->id))>
                                            <label class="form-check-label" for="bathroom_item_{{ $item->id }}">
                                                {{ $item->name }}
                                            </label>
                                        </div>
                                        @endforeach

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="room-step-card">
                    <div class="row d-flex justify-content-center">
                        <div class="col-12 col-lg-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <h3>What can guests use in this room?</h3>
                                    <h6 class="fw-bold mt-3 mb-2">General amenities</h6>
                                    @foreach($generalAmenities as $amenity)
                                    <div class="form-check mb-2 d-flex align-items-center gap-2">
                                        <input class="form-check-input"
                                            type="checkbox"
                                            name="general_amenities[]"
                                            value="{{ $amenity->id }}"
                                            id="amenity_{{ $amenity->id }}"
                                            @checked($room?->generalAmenities?->contains($amenity->id)) data-required="true">
                                        <label class="form-check-label" for="amenity_{{ $amenity->id }}">
                                            {{ $amenity->name }}
                                        </label>
                                    </div>
                                    @endforeach

                                    <h6 class="fw-bold mt-4 mb-2">Outdoors and views</h6>

                                    @foreach($roomViews as $view)
                                    <div class="form-check mb-2 d-flex align-items-center gap-2">
                                        <input class="form-check-input"
                                            type="checkbox"
                                            name="room_views[]"
                                            value="{{ $view->id }}"
                                            id="view_{{ $view->id }}"
                                            @checked($room?->views?->contains($view->id))>

                                        <label class="form-check-label" for="view_{{ $view->id }}">
                                            {{ $view->name }}
                                        </label>
                                    </div>
                                    @endforeach



                                    <h6 class="fw-bold mt-4 mb-2">Food and drink</h6>

                                    @foreach($foodDrinks as $food)
                                    <div class="form-check mb-2 d-flex align-items-center gap-2">
                                        <input class="form-check-input"
                                            type="checkbox"
                                            name="food_drinks[]"
                                            value="{{ $food->id }}"
                                            id="food_{{ $food->id }}"
                                            @checked($room?->foodDrinks?->contains($food->id))>
                                        <label class="form-check-label" for="food_{{ $food->id }}">
                                            {{ $food->name }}
                                        </label>
                                    </div>
                                    @endforeach


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="room-step-card">
                    <div class="row d-flex justify-content-center">
                        <div class="col-12 col-lg-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <h3>What’s the name of this room?</h3>
                                    <p>This is the name that guests will see on your property page. Choose a name that
                                        most accurately describes this room.</p>
                                    <label class="form-label fw-semibold">Select a name for the room</label>
                                    <select class="form-select select2-enable" id="roomNameSelect" name="room_name" data-required="true">
                                        <option value="">-- Select Room Name --</option>
                                        {{-- JS will populate all generated names here --}}
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="room-step-card">
                    <div class="row d-flex justify-content-center">
                        <div class="col-12 col-lg-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <h3>Set the price per night for this room</h3>
                                    <p>How much do you want to charge per night?</p>
                                    <label class="form-label fw-semibold">Price guests pay</label>
                                    <div class="input-group">
                                        <div class="form-control currency-select" style="max-width: 80px;">
                                            <!-- {{ getCurrencyCode(type: 'web') }} -->ج.م EGP
                                        </div>


                                        <input type="number" class="form-control" id="priceInput" placeholder="0.00" min="0"
                                            step="0.01" data-required="true" name="base_price">
                                    </div>

                                    <small class="text-muted d-block mb-3">
                                        Including taxes, commission, and fees
                                    </small>

                                    <div id="priceBreakdown" class="d-none">

                                        <p class="mb-2">
                                            <strong>{{ getWebConfig(name: 'sales_commission') }}%</strong> {{ getWebConfig(name: 'company_name') }} commission
                                        </p>

                                        <ul class="list-unstyled mb-3">
                                            <li class="d-flex align-items-center gap-2">
                                                <span class="text-success"> <i class="bi bi-check"></i> </span>
                                                24/7 help in your language
                                            </li>
                                            <li class="d-flex align-items-center gap-2">
                                                <span class="text-success"> <i class="bi bi-check"></i> </span>
                                                Save time with automatically confirmed bookings
                                            </li>
                                            <li class="d-flex align-items-center gap-2">
                                                <span class="text-success"> <i class="bi bi-check"></i> </span>
                                                We promote your place on Google
                                            </li>
                                        </ul>

                                        <hr>

                                        <p class="fw-semibold mb-0">
                                            <span id="earningsText">EGP 0.00</span>
                                            <span class="text-muted fw-normal">
                                                Your earnings (including taxes)
                                            </span>
                                        </p>

                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="room-step-card">
                    <div class="row d-flex justify-content-center">
                        <div class="col-12 col-lg-6">
                            <div class="p-3">
                                <h4>Standard rate plan</h4>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="fw-semibold mb-0">
                                            Price per group size
                                        </h6>
                                        <button type="button" class="btn btn-outline-primary btn-sm rounded-3" id="editRateBtn">
                                            Edit
                                        </button>
                                    </div>
                                    <hr class="my-2">

                                    <div id="standardRateView">
                                        <div class="row text-muted small fw-semibold mb-2">
                                            <div class="col-6">Occupancy</div>
                                            <div class="col-6">Guests pay</div>
                                        </div>
                                        <div id="rateRows"></div>
                                    </div>

                                    <!-- Edit card (hidden by default) -->
                                    <div id="standardRateEdit" class="d-none">
                                        <div class="row text-muted small fw-semibold mb-2">
                                            <div class="col-4">Occupancy</div>
                                            <div class="col-4">Discount %</div>
                                            <div class="col-4">Price</div>
                                        </div>
                                        <div id="editRows"></div>
                                        <div class="d-flex justify-content-end">
                                            <button type="button" class="btn btn-primary btn-sm mt-2 px-3" id="saveDiscountsBtn">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="fw-semibold mb-1">
                                                Cancellation policy
                                            </h6>
                                            <p class="text-muted small mb-0">
                                                This policy is set at the property level – any changes made will apply to all rooms.
                                            </p>
                                        </div>
                                        <button type="button" class="btn btn-outline-primary btn-sm rounded-3" id="editCancelBtn">
                                            Edit
                                        </button>
                                    </div>

                                    <div id="cancelView">
                                        <ul class="list-unstyled mt-3" id="cancelPolicyList">
                                            <li class="d-flex mb-2">
                                                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                                <span>Guests can cancel their bookings for free before 6 pm on the day of arrival. The guests will be charged cost of the first night if they cancel after this.</span>
                                            </li>
                                        </ul>
                                    </div>

                                    <!-- Edit view (hidden by default) -->
                                    <div id="cancelEdit" class="d-none">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">When can the guests cancel their bookings for free?</label>
                                            <select class="form-select" id="cancelWindow" name="cancelWindow">
                                                <option value="Before 18:00 on the day of arrival">Before 18:00 on the day of arrival</option>
                                                <option value="Up to 1 day before the day of arrival">Up to 1 day before the day of arrival</option>
                                                <option value="Up to 2 days before the day of arrival">Up to 2 days before the day of arrival</option>
                                                <option value="Up to 3 days before the day of arrival">Up to 3 days before the day of arrival</option>
                                                <option value="Up to 4 days before the day of arrival">Up to 4 days before the day of arrival</option>
                                                <option value="Up to 7 days before the day of arrival">Up to 7 days before the day of arrival</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <p>How much are your guests charged if they cancel after the cancellation window (<span id="selectedWindowText"></span>)?</p>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="cancelCharge" id="chargeFirstNight" value="Cost of the first night" checked>
                                                <label class="form-check-label" for="chargeFirstNight">Cost of the first night</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="cancelCharge" id="chargeFullPrice" value="100% of the total price">
                                                <label class="form-check-label" for="chargeFullPrice">100% of the total price</label>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button" class="btn btn-sm px-3 btn-secondary" id="cancelEditBtn">Cancel</button>
                                            <button type="button" class="btn btn-primary btn-sm px-3" id="saveCancelBtn">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-3">
                                <h4>Non-refundable rate plan</h4>
                            </div>

                            <div class="card border-0 shadow-sm">
                                <div class="card-body">

                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="fw-semibold mb-1">Price and cancellation policy</h6>
                                        <button type="button" class="btn btn-outline-primary btn-sm rounded-3" id="nrEditBtn">
                                            Edit
                                        </button>
                                    </div>

                                    <!-- VIEW MODE -->
                                    <div id="nrView">
                                        <ul class="list-unstyled mt-3" id="nrPolicyList"></ul>

                                        <p class="small text-muted mt-2">
                                            In addition to the standard rate plan you've created for your property, you can add a non-refundable rate plan.
                                        </p>
                                    </div>

                                    <!-- EDIT MODE -->
                                    <div id="nrEdit" class="d-none">

                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="nrEnabled" checked>
                                            <label class="form-check-label">Enable Non-Refundable Rate</label>
                                        </div>

                                        <div id="nrInputs">
                                            <div class="mb-3">
                                                <label class="form-label">Discount (%)</label>
                                                <input type="number" class="form-control" id="nrDiscount" name="nonRefundDiscount" min="0" max="100" value="10">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Non-Refundable Price</label>
                                                <input type="text" class="form-control" id="nrFinalPrice" name="nonRefundPrice" readonly>
                                            </div>
                                        </div>

                                        <p class="small text-muted">
                                            Guests who select non-refundable rates usually look for lower prices.
                                            A discount of at least 10% improves visibility.
                                        </p>

                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button" class="btn btn-sm px-3 btn-secondary" id="nrCancelBtn">Cancel</button>
                                            <button type="button" class="btn btn-primary btn-sm px-3" id="nrSaveBtn">Save</button>
                                        </div>

                                    </div>

                                </div>
                            </div>

                            <div class="p-3">
                                <h4>Weekly rate plan</h4>
                            </div>

                            <div class="card border-0 shadow-sm">
                                <div class="card-body">

                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="fw-semibold mb-1">Price and cancellation policy</h6>
                                        <button type="button" class="btn btn-outline-primary btn-sm rounded-3" id="weeklyEditBtn">
                                            Edit
                                        </button>
                                    </div>

                                    <!-- VIEW MODE -->
                                    <div id="weeklyView">
                                        <ul class="list-unstyled mt-3" id="weeklyPolicyList"></ul>
                                    </div>

                                    <!-- EDIT MODE -->
                                    <div id="weeklyEdit" class="d-none">

                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="weeklyEnabled">
                                            <label class="form-check-label">Set up a weekly rate plan</label>
                                        </div>

                                        <div id="weeklyInputs" class="d-none">
                                            <div class="mb-3">
                                                <label class="form-label">Discount for stays of 7 nights or more (%)</label>
                                                <input type="number" class="form-control" id="weeklyDiscount" min="0" name="weeklyDiscount" max="100" value="15">
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button" class="btn btn-sm px-3 btn-secondary" id="weeklyCancelBtn">Cancel</button>
                                            <button type="button" class="btn btn-primary btn-sm px-3" id="weeklySaveBtn">Save</button>
                                        </div>

                                    </div>

                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
            <div class="step-action-bar">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-12 col-md-6">
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-secondary px-4 prev-btn">
                                    Previous
                                </button>
                                <button type="button" class="btn btn-primary px-4 next-btn">
                                    Save & Continue
                                </button>
                                 <button type="submit" class="btn btn-primary text-end d-none" id="submitRoom">
                                    Save Room
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/vendor/jquery/dist/jquery-2.2.4.min.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ theme_asset(path: "public/assets/back-end/js/toastr.js") }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/select2/js/select2.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/select2/js/select-custom.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/js/custom.js') }}"></script>

    {!! ToastMagic::scripts() !!}
    <script>
     $(document).ready(function() {
    let currentStep = 0;
    const steps = $('.room-step-card');
    const progressSteps = $('.steps-progress .step');
    const progressLines = $('.steps-progress .line');

    const prevBtn = $('.prev-btn');
    const nextBtn = $('.next-btn');
    const submitBtn = $('#submitRoom');

    function validateStep(step) {
        let isValid = true;

        $(steps[step]).find('[data-required="true"]').each(function() {
            const type = $(this).attr('type');
            if (type === 'checkbox' || type === 'radio') {
                const name = $(this).attr('name');
                if ($(`input[name="${name}"]:checked`).length === 0) {
                    isValid = false;
                    $(this).closest('.form-check').addClass('is-invalid');
                } else {
                    $(this).closest('.form-check').removeClass('is-invalid');
                }
            } else {
                if (!$(this).val() || $(this).val() === '') {
                    isValid = false;
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            }
        });

        return isValid;
    }

    function updateProgress() {
        progressSteps.removeClass('done');
        progressLines.removeClass('done');

        progressSteps.each(function(index) {
            if (index <= currentStep) $(this).addClass('done');
        });

        progressLines.each(function(index) {
            if (index < currentStep) $(this).addClass('done');
        });

        updateButtons(); 
    }

    function updateButtons() {
        // First step: hide Previous
        if (currentStep === 0) {
            prevBtn.hide();
        } else {
            prevBtn.show();
        }

        // Last step: hide Save & Continue, show Save Room
        if (currentStep === steps.length - 1) {
            nextBtn.hide();
            submitBtn.removeClass('d-none');
        } else {
            nextBtn.show();
            submitBtn.addClass('d-none');
        }
    }

    $('.next-btn').click(function() {
        if (validateStep(currentStep)) {
            $(steps[currentStep]).removeClass('active');
            currentStep++;
            if (currentStep >= steps.length) currentStep = steps.length - 1;
            $(steps[currentStep]).addClass('active');

            updateProgress();
        } else {
            toastr.error('Please fill all required fields!');
        }
    });

    $('.prev-btn').click(function() {
        $(steps[currentStep]).removeClass('active');
        currentStep--;
        if (currentStep < 0) currentStep = 0;
        $(steps[currentStep]).addClass('active');

        updateProgress();
    });

    // Initial update
    updateProgress();
});

    </script>
    <script>
        $(document).ready(function() {
            $('.bedcounter .plus').click(function() {
                let counter = $(this).siblings('span');
                let input = $(this).siblings('input[type="hidden"]');
                let val = parseInt(counter.text());
                counter.text(val + 1);
                input.val(val + 1);
            });

            $('.bedcounter .minus').click(function() {
                let counter = $(this).siblings('span');
                let input = $(this).siblings('input[type="hidden"]');
                let val = parseInt(counter.text());
                if (val > 0) {
                    counter.text(val - 1);
                    input.val(val - 1);
                }
            });
        });
    </script>
    <script>
        function generateRoomNames() {

            // Room type
            let roomType = $('select[name="room_type_id"] option:selected').text().trim();

            // Beds (ONLY name, NO quantity)
            let beds = [];
            $('.bedcounter').each(function() {
                let count = parseInt($(this).find('span').text());
                if (count > 0) {
                    let bedName = $(this).closest('.bed-row')
                        .find('.bed-title')
                        .data('bed');

                    if (bedName) beds.push(bedName);
                }
            });

            // Views (CHECKBOX based)
            let views = [];
            $('input[name="room_views[]"]:checked').each(function() {
                views.push($(this).next('label').text().trim());
            });

            // Fallbacks (so empty state me bhi kaam kare)
            if (beds.length === 0) beds.push('');
            if (views.length === 0) views.push('');

            let roomNames = [];

            beds.forEach(bed => {
                views.forEach(view => {

                    let parts = [];

                    if (roomType) parts.push(roomType);
                    if (bed) parts.push(bed + ' Bed');
                    if (view) parts.push('with ' + view);

                    roomNames.push(parts.join(' '));
                });
            });
            let select = $('#roomNameSelect');
            select.empty();
            select.append('<option value="">-- Select Room Name --</option>');

            [...new Set(roomNames)].forEach(name => {
                select.append(`<option value="${name}">${name}</option>`);
            });
        }
        $('select[name="room_type_id"]').on('change', generateRoomNames);
        $(document).on('change', 'input[name="room_views[]"]', generateRoomNames);
        $(document).on('click', '.bedcounter .plus, .bedcounter .minus', generateRoomNames);

        // On load (edit mode)
        $(document).ready(generateRoomNames);
    </script>

    <script>
        const priceInput = document.getElementById('priceInput');
        const breakdown = document.getElementById('priceBreakdown');
        const earningsText = document.getElementById('earningsText');

        const COMMISSION_RATE = 0.15; // 15%

        priceInput.addEventListener('input', function() {
            const price = parseFloat(this.value);

            if (!price || price <= 0) {
                breakdown.classList.add('d-none');
                return;
            }

            breakdown.classList.remove('d-none');

            const commission = price * COMMISSION_RATE;
            const earnings = price - commission;

            earningsText.textContent = `INR ${earnings.toFixed(2)}`;
        });
    </script>
    <script>
        $(document).ready(function() {
            const guestInput = $('input[placeholder="1"][data-required="true"]').last(); // Max guest input
            const priceInput = $('#priceInput');

            // Store saved rates here
            let savedRates = {};

            function renderViewRates() {
                const maxGuests = parseInt(guestInput.val()) || 1;
                const basePrice = parseFloat(priceInput.val()) || 0;
                const rateRows = $('#rateRows');
                rateRows.empty();

                for (let i = maxGuests; i >= 1; i--) {
                    // Use saved rate if exists
                    const price = savedRates[i] !== undefined ? savedRates[i] : basePrice;
                    rateRows.append(`
                <div class="row align-items-center py-2">
                    <div class="col-6 d-flex align-items-center gap-2">
                        <i class="bi bi-people"></i>
                        <span>× ${i}</span>
                    </div>
                    <div class="col-6">
                        INR ${price.toFixed(2)}
                    </div>
                </div>
            `);
                }
            }

            function renderEditRates() {
                const maxGuests = parseInt(guestInput.val()) || 1;
                const basePrice = parseFloat(priceInput.val()) || 0;
                const editRows = $('#editRows');
                editRows.empty();

                for (let i = maxGuests; i >= 1; i--) {
                    const savedDiscount = savedRates[i] !== undefined ? ((basePrice - savedRates[i]) / basePrice * 100) : 0;
                    editRows.append(`
                <div class="row align-items-center py-2">
                    <div class="col-4 d-flex align-items-center gap-2">
                        <i class="bi bi-people"></i>
                        <span>× ${i}</span>
                    </div>
                    <div class="col-4">
                        ${i < maxGuests ? `<input type="number" class="form-control discountInput" name="discounts[${i}]" data-guest="${i}" placeholder="%" value="${savedDiscount.toFixed(0)}">` : '<input type="number" class="form-control" value="0" readonly>'}
                    </div>
                    <div class="col-4 priceCell">
                        INR ${savedRates[i] !== undefined ? savedRates[i].toFixed(2) : basePrice.toFixed(2)}
                    </div>
                </div>
            `);
                }
            }

            function updateEditPrices() {
                const basePrice = parseFloat(priceInput.val()) || 0;
                $('.discountInput').each(function() {
                    const discount = parseFloat($(this).val()) || 0;
                    const price = basePrice * (1 - discount / 100);
                    const guest = $(this).data('guest');
                    savedRates[guest] = price; // update savedRates in real-time
                    $(this).closest('.row').find('.priceCell').text(`INR ${price.toFixed(2)}`);
                });
            }

            // Initial render
            renderViewRates();

            guestInput.on('input', renderViewRates);
            priceInput.on('input', renderViewRates);

            // Toggle edit mode
            $('#editRateBtn').click(function() {
                renderEditRates(); // Populate edit rows with saved data
                $('#standardRateView').addClass('d-none');
                $('#standardRateEdit').removeClass('d-none');
            });

            // Save button
            $('#saveDiscountsBtn').click(function() {
                // Ensure last typed discounts are saved
                updateEditPrices();

                $('#standardRateEdit').addClass('d-none');
                $('#standardRateView').removeClass('d-none');
                renderViewRates(); // Refresh view with saved data
            });

            // Real-time discount calculation
            $(document).on('input', '.discountInput', updateEditPrices);
        });
    </script>

    <script>
        $(document).ready(function() {
            // Store saved data
            let savedCancelData = {
                window: 'Before 18:00 on the day of arrival',
                charge: 'Cost of the first night'
            };

            function updateCancelMessage() {
                const windowText = $('#cancelWindow').val();
                const charge = $('input[name="cancelCharge"]:checked').val();
                $('#cancelPolicyList').html(`
            <li class="d-flex mb-2">
                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                <span>Guests can cancel their bookings for free ${windowText}. The guests will be charged ${charge} if they cancel after this.</span>
            </li>
        `);
                $('#selectedWindowText').text(windowText);
            }

            // Show edit view
            $('#editCancelBtn').click(function() {
                $('#cancelView').addClass('d-none');
                $('#cancelEdit').removeClass('d-none');

                // Populate edit fields with saved data
                $('#cancelWindow').val(savedCancelData.window);
                $(`input[name="cancelCharge"][value="${savedCancelData.charge}"]`).prop('checked', true);
                $('#selectedWindowText').text(savedCancelData.window);
            });

            // Save cancel policy
            $('#saveCancelBtn').click(function() {
                savedCancelData.window = $('#cancelWindow').val();
                savedCancelData.charge = $('input[name="cancelCharge"]:checked').val();

                updateCancelMessage();

                $('#cancelEdit').addClass('d-none');
                $('#cancelView').removeClass('d-none');
            });

            // Cancel edit without saving
            $('#cancelEditBtn').click(function() {
                $('#cancelEdit').addClass('d-none');
                $('#cancelView').removeClass('d-none');
            });

            // Update message dynamically when select changes
            $('#cancelWindow').change(function() {
                $('#selectedWindowText').text($(this).val());
            });
            $('input[name="cancelCharge"]').change(function() {
                $('#selectedWindowText').text($('#cancelWindow').val());
            });

            // Initial render
            updateCancelMessage();
        });
    </script>

    <script>
        $(document).ready(function() {

            /* ==========================
               NON-REFUNDABLE STATE
            ========================== */
            let nonRefundState = {
                enabled: true,
                discount: 10
            };

            /* ==========================
               HELPERS
            ========================== */
            function getRoomBasePrice() {
                return parseFloat($('#priceInput').val()) || 0;
            }

            function calculateNonRefundPrice() {
                const base = getRoomBasePrice();
                return base * (1 - nonRefundState.discount / 100);
            }

            function renderNonRefundView() {
                const base = getRoomBasePrice();
                const finalPrice = calculateNonRefundPrice();

                if (!nonRefundState.enabled || base <= 0) {
                    $('#nrPolicyList').html(`
                <li class="text-muted">Non-refundable rate is disabled.</li>
            `);
                    return;
                }

                $('#nrPolicyList').html(`
            <li class="d-flex mb-2">
                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                <span>
                    Guests will pay ${nonRefundState.discount}% less than the standard rate.
                    <strong>INR ${finalPrice.toFixed(2)}</strong>
                </span>
            </li>
            <li class="d-flex">
                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                <span>Guests can't cancel their bookings for free anytime.</span>
            </li>
        `);
            }

            function syncEditFields() {
                $('#nrEnabled').prop('checked', nonRefundState.enabled);
                $('#nrDiscount').val(nonRefundState.discount);
                $('#nrFinalPrice').val(calculateNonRefundPrice().toFixed(2));
            }

            /* ==========================
               EVENTS
            ========================== */

            // Open edit
            $('#nrEditBtn').on('click', function() {
                $('#nrView').addClass('d-none');
                $('#nrEdit').removeClass('d-none');
                syncEditFields();
            });

            // Cancel edit
            $('#nrCancelBtn').on('click', function() {
                $('#nrEdit').addClass('d-none');
                $('#nrView').removeClass('d-none');
            });

            // Enable / disable
            $('#nrEnabled').on('change', function() {
                nonRefundState.enabled = this.checked;
                $('#nrInputs').toggle(this.checked);
                    $('#isNonRefundInput').val(this.checked ? '1' : '0');

            });

            // Discount change
            $('#nrDiscount').on('input', function() {
                nonRefundState.discount = parseFloat(this.value) || 0;
                $('#nrFinalPrice').val(calculateNonRefundPrice().toFixed(2));
            });

            // Save
            $('#nrSaveBtn').on('click', function() {
                renderNonRefundView();
                $('#nrEdit').addClass('d-none');
                $('#nrView').removeClass('d-none');
            });

            // When room price changes → ONLY re-render (NO SIDE EFFECT)
            $('#priceInput').on('input', function() {
                renderNonRefundView();
                $('#nrFinalPrice').val(calculateNonRefundPrice().toFixed(2));
            });

            /* ==========================
               INIT
            ========================== */
            renderNonRefundView();
        });
    </script>
    <script>
        $(document).ready(function() {

            /* ==========================
               WEEKLY RATE STATE
            ========================== */
            let weeklyState = {
                enabled: false,
                discount: 15
            };

            /* ==========================
               HELPERS
            ========================== */

            function getCancellationText() {
                return $('#cancelPolicyList span').text() ||
                    'Guests can cancel their bookings for free before 18:00 on the day of arrival.';
            }

            function renderWeeklyView() {

                if (!weeklyState.enabled) {
                    $('#weeklyPolicyList').html(`
                <li class="text-muted">
                    Guests will not be able to book a weekly rate
                </li>
            `);
                    return;
                }

                $('#weeklyPolicyList').html(`
            <li class="d-flex mb-2">
                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                <span>
                    Guests will pay <strong>${weeklyState.discount}%</strong> less than the standard rate
                    when they book for at least 7 nights
                </span>
            </li>
            <li class="d-flex">
                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                <span>
                    ${getCancellationText()}
                    (based on the standard rate cancellation policy).
                </span>
            </li>
        `);
            }

            function syncWeeklyEdit() {
                $('#weeklyEnabled').prop('checked', weeklyState.enabled);
                $('#weeklyDiscount').val(weeklyState.discount);
                $('#weeklyInputs').toggle(weeklyState.enabled);
            }


            $('#weeklyEditBtn').on('click', function() {
                $('#weeklyView').addClass('d-none');
                $('#weeklyEdit').removeClass('d-none');
                syncWeeklyEdit();
            });

            $('#weeklyEnabled').on('change', function() {
                weeklyState.enabled = this.checked;
    $('#isWeeklyInput').val(this.checked ? '1' : '0');

                if (this.checked) {
                    $('#weeklyInputs').removeClass('d-none').slideDown();
                } else {
                    $('#weeklyInputs').slideUp();
                }
            });


            // Discount input (live state update)
            $('#weeklyDiscount').on('input', function() {
                weeklyState.discount = parseFloat(this.value) || 0;
            });

            // Save
            $('#weeklySaveBtn').on('click', function() {
                renderWeeklyView();
                $('#weeklyEdit').addClass('d-none');
                $('#weeklyView').removeClass('d-none');
            });

            // Cancel
            $('#weeklyCancelBtn').on('click', function() {
                $('#weeklyEdit').addClass('d-none');
                $('#weeklyView').removeClass('d-none');
            });

            /* ==========================
               INIT
            ========================== */
            renderWeeklyView();
        });
    </script>
<script>
    $('#roomForm').on('submit', function (e) {
    e.preventDefault();

    let form = $(this);
    let url = form.attr('action');
    let formData = new FormData(this);

    $('#loading').removeClass('d--none');

    $.ajax({
        url: url,
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,

        success: function (res) {
            $('#loading').addClass('d--none');

            if (res.status) {
                toastr.success(res.message);

                if (res.redirect) {
                    window.location.href = res.redirect;
                }
            }
        },

        error: function (xhr) {
            $('#loading').addClass('d--none');

            if (xhr.status === 422) {
                $.each(xhr.responseJSON.errors, function (key, value) {
                    toastr.error(value[0]);
                });
            }
                        else if (xhr.responseJSON && xhr.responseJSON.message) {
                toastr.error(xhr.responseJSON.message);

                if (xhr.responseJSON.redirect) {
                    setTimeout(() => {
                        window.location.href = xhr.responseJSON.redirect;
                    }, 1500);
                }
            }
            else {
                toastr.error('Something went wrong. Please try again.');
            }
        }
    });
});

</script>
</body>

</html>