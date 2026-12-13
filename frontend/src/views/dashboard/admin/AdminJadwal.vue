<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-dark">Jadwal Dokter</h1>
        <p class="text-sm text-gray-text mt-1">Kelola jadwal praktik dokter per poli.</p>
      </div>
      <button @click="openCreateModal" class="bg-primary text-white px-4 py-2 rounded-xl text-sm font-semibold">
        Tambah Jadwal
      </button>
    </div>

    <div class="bg-white border border-light-border rounded-2xl p-4">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <input v-model="search" placeholder="Cari dokter / poli..." class="px-3 py-2 border border-light-border rounded-lg text-sm" />
        <select v-model="filterPoliId" class="px-3 py-2 border border-light-border rounded-lg text-sm">
          <option value="">Semua Poli</option>
          <option v-for="p in polis" :key="p.id" :value="String(p.id)">{{ p.name }}</option>
        </select>
        <select v-model="filterDay" class="px-3 py-2 border border-light-border rounded-lg text-sm">
          <option value="">Semua Hari</option>
          <option v-for="d in days" :key="d.value" :value="String(d.value)">{{ d.label }}</option>
        </select>
        <select v-model="filterActive" class="px-3 py-2 border border-light-border rounded-lg text-sm">
          <option value="">Semua Status</option>
          <option value="1">Aktif</option>
          <option value="0">Nonaktif</option>
        </select>
      </div>
    </div>

    <div class="bg-white border border-light-border rounded-2xl overflow-hidden">
      <div v-if="loading" class="p-6 text-sm text-gray-text">Memuat data...</div>
      <div v-else-if="error" class="p-6 text-sm text-error">{{ error }}</div>
      <div v-else class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="bg-gray-50 border-b border-light-border">
              <th class="px-4 py-3 text-left">Dokter</th>
              <th class="px-4 py-3 text-left">Poli</th>
              <th class="px-4 py-3 text-left">Hari</th>
              <th class="px-4 py-3 text-left">Jam</th>
              <th class="px-4 py-3 text-center">Kuota</th>
              <th class="px-4 py-3 text-center">Terisi</th>
              <th class="px-4 py-3 text-center">Sisa</th>
              <th class="px-4 py-3 text-center">Status</th>
              <th class="px-4 py-3 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="row in filteredRows" :key="row.id" class="border-b border-light-border last:border-b-0">
              <td class="px-4 py-3">{{ row.doctor_name }}</td>
              <td class="px-4 py-3">{{ row.poli_name }}</td>
              <td class="px-4 py-3">{{ row.day_label }}</td>
              <td class="px-4 py-3">{{ row.start_time.slice(0,5) }} - {{ row.end_time.slice(0,5) }}</td>
              <td class="px-4 py-3 text-center">{{ row.default_quota }}</td>
              <td class="px-4 py-3 text-center">{{ row.booked ?? 0 }}</td>
              <td class="px-4 py-3 text-center">
                <span :class="(row.remaining_quota ?? row.default_quota) > 0 ? 'text-action font-semibold' : 'text-error font-semibold'">
                  {{ row.remaining_quota ?? row.default_quota }}
                </span>
              </td>
              <td class="px-4 py-3 text-center">
                <span class="px-2 py-1 rounded-full text-xs" :class="row.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'">
                  {{ row.is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
              </td>
              <td class="px-4 py-3 text-center">
                <button @click="openEditModal(row)" class="text-primary mr-3">Edit</button>
                <button @click="removeSchedule(row)" class="text-error">Hapus</button>
              </td>
            </tr>
            <tr v-if="filteredRows.length === 0">
              <td colspan="9" class="px-4 py-6 text-center text-gray-text">Belum ada jadwal.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <Teleport to="body">
      <div v-if="showModal" class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4" @click.self="closeModal">
        <div class="bg-white rounded-2xl w-full max-w-lg p-5 space-y-4">
          <h3 class="text-lg font-bold text-dark">{{ editingId ? 'Edit Jadwal' : 'Tambah Jadwal' }}</h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div class="md:col-span-2">
              <label class="text-sm font-semibold text-dark">Dokter</label>
              <select v-model="form.doctor_id" class="w-full mt-1 px-3 py-2 border border-light-border rounded-lg text-sm">
                <option value="">Pilih Dokter</option>
                <option v-for="d in doctors" :key="d.id" :value="String(d.id)">{{ d.name }}</option>
              </select>
            </div>
            <div>
              <label class="text-sm font-semibold text-dark">Poli</label>
              <select v-model="form.poli_id" class="w-full mt-1 px-3 py-2 border border-light-border rounded-lg text-sm">
                <option value="">Pilih Poli</option>
                <option v-for="p in polis" :key="p.id" :value="String(p.id)">{{ p.name }}</option>
              </select>
            </div>
            <div>
              <label class="text-sm font-semibold text-dark">Hari</label>
              <select v-model="form.day_of_week" class="w-full mt-1 px-3 py-2 border border-light-border rounded-lg text-sm">
                <option value="">Pilih Hari</option>
                <option v-for="d in days" :key="d.value" :value="String(d.value)">{{ d.label }}</option>
              </select>
            </div>
            <div>
              <label class="text-sm font-semibold text-dark">Jam Mulai</label>
              <input v-model="form.start_time" type="time" class="w-full mt-1 px-3 py-2 border border-light-border rounded-lg text-sm" />
            </div>
            <div>
              <label class="text-sm font-semibold text-dark">Jam Selesai</label>
              <input v-model="form.end_time" type="time" class="w-full mt-1 px-3 py-2 border border-light-border rounded-lg text-sm" />
            </div>
            <div>
              <label class="text-sm font-semibold text-dark">Kuota</label>
              <input v-model.number="form.default_quota" type="number" min="1" class="w-full mt-1 px-3 py-2 border border-light-border rounded-lg text-sm" />
            </div>
            <div class="flex items-end gap-2">
              <input id="is_active" v-model="form.is_active" type="checkbox" />
              <label for="is_active" class="text-sm text-dark">Aktif</label>
            </div>
          </div>
          <div v-if="formError" class="text-sm text-error">{{ formError }}</div>
          <div class="flex justify-end gap-2">
            <button @click="closeModal" class="px-4 py-2 rounded-lg border border-light-border text-sm">Batal</button>
            <button @click="saveSchedule" :disabled="submitting" class="px-4 py-2 rounded-lg bg-primary text-white text-sm">
              {{ submitting ? 'Menyimpan...' : (editingId ? 'Simpan' : 'Tambah') }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import Swal from 'sweetalert2'

const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000'

const days = [
  { value: 0, label: 'Minggu' },
  { value: 1, label: 'Senin' },
  { value: 2, label: 'Selasa' },
  { value: 3, label: 'Rabu' },
  { value: 4, label: 'Kamis' },
  { value: 5, label: 'Jumat' },
  { value: 6, label: 'Sabtu' }
]

const loading = ref(false)
const error = ref('')
const rows = ref([])
const doctors = ref([])
const polis = ref([])

const search = ref('')
const filterPoliId = ref('')
const filterDay = ref('')
const filterActive = ref('')

const showModal = ref(false)
const editingId = ref(null)
const submitting = ref(false)
const formError = ref('')
const form = ref({
  doctor_id: '',
  poli_id: '',
  day_of_week: '',
  start_time: '',
  end_time: '',
  default_quota: 30,
  is_active: true
})

const filteredRows = computed(() => {
  const q = search.value.trim().toLowerCase()
  return rows.value.filter((r) => {
    const matchQ = !q || r.doctor_name.toLowerCase().includes(q) || r.poli_name.toLowerCase().includes(q)
    const matchPoli = !filterPoliId.value || String(r.poli_id) === filterPoliId.value
    const matchDay = !filterDay.value || String(r.day_of_week) === filterDay.value
    const matchActive = filterActive.value === '' || String(Number(r.is_active)) === filterActive.value
    return matchQ && matchPoli && matchDay && matchActive
  })
})

const fetchJson = async (url, options = {}) => {
  const res = await fetch(url, { headers: { 'Content-Type': 'application/json' }, credentials: 'include', ...options })
  const body = await res.json().catch(() => ({}))
  if (!res.ok) throw new Error(body.message || 'Terjadi kesalahan.')
  return body
}

const loadAll = async () => {
  loading.value = true
  error.value = ''
  try {
    const [scheduleRes, poliRes, doctorRes] = await Promise.all([
      fetchJson(`${API_BASE_URL}/api/admin/doctor-schedules`),
      fetchJson(`${API_BASE_URL}/api/admin/poli`),
      fetchJson(`${API_BASE_URL}/api/admin/doctors`)
    ])
    rows.value = scheduleRes.data || []
    polis.value = poliRes.data || []
    doctors.value = doctorRes.data || []
  } catch (e) {
    error.value = e.message
  } finally {
    loading.value = false
  }
}

const openCreateModal = () => {
  editingId.value = null
  formError.value = ''
  form.value = { doctor_id: '', poli_id: '', day_of_week: '', start_time: '', end_time: '', default_quota: 30, is_active: true }
  showModal.value = true
}

const openEditModal = (row) => {
  editingId.value = row.id
  formError.value = ''
  form.value = {
    doctor_id: String(row.doctor_id),
    poli_id: String(row.poli_id),
    day_of_week: String(row.day_of_week),
    start_time: row.start_time.slice(0, 5),
    end_time: row.end_time.slice(0, 5),
    default_quota: row.default_quota,
    is_active: !!row.is_active
  }
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
}

const saveSchedule = async () => {
  formError.value = ''
  submitting.value = true
  try {
    const payload = {
      doctor_id: Number(form.value.doctor_id),
      poli_id: Number(form.value.poli_id),
      day_of_week: Number(form.value.day_of_week),
      start_time: form.value.start_time,
      end_time: form.value.end_time,
      default_quota: Number(form.value.default_quota),
      is_active: !!form.value.is_active
    }
    const isEdit = !!editingId.value
    const url = isEdit
      ? `${API_BASE_URL}/api/admin/doctor-schedules/${editingId.value}`
      : `${API_BASE_URL}/api/admin/doctor-schedules`
    await fetchJson(url, { method: isEdit ? 'PUT' : 'POST', body: JSON.stringify(payload) })
    closeModal()
    await loadAll()
    Swal.fire({ icon: 'success', title: 'Berhasil', text: isEdit ? 'Jadwal berhasil diperbarui.' : 'Jadwal berhasil ditambahkan.', timer: 2000, showConfirmButton: false })
  } catch (e) {
    formError.value = e.message
    Swal.fire({ icon: 'error', title: 'Gagal', text: e.message })
  } finally {
    submitting.value = false
  }
}

const removeSchedule = async (row) => {
  const result = await Swal.fire({
    title: 'Hapus Jadwal?',
    text: `Hapus jadwal ${row.doctor_name} (${row.day_label})?`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#dc2626',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Ya, Hapus',
    cancelButtonText: 'Batal',
  })
  if (!result.isConfirmed) return
  try {
    await fetchJson(`${API_BASE_URL}/api/admin/doctor-schedules/${row.id}`, { method: 'DELETE' })
    await loadAll()
  } catch (e) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: e.message })
  }
}

onMounted(loadAll)
</script>
