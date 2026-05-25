# ROASTRA - Premium Coffee Shop Application

ROASTRA adalah aplikasi pemesanan dan pengiriman kopi premium berbasis web yang dibangun dengan framework **Laravel 13**. Aplikasi ini dirancang dengan estetika visual mewah bertema gelap (*Dark Mode*) dengan aksen emas hangat (*Gold accents*), serta dilengkapi dengan sistem penanganan pesanan terintegrasi untuk tiga peran pengguna: **Pelanggan**, **Admin**, dan **Kurir**.

---

## 🚀 Fitur Utama

### 1. ☕ Sisi Pelanggan (Customer)
* **Katalog Menu Kopi**: Menelusuri menu kopi premium pilihan yang tersedia secara *real-time*.
* **Keranjang Belanja**: Menambahkan kopi, memperbarui kuantitas dengan tombol plus-minus yang rapat dan dinamis, serta menghapus item dari keranjang.
* **Keamanan Transaksi & Checkout**: Checkout pesanan dengan penguncian stok (`lockForUpdate`) untuk menghindari *race condition*.
* **Pilihan Metode Pemesanan**: Memilih metode **Pickup** (Ambil Sendiri) atau **Delivery** (Antar Kurir).
* **Unggah Bukti Pembayaran**: Melakukan konfirmasi pembayaran dengan mengunggah gambar bukti transfer.
* **Notifikasi Titik Merah (Pulsing Red Dot)**: Titik merah berkedip lembut di navigasi web dan mobile jika terdapat pesanan aktif yang sedang diproses.
* **Pelacakan Status Pengiriman**: Memantau status persiapan barista dan pengiriman kurir (disertai nama dan nomor telepon kurir yang ditugaskan).

### 2. 👑 Sisi Admin
* **Dashboard Ringkasan Toko**: Grafik dan statistik ringkas pendapatan, total pelanggan, jumlah produk, dan pesanan baru.
* **Pulsing Action Badge**: Jumlah pesanan yang butuh tindakan cepat (pesanan masuk baru, konfirmasi pembayaran, penugasan kurir) ditampilkan secara *real-time* di sidebar navigasi.
* **Konfirmasi Pembayaran**: Tinjauan bukti pembayaran manual pelanggan untuk disetujui (*confirm*) atau ditolak (*reject*).
* **Penugasan Kurir**: Memilih dan menugaskan kurir kafe untuk pesanan bertipe *Delivery*.
* **Kelola Produk & Pengguna**: Operasi CRUD produk menu kafe serta manajemen role pengguna (mengubah user biasa menjadi Admin atau Kurir).

### 3. 🛵 Sisi Kurir
* **Dashboard Tugas Pengiriman**: Melihat daftar antaran pesanan aktif khusus yang ditugaskan kepada kurir tersebut.
* **Manajemen Pengantaran**: Mengubah status pengantaran dari **Menunggu Kurir** ➔ **Sedang Diantar** ➔ **Terkirim**.
* **Pembaruan Otomatis**: Saat kurir menyelesaikan pengiriman (*Terkirim*), status utama pesanan otomatis di-update menjadi *Selesai* di sisi Admin maupun Pelanggan.

### 4. ✨ Peningkatan Visual Premium
* **Custom SweetAlert2 (Dark/Gold)**: Menggantikan seluruh dialog konfirmasi bawaan browser yang kaku menjadi *pop-up* estetik bertema gelap-emas secara global.
* **Ikon Vektor SVG**: Penggunaan ikon vektor kustom (seperti cangkir kopi minimalis dan sepeda motor kurir) menggantikan emoji grafis bawaan perangkat agar visual tetap tajam di segala resolusi.

---

## 🛠️ Tech Stack
* **Framework**: Laravel 13.x
* **Bahasa Pemrograman**: PHP 8.x
* **Database**: MySQL / SQLite
* **Frontend**: HTML5, Vanilla CSS (Custom styling), JavaScript (ES6)
* **Library Tambahan**: SweetAlert2 (melalui CDN)

---

## 💻 Panduan Instalasi Lokal

### Prasyarat
* PHP >= 8.2
* Composer
* Node.js & NPM

### Langkah-langkah
1. **Clone Repository**:
   ```bash
   git clone https://github.com/username/roastra.git
   cd roastra
   ```

2. **Instalasi Dependensi**:
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment**:
   * Salin file konfigurasi environment:
     ```bash
     cp .env.example .env
     ```
   * Buat database baru di MySQL/SQLite dan sesuaikan pengaturannya di file `.env`:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=roastra
     DB_USERNAME=root
     DB_PASSWORD=
     ```

4. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```

5. **Migrasi Database & Seeding**:
   * Jalankan migrasi tabel beserta data awal bawaan (Admin & Produk):
     ```bash
     php artisan migrate --seed
     ```

6. **Membuat Symlink Storage**:
   * Hubungkan direktori storage agar gambar produk dan bukti transfer dapat diakses publik:
     ```bash
     php artisan storage:link
     ```

7. **Jalankan Aplikasi**:
   * Jalankan local development server Laravel:
     ```bash
     php artisan serve
     ```
   * Jalankan Vite compiler:
     ```bash
     npm run dev
     ```
   * Buka browser dan akses aplikasi melalui `http://127.0.0.1:8000`.

---

## 🧪 Akun Uji Coba Default (Seeder)
* **Role**: Admin
* **Email**: `admin@roastra.com`
* **Password**: `password`

*Catatan: Akun untuk Pelanggan dapat dibuat langsung melalui halaman Register bawaan aplikasi. Untuk membuat akun Kurir, daftarkan akun baru via halaman Register terlebih dahulu, lalu login sebagai Admin untuk mengubah role akun tersebut menjadi **kurir** pada menu "Kelola Pengguna".*

---

## 📄 Panduan Pengujian API (Postman)
Untuk memudahkan pengujian endpoint backend (seperti autentikasi, cart, dan pesanan) di Postman tanpa terhalang token CSRF, Anda dapat merujuk pada file panduan pengujian terdedikasi berikut:
👉 **[postman_testing_guide.md](.system_generated/postman_testing_guide.md)** *(Telah dikonfigurasi pengecualian token CSRF sementara khusus untuk mempermudah proses testing).*
