<!-- Struktur utama UI komponen ini -->
<template>
  <footer class="bg-primary text-white">
    <div class="section-container py-10 lg:py-12">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
        <!-- Brand -->
        <div>
          <div class="flex items-center gap-2.5 mb-4">
            <img src="/images/logo-rs.jpg" alt="Logo RS" class="h-8 w-8 rounded-full object-cover ring-2 ring-white/30" />
            <span class="font-bold text-base text-action">RS Umum Rahman Rahim</span>
          </div>
          <p class="text-white/70 text-sm leading-relaxed">
            Rumah Sakit Kelas D. Memberikan perawatan klinis lanjutan dengan presisi yang penuh empati.
          </p>
        </div>

        <!-- Sumber Daya Pasien -->
        <div>
          <h4 class="font-semibold text-base mb-4">Sumber Daya Pasien</h4>
          <ul class="space-y-2.5">
            <li><router-link to="/register" class="text-white/70 hover:text-white text-sm transition-colors duration-200">Portal Pasien ARIA</router-link></li>
            <li><a href="/#jadwal-poli" class="text-white/70 hover:text-white text-sm transition-colors duration-200">Jadwal Dokter</a></li>
            <li><a href="/#lokasi" class="text-white/70 hover:text-white text-sm transition-colors duration-200">Masukan & Pengaduan</a></li>
          </ul>
        </div>

        <!-- Hubungi Kami -->
        <div>
          <h4 class="font-semibold text-base mb-4">Hubungi Kami</h4>
          <ul class="space-y-2.5 text-sm text-white/70">
            <li>
              <a href="https://maps.google.com/?q=RS+Umum+Rahman+Rahim+Jl.+Raya+Saimbang,+Kebonagung,+Sukodono,+Sidoarjo,+Jawa+Timur" target="_blank" class="flex items-start gap-2 hover:text-white transition-colors duration-200 group">
                <MapPin class="w-4 h-4 mt-0.5 shrink-0 group-hover:text-action transition-colors" />
                <span>Jl. Raya Saimbang, Kebonagung, Sukodono, Sidoarjo, Jawa Timur</span>
              </a>
            </li>
            <li>
              <a href="tel:0318830010" class="flex items-center gap-2 hover:text-white transition-colors duration-200 group">
                <Phone class="w-4 h-4 shrink-0 group-hover:text-action transition-colors" />
                <span>031-8830010</span>
              </a>
            </li>
            <li>
              <a href="mailto:rahmanrahimrs@gmail.com" class="flex items-center gap-2 hover:text-white transition-colors duration-200 group">
                <Mail class="w-4 h-4 shrink-0 group-hover:text-action transition-colors" />
                <span>rahmanrahimrs@gmail.com</span>
              </a>
            </li>
          </ul>

          <div class="flex items-center gap-3 mt-4">
            <a href="https://www.instagram.com/rs.rahmanrahim/" target="_blank" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-action transition-colors text-white">
              <Instagram class="w-4 h-4" />
            </a>
            <a href="https://www.tiktok.com/@rsrahmanrahim" target="_blank" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-action transition-colors text-white">
              <Video class="w-4 h-4" />
            </a>
            <a href="https://www.youtube.com/channel/UCT6kQCtbrvYs9wmRhp62cWA" target="_blank" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-action transition-colors text-white">
              <Youtube class="w-4 h-4" />
            </a>
          </div>
        </div>

        <!-- Penting -->
        <div>
          <h4 class="font-semibold text-base mb-4">Penting</h4>
          <div class="space-y-3">
            <div class="flex items-center gap-2 text-sm text-action">
              <AlertCircle class="w-4 h-4" />
              <span class="font-medium">IGD 24 Jam</span>
            </div>
            <div class="border border-action/40 rounded-xl px-4 py-3">
              <span class="text-action text-xs font-medium block mb-0.5">Telepon Darurat</span>
              <span class="text-white font-semibold text-sm">031-8830010</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Bottom bar -->
      <div class="mt-10 pt-6 border-t border-white/15 text-center">
        <p class="text-white/50 text-xs">
          © 2026 RS Umum Rahman Rahim. Kesembuhan Anda Adalah Prioritas Kami.
        </p>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { MapPin, Phone, AlertCircle, Mail, Instagram, Video, Youtube } from 'lucide-vue-next'
</script>
