@extends('layouts.vendor.app')
@section('title', translate('dashboard'))
@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
    <div class="content container-fluid">
        <div class="page-header pb-0 border-0 mb-3">
            <div class="flex-between row align-items-center mx-1">
                <div>
                    <h1 class="page-header-title text-capitalize">{{translate('welcome').' '.auth('host')->user()->f_name.' '.auth('host')->user()->l_name}}</h1>
                    <p>{{ translate('monitor_your_analytics_and_statistics').'.'}}</p>
                </div>
            </div>
        </div>
        <div class="mt-4">
        <div class="row g-3">
          <!-- Card 1 -->
          <div class="col-md-6">
            <div class="card shadow-sm border-0 p-3">
              <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center"
                style="width:35px; height:35px;">
                                        <img src="{{ asset('assets/back-end/img/images/dashboard/active-listing.svg') }}" alt="" style="width:15px;">

              </div>
              <div class="d-flex align-items-start mt-3">
                <div class="flex-grow-1">
                  <h5 class="text-secondary">Total Listing</h5>
                  <h4 class="fw-bold mb-0">15</h4>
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
                                                        <img src="{{ asset('assets/back-end/img/images/dashboard/active-listing.svg') }}" alt="" style="width:15px;">

              </div>
              <div class="d-flex align-items-start mt-3">
                <div class="flex-grow-1">
                  <h5 class="text-secondary">Upcoming Booking</h5>
                  <h4 class="fw-bold mb-0">10</h4>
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
                                                        <img src="{{ asset('assets/back-end/img/images/dashboard/total-booking.svg') }}" alt="" style="width:15px;">

              </div>
              <div class="d-flex align-items-start mt-3">
                <div class="flex-grow-1">
                  <h5 class="text-secondary">Pending Approvals</h5>
                  <h4 class="fw-bold mb-0">0</h4>
                </div>
              </div>
            </div>
          </div>
          <!-- Card 4 -->
          <div class="col-md-6">
            <div class="card shadow-sm border-0 p-3">
              <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center"
                style="width:35px; height:35px;">
                                                                        <img src="{{ asset('assets/back-end/img/images/dashboard/revenue.svg') }}" alt="" style="width:15px;">

              </div>
              <div class="d-flex align-items-start mt-3">
                <div class=" flex-grow-1">
                  <h5 class="text-secondary">Totals Earning</h5>
                  <h4 class="fw-bold mb-0">$4,500</h4>
                </div>
                <span class="custom-success-badge align-self-end">↑ 11.01%</span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row mt-2 align-items-stretch">
        <!-- Graph -->
        <div class="col-12 col-lg-7 mt-2">
          <div class="card p-4 shadow-sm border-0 rounded-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <div>
                <h5 class="fw-bold mb-1">Analytics</h5>
                <p class="text-muted small mb-0">Target you’ve set for each month</p>
              </div>

              <div class="btn-group" role="group" aria-label="Statistics Filter">
                <input type="radio" class="btn-check" name="statistics4" id="year" value="year" autocomplete="off"
                  checked>
                <label class="btn btn-outline-primary" for="year">This Year</label>

                <input type="radio" class="btn-check" name="statistics4" id="month" value="month" autocomplete="off">
                <label class="btn btn-outline-primary" for="month">This Month</label>

                <input type="radio" class="btn-check" name="statistics4" id="week" value="week" autocomplete="off">
                <label class="btn btn-outline-primary" for="week">This Week</label>
              </div>
            </div>

            <div id="monthlyChart" style="height: 350px;"></div>
          </div>

        </div>
        <div class="col-12 col-lg-5 mt-2">
          <div class="card p-4 shadow-sm border-0 rounded-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
              <h5 class="fw-bold mb-0">Recent Hotel Bookings</h5>
              <a href="/booking-management-combined/booking-dashboard.html" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="mb-3">
              <div class="fw-semibold">Alice Johnson</div>
              <div class="small text-muted">Nile View Hotel - Deluxe Suite | 12-15 Dec 2025 | </div>
            </div>
            <div class="mb-3">
              <div class="fw-semibold">Mark Wilson</div>
              <div class="small text-muted">Luxor Palace - Standard Room | 10-12 Dec 2025 | </div>
            </div>
            <div class="mb-3">
              <div class="fw-semibold">Sophia Lee</div>
              <div class="small text-muted">Karnak Inn - Family Room | 13-16 Dec 2025 | </div>
            </div>
            <div class="mb-3">
              <div class="fw-semibold">Jennifer Smith</div>
              <div class="small text-muted">Pharaoh's Inn - Suite | 15-18 Dec 2025 |</div>
            </div>
            <div class="mb-3">
              <div class="fw-semibold">Michael Brown</div>
              <div class="small text-muted">Luxor Palace - Deluxe Room | 16-19 Dec 2025 |</div>
            </div>
            <div class="mb-3">
              <div class="fw-semibold">Chris Andrawes</div>
              <div class="small text-muted">Karnak Inn - Double Room | 17-20 Dec 2025 | </div>
            </div>
            <div>
              <div class="fw-semibold">Sophia Lee</div>
              <div class="small text-muted">Karnak Inn - Family Room | 13-16 Dec 2025 | </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <span id="seller-text" data-text="{{ translate('host')}}"></span>

@endsection

@push('script_2')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    // -------- Dummy DATA SETS -------- //
const dataYear = {
  categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
  values: [120, 160, 170, 180, 180, 230, 270, 350, 390, 500, 420, 380]
};

const dataMonth = {
  categories: ["Week 1", "Week 2", "Week 3", "Week 4"],
  values: [40, 60, 55, 80]
};

const dataWeek = {
  categories: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
  values: [10, 22, 18, 30, 25, 20, 12]
};


// -------- ApexChart Init -------- //
var options = {
  chart: {
    type: 'area',
    height: 350,
    toolbar: { show: false }
  },

  colors: ['#0d2f3f'],

  dataLabels: { enabled: false },

  stroke: {
    curve: 'smooth',
    width: 3,
    colors: ['#0d2f3f'],
  },

  fill: {
    type: 'gradient',
    gradient: {
      shadeIntensity: 1,
      opacityFrom: 0.4,
      opacityTo: 0,
      stops: [0, 90, 100]
    }
  },

  series: [{
    name: "Target",
    data: dataYear.values   // DEFAULT = YEAR
  }],

  xaxis: {
    categories: dataYear.categories,
    axisBorder: { show: false },
    labels: { style: { fontSize: "12px", colors: "#999" } }
  },

  yaxis: {
    labels: { style: { fontSize: "12px", colors: "#999" } }
  },

  grid: {
    borderColor: "#f1f1f1",
    strokeDashArray: 3
  },

  tooltip: {
    theme: 'light',
  }
};

var chart = new ApexCharts(document.querySelector("#monthlyChart"), options);
chart.render();



// -------- FILTER HANDLERS -------- //
document.getElementById("year").addEventListener("change", function () {
  updateChart(dataYear);
});

document.getElementById("month").addEventListener("change", function () {
  updateChart(dataMonth);
});

document.getElementById("week").addEventListener("change", function () {
  updateChart(dataWeek);
});


// -------- Chart Update Function -------- //
function updateChart(dataset) {
  chart.updateOptions({
    xaxis: {
      categories: dataset.categories
    }
  });

  chart.updateSeries([{
    data: dataset.values
  }]);
}



document.addEventListener("DOMContentLoaded", function () {

  // -----------------------------
  // Chart Data Sets
  // -----------------------------
  const dataSets = {
    year: {
      categories: ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct"],
      data: [15, 18, 19, 22, 28, 36, 30]
    },
    month: {
      categories: ["Week 1", "Week 2", "Week 3", "Week 4"],
      data: [8, 10, 13, 12]
    },
    week: {
      categories: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
      data: [2, 4, 3, 5, 6, 4, 5]
    }
  };

  // -----------------------------
  // ApexChart Options
  // -----------------------------
  const options = {
    chart: {
      type: "area",
      height: 350,
      toolbar: { show: false }
    },
    dataLabels: { enabled: false },
    stroke: {
      curve: 'smooth',
      width: 3,
      colors: ["#143347"]
    },
    fill: {
      type: "gradient",
      gradient: {
        shadeIntensity: 1,
        opacityFrom: 0.4,
        opacityTo: 0,
      }
    },
    markers: {
      size: 6,
      colors: ["#fff"],
      strokeColors: "#143347",
      strokeWidth: 3
    },
    xaxis: {
      categories: dataSets.year.categories,
      labels: { style: { colors: "#626262" } }
    },
    yaxis: {
      labels: { style: { colors: "#626262" } }
    },
    series: [{
      name: "Bookings",
      data: dataSets.year.data
    }]
  };

  // Render Chart
  let chart = new ApexCharts(document.querySelector("#monthlyBookingChart"), options);
  chart.render();

  // -----------------------------
  // Filter Change Listener
  // -----------------------------
  document.querySelectorAll("input[name='chartFilter']").forEach(radio => {
    radio.addEventListener("change", function () {
      let selected = this.value;

      chart.updateOptions({
        xaxis: { categories: dataSets[selected].categories }
      });

      chart.updateSeries([
        { data: dataSets[selected].data }
      ]);
    });
  });

});

// earing
document.addEventListener("DOMContentLoaded", function () {

    // -------------------------------------------
    // Earning Data Sets
    // -------------------------------------------
    const earningData = {
        year: {
            categories: ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct"],
            data: [800, 1600, 2200, 2000, 1800, 2600, 3000]
        },
        month: {
            categories: ["Week 1", "Week 2", "Week 3", "Week 4"],
            data: [600, 850, 900, 1100]
        },
        week: {
            categories: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
            data: [120, 140, 110, 180, 210, 200, 250]
        }
    };

    // -------------------------------------------
    // Chart Options
    // -------------------------------------------
    const earningOptions = {
        chart: {
            type: "area",
            height: 350,
            toolbar: { show: false }
        },

        stroke: {
            curve: "smooth",
            width: 2,
            colors: ["#143347"]
        },

        fill: {
            type: "gradient",
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.4,
                opacityTo: 0,
                stops: [0, 100]
            }
        },

        dataLabels: { enabled: false },

        markers: {
            size: 0
        },

        xaxis: {
            categories: earningData.year.categories,
            labels: { style: { colors: "#666" } }
        },

        yaxis: {
            labels: {
                formatter: value => "$" + value.toLocaleString(),
                style: { colors: "#666" }
            }
        },

        series: [{
            name: "Earning",
            data: earningData.year.data
        }]
    };

    // Render Chart
    let earningChart = new ApexCharts(document.querySelector("#earningChart"), earningOptions);
    earningChart.render();

    // -------------------------------------------
    // Filter Listener
    // -------------------------------------------
    document.querySelectorAll("input[name='earningFilter']").forEach((btn) => {
        btn.addEventListener("change", function () {
            let type = this.value;

            earningChart.updateOptions({
                xaxis: {
                    categories: earningData[type].categories
                }
            });

            earningChart.updateSeries([
                { data: earningData[type].data }
            ]);
        });
    });

});

</script>
@endpush
