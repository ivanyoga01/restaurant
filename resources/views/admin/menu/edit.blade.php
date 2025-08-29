@extends('template')

@section('content')
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Edit Menu Item</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.menu.index') }}">Menu Items</a></li>
            <li class="breadcrumb-item active">Edit</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form action="{{ route('admin.menu.update', $menuItem->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
              <label for="name">Name</label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                value="{{ old('name', $menuItem->name) }}" required>
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="form-group">
              <label for="description">Description</label>
              <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                rows="3" required>{{ old('description', $menuItem->description) }}</textarea>
              @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="form-group">
              <label for="price">Price</label>
              <input type="number" class="form-control @error('price') is-invalid @enderror" id="price"
                name="price" min="0" step="1000" value="{{ old('price', $menuItem->price) }}" required>
              @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="form-group">
              <label for="image">Current Image</label>
              @if ($menuItem->image)
                <img src="{{ asset('storage/' . $menuItem->image) }}" alt="{{ $menuItem->name }}" width="200"
                  class="d-block mb-2">
              @endif
              <div class="custom-file">
                <input type="file" class="custom-file-input @error('image') is-invalid @enderror" id="image"
                  name="image">
                <label class="custom-file-label" for="image">Choose new image (leave blank to keep current)</label>
              </div>
              @error('image')
                <div class="text-danger small mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="form-group">
              <div class="custom-control custom-switch">
                <input type="checkbox" name="is_featured" class="custom-control-input" id="featuredSwitch"
                  {{ old('is_featured', $menuItem->is_featured) ? 'checked' : '' }}>
                <label class="custom-control-label" for="featuredSwitch">Featured Item</label>
              </div>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary">Cancel</a>
          </form>
        </div>
      </div>
    </div>
  </section>
@endsection

@section('scripts')
  <script>
    // Update file input label
    $('.custom-file-input').on('change', function() {
      let fileName = $(this).val().split('\\').pop();
      $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });
  </script>
@endsection
