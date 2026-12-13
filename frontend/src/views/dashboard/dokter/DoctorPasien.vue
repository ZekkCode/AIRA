<template>
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-dark">Database Pasien</h1>
        <p class="text-sm text-gray-text mt-1">Kelola dan cari rekam medis pasien yang pernah Anda tangani.</p>
      </div>
      <div class="flex gap-3">
        <div class="relative">
          <Search class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" />
          <input v-model="searchQuery" type="text" placeholder="Cari nama pasien atau NIK..." class="pl-10 pr-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-gray-50/50 w-72" />
        </div>
        <button class="flex items-center gap-2 bg-primary text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20">
          <SlidersHorizontal class="w-4 h-4" /> Filter
        </button>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center"><UsersRound class="w-6 h-6 text-primary" /></div>
        <div>
          <p class="text-sm text-gray-text font-medium">Total Pasien</p>
          <p class="text-3xl font-bold text-dark">{{ patients.length }}</p>
        </div>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-[#E8F5E9] flex items-center justify-center"><UserPlus class="w-6 h-6 text-action" /></div>
        <div>
          <p class="text-sm text-gray-text font-medium">Total Kunjungan</p>
          <p class="text-3xl font-bold text-dark">{{ totalVisits }}</p>
        </div>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center"><CalendarCheck class="w-6 h-6 text-primary" /></div>
        <div>
          <p class="text-sm text-gray-text font-medium">Kunjungan Hari Ini</p>
          <p class="text-3xl font-bold text-dark">{{ todayVisits }}</p>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden">
      <div v-if="loading" class="text-center py-12">
        <div class="w-8 h-8 border-4 border-primary/30 border-t-primary rounded-full animate-spin mx-auto"></div>
      </div>
      <div v-else class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="border-b border-light-border bg-gray-50/50">
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">NIK / ID</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Nama Pasien</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Kunjungan Terakhir</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Diagnosa Terakhir</th>
              <th class="text-right px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-border">
            <tr v-for="p in paginatedPatients" :key="p.id" class="hover:bg-mint/30 transition-colors">
              <td class="px-5 py-4 font-medium text-dark font-mono text-xs">{{ p.nik }}</td>
              <td class="px-5 py-4">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold text-white bg-primary">{{ p.name.charAt(0) }}</div>
                  <div>
                    <p class="font-semibold text-dark">{{ p.name }}</p>
                    <p class="text-xs text-gray-text">{{ p.gender }}, {{ p.age }} thn</p>
                  </div>
                </div>
              </td>
              <td class="px-5 py-4">
                <p class="text-sm text-dark font-medium">{{ p.last_visit }}</p>
                <p class="text-xs text-gray-text">{{ p.visit_count }}x kunjungan</p>
              </td>
              <td class="px-5 py-4">
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-text">{{ p.last_diagnosis }}</span>
              </td>
              <td class="px-5 py-4 text-right">
                <button @click="openHistory(p)" class="text-sm font-semibold text-primary hover:text-primary-dark transition-colors flex items-center gap-1 ml-auto">
                  Lihat Rekam Medis <ArrowRight class="w-3.5 h-3.5" />
                </button>
              </td>
            </tr>
            <tr v-if="paginatedPatients.length === 0">
              <td colspan="5" class="px-5 py-12 text-center text-gray-text text-sm">Belum ada pasien yang ditangani.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="px-5 py-4 border-t border-light-border flex items-center justify-between">
        <p class="text-sm text-gray-text">Menampilkan {{ paginationStart }}-{{ paginationEnd }} dari {{ filteredPatients.length }} pasien</p>
        <div class="flex gap-1.5">
          <button @click="currentPage > 1 && currentPage--" :disabled="currentPage === 1" class="p-2 rounded-lg border border-light-border text-gray-text hover:bg-gray-50 disabled:opacity-40"><ChevronLeft class="w-4 h-4" /></button>
          <button v-for="p in totalPages" :key="p" @click="currentPage = p" class="w-9 h-9 rounded-lg text-sm font-semibold transition-all" :class="currentPage === p ? 'bg-primary text-white shadow-md shadow-primary/20' : 'border border-light-border text-gray-text hover:bg-gray-100'">{{ p }}</button>
          <button @click="currentPage < totalPages && currentPage++" :disabled="currentPage === totalPages" class="p-2 rounded-lg border border-light-border text-gray-text hover:bg-gray-50 disabled:opacity-40"><ChevronRight class="w-4 h-4" /></button>
        </div>
      </div>
    </div>
  </div>

  <!-- Riwayat Rekam Medis Modal -->
  <Teleport to="body">
    <div v-if="showHistoryModal" class="fixed inset-0 bg-dark/40 z-50 flex items-center justify-center p-4" @click.self="showHistoryModal = false">
      <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl animate-fade-in-up overflow-hidden max-h-[90vh] flex flex-col">
        <div class="flex items-center justify-between p-6 border-b border-light-border shrink-0">
          <div>
            <h3 class="text-lg font-bold text-dark">Riwayat Rekam Medis</h3>
            <p class="text-sm text-gray-text">{{ selectedPatient?.name }} (NIK: {{ selectedPatient?.nik }})</p>
          </div>
          <button @click="showHistoryModal = false" class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors"><X class="w-5 h-5 text-gray-text" /></button>
        </div>
        <div v-if="historyLoading" class="p-12 text-center">
          <div class="w-8 h-8 border-4 border-primary/30 border-t-primary rounded-full animate-spin mx-auto"></div>
        </div>
        <div v-else-if="historyData.length === 0" class="p-12 text-center text-gray-text text-sm">
          Belum ada riwayat kunjungan untuk pasien ini.
        </div>
        <div v-else class="overflow-y-auto p-6 space-y-4">
          <div v-for="(visit, vi) in historyData" :key="visit.id" class="border border-light-border rounded-xl overflow-hidden">
            <div class="bg-mint/30 px-4 py-3 flex items-center justify-between border-b border-light-border">
              <div>
                <span class="text-sm font-bold text-dark">Kunjungan #{{ historyData.length - vi }}</span>
                <span class="text-xs text-gray-text ml-2">{{ visit.appointment_date }}</span>
              </div>
              <span class="text-xs font-semibold text-gray-text">{{ visit.doctor_schedule?.poli?.name || '-' }}</span>
            </div>
            <div class="p-4 space-y-3">
              <div v-if="visit.screening">
                <p class="text-xs font-bold text-gray-text uppercase mb-2">Skrining Awal</p>
                <div class="grid grid-cols-5 gap-2">
                  <div class="bg-gray-50 rounded-lg p-2 text-center">
                    <p class="text-[10px] text-gray-text">TD</p>
                    <p class="text-xs font-bold text-dark">{{ visit.screening.blood_pressure || '-' }}</p>
                  </div>
                  <div class="bg-gray-50 rounded-lg p-2 text-center">
                    <p class="text-[10px] text-gray-text">Suhu</p>
                    <p class="text-xs font-bold text-dark">{{ visit.screening.temperature_c || '-' }}</p>
                  </div>
                  <div class="bg-gray-50 rounded-lg p-2 text-center">
                    <p class="text-[10px] text-gray-text">SpO2</p>
                    <p class="text-xs font-bold text-dark">{{ visit.screening.oxygen_saturation || '-' }}%</p>
                  </div>
                  <div class="bg-gray-50 rounded-lg p-2 text-center">
                    <p class="text-[10px] text-gray-text">TB</p>
                    <p class="text-xs font-bold text-dark">{{ visit.screening.height_cm || '-' }} cm</p>
                  </div>
                  <div class="bg-gray-50 rounded-lg p-2 text-center">
                    <p class="text-[10px] text-gray-text">BB</p>
                    <p class="text-xs font-bold text-dark">{{ visit.screening.weight_kg || '-' }} kg</p>
                  </div>
                </div>
                <p v-if="visit.screening.chief_complaint" class="mt-2 text-xs"><span class="font-semibold">Keluhan:</span> {{ visit.screening.chief_complaint }}</p>
              </div>
              <div v-if="visit.medical_record">
                <p class="text-xs font-bold text-gray-text uppercase mb-2">Rekam Medis (SOAP)</p>
                <div class="grid grid-cols-2 gap-3">
                  <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-[10px] font-semibold text-gray-text uppercase">Subjective</p>
                    <p class="text-xs text-dark mt-0.5">{{ visit.medical_record.subjective || '-' }}</p>
                  </div>
                  <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-[10px] font-semibold text-gray-text uppercase">Objective</p>
                    <p class="text-xs text-dark mt-0.5">{{ visit.medical_record.objective || '-' }}</p>
                  </div>
                  <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-[10px] font-semibold text-gray-text uppercase">Assessment</p>
                    <p class="text-xs text-dark mt-0.5">{{ visit.medical_record.assessment || '-' }}</p>
                  </div>
                  <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-[10px] font-semibold text-gray-text uppercase">Plan</p>
                    <p class="text-xs text-dark mt-0.5">{{ visit.medical_record.plan || '-' }}</p>
                  </div>
                </div>
              </div>
              <div v-if="visit.medical_record?.prescriptions?.length" class="mt-2">
                <p class="text-xs font-bold text-gray-text uppercase mb-2">Resep Obat</p>
                <div class="flex flex-wrap gap-2">
                  <span v-for="p in visit.medical_record.prescriptions" :key="p.id" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-sky-50 border border-sky-200 rounded-full text-xs font-medium text-sky-700">
                    {{ p.medicine_name }} ({{ p.dosage }})
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { Search, SlidersHorizontal, UsersRound, UserPlus, CalendarCheck, ArrowRight, ChevronLeft, ChevronRight, X } from 'lucide-vue-next'
import { api } from '../../../utils/api'

const searchQuery = ref('')
const currentPage = ref(1)
const perPage = 10
const loading = ref(false)

const patients = ref([])
const totalVisits = ref(0)
const todayVisits = ref(0)

const showHistoryModal = ref(false)
const historyLoading = ref(false)
const historyData = ref([])
const selectedPatient = ref(null)

const openHistory = async (p) => {
  selectedPatient.value = p
  showHistoryModal.value = true
  historyLoading.value = true
  historyData.value = []
  try {
    const result = await api.get(`/api/doctor/patients/${p.id}/history`)
    historyData.value = result?.data || []
  } catch (e) {
    console.error('Gagal muat riwayat:', e)
  } finally {
    historyLoading.value = false
  }
}

const fetchPatients = async () => {
  loading.value = true
  try {
    const result = await api.get('/api/doctor/patients')
    patients.value = result?.data || []
    totalVisits.value = patients.value.reduce((sum, p) => sum + (p.visit_count || 0), 0)
    const today = new Date().toISOString().split('T')[0]
    todayVisits.value = patients.value.filter(p => p.last_visit === today).length
  } catch (e) {
    console.error('Gagal fetch pasien:', e)
  } finally {
    loading.value = false
  }
}

const filteredPatients = computed(() => {
  const q = searchQuery.value.toLowerCase()
  if (!q) return patients.value
  return patients.value.filter(p => p.name.toLowerCase().includes(q) || p.nik.includes(q))
})

const totalPages = computed(() => Math.ceil(filteredPatients.value.length / perPage) || 1)
const paginationStart = computed(() => (currentPage.value - 1) * perPage + 1)
const paginationEnd = computed(() => Math.min(currentPage.value * perPage, filteredPatients.value.length))
const paginatedPatients = computed(() => {
  const start = (currentPage.value - 1) * perPage
  return filteredPatients.value.slice(start, start + perPage)
})

onMounted(fetchPatients)
</script>
