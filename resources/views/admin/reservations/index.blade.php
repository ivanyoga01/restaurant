@extends('template')

@section('content')
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Daftar Reservasi</h1>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <table id="menuTable" class="table table-bordered table-hover">
            <thead>
              <tr>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Jumlah Tamu</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($reservations as $reservation)
                <tr>
                  <td>{{ $reservation->name }}</td>
                  <td>{{ $reservation->reservation_date->format('d M Y') }}</td>
                  <td>{{ $reservation->reservation_time->format('H:i') }}</td>
                  <td>{{ $reservation->guest_count }}</td>
                  <td>
                    <span
                      class="badge
                                    @if ($reservation->status == 'confirmed') bg-success
                                    @elseif($reservation->status == 'pending') bg-warning text-dark
                                    @elseif($reservation->status == 'cancelled') bg-danger
                                    @else bg-info @endif">
                      {{ ucfirst($reservation->status) }}
                    </span>
                  </td>
                  <td>
                    <div class="btn-group">
                      <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-toggle="dropdown">
                        Ubah Status
                      </button>
                      <div class="dropdown-menu">
                        <form action="{{ route('admin.reservations.update-status', $reservation->id) }}" method="POST">
                          @csrf
                          <button type="submit" name="status" value="pending" class="dropdown-item">Pending</button>
                          <button type="submit" name="status" value="confirmed" class="dropdown-item">Confirmed</button>
                          <button type="submit" name="status" value="cancelled" class="dropdown-item">Cancelled</button>
                          <button type="submit" name="status" value="completed" class="dropdown-item">Completed</button>
                        </form>
                      </div>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
@endsection

@section('scripts')
  @if (session('success'))
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
          icon: 'success',
          title: 'Sukses!',
          text: "{{ session('success') }}",
          confirmButtonColor: '#3085d6',
          confirmButtonText: 'OK'
        });
      });
    </script>
  @endif
  <script>
    $(function() {
      $("#menuTable").DataTable();
    });
  </script>
@endsection
