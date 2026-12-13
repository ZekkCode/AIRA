<template>
  <div class="min-h-screen bg-mint" :class="{ 'p-4': !isFullscreen, 'p-2': isFullscreen }">
    <!-- Toolbar -->
    <div v-if="!isFullscreen" class="flex items-center justify-between mb-4">
      <div class="flex items-center gap-3">
        <button @click="goBack" class="p-2 rounded-lg bg-white border border-light-border hover:bg-gray-50 transition-colors">
          <ArrowLeft class="w-5 h-5 text-gray-text" />
        </button>
        <div class="flex items-center gap-3 bg-white rounded-full px-6 py-3 shadow-md">
          <span class="text-lg font-semibold text-gray-text">Live Monitor Antrean</span>
          <span class="relative flex h-4 w-4">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-action opacity-75"></span>
            <span class="relative inline-flex rounded-full h-4 w-4 bg-action"></span>
          </span>
          <span class="text-sm font-bold text-action">LIVE</span>
        </div>
      </div>
      <button @click="toggleFullscreen" class="flex items-center gap-2 px-4 py-2 bg-dark text-white rounded-xl text-sm font-semibold hover:opacity-90 transition-colors shadow-md">
        <Maximize class="w-4 h-4" />
        Full Screen
      </button>
    </div>

    <!-- Fullscreen Controls (overlay) -->
    <div v-if="isFullscreen" class="fixed top-4 right-4 z-50 flex gap-2">
      <button @click="toggleFullscreen" class="p-2.5 bg-dark/60 text-white rounded-lg hover:bg-dark/80 transition-colors backdrop-blur-sm" title="Keluar Full Screen">
        <Minimize class="w-5 h-5" />
      </button>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex items-center justify-center py-20">
      <div class="w-10 h-10 border-4 border-primary/30 border-t-primary rounded-full animate-spin"></div>
    </div>

    <!-- Per-Poli Queue Cards (4 per page) -->
    <div v-else>
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" :class="{ 'gap-5': isFullscreen }">
        <div v-for="board in paginatedBoards" :key="board.poli_id" class="bg-white rounded-2xl border border-light-border shadow-lg p-6" :class="{ 'p-5': isFullscreen }">
          <div class="flex items-center justify-between mb-4 pb-4 border-b border-light-border">
            <div>
              <h3 class="font-bold text-dark text-xl">{{ board.poli_name }}</h3>
              <p class="text-sm text-gray-text">Lantai {{ board.floor || '-' }}</p>
            </div>
            <div class="text-right">
              <p class="text-sm text-gray-text">Antrean</p>
              <p class="text-3xl font-bold text-primary">{{ board.waiting_count }}</p>
            </div>
          </div>

          <div class="bg-mint rounded-xl p-5 mb-4 border border-action/10">
            <p class="text-xs text-gray-text font-semibold uppercase tracking-wider mb-2">Sedang Dilayani</p>
            <p class="text-3xl font-bold text-primary">{{ board.current_queue_number || '--' }}</p>
            <p class="text-base font-medium text-dark truncate">{{ board.current_patient_name || '-' }}</p>
            <p class="text-sm text-gray-text truncate">{{ board.current_doctor_name || '-' }}</p>
          </div>

          <div class="bg-surface rounded-xl p-4 border border-light-border">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-xs text-gray-text font-semibold uppercase tracking-wider">Selanjutnya</p>
                <p class="text-2xl font-bold text-dark">{{ board.next_queue_number || '--' }}</p>
                <p class="text-sm text-gray-text truncate">{{ board.next_patient_name || '-' }}</p>
              </div>
              <div class="text-right text-sm text-gray-text">
                <p>Sisa: {{ board.waiting_count }}</p>
                <p>Selesai: {{ board.done_count }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div v-if="totalPages > 1" class="flex items-center justify-center gap-4 mt-6">
        <button @click="currentPage > 1 && currentPage--" :disabled="currentPage === 1" class="px-6 py-3 rounded-xl bg-white border border-light-border text-base font-semibold text-gray-text hover:bg-gray-50 transition-colors disabled:opacity-40 disabled:cursor-not-allowed shadow-md">
          Sebelumnya
        </button>
        <span class="text-base font-medium text-dark bg-white px-6 py-3 rounded-xl border border-light-border shadow-md">Halaman {{ currentPage }} dari {{ totalPages }}</span>
        <button @click="currentPage < totalPages && currentPage++" :disabled="currentPage === totalPages" class="px-6 py-3 rounded-xl bg-white border border-light-border text-base font-semibold text-gray-text hover:bg-gray-50 transition-colors disabled:opacity-40 disabled:cursor-not-allowed shadow-md">
          Selanjutnya
        </button>
      </div>

    </div>

    <!-- Empty State -->
    <div v-if="!loading && boards.length === 0" class="max-w-md mx-auto text-center bg-white rounded-2xl border border-light-border shadow-lg p-8 mt-10">
      <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
        <Clock class="w-6 h-6 text-gray-400" />
      </div>
      <p class="text-sm font-semibold text-dark">Belum ada antrean hari ini</p>
      <p class="text-xs text-gray-text mt-1">Antrean akan muncul ketika pasien mulai mendaftar.</p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { ArrowLeft, Maximize, Minimize, Clock } from 'lucide-vue-next'

const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000'
const router = useRouter()
const boards = ref([])
const loading = ref(true)
const isFullscreen = ref(false)
const currentPage = ref(1)
const perPage = 4

const paginatedBoards = computed(() => {
  const start = (currentPage.value - 1) * perPage
  return boards.value.slice(start, start + perPage)
})

const totalPages = computed(() => Math.ceil(boards.value.length / perPage) || 1)

let interval = null

const fetchMonitor = async () => {
  try {
    const res = await fetch(`${API_BASE_URL}/api/queue/display/tv`, { credentials: 'include' })
    const result = await res.json()
    boards.value = result?.data?.boards || []
  } catch {
    // silent
  } finally {
    loading.value = false
  }
}

const toggleFullscreen = async () => {
  if (!document.fullscreenElement) {
    try {
      await document.documentElement.requestFullscreen()
      isFullscreen.value = true
    } catch {
      isFullscreen.value = false
    }
  } else {
    try {
      await document.exitFullscreen()
      isFullscreen.value = false
    } catch {
      isFullscreen.value = false
    }
  }
}

const goBack = () => {
  router.back()
}

onMounted(() => {
  fetchMonitor()
  interval = setInterval(fetchMonitor, 10000)
})

onUnmounted(() => {
  if (interval) clearInterval(interval)
  if (document.fullscreenElement) {
    document.exitFullscreen().catch(() => {})
  }
})
</script>
