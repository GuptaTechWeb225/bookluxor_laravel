@php use Illuminate\Support\Str; @endphp
@extends('layouts.admin.app')

@section('title', translate('host_List'))

@section('content')
    <div class="content container-fluid">
        <div class="mb-4">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img src="{{dynamicAsset(path: 'public/assets/back-end/img/add-new-seller.png')}}" alt="">
                {{translate('host_List')}}
                <span class="badge badge-info text-bg-info">{{ $vendors->total() }}</span>
            </h2>
        </div>

        <div class="card">
            <div class="px-3 py-4">
                <div class="d-flex justify-content-between gap-10 flex-wrap align-items-center mb-4">
                    <div class="">
                        <form action="{{ url()->current() }}" method="GET">
                            <div class="input-group">
                                <input id="datatableSearch_" type="search" name="searchValue" class="form-control"
                                       placeholder="{{translate('search_by_host_name_or_phone_or_email')}}" aria-label="Search host" value="{{ request('searchValue') }}">
                                <div class="input-group-append search-submit">
                                    <button type="submit">
                                        <i class="fi fi-rr-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="d-flex justify-content-end gap-3">
                        <a type="button" class="btn btn-outline-primary text-nowrap" href="{{route('admin.hosts.export',['searchValue' => request('searchValue')])}}">
                            <img width="14" src="{{dynamicAsset(path: 'public/assets/back-end/img/excel.png')}}" class="excel" alt="">
                            <span class="ps-2">{{ translate('export') }}</span>
                        </a>

                     
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100">
                        <thead class="thead-light thead-50 text-capitalize">
                            <tr>
                                <th>{{translate('SL')}}</th>
                                <th>{{translate('hotel_name')}}</th>
                                <th>{{translate('host_name')}}</th>
                                <th>{{translate('contact_info')}}</th>
                                <th>{{translate('status')}}</th>
                                <th class="text-center">{{translate('total_tour')}}</th>
                                <th class="text-center">{{translate('total_bookings')}}</th>
                                <th class="text-center">{{translate('action')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($vendors as $key=>$host)
                            <tr>
                                <td>{{$vendors->firstItem()+$key}}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-10 w-max-content">
                                        <img width="50"
                                        class="avatar rounded-circle object-fit-cover" src="{{ getStorageImages(path: $host?->shop?->image_full_url, type: 'backend-basic') }}"
                                            alt="">
                                        <div>
                                            <a class="text-dark text-hover-primary" href="{{ route('admin.hosts.view', ['id' => $host->id]) }}">{{ $host->hotels ? Str::limit($host->hotels->name, 20) : translate('hotel_not_found')}}</a>
                                            <span class="text-danger fs-12">
                                                @if($host->hotels)
                                                <br>
                                                {{ $host->hotels->status }}
                                                @else
                                                <br>
                                                {{ translate('no_Hotel_Added') }}
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <a title="{{translate('view')}}"
                                        class="text-dark text-hover-primary"
                                        href="{{route('admin.hosts.view',$host->id)}}">
                                        {{$host->f_name}} {{$host->l_name}}
                                    </a>
                                </td>
                                <td>
                                    <div class="mb-1">
                                        <strong><a class="text-dark text-hover-primary" href="mailto:{{$host->email}}">{{$host->email}}</a></strong>
                                    </div>
                                    <a class="text-dark text-hover-primary" href="tel:{{$host->phone}}">{{$host->phone}}</a>
                                </td>
                                <td>
                                    {!! $host->status=='approved'?'<label class="badge badge-success text-bg-success">'.translate('active').'</label>':'<label class="badge badge-danger text-bg-danger">'.translate('inactive').'</label>' !!}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.hosts.view', ['id'=>$host['id'], 'tab'=>'product']) }}"
                                        class="badge badge-info text-bg-info">
                                        {{$host->tours->count()}}
                                    </a>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.hosts.view',['id'=>$host['id'], 'tab'=>'order']) }}"
                                        class="badge badge-info text-bg-info">
                                        {{ $host->orders->where('host_is', 'host')->where('order_type', 'default_type')->count() }}
                                    </a>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a title="{{translate('view')}}"
                                            class="btn btn-outline-info icon-btn"
                                            href="{{route('admin.hosts.view',$host->id)}}">
                                            <i class="fi fi-rr-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="table-responsive mt-4">
                    <div class="px-4 d-flex justify-content-center justify-content-md-end">
                        {!! $vendors->links() !!}
                    </div>
                </div>
                @if(count($vendors)==0)
                    @include('layouts.admin.partials._empty-state',['text'=>'no_vendor_found'],['image'=>'default'])
                @endif
            </div>
        </div>
    </div>
@endsection
