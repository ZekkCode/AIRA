<!--
  HALAMAN KONFIGURASI SISTEM - ADMIN
  Sesuai Figma node 241-5277.
  Kelola pengaturan inti rumah sakit, parameter antrean, dan preferensi aplikasi.
  
  TODO (Backend):
  - Fetch konfigurasi dari API /api/admin/settings
  - Update konfigurasi via PUT /api/admin/settings
-->
<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-dark">Konfigurasi Sistem</h1>
        <p class="text-sm text-gray-text mt-1">Kelola pengaturan inti rumah sakit, parameter antrean, dan preferensi aplikasi untuk memastikan operasional yang optimal.</p>
      </div>
      <button 
        @click="saveSettings"
        :disabled="saving"
        class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95 whitespace-nowrap disabled:opacity-50"
      >
        <Save class="w-5 h-5" />
        {{ saving ? 'Menyimpan...' : 'Simpan Perubahan' }}
      </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
      <!-- Left Tab Navigation -->
      <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl border border-light-border shadow-sm p-2">
          <button 
            v-for="tab in tabs" 
            :key="tab.id"
            @click="activeTab = tab.id"
            class="flex items-center gap-3 w-full px-4 py-3 rounded-xl text-sm font-medium transition-all text-left"
            :class="activeTab === tab.id 
              ? 'bg-primary text-white shadow-md shadow-primary/20' 
              : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
          >
            <component :is="tab.icon" class="w-5 h-5" />
            {{ tab.label }}
          </button>
        </div>
      </div>

      <!-- Right Content Area -->
      <div class="lg:col-span-3 space-y-6">
        <!-- Tab 1: Profil Rumah Sakit -->
        <div v-if="activeTab === 'profil'" class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
          <div class="flex items-center gap-3 mb-1">
            <Building2 class="w-5 h-5 text-primary" />
            <h3 class="text-lg font-bold text-dark">Profil Rumah Sakit</h3>
          </div>
          <p class="text-sm text-gray-text mb-6">Informasi dasar yang akan ditampilkan pada struk, aplikasi pasien, dan laporan.</p>

          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Logo -->
            <div>
              <label class="block text-sm font-semibold text-dark mb-2">Logo Institusi</label>
              <div class="w-full h-40 bg-gray-50 border-2 border-dashed border-light-border rounded-xl flex flex-col items-center justify-center cursor-pointer hover:border-primary/40 transition-colors group">
                <img src="/images/logo-rs.jpg" alt="Logo RS" class="w-20 h-20 object-contain rounded-xl mb-2" />
                <span class="text-xs text-primary font-semibold group-hover:underline">Ganti Logo</span>
              </div>
              <p class="text-xs text-gray-text mt-2 text-center">Format: PNG, JPG (Maks. 2MB) — Rasio disarankan 1:1</p>
            </div>

            <!-- Form Fields -->
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Nama Rumah Sakit</label>
                <input v-model="settings.hospitalName" type="text" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-semibold text-dark mb-1.5">Nomor Izin Operasional</label>
                  <input v-model="settings.licenseNumber" type="text" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
                </div>
                <div>
                  <label class="block text-sm font-semibold text-dark mb-1.5">Telepon Utama</label>
                  <input v-model="settings.phone" type="text" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
                </div>
              </div>
            </div>
          </div>

          <div class="mt-4">
            <label class="block text-sm font-semibold text-dark mb-1.5">Alamat Lengkap</label>
            <textarea v-model="settings.address" rows="3" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all resize-none"></textarea>
          </div>
        </div>

        <!-- Tab 2: Pengaturan Antrean -->
        <div v-if="activeTab === 'antrean'" class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
          <div class="flex items-center gap-3 mb-1">
            <ListOrdered class="w-5 h-5 text-primary" />
            <h3 class="text-lg font-bold text-dark">Pengaturan Antrean</h3>
          </div>
          <p class="text-sm text-gray-text mb-6">Prefix antrean, estimasi waktu konsultasi, dan batas kuota harian.</p>

          <div class="space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Prefix Nomor Antrean</label>
                <input v-model="settings.queuePrefix" type="text" placeholder="A-" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Estimasi per Pasien (menit)</label>
                <input v-model.number="settings.estimationTime" type="number" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Batas Kuota Harian</label>
                <input v-model.number="settings.dailyQuota" type="number" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
            </div>
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
              <div>
                <p class="text-sm font-semibold text-dark">Auto-reset Antrean Harian</p>
                <p class="text-xs text-gray-text">Otomatis reset nomor antrean setiap pukul 00:00 WIB</p>
              </div>
              <button 
                @click="settings.autoReset = !settings.autoReset"
                class="w-12 h-7 rounded-full transition-colors flex items-center px-1"
                :class="settings.autoReset ? 'bg-primary' : 'bg-gray-300'"
              >
                <div class="w-5 h-5 bg-white rounded-full shadow-sm transition-transform" :class="settings.autoReset ? 'translate-x-5' : 'translate-x-0'"></div>
              </button>
            </div>
          </div>
        </div>

        <!-- Tab 3: Pengaturan Poli -->
        <div v-if="activeTab === 'poli'" class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
          <div class="flex items-center gap-3 mb-1">
            <ClipboardList class="w-5 h-5 text-primary" />
            <h3 class="text-lg font-bold text-dark">Pengaturan Poli</h3>
          </div>
          <p class="text-sm text-gray-text mb-6">Kelola jam operasional default dan kapasitas untuk setiap poliklinik.</p>

          <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Jam Buka Default</label>
                <input v-model="settings.defaultOpenTime" type="time" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Jam Tutup Default</label>
                <input v-model="settings.defaultCloseTime" type="time" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
            </div>
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
              <div>
                <p class="text-sm font-semibold text-dark">Notifikasi Kapasitas Penuh</p>
                <p class="text-xs text-gray-text">Kirim notifikasi otomatis ketika kapasitas poli mencapai 90%</p>
              </div>
              <button 
                @click="settings.capacityAlert = !settings.capacityAlert"
                class="w-12 h-7 rounded-full transition-colors flex items-center px-1"
                :class="settings.capacityAlert ? 'bg-primary' : 'bg-gray-300'"
              >
                <div class="w-5 h-5 bg-white rounded-full shadow-sm transition-transform" :class="settings.capacityAlert ? 'translate-x-5' : 'translate-x-0'"></div>
              </button>
            </div>
          </div>
        </div>

        <!-- Tab 4: Keamanan -->
        <div v-if="activeTab === 'keamanan'" class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
          <div class="flex items-center gap-3 mb-1">
            <Shield class="w-5 h-5 text-primary" />
            <h3 class="text-lg font-bold text-dark">Keamanan</h3>
          </div>
          <p class="text-sm text-gray-text mb-6">Pengaturan keamanan akun dan akses sistem.</p>

          <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
              <div>
                <p class="text-sm font-semibold text-dark">Two-Factor Authentication (2FA)</p>
                <p class="text-xs text-gray-text">Wajibkan 2FA untuk semua akun admin</p>
              </div>
              <button 
                @click="settings.twoFA = !settings.twoFA"
                class="w-12 h-7 rounded-full transition-colors flex items-center px-1"
                :class="settings.twoFA ? 'bg-primary' : 'bg-gray-300'"
              >
                <div class="w-5 h-5 bg-white rounded-full shadow-sm transition-transform" :class="settings.twoFA ? 'translate-x-5' : 'translate-x-0'"></div>
              </button>
            </div>
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
              <div>
                <p class="text-sm font-semibold text-dark">Auto-Logout</p>
                <p class="text-xs text-gray-text">Otomatis logout setelah 30 menit tidak aktif</p>
              </div>
              <button 
                @click="settings.autoLogout = !settings.autoLogout"
                class="w-12 h-7 rounded-full transition-colors flex items-center px-1"
                :class="settings.autoLogout ? 'bg-primary' : 'bg-gray-300'"
              >
                <div class="w-5 h-5 bg-white rounded-full shadow-sm transition-transform" :class="settings.autoLogout ? 'translate-x-5' : 'translate-x-0'"></div>
              </button>
            </div>
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Session Timeout (menit)</label>
              <input v-model.number="settings.sessionTimeout" type="number" class="w-full md:w-48 px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { Save, Building2, ListOrdered, ClipboardList, Shield } from 'lucide-vue-next'
import { api } from '../../../utils/api'
import Swal from 'sweetalert2'

const activeTab = ref('profil')
const saving = ref(false)
const loading = ref(false)

const tabs = [
  { id: 'profil', label: 'Profil Rumah Sakit', icon: Building2 },
  { id: 'antrean', label: 'Pengaturan Antrean', icon: ListOrdered },
  { id: 'poli', label: 'Pengaturan Poli', icon: ClipboardList },
  { id: 'keamanan', label: 'Keamanan', icon: Shield }
]

const settings = ref({
  hospitalName: 'RS Rahman Rahim',
  licenseNumber: 'SIP.440/123/Yankes/2023',
  phone: '(021) 555-0123',
  address: 'Jl. Kesehatan No. 88, Kelurahan Sejahtera, Kecamatan Medika, Kota Metropolitan, 12345',
  queuePrefix: 'A-',
  estimationTime: 15,
  dailyQuota: 200,
  autoReset: true,
  defaultOpenTime: '08:00',
  defaultCloseTime: '16:00',
  capacityAlert: true,
  twoFA: false,
  autoLogout: true,
  sessionTimeout: 30
})

const fetchSettings = async () => {
  loading.value = true
  try {
    const result = await api.get('/api/admin/system-config')
    const cfg = result?.data || result
    if (cfg) {
      if (cfg.hospital_name) settings.value.hospitalName = cfg.hospital_name
      if (cfg.hospitalName) settings.value.hospitalName = cfg.hospitalName
      if (cfg.phone) settings.value.phone = cfg.phone
      if (cfg.address) settings.value.address = cfg.address
      if (cfg.queue_prefix) settings.value.queuePrefix = cfg.queue_prefix
      if (cfg.queuePrefix) settings.value.queuePrefix = cfg.queuePrefix
      if (cfg.estimation_time) settings.value.estimationTime = cfg.estimation_time
      if (cfg.estimationTime) settings.value.estimationTime = cfg.estimationTime
      if (cfg.daily_quota) settings.value.dailyQuota = cfg.daily_quota
      if (cfg.dailyQuota) settings.value.dailyQuota = cfg.dailyQuota
    }
  } catch (e) {
    console.error('Gagal fetch settings:', e)
  } finally {
    loading.value = false
  }
}

const saveSettings = async () => {
  saving.value = true
  try {
    await api.put('/api/admin/system-config', {
      hospital_name: settings.value.hospitalName,
      phone: settings.value.phone,
      address: settings.value.address,
      queue_prefix: settings.value.queuePrefix,
      estimation_time: settings.value.estimationTime,
      daily_quota: settings.value.dailyQuota,
      auto_reset: settings.value.autoReset,
      default_open_time: settings.value.defaultOpenTime,
      default_close_time: settings.value.defaultCloseTime,
      capacity_alert: settings.value.capacityAlert,
    })
    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Pengaturan berhasil disimpan!', timer: 2000, showConfirmButton: false })
  } catch (e) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal menyimpan: ' + e.message })
  } finally {
    saving.value = false
  }
}

onMounted(fetchSettings)
</script>
