@php
use Illuminate\Support\Facades\Session;
@endphp
@extends('layouts.admin.app')

@section('title',$host?->hotels->name ?? translate("hotel_name_not_found"))

@section('content')
    @php($direction = Session::get('direction'))
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img src="{{dynamicAsset(path: 'public/assets/back-end/img/add-new-seller.png')}}" alt="">
                {{translate('host_Details')}}
            </h2>
        </div>

        <div class="flex-between d-sm-flex row align-items-center justify-content-between mb-2 mx-1">
            <div>
                @if ($host->status=="pending")
                    <div class="mt-4 pe-2">
                        <div class="">
                            <div class="mx-1"><h4><i class="fi fi-rr-shop"></i></h4></div>
                            <div>{{translate('vendor_request_for_open_a_shop.')}}</div>
                        </div>
                        <div class="text-center">
                            <form class="d-inline-block" action="{{route('admin.hosts.updateStatus')}}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{$host->id}}">
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="btn btn-primary btn-sm">{{translate('approve')}}</button>
                            </form>
                            <form class="d-inline-block" action="{{route('admin.hosts.updateStatus')}}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{$host->id}}">
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="btn btn-danger btn-sm">{{translate('reject')}}</button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="page-header mb-4">

            <div class="position-relative nav--tab-wrapper">
               <ul class="nav nav-pills nav--tab">
                <li class="nav-item">
                    <a class="nav-link {{ !request('tab') ? 'active' : '' }}"
                        href="{{ route('admin.hosts.view', $host->id) }}">
                        {{ translate('host_info') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('tab') === 'hotel-info' ? 'active' : '' }}"
                        href="{{ route('admin.hosts.view', ['id' => $host->id, 'tab' => 'hotel-info']) }}">
                        {{ translate('hotel_info') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('tab') === 'tours' ? 'active' : '' }}"
                        href="{{ route('admin.hosts.view', ['id' => $host->id, 'tab' => 'tours']) }}">
                        {{ translate('tours') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('tab') === 'bookings' ? 'active' : '' }}"
                        href="{{ route('admin.hosts.view', ['id' => $host->id, 'tab' => 'bookings']) }}">
                        {{ translate('bookings') }}
                    </a>
                </li>
            </ul>
                <div class="nav--tab__prev">
                    <button class="btn btn-circle border-0 bg-white text-primary">
                        <i class="fi fi-sr-angle-left"></i>
                    </button>
                </div>
                <div class="nav--tab__next">
                    <button class="btn btn-circle border-0 bg-white text-primary">
                        <i class="fi fi-sr-angle-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
                    <h3 class="mb-0 text-capitalize">{{translate('booking_info')}}</h3>

                 
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="order-stats order-stats_pending">
                            <div class="order-stats__content">
                                <i class="fi fi-rr-humanitarian-mission"></i>
                                <h4 class="order-stats__subtitle">{{translate('active')}}</h4>
                            </div>
                            <div class="order-stats__title">
                               0
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="order-stats order-stats_delivered">
                            <div class="order-stats__content">
                                <i class="fi fi-rr-check-circle"></i>
                                <h4 class="order-stats__subtitle">{{translate('complete')}}</h4>
                            </div>
                            <div class="order-stats__title">
                              0
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="order-stats order-stats_all">
                            <div class="order-stats__content">
                                <i class="fi fi-rr-table-layout"></i>
                                <h4 class="order-stats__subtitle">{{translate('cencelled')}}</h4>
                            </div>
                            <div class="order-stats__title">
                               0
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive datatable-custom mt-4">
                    <table id="datatable"
                           style="text-align: {{$direction === "rtl" ? 'right' : 'left'}};"
                           class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100">
                        <thead class="thead-light thead-50 text-capitalize">
                        <tr>
                            <th>{{translate('SL')}}</th>
                            <th>{{translate('booking_Type')}}</th>
                            <th>{{translate('date')}}</th>
                            <th>{{translate('customer')}}</th>
                            <th>{{translate('payment_status')}}</th>
                            <th>{{translate('total')}}</th>
                            <th>{{translate('booking_status')}}</th>
                            <th class="text-center">{{translate('action')}}</th>
                        </tr>
                        </thead>
                        <tbody id="set-rows">
                       
                        </tbody>
                    </table>
                </div>
                <div class="table-responsive mt-4">
                    <div class="px-4 d-flex justify-content-end">
                  </div>
                </div>

                    @include('layouts.admin.partials._empty-state',['text'=>'no_booking_found'],['image'=>'default'])
            </div>
        </div>
    </div>
@endsection
