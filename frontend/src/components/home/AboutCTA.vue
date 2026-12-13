<!-- Struktur utama UI komponen ini -->
<template>
  <section id="about" class="py-12 lg:py-16 bg-white">
    <div class="section-container">
      <div class="flex flex-col lg:flex-row items-center gap-10 lg:gap-16">
        <!-- Left - Image -->
        <div class="flex-1 relative" data-aos="fade-right">
          <div class="relative max-w-md mx-auto lg:mx-0">
            <div class="absolute -inset-3 bg-gradient-to-br from-primary/10 to-action/10 rounded-3xl blur-xl"></div>
            <img
              src="/images/hospital-exterior.webp"
              alt="RS Umum Rahman Rahim"
              class="relative z-10 w-full rounded-3xl object-cover shadow-lg"
            />
            <!-- Location badge -->
            <div class="absolute bottom-4 left-4 z-20 bg-white/95 backdrop-blur-sm rounded-xl px-4 py-2.5 shadow-md">
              <div class="flex items-center gap-2">
                <MapPin class="w-4 h-4 text-primary" />
                <div>
                  <span class="text-xs font-semibold text-dark block">RS Umum Rahman Rahim</span>
                  <span class="text-[10px] text-gray-text">Sidoarjo, Jawa Timur</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right - Content -->
        <div class="flex-1" data-aos="fade-left" data-aos-delay="200">
          <h2 class="text-2xl sm:text-3xl font-bold text-dark mb-4 leading-tight">
            Terhubung Lebih Dekat dengan Kami
          </h2>
          <p class="text-gray-text text-sm leading-relaxed mb-4">
            Sistem ARIA adalah wujud komitmen RS Umum Rahman Rahim untuk terus berinovasi dalam memberikan layanan kesehatan yang lebih baik, cepat, dan transparan bagi masyarakat Sidoarjo.
          </p>
          <p class="text-gray-text text-sm leading-relaxed mb-6">
            Kami memanfaatkan teknologi modern dengan sentuhan empati manusia (SS: Senyum, Sapa, Salam, Sopan, Santun) untuk memastikan pengalaman perawatan Anda tetap berdasarkan dialog hati tanpa membatasi jangkauan melalui digitalisasi hingga migas pemeliharaan.
          </p>
          <router-link
            to="/profil-rs"
            class="inline-block border-2 border-action text-action hover:bg-action hover:text-white font-medium px-5 py-2.5 rounded-lg text-sm transition-all duration-300 active:scale-95"
          >
            Pelajari Profil Lengkap RS
          </router-link>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
/*
 * KOMPONEN ABOUT CTA (Call To Action)
 * Seksi info singkat tentang RS dan tombol ajakan untuk melihat profil lengkap.
 */
import { MapPin } from 'lucide-vue-next'
</script>
