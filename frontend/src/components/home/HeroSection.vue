<!-- Struktur utama UI komponen ini -->
<template>
  <section id="hero" class="bg-mint pt-24 lg:pt-32 pb-8 lg:pb-12 overflow-hidden">
    <div class="section-container">
      <div class="flex flex-col lg:flex-row items-center gap-10 lg:gap-16">
        <!-- Left Content -->
        <div class="flex-1 text-center lg:text-left" data-aos="fade-right">
          <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-dark tracking-tight leading-tight mb-4">
            Antrean Rawat Jalan<br />
            Lebih Mudah dengan<br />
            <span class="text-primary">AIRA.</span>
          </h1>

          <p class="text-gray-text text-sm sm:text-base max-w-lg mx-auto lg:mx-0 leading-relaxed mb-6">
            Daftar dari rumah, pantau giliran secara real-time, dan hemat waktu Anda. Sistem antrean pintar dari RS Umum Rahman Rahim untuk kenyamanan pasien.
          </p>

          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
            <div
              v-for="(stat, i) in stats"
              :key="i"
              class="bg-white rounded-xl p-3 shadow-sm border border-light-border hover:border-action/20 transition-colors"
            >
              <span class="text-primary font-bold text-lg block leading-tight">{{ stat.value }}</span>
              <span class="text-gray-text text-[11px] font-medium uppercase tracking-wide">{{ stat.label }}</span>
            </div>
          </div>

          <!-- CTA Buttons -->
          <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
            <a
              href="#footer"
              class="bg-action hover:bg-action-hover text-white font-medium px-6 py-3 rounded-lg text-sm transition-all shadow-sm flex items-center justify-center gap-2"
            >
              Hubungi Kami
            </a>
            <router-link
              to="/profil-rs"
              class="bg-white border border-light-border text-dark hover:bg-gray-50 font-medium px-6 py-3 rounded-lg text-sm transition-all shadow-sm flex items-center justify-center gap-2"
            >
              Tentang Kami
            </router-link>
          </div>
        </div>

        <!-- Right - Doctor Image -->
        <div class="flex-1 relative" data-aos="fade-left" data-aos-delay="200">
          <div class="relative max-w-md mx-auto">
            <!-- Background decoration -->
            <div class="absolute -inset-4 bg-gradient-to-br from-action/20 to-primary/10 rounded-3xl blur-2xl"></div>
            
            <!-- Doctor image -->
            <img
              src="/images/doctor-hero.webp"
              alt="Dokter RS Umum Rahman Rahim"
              class="relative z-10 w-full rounded-3xl object-cover"
            />

            <!-- Queue Card Overlay -->
            <div class="absolute bottom-6 right-0 sm:-right-4 z-20 bg-white rounded-2xl shadow-xl p-4 animate-float" data-aos="zoom-in" data-aos-delay="500">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-mint rounded-xl flex items-center justify-center">
                  <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2M15 11v2M15 17v2M5 5h14a2 2 0 012 2v3a2 2 0 000 4v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3a2 2 0 000-4V7a2 2 0 012-2z"/></svg>
                </div>
                <div>
                  <span class="text-xs text-gray-text block">Penggiliran Antrean</span>
                  <span class="text-primary font-bold text-xl">A-024</span>
                  <span class="ml-1 text-xs text-action font-medium">Sedang ▶</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
/*
 * KOMPONEN HERO SECTION
 * Ini adalah bagian paling atas dari Landing Page (Banner Utama).
 * Menampilkan teks ajakan, gambar dokter, dan kartu antrean animasi.
 */
import { HomeController } from '../../controllers/HomeController.js'

// TODO (Backend): Jika angka statistik di banner (seperti '15k+ Pasien') mau dinamis,
// ganti pemanggilan fungsi ini dengan fetch ke endpoint statistik RS.
const stats = HomeController.getStats()
</script>
