<!-- Struktur utama UI komponen ini -->
<template>
  <div class="h-screen overflow-hidden bg-[#F8FAFC] font-manrope flex flex-col md:flex-row">
    <!-- Overlay for mobile sidebar -->
    <div v-if="isMobileMenuOpen" class="fixed inset-0 bg-dark/20 z-40 md:hidden" @click="isMobileMenuOpen = false"></div>

    <!-- Sidebar -->
    <PasienSidebar :is-open="isMobileMenuOpen" @close="isMobileMenuOpen = false" />

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Top Header -->
      <PasienHeader 
        :page-title="pageTitle" 
        @toggle-menu="isMobileMenuOpen = !isMobileMenuOpen" 
        @show-notifications="showNotifications" 
      />

      <!-- Scrollable Main View -->
      <main class="flex-1 overflow-y-auto bg-[#F8FAFC] p-6 lg:p-8 pt-8 lg:pt-10">
        <router-view />
      </main>

      <!-- Toast Notification -->
      <div v-if="toast.show" class="fixed top-20 right-6 z-50 bg-dark text-white px-5 py-3.5 rounded-xl shadow-xl flex items-center gap-3 transition-all">
        <Bell v-if="toast.type === 'info'" class="w-5 h-5 text-action" />
        <p class="text-sm font-medium">{{ toast.message }}</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { useRoute } from 'vue-router'
import { Bell } from 'lucide-vue-next'
import PasienSidebar from '../dashboard/sidebar/PasienSidebar.vue'
import PasienHeader from '../dashboard/header/PasienHeader.vue'

// Inisialisasi route buat ngambil parameter dari URL
const route = useRoute()
// Bikin state reaktif 'isMobileMenuOpen' buat nyimpen data / status UI
const isMobileMenuOpen = ref(false)

// Bikin computed property 'pageTitle' yang otomatis ngalkulasi ulang kalau state berubah

const pageTitle = computed(() => {
  const name = route.name
  if (name === 'DashboardPasien') return 'Ringkasan Dashboard'
  if (name === 'DashboardAntrean') return 'Antrean Saya'
  if (name === 'DashboardJadwal') return 'Jadwal Dokter'
  if (name === 'DashboardProfil') return 'Profil Saya'
  if (name === 'DashboardEdukasi') return 'Pusat Edukasi'
  if (name === 'DashboardArtikel') return 'Baca Artikel Kesehatan'
  if (name === 'DashboardKontak') return 'Pusat Bantuan & Kontak'
  return 'Dashboard'
})

// Bikin state reaktif 'toast' buat nyimpen data / status UI

const toast = ref({ show: false, message: '', type: 'info' })
let toastTimeout = null

// Fungsi 'showToast' buat nge-handle logika bisnis atau event UI

const showToast = (message, type = 'info') => {
  toast.value = { show: true, message, type }
  if (toastTimeout) clearTimeout(toastTimeout)
  toastTimeout = setTimeout(() => {
    toast.value.show = false
  }, 3000)
}

// Fungsi 'showNotifications' buat nge-handle logika bisnis atau event UI

const showNotifications = () => {
  showToast('Belum ada notifikasi baru')
}
</script>
