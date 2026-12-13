<!--
  HALAMAN DASHBOARD DOKTER
  Sesuai Figma node 295-2.
  Fitur: Greeting, SOAP form pasien aktif, vital signs, antrean hari ini, jadwal praktik.
  
  TODO (Backend):
  - Fetch data pasien aktif dari API /api/doctor/current-patient
  - Fetch antrean hari ini dari API /api/doctor/queue/today
  - Submit SOAP via POST /api/doctor/soap
-->
<template>
  <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <!-- LEFT: Main Content -->
    <div class="xl:col-span-2 space-y-6">
      <!-- Greeting + Stats -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-dark">{{ greeting }}, {{ doctorName }}</h1>
          <p class="text-sm text-gray-text mt-1">{{ doctorSpecialty }} • {{ currentDateStr }}</p>
        </div>
        <div class="flex gap-6">
          <div class="text-center">
            <p class="text-[10px] text-gray-text font-semibold uppercase tracking-wider">Antrean</p>
            <p class="text-3xl font-bold text-primary">{{ queueCount }}</p>
          </div>
          <div class="text-center">
            <p class="text-[10px] text-gray-text font-semibold uppercase tracking-wider">Selesai</p>
            <p class="text-3xl font-bold text-action">{{ doneCount }}</p>
          </div>
        </div>
      </div>

      <!-- Notification Banner -->
      <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 flex items-start gap-3">
        <Info class="w-5 h-5 text-blue-500 mt-0.5 shrink-0" />
        <div>
          <p class="text-sm font-semibold text-dark">Pembaruan Sistem Formularium</p>
          <p class="text-sm text-gray-text">Terdapat penambahan daftar obat BPJS terbaru bulan Oktober 2023. Sistem e-Resep telah diperbarui otomatis.</p>
        </div>
      </div>

      <!-- Current Patient -->
      <div class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
        <!-- Patient Header -->
        <div v-if="currentPatient" class="flex items-center justify-between mb-5">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center text-lg font-bold">{{ patientInitials }}</div>
            <div>
              <h3 class="text-lg font-bold text-dark">{{ currentPatient.name }}</h3>
              <p class="text-sm text-gray-text">{{ currentPatient.rm }} • {{ currentPatient.jenis }} • {{ currentPatient.age ?? '-' }} thn</p>
            </div>
          </div>
          <div class="flex gap-2">
            <button @click="submitExamination" :disabled="submitting" class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 disabled:opacity-50">
              {{ submitting ? 'Menyimpan...' : 'Selesai Periksa' }}
            </button>
          </div>
        </div>
        <div v-else class="text-center py-8 text-gray-text">
          <p>Tidak ada pasien yang sedang diperiksa.</p>
        </div>

        <!-- Vital Signs -->
        <div v-if="currentPatient" class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-6">
          <div class="border border-light-border rounded-xl p-3 text-center">
            <p class="text-xs text-gray-text font-medium">Tekanan Darah</p>
            <p class="text-lg font-bold text-dark">{{ currentPatient.blood_pressure || '-' }} <span class="text-xs font-medium text-gray-text">mmHg</span></p>
          </div>
          <div class="border border-light-border rounded-xl p-3 text-center">
            <p class="text-xs text-gray-text font-medium">Suhu</p>
            <p class="text-lg font-bold text-dark">{{ currentPatient.temperature || '-' }} <span class="text-xs font-medium text-gray-text">°C</span></p>
          </div>
          <div class="border border-light-border rounded-xl p-3 text-center">
            <p class="text-xs text-gray-text font-medium">SpO2</p>
            <p class="text-lg font-bold text-dark">{{ currentPatient.spo2 || '-' }} <span class="text-xs font-medium text-gray-text">%</span></p>
          </div>
        </div>

        <!-- SOAP Form -->
        <div class="space-y-5">
          <div>
            <h4 class="text-sm font-bold text-dark mb-2">Subjective (S)</h4>
            <textarea v-model="soap.subjective" @input="handleSoapInput" rows="3" placeholder="Keluhan pasien..." class="w-full px-4 py-3 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all resize-none bg-gray-50/50"></textarea>
          </div>
          <div>
            <h4 class="text-sm font-bold text-dark mb-2">Objective (O)</h4>
            <textarea v-model="soap.objective" @input="handleSoapInput" rows="3" placeholder="Hasil pemeriksaan fisik..." class="w-full px-4 py-3 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all resize-none bg-gray-50/50"></textarea>
          </div>
          <div>
            <h4 class="text-sm font-bold text-dark mb-2">Assessment (A)</h4>
            <textarea v-model="soap.assessment" @input="handleSoapInput" rows="3" placeholder="Diagnosis..." class="w-full px-4 py-3 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all resize-none bg-gray-50/50"></textarea>
          </div>
          <div>
            <h4 class="text-sm font-bold text-dark mb-2">Plan (P)</h4>
            <textarea v-model="soap.plan" @input="handleSoapInput" rows="3" placeholder="Terapi dan tindakan..." class="w-full px-4 py-3 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all resize-none bg-gray-50/50"></textarea>
          </div>
          <div>
            <h4 class="text-sm font-bold text-dark mb-2">Resep Obat</h4>
            <div v-for="(rx, i) in prescriptions" :key="i" class="border border-light-border rounded-xl p-4 mb-3 space-y-3">
              <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-gray-text">Obat #{{ i + 1 }}</span>
                <button @click="prescriptions.splice(i, 1)" class="text-xs text-danger hover:underline">Hapus</button>
              </div>
              <div class="grid grid-cols-2 gap-3">
                <div class="col-span-2">
                  <label class="block text-xs font-medium text-dark mb-1">Nama Obat</label>
                  <input v-model="rx.medicine_name" type="text" placeholder="cth: Paracetamol 500mg" class="w-full px-3 py-2 text-sm border border-light-border rounded-lg focus:border-primary outline-none" />
                </div>
                <div>
                  <label class="block text-xs font-medium text-dark mb-1">Dosis</label>
                  <input v-model="rx.dosage" type="text" placeholder="cth: 1 tablet" class="w-full px-3 py-2 text-sm border border-light-border rounded-lg focus:border-primary outline-none" />
                </div>
                <div>
                  <label class="block text-xs font-medium text-dark mb-1">Frekuensi</label>
                  <input v-model="rx.frequency" type="text" placeholder="cth: 3x sehari" class="w-full px-3 py-2 text-sm border border-light-border rounded-lg focus:border-primary outline-none" />
                </div>
                <div>
                  <label class="block text-xs font-medium text-dark mb-1">Durasi</label>
                  <input v-model="rx.duration" type="text" placeholder="cth: 5 hari" class="w-full px-3 py-2 text-sm border border-light-border rounded-lg focus:border-primary outline-none" />
                </div>
                <div class="col-span-2">
                  <label class="block text-xs font-medium text-dark mb-1">Catatan</label>
                  <input v-model="rx.instructions" type="text" placeholder="cth: Sesudah makan" class="w-full px-3 py-2 text-sm border border-light-border rounded-lg focus:border-primary outline-none" />
                </div>
              </div>
            </div>
            <button @click="prescriptions.push({ medicine_name: '', dosage: '', frequency: '', duration: '', instructions: '' })" class="text-sm font-semibold text-primary hover:text-primary-dark transition-colors">
              + Tambah Obat
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT: Sidebar Widgets -->
    <div class="space-y-6">
      <!-- Antrean Hari Ini -->
      <div class="bg-white rounded-2xl border border-light-border shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-bold text-dark">Antrean Hari Ini</h3>
          <button class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors">
            <SlidersHorizontal class="w-4 h-4 text-gray-text" />
          </button>
        </div>
        <div class="space-y-3">
          <div v-for="(q, i) in queueList" :key="q.id" class="p-3 rounded-xl border transition-all" :class="q.status === 'in_progress' || q.status === 'called' ? 'border-primary bg-mint/40' : 'border-light-border hover:bg-gray-50'">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                <span class="text-sm font-bold text-primary w-6">{{ String(i + 1).padStart(2, '0') }}</span>
                <div>
                  <p class="text-sm font-semibold text-dark">{{ q.name }}</p>
                  <p class="text-xs text-gray-text">{{ q.type || q.jenis }} • {{ q.kunjungan || q.poli }} • {{ q.age ?? '-' }} thn</p>
                </div>
              </div>
              <span v-if="q.status === 'in_progress' || q.status === 'called'" class="px-2.5 py-1 rounded-md text-[10px] font-bold border border-primary text-primary">Diperiksa</span>
              <span v-else-if="q.status === 'registered' || q.status === 'booked'" class="px-2.5 py-1 rounded-md text-[10px] font-bold border border-light-border text-gray-text">Menunggu</span>
            </div>
          </div>
        </div>
        <button @click="$router.push('/dashboard/dokter/antrean')" class="w-full text-center text-sm font-semibold text-primary hover:text-primary-dark mt-4 transition-colors">
          Lihat Semua ({{ queueCount }})
        </button>
      </div>

      <!-- Jadwal Praktek Widget -->
      <div class="bg-white rounded-2xl border border-light-border shadow-sm p-5">
        <div class="flex flex-col items-center text-center">
          <div class="w-16 h-16 rounded-full bg-[#E8F5E9] flex flex-col items-center justify-center mb-3">
            <span class="text-[10px] font-bold text-primary uppercase leading-none">{{ currentMonth }}</span>
            <span class="text-xl font-bold text-primary leading-tight">{{ currentDay }}</span>
          </div>
          <h4 class="text-base font-bold text-dark">Jadwal Praktek</h4>
          <p class="text-sm text-gray-text mt-1">{{ practiceSchedule }}</p>
          <div class="flex items-center gap-1.5 mt-2">
            <span class="w-2 h-2 bg-action rounded-full animate-pulse"></span>
            <span class="text-xs font-semibold text-action">Sedang praktek</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { Info, SlidersHorizontal } from 'lucide-vue-next'
import { api, getUserData } from '../../../utils/api'
import Swal from 'sweetalert2'

const userData = getUserData()
const soap = ref({ subjective: '', objective: '', assessment: '', plan: '' })
const prescriptions = ref([])
const queueList = ref([])
const currentPatient = ref(null)
const submitting = ref(false)
const selectedQueueId = ref(null)
const currentPatientId = ref(null)
const hasEdited = ref(false)

const handleSoapInput = () => {
  hasEdited.value = true
}

const doctorName = computed(() => userData?.name || 'dr. Hendra')
const doctorSpecialty = ref('-')

const greeting = computed(() => {
  const hour = new Date().getHours()
  if (hour < 10) return 'Selamat Pagi'
  if (hour < 15) return 'Selamat Siang'
  return 'Selamat Sore'
})

const currentDateStr = computed(() => {
  return new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })
})

const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des']
const currentMonth = computed(() => monthNames[new Date().getMonth()].toUpperCase())
const currentDay = computed(() => new Date().getDate())

const todaySchedule = ref('Memuat...')
const queueCount = computed(() => queueList.value.length)
const doneCount = computed(() => queueList.value.filter(q => q.status === 'done').length)
const practiceSchedule = computed(() => todaySchedule.value)

const patientInitials = computed(() => {
  if (!currentPatient.value?.name) return '--'
  return currentPatient.value.name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase()
})

const fetchQueueList = async () => {
  try {
    const today = new Date().toISOString().split('T')[0]
    const [queueResult, scheduleResult] = await Promise.all([
      api.get('/api/queue', { appointment_date: today }),
      api.get('/api/doctor/schedules'),
    ])
    const sched = scheduleResult?.data || []
    const todaysSched = sched.find(s => s.day_of_week === new Date().getDay())
    todaySchedule.value = todaysSched
      ? `${todaysSched.start_time.slice(0, 5)} - ${todaysSched.end_time.slice(0, 5)} • ${todaysSched.poli_name}`
      : 'Tidak ada jadwal hari ini'
    doctorSpecialty.value = todaysSched?.poli_name || userData?.specialty || 'Poli'
    const data = queueResult?.data || []
    queueList.value = data.map((q, i) => ({
      id: q.id,
      name: q.patient?.name || q.name || '-',
      type: 'Umum',
      kunjungan: q.poli_name || q.doctor_schedule?.poli_name || '-',
      status: q.status,
      no: q.queue_number || String(q.queue_estimate || i + 1),
      rm: q.patient?.nik || '-',
      age: q.patient?.age ?? '-',
      selectionId: q.id,
      scheduleId: q.doctor_schedule?.id,
      poliName: q.doctor_schedule?.poli_name,
    }))
    if (!currentPatient.value) {
      const inProgress = queueList.value.find(q => q.status === 'in_progress' || q.status === 'called')
      if (inProgress) {
        selectedQueueId.value = inProgress.selectionId
        await fetchPatientDetail(inProgress)
      }
    }
  } catch (e) {
    console.error('Gagal fetch data dokter:', e)
  }
}

const fetchPatientDetail = async (inProgress) => {
  try {
    const detail = await api.get(`/api/doctor/queues/${inProgress.selectionId}/detail`)
    const d = detail?.data || detail
    currentPatient.value = {
      id: d.id,
      name: d.patient?.name || inProgress.name,
      rm: d.patient?.nik || inProgress.rm,
      jenis: d.patient_type === 'bpjs' ? 'BPJS' : 'Umum',
      age: d.patient?.age ?? (d.patient?.date_of_birth ? new Date().getFullYear() - new Date(d.patient.date_of_birth).getFullYear() : '-'),
      blood_pressure: d.screening?.blood_pressure || '-',
      pulse: d.screening?.pulse || '-',
      temperature: d.screening?.temperature_c ? String(d.screening.temperature_c) : '-',
      spo2: d.screening?.oxygen_saturation ? String(d.screening.oxygen_saturation) : '-',
    }
    currentPatientId.value = d.id
    hasEdited.value = false
    soap.value = {
      subjective: d.medical_record?.subjective || '',
      objective: d.medical_record?.objective || '',
      assessment: d.medical_record?.assessment || '',
      plan: d.medical_record?.plan || '',
    }
    const rxs = d.medical_record?.prescriptions || []
    prescriptions.value = rxs.length > 0
      ? rxs.map(r => ({ medicine_name: r.medicine_name, dosage: r.dosage || '', frequency: r.frequency || '', duration: r.duration || '', instructions: r.instructions || '' }))
      : []
  } catch (_) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: 'Tidak bisa memuat detail pasien. Periksa apakah pasien ini milik Anda.' })
    currentPatient.value = null
    selectedQueueId.value = null
  }
}

const submitExamination = async () => {
  if (!selectedQueueId.value) return
  submitting.value = true
  try {
    const payload = {
      subjective: soap.value.subjective,
      objective: soap.value.objective,
      assessment: soap.value.assessment,
      plan: soap.value.plan,
    }
    const validRxs = prescriptions.value.filter(r => r.medicine_name.trim())
    if (validRxs.length > 0) {
      payload.prescriptions = validRxs
    }
    await api.post(`/api/doctor/queues/${selectedQueueId.value}/examination`, payload)
    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Pemeriksaan berhasil disimpan!', timer: 2000, showConfirmButton: false })
    soap.value = { subjective: '', objective: '', assessment: '', plan: '' }
    prescriptions.value = []
    hasEdited.value = false
    currentPatient.value = null
    selectedQueueId.value = null
    await fetchQueueList()
  } catch (e) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: e.message })
  } finally {
    submitting.value = false
  }
}

let pollTimer = null

onMounted(() => {
  fetchQueueList()
  pollTimer = setInterval(fetchQueueList, 15000)
})
onUnmounted(() => { if (pollTimer) clearInterval(pollTimer) })
</script>
