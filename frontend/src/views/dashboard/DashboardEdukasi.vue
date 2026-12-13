<!-- Struktur utama UI komponen ini -->
<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-2xl shadow-sm border border-light-border p-6 md:p-8">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h2 class="text-xl font-bold text-dark mb-1">Pusat Edukasi Kesehatan</h2>
          <p class="text-sm text-gray-text">Baca artikel dan tips kesehatan terbaru dari pakar medis RS Umum Rahman Rahim.</p>
        </div>
        <div class="relative max-w-sm w-full md:w-auto">
          <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <input type="text" placeholder="Cari artikel kesehatan..." class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-light-border rounded-xl text-sm focus:outline-none focus:border-action focus:ring-1 focus:ring-action transition-all">
        </div>
      </div>

      <!-- Categories -->
      <div class="flex flex-wrap gap-2 mt-6">
        <button v-for="cat in categories" :key="cat" 
          @click="activeCategory = cat"
          class="px-4 py-1.5 rounded-full text-xs font-semibold transition-colors"
          :class="activeCategory === cat ? 'bg-action text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
        >
          {{ cat }}
        </button>
      </div>
    </div>

    <!-- Article Grid -->
    <div v-if="loading" class="bg-white rounded-2xl p-12 text-center border border-light-border">
      <div class="w-8 h-8 border-4 border-primary/30 border-t-primary rounded-full animate-spin mx-auto"></div>
    </div>

    <div v-else-if="error" class="bg-white rounded-2xl p-12 text-center border border-light-border">
      <p class="text-sm text-gray-text">{{ error }}</p>
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <article v-for="article in filteredArticles" :key="article.id" class="bg-white rounded-2xl overflow-hidden shadow-sm border border-light-border hover:shadow-md transition-shadow group flex flex-col">
        <div class="relative h-48 overflow-hidden bg-gray-100">
          <img :src="article.image" :alt="article.title" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" onerror="this.src='/images/Gedung RS Rahman Rahim.webp'" />
          <div class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-[10px] font-bold text-action uppercase tracking-wide">
            {{ article.category }}
          </div>
        </div>
        <div class="p-5 flex flex-col flex-1">
          <div class="text-[11px] text-gray-400 mb-2 font-medium flex items-center gap-2">
            <span>{{ article.date }}</span>
            <span>&bull;</span>
            <span>{{ article.readTime }} baca</span>
          </div>
          <h3 class="font-bold text-dark text-base mb-2 group-hover:text-action transition-colors line-clamp-2">
            {{ article.title }}
          </h3>
          <p class="text-gray-text text-sm mb-4 line-clamp-3 flex-1">
            {{ article.excerpt }}
          </p>
          <router-link :to="'/dashboard/pasien/edukasi/' + article.id" class="text-action text-sm font-semibold inline-flex items-center gap-1 hover:gap-2 transition-all mt-auto w-fit">
            Baca Selengkapnya
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </router-link>
        </div>
      </article>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'

const categories = ['Semua', 'Jantung', 'Gizi & Diet', 'Kesehatan Mental', 'Lansia', 'Info BPJS']
const activeCategory = ref('Semua')
const articles = ref([])
const loading = ref(false)
const error = ref('')

const filteredArticles = computed(() => {
  if (activeCategory.value === 'Semua') return articles.value
  return articles.value.filter(a => a.category === activeCategory.value)
})

const fetchArticles = async () => {
  loading.value = true
  error.value = ''
  try {
    const res = await fetch(`${import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000'}/api/articles`, {
      credentials: 'include',
    })
    const result = await res.json()
    articles.value = result?.data || []
  } catch {
    error.value = 'Gagal memuat artikel.'
  } finally {
    loading.value = false
  }
}

onMounted(fetchArticles)
</script>
