<!--
  HALAMAN PENDAFTARAN PASIEN - PERAWAT
  Sesuai Figma node 256-8018.
  Form pendaftaran pasien walk-in oleh perawat.
  
  TODO (Backend):
  - POST /api/nurse/patient/register untuk submit pendaftaran
  - Fetch poli list dari /api/poli
  - Validasi NIK duplikat via /api/patient/check-nik
-->
<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-dark">Pendaftaran Pasien</h1>
        <p class="text-sm text-gray-text mt-1">Daftarkan pasien baru untuk layanan rawat jalan.</p>
      </div>
      <div class="flex gap-3">
        <div class="bg-white border border-light-border rounded-xl px-4 py-2 flex items-center gap-2 text-sm">
          <Calendar class="w-4 h-4 text-primary" />
          <span class="font-medium text-dark">{{ todayDate }}</span>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Registration Form -->
      <div class="lg:col-span-2 bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden">
        <div class="p-6 border-b border-light-border bg-gradient-to-r from-primary/5 to-transparent">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
              <UserPlus class="w-5 h-5 text-primary" />
            </div>
            <div>
              <h3 class="font-bold text-dark">Form Pendaftaran</h3>
              <p class="text-xs text-gray-text">Isi data pasien dengan lengkap dan benar</p>
            </div>
          </div>
        </div>

        <div class="p-6 space-y-5">
          <!-- Informasi Pasien -->
          <div>
            <h4 class="text-sm font-bold text-dark mb-4 flex items-center gap-2">
              <span class="w-6 h-6 rounded-full bg-primary text-white text-xs flex items-center justify-center font-bold">1</span>
              Informasi Pasien
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Nama Lengkap <span class="text-error">*</span></label>
                <input v-model="form.name" type="text" placeholder="Masukkan nama lengkap pasien" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">NIK <span class="text-error">*</span></label>
                <input v-model="form.nik" type="text" placeholder="16 digit NIK" maxlength="16" pattern="\d{16}" title="NIK harus 16 digit angka" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Tanggal Lahir <span class="text-error">*</span></label>
                <input v-model="form.dob" type="date" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Jenis Kelamin <span class="text-error">*</span></label>
                <select v-model="form.gender" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-white">
                  <option value="">Pilih Jenis Kelamin</option>
                  <option value="L">Laki-laki</option>
                  <option value="P">Perempuan</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">No. Telepon</label>
                <input v-model="form.phone" type="tel" placeholder="08xxxxxxxxxx" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Alamat</label>
                <input v-model="form.address" type="text" placeholder="Alamat lengkap" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
            </div>
          </div>

          <hr class="border-light-border" />

          <!-- Informasi Kunjungan -->
          <div>
            <h4 class="text-sm font-bold text-dark mb-4 flex items-center gap-2">
              <span class="w-6 h-6 rounded-full bg-primary text-white text-xs flex items-center justify-center font-bold">2</span>
              Informasi Kunjungan
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Poli Tujuan <span class="text-error">*</span></label>
                <select v-model="form.poli" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-white">
                  <option value="">Pilih Poli</option>
                  <option v-for="p in poliList" :key="p.id" :value="p.id">{{ p.name }}</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Jenis Layanan <span class="text-error">*</span></label>
                <select v-model="form.jenis" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-white">
                  <option value="">Pilih Jenis</option>
                  <option>BPJS</option>
                  <option>Umum</option>
                </select>
              </div>
              <div v-if="form.jenis === 'BPJS'">
                <label class="block text-sm font-semibold text-dark mb-1.5">No. Kartu BPJS</label>
                <input v-model="form.bpjsNo" type="text" placeholder="13 digit nomor BPJS" maxlength="13" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
              <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-dark mb-1.5">Keluhan <span class="text-error">*</span></label>
                <textarea v-model="form.keluhan" rows="3" placeholder="Deskripsikan keluhan pasien..." class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all resize-none"></textarea>
              </div>
            </div>
          </div>

          <!-- Actions -->
          <div class="flex items-center justify-end gap-3 pt-2">
            <button @click="resetForm" class="px-5 py-2.5 text-sm font-semibold text-gray-text hover:text-dark transition-colors rounded-xl hover:bg-gray-100">
              Reset
            </button>
            <button @click="submitForm" class="flex items-center gap-2 px-6 py-2.5 text-sm font-semibold bg-primary text-white rounded-xl hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95">
              <Send class="w-4 h-4" />
              Daftarkan Pasien
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Info -->
      <div class="space-y-5">
        <!-- Pendaftaran Hari Ini -->
        <div class="bg-white rounded-2xl border border-light-border shadow-sm p-5">
          <h3 class="font-bold text-dark mb-4">Pendaftaran Hari Ini</h3>
          <div class="space-y-3">
            <div class="flex items-center justify-between p-3 rounded-xl bg-primary/5 border border-primary/10">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-primary/10 flex items-center justify-center">
                  <UsersRound class="w-4 h-4 text-primary" />
                </div>
                <span class="text-sm font-medium text-dark">Total Terdaftar</span>
              </div>
              <span class="text-xl font-bold text-primary">{{ statsToday.total }}</span>
            </div>
            <div class="flex items-center justify-between p-3 rounded-xl bg-action/5 border border-action/10">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-action/10 flex items-center justify-center">
                  <CircleCheck class="w-4 h-4 text-action" />
                </div>
                <span class="text-sm font-medium text-dark">Walk-in</span>
              </div>
              <span class="text-xl font-bold text-action">{{ statsToday.walkin }}</span>
            </div>
            <div class="flex items-center justify-between p-3 rounded-xl bg-amber-50/50 border border-amber-100">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center">
                  <Smartphone class="w-4 h-4 text-amber-600" />
                </div>
                <span class="text-sm font-medium text-dark">Online</span>
              </div>
              <span class="text-xl font-bold text-amber-600">{{ statsToday.online }}</span>
            </div>
          </div>
        </div>

        <!-- Pendaftaran Terakhir -->
        <div class="bg-white rounded-2xl border border-light-border shadow-sm p-5">
          <h3 class="font-bold text-dark mb-4">Pendaftaran Terakhir</h3>
          <div class="space-y-3">
            <div v-for="r in recentRegistrations" :key="r.id" class="flex items-center gap-3 p-2">
              <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold" :class="r.avatarBg">{{ r.initials }}</div>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-dark truncate">{{ r.name }}</p>
                <p class="text-[11px] text-gray-text">{{ r.poli }} • {{ r.time }}</p>
              </div>
              <span class="px-2 py-0.5 rounded-md text-[10px] font-bold" :class="r.jenis === 'BPJS' ? 'bg-primary/10 text-primary' : 'bg-action/10 text-action'">{{ r.jenis }}</span>
            </div>
          </div>
        </div>

        <!-- Info Card -->
        <div class="bg-gradient-to-br from-primary/5 to-action/5 rounded-2xl border border-primary/10 p-5">
          <div class="flex items-start gap-3">
            <Info class="w-5 h-5 text-primary shrink-0 mt-0.5" />
            <div>
              <p class="text-sm font-semibold text-dark mb-1">Catatan Penting</p>
              <p class="text-xs text-gray-text leading-relaxed">Pastikan pasien BPJS membawa surat rujukan dari faskes tingkat pertama. Dokumen yang tidak lengkap dapat menunda proses pendaftaran.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { Calendar, UserPlus, Send, UsersRound, CircleCheck, Smartphone, Info } from 'lucide-vue-next'
import { api } from '../../../utils/api'
import Swal from 'sweetalert2'

const todayDate = computed(() => {
  return new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })
})

const form = ref({
  name: '', nik: '', dob: '', gender: '', phone: '', address: '',
  poli: '', jenis: '', bpjsNo: '', insuranceName: '', keluhan: ''
})

const submitting = ref(false)
const poliList = ref([])
const recentRegistrations = ref([])
const statsToday = ref({ total: 0, walkin: 0, online: 0 })

const fetchData = async () => {
  try {
    const today = new Date().toISOString().split('T')[0]
    const [poliRes, statsRes, queueRes] = await Promise.all([
      api.get('/api/polis'),
      api.get('/api/queue/stats', { appointment_date: today }).catch(() => ({ data: {} })),
      api.get('/api/queue', { appointment_date: today, registration_channel: 'walkin' }).catch(() => ({ data: [] })),
    ])
    const poliData = poliRes?.data || poliRes?.poli || []
    poliList.value = poliData.map(p => ({ id: p.id, name: p.name }))
    const s = statsRes?.data || {}
    statsToday.value = {
      total: (s.registered || 0) + (s.waiting || 0) + (s.called || 0) + (s.in_progress || 0) + (s.done || 0),
      walkin: s.walk_in || s.walkin || 0,
      online: s.online || 0,
    }
    const queues = Array.isArray(queueRes?.data) ? queueRes.data : (Array.isArray(queueRes) ? queueRes : [])
    const avatarStyles = ['bg-primary/10 text-primary', 'bg-green-100 text-green-600', 'bg-amber-100 text-amber-600', 'bg-purple-100 text-purple-600', 'bg-teal-100 text-teal-600']
    recentRegistrations.value = queues
      .filter(q => q.registration_channel === 'walkin')
      .sort((a, b) => new Date(b.created_at || b.id) - new Date(a.created_at || a.id))
      .slice(0, 5)
      .map((q, i) => ({
        id: q.id,
        name: q.patient?.name || 'Unknown',
        poli: q.poli_name || '-',
        time: q.created_at ? new Date(q.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) : '-',
        jenis: q.patient_type === 'bpjs' ? 'BPJS' : (q.patient_type === 'umum' ? 'Umum' : 'Asuransi'),
        initials: (q.patient?.name || '??').split(' ').map(s => s[0]).join('').slice(0, 2).toUpperCase(),
        avatarBg: avatarStyles[i % avatarStyles.length],
      }))
  } catch (e) {
    console.error('Gagal fetch data:', e)
  }
}

const resetForm = () => {
  form.value = { name: '', nik: '', dob: '', gender: '', phone: '', address: '', poli: '', jenis: '', bpjsNo: '', insuranceName: '', keluhan: '' }
}

const submitForm = async () => {
  if (!form.value.name || !form.value.nik || !form.value.poli || !form.value.jenis || !form.value.keluhan) {
    Swal.fire({ icon: 'warning', title: 'Validasi', text: 'Mohon lengkapi semua field yang wajib diisi (*)' })
    return
  }
  if (!/^\d{16}$/.test(form.value.nik)) {
    Swal.fire({ icon: 'warning', title: 'Validasi', text: 'NIK harus 16 digit angka' })
    return
  }
  submitting.value = true
  const jenisMap = { 'BPJS': 'bpjs', 'Umum': 'umum' }
  try {
    await api.post('/api/queue/walk-in/register', {
      name: form.value.name,
      nik: form.value.nik,
      date_of_birth: form.value.dob || null,
      gender: form.value.gender || null,
      phone: form.value.phone || null,
      address: form.value.address || null,
      poli_id: form.value.poli,
      patient_type: jenisMap[form.value.jenis] || 'umum',
      priority_note: form.value.keluhan,
      appointment_date: new Date().toISOString().split('T')[0],
    })
    Swal.fire({ icon: 'success', title: 'Berhasil', text: `Pasien ${form.value.name} berhasil didaftarkan!`, timer: 2000, showConfirmButton: false })
    resetForm()
    await fetchData()
  } catch (e) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: e.message })
  } finally {
    submitting.value = false
  }
}

onMounted(fetchData)
</script>
