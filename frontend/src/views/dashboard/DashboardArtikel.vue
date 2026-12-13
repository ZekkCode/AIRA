<!-- Struktur utama UI komponen ini -->
<template>
  <div class="max-w-3xl mx-auto pb-12">
    <!-- Back Button -->
    <router-link to="/dashboard/pasien/edukasi" class="inline-flex items-center gap-2 text-gray-text hover:text-action font-medium mb-6 transition-colors">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
      Kembali ke Pusat Edukasi
    </router-link>

    <div v-if="loading" class="bg-white rounded-2xl p-12 text-center border border-light-border">
      <div class="w-8 h-8 border-4 border-primary/30 border-t-primary rounded-full animate-spin mx-auto"></div>
    </div>

    <div v-else-if="article" class="bg-white rounded-2xl shadow-sm border border-light-border overflow-hidden">
      <!-- Article Header Image -->
      <div class="h-64 md:h-80 w-full relative bg-gray-100">
        <img :src="article.image" :alt="article.title" class="w-full h-full object-cover" onerror="this.src='/images/Gedung RS Rahman Rahim.webp'" />
        <div class="absolute inset-0 bg-gradient-to-t from-dark/60 via-transparent to-transparent"></div>
        <div class="absolute bottom-6 left-6 right-6 flex items-end justify-between gap-4">
          <div class="bg-white/20 backdrop-blur-md px-3 py-1 rounded-full text-xs font-bold text-white uppercase tracking-wider border border-white/30">
            {{ article.category }}
          </div>
        </div>
      </div>

      <!-- Article Content -->
      <div class="p-6 md:p-10">
        <h1 class="text-2xl md:text-3xl font-bold text-dark mb-4 leading-tight">{{ article.title }}</h1>
        
        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-8 pb-8 border-b border-light-border">
          <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-full bg-mint flex items-center justify-center text-primary font-bold">R</div>
            <span class="font-semibold text-dark">Tim Medis AIRA</span>
          </div>
          <span>&bull;</span>
          <span>{{ article.date }}</span>
          <span>&bull;</span>
          <span class="flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ article.readTime }} baca
          </span>
        </div>

        <div class="prose prose-blue max-w-none text-gray-text leading-relaxed space-y-6">
          <p class="text-lg font-medium text-dark/80">{{ article.excerpt }}</p>
          
          <p>
            Kesehatan adalah aset paling berharga yang kita miliki. Dalam panduan ini, kami merangkum berbagai informasi medis yang dikurasi langsung oleh dokter spesialis dan pakar kesehatan dari RS Umum Rahman Rahim.
          </p>

          <h3 class="text-xl font-bold text-dark mt-8 mb-4">Mengapa Ini Penting?</h3>
          <p>
            Memahami kondisi tubuh sejak dini dapat mencegah risiko komplikasi di masa depan. Banyak kasus gangguan kesehatan yang sebenarnya bisa dihindari jika pasien memiliki pengetahuan dasar tentang pola hidup sehat dan pencegahan penyakit.
          </p>

          <ul class="list-disc pl-5 space-y-2 my-6">
            <li>Konsultasikan gejala yang tidak biasa sedini mungkin.</li>
            <li>Patuhi jadwal pemeriksaan rutin, terutama bagi kelompok risiko tinggi.</li>
            <li>Pastikan informasi kesehatan yang Anda baca berasal dari sumber terpercaya.</li>
          </ul>

          <div class="bg-mint/30 p-6 rounded-xl border border-mint/50 my-8">
            <h4 class="font-bold text-primary mb-2 flex items-center gap-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              Catatan Dokter
            </h4>
            <p class="text-sm">
              Informasi di atas ditujukan sebagai referensi edukasi dan tidak menggantikan diagnosis medis langsung. Jika Anda mengalami keluhan yang berlanjut, segera buat janji temu melalui fitur "Jadwal Dokter" di portal AIRA.
            </p>
          </div>
        </div>

        <!-- Share Actions -->
        <div class="mt-10 pt-8 border-t border-light-border flex items-center justify-between">
          <span class="text-sm font-semibold text-dark">Bagikan Artikel:</span>
          <div class="flex gap-2">
            <button class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-500 hover:text-action hover:bg-mint transition-colors">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
            </button>
            <button class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-500 hover:text-action hover:bg-mint transition-colors">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Fallback if Not Found -->
    <div v-else class="text-center py-20">
      <h2 class="text-2xl font-bold text-dark mb-2">Artikel Tidak Ditemukan</h2>
      <p class="text-gray-text mb-6">Artikel yang Anda cari mungkin telah dihapus atau URL tidak valid.</p>
      <router-link to="/dashboard/pasien/edukasi" class="bg-action text-white px-6 py-2.5 rounded-lg font-semibold hover:bg-action-hover transition-colors">
        Kembali ke Daftar Artikel
      </router-link>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'

const route = useRoute()
const article = ref(null)
const loading = ref(true)

const fetchArticle = async () => {
  loading.value = true
  try {
    const res = await fetch(`${import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000'}/api/articles/${route.params.id}`, {
      credentials: 'include',
    })
    if (!res.ok) throw new Error('Not found')
    const result = await res.json()
    article.value = result?.data || null
  } catch {
    article.value = null
  } finally {
    loading.value = false
  }
}

onMounted(fetchArticle)
</script>
