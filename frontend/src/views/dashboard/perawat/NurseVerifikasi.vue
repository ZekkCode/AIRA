<!--
  HALAMAN VERIFIKASI PASIEN - PERAWAT
  Sesuai Figma node 256-7511.
  Verifikasi data pasien sebelum masuk antrean: kelengkapan dokumen, data diri, dsb.
  
  TODO (Backend):
  - Fetch pasien pending verifikasi dari API /api/nurse/verification/pending
  - POST verifikasi: /api/nurse/verification/:id/approve
  - POST tolak: /api/nurse/verification/:id/reject
-->
<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-dark">Verifikasi Pasien</h1>
        <p class="text-sm text-gray-text mt-1">Verifikasi data dan kelengkapan dokumen pasien.</p>
      </div>
      <div class="flex gap-3">
        <div class="relative">
          <Search class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" />
          <input v-model="searchQuery" type="text" placeholder="Cari nama, NIK, atau No. RM..." class="pl-10 pr-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-gray-50/50 w-64" />
        </div>
      </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center">
            <Clock class="w-5 h-5 text-amber-500" />
          </div>
          <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2.5 py-0.5 rounded-full">PENDING</span>
        </div>
        <p class="text-xs font-semibold text-gray-text uppercase tracking-wider mb-1">Menunggu Verifikasi</p>
        <p class="text-3xl font-bold text-dark">{{ pendingCount }}</p>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <div class="w-11 h-11 rounded-xl bg-action/10 flex items-center justify-center">
            <CircleCheck class="w-5 h-5 text-action" />
          </div>
        </div>
        <p class="text-xs font-semibold text-gray-text uppercase tracking-wider mb-1">Terverifikasi Hari Ini</p>
        <p class="text-3xl font-bold text-dark">{{ verifiedCount }}</p>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center">
            <XCircle class="w-5 h-5 text-error" />
          </div>
        </div>
        <p class="text-xs font-semibold text-gray-text uppercase tracking-wider mb-1">Ditolak</p>
        <p class="text-3xl font-bold text-dark">{{ rejectedCount }}</p>
      </div>
    </div>

    <!-- Filter & Table -->
    <div class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden">
      <div class="p-5 border-b border-light-border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
        <div class="flex gap-2 flex-wrap">
          <span class="text-sm font-medium text-gray-text mr-1">Status:</span>
          <button v-for="f in statusFilters" :key="f" @click="activeStatusFilter = f; currentPage = 1" class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all" :class="activeStatusFilter === f ? 'bg-primary text-white shadow-md shadow-primary/20' : 'bg-gray-100 text-gray-text hover:bg-gray-200'">{{ statusLabels[f] || f }}</button>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="border-b border-light-border bg-gray-50/50">
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Nama Pasien</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">NIK</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Jenis</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Keluhan</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Dokumen</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Status</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-border">
            <tr v-for="row in paginatedData" :key="row.id" class="hover:bg-mint/30 transition-colors">
              <td class="px-5 py-4">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold shrink-0" :class="row.avatarBg">{{ row.initials }}</div>
                  <div class="min-w-0">
                    <p class="font-semibold text-dark truncate">{{ row.name }}</p>
                    <p class="text-xs text-gray-text">{{ row.rm }}</p>
                  </div>
                </div>
              </td>
              <td class="px-5 py-4 text-dark font-medium text-xs">{{ row.nik }}</td>
              <td class="px-5 py-4 text-center">
                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold" :class="row.jenis === 'BPJS' ? 'bg-primary/10 text-primary' : 'bg-action/10 text-action'">{{ row.jenis }}</span>
              </td>
              <td class="px-5 py-4 text-dark text-xs max-w-[200px] truncate">{{ row.keluhan }}</td>
              <td class="px-5 py-4 text-center">
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold" :class="row.dokumenLengkap ? 'text-action' : 'text-amber-500'">
                  <component :is="row.dokumenLengkap ? CircleCheck : AlertTriangle" class="w-4 h-4" />
                  {{ row.dokumenLengkap ? 'Lengkap' : 'Belum Lengkap' }}
                </span>
              </td>
              <td class="px-5 py-4 text-center">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold" :class="verificationStatusClass(row.verificationStatus)">
                  <span class="w-1.5 h-1.5 rounded-full" :class="verificationStatusDot(row.verificationStatus)"></span>
                  {{ statusLabels[row.verificationStatus] || row.verificationStatus }}
                </span>
              </td>
              <td class="px-5 py-4 text-center">
                <div class="flex items-center justify-center gap-1.5" v-if="row.verificationStatus === 'pending'">
                  <button @click="verifyPatient(row)" class="px-3 py-1.5 bg-action text-white rounded-lg text-xs font-semibold hover:bg-action-hover transition-colors">Verifikasi</button>
                  <button @click="rejectPatient(row)" class="px-3 py-1.5 border border-error text-error rounded-lg text-xs font-semibold hover:bg-red-50 transition-colors">Tolak</button>
                </div>
                <button v-else @click="viewDetail(row)" class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors"><Eye class="w-4 h-4 text-gray-text" /></button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="px-5 py-4 border-t border-light-border flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-sm text-gray-text">Menampilkan {{ paginationStart }}-{{ paginationEnd }} dari {{ filteredData.length }} pasien</p>
        <div class="flex gap-1.5">
          <button @click="currentPage > 1 && currentPage--" :disabled="currentPage === 1" class="p-2 rounded-lg border border-light-border text-gray-text hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed"><ChevronLeft class="w-4 h-4" /></button>
          <button v-for="page in totalPages" :key="page" @click="currentPage = page" class="w-9 h-9 rounded-lg text-sm font-semibold transition-all" :class="currentPage === page ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-gray-text hover:bg-gray-100 border border-light-border'">{{ page }}</button>
          <button @click="currentPage < totalPages && currentPage++" :disabled="currentPage === totalPages" class="p-2 rounded-lg border border-light-border text-gray-text hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed"><ChevronRight class="w-4 h-4" /></button>
        </div>
      </div>
    </div>

    <!-- Detail Modal -->
    <Teleport to="body">
      <div v-if="showDetailModal" class="fixed inset-0 bg-dark/40 z-50 flex items-center justify-center p-4" @click.self="showDetailModal = false">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg animate-fade-in-up overflow-hidden">
          <div class="flex items-center justify-between p-6 border-b border-light-border">
            <h3 class="text-lg font-bold text-dark">Detail Verifikasi</h3>
            <button @click="showDetailModal = false" class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors"><X class="w-5 h-5 text-gray-text" /></button>
          </div>
          <div v-if="selectedPatient" class="p-6 space-y-4">
            <div class="flex items-center gap-4">
              <div class="w-14 h-14 rounded-full flex items-center justify-center font-bold text-lg" :class="selectedPatient.avatarBg">{{ selectedPatient.initials }}</div>
              <div>
                <p class="text-lg font-bold text-dark">{{ selectedPatient.name }}</p>
                <p class="text-sm text-gray-text">{{ selectedPatient.rm }} • {{ selectedPatient.nik }}</p>
              </div>
            </div>
            <div class="grid grid-cols-2 gap-4 text-sm">
              <div>
                <p class="text-gray-text mb-0.5">Jenis Layanan</p>
                <p class="font-semibold text-dark">{{ selectedPatient.jenis }}</p>
              </div>
              <div>
                <p class="text-gray-text mb-0.5">Status Dokumen</p>
                <p class="font-semibold" :class="selectedPatient.dokumenLengkap ? 'text-action' : 'text-amber-500'">{{ selectedPatient.dokumenLengkap ? 'Lengkap' : 'Belum Lengkap' }}</p>
              </div>
              <div class="col-span-2">
                <p class="text-gray-text mb-0.5">Keluhan</p>
                <p class="font-semibold text-dark">{{ selectedPatient.keluhan }}</p>
              </div>
            </div>
          </div>
          <div class="flex items-center justify-end gap-3 p-6 border-t border-light-border bg-gray-50/50">
            <button @click="showDetailModal = false" class="px-5 py-2.5 text-sm font-semibold text-gray-text hover:text-dark transition-colors rounded-xl hover:bg-gray-100">Tutup</button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { Search, Clock, CircleCheck, XCircle, AlertTriangle, Eye, ChevronLeft, ChevronRight, X } from 'lucide-vue-next'
import { api } from '../../../utils/api'
import Swal from 'sweetalert2'

const searchQuery = ref('')
const activeStatusFilter = ref('Semua')
const currentPage = ref(1)
const perPage = 5
const statusFilters = ['Semua', 'pending', 'approved', 'rejected']
const showDetailModal = ref(false)
const selectedPatient = ref(null)
const loading = ref(false)

const statusLabels = {
  pending: 'Pending',
  approved: 'Terverifikasi',
  rejected: 'Ditolak',
}

const patients = ref([])

const pendingCount = computed(() => patients.value.filter(p => p.verificationStatus === 'pending').length)
const verifiedCount = computed(() => patients.value.filter(p => p.verificationStatus === 'approved').length)
const rejectedCount = computed(() => patients.value.filter(p => p.verificationStatus === 'rejected').length)

const fetchQueue = async () => {
  loading.value = true
  try {
    const result = await api.get('/api/queue', { appointment_date: new Date().toISOString().split('T')[0] })
    const data = result?.data || result?.queues || []
    patients.value = data.map((q, i) => ({
      id: q.id,
      name: q.patient?.name || q.name || '-',
      rm: q.patient?.nik || q.nik || '-',
      nik: q.patient?.nik || q.nik || '-',
      initials: (q.patient?.name || q.name || '--').split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase(),
      avatarBg: 'bg-primary/10 text-primary',
      jenis: q.patient_type === 'bpjs' ? 'BPJS' : 'Umum',
      keluhan: q.keluhan || '-',
      dokumenLengkap: true,
      verificationStatus: q.status === 'cancelled' || q.status === 'skipped' ? 'rejected' : q.status === 'registered' || q.status === 'booked' ? 'pending' : 'approved',
    }))
  } catch (e) {
    console.error('Gagal fetch:', e)
  } finally {
    loading.value = false
  }
}

const filteredData = computed(() => {
  return patients.value.filter(p => {
    const matchFilter = activeStatusFilter.value === 'Semua' || p.verificationStatus === activeStatusFilter.value
    const query = searchQuery.value.toLowerCase()
    const matchSearch = p.name.toLowerCase().includes(query) || p.nik.includes(searchQuery.value) || p.rm.toLowerCase().includes(query)
    return matchFilter && matchSearch
  })
})

const totalPages = computed(() => Math.ceil(filteredData.value.length / perPage) || 1)
const paginationStart = computed(() => (currentPage.value - 1) * perPage + 1)
const paginationEnd = computed(() => Math.min(currentPage.value * perPage, filteredData.value.length))
const paginatedData = computed(() => {
  const start = (currentPage.value - 1) * perPage
  return filteredData.value.slice(start, start + perPage)
})

const verifyPatient = async (p) => {
  try {
    await api.post(`/api/queue/${p.id}/status`, { status: 'booked' })
    p.verificationStatus = 'approved'
  } catch (e) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: e.message })
  }
}

const rejectPatient = async (p) => {
  const result = await Swal.fire({
    title: 'Tolak Verifikasi?',
    text: `Tolak verifikasi ${p.name}?`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#dc2626',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Ya, Tolak',
    cancelButtonText: 'Batal',
  })
  if (!result.isConfirmed) return
  try {
    await api.post(`/api/queue/${p.id}/status`, { status: 'cancelled' })
    p.verificationStatus = 'rejected'
  } catch (e) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: e.message })
  }
}

const viewDetail = (p) => { selectedPatient.value = p; showDetailModal.value = true }

const verificationStatusClass = (s) => {
  if (s === 'pending') return 'bg-amber-50 text-amber-600'
  if (s === 'approved') return 'bg-action/10 text-action'
  return 'bg-red-50 text-error'
}
const verificationStatusDot = (s) => {
  if (s === 'pending') return 'bg-amber-500'
  if (s === 'approved') return 'bg-action'
  return 'bg-error'
}

let pollTimer = null
onMounted(() => { fetchQueue(); pollTimer = setInterval(fetchQueue, 15000) })
onUnmounted(() => { if (pollTimer) clearInterval(pollTimer) })
</script>
