<!--
  HALAMAN LAPORAN - ADMIN
  Sesuai Figma node 241-5438.
  Laporan statistik operasional rumah sakit.
  
  TODO (Backend):
  - Fetch laporan dari API /api/admin/reports
  - Export PDF/Excel via API /api/admin/reports/export
-->
<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <h1 class="text-2xl font-bold text-dark">Laporan</h1>
      <div class="flex items-center gap-3">
        <!-- Periode Selector -->
        <div class="relative">
          <label class="block text-xs font-semibold text-gray-text mb-1">Periode</label>
          <select v-model="selectedPeriod" @change="fetchReports" class="px-4 py-2.5 text-sm border border-light-border rounded-xl bg-white text-dark font-medium focus:border-primary outline-none pr-8">
            <option value="this-month">Bulan Ini ({{ periodLabels.thisMonth }})</option>
            <option value="last-month">Bulan Lalu ({{ periodLabels.lastMonth }})</option>
            <option value="last-3">3 Bulan Terakhir</option>
          </select>
        </div>
        <div class="flex gap-2 self-end">
          <button @click="exportReport('pdf')" class="flex items-center gap-2 px-4 py-2.5 border border-light-border rounded-xl text-sm font-semibold text-dark hover:bg-gray-50 transition-colors">
            <FileText class="w-4 h-4 text-error" />
            Export PDF
          </button>
          <button @click="exportReport('excel')" class="flex items-center gap-2 px-4 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20">
            <Sheet class="w-4 h-4" />
            Export Excel
          </button>
        </div>
      </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
      <!-- Total Kunjungan -->
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center gap-2 mb-3">
          <div class="w-9 h-9 rounded-lg bg-primary/10 flex items-center justify-center">
            <UsersRound class="w-4 h-4 text-primary" />
          </div>
          <p class="text-sm font-semibold text-gray-text">Total Kunjungan</p>
        </div>
        <div class="flex items-baseline gap-2">
          <p class="text-3xl font-bold text-dark">{{ summary.totalVisits.toLocaleString() }}</p>
        </div>
        <p class="text-xs text-gray-text mt-1">Dibandingkan bulan lalu</p>
      </div>

      <!-- Rata-rata Waktu Tunggu -->
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center gap-2 mb-3">
          <div class="w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center">
            <Clock class="w-4 h-4 text-amber-600" />
          </div>
          <p class="text-sm font-semibold text-gray-text">Rata-rata Waktu Tunggu</p>
        </div>
        <div class="flex items-baseline gap-2">
        <p class="text-3xl font-bold text-dark">{{ summary.avgWaitTime }}</p>
        <span class="text-lg font-medium text-gray-text">mnt</span>
        </div>
        <p class="text-xs text-gray-text mt-1">Dibandingkan bulan lalu</p>
      </div>

      <!-- Poli Teramai -->
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center gap-2 mb-3">
          <div class="w-9 h-9 rounded-lg bg-surface flex items-center justify-center">
            <Building2 class="w-4 h-4 text-primary" />
          </div>
          <p class="text-sm font-semibold text-gray-text">Poli Teramai</p>
        </div>
        <p class="text-3xl font-bold text-dark">{{ summary.busiestPoli }}</p>
        <p class="text-xs text-gray-text mt-1">{{ summary.busiestPoliVisits }} kunjungan bulan ini</p>
      </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Grafik Kunjungan Pasien -->
      <div class="bg-white rounded-2xl border border-light-border shadow-sm p-6 overflow-hidden">
        <div class="flex items-center justify-between mb-5">
          <h3 class="text-lg font-bold text-dark">Grafik Kunjungan Pasien</h3>
          <div class="relative">
            <button @click="chartMenuOpen = !chartMenuOpen" class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors">
              <MoreVertical class="w-4 h-4 text-gray-text" />
            </button>
            <div v-if="chartMenuOpen" class="absolute right-0 top-full mt-1 bg-white border border-light-border rounded-xl shadow-lg z-20 py-1 min-w-48">
              <button @click="setChartGrouping('yearly'); chartMenuOpen = false" class="w-full text-left px-4 py-2 text-sm hover:bg-gray-50" :class="chartGroup === 'yearly' ? 'text-primary font-semibold' : 'text-dark'">Tampilkan per Tahun</button>
              <button @click="setChartGrouping('monthly'); chartMenuOpen = false" class="w-full text-left px-4 py-2 text-sm hover:bg-gray-50" :class="chartGroup === 'monthly' ? 'text-primary font-semibold' : 'text-dark'">Tampilkan per Bulan</button>
              <button @click="setChartGrouping('daily'); chartMenuOpen = false" class="w-full text-left px-4 py-2 text-sm hover:bg-gray-50" :class="chartGroup === 'daily' ? 'text-primary font-semibold' : 'text-dark'">Tampilkan per Hari</button>
            </div>
          </div>
        </div>
        <div v-if="visitChart.length === 0" class="h-48 flex items-center justify-center text-sm text-gray-text">Belum ada data kunjungan</div>
        <div v-else class="overflow-x-auto pb-2">
          <div class="flex items-end justify-between gap-2" :style="{ minWidth: Math.max(visitChart.length * (chartGroup === 'daily' ? 60 : 70), 320) + 'px' }">
            <div v-for="(bar, i) in visitChart" :key="i" class="flex-1 flex flex-col items-center gap-1.5" :style="{ minWidth: chartGroup === 'daily' ? '56px' : '64px' }">
              <div class="relative w-full group">
                <div class="absolute -top-7 left-1/2 -translate-x-1/2 bg-dark text-white text-xs font-bold px-2 py-0.5 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-10">
                  {{ bar.value.toLocaleString() }}
                </div>
                <div 
                  class="w-full rounded-t-md transition-all hover:opacity-80 cursor-pointer"
                  :class="chartColors[i % chartColors.length]"
                  :style="{ height: Math.max(8, bar.value / maxVisitValue * 160) + 'px' }"
                ></div>
              </div>
              <span class="text-[10px] text-gray-text font-medium whitespace-nowrap">{{ bar.label }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Distribusi Antrean per Poli -->
      <div class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
        <div class="flex items-center justify-between mb-5">
          <h3 class="text-lg font-bold text-dark">Distribusi Antrean per Poli</h3>
          <div class="relative">
            <button @click="poliMenuOpen = !poliMenuOpen" class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors">
              <MoreVertical class="w-4 h-4 text-gray-text" />
            </button>
            <div v-if="poliMenuOpen" class="absolute right-0 top-full mt-1 bg-white border border-light-border rounded-xl shadow-lg z-20 py-1 min-w-44">
              <button @click="showPoliNumbers = !showPoliNumbers; poliMenuOpen = false" class="w-full text-left px-4 py-2 text-sm hover:bg-gray-50 text-dark">
                {{ showPoliNumbers ? 'Sembunyikan Angka' : 'Tampilkan Angka' }}
              </button>
            </div>
          </div>
        </div>
        <div class="space-y-4">
          <div v-for="(poli, i) in poliDistribution" :key="i">
            <div class="flex items-center justify-between text-sm mb-1.5">
              <span class="font-medium text-dark">{{ poli.name }}</span>
              <span class="font-bold text-dark">{{ showPoliNumbers ? poli.total.toLocaleString() + ' (' + poli.percentage + '%)' : poli.percentage + '%' }}</span>
            </div>
            <div class="w-full h-3 bg-gray-100 rounded-full overflow-hidden">
              <div 
                class="h-full rounded-full transition-all duration-700"
                :class="poli.color"
                :style="{ width: poli.percentage + '%' }"
              ></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="bg-white rounded-2xl border border-light-border shadow-sm p-12 text-center">
      <div class="w-8 h-8 border-4 border-primary/30 border-t-primary rounded-full animate-spin mx-auto mb-4"></div>
      <p class="text-sm text-gray-text">Memuat laporan...</p>
    </div>

    <!-- Tabel Laporan Harian -->
    <div v-else class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden">
      <div class="p-5 border-b border-light-border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <h3 class="text-lg font-bold text-dark">Tabel Laporan Harian</h3>
        <div class="relative">
          <Search class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" />
          <input v-model="searchQuery" type="text" placeholder="Cari tanggal atau poli..." class="pl-10 pr-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-gray-50/50 w-64" />
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="border-b border-light-border bg-gray-50/50">
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Tanggal</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Poli</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Total Pasien</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Rata-rata Waktu Tunggu</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Status Layanan</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-border">
            <tr v-for="row in paginatedReports" :key="row.id" class="hover:bg-mint/30 transition-colors">
              <td class="px-5 py-4 font-medium text-dark">{{ row.date }}</td>
              <td class="px-5 py-4 text-dark">{{ row.poli }}</td>
              <td class="px-5 py-4 font-medium text-dark">{{ row.totalPatients }}</td>
              <td class="px-5 py-4" :class="row.avgWait > 20 ? 'text-error font-semibold' : 'text-dark'">{{ row.avgWait }} mnt</td>
              <td class="px-5 py-4 text-center">
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold" :class="row.status === 'Optimal' ? 'bg-action/10 text-action' : 'bg-red-50 text-error'">
                  {{ row.status }}
                </span>
              </td>
              <td class="px-5 py-4 text-center">
                <button class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors">
                  <Eye class="w-4 h-4 text-primary" />
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="px-5 py-4 border-t border-light-border flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-sm text-gray-text">Menampilkan {{ paginationStart }}-{{ paginationEnd }} dari {{ filteredReports.length }} data</p>
        <div class="flex items-center gap-1.5">
          <button @click="currentPage > 1 && currentPage--" :disabled="currentPage === 1" class="p-2 rounded-lg border border-light-border text-gray-text hover:bg-gray-50 transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
            <ChevronLeft class="w-4 h-4" />
          </button>
          <button v-for="page in totalPages" :key="page" @click="currentPage = page" class="w-9 h-9 rounded-lg text-sm font-semibold transition-all" :class="currentPage === page ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-gray-text hover:bg-gray-100 border border-light-border'">
            {{ page }}
          </button>
          <button @click="currentPage < totalPages && currentPage++" :disabled="currentPage === totalPages" class="p-2 rounded-lg border border-light-border text-gray-text hover:bg-gray-50 transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
            <ChevronRight class="w-4 h-4" />
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import {
  UsersRound, Clock, Building2,
  FileText, Sheet, MoreVertical, Search, Eye,
  ChevronLeft, ChevronRight
} from 'lucide-vue-next'
import { api } from '../../../utils/api'
import Swal from 'sweetalert2'

const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000'
const selectedPeriod = ref('this-month')
const searchQuery = ref('')
const currentPage = ref(1)
const loading = ref(false)
const perPage = 4

const chartColors = ['bg-primary', 'bg-action', 'bg-amber-500', 'bg-blue-500', 'bg-purple-500', 'bg-pink-500', 'bg-cyan-500']
const visitChart = ref([])
const poliDistribution = ref([])
const reports = ref([])
const chartGroup = ref('monthly')
const chartMenuOpen = ref(false)
const poliMenuOpen = ref(false)
const showPoliNumbers = ref(false)

const now = new Date()
const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des']

const getDateRange = (period) => {
  const today = new Date()
  let from, to
  switch (period) {
    case 'last-month':
      from = new Date(today.getFullYear(), today.getMonth() - 1, 1)
      to = new Date(today.getFullYear(), today.getMonth(), 0)
      break
    case 'last-3':
      from = new Date(today.getFullYear(), today.getMonth() - 3, 1)
      to = new Date(today.getFullYear(), today.getMonth() + 1, 0)
      break
    default:
      from = new Date(today.getFullYear(), today.getMonth(), 1)
      to = new Date(today.getFullYear(), today.getMonth() + 1, 0)
  }
  return {
    from: from.toISOString().split('T')[0],
    to: to.toISOString().split('T')[0],
  }
}

const periodLabels = computed(() => {
  const today = new Date()
  const thisMonth = `${monthNames[today.getMonth()]} ${today.getFullYear()}`
  const last = new Date(today.getFullYear(), today.getMonth() - 1, 1)
  const lastMonth = `${monthNames[last.getMonth()]} ${last.getFullYear()}`
  return { thisMonth, lastMonth }
})

const maxVisitValue = computed(() => Math.max(...visitChart.value.map(b => b.value), 1))

const setChartGrouping = (mode) => {
  chartGroup.value = mode
  fetchReports()
}

const summary = ref({
  totalVisits: 0,
  avgWaitTime: 0,
  busiestPoli: '-',
  busiestPoliVisits: 0,
})

const fetchReports = async () => {
  loading.value = true
  const { from, to } = getDateRange(selectedPeriod.value)
  try {
    const result = await api.get('/api/admin/stats/global', { from_date: from, to_date: to })
    const data = result?.data || result
    if (data) {
      const busiest = Array.isArray(data.busiest_poli) && data.busiest_poli.length > 0
        ? data.busiest_poli[0]
        : null
      summary.value = {
        totalVisits: data.total_visits || 0,
        avgWaitTime: data.avg_wait_time || data.avgWaitTime || 0,
        busiestPoli: busiest?.poli_name || '-',
        busiestPoliVisits: busiest?.total || 0,
      }

      if (Array.isArray(data.daily_trend)) {
        if (chartGroup.value === 'yearly') {
          const yearBuckets = {}
          data.daily_trend.forEach(d => {
            if (d.appointment_date) {
              const key = d.appointment_date.slice(0, 4)
              yearBuckets[key] = (yearBuckets[key] || 0) + (d.total || 0)
            }
          })
          visitChart.value = Object.entries(yearBuckets).map(([key, total]) => ({ label: key, value: total }))
        } else if (chartGroup.value === 'monthly') {
          const monthBuckets = {}
          data.daily_trend.forEach(d => {
            if (d.appointment_date) {
              const key = d.appointment_date.slice(0, 7)
              monthBuckets[key] = (monthBuckets[key] || 0) + (d.total || 0)
            }
          })
          const monthLabels = { '01': 'Jan', '02': 'Feb', '03': 'Mar', '04': 'Apr', '05': 'Mei', '06': 'Jun', '07': 'Jul', '08': 'Agu', '09': 'Sep', '10': 'Okt', '11': 'Nov', '12': 'Des' }
          visitChart.value = Object.entries(monthBuckets).map(([key, total]) => {
            const [y, m] = key.split('-')
            return { label: monthLabels[m] + ' ' + y, value: total }
          })
        } else {
          visitChart.value = data.daily_trend.map(d => {
            const raw = d.appointment_date || ''
            const dateStr = raw.includes('T') ? raw.split('T')[0] : raw
            const parts = dateStr.split('-')
            const label = parts.length >= 3 ? parts[2] + '/' + parts[1] + '/' + parts[0] : dateStr
            return { label, value: d.total || 0 }
          })
        }
      }

      if (Array.isArray(data.busiest_poli)) {
        const colors = ['bg-primary', 'bg-action', 'bg-amber-500', 'bg-blue-500', 'bg-purple-500']
        const maxTotal = Math.max(...data.busiest_poli.map(p => p.total), 1)
        poliDistribution.value = data.busiest_poli.map((p, i) => ({
          name: p.poli_name || '-',
          percentage: Math.round((p.total / maxTotal) * 100),
          color: colors[i % colors.length],
          total: p.total,
        }))
      }
    }
    // Fetch laporan harian dengan range dari export-monthly endpoint
    try {
      const reportRes = await api.get('/api/admin/reports/export-monthly', { format: 'json', from_date: from, to_date: to })
      const reportData = reportRes?.data || []
      reports.value = reportData.map((r, i) => ({
        id: i + 1,
        date: r.date || '-',
        poli: r.poli || '-',
        totalPatients: r.total_patients || 0,
        avgWait: r.avg_wait || 0,
        status: r.status || 'Optimal',
      }))
    } catch (e) {
      Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal memuat laporan harian: ' + e.message })
    }
  } catch (e) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal memuat data laporan: ' + e.message })
  } finally {
    loading.value = false
  }
}

const filteredReports = computed(() => {
  const query = searchQuery.value.toLowerCase()
  return reports.value.filter(r => r.date.toLowerCase().includes(query) || r.poli.toLowerCase().includes(query))
})

const totalPages = computed(() => Math.ceil(filteredReports.value.length / perPage) || 1)
const paginationStart = computed(() => (currentPage.value - 1) * perPage + 1)
const paginationEnd = computed(() => Math.min(currentPage.value * perPage, filteredReports.value.length))
const paginatedReports = computed(() => {
  const start = (currentPage.value - 1) * perPage
  return filteredReports.value.slice(start, start + perPage)
})

const formatExtensions = { pdf: 'pdf', excel: 'xlsx', csv: 'csv' }

const exportReport = async (format) => {
  try {
    const ext = formatExtensions[format] || format
    const { from, to } = getDateRange(selectedPeriod.value)
    const params = new URLSearchParams({ format, from_date: from, to_date: to })
    const response = await fetch(`${API_BASE_URL}/api/admin/reports/export-monthly?${params}`, { credentials: 'include' })
    if (response.ok) {
      const blob = await response.blob()
      const a = document.createElement('a')
      a.href = URL.createObjectURL(blob)
      a.download = `laporan-bulanan.${ext}`
      a.click()
    } else {
      const err = await response.json().catch(() => ({}))
      Swal.fire({ icon: 'error', title: 'Gagal Export', text: err.message || 'Terjadi kesalahan' })
    }
  } catch (e) {
    Swal.fire({ icon: 'error', title: 'Gagal Export', text: e.message })
  }
}

const closeMenus = (e) => {
  if (!e.target.closest('.relative')) {
    chartMenuOpen.value = false
    poliMenuOpen.value = false
  }
}

onMounted(() => {
  fetchReports()
  document.addEventListener('click', closeMenus)
})

onUnmounted(() => {
  document.removeEventListener('click', closeMenus)
})
</script>
