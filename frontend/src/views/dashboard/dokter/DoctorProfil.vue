<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-dark">Profil Dokter</h1>
        <p class="text-sm text-gray-text mt-1">Informasi dan jadwal praktik Anda.</p>
      </div>
      <button class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95">
        <Pencil class="w-4 h-4" /> Edit Profil
      </button>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
      <div class="xl:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
          <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
            <div class="w-28 h-28 rounded-full border-4 border-primary p-1 overflow-hidden">
              <div class="w-full h-full rounded-full bg-primary/10 flex items-center justify-center text-3xl font-bold text-primary">{{ userInitials }}</div>
            </div>
            <div class="text-center sm:text-left">
              <h2 class="text-2xl font-bold text-dark">{{ profile.name || '-' }}</h2>
              <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-bold bg-mint text-primary">{{ profile.email }}</span>
              <p class="text-sm text-gray-text mt-2">Dokter</p>
            </div>
          </div>

          <div class="grid grid-cols-3 divide-x divide-light-border mt-6 pt-5 border-t border-light-border">
            <div class="text-center px-4">
              <p class="text-[10px] text-gray-text font-semibold uppercase tracking-wider">Total Pasien</p>
              <p class="text-2xl font-bold text-action mt-1">{{ stats.totalPatients }}</p>
            </div>
            <div class="text-center px-4">
              <p class="text-[10px] text-gray-text font-semibold uppercase tracking-wider">Hari Ini</p>
              <p class="text-2xl font-bold text-primary mt-1">{{ stats.todayPatients }}</p>
            </div>
            <div class="text-center px-4">
              <p class="text-[10px] text-gray-text font-semibold uppercase tracking-wider">Selesai</p>
              <p class="text-2xl font-bold text-green-600 mt-1">{{ stats.doneToday }}</p>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <div class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
            <div class="flex items-center gap-2 mb-4">
              <IdCard class="w-5 h-5 text-primary" />
              <h3 class="text-lg font-bold text-dark">Detail Kontak</h3>
            </div>
            <div class="space-y-4">
              <div>
                <p class="text-xs text-gray-text font-medium uppercase tracking-wider">Email</p>
                <p class="text-sm font-semibold text-dark mt-1">{{ profile.email || '-' }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-text font-medium uppercase tracking-wider">Nama</p>
                <p class="text-sm font-semibold text-dark mt-1">{{ profile.name || '-' }}</p>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
            <div class="flex items-center gap-2 mb-4">
              <CalendarDays class="w-5 h-5 text-primary" />
              <h3 class="text-lg font-bold text-dark">Jadwal Praktik</h3>
            </div>
            <div v-if="schedules.length === 0" class="text-sm text-gray-text">Belum ada jadwal praktik.</div>
            <div v-for="s in schedules" :key="s.id" class="flex items-center justify-between py-2 border-b border-light-border last:border-0">
              <div>
                <p class="text-sm font-semibold text-dark">{{ s.day_label }}</p>
                <p class="text-xs text-gray-text">{{ s.poli_name }}</p>
              </div>
              <span class="text-xs font-semibold text-primary">{{ s.start_time?.slice(0, 5) }} - {{ s.end_time?.slice(0, 5) }}</span>
            </div>
          </div>
        </div>
      </div>

      <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-light-border shadow-sm p-5">
          <div class="flex items-center gap-2 mb-4">
            <Activity class="w-5 h-5 text-primary" />
            <h3 class="text-lg font-bold text-dark">Statistik</h3>
          </div>
          <div class="space-y-3">
            <div class="flex justify-between text-sm">
              <span class="text-gray-text">Total Pasien</span>
              <span class="font-bold text-dark">{{ stats.totalPatients }}</span>
            </div>
            <div class="flex justify-between text-sm">
              <span class="text-gray-text">Dalam Antrean</span>
              <span class="font-bold text-dark">{{ stats.waiting }}</span>
            </div>
            <div class="flex justify-between text-sm">
              <span class="text-gray-text">Diperiksa</span>
              <span class="font-bold text-dark">{{ stats.inProgress }}</span>
            </div>
            <div class="flex justify-between text-sm">
              <span class="text-gray-text">Selesai Hari Ini</span>
              <span class="font-bold text-green-600">{{ stats.doneToday }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { Pencil, IdCard, CalendarDays, Activity } from 'lucide-vue-next'
import { api, getUserData } from '../../../utils/api'

const userData = getUserData()
const profile = ref({ name: userData?.name || '-', email: userData?.email || '-' })
const schedules = ref([])
const stats = ref({ totalPatients: 0, todayPatients: 0, waiting: 0, inProgress: 0, doneToday: 0 })

const userInitials = computed(() => {
  const n = profile.value.name || 'D'
  return n.split(' ').map(w => w[0]).join('').substring(0, 2).toUpperCase()
})

const fetchData = async () => {
  try {
    const [schedRes, recapRes] = await Promise.all([
      api.get('/api/doctor/schedules'),
      api.get('/api/queue/stats', { appointment_date: new Date().toISOString().split('T')[0] }).catch(() => ({ data: {} })),
    ])
    schedules.value = schedRes?.data || []
    const s = recapRes?.data || {}
    stats.value = {
      totalPatients: (s.total || 0),
      todayPatients: (s.registered || 0) + (s.waiting || 0) + (s.called || 0) + (s.in_progress || 0),
      waiting: (s.waiting || 0) + (s.registered || 0),
      inProgress: (s.in_progress || 0) + (s.called || 0),
      doneToday: s.done || 0,
    }
  } catch (e) {
    console.error('Gagal fetch profil:', e)
  }
}

onMounted(fetchData)
</script>
