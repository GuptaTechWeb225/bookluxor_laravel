@extends('layouts.vendor.app')

@section('content')
<div class="content container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h1 mb-0 text-capitalize">{{ translate('my_rooms') }}</h2>
        <a href="{{ route('host.hotel.rooms.create') }}" class="btn btn-primary">
            <i class="fi fi-rr-plus"></i> {{ translate('add_new_room') }}
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-borderless table-thead-bordered table-nowrap">
                    <thead class="thead-light">
                        <tr>
                            <th>SL</th>
                            <th>{{ translate('room_name') }}</th>
                            <th>{{ translate('room_type') }}</th>
                            <th>{{ translate('base_price') }}</th>
                            <th>{{ translate('max_guests') }}</th>
                            <th>{{ translate('total_rooms') }}</th>
                            <!-- <th class="text-center">{{ translate('status') }}</th> -->
                            <th class="text-center">{{ translate('action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rooms as $key => $room)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>
                                <strong>{{ $room->room_name }}</strong>
                            </td>
                            <td>
                                {{ $room->roomType?->room_type ?? '-' }}
                            </td>
                            <td>
                                {{ setCurrencySymbol(
                                            amount: usdToDefaultCurrency(amount: $room->base_price),
                                            currencyCode: getCurrencyCode()
                                        ) }}
                            </td>
                            <td>{{ $room->max_guests }}</td>
                            <td>{{ $room->total_rooms }}</td>

                       <td class="text-center">
                                        <div class="">
                                            <a href="{{ route('host.hotel.rooms.edit', $room) }}"
                                               class="btn btn-outline-primary btn-sm"
                                               title="{{ translate('edit_room') }}">
                                                <i class="fi fi-rr-pencil"></i>
                                            </a>

                                            <a href="{{ route('host.hotel.rooms.show', $room) }}"
                                               class="btn btn-outline-info btn-sm"
                                               title="{{ translate('view_details') }}">
                                                <i class="fi fi-rr-eye"></i>
                                            </a>

                                            <!-- Delete Button -->
                                            <button type="button" class="btn btn-outline-danger btn-sm delete-room-btn"
                                                    data-room-id="{{ $room->id }}"
                                                    data-room-name="{{ $room->room_name }}"
                                                    title="{{ translate('delete_room') }}">
                                                <i class="fi fi-rr-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                {{ translate('no_rooms_found') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>


        </div>
    </div>
</div>
@endsection

@push('script_2')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Delete Room with SweetAlert2
            $(document).on('click', '.delete-room-btn', function(e) {
                e.preventDefault();

                let roomId = $(this).data('room-id');
                let roomName = $(this).data('room-name');
                let row = $(this).closest('tr');

                Swal.fire({
                    title: 'Are you sure?',
                    text: `You want to delete "${roomName}"? This action cannot be undone.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ route("host.hotel.rooms.destroy") }}', // ← route name change kar lena agar alag hai
                            type: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}',
                                room_id: roomId
                            },
                            success: function(res) {
                                if (res.status === true) {
                                    Swal.fire({
                                        title: 'Deleted!',
                                        text: res.message || 'Room has been deleted.',
                                        icon: 'success',
                                        timer: 1500,
                                        showConfirmButton: false
                                    });

                                    // Row remove kar do table se
                                    row.fadeOut(400, function() {
                                        $(this).remove();

                                        // Agar table khali ho gayi to message dikhao
                                        if ($('#roomsTable tbody tr').length === 0) {
                                            $('#roomsTable tbody').html(`
                                                <tr>
                                                    <td colspan="7" class="text-center py-5 text-muted">
                                                        {{ translate('no_rooms_found') }}
                                                    </td>
                                                </tr>
                                            `);
                                        }
                                    });
                                } else {
                                    Swal.fire('Error!', res.message || 'Failed to delete room.', 'error');
                                }
                            },
                            error: function(xhr) {
                                Swal.fire('Error!', 'Something went wrong. Please try again.', 'error');
                                console.log(xhr.responseText);
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush