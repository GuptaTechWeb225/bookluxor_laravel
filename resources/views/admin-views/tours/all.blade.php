@extends('layouts.admin.app')

@section('title', translate('All Tours'))

@section('content')
<div class="content container-fluid">

    <div class="mb-4">
        <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
            <img width="24" src="{{ dynamicAsset('public/assets/back-end/img/tour.png') }}" alt="">
            {{ translate('All Tours') }}
            <span class="badge badge-soft-dark radius-50">{{ $tours->total() }}</span>
        </h2>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.applications.tours.all') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-3">
                        <label class="form-label">{{ translate('Tour Name') }}</label>
                        <input type="text" name="tour_name" class="form-control"
                               value="{{ request('tour_name') }}" placeholder="{{ translate('Search by name') }}">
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
                        <label class="form-label">{{ translate('Status') }}</label>
                        <select name="status" class="form-select">
                            <option value="">{{ translate('All') }}</option>
                            <option value="pending"   {{ request('status') == 'pending'   ? 'selected' : '' }}>{{ translate('Pending') }}</option>
                            <option value="approved"  {{ request('status') == 'approved'  ? 'selected' : '' }}>{{ translate('Approved') }}</option>
                            <option value="rejected"  {{ request('status') == 'rejected'  ? 'selected' : '' }}>{{ translate('Rejected') }}</option>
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
                        <a href="{{ route('admin.applications.tours.all') }}" class="btn btn-secondary me-2">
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
                            <th>{{ translate('Tour Name') }}</th>
                            <th>{{ translate('Owner') }}</th>
                            <th>{{ translate('Type') }}</th>
                            <th>{{ translate('Adult Price') }}</th>
                            <th>{{ translate('Registration Date') }}</th>
                            <th>{{ translate('Application Status') }}</th>
                            <th class="text-center">{{ translate('Active/Inactive') }}</th>
                            <th class="text-center">{{ translate('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tours as $key => $tour)
                        <tr data-tour-id="{{ $tour->id }}">
                            <td>{{ $tours->firstItem() + $key }}</td>
                            <td>
                                <strong>{{ $tour->name }}</strong>
                            </td>
                            <td>
                                {{ $tour->host->f_name }} {{ $tour->host->l_name ?? '' }}
                                <br>
                                <small>{{ $tour->host->email }}</small>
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
                              

                                <form action="{{route('admin.applications.tours.toggle-active')}}" method="post"
                                    id="tour-status{{$tour['id']}}-form" class="no-reload-form">
                                    @csrf
                                    <input type="hidden" name="id" value="{{$tour['id']}}">
                                    <label class="switcher mx-auto" for="tour-status{{$tour['id']}}">
                                        <input
                                            class="switcher_input custom-modal-plugin"
                                            type="checkbox" value="1" name="is_active"
                                            id="tour-status{{$tour['id']}}"
                                            {{ $tour['is_active'] == 1 ? 'checked':'' }}
                                            data-modal-type="input-change-form"
                                            data-modal-form="#tour-status{{$tour['id']}}-form"
                                            data-on-image="{{ dynamicAsset(path: 'public/assets/new/back-end/img/modal/customer-block-on.png') }}"
                                            data-off-image="{{ dynamicAsset(path: 'public/assets/new/back-end/img/modal/customer-block-off.png') }}"
                                            data-on-title="{{translate('want_to_activate').' '.$tour['name'] ?? ''}}"
                                            data-off-title="{{translate('want_to_deactivate').' '.$tour['name'] ?? ' '}}"
                                            data-on-message="<p>{{translate('if_enabled_this_tour will be visible and bookable.')}}</p>"
                                            data-off-message="<p>{{translate('if_disabled_this_tour will be hidden from users.')}}</p>"
                                            data-on-button-text="{{ translate('turn_on') }}"
                                            data-off-button-text="{{ translate('turn_off') }}">
                                        <span class="switcher_control"></span>
                                    </label>
                                </form>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.applications.tour-view', $tour->id) }}" 
                                   class="btn btn-outline-info icon-btn" title="View Details">
                                    <i class="fi fi-rr-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                {{ translate('No tours found') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $tours->links() }}
            </div>
        </div>
    </div>

</div>
@endsection

@push('script')
    <!-- Toastr CSS + JS (same as hotels page) -->
    <link rel="stylesheet" href="{{ asset('public/assets/back-end/css/toastr.min.css') }}">
    <script src="{{ asset('public/assets/back-end/js/toastr.min.js') }}"></script>

  
@endpush