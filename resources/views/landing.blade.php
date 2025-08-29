<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Warung Makan Cek Mar - Pengalaman Kuliner Terbaik</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .hero-section {
      background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80');
      background-size: cover;
      background-position: center;
      height: 100vh;
      color: white;
      display: flex;
      align-items: center;
    }

    .menu-card {
      transition: transform 0.3s;
    }

    .menu-card:hover {
      transform: translateY(-10px);
    }

    .testimonial-img {
      width: 80px;
      height: 80px;
      object-fit: cover;
    }

    footer {
      background-color: #212529;
      color: white;
    }
  </style>
</head>

<body>
  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="#">Warung Makan Cek Mar</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link active" href="#home">Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#about">Tentang Kami</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#menu">Menu</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#testimonials">Testimoni</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#contact">Kontak</a>
          </li>
          <li class="nav-item ms-2">
            <a class="btn btn-outline-warning" href="#reservation">Reservasi</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-section" id="home">
    <div class="container text-center">
      <h1 class="display-3 fw-bold mb-4">Nikmati Kelezatan Kuliner Nusantara</h1>
      <p class="lead mb-5">Setiap hidangan adalah cerita, setiap makanan menjadi kenangan</p>
      <div>
        <a href="#menu" class="btn btn-warning btn-lg me-2">Lihat Menu</a>
        <a href="#reservation" class="btn btn-outline-light btn-lg">Pesan Meja</a>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section class="py-5 bg-light" id="about">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
          <img
            src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1374&q=80"
            alt="Interior Restoran" class="img-fluid rounded">
        </div>
        <div class="col-lg-6">
          <h2 class="fw-bold mb-4">Tentang Kami</h2>
          <p class="lead">Didirikan pada tahun 2010, Warung Makan Cek Mar telah menyajikan hidangan lezat yang
            terinspirasi dari kuliner nusantara dengan sentuhan modern.</p>
          <p>Koki kami, dengan pengalaman lebih dari 20 tahun, menciptakan menu musiman yang menampilkan bahan-bahan
            terbaik dari petani lokal dan pemasok terpercaya.</p>
          <p>Kami percaya pada konsep makan berkelanjutan tanpa mengorbankan cita rasa atau kualitas. Setiap hidangan
            disiapkan dengan penuh passion dan perhatian pada detail.</p>
          <a href="#menu" class="btn btn-warning mt-3">Jelajahi Menu Kami</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Menu Section -->
  <section class="py-5" id="menu">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="fw-bold">Hidangan Spesial Kami</h2>
        <p class="lead text-muted">Pilihan hidangan terbaik kami</p>
      </div>

      <div class="row g-4">
        @foreach ($featuredItems as $item)
          <div class="col-md-6 col-lg-3">
            <div class="card menu-card h-100">
              <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top" alt="{{ $item->name }}">
              <div class="card-body">
                <h5 class="card-title">{{ $item->name }}</h5>
                <p class="card-text">{{ $item->description }}</p>
                <span class="fw-bold text-warning">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <div class="text-center mt-5">
        <a href="{{ route('menu.full') }}" class="btn btn-outline-dark">Lihat Menu Lengkap</a>
      </div>
    </div>
  </section>

  <!-- Testimonials -->
  <section class="py-5 bg-light" id="testimonials">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="fw-bold">Apa Kata Pelanggan Kami</h2>
        <p class="lead text-muted">Testimoni dari pelanggan yang puas</p>
      </div>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="card h-100">
            <div class="card-body text-center p-4">
              <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Pelanggan"
                class="rounded-circle testimonial-img mb-3">
              <h5 class="card-title">Dewi Lestari</h5>
              <div class="text-warning mb-3">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              </div>
              <p class="card-text">"Sapi lada hitamnya dimasak dengan sempurna, dan pelayanannya sangat baik. Pasti
                akan kembali lagi!"</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card h-100">
            <div class="card-body text-center p-4">
              <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Pelanggan"
                class="rounded-circle testimonial-img mb-3">
              <h5 class="card-title">Budi Santoso</h5>
              <div class="text-warning mb-3">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
              </div>
              <p class="card-text">"Mie Acehnya benar-benar istimewa! Rekomendasi minuman dari pelayannya juga tepat."
              </p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card h-100">
            <div class="card-body text-center p-4">
              <img src="https://randomuser.me/api/portraits/women/63.jpg" alt="Pelanggan"
                class="rounded-circle testimonial-img mb-3">
              <h5 class="card-title">Anita Wijaya</h5>
              <div class="text-warning mb-3">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              </div>
              <p class="card-text">"Suasana restorannya nyaman dan makanannya enak. Es campurnya jadi penutup yang
                sempurna."</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Reservation Section -->
  <section class="py-5" id="reservation">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card shadow">
            <div class="card-body p-5">
              <h2 class="fw-bold text-center mb-4">Reservasi Meja</h2>
              <form action="{{ route('reservations.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" id="name" required>
                  </div>
                  <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" id="email" required>
                  </div>
                  <div class="col-md-6">
                    <label for="phone" class="form-label">Nomor Telepon</label>
                    <input type="tel" name="phone" class="form-control" id="phone" required>
                  </div>
                  <div class="col-md-6">
                    <label for="guest_count" class="form-label">Jumlah Tamu</label>
                    <select class="form-select" name="guest_count" id="guest_count" required>
                      <option value="1">1 Orang</option>
                      <option value="2">2 Orang</option>
                      <option value="3">3 Orang</option>
                      <option value="4">4 Orang</option>
                      <option value="5">5+ Orang</option>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label for="reservation_date" class="form-label">Tanggal</label>
                    <input type="date" name="reservation_date" class="form-control" id="reservation_date"
                      required>
                  </div>
                  <div class="col-md-6">
                    <label for="reservation_time" class="form-label">Waktu</label>
                    <input type="time" name="reservation_time" class="form-control" id="reservation_time"
                      required>
                  </div>
                  <div class="col-12">
                    <label for="special_request" class="form-label">Permintaan Khusus</label>
                    <textarea class="form-control" name="special_request" id="special_request" rows="3"></textarea>
                  </div>
                  <div class="col-12 text-center mt-4">
                    <button type="submit" class="btn btn-warning btn-lg px-5">Pesan Sekarang</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section class="py-5 bg-light" id="contact">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 mb-4 mb-lg-0">
          <h3 class="fw-bold mb-4">Hubungi Kami</h3>
          <p><i class="fas fa-map-marker-alt me-2 text-warning"></i> Jl. Kuliner No. 123, Jakarta Selatan, 12345</p>
          <p><i class="fas fa-phone me-2 text-warning"></i> (021) 1234-5678</p>
          <p><i class="fas fa-envelope me-2 text-warning"></i> info@sarirasa.com</p>

          <h4 class="fw-bold mt-5 mb-3">Jam Operasional</h4>
          <p>Senin - Kamis: 10:00 - 22:00</p>
          <p>Jumat - Sabtu: 10:00 - 23:00</p>
          <p>Minggu: 09:00 - 21:00</p>
        </div>
        <div class="col-lg-8">
          <div class="map-responsive">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.82256131476895!3d-6.208741395493371!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta%20Selatan%2C%20Kota%20Jakarta%20Selatan%2C%20Daerah%20Khusus%20Ibukota%20Jakarta!5e0!3m2!1sid!2sid!4v1621234567890!5m2!1sid!2sid"
              width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="py-5">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 mb-4 mb-lg-0">
          <h4 class="fw-bold mb-4">Warung Makan Cek Mar</h4>
          <p>Pengalaman makan terbaik dengan cita rasa nusantara dan bahan-bahan berkualitas.</p>
          <div class="social-icons mt-4">
            <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
            <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
            <a href="#" class="text-white"><i class="fab fa-whatsapp"></i></a>
          </div>
        </div>
        <div class="col-lg-4 mb-4 mb-lg-0">
          <h5 class="fw-bold mb-4">Tautan Cepat</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="#home" class="text-white text-decoration-none">Beranda</a></li>
            <li class="mb-2"><a href="#about" class="text-white text-decoration-none">Tentang Kami</a></li>
            <li class="mb-2"><a href="#menu" class="text-white text-decoration-none">Menu</a></li>
            <li class="mb-2"><a href="#testimonials" class="text-white text-decoration-none">Testimoni</a></li>
            <li><a href="#contact" class="text-white text-decoration-none">Kontak</a></li>
          </ul>
        </div>
        <div class="col-lg-4">
          <h5 class="fw-bold mb-4">Kontak Kami</h5>
          <p><i class="fas fa-map-marker-alt me-2"></i> Jl. Kuliner No. 123, Jakarta</p>
          <p><i class="fas fa-phone me-2"></i> (021) 1234-5678</p>
          <p><i class="fas fa-envelope me-2"></i> info@cekmar.com</p>
        </div>
      </div>
      <hr class="my-5 bg-secondary">
      <div class="text-center">
        <p class="mb-0">&copy; 2023 Warung Makan Cek Mar. Semua hak dilindungi.</p>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  @if (session('success'))
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      Swal.fire({
        icon: 'success',
        title: 'Sukses!',
        text: "{{ session('success') }}",
        confirmButtonColor: '#ffc107',
        confirmButtonText: 'OK'
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById('reservation').scrollIntoView({
            behavior: 'smooth'
          });
        }
      });
    });
  </script>
  @endif
</body>

</html>
