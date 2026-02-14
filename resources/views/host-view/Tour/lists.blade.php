@extends('layouts.vendor.app')

@section('content')
<div class="content container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h1 mb-0 text-capitalize">{{ translate('Tour Approval Status') }}</h2>

    </div>
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('host.tours.list') }}">
                <div class="row align-items-end g-4">

                    <!-- Search by Name -->
                    <div class="col-md-4">
                        <label class="form-label">{{ translate('search_by_name') }}</label>
                        <input type="text"
                            name="search"
                            class="form-control"
                            placeholder="{{ translate('enter_tour_name') }}"
                            value="{{ request('search') }}">
                    </div>

                    <!-- Status -->
                    <div class="col-md-4">
                        <label class="form-label">{{ translate('status') }}</label>
                        <select name="status" class="form-control">
                            <option value="">{{ translate('all') }}</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                                {{ translate('approved') }}
                            </option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                {{ translate('pending') }}
                            </option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                                {{ translate('rejected') }}
                            </option>
                        </select>
                    </div>

                    <!-- Created Date -->
                    <div class="col-md-4">
                        <label class="form-label">{{ translate('created_date') }}</label>
                        <input type="date"
                            name="created_date"
                            class="form-control"
                            value="{{ request('created_date') }}">
                    </div>
                   

  <div class="col-12">
                            <div class="d-flex gap-3 justify-content-end">
                                <a href="{{route('host.tours.list',)}}"
                                   class="btn btn-secondary px-5">
                                    {{translate('reset')}}
                                </a>
                                <button type="submit" class="btn btn--primary px-5" id="formUrlChange" data-action="{{ url()->current() }}">
                                    {{translate('filter')}}
                                </button>
                            </div>
                        </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-borderless table-thead-bordered table-nowrap" id="toursTable">
                    <thead class="thead-light">
                        <tr>
                            <th>SL</th>
                            <th>{{ translate('tour_name') }}</th>
                            <th>{{ translate('type') }}</th>
                            <th>{{ translate('adult_price') }}</th>
                            <th>{{ translate('created_at') }}</th>
                            <th>{{ translate('status') }}</th>
                            <th class="text-center">{{ translate('action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tours as $key => $tour)
                        <tr data-tour-id="{{ $tour->id }}">
                            <td>{{ $tours->firstItem() + $key }}</td>
                            <td>
                                <strong>{{ $tour->name }}</strong>
                            </td>

                            <td>{{ $tour->type?->name ?? '-' }}</td>
                            <td>
                                {{ setCurrencySymbol(
                                            amount: usdToDefaultCurrency(amount: $tour->price_adult),
                                            currencyCode: getCurrencyCode()
                                        ) }}
                            </td>
                            <td>{{ $tour->created_at->format('d M Y') }}</td>
                            <td>
                                <span class="badge bg-{{ 
                                            $tour->status == 'approved' ? 'success' : 
                                            ($tour->status == 'pending' ? 'warning' : 'danger') 
                                        }}">
                                    {{ ucfirst($tour->status) }}
                                </span>
                            </td>
                          

                            <td class="text-center">
                                <div class="">


                                    <a href="{{ route('host.tours.show', $tour) }}"
                                        class="btn btn-outline-primary btn-sm"
                                        title="{{ translate('view_details') }}">
                                        <i class="fi fi-rr-eye"></i>
                                    </a>

                                </div>
                            </td>
                        </tr>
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

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $tours->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
@push('script_2')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $(document).on('click', '.delete-tour-btn', function(e) {
            e.preventDefault();

            let tourId = $(this).data('tour-id');
            let tourName = $(this).data('tour-name');
            let row = $(this).closest('tr');

            Swal.fire({
                title: 'Are you sure?',
                text: `You want to delete "${tourName}"? This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("host.tours.destroy") }}',
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}',
                            tour_id: tourId
                        },
                        success: function(res) {
                            if (res.status === true) {
                                Swal.fire({
                                    title: 'Deleted!',
                                    text: res.message || 'Tour has been deleted.',
                                    icon: 'success',
                                    timer: 1500,
                                    showConfirmButton: false
                                });

                                // Row remove
                                row.fadeOut(400, function() {
                                    $(this).remove();

                                    if ($('#toursTable tbody tr').length === 0) {
                                        $('#toursTable tbody').html(`
                                                <tr>
                                                    <td colspan="8" class="text-center py-5 text-muted">
                                                        {{ translate('no_tours_found') }}
                                                    </td>
                                                </tr>
                                            `);
                                    }
                                });
                            } else {
                                Swal.fire('Error!', res.message || 'Failed to delete tour.', 'error');
                            }
                        },
                        error: function(xhr) {
                            Swal.fire('Error!', 'Something went wrong. Please try again.', 'error');
                            console.log('AJAX Error:', xhr.status, xhr.responseText);
                        }
                    });
                }
            });
        });
    });
</script>

<script>
    $(document).on('change', '.tour-status-form .switcher_input', function() {
        let form = $(this).closest('form');
        let tourId = form.data('tour-id');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
            },
            success: function(res) {
                if (res.status) {
                    toastMagic.success(res.message);
                } else {
                    toastMagic.error('Status update failed.');
                }
            },
            error: function() {
                toastMagic.error('Something went wrong.');
            }
        });
    });
</script>
@endpush