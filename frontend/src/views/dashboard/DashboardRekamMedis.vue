<template>
  <div class="space-y-6 max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden">
      <div class="p-6 border-b border-light-border">
        <h2 class="text-xl font-bold text-dark">Riwayat Rekam Medis</h2>
        <p class="text-sm text-gray-text mt-1">Riwayat diagnosis dan pemeriksaan Anda</p>
      </div>
      <div v-if="loading" class="p-8 text-sm text-gray-text text-center">Memuat data...</div>
      <div v-else-if="records.length === 0" class="p-8 text-sm text-gray-text text-center">Belum ada riwayat rekam medis.</div>
      <div v-else class="divide-y divide-light-border">
        <div v-for="r in records" :key="r.id" class="p-5 hover:bg-mint/30 transition-colors">
          <div class="flex items-start justify-between mb-3">
            <div>
              <p class="font-bold text-dark">{{ r.poli_name }}</p>
              <p class="text-xs text-gray-text">{{ r.date }} • {{ r.doctor_name }}</p>
            </div>
            <span class="px-2.5 py-1 bg-action/10 text-action rounded-md text-[10px] font-bold">SELESAI</span>
          </div>
          <div v-if="r.diagnosis" class="bg-gray-50 rounded-lg p-3 mt-2">
            <p class="text-xs font-semibold text-gray-text uppercase mb-1">Diagnosis</p>
            <p class="text-sm text-dark">{{ r.diagnosis }}</p>
          </div>
          <div v-if="r.prescriptions && r.prescriptions.length > 0" class="mt-2 flex flex-wrap gap-1.5">
            <span v-for="(p, pi) in r.prescriptions" :key="pi" class="inline-flex items-center gap-1 px-2 py-0.5 bg-blue-50 text-blue-700 rounded text-[10px] font-medium">
              <Pill class="w-3 h-3" /> {{ p.medicine_name }}
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { Pill } from 'lucide-vue-next'
import { api, getUserData, getPatientData } from '../../utils/api'

const userData = getUserData()
const patientData = getPatientData()
const records = ref([])
const loading = ref(true)

const fetchRecords = async () => {
  loading.value = true
  try {
    const result = await api.get('/api/patient/visits/history')
    const data = result?.data || []
    records.value = data.map(r => ({
      id: r.id,
      poli_name: r.doctor_schedule?.poli?.name || r.doctorSchedule?.poli?.name || '-',
      doctor_name: r.doctor_schedule?.doctor?.name || r.doctorSchedule?.doctor?.name || '-',
      date: r.appointment_date || '-',
      diagnosis: r.medical_record?.assessment || r.medicalRecord?.assessment || '-',
      prescriptions: r.medical_record?.prescriptions || r.medicalRecord?.prescriptions || [],
    }))
  } catch (e) {
    console.error('Gagal fetch rekam medis:', e)
  } finally {
    loading.value = false
  }
}

onMounted(fetchRecords)
</script>
