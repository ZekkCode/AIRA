<!-- Struktur utama UI komponen ini -->
<template>
  <div class="h-screen overflow-hidden bg-[#F8FAFC] font-manrope flex flex-col md:flex-row">
    <!-- Overlay for mobile sidebar -->
    <div v-if="isMobileMenuOpen" class="fixed inset-0 bg-dark/20 z-40 md:hidden" @click="isMobileMenuOpen = false"></div>

    <!-- Sidebar -->
    <AdminSidebar :is-open="isMobileMenuOpen" @close="isMobileMenuOpen = false" />

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Top Header -->
      <AdminHeader :page-title="pageTitle" @toggle-menu="isMobileMenuOpen = !isMobileMenuOpen" />

      <!-- Scrollable Main View -->
      <main class="flex-1 overflow-y-auto bg-[#F8FAFC] p-6 lg:p-8 pt-8 lg:pt-10">
        <router-view />
      </main>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { useRoute } from 'vue-router'
import AdminSidebar from '../dashboard/sidebar/AdminSidebar.vue'
import AdminHeader from '../dashboard/header/AdminHeader.vue'

// Inisialisasi route buat ngambil parameter dari URL
const route = useRoute()
// Bikin state reaktif 'isMobileMenuOpen' buat nyimpen data / status UI
const isMobileMenuOpen = ref(false)

// Bikin computed property 'pageTitle' yang otomatis ngalkulasi ulang kalau state berubah

const pageTitle = computed(() => {
  const name = route.name
  if (name === 'AdminHome') return 'Dashboard'
  if (name === 'AdminUsers') return 'Manajemen User'
  if (name === 'AdminPoli') return 'Manajemen Poli'
  if (name === 'AdminJadwal') return 'Jadwal Dokter'
  if (name === 'AdminSettings') return 'Konfigurasi Sistem'
  if (name === 'AdminLaporan') return 'Laporan'
  if (name === 'AdminEdukasi') return 'Manajemen Edukasi'
  return 'Admin Panel'
})
</script>
