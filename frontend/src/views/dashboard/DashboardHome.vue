<!-- Struktur utama UI komponen ini -->
<template>
  <div class="space-y-6">
    <!-- Welcome Header -->
    <div
      class="bg-gradient-to-r from-primary to-action rounded-2xl p-6 text-white shadow-lg relative overflow-hidden"
    >
      <!-- Decorative circles -->
      <div
        class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white/10 blur-2xl"
      ></div>
      <div
        class="absolute bottom-0 right-16 -mb-10 w-24 h-24 rounded-full bg-white/10 blur-xl"
      ></div>

      <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h2 class="text-2xl font-bold mb-1">Halo, {{ userName }}!</h2>
          <p class="text-white/80 text-sm">
            Semoga hari Anda menyenangkan. Berikut adalah ringkasan kesehatan Anda hari ini.
          </p>
        </div>
        <button
          @click="$router.push('/dashboard/pasien/jadwal')"
          class="bg-white text-primary font-semibold py-2 px-4 rounded-lg text-sm hover:bg-gray-50 transition-colors shadow-sm self-start md:self-auto shrink-0 active:scale-95"
        >
          Ambil Antrean Baru
        </button>
      </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div
        @click="$router.push('/dashboard/pasien/antrean')"
        class="bg-white p-5 rounded-2xl border border-light-border shadow-sm flex items-start gap-4 hover:shadow-md transition-shadow cursor-pointer"
      >
        <div
          class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 bg-mint text-primary"
        >
          <Users class="w-6 h-6" />
        </div>
        <div>
          <p class="text-xs text-gray-text font-medium mb-1">Antrean Saat Ini</p>
          <h3 class="text-2xl font-bold text-dark">{{ activeQueueNumber }}</h3>
          <p class="text-xs text-action mt-1 font-medium">{{ activeQueuePoli }}</p>
        </div>
      </div>

      <div
        class="bg-white p-5 rounded-2xl border border-light-border shadow-sm flex items-start gap-4 hover:shadow-md transition-shadow"
      >
        <div
          class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 bg-blue-50 text-blue-600"
        >
          <ClipboardList class="w-6 h-6" />
        </div>
        <div>
          <p class="text-xs text-gray-text font-medium mb-1">Total Kunjungan</p>
          <h3 class="text-2xl font-bold text-dark">{{ totalVisits }}</h3>
          <p class="text-xs text-gray-500 mt-1">Total kunjungan</p>
        </div>
      </div>

      <div
        class="bg-white p-5 rounded-2xl border border-light-border shadow-sm flex items-start gap-4 hover:shadow-md transition-shadow"
      >
        <div
          class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 bg-purple-50 text-purple-600"
        >
          <Pill class="w-6 h-6" />
        </div>
        <div>
          <p class="text-xs text-gray-text font-medium mb-1">Resep Aktif</p>
          <h3 class="text-2xl font-bold text-dark">{{ activePrescriptions }}</h3>
          <p class="text-xs text-purple-600 mt-1">Resep aktif</p>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Pemeriksaan Terdekat -->
      <div
        class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden flex flex-col"
      >
        <div class="p-5 border-b border-light-border flex items-center justify-between">
          <h3 class="font-bold text-dark">Pemeriksaan Terdekat</h3>
          <router-link
            to="/dashboard/pasien/jadwal"
            class="text-xs text-action hover:text-primary font-medium"
            >Lihat Semua</router-link
          >
        </div>
        <div class="p-5 flex-1">
          <div v-if="nearestExamination" class="bg-gray-50 border border-gray-100 rounded-xl p-4 flex gap-4 items-center">
            <div
              class="w-14 h-14 bg-white rounded-lg shadow-sm flex flex-col items-center justify-center shrink-0 border border-gray-100"
            >
              <span class="text-xs font-semibold text-red-500 uppercase">{{ nearestExamination.month }}</span>
              <span class="text-xl font-bold text-dark leading-none mt-0.5">{{ nearestExamination.day }}</span>
            </div>
            <div>
              <h4 class="font-bold text-dark text-sm mb-1">{{ nearestExamination.title }}</h4>
              <p class="text-xs text-gray-text flex items-center gap-1.5 mb-1">
                <Clock class="w-4 h-4 text-action" />
                {{ nearestExamination.time }}
              </p>
              <p class="text-xs text-gray-text flex items-center gap-1.5">
                <User class="w-4 h-4 text-action" />
                {{ nearestExamination.doctor }}
              </p>
            </div>
          </div>
          <p v-else class="text-sm text-gray-text text-center py-8">Tidak ada pemeriksaan terdekat.</p>
        </div>
      </div>

      <!-- Riwayat Kunjungan -->
      <div
        class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden flex flex-col"
      >
        <div class="p-5 border-b border-light-border flex items-center justify-between">
          <h3 class="font-bold text-dark">Riwayat Terakhir</h3>
          <button class="text-xs text-gray-400 hover:text-dark">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"
              />
            </svg>
          </button>
        </div>
        <div class="p-0 flex-1">
          <ul class="divide-y divide-light-border">
            <li v-for="visit in visitHistory" :key="visit.id"
              class="p-4 hover:bg-gray-50 flex items-center justify-between transition-colors cursor-pointer"
            >
              <div class="flex items-center gap-3">
                <div
                  class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 bg-blue-50 text-blue-600"
                >
                  <Activity class="w-5 h-5" />
                </div>
                <div>
                  <p class="text-sm font-semibold text-dark">{{ visit.poli_name || visit.poli }}</p>
                  <p class="text-xs text-gray-text">{{ visit.date || visit.visit_date }}</p>
                </div>
              </div>
              <span
                class="px-2.5 py-1 bg-green-100 text-green-700 rounded-md text-[10px] font-bold tracking-wide"
                >SELESAI</span
              >
            </li>
          </ul>
          <p v-if="visitHistory.length === 0" class="text-sm text-gray-text text-center py-8">Belum ada riwayat kunjungan.</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { Users, ClipboardList, Pill, Stethoscope, Activity, Clock, User } from 'lucide-vue-next'
import { api, getUserData, getPatientData } from '../../utils/api'

const userData = getUserData()
const patientData = getPatientData()
const userName = computed(() => userData?.name || patientData?.name || 'Pasien')

const activeQueueNumber = ref('0')
const activeQueuePoli = ref('-')
const totalVisits = ref(0)
const activePrescriptions = ref(0)
const nearestExamination = ref(null)
const visitHistory = ref([])

const fetchDashboard = async () => {
  try {
    const activeResult = await api.get('/api/patient/queues/active')
    if (activeResult?.data) {
      activeQueueNumber.value = activeResult.data.queue_estimate || '0'
      activeQueuePoli.value = activeResult.data.poli_name || '-'
      nearestExamination.value = {
        month: activeResult.data.appointment_date
          ? new Date(activeResult.data.appointment_date).toLocaleString('id', { month: 'short' })
          : '-',
        day: activeResult.data.appointment_date
          ? new Date(activeResult.data.appointment_date).getDate()
          : '-',
        title: `Konsultasi ${activeResult.data.poli_name || 'Poli'}`,
        time: activeResult.data.start_time
          ? `${activeResult.data.start_time.slice(0, 5)} WIB`
          : '-',
        doctor: activeResult.data.doctor_name || '-',
      }
    }
  } catch (_) {}

  try {
    const historyResult = await api.get('/api/patient/visits/history')
    const raw = historyResult?.data || []
    visitHistory.value = raw.slice(0, 5).map(v => ({
      id: v.id,
      poli_name: v.doctor_schedule?.poli?.name || v.doctorSchedule?.poli?.name || '-',
      date: v.appointment_date || '-',
      visit_date: v.appointment_date || '-',
      poli: v.doctor_schedule?.poli?.name || v.doctorSchedule?.poli?.name || '-',
    }))
    totalVisits.value = raw.length || 0
    activePrescriptions.value = raw.reduce((sum, v) => sum + ((v.medical_record?.prescriptions || v.medicalRecord?.prescriptions || []).length), 0)
  } catch (_) {}
}

onMounted(fetchDashboard)
</script>
