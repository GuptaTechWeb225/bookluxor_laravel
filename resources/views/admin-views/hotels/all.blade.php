@extends('layouts.admin.app')

@section('title', translate('All Hotels'))

@section('content')
<div class="content container-fluid">

    <div class="mb-4">
        <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
            <img width="24" src="{{ dynamicAsset('public/assets/back-end/img/hotel.png') }}" alt="">
            {{ translate('All Hotels') }}
            <span class="badge badge-soft-dark radius-50">{{ $hotels->total() }}</span>
        </h2>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.applications.hotels.all') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-3">
                        <label class="form-label">{{ translate('Hotel Name') }}</label>
                        <input type="text" name="hotel_name" class="form-control"
                            value="{{ request('hotel_name') }}" placeholder="{{ translate('Search by name') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">{{ translate('Property Type') }}</label>
                        <select name="property_type_id" class="form-select">
                            <option value="">{{ translate('All Types') }}</option>
                            @foreach($propertyTypes as $id => $name)
                            <option value="{{ $id }}" {{ request('property_type_id') == $id ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">{{ translate('Status') }}</label>
                        <select name="status" class="form-select">
                            <option value="">{{ translate('All') }}</option>
                            <option value="pending" {{ request('status') == 'pending'   ? 'selected' : '' }}>{{ translate('Pending') }}</option>
                            <option value="approved" {{ request('status') == 'approved'  ? 'selected' : '' }}>{{ translate('Approved') }}</option>
                            <option value="rejected" {{ request('status') == 'rejected'  ? 'selected' : '' }}>{{ translate('Rejected') }}</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">{{ translate('Registration From') }}</label>
                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">{{ translate('To') }}</label>
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                    </div>

                    <div class="col-12 text-end">
                        <a href="{{ route('admin.applications.hotels.all') }}" class="btn btn-secondary me-2">
                            {{ translate('Reset') }}
                        </a>
                        <button type="submit" class="btn btn-primary">
                            {{ translate('Filter') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-borderless table-thead-bordered table-nowrap">
                    <thead class="thead-light">
                        <tr>
                            <th>SL</th>
                            <th>{{ translate('Hotel Name') }}</th>
                            <th>{{ translate('Owner') }}</th>
                            <th>{{ translate('Type') }}</th>
                            <th>{{ translate('City') }}</th>
                            <th>{{ translate('Registration Date') }}</th>
                            <th>{{ translate('Application Status') }}</th>
                            <th class="text-center">{{ translate('Active/Inactive') }}</th>
                            <th class="text-center">{{ translate('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($hotels as $key => $hotel)
                        <tr data-hotel-id="{{ $hotel->id }}">
                            <td>{{ $hotels->firstItem() + $key }}</td>
                            <td>
                                <strong>{{ $hotel->name }}</strong>
                                <br>
                                <small class="text-muted">{{ Str::limit($hotel->address, 40) }}</small>
                            </td>
                            <td>
                                {{ $hotel->host->f_name }} {{ $hotel->host->l_name ?? '' }}
                                <br>
                                <small>{{ $hotel->host->email }}</small>
                            </td>
                            <td>{{ $hotel->propertyType?->name ?? '-' }}</td>
                            <td>{{ $hotel->city }}</td>
                            <td>{{ $hotel->created_at->format('d M Y') }}</td>
                            <td>
                                <span class="badge bg-{{ 
                                    $hotel->status == 'approved' ? 'success' : 
                                    ($hotel->status == 'pending' ? 'warning' : 'danger') 
                                }}">
                                    {{ ucfirst($hotel->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <form action="{{route('admin.applications.hotels.toggle-active')}}" method="post"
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
                                            data-on-title="{{translate('want_to_activate').' '.$hotel['name'] ?? ''}}"
                                            data-off-title="{{translate('want_to_deactivate').' '.$hotel['name'] ?? ' '}}"
                                            data-on-message="<p>{{translate('if_enabled_this_Hotel will be visible and bookable.')}}</p>"
                                            data-off-message="<p>{{translate('if_disabled_this_Hotel will be hidden from users.')}}</p>"
                                            data-on-button-text="{{ translate('turn_on') }}"
                                            data-off-button-text="{{ translate('turn_off') }}">
                                        <span class="switcher_control"></span>
                                    </label>
                                </form>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.applications.hotel-view', $hotel->id) }}"
                                    class="btn btn-outline-info icon-btn" title="View Details">
                                        <i class="fi fi-rr-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                {{ translate('No hotels found') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $hotels->links() }}
            </div>
        </div>
    </div>

</div>
@endsection

@push('script')

<script src="{{ theme_asset(path: "public/assets/back-end/js/toastr.js") }}"></script>
<script>
    $(document).ready(function() {

        $('.switcher_input').on('change', function(e) {
            e.preventDefault();

            const checkbox = $(this);
            const form = checkbox.closest('.toggle-active-form');
            const id = form.data('id');
            const isChecked = checkbox.is(':checked');

            // SweetAlert confirmation
            Swal.fire({
                title: isChecked ?
                    '{{ translate("Activate Hotel?") }}' :
                    '{{ translate("Deactivate Hotel?") }}',
                text: isChecked ?
                    '{{ translate("Hotel will be visible and bookable.") }}' :
                    '{{ translate("Hotel will be hidden from users.") }}',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: isChecked ? '#28a745' : '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: isChecked ? '{{ translate("Yes, Activate") }}' : '{{ translate("Yes, Deactivate") }}',
                cancelButtonText: '{{ translate("Cancel") }}'
            }).then((result) => {
                if (!result.isConfirmed) {
                    // Revert checkbox if cancelled
                    checkbox.prop('checked', !isChecked);
                    return;
                }

                $.ajax({
                    url: '{{ route("admin.applications.hotels.toggle-active", "") }}/' + id,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        is_active: isChecked ? 1 : 0
                    },
                    success: function(res) {
                        if (res.success) {
                            toastr.success(res.message);
                            // Optional: update UI if needed (badge color etc.)
                        } else {
                            toastr.error('{{ translate("Failed to update status") }}');
                            checkbox.prop('checked', !isChecked);
                        }
                    },
                    error: function() {
                        toastr.error('{{ translate("Something went wrong!") }}');
                        checkbox.prop('checked', !isChecked);
                    }
                });
            });
        });

    });
</script>
@endpush