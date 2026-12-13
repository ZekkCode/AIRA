<!-- Struktur utama UI komponen ini -->
<template>
  <section id="lokasi" class="py-12 lg:py-16 bg-mint">
    <div class="section-container">
      <SectionTitle data-aos="fade-up">Lokasi &amp; Kontak</SectionTitle>
      <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 mt-10">
        <div class="flex-1 space-y-5" data-aos="fade-right" data-aos-delay="100">
          <div class="flex items-start gap-3">
            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shrink-0">
              <MapPin class="w-5 h-5 text-primary" />
            </div>
            <div>
              <h4 class="font-semibold text-dark text-sm mb-1">Alamat Rumah Sakit</h4>
              <p class="text-gray-text text-sm">Jl. Raya Sambong, Kebonagung, Kec. Sukodono, Kabupaten Sidoarjo, Jawa Timur 61258</p>
            </div>
          </div>
          <div class="flex items-start gap-3">
            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shrink-0">
              <Phone class="w-5 h-5 text-primary" />
            </div>
            <div>
              <h4 class="font-semibold text-dark text-sm mb-1">Telepon &amp; IGD</h4>
              <p class="text-gray-text text-sm">031-8830000</p>
              <p class="text-gray-text text-xs">Layanan IGD buka 24 jam non-stop.</p>
            </div>
          </div>
          <div class="flex gap-3 pt-2">
            <a href="https://maps.app.goo.gl/354R18D82G1L7n5H7" target="_blank" class="bg-action hover:bg-action-hover text-white text-sm font-semibold px-4 py-2 rounded-lg transition-all duration-300 inline-flex items-center gap-1.5">
              <MapPin class="w-4 h-4" />
              Petunjuk Arah
            </a>
            <a href="https://wa.me/6281234567890" target="_blank" class="bg-white border border-light-border text-dark hover:bg-gray-50 text-sm font-semibold px-4 py-2 rounded-lg transition-all duration-300 inline-flex items-center gap-1.5">
              <MessageCircle class="w-4 h-4" />
              Hubungi CS
            </a>
          </div>
        </div>
        <div class="flex-1" data-aos="fade-left" data-aos-delay="200">
          <div class="bg-white rounded-2xl border border-light-border overflow-hidden shadow-sm h-64 lg:h-80 flex items-center justify-center">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.8!2d112.7!3d-7.4!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwMjQnMDAuMCJTIDExMsKwNDInMDAuMCJF!5e0!3m2!1sen!2sid!4v1"
              class="w-full h-full border-0"
              allowfullscreen=""
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
/*
 * KOMPONEN LOKASI & KONTAK
 * Seksi paling bawah sebelum footer. Menampilkan peta (Google Maps iframe)
 * dan detail kontak rumah sakit (Alamat, Telepon).
 */
import SectionTitle from '../shared/SectionTitle.vue'
import { MapPin, Phone, MessageCircle } from 'lucide-vue-next'
</script>
