<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Warung Makan Cek Mar')</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .hero-section-small {
      background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80');
      background-size: cover;
      background-position: center;
      padding: 100px 0;
      color: white;
    }

    .menu-card {
      transition: transform 0.3s;
      border: none;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
    }

    .menu-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    .pagination .page-item.active .page-link {
      background-color: #ffc107;
      border-color: #ffc107;
      color: #000;
    }

    .pagination .page-link {
      color: #ffc107;
    }
  </style>
</head>

<body>
  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="{{ route('home') }}">Warung Makan Cek Mar</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="{{ route('home') }}#home">Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('home') }}#about">Tentang Kami</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="{{ route('menu.full') }}">Menu</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('home') }}#testimonials">Testimoni</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('home') }}#contact">Kontak</a>
          </li>
          <li class="nav-item ms-2">
            <a class="btn btn-outline-warning" href="{{ route('home') }}#reservation">Reservasi</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <main style="padding-top: 56px;">
    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="py-5 bg-dark text-white">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 mb-4 mb-lg-0">
          <h4 class="fw-bold mb-4">Warung Makan Cek Mar</h4>
          <p>Pengalaman makan terbaik dengan cita rasa nusantara dan bahan-bahan berkualitas.</p>
        </div>
        <div class="col-lg-4 mb-4 mb-lg-0">
          <h5 class="fw-bold mb-4">Jam Operasional</h5>
          <p>Senin - Kamis: 10:00 - 22:00</p>
          <p>Jumat - Sabtu: 10:00 - 23:00</p>
          <p>Minggu: 09:00 - 21:00</p>
        </div>
        <div class="col-lg-4">
          <h5 class="fw-bold mb-4">Kontak Kami</h5>
          <p><i class="fas fa-map-marker-alt me-2"></i> Jl. Kuliner No. 123, Jakarta</p>
          <p><i class="fas fa-phone me-2"></i> (021) 1234-5678</p>
          <p><i class="fas fa-envelope me-2"></i> info@cekmar.com</p>
        </div>
      </div>
      <hr class="my-4 bg-secondary">
      <div class="text-center">
        <p class="mb-0">&copy; {{ date('Y') }} Warung Makan Cek Mar. Semua hak dilindungi.</p>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
