<!-- Struktur utama UI komponen ini -->
<template>
  <div class="space-y-6">
    <div class="bg-white rounded-2xl shadow-sm border border-light-border overflow-hidden">
      <div class="p-6 md:p-8 border-b border-light-border flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h2 class="text-xl font-bold text-dark mb-1">Pusat Bantuan & Kontak</h2>
          <p class="text-sm text-gray-text">Hubungi kami untuk pertanyaan, keluhan, atau bantuan teknis seputar aplikasi AIRA.</p>
        </div>
        <div class="shrink-0 flex gap-3">
          <a href="https://wa.me/6281234567890" target="_blank" class="bg-[#25D366] hover:bg-[#20bd5a] text-white px-4 py-2.5 rounded-xl font-medium text-sm transition-colors flex items-center gap-2">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
            Chat WhatsApp
          </a>
        </div>
      </div>

      <div class="p-6 md:p-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
          <!-- Card: Telepon -->
          <div class="bg-gray-50 rounded-2xl p-5 border border-light-border hover:border-action/30 transition-colors group">
            <div class="w-12 h-12 bg-white rounded-xl shadow-sm flex items-center justify-center mb-4 text-action group-hover:scale-110 transition-transform">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            </div>
            <h3 class="font-bold text-dark text-base mb-1">Telepon Rumah Sakit</h3>
            <p class="text-sm text-gray-text mb-3">Layanan call center kami siap membantu Anda di jam kerja.</p>
            <a href="tel:0318830010" class="text-action font-semibold text-lg hover:underline">031-8830010</a>
          </div>

          <!-- Card: Email -->
          <div class="bg-gray-50 rounded-2xl p-5 border border-light-border hover:border-action/30 transition-colors group">
            <div class="w-12 h-12 bg-white rounded-xl shadow-sm flex items-center justify-center mb-4 text-action group-hover:scale-110 transition-transform">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <h3 class="font-bold text-dark text-base mb-1">Email Dukungan</h3>
            <p class="text-sm text-gray-text mb-3">Kirimkan pertanyaan atau saran teknis ke tim kami.</p>
            <a href="mailto:rahmanrahimrs@gmail.com" class="text-action font-semibold text-sm hover:underline break-all">rahmanrahimrs@gmail.com</a>
          </div>

          <!-- Card: Lokasi -->
          <div class="bg-gray-50 rounded-2xl p-5 border border-light-border hover:border-action/30 transition-colors group">
            <div class="w-12 h-12 bg-white rounded-xl shadow-sm flex items-center justify-center mb-4 text-action group-hover:scale-110 transition-transform">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <h3 class="font-bold text-dark text-base mb-1">Lokasi Rumah Sakit</h3>
            <p class="text-sm text-gray-text mb-3">Jl. Raya Saimbang No.14, Saimbang, Kebonagung, Kec. Sukodono, Sidoarjo.</p>
            <a href="https://maps.app.goo.gl/354R18D82G1L7n5H7" target="_blank" class="text-action font-semibold text-sm hover:underline">Buka di Google Maps &rarr;</a>
          </div>
        </div>

        <div class="border border-light-border rounded-2xl overflow-hidden relative group h-[300px] md:h-[400px]">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.8!2d112.7!3d-7.4!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwMjQnMDAuMCJTIDExMsKwNDInMDAuMCJF!5e0!3m2!1sen!2sid!4v1"
            class="w-full h-full border-0"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
          ></iframe>
          <div class="absolute inset-0 bg-gradient-to-t from-dark/80 via-transparent to-transparent pointer-events-none"></div>
          <div class="absolute bottom-6 left-6 right-6">
            <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-xl p-4 flex flex-col md:flex-row items-center justify-between gap-4">
              <div>
                <h4 class="text-white font-bold text-lg">RS Umum Rahman Rahim</h4>
                <p class="text-white/80 text-sm">Fasilitas pelayanan medis terlengkap di Sukodono.</p>
              </div>
              <a href="https://maps.app.goo.gl/354R18D82G1L7n5H7" target="_blank" class="shrink-0 bg-white text-dark px-5 py-2.5 rounded-lg text-sm font-semibold hover:bg-gray-100 transition-colors">
                Petunjuk Arah
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</template>

<script setup>
/* 
 * HALAMAN PUSAT BANTUAN & KONTAK (Dashboard Pasien)
 * Berisi tombol WhatsApp cepat, info call center, dan peta RS.
 * Halaman ini sifatnya statis.
 */

// DashboardKontak.vue
</script>
