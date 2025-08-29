@extends('template')

@section('content')
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Dashboard</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <!-- Menu Items Card -->
        <div class="col-lg-4 col-6">
          <div class="small-box bg-info">
            <div class="inner">
              <h3>{{ $menuItemCount }}</h3>
              <p>Menu Items</p>
            </div>
            <div class="icon">
              <i class="fas fa-utensils"></i>
            </div>
            <a href="{{ route('admin.menu.index') }}" class="small-box-footer">More info <i
                class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Today's Reservations Card -->
        <div class="col-lg-4 col-6">
          <div class="small-box bg-success">
            <div class="inner">
              <h3>{{ $todayReservations }}</h3>
              <p>Today's Reservations</p>
            </div>
            <div class="icon">
              <i class="fas fa-calendar-day"></i>
            </div>
            <a href="{{ route('admin.reservations.index') }}" class="small-box-footer">More info <i
                class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Monthly Reservations Card -->
        <div class="col-lg-4 col-6">
          <div class="small-box bg-warning">
            <div class="inner">
              <h3>{{ $monthlyReservations }}</h3>
              <p>Monthly Reservations</p>
            </div>
            <div class="icon">
              <i class="fas fa-calendar-alt"></i>
            </div>
            <a href="{{ route('admin.reservations.index') }}" class="small-box-footer">More info <i
                class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>

      <!-- Chart Section -->
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Reservations Last 7 Days</h3>
            </div>
            <div class="card-body">
              <div class="chart">
                <canvas id="reservationsChart"
                  style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@section('scripts')
  <!-- ChartJS -->
  <script src="{{ asset('adminlte/plugins/chart.js/Chart.min.js') }}"></script>

  <script>
    $(function() {
      // Get context with jQuery - using jQuery's .get() method.
      var reservationsChartCanvas = $('#reservationsChart').get(0).getContext('2d');

      var reservationsChartData = {
        labels: @json($reservationsData['labels']),
        datasets: [{
          label: 'Reservations',
          backgroundColor: 'rgba(60,141,188,0.9)',
          borderColor: 'rgba(60,141,188,0.8)',
          pointRadius: false,
          pointColor: '#3b8bba',
          pointStrokeColor: 'rgba(60,141,188,1)',
          pointHighlightFill: '#fff',
          pointHighlightStroke: 'rgba(60,141,188,1)',
          data: @json($reservationsData['data'])
        }]
      };

      var reservationsChartOptions = {
        maintainAspectRatio: false,
        responsive: true,
        legend: {
          display: false
        },
        scales: {
          xAxes: [{
            gridLines: {
              display: false
            }
          }],
          yAxes: [{
            gridLines: {
              display: false
            },
            ticks: {
              beginAtZero: true,
              stepSize: 1
            }
          }]
        }
      };

      // Create the chart
      new Chart(reservationsChartCanvas, {
        type: 'bar',
        data: reservationsChartData,
        options: reservationsChartOptions
      });
    });
  </script>
@endsection
