<template>
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <h1 class="text-2xl font-bold text-dark">Jadwal Praktik Dokter</h1>
    </div>

    <div class="bg-white rounded-2xl border border-light-border shadow-sm p-5 flex flex-col sm:flex-row items-center justify-between gap-4">
      <div class="flex items-center gap-4">
        <div class="w-14 h-14 rounded-full bg-primary/10 flex items-center justify-center text-xl font-bold text-primary">{{ userInitials }}</div>
        <div>
          <h3 class="text-lg font-bold text-dark">{{ userData?.name || '-' }}</h3>
          <p class="text-sm text-gray-text">Dokter</p>
        </div>
      </div>
    </div>

    <div class="flex items-center justify-between">
      <h2 class="text-xl font-bold text-dark">{{ monthYear }}</h2>
    </div>

    <div class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden">
      <div class="grid grid-cols-7 divide-x divide-light-border">
        <div v-for="day in weekDays" :key="day.key" class="min-h-[240px]">
          <div class="text-center py-3 border-b border-light-border" :class="day.isToday ? 'bg-mint/40' : ''">
            <p class="text-xs font-bold uppercase" :class="day.isToday ? 'text-primary' : 'text-gray-text'">{{ day.dayName }}</p>
            <p class="text-2xl font-bold" :class="day.isToday ? 'text-primary' : 'text-dark'">{{ day.date }}</p>
            <p class="text-[10px] text-gray-text mt-0.5">{{ day.dateFull }}</p>
            <span v-if="day.isToday" class="text-[10px] font-bold text-white bg-primary px-2 py-0.5 rounded-full">HARI INI</span>
          </div>
          <div class="p-2 space-y-2">
            <div v-for="slot in day.slots" :key="slot.time" class="rounded-lg p-2.5 text-xs" :class="slotClass(slot.shift)">
              <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold mb-1" :class="shiftBadge(slot.shift)">{{ slot.shift }}</span>
              <p class="font-bold text-dark">{{ slot.time }}</p>
              <p class="text-gray-text">{{ slot.poli }}</p>
            </div>
            <p v-if="day.slots.length === 0" class="text-xs text-gray-text text-center py-4 font-medium">Libur</p>
          </div>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center"><UsersRound class="w-6 h-6 text-primary" /></div>
        <div>
          <p class="text-sm text-gray-text font-medium">Antrean Hari Ini</p>
          <p class="text-3xl font-bold text-dark">{{ stats.total }}</p>
        </div>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-action/10 flex items-center justify-center"><Clock class="w-6 h-6 text-action" /></div>
        <div>
          <p class="text-sm text-gray-text font-medium">Sedang Diperiksa</p>
          <p class="text-3xl font-bold text-dark">{{ stats.in_progress }}</p>
        </div>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center"><CircleCheck class="w-6 h-6 text-green-600" /></div>
        <div>
          <p class="text-sm text-gray-text font-medium">Selesai Hari Ini</p>
          <p class="text-3xl font-bold text-dark">{{ stats.done }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { UsersRound, Clock, CircleCheck } from 'lucide-vue-next'
import { api, getUserData } from '../../../utils/api'

const userData = getUserData()
const schedules = ref([])
const stats = ref({ total: 0, in_progress: 0, done: 0 })

const userInitials = computed(() => {
  const n = userData?.name || 'D'
  return n.split(' ').map(w => w[0]).join('').substring(0, 2).toUpperCase()
})

const dayNames = ['MIN', 'SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB']

const monthYear = computed(() => {
  const today = new Date()
  return today.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' })
})

const weekDays = computed(() => {
  const today = new Date()
  const startOfWeek = new Date(today)
  startOfWeek.setDate(today.getDate() - today.getDay())

  return Array.from({ length: 7 }, (_, i) => {
    const date = new Date(startOfWeek)
    date.setDate(startOfWeek.getDate() + i)
    const daySchedule = schedules.value.filter(s => s.day_of_week === i)
    const dayNum = date.getDate()

    return {
      key: i,
      dayName: dayNames[i],
      date: dayNum,
      dateFull: `${String(dayNum).padStart(2, '0')}-${String(date.getMonth() + 1).padStart(2, '0')}-${date.getFullYear()}`,
      isToday: i === today.getDay(),
      slots: daySchedule.map(s => ({
        shift: s.start_time < '12:00' ? 'PAGI' : 'SORE',
        time: `${s.start_time?.slice(0, 5) || '--'}-${s.end_time?.slice(0, 5) || '--'}`,
        poli: s.poli_name || '-',
      })),
    }
  })
})

const fetchData = async () => {
  try {
    const [schedRes, statsRes] = await Promise.all([
      api.get('/api/doctor/schedules'),
      api.get('/api/queue/stats', { appointment_date: new Date().toISOString().split('T')[0] }).catch(() => ({ data: {} })),
    ])
    schedules.value = schedRes?.data || []
    stats.value = statsRes?.data || { total: 0, in_progress: 0, done: 0 }
  } catch (e) {
    console.error('Gagal fetch:', e)
  }
}

const slotClass = (shift) => shift === 'PAGI' ? 'bg-mint/40 border border-primary/20' : 'bg-amber-50/60 border border-amber-200/40'
const shiftBadge = (shift) => shift === 'PAGI' ? 'bg-primary/10 text-primary' : 'bg-amber-100 text-amber-700'

onMounted(fetchData)
</script>
