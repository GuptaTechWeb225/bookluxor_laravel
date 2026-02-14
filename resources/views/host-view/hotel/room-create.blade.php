@extends('layouts.vendor.app')

@section('content')
<div class="content container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h1 mb-0">Add New Room</h2>
            <a href="{{ route('host.hotel.rooms.index') }}" class="btn btn-outline-primary">
                <i class="fi fi-rr-arrow-left"></i> Back to Rooms
            </a>
        </div>

        <form id="roomCreateForm" action="{{ route('host.hotel.rooms.store') }}" method="POST">
            @csrf

            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Room Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <!-- Room Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Room Name <span class="text-danger">*</span></label>
                            <input type="text" name="room_name" class="form-control @error('room_name') is-invalid @enderror"
                                   value="{{ old('room_name') }}" required>
                            @error('room_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Room Type -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Room Type <span class="text-danger">*</span></label>
                            <select name="room_type_id" class="form-control @error('room_type_id') is-invalid @enderror" required>
                                <option value="">Select Room Type</option>
                                @foreach($roomTypes as $type)
                                    <option value="{{ $type->id }}" {{ old('room_type_id') == $type->id ? 'selected' : '' }}>
                                        {{ $type->room_type }}
                                    </option>
                                @endforeach
                            </select>
                            @error('room_type_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Total Rooms -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Total Number of Rooms <span class="text-danger">*</span></label>
                            <input type="number" name="total_rooms" class="form-control @error('total_rooms') is-invalid @enderror"
                                   value="{{ old('total_rooms', 1) }}" min="1" required>
                            @error('total_rooms')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Max Guests -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Maximum Guests <span class="text-danger">*</span></label>
                            <input type="number" name="max_guests" class="form-control @error('max_guests') is-invalid @enderror"
                                   value="{{ old('max_guests', 1) }}" min="1" required>
                            @error('max_guests')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Room Size -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Room Size <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="room_size" class="form-control @error('room_size') is-invalid @enderror"
                                       value="{{ old('room_size') }}" step="0.01" required>
                                <select name="room_size_unit" class="form-control @error('room_size_unit') is-invalid @enderror" required>
                                    <option value="sqft" {{ old('room_size_unit') == 'sqft' ? 'selected' : '' }}>sqft</option>
                                    <option value="sqm" {{ old('room_size_unit') == 'sqm' ? 'selected' : '' }}>sqm</option>
                                </select>
                            </div>
                            @error('room_size') <div class="text-danger small">{{ $message }}</div> @enderror
                            @error('room_size_unit') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <!-- Smoking Allowed -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Smoking Allowed?</label>
                            <select name="smoking_allowed" class="form-control">
                                <option value="no" {{ old('smoking_allowed', 'no') == 'no' ? 'selected' : '' }}>No</option>
                                <option value="yes" {{ old('smoking_allowed') == 'yes' ? 'selected' : '' }}>Yes</option>
                            </select>
                        </div>

                        <!-- Base Price -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Base Price <span class="text-danger">*</span></label>
                            <input type="number" name="base_price" class="form-control @error('base_price') is-invalid @enderror"
                                   value="{{ old('base_price') }}" step="0.01" required>
                            @error('base_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Beds Configuration -->
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Beds Configuration</h5>
                </div>
                <div class="card-body">
                    @foreach($bedTypes as $bed)
                        <div class="row align-items-center mb-3">
                            <div class="col-md-9">
                                <strong>{{ $bed->bed_type }} Bed</strong> 
                                <small class="text-muted">({{ $bed->size }})</small>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group quantity-group" data-min="0">
                                    <button type="button" class="btn btn-outline-secondary qty-minus">−</button>
                                    <input type="number"
                                           name="beds[{{ $bed->id }}]"
                                           class="form-control text-center qty-input"
                                           value="{{ old("beds.{$bed->id}", 0) }}"
                                           min="0">
                                    <button type="button" class="btn btn-outline-secondary qty-plus">+</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Amenities Section -->
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Amenities & Features</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-3">
                            <h6>Bathroom Items</h6>
                            @foreach($bathroomItems as $item)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="bathroom_items[]"
                                           value="{{ $item->id }}" id="bath_{{ $item->id }}"
                                           {{ in_array($item->id, old('bathroom_items', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="bath_{{ $item->id }}">{{ $item->name }}</label>
                                </div>
                            @endforeach
                        </div>

                        <div class="col-md-3">
                            <h6>General Amenities</h6>
                            @foreach($generalAmenities as $am)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="general_amenities[]"
                                           value="{{ $am->id }}" id="gen_{{ $am->id }}"
                                           {{ in_array($am->id, old('general_amenities', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="gen_{{ $am->id }}">{{ $am->name }}</label>
                                </div>
                            @endforeach
                        </div>

                        <div class="col-md-3">
                            <h6>Food & Drinks</h6>
                            @foreach($foodDrinks as $fd)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="food_drinks[]"
                                           value="{{ $fd->id }}" id="fd_{{ $fd->id }}"
                                           {{ in_array($fd->id, old('food_drinks', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="fd_{{ $fd->id }}">{{ $fd->name }}</label>
                                </div>
                            @endforeach
                        </div>

                        <div class="col-md-3">
                            <h6>Views</h6>
                            @foreach($roomViews as $view)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="room_views[]"
                                           value="{{ $view->id }}" id="view_{{ $view->id }}"
                                           {{ in_array($view->id, old('room_views', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="view_{{ $view->id }}">{{ $view->name }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pricing & Policies (same as edit page) -->
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Pricing & Policies</h5>
                </div>
                <div class="card-body">
                    <div class="p-3">
                        <h4>Standard rate plan</h4>
                    </div>
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-semibold mb-0">Price per group size</h6>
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

                    <!-- Cancellation Policy -->
                    <div class="card border-0 shadow-sm mt-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="fw-semibold mb-1">Cancellation policy</h6>
                                    <p class="text-muted small mb-0">
                                        This policy applies to this room.
                                    </p>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-3" id="editCancelBtn">
                                    Edit
                                </button>
                            </div>

                            <div id="cancelView">
                                <ul class="list-unstyled mt-3" id="cancelPolicyList"></ul>
                            </div>

                            <div id="cancelEdit" class="d-none">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">When can guests cancel for free?</label>
                                    <select class="form-control" id="cancelWindow" name="cancelWindow">
                                        <option value="Before 18:00 on the day of arrival">Before 18:00 on the day of arrival</option>
                                        <option value="Up to 1 day before the day of arrival">Up to 1 day before the day of arrival</option>
                                        <option value="Up to 2 days before the day of arrival">Up to 2 days before the day of arrival</option>
                                        <option value="Up to 3 days before the day of arrival">Up to 3 days before the day of arrival</option>
                                        <option value="Up to 4 days before the day of arrival">Up to 4 days before the day of arrival</option>
                                        <option value="Up to 7 days before the day of arrival">Up to 7 days before the day of arrival</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <p>Charge if canceled after window (<span id="selectedWindowText"></span>):</p>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="cancelCharge" id="chargeFirstNight" value="Cost of the first night">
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

                    <!-- Non-Refundable Rate -->
                    <div class="p-3 mt-3">
                        <h4>Non-refundable rate plan</h4>
                    </div>
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="fw-semibold mb-1">Price and cancellation policy</h6>
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-3" id="nrEditBtn">Edit</button>
                            </div>

                            <div id="nrView">
                                <ul class="list-unstyled mt-3" id="nrPolicyList"></ul>
                                <p class="small text-muted mt-2">
                                    Non-refundable rate offers lower price but no free cancellation.
                                </p>
                            </div>

                            <div id="nrEdit" class="d-none">
                                <div class="form-check form-switch mb-3">
                                    <input type="hidden" name="is_nonrefund" value="0">
                                    <input class="form-check-input" type="checkbox" id="nrEnabled" name="is_nonrefund" value="1">
                                    <label class="form-check-label">Enable Non-Refundable Rate</label>
                                </div>

                                <div id="nrInputs">
                                    <div class="mb-3">
                                        <label class="form-label">Discount (%)</label>
                                        <input type="number" class="form-control" id="nrDiscount" name="nonRefundDiscount" min="0" max="100">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Non-Refundable Price</label>
                                        <input type="text" class="form-control" id="nrFinalPrice" name="nonRefundPrice" readonly>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-sm px-3 btn-secondary" id="nrCancelBtn">Cancel</button>
                                    <button type="button" class="btn btn-primary btn-sm px-3" id="nrSaveBtn">Save</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Weekly Rate -->
                    <div class="p-3 mt-3">
                        <h4>Weekly rate plan</h4>
                    </div>
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="fw-semibold mb-1">Price and cancellation policy</h6>
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-3" id="weeklyEditBtn">Edit</button>
                            </div>

                            <div id="weeklyView">
                                <ul class="list-unstyled mt-3" id="weeklyPolicyList"></ul>
                            </div>

                            <div id="weeklyEdit" class="d-none">
                                <div class="form-check form-switch mb-3">
                                    <input type="hidden" name="is_weekly" value="0">
                                    <input class="form-check-input" type="checkbox" id="weeklyEnabled" name="is_weekly" value="1">
                                    <label class="form-check-label">Enable Weekly Discount (7+ nights)</label>
                                </div>

                                <div id="weeklyInputs" class="d-none">
                                    <div class="mb-3">
                                        <label class="form-label">Discount (%)</label>
                                        <input type="number" class="form-control" id="weeklyDiscount" name="weeklyDiscount" min="0" max="100">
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

        <!-- Submit -->
        <div class="d-flex justify-content-end mt-4">
            <button type="button" id="saveRoomBtn" class="btn btn-primary btn-lg px-5">
                <i class="fi fi-rr-disk"></i> Save Room
            </button>
        </div>
    </form>
</div>
@endsection

@push('script_2')
    <!-- Same JS as edit page – copy-paste kar do -->
    <script>
        $(document).ready(function() {
            const guestInput = $('input[name="max_guests"]');
            const priceInput = $('input[name="base_price"]');

            let savedRates = @json(old('discounts', [])); // create mein empty

            // === VIEW RATES ===
            function renderViewRates() {
                const maxGuests = parseInt(guestInput.val()) || 1;
                const basePrice = parseFloat(priceInput.val()) || 0;
                const rateRows = $('#rateRows');
                rateRows.empty();

                for (let i = maxGuests; i >= 1; i--) {
                    let discount = savedRates[i] !== undefined ? parseFloat(savedRates[i]) : 0;
                    if (isNaN(discount)) discount = 0;

                    const price = basePrice * (1 - discount / 100);

                    rateRows.append(`
                        <div class="row align-items-center py-2">
                            <div class="col-6 d-flex align-items-center gap-2">
                                <i class="bi bi-people"></i>
                                <span>× ${i}</span>
                            </div>
                            <div class="col-6">
                                ${price.toFixed(2)}
                            </div>
                        </div>
                    `);
                }
            }

            // === EDIT RATES ===
            function renderEditRates() {
                const maxGuests = parseInt(guestInput.val()) || 1;
                const basePrice = parseFloat(priceInput.val()) || 0;
                const editRows = $('#editRows');
                editRows.empty();

                for (let i = maxGuests; i >= 1; i--) {
                    let discount = savedRates[i] !== undefined ? parseFloat(savedRates[i]) : 0;
                    if (isNaN(discount)) discount = 0;

                    const discountInput = i < maxGuests
                        ? `<input type="number" class="form-control discountInput" name="discounts[${i}]" data-guest="${i}" placeholder="%" value="${discount.toFixed(0)}">`
                        : `<input type="number" class="form-control" value="0" readonly>`;

                    const price = i < maxGuests 
                        ? basePrice * (1 - discount / 100) 
                        : basePrice;

                    editRows.append(`
                        <div class="row align-items-center py-2">
                            <div class="col-4 d-flex align-items-center gap-2">
                                <i class="bi bi-people"></i>
                                <span>× ${i}</span>
                            </div>
                            <div class="col-4">
                                ${discountInput}
                            </div>
                            <div class="col-4 priceCell">
                                ${price.toFixed(2)}
                            </div>
                        </div>
                    `);
                }
            }

            function updateEditPrices() {
                const basePrice = parseFloat(priceInput.val()) || 0;
                $('.discountInput').each(function() {
                    const discount = parseFloat($(this).val()) || 0;
                    const guest = $(this).data('guest');
                    savedRates[guest] = discount;
                    const price = basePrice * (1 - discount / 100);
                    $(this).closest('.row').find('.priceCell').text(`${price.toFixed(2)}`);
                });
            }

            renderViewRates();

            $('#editRateBtn').click(function() {
                renderEditRates();
                $('#standardRateView').addClass('d-none');
                $('#standardRateEdit').removeClass('d-none');
            });

            $('#saveDiscountsBtn').click(function() {
                updateEditPrices();
                $('#standardRateEdit').addClass('d-none');
                $('#standardRateView').removeClass('d-none');
                renderViewRates();
            });

            $(document).on('input', '.discountInput', updateEditPrices);
            guestInput.on('input', renderViewRates);
            priceInput.on('input', renderViewRates);

            // Cancellation Policy (same as edit)
            let savedCancelData = {
                window: "{{ old('cancelWindow', 'Before 18:00 on the day of arrival') }}",
                charge: "{{ old('cancelCharge', 'Cost of the first night') }}"
            };

            function updateCancelMessage() {
                const windowText = $('#cancelWindow').val() || savedCancelData.window;
                const charge = $('input[name="cancelCharge"]:checked').val() || savedCancelData.charge;

                $('#cancelPolicyList').html(`
                    <li class="d-flex mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                        <span>Guests can cancel for free ${windowText}. Charged ${charge} if canceled after.</span>
                    </li>
                `);
                $('#selectedWindowText').text(windowText);
            }

            $('#editCancelBtn').click(function() {
                $('#cancelView').addClass('d-none');
                $('#cancelEdit').removeClass('d-none');
                $('#cancelWindow').val(savedCancelData.window);
                $(`input[name="cancelCharge"][value="${savedCancelData.charge}"]`).prop('checked', true);
                $('#selectedWindowText').text(savedCancelData.window);
            });

            $('#saveCancelBtn').click(function() {
                savedCancelData.window = $('#cancelWindow').val();
                savedCancelData.charge = $('input[name="cancelCharge"]:checked').val();
                updateCancelMessage();
                $('#cancelEdit').addClass('d-none');
                $('#cancelView').removeClass('d-none');
            });

            $('#cancelEditBtn').click(function() {
                $('#cancelEdit').addClass('d-none');
                $('#cancelView').removeClass('d-none');
            });

            $('#cancelWindow').change(updateCancelMessage);
            $('input[name="cancelCharge"]').change(updateCancelMessage);

            updateCancelMessage();

            // Non-Refundable
            let nonRefundState = {
                enabled: {{ old('is_nonrefund', false) ? 'true' : 'false' }},
                discount: {{ old('nonRefundDiscount', 10) }}
            };

            function getRoomBasePrice() {
                return parseFloat(priceInput.val()) || 0;
            }

            function calculateNonRefundPrice() {
                return getRoomBasePrice() * (1 - nonRefundState.discount / 100);
            }

            function renderNonRefundView() {
                const base = getRoomBasePrice();
                const final = calculateNonRefundPrice();

                if (!nonRefundState.enabled || base <= 0) {
                    $('#nrPolicyList').html('<li class="text-muted">Non-refundable rate is disabled.</li>');
                    return;
                }

                $('#nrPolicyList').html(`
                    <li class="d-flex mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                        <span>Guests pay ${nonRefundState.discount}% less → <strong>₹${final.toFixed(2)}</strong></span>
                    </li>
                    <li class="d-flex">
                        <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                        <span>No free cancellation.</span>
                    </li>
                `);
            }

            $('#nrEditBtn').on('click', function() {
                $('#nrView').addClass('d-none');
                $('#nrEdit').removeClass('d-none');
                $('#nrEnabled').prop('checked', nonRefundState.enabled);
                $('#nrDiscount').val(nonRefundState.discount);
                $('#nrFinalPrice').val(calculateNonRefundPrice().toFixed(2));
                $('#nrInputs').toggle(nonRefundState.enabled);
            });

            $('#nrCancelBtn').on('click', function() {
                $('#nrEdit').addClass('d-none');
                $('#nrView').removeClass('d-none');
            });

            $('#nrEnabled').on('change', function() {
                nonRefundState.enabled = this.checked;
                $('#nrInputs').toggle(this.checked);
            });

            $('#nrDiscount').on('input', function() {
                nonRefundState.discount = parseFloat(this.value) || 0;
                $('#nrFinalPrice').val(calculateNonRefundPrice().toFixed(2));
            });

            $('#nrSaveBtn').on('click', function() {
                renderNonRefundView();
                $('#nrEdit').addClass('d-none');
                $('#nrView').removeClass('d-none');
            });

            priceInput.on('input', renderNonRefundView);
            renderNonRefundView();

            // Weekly Rate
            let weeklyState = {
                enabled: {{ old('is_weekly', false) ? 'true' : 'false' }},
                discount: {{ old('weeklyDiscount', 15) }}
            };

            function renderWeeklyView() {
                if (!weeklyState.enabled) {
                    $('#weeklyPolicyList').html('<li class="text-muted">Weekly rate is not enabled.</li>');
                    return;
                }

                $('#weeklyPolicyList').html(`
                    <li class="d-flex mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                        <span>${weeklyState.discount}% discount for 7+ nights</span>
                    </li>
                    <li class="d-flex">
                        <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                        <span>Same cancellation policy as standard rate.</span>
                    </li>
                `);
            }

            $('#weeklyEditBtn').on('click', function () {
                $('#weeklyView').addClass('d-none');
                $('#weeklyEdit').removeClass('d-none');
                $('#weeklyEnabled').prop('checked', weeklyState.enabled);
                $('#weeklyDiscount').val(weeklyState.discount);
                $('#weeklyInputs').toggle(weeklyState.enabled);
            });

            $('#weeklyCancelBtn').on('click', function() {
                $('#weeklyEdit').addClass('d-none');
                $('#weeklyView').removeClass('d-none');
            });

             $('#weeklyEnabled').on('change', function () {
    weeklyState.enabled = this.checked;

    if (this.checked) {
        $('#weeklyInputs').removeClass('d-none');
    } else {
        $('#weeklyInputs').addClass('d-none');
    }
});

            $('#weeklyDiscount').on('input', function() {
                weeklyState.discount = parseFloat(this.value) || 0;
            });

            $('#weeklySaveBtn').on('click', function() {
                renderWeeklyView();
                $('#weeklyEdit').addClass('d-none');
                $('#weeklyView').removeClass('d-none');
            });

            renderWeeklyView();

            // Quantity +/- buttons
            $(document).on('click', '.qty-plus', function () {
                const input = $(this).siblings('.qty-input');
                let value = parseInt(input.val()) || 0;
                input.val(value + 1).trigger('change');
            });

            $(document).on('click', '.qty-minus', function () {
                const input = $(this).siblings('.qty-input');
                const min = parseInt(input.attr('min')) || 0;
                let value = parseInt(input.val()) || 0;
                if (value > min) {
                    input.val(value - 1).trigger('change');
                }
            });

            // === AJAX SAVE ===
            $('#saveRoomBtn').on('click', function(e) {
                e.preventDefault();

                let form = $('#roomCreateForm');
                let url = form.attr('action');
                let formData = new FormData(form[0]);

                $('#loading').removeClass('d--none');

                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(res) {
                        $('#loading').addClass('d--none');

                        if (res.status === true) {
                            toastMagic.success(res.message || 'Room added successfully!');

                            if (res.redirect) {
                                setTimeout(() => {
                                    window.location.href = res.redirect;
                                }, 1500);
                            }
                        } else {
                            toastMagic.error(res.message || 'Something went wrong.');
                        }
                    },
                    error: function(xhr) {
                        $('#loading').addClass('d--none');

                        if (xhr.status === 422) {
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                toastMagic.error(value[0]);
                            });
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            toastMagic.error(xhr.responseJSON.message);
                        } else {
                            toastMagic.error('Something went wrong. Please try again.');
                        }

                        console.log(xhr.responseText);
                    }
                });
            });
        });
    </script>
@endpush