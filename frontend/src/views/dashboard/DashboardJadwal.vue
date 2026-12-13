<template>
  <div class="space-y-6">
    <div class="bg-white p-5 rounded-2xl border border-light-border shadow-sm flex flex-col md:flex-row gap-4 items-center justify-between">
      <div class="w-full md:w-auto relative">
        <Search class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
        <input v-model="searchQuery" type="text" placeholder="Cari dokter atau poli..." class="w-full md:w-80 pl-10 pr-4 py-2 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
      </div>
      <div class="w-full md:w-auto flex gap-2 overflow-x-auto pb-1 md:pb-0 scrollbar-hide">
        <button
          v-for="cat in categories"
          :key="cat"
          @click="activeCategory = cat"
          class="px-4 py-2 rounded-lg text-sm font-semibold whitespace-nowrap transition-all duration-200"
          :class="activeCategory === cat ? 'bg-primary text-white shadow-md shadow-primary/20' : 'bg-gray-50 text-gray-text hover:bg-gray-100 border border-transparent hover:border-gray-200'"
        >
          {{ cat }}
        </button>
      </div>
    </div>

    <div v-if="loading" class="bg-white rounded-2xl border border-light-border p-8 text-sm text-gray-text">
      Memuat jadwal dokter...
    </div>
    <div v-else-if="errorMessage" class="bg-white rounded-2xl border border-light-border p-8 text-sm text-error">
      {{ errorMessage }}
    </div>

    <div v-else-if="filteredDoctors.length > 0" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
      <div v-for="doc in filteredDoctors" :key="doc.key" class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden flex flex-col hover:shadow-md transition-shadow">
        <div class="p-5 border-b border-light-border flex items-center gap-4">
          <img src="/images/logo-rs.jpg" :alt="doc.doctor_name" class="w-14 h-14 rounded-xl object-cover ring-2 ring-gray-50" />
          <div>
            <h3 class="font-bold text-dark mb-0.5">{{ doc.doctor_name }}</h3>
            <span class="inline-block bg-mint text-primary px-2.5 py-0.5 rounded-md text-[10px] font-bold tracking-wide mb-1">{{ doc.poli_name.toUpperCase() }}</span>
          </div>
        </div>
        <div class="p-5 flex-1 bg-gray-50/50">
          <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Jadwal Praktik</h4>
          <ul class="space-y-2 mb-5 min-h-[60px]">
            <li v-for="jadwal in doc.schedules" :key="jadwal.doctor_schedule_id" class="flex items-center justify-between text-sm">
              <span class="font-medium text-dark">{{ jadwal.day_label }}</span>
              <span class="text-gray-text">{{ jadwal.start_time.slice(0, 5) }} - {{ jadwal.end_time.slice(0, 5) }}</span>
            </li>
          </ul>
          <button @click="goToAmbilAntrean(doc)" class="w-full bg-white border-2 border-primary text-primary hover:bg-primary hover:text-white font-semibold py-2.5 rounded-lg text-sm transition-all active:scale-95">
            Pilih Jadwal
          </button>
        </div>
      </div>
    </div>

    <div v-else class="bg-white rounded-2xl border border-light-border p-12 text-center">
      <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
        <Search class="w-8 h-8 text-gray-400" />
      </div>
      <h3 class="text-lg font-bold text-dark mb-1">Tidak ditemukan</h3>
      <p class="text-sm text-gray-500">Kami tidak dapat menemukan dokter atau poli yang sesuai dengan pencarian Anda.</p>
    </div>

  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import { Search } from 'lucide-vue-next'
import { useRouter } from 'vue-router'

const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000'
const router = useRouter()

const searchQuery = ref('')
const activeCategory = ref('Semua Poli')
const loading = ref(false)
const errorMessage = ref('')
const doctors = ref([])

const categories = computed(() => {
  const poliNames = [...new Set(doctors.value.map((d) => d.poli_name))]
  return ['Semua Poli', ...poliNames]
})

const filteredDoctors = computed(() => {
  return doctors.value.filter((doc) => {
    const matchCategory = activeCategory.value === 'Semua Poli' || doc.poli_name === activeCategory.value
    const query = searchQuery.value.toLowerCase()
    const matchSearch = doc.doctor_name.toLowerCase().includes(query) || doc.poli_name.toLowerCase().includes(query)
    return matchCategory && matchSearch
  })
})

const fetchJson = async (url, options = {}) => {
  const res = await fetch(url, { headers: { 'Content-Type': 'application/json', Accept: 'application/json' }, credentials: 'include', ...options })
  const body = await res.json().catch(() => ({}))
  if (!res.ok) throw new Error(body.message || 'Terjadi kesalahan.')
  return body
}

const loadSchedules = async () => {
  loading.value = true
  errorMessage.value = ''
  try {
    const result = await fetchJson(`${API_BASE_URL}/api/patient/doctor-schedules`)
    doctors.value = (result.data || []).map((d) => ({ ...d, key: `${d.doctor_id}-${d.poli_id}` }))
  } catch (error) {
    errorMessage.value = error.message
  } finally {
    loading.value = false
  }
}

const goToAmbilAntrean = (doctor) => {
  sessionStorage.setItem('selected_schedule_context', JSON.stringify(doctor))
  router.push('/ambil-antrean')
}

onMounted(loadSchedules)
</script>

<style scoped>
.scrollbar-hide::-webkit-scrollbar {
  display: none;
}
.scrollbar-hide {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
