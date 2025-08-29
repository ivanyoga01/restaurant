# 🍽️ Restaurant Management System

Sistem manajemen restaurant yang dibangun dengan Laravel 12 dan TailwindCSS. Aplikasi ini menyediakan fitur lengkap untuk mengelola menu, reservasi, dan administrasi restaurant.

## ✨ Fitur Utama

### 🏠 Frontend (Landing Page)
- **Halaman Utama**: Menampilkan menu unggulan dan informasi restaurant
- **Menu Lengkap**: Katalog semua menu dengan pagination
- **Sistem Reservasi**: Form booking meja dengan validasi lengkap
- **Responsive Design**: Tampilan yang optimal di semua perangkat

### 🔐 Admin Panel
- **Dashboard**: Overview statistik dan aktivitas restaurant
- **Manajemen Menu**: CRUD lengkap untuk menu items
  - Upload gambar menu
  - Set menu unggulan
  - Kelola harga dan deskripsi
- **Manajemen Reservasi**: 
  - Lihat semua reservasi
  - Update status reservasi (pending, confirmed, cancelled, completed)
  - Filter dan pencarian reservasi

### 🔒 Sistem Autentikasi
- Login/Logout untuk admin
- Middleware protection untuk area admin
- Session management

## 🛠️ Teknologi yang Digunakan

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: TailwindCSS 4.0, Vite
- **Database**: SQLite (dapat diganti dengan MySQL/PostgreSQL)
- **Authentication**: Laravel built-in auth
- **File Storage**: Laravel Storage (public disk)

## 📋 Persyaratan Sistem

- PHP >= 8.2
- Composer
- Node.js & NPM
- SQLite/MySQL/PostgreSQL

## 🚀 Instalasi

1. **Clone repository**
   ```bash
   git clone <repository-url>
   cd restaurant
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Setup environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Setup database**
   ```bash
   touch database/database.sqlite
   php artisan migrate
   ```

5. **Create storage link**
   ```bash
   php artisan storage:link
   ```

6. **Build assets**
   ```bash
   npm run build
   # atau untuk development
   npm run dev
   ```

7. **Jalankan server**
   ```bash
   php artisan serve
   ```

## 📊 Struktur Database

### Menu Items
- `id`, `name`, `description`, `price`
- `image` (path ke file gambar)
- `is_featured` (boolean untuk menu unggulan)
- `timestamps`

### Reservations
- `id`, `name`, `email`, `phone`
- `guest_count`, `reservation_date`, `reservation_time`
- `special_request`, `status`
- `timestamps`

### Users
- Tabel default Laravel untuk admin authentication

## 🎯 Penggunaan

### Untuk Pengunjung
1. Kunjungi halaman utama untuk melihat menu unggulan
2. Akses `/menu` untuk melihat semua menu
3. Buat reservasi melalui form yang tersedia

### Untuk Admin
1. Login melalui `/login`
2. Akses dashboard di `/admin/dashboard`
3. Kelola menu di `/admin/menu`
4. Kelola reservasi di `/admin/reservations`

## 🔧 Konfigurasi

### File Upload
Gambar menu disimpan di `storage/app/public/menu_images/`

### Status Reservasi
- `pending`: Menunggu konfirmasi
- `confirmed`: Dikonfirmasi
- `cancelled`: Dibatalkan
- `completed`: Selesai

## 🤝 Kontribusi

1. Fork repository
2. Buat feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## 📝 License

Project ini menggunakan [MIT license](https://opensource.org/licenses/MIT).

## 📞 Support

Jika ada pertanyaan atau masalah, silakan buat issue di repository ini.
