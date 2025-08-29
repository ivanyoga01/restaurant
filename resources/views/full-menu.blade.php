@extends('layouts.guest')

@section('content')
  <!-- Hero Section -->
  <section class="hero-section-small">
    <div class="container text-center">
      <h1 class="display-5 fw-bold mb-4">Menu Lengkap Kami</h1>
      <p class="lead mb-5">Jelajahi semua kelezatan yang kami tawarkan</p>
    </div>
  </section>

  <!-- Menu Section -->
  <section class="py-5 bg-light">
    <div class="container">
      <div class="row g-4">
        @foreach ($menuItems as $item)
          <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card menu-card h-100">
              <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top" alt="{{ $item->name }}"
                style="height: 200px; object-fit: cover;">
              <div class="card-body">
                <h5 class="card-title">{{ $item->name }}</h5>
                <p class="card-text">{{ Str::limit($item->description, 100) }}</p>
                <div class="d-flex justify-content-between align-items-center">
                  <span class="fw-bold text-warning">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                  @if ($item->is_featured)
                    <span class="badge bg-warning text-dark">Featured</span>
                  @endif
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <!-- Pagination -->
      <div class="d-flex justify-content-center mt-5">
        {{ $menuItems->links() }}
      </div>
    </div>
  </section>
@endsection
