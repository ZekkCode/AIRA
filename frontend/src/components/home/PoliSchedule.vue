<!-- Struktur utama UI komponen ini -->
<template>
  <section id="jadwal-poli" class="py-12 lg:py-16 bg-white">
    <div class="section-container">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-10" data-aos="fade-up">
        <div>
          <h2 class="text-2xl sm:text-3xl font-bold text-dark mb-1">Jadwal Poli Hari Ini</h2>
          <p class="text-gray-text text-sm">Ketersediaan kuota antrean untuk pelayanan poliklinik hari ini.</p>
        </div>
        <a href="#" class="text-action hover:text-primary font-semibold text-sm mt-3 sm:mt-0 transition-colors duration-200 group flex items-center gap-1">
          Lihat Semua Jadwal
          <ChevronRight class="w-4 h-4 group-hover:translate-x-1 transition-transform duration-200" />
        </a>
      </div>

      <!-- Loading -->
      <div v-if="loading" class="text-center py-12">
        <div class="w-8 h-8 border-4 border-primary/30 border-t-primary rounded-full animate-spin mx-auto"></div>
      </div>

      <!-- Poli Cards Grid -->
      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <div
          v-for="(poli, index) in poliList"
          :key="poli.id"
          class="bg-white rounded-xl border border-light-border p-4 hover:shadow-md hover:border-action/20 transition-all duration-300 group"
          data-aos="fade-up"
          :data-aos-delay="100 * index"
        >
          <!-- Header Row -->
          <div class="flex items-start justify-between mb-3">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 bg-mint rounded-lg flex items-center justify-center text-primary group-hover:scale-105 transition-transform duration-300">
                <SvgIcon name="hospital" size="sm" />
              </div>
              <div>
                <h3 class="font-semibold text-dark text-base">{{ poli.name }}</h3>
                <p class="text-gray-text text-xs">{{ poli.doctor || '-' }}</p>
                <p v-if="poli.jam" class="text-[10px] text-gray-400 mt-0.5">{{ poli.jam }} WIB</p>
              </div>
            </div>
            <StatusChip status="success" label="Buka" v-if="poli.status === 'Buka'" />
            <StatusChip status="inactive" label="Tutup" v-else />
          </div>

          <!-- Patient Count -->
          <div class="flex items-center justify-between text-sm mb-4">
            <span class="text-gray-text">Jam Praktek</span>
            <span class="font-medium" :class="poli.status === 'Buka' ? 'text-primary' : 'text-error'">
              {{ poli.jam || '-' }}
            </span>
          </div>

          <!-- Action -->
          <button
            :disabled="poli.status !== 'Buka'"
            @click="ambilAntrean(poli)"
            class="w-full py-2.5 rounded-xl text-sm font-semibold transition-all duration-300"
            :class="poli.status === 'Buka' && poli.isAvailable
              ? 'bg-action hover:bg-action-hover text-white hover:shadow-md active:scale-[0.98]'
              : 'bg-gray-100 text-gray-400 cursor-not-allowed'"
          >
            {{ poli.status === 'Buka' ? 'Ambil Antrean' : 'Poli Lain' }}
          </button>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { Clock } from 'lucide-vue-next'
import SvgIcon from '../shared/SvgIcon.vue'
import StatusChip from '../shared/StatusChip.vue'

const router = useRouter()
const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000'

const poliList = ref([])
const loading = ref(true)

const ambilAntrean = async (poli) => {
  try {
    const res = await fetch(`${API_BASE_URL}/api/patient/doctor-schedules?poli_id=${poli.id}&day_of_week=${new Date().getDay()}`, { credentials: 'include' })
    const result = await res.json()
    const data = result?.data || []
    if (data.length > 0) {
      const first = data[0]
      sessionStorage.setItem('selected_schedule_context', JSON.stringify({
        doctor_id: first.doctor_id,
        doctor_name: first.doctor_name,
        poli_id: first.poli_id,
        poli_name: first.poli_name,
        schedules: first.schedules,
      }))
    }
  } catch (_) {
    // fallback: navigate without context
  }
  router.push('/ambil-antrean')
}

const fetchPoli = async () => {
  loading.value = true
  try {
    const res = await fetch(`${API_BASE_URL}/api/poli-schedule/today`, { credentials: 'include' })
    const result = await res.json()
    poliList.value = result?.data || []
  } catch (_) {
    poliList.value = []
  } finally {
    loading.value = false
  }
}

onMounted(fetchPoli)
</script>
