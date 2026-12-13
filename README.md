# AIRA (Antrean Instan Rawat Jalan)

## English Summary

AIRA is a digital outpatient queue-management system for healthcare facilities, developed as a Software Engineering course final project based on a Software Requirements Specification (SRS). It serves patients, nurses, doctors, and administrators through role-based dashboards for virtual queue registration, real-time queue tracking, clinic queue management, patient records, prescriptions, and reporting. The frontend is built with Vue 3, Vite, and Tailwind CSS, backed by a Laravel API with a MySQL database schema.


**Software Requirements Specification (SRS) Implementation**  
**Prepared by: Kelompok 5**
- Rafli Khiyanuran Bazhari
- Developer
- Aslih Maulana Syadat
- Zakaria Mujur Prasetyo

---

AIRA adalah sistem manajemen antrean digital berbasis web dan mobile yang dirancang khusus untuk lingkungan pelayanan rawat jalan. Repositori ini berisi _frontend_ dari aplikasi AIRA yang dibangun menggunakan **Vue 3, Vite, dan Tailwind CSS**.

## Cakupan Modul (Role Pengguna)
Sistem ini memiliki beberapa dasbor berdasarkan hak akses sesuai dokumen SRS:
- **Pasien:** Mengambil antrean virtual, melacak posisi antrean secara real-time, dan melihat riwayat kunjungan.
- **Perawat:** Pendaftaran pasien rawat jalan, pengelolaan antrean per poli, verifikasi pendaftaran online, dan menampilkan *display* antrean.
- **Dokter:** Memantau daftar antrean pasien secara real-time, memanggil pasien, menginput rekam medis (SOAP), dan memberi resep.
- **Admin:** Manajemen user (CRUD dokter, perawat), manajemen data poli, pengaturan jadwal, dan konfigurasi sistem (jam operasional, batas antrean).

## Petunjuk untuk Backend Developer
Untuk mempermudah integrasi dengan _backend_ (Node.js/PHP/Lainnya) dan _database_ (PostgreSQL/MySQL):

1. **Akses Akun Demo:**
   Terdapat fitur "Login Cepat" di halaman **Login (`src/views/LoginPage.vue`)**. Tombol akses demo tersedia untuk setiap _role_.
   - **Tugas Backend:** Buatlah _endpoint_ autentikasi (`/api/login`) yang merespons dengan _token_ dan data _role_ pengguna. Hubungkan fungsi `handleLogin()` ke _database_ sungguhan, lalu hapus rute statis demo.

2. **Komentar File Halaman (Pages):**
   Setiap _file_ halaman (`.vue`) telah diberikan komentar penjelasan bertajuk `[CATATAN UNTUK BACKEND DEVELOPER]`. Silakan baca komentar tersebut untuk memahami data apa yang harus disuplai via API.

3. **Struktur Data:**
   Ganti variabel-variabel data _dummy_ statis di dalam komponen dengan pemanggilan `fetch` atau `axios` ke REST API Anda.

## Cara Menjalankan Project (Frontend)
1. Pastikan Anda sudah menginstal **Node.js**.
2. Buka terminal, arahkan ke folder project ini.
3. Instal semua depedensi:
   ```bash
   npm install
   ```
4. Jalankan mode pengembangan (_development_):
   ```bash
   npm run dev
   ```
5. Buka tautan lokal yang muncul (biasanya `http://localhost:5173`).

## Proses Build (Production)
```bash
npm run build
```
File siap-_deploy_ akan dihasilkan di dalam folder `dist/`.

## Fitur yang Masih Kurang (Berdasarkan Dokumen SRS)
Meskipun antarmuka (UI) telah dibangun secara komprehensif, beberapa fitur belum diimplementasikan sepenuhnya di sisi _frontend_ maupun _backend_:

1. **Pendaftaran via Scan QR Code & Tiket Fisik (FR-02, FR-17):**
   Sistem saat ini belum memiliki kapabilitas _generate_ QR Code secara riil dari sisi server yang bisa dicetak dan di-scan oleh pasien untuk konfirmasi kehadiran.
2. **Sistem Notifikasi Push & SMS:**
   Belum ada integrasi dengan SMS Gateway atau Push Notification (seperti Firebase Cloud Messaging) untuk memberi tahu pasien saat gilirannya tiba.
3. **Pencatatan Pemeriksaan Medis (SOAP) & Pengiriman Resep ke Farmasi (FR-07, FR-09, FR-10):**
   Dasbor dokter saat ini lebih difokuskan pada manajemen antrean. Form _input_ medis (SOAP) yang terperinci dan fitur _bridging_ data resep langsung ke unit farmasi belum tersedia.
4. **Display Antrean ke Layar TV / Monitor Publik:**
   Meskipun komponen `LiveMonitor.vue` sudah ada, mekanisme teknis untuk memproyeksikan tampilan tersebut ke layar sekunder secara independen (tanpa intervensi manual) membutuhkan sinkronisasi _real-time_ (WebSocket) dari sisi backend yang saat ini belum dibuat.
5. **Dashboard Statistik Global & Ekspor Laporan (FR-15, FR-16):**
   Halaman laporan untuk admin (grafik kunjungan harian, poli tersibuk) belum dibuat UI-nya. Fitur _export_ data ke PDF/Excel juga belum tersedia.
6. **Integrasi Backend, Database, dan WebSocket (NFR-08):**
   Seluruh data antrean, jadwal dokter, dan status login masih menggunakan _mock data_ statis. Sistem _real-time_ (WebSocket) belum terhubung secara fungsional.

---

## Galeri & Tampilan UI

Berikut adalah gambaran antarmuka (UI) dari sistem AIRA yang siap untuk diintegrasikan:

### 1. Halaman Publik & Pendaftaran
- **Beranda (Landing Page):**
  <img src="./fix-page-created/landing-page.png" width="800" alt="Landing Page">
- **Profil RS:**
  <img src="./fix-page-created/profil-rs.png" width="800" alt="Profil RS">
- **Pendaftaran Pasien:**
  <img src="./fix-page-created/user-register.png" width="800" alt="Register">
- **Login:**
  <img src="./fix-page-created/user-login.png" width="800" alt="Login">

### 2. Portal Pasien (Dashboard)
- **Dashboard Utama:**
  <img src="./fix-page-created/dashboard-user-pasien.png" width="800" alt="Dashboard Pasien">
- **Antrean Saya:**
  <img src="./fix-page-created/dashboard-antrean.png" width="800" alt="Antrean Pasien">
- **Jadwal Dokter:**
  <img src="./fix-page-created/dashboard-jadwal.png" width="800" alt="Jadwal Dokter">
- **Pusat Edukasi Kesehatan:**
  <img src="./fix-page-created/dashboard-edukasi.png" width="800" alt="Edukasi">
- **Profil Saya:**
  <img src="./fix-page-created/dashboard-profil.png" width="800" alt="Profil Pasien">

---

## License

All Rights Reserved — see [LICENSE](./LICENSE). This repository is shared for portfolio viewing and evaluation only; reuse requires prior written permission from the AIRA team.

