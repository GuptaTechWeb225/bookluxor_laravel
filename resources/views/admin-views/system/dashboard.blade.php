@php use App\Utils\Helpers; @endphp
@extends('layouts.admin.app')
@section('title', translate('dashboard'))
@push('css_or_js')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
@if (auth('admin')->user()->admin_role_id == 1 || Helpers::module_permission_check('dashboard'))
<div class="content container-fluid">
    <div class="mb-3">
        <h1 class="page-header-title">{{ translate('welcome') . ' ' . auth('admin')->user()->name }}</h1>
        <p>{{ translate('monitor_your_business_analytics_and_statistics') . '.' }}</p>
    </div>

    <div class="mt-4">
        <div class="row g-3">
            <!-- Card 1 -->
            <div class="col-md-6">
                <div class="card shadow-sm border-0 p-3">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center"
                        style="width:35px; height:35px;">
                        <img src="{{ asset('assets/back-end/img/images/dashboard/user-icon.svg') }}" alt="" style="width:15px;">
                    </div>
                    <div class="d-flex align-items-start mt-3">
                        <div class="flex-grow-1">
                            <small class="text--primary fs-14">{{ translate('Total Users') }}</small>
                            <h4 class="fw-bold mb-0">12,450</h4>
                        </div>

                        <span class="custom-success-badge align-self-end">↑ 11.01%</span>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-md-6">
                <div class="card shadow-sm border-0 p-3">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center"
                        style="width:35px; height:35px;">
                        <img src="{{ asset('assets/back-end/img/images/dashboard/active-listing.svg') }}" style="width:15px;" alt="">
                    </div>
                    <div class="d-flex align-items-start mt-3">
                        <div class="flex-grow-1">
                            <small class="text--primary fs-14">{{ translate('Active Listing') }}</small>
                            <h4 class="fw-bold mb-0">785</h4>
                        </div>

                        <span class="custom-success-badge align-self-end ">↑ 11.01%</span>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-md-6">
                <div class="card shadow-sm border-0 p-3">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center"
                        style="width:35px; height:35px;">
                        <img src="{{ asset('assets/back-end/img/images/dashboard/total-booking.svg') }}" style="width:15px;" alt="">
                    </div>
                    <div class="d-flex align-items-start mt-3">
                        <div class="flex-grow-1">
                            <small class="text--primary fs-14">{{ translate('Total Bookings') }}</small>
                            <h4 class="fw-bold mb-0">1,240</h4>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card 4 -->
            <div class="col-md-6">
                <div class="card shadow-sm border-0 p-3">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center"
                        style="width:35px; height:35px;">
                        <img src="{{ asset('assets/back-end/img/images/dashboard/revenue.svg') }}" style="width:15px;" alt="">
                    </div>
                    <div class="d-flex align-items-start mt-3">
                        <div class=" flex-grow-1">
                            <small class="text--primary fs-14">{{ translate('Revenue') }}</small>
                            <h4 class="fw-bold mb-0">{{setCurrencySymbol(amount: usdToDefaultCurrency(amount: 48920), currencyCode: getCurrencyCode()) }}</h4>
                        </div>
                        <span class="custom-success-badge align-self-end">↑ 11.01%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row my-2">
        <!-- Graph -->
        <div class="col-12 col-lg-7">
            <div class="card shadow-sm rounded-3 my-3 p-3 border-0 h-100 w-100">
                <h3 class="fw-semibold">{{ translate('Monthly Revenue Trends') }}</h3>
                <div id="revenueChart"></div>
            </div>
        </div>
        <!-- Activity Feed -->
        <div class="col-12 col-lg-5">
            <div class="shadow-sm bg-white rounded-3 my-3 border-0 h-100 w-100 p-3">
                <h3 class="fw-semibold mb-3">{{ translate('Booking By Status') }}</h3>
                <div id="statusChart"></div>
            </div>

        </div>

    </div>

    <div class="card mt-5">
        <div class="d-flex flex-wrap justify-content-between gap-3 align-items-center mb-4 py-2 px-4">
            <h3 class="mb-0">
                {{translate('Listing')}}
            </h3>
            <a href="#" class=" btn btn-outline-secondary">See all</a>


        </div>
        <div class="table-responsive datatable-custom">
            <table
                class="table table-hover table-borderless">
                <thead class="text-capitalize">
                    <tr>
                        <th>{{ translate('Listing ID') }}</th>
                        <th class="text-center">{{ translate('Title') }}</th>
                        <th>{{ translate('Host Name') }} </th>
                        <th>{{ translate('Location') }}</th>
                        <th>{{ translate('Status') }}</th>
                        <th>{{ translate('Date Submitted') }}</th>
                        <th>{{ translate('Bookings') }}</th>
                        <th class="text-center">{{ translate('action') }}</th>
                    </tr>
                </thead>

                <tbody>

                </tbody>
            </table>
        </div>
        @include('layouts.admin.partials._empty-state',['text'=>'no_listing_request_found'],['image'=>'default'])
    </div>
    @else
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-12 mb-2 mb-sm-0">
                    <h3 class="text-center">{{ translate('hi') }} {{ auth('admin')->user()->name }}
                        {{ ' , ' . translate('welcome_to_dashboard') }}.
                    </h3>
                </div>
            </div>
        </div>
    </div>
    @endif

    <span id="earning-statistics-url" data-url="{{ route('admin.dashboard.earning-statistics') }}"></span>
    <span id="order-status-url" data-url="{{ route('admin.dashboard.order-status') }}"></span>
    <span id="seller-text" data-text="{{ translate('vendor') }}"></span>
    <span id="message-commission-text" data-text="{{ translate('commission') }}"></span>
    <span id="in-house-text" data-text="{{ translate('In-house') }}"></span>
    <span id="customer-text" data-text="{{ translate('customer') }}"></span>
    <span id="store-text" data-text="{{ translate('store') }}"></span>
    <span id="product-text" data-text="{{ translate('product') }}"></span>
    <span id="order-text" data-text="{{ translate('order') }}"></span>
    <span id="brand-text" data-text="{{ translate('brand') }}"></span>
    <span id="business-text" data-text="{{ translate('business') }}"></span>
    
    @endsection

    @push('script')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="{{ dynamicAsset(path: 'public/assets/new/back-end/js/admin/dashboard.js') }}"></script>

    <script>
        var options = {
            chart: {
                type: 'area',
                height: 260,
                toolbar: {
                    show: false
                }
            },
            dataLabels: {
                enabled: false
            },


            series: [{
                name: "Revenue",
                data: [10, 20, 35, 30, 45, 40, 55, 70]
            }],


            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
                axisBorder: {
                    show: true,
                    color: '#C9D0DD',
                    height: 1
                },
                axisTicks: {
                    show: false
                },
                labels: {
                    style: {
                        colors: '#6D758F',
                        fontSize: '13px'
                    }
                }
            },

            yaxis: {
                labels: {
                    show: false
                },
                axisBorder: {
                    show: false
                },
                axisTicks: {
                    show: false
                }
            },


            grid: {
                show: false
            },


            stroke: {
                curve: 'smooth',
                width: 3,
                colors: ['#0F2A3F']
            },

            markers: {
                size: 2,
                colors: ['#0F2A3F'],
                strokeColors: '#0F2A3F',
                strokeWidth: 2,
                hover: {
                    size: 7
                }
            },


            fill: {
                type: "gradient",
                gradient: {
                    shadeIntensity: 1,
                    type: "vertical",
                    opacityFrom: 0.5,
                    opacityTo: 0,
                    stops: [0, 100],
                    colorStops: [{
                            offset: 0,
                            color: "#0F2A3F",
                            opacity: 0.35
                        },
                        {
                            offset: 100,
                            color: "#0F2A3F",
                            opacity: 0
                        }
                    ]
                }
            },

            tooltip: {
                theme: "light"
            }

        };

        var chart = new ApexCharts(document.querySelector("#revenueChart"), options);
        chart.render();



        var options = {
            chart: {
                type: 'donut',
                height: 260,
            },

            series: [55, 30, 15],

            labels: ['Confirmed', 'Pending', 'Rejected'],

            colors: ['#00B96B', '#FF8A00', '#FF2D2D'],
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%'
                    }
                }
            },

            legend: {
                show: true,
                position: 'bottom',
                fontSize: '13px',
                labels: {
                    colors: '#364152',
                },
                markers: {
                    width: 10,
                    height: 10,
                    radius: 50
                },
                itemMargin: {
                    horizontal: 10,
                    vertical: 5
                }
            },

            dataLabels: {
                enabled: false
            },

            stroke: {
                width: 0
            }
        };

        var chart = new ApexCharts(document.querySelector("#statusChart"), options);
        chart.render();



        // revenuw chart

        document.addEventListener("DOMContentLoaded", function() {

            var options = {
                chart: {
                    type: 'line',
                    height: 280,
                    toolbar: {
                        show: false
                    }
                },

                series: [{
                    name: 'Revenue',
                    data: [12000, 19000, 25000, 22000, 30000, 38000]
                }],

                stroke: {
                    curve: 'smooth',
                    width: 3,
                    colors: ['#143347'] // your theme primary color
                },

                xaxis: {
                    categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
                    labels: {
                        style: {
                            fontSize: '13px',
                            colors: "#143347"
                        }
                    },
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    }
                },

                yaxis: {
                    labels: {
                        formatter: function(value) {
                            return (value / 1000) + "k";
                        },
                        style: {
                            fontSize: '13px',
                            colors: "#143347"
                        }
                    },
                    min: 0,
                    max: 40000,
                    tickAmount: 4
                },

                grid: {
                    borderColor: "#e6ebf1",
                    strokeDashArray: 5
                },

                markers: {
                    size: 0
                },

                colors: ['#143347'],
                dataLabels: {
                    enabled: false
                }
            };

            new ApexCharts(document.querySelector("#revenueTrendApex"), options).render();
        });
    </script>

    @endpush