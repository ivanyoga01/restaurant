@extends('template')

@section('content')
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Menu Items</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Menu Items</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fcol-lg-4luid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">List of Menu Items</h3>
              <div class="card-tools">
                <a href="{{ route('admin.menu.create') }}" class="btn btn-primary btn-sm">
                  <i class="fas fa-plus"></i> Add New Menu
                </a>
              </div>
            </div>
            <div class="card-body">
              <table id="menuTable" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Featured</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($menuItems as $item)
                    <tr>
                      <td>
                        @if ($item->image)
                          <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" width="50"
                            class="img-thumbnail">
                        @else
                          <span class="text-muted">No Image</span>
                        @endif
                      </td>
                      <td>{{ $item->name }}</td>
                      <td>{{ Str::limit($item->description, 50) }}</td>
                      <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                      <td>
                        @if ($item->is_featured)
                          <span class="badge badge-success">Yes</span>
                        @else
                          <span class="badge badge-secondary">No</span>
                        @endif
                      </td>
                      <td>
                        <a href="{{ route('admin.menu.edit', $item->id) }}" class="btn btn-sm btn-warning">
                          <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.menu.destroy', $item->id) }}" method="POST"
                          style="display: inline-block;">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash"></i>
                          </button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@section('scripts')
  <script>
    $(function() {
      $("#menuTable").DataTable();
    });
  </script>
@endsection
