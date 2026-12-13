# Analisis Kesenjangan (Gap Analysis) SRS vs Implementasi Saat Ini

Dokumen ini memuat rincian fitur-fitur dan kebutuhan berdasarkan dokumen **Software Requirements Specification (SRS) AIRA** yang **belum diimplementasikan** atau masih membutuhkan pengembangan lebih lanjut pada sistem saat ini (Frontend).

## 1. Modul Pendaftaran & Antrean
| Kode SRS | Fitur yang Kurang | Keterangan / Status Saat Ini |
| :--- | :--- | :--- |
| **FR-02** | Pembangkitan QR Code Pasien | Sistem belum bisa menghasilkan gambar QR Code secara otomatis setelah perawat menginput data pasien _walk-in_. |
| **FR-04** | Pembangkitan Nomor Antrean Otomatis | Nomor antrean belum di-_generate_ secara terpusat oleh server agar tidak terjadi duplikasi. Saat ini masih berupa _mock data_. |
| **FR-17** | Tiket Antrean Fisik / Digital | Belum ada antarmuka atau fungsi untuk mencetak tiket antrean yang memuat QR Code. |
| **FR-18** | Pembatalan / *Skip* Antrean | Tombol untuk dokter men-_skip_ pasien (jika tidak hadir) atau perawat membatalkan antrean belum berfungsi secara logika. |

## 2. Modul Pemeriksaan (Perawat & Dokter)
| Kode SRS | Fitur yang Kurang | Keterangan / Status Saat Ini |
| :--- | :--- | :--- |
| **FR-07** | Pencatatan Skrining Awal (Perawat) | Belum ada UI _form_ bagi perawat untuk menginput tekanan darah, suhu tubuh, dan keluhan awal sebelum pasien masuk ke ruang dokter. |
| **FR-08** | Tampilan Detail Skrining (Dokter) | Dasbor dokter belum menampilkan detail data skrining pasien dari perawat. |
| **FR-09** | Pencatatan Medis / SOAP (Dokter) | Belum ada antarmuka (UI) _form_ bagi dokter untuk menginput Rekam Medis (Subjective, Objective, Assessment, Plan). |
| **FR-10** | Pengiriman Resep ke Farmasi | Belum ada modul/UI input resep oleh dokter dan _bridging_ data ke unit farmasi. |
| **FR-11** | Riwayat Kunjungan Pasien | Belum ada halaman yang menampilkan riwayat rekam medis dan pengobatan pasien terdahulu. |

## 3. Modul Manajemen Sistem (Super Admin)
| Kode SRS | Fitur yang Kurang | Keterangan / Status Saat Ini |
| :--- | :--- | :--- |
| **FR-12** | Manajemen Pengguna (CRUD User) | Belum ada antarmuka Admin untuk Tambah/Ubah/Hapus akun Dokter dan Perawat. |
| **FR-13** | Manajemen Data Poli (CRUD Poli) | Belum ada antarmuka Admin untuk mengatur nama poli, kode, dan lokasi lantai. |
| **FR-14** | Konfigurasi Sistem Operasional | Belum ada panel kontrol untuk mengatur batas kuota antrean harian dan jam operasional fasilitas kesehatan. |
| **FR-15** | Dashboard Statistik Global | Belum ada halaman analitik yang menampilkan grafik kunjungan, total pasien, dan poli tersibuk. |
| **FR-16** | Export Laporan Bulanan | Fitur untuk mengunduh rekap data antrean ke format PDF / Excel belum tersedia. |

## 4. Kebutuhan Non-Fungsional & Infrastruktur
| Kode SRS | Fitur yang Kurang | Keterangan / Status Saat Ini |
| :--- | :--- | :--- |
| **NFR-08** | Sinkronisasi _Real-Time_ (WebSocket) | Aplikasi belum terhubung dengan _socket_ server. Pembaruan status (Dipanggil, Selesai) belum _real-time_ antar *device*. |
| **-** | Notifikasi SMS / Push Notification | Sesuai _Product Scope_ di SRS, sistem belum terintegrasi dengan SMS Gateway atau Push Notif. |
| **-** | Mode Display Layar TV Penuh | Belum ada rute khusus (misal `/display`) yang didesain _fullscreen_ murni tanpa menu navigasi untuk diproyeksikan ke TV Ruang Tunggu. |
| **-** | Backend & Database Relasional | Seluruh sistem saat ini berjalan di sisi klien (Frontend) dengan data _dummy_. Belum ada API backend dan PostgreSQL/MySQL sesungguhnya. |

---
**Rekomendasi Langkah Selanjutnya:**
1. Menyelesaikan pembuatan UI (Antarmuka) untuk fitur-fitur yang masih kosong seperti Form Skrining (Perawat), Form SOAP (Dokter), dan Dashboard CRUD (Admin).
2. Membangun halaman Display TV murni.
3. Menyerahkan _frontend_ ini kepada tim Backend Developer untuk mulai mengintegrasikan REST API dan WebSocket.
