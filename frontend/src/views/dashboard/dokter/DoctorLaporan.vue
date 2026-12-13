<!--
  HALAMAN LAPORAN & STATISTIK - DOKTER
  Sesuai Figma node 295-1032.
  Stat cards, tren kunjungan chart, distribusi jenis pasien, kepuasan pasien.
-->
<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-dark">Laporan & Statistik</h1>
        <p class="text-sm text-gray-text mt-1">Ringkasan performa pelayanan bulan ini.</p>
      </div>
      <div class="flex items-center gap-3">
        <div>
          <select v-model="exportMonth" class="px-3 py-2 text-sm border border-light-border rounded-xl bg-white text-dark font-medium">
            <option v-for="m in 12" :key="m" :value="m">{{ monthlyLabels[m - 1] }}</option>
          </select>
        </div>
        <button @click="exportReport('xlsx')" class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20">
          <Download class="w-4 h-4" />
          Export Excel
        </button>
      </div>
    </div>

    <!-- Stat Cards Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm">
        <div class="flex items-center justify-between mb-2">
          <p class="text-sm font-medium text-gray-text">Pasien Selesai (Hari Ini)</p>
          <CircleCheck class="w-5 h-5 text-action" />
        </div>
        <p class="text-3xl font-bold text-dark">{{ stats.todayDone }}</p>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm">
        <div class="flex items-center justify-between mb-2">
          <p class="text-sm font-medium text-gray-text">Total Pasien (Bulan Ini)</p>
          <UsersRound class="w-5 h-5 text-primary" />
        </div>
        <p class="text-3xl font-bold text-dark">{{ stats.monthlyTotal }}</p>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm">
        <div class="flex items-center justify-between mb-2">
          <p class="text-sm font-medium text-gray-text">Rata-rata Waktu Layanan</p>
          <Clock class="w-5 h-5 text-amber-500" />
        </div>
        <p class="text-3xl font-bold text-dark">{{ stats.avgTime }} <span class="text-base font-medium text-gray-text">mnt</span></p>
      </div>
      <!-- Kepuasan Pasien - Highlighted -->
      <div class="bg-primary rounded-2xl p-5 shadow-md shadow-primary/20 text-white">
        <div class="flex items-center justify-between mb-2">
          <p class="text-sm font-medium text-white/80">Kepuasan Pasien</p>
          <Star class="w-5 h-5 text-white" />
        </div>
        <p class="text-3xl font-bold">{{ stats.satisfaction }} <span class="text-base font-medium text-white/70">/ 5.0</span></p>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Tren Kunjungan Chart -->
      <div class="lg:col-span-2 bg-white rounded-2xl border border-light-border shadow-sm p-6">
        <div class="flex items-center justify-between mb-5">
          <h3 class="text-lg font-bold text-dark">Tren Kunjungan Bulanan</h3>
          <select v-model="selectedYear" @change="fetchRecap" class="px-3 py-1.5 text-sm border border-light-border rounded-lg bg-white text-dark font-medium">
            <option v-for="y in availableYears" :key="y" :value="y">Tahun {{ y }}</option>
          </select>
        </div>
        <!-- Simple Bar Chart -->
        <div class="h-48 flex items-end justify-between gap-2 px-2">
          <div v-for="(bar, i) in chartData" :key="i" class="flex-1 flex flex-col items-center gap-1.5">
            <div class="relative w-full group">
              <div class="absolute -top-7 left-1/2 -translate-x-1/2 bg-dark text-white text-xs font-bold px-2 py-0.5 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-10">{{ bar.value }}</div>
              <div class="w-full rounded-t-md transition-all hover:opacity-80 cursor-pointer bg-primary/80 hover:bg-primary" :style="{ height: Math.max(8, bar.value / maxChartValue(chartData) * 160) + 'px' }"></div>
            </div>
            <span class="text-[9px] text-gray-text font-medium">{{ bar.label }}</span>
          </div>
        </div>
      </div>

      <!-- Distribusi Jenis Pasien -->
      <div class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
        <h3 class="text-lg font-bold text-dark mb-5">Distribusi Jenis Pasien</h3>
        <!-- Simple Donut Placeholder -->
        <div class="flex flex-col items-center mb-6">
          <div class="w-36 h-36 rounded-full border-[16px] border-primary relative mb-3" style="border-right-color: #E8F5E9; border-bottom-color: #E8F5E9;">
            <div class="absolute inset-0 flex items-center justify-center flex-col">
              <p class="text-2xl font-bold text-dark">{{ totalDistribution }}</p>
              <p class="text-xs text-gray-text">Total</p>
            </div>
          </div>
        </div>
        <div class="space-y-3">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-primary"></span><span class="text-sm text-dark font-medium">BPJS Kesehatan</span></div>
            <span class="text-sm font-bold text-dark">{{ bpjsPercent }}%</span>
          </div>
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#E8F5E9]"></span><span class="text-sm text-dark font-medium">Umum / Asuransi Lain</span></div>
            <span class="text-sm font-bold text-dark">{{ umumPercent }}%</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { Download, CircleCheck, TrendingUp, UsersRound, Clock, Star } from 'lucide-vue-next'
import { api } from '../../../utils/api'
import Swal from 'sweetalert2'

const chartData = ref(Array.from({ length: 12 }, (_, i) => ({ label: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'][i], value: 0 })))
const stats = ref({
  todayDone: 0,
  monthlyTotal: 0,
  avgTime: 0,
  satisfaction: 0,
})
const distribution = ref({ bpjs: 0, umum: 0 })

const totalDistribution = computed(() => distribution.value.bpjs + distribution.value.umum)
const bpjsPercent = computed(() => {
  const t = totalDistribution.value
  return t > 0 ? Math.round((distribution.value.bpjs / t) * 100) : 0
})
const umumPercent = computed(() => {
  const t = totalDistribution.value
  return t > 0 ? Math.round((distribution.value.umum / t) * 100) : 0
})

const monthlyLabels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']

const thisYear = new Date().getFullYear()
const selectedYear = ref(thisYear)
const availableYears = Array.from({ length: 5 }, (_, i) => thisYear - i)
const exportMonth = ref(new Date().getMonth() + 1)

let pollInterval = null

const fetchRecap = async () => {
  try {
    const today = new Date().toISOString().split('T')[0]
    const thisMonth = new Date().getMonth() + 1

    const fromDate = new Date(selectedYear.value, 0, 1).toISOString().split('T')[0]
    const toDate = new Date(selectedYear.value, 11, 31).toISOString().split('T')[0]

    const [statsRes, queueRes, doctorStatsRes] = await Promise.all([
      api.get('/api/queue/stats', { appointment_date: today }).catch(() => ({ data: {} })),
      api.get('/api/queue', { appointment_date: today }).catch(() => ({ data: [] })),
      api.get('/api/doctor/stats', {
        from_date: fromDate,
        to_date: toDate,
      }).catch(() => ({ data: {} })),
    ])
    const s = statsRes?.data || {}

    const doctorStats = doctorStatsRes?.data || doctorStatsRes

    let monthCounts = Array(12).fill(0)
    if (Array.isArray(doctorStats?.daily_trend)) {
      doctorStats.daily_trend.forEach(d => {
        if (d.appointment_date) {
          const m = new Date(d.appointment_date).getMonth()
          monthCounts[m] += (d.total || 0)
        }
      })
      chartData.value = monthCounts.map((v, i) => ({ label: monthlyLabels[i], value: v }))
    }

    // Calculate avg service time from today's queue data
    const queues = queueRes?.data || queueRes || []
    const doneQueues = queues.filter(q => q.status === 'done' && q.started_at && q.finished_at)
    let avgTime = 0
    if (doneQueues.length > 0) {
      const totalMinutes = doneQueues.reduce((sum, q) => {
        const start = new Date(q.started_at)
        const end = new Date(q.finished_at)
        return sum + (end - start) / 60000
      }, 0)
      avgTime = Math.round(totalMinutes / doneQueues.length)
    }

    stats.value = {
      todayDone: s.done || 0,
      monthlyTotal: monthCounts[thisMonth - 1] || 0,
      avgTime,
      satisfaction: 4.8,
    }

    distribution.value = {
      bpjs: doctorStats?.distribution?.bpjs || 0,
      umum: doctorStats?.distribution?.umum || 0,
    }
  } catch (e) {
    console.error('Gagal fetch laporan dokter:', e)
  }
}

const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || ''

const exportReport = async (format) => {
  try {
    const params = new URLSearchParams({ format, month: exportMonth.value, year: selectedYear.value })
    const response = await fetch(`${API_BASE_URL}/api/doctor/reports/export-monthly?${params}`, { credentials: 'include' })
    if (response.ok) {
      const blob = await response.blob()
      const a = document.createElement('a')
      a.href = URL.createObjectURL(blob)
      const monthStr = String(exportMonth.value).padStart(2, '0')
      a.download = `laporan-dokter-${selectedYear.value}-${monthStr}.xlsx`
      a.click()
    } else {
      const err = await response.json().catch(() => ({}))
      Swal.fire({ icon: 'error', title: 'Gagal Export', text: err.message || 'Terjadi kesalahan' })
    }
  } catch (e) {
    Swal.fire({ icon: 'error', title: 'Gagal Export', text: e.message })
  }
}

const maxChartValue = (data) => Math.max(...data.map(d => d.value), 1)

onMounted(() => {
  fetchRecap()
  pollInterval = setInterval(fetchRecap, 30000)
})

onUnmounted(() => {
  if (pollInterval) clearInterval(pollInterval)
})
</script>
