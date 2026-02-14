@extends('layouts.admin.app')

@section('title', translate('Tour Applications'))

@section('content')
<div class="content container-fluid">

    <div class="mb-4">
        <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
            <img width="24" src="{{ dynamicAsset('public/assets/back-end/img/tour.png') }}" alt="">
            {{ translate('Pending Tour Applications') }}
            <span class="badge badge-soft-dark radius-50">{{ $tours->total() }}</span>
        </h2>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.applications.tour-list') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">{{ translate('Tour Name') }}</label>
                        <input type="text" name="tour_name" class="form-control"
                               value="{{ request('tour_name') }}" placeholder="{{ translate('Search tour name') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">{{ translate('Tour Type') }}</label>
                        <select name="tour_type_id" class="form-select">
                            <option value="">{{ translate('All Types') }}</option>
                            @foreach($tourTypes as $id => $name)
                                <option value="{{ $id }}" {{ request('tour_type_id') == $id ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">{{ translate('Registration Date From') }}</label>
                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">{{ translate('To') }}</label>
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                    </div>

                    <div class="col-12 text-end">
                        <a href="{{ route('admin.applications.tour-list') }}" class="btn btn-secondary me-3">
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
                            <th>{{ translate('Tour Name') }}</th>
                            <th>{{ translate('Owner') }}</th>
                            <th>{{ translate('Type') }}</th>
                            <th>{{ translate('Adult Price') }}</th>
                            <th>{{ translate('Registration Date') }}</th>
                            <th class="text-center">{{ translate('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tours as $key => $tour)
                        <tr data-tour-id="{{ $tour->id }}">
                            <td>{{ $tours->firstItem() + $key }}</td>
                            <td><strong>{{ $tour->name }}</strong></td>
                            <td>
                                {{ $tour->host->f_name }} {{ $tour->host->l_name ?? '' }}
                                <br><small>{{ $tour->host->email }}</small>
                            </td>
                            <td>{{ $tour->type?->name ?? '-' }}</td>
                            <td>
                                {{ setCurrencySymbol(
                                    amount: usdToDefaultCurrency(amount: $tour->price_adult),
                                    currencyCode: getCurrencyCode()
                                ) }}
                            </td>
                            <td>{{ $tour->created_at->format('d M Y') }}</td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn btn-sm" data-bs-toggle="dropdown">
                                        <i class="fi fi-rr-menu-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.applications.tour-view', $tour->id) }}">
                                                <i class="fi fi-rr-eye me-2"></i> View
                                            </a>
                                        </li>
                                        <li>
                                            <button class="dropdown-item text-success approve-btn" data-id="{{ $tour->id }}">
                                                <i class="fi fi-rr-check me-2"></i> Approve
                                            </button>
                                        </li>
                                        <li>
                                            <button class="dropdown-item text-danger reject-btn" data-id="{{ $tour->id }}">
                                                <i class="fi fi-rr-cross me-2"></i> Reject
                                            </button>
                                        </li>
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
                        {!! $tours->links() !!}
                    </div>
                </div>
                @if(count($tours)==0)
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

    // Approve
    $('.approve-btn').on('click', function () {
        const id = $(this).data('id');
        const row = $(this).closest('tr');

        Swal.fire({
            title: '{{ translate("Approve Tour?") }}',
            text: '{{ translate("This tour will be approved and become active.") }}',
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
                data: { _token: '{{ csrf_token() }}' },
                success: function (res) {
                    if (res.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '{{ translate("Approved!") }}',
                            text: res.message,
                            timer: 1800,
                            showConfirmButton: false
                        });
                        row.fadeOut(500, () => row.remove());
                    }
                },
                error: function () {
                    Swal.fire('Error', '{{ translate("Something went wrong!") }}', 'error');
                }
            });
        });
    });

    // Reject with optional reason
    $('.reject-btn').on('click', function () {
        const id = $(this).data('id');
        const row = $(`tr[data-tour-id="${id}"]`);

        Swal.fire({
            title: '{{ translate("Reject Tour?") }}',
            html: `
                <div class="text-start">
                    <p style="margin-bottom:12px;">{{ translate("Are you sure you want to reject this tour application?") }}</p>
                    <textarea id="swal-reason" class="form-control" placeholder="{{ translate('Optional: Reason (max 500 chars)') }}" rows="3" maxlength="500"></textarea>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '{{ translate("Yes, Reject") }}',
            cancelButtonText: '{{ translate("Cancel") }}',
            preConfirm: () => {
                return { reason: document.getElementById('swal-reason').value.trim() };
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
                success: function (res) {
                    if (res.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '{{ translate("Rejected") }}',
                            text: res.message,
                            timer: 1800,
                            showConfirmButton: false
                        });
                        row.fadeOut(500, () => row.remove());
                    }
                },
                error: function () {
                    Swal.fire('Error', '{{ translate("Failed to reject tour.") }}', 'error');
                }
            });
        });
    });

});
</script>
@endpush