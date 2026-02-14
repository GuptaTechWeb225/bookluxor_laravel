@extends('layouts.vendor.app')

@section('content')
<div class="content container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h1 mb-0 text-capitalize">{{ translate('my_tours') }}</h2>
        <a href="{{ route('host.tours.create') }}" class="btn btn-primary">
            <i class="fi fi-rr-plus"></i> {{ translate('add_new_tour') }}
        </a>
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
                            <th>{{ translate('is_Active') }}</th>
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
                                <form action="{{ route('host.tours.status-update') }}" method="POST"
                                    class="tour-status-form" data-tour-id="{{ $tour->id }}">
                                    @csrf
                                    <input type="hidden" name="tour_id" value="{{ $tour->id }}">
                                    <label class="switcher" for="tour-status-{{ $tour->id }}">
                                        <input type="checkbox"
                                            name="is_active"
                                            class="switcher_input"
                                            id="tour-status-{{ $tour->id }}"
                                            value="1"
                                            {{ $tour->is_active ? 'checked' : '' }}>
                                        <span class="switcher_control"></span>
                                    </label>
                                </form>
                            </td>

                            <td class="text-center">
                                <div class="">
                                    <a href="{{ route('host.tours.edit', $tour) }}"
                                        class="btn btn-outline-primary btn-sm"
                                        title="{{ translate('edit_tour') }}">
                                        <i class="fi fi-rr-pencil"></i>
                                    </a>

                                    <a href="{{ route('host.tours.show', $tour) }}"
                                        class="btn btn-outline-info btn-sm"
                                        title="{{ translate('view_details') }}">
                                        <i class="fi fi-rr-eye"></i>
                                    </a>

                                    <button type="button" class="btn btn-outline-danger btn-sm delete-tour-btn"
                                        data-tour-id="{{ $tour->id }}"
                                        data-tour-name="{{ $tour->name }}"
                                        title="{{ translate('delete_tour') }}">
                                        <i class="fi fi-rr-trash"></i>
                                    </button>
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