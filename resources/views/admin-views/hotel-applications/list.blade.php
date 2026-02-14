@extends('layouts.admin.app')

@section('title', translate('Hotel Applications'))

@section('content')
<div class="content container-fluid">

    <div class="mb-4">
        <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
            <img width="24" src="{{ dynamicAsset('public/assets/back-end/img/hotel.png') }}" alt="">
            {{ translate('Pending Hotel Applications') }}
            <span class="badge badge-soft-dark radius-50">{{ $hotels->total() }}</span>
        </h2>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.applications.hotel-list') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-3">
                        <label class="form-label">{{ translate('Hotel Name') }}</label>
                        <input type="text" name="hotel_name" class="form-control"
                            value="{{ request('hotel_name') }}" placeholder="{{ translate('Search hotel name') }}">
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
                        <label class="form-label">{{ translate('Registration Date From') }}</label>
                        <input type="date" name="from_date" class="form-control"
                            value="{{ request('from_date') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">{{ translate('To') }}</label>
                        <input type="date" name="to_date" class="form-control"
                            value="{{ request('to_date') }}">
                    </div>

                    <div class="col-12  text-end">
                        <a href="{{ route('admin.applications.hotel-list') }}" class="btn btn-secondary me-3">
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

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-borderless table-thead-bordered table-nowrap">
                    <thead class="thead-light">
                        <tr>
                            <th>SL</th>
                            <th>{{ translate('Hotel Name') }}</th>
                            <th>{{ translate('Owner') }}</th>
                            <th>{{ translate('property_Type') }}</th>
                            <th>{{ translate('City') }}</th>
                            <th>{{ translate('Registration Date') }}</th>
                            <th class="text-center">{{ translate('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hotels as $key => $hotel)
                        <tr data-hotel-id="{{ $hotel->id }}">
                            <td>{{ $hotels->firstItem() + $key }}</td>
                            <td>
                                <strong>{{ $hotel->name }}</strong>
                                <!-- <br> -->
                                <!-- <small class="text-muted">{{ $hotel->address }}</small> -->
                            </td>
                            <td>
                                {{ $hotel->host->f_name }} {{ $hotel->host->l_name ?? '' }}
                                <br>
                                <small>{{ $hotel->host->email }}</small>
                            </td>
                            <td>{{ $hotel->propertyType?->name ?? '-' }}</td>
                            <td>{{ $hotel->city }}</td>
                            <td>{{ $hotel->created_at->format('d M Y') }}</td>
                            <td class="text-center">


                                <div class="dropdown">
                                    <button class="btn btn-sm" data-bs-toggle="dropdown">
                                        <i class="fi fi-rr-menu-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item"
                                                href="{{ route('admin.applications.hotel-view', $hotel->id) }}">View</a></li>
                                        <li><button class="dropdown-item text-success approve-btn" data-id="{{ $hotel->id }}"
                                                title="Approve">Approve</button></li>
                                        <li><button class="dropdown-item text-danger  reject-btn" data-id="{{ $hotel->id }}"
                                                title="Reject">Reject</button></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                     
                        @endforeach
                    </tbody>
                </table>
            </div>

             <div class="table-responsive mt-4">
                    <div class="px-4 d-flex justify-content-lg-end">
                        {!! $hotels->links() !!}
                    </div>
                </div>
                @if(count($hotels)==0)
                    @include('layouts.admin.partials._empty-state',['text'=>'no_application_found'],['image'=>'default'])
                @endif
        </div>
    </div>

</div>
@endsection

@push('script')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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