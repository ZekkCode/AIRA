<!-- Struktur utama UI komponen ini -->
<template>
  <aside 
    :class="[
      'fixed md:sticky top-0 left-0 z-50 w-[280px] h-screen bg-white border-r border-light-border flex flex-col transition-transform duration-300 ease-in-out',
      isOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'
    ]"
  >
    <!-- Logo Area -->
    <div class="h-20 flex items-center px-6 border-b border-light-border shrink-0">
      <router-link to="/dashboard/admin" class="flex items-center gap-3 group">
        <div class="w-10 h-10 rounded-xl bg-mint flex items-center justify-center p-2 group-hover:scale-105 transition-transform">
          <img src="/images/logo-rs.jpg" alt="Logo RS" class="w-full h-full object-contain" />
        </div>
        <div>
          <h1 class="text-xl font-bold text-primary leading-tight tracking-tight">AIRA</h1>
          <p class="text-[10px] text-gray-text font-medium uppercase tracking-wider">Admin Panel</p>
        </div>
      </router-link>
      <button class="md:hidden ml-auto text-gray-text" @click="$emit('close')">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1.5 custom-scrollbar">
      <router-link 
        to="/dashboard/admin" 
        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/admin' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <LayoutDashboard class="w-5 h-5" />
        Dashboard
      </router-link>
      <router-link 
        to="/dashboard/admin/users" 
        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/admin/users' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <Users class="w-5 h-5" />
        Kelola Pengguna
      </router-link>
      <router-link 
        to="/dashboard/admin/poli" 
        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/admin/poli' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <Building2 class="w-5 h-5" />
        Kelola Poli
      </router-link>
      <router-link 
        to="/dashboard/admin/jadwal" 
        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/admin/jadwal' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <CalendarDays class="w-5 h-5" />
        Kelola Jadwal Dokter
      </router-link>
      <router-link 
        to="/dashboard/admin/laporan" 
        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/admin/laporan' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <FileBarChart class="w-5 h-5" />
        Laporan Pelayanan
      </router-link>
      <router-link 
        to="/dashboard/admin/edukasi" 
        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/admin/edukasi' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <BookOpen class="w-5 h-5" />
        Manajemen Edukasi
      </router-link>
      <router-link 
        to="/dashboard/admin/settings" 
        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/admin/settings' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <Settings class="w-5 h-5" />
        Pengaturan Sistem
      </router-link>
    </nav>

    <!-- User Info -->
    <div class="px-4 pb-4 shrink-0">
      <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl border border-transparent hover:border-light-border hover:bg-gray-50 transition-all">
        <div class="w-9 h-9 rounded-full bg-primary/10 flex items-center justify-center font-bold text-primary">{{ adminInitial }}</div>
        <div class="flex-1 min-w-0">
          <p class="text-sm font-semibold text-dark truncate">{{ adminName }}</p>
          <p class="text-xs text-gray-text truncate">Super Admin</p>
        </div>
      </div>
    </div>

    <!-- Logout -->
    <div class="p-4 border-t border-light-border shrink-0">
      <button @click="logout" class="flex items-center gap-3 px-3 py-2.5 w-full rounded-lg text-sm font-medium text-danger hover:bg-red-50 transition-colors">
        <LogOut class="w-5 h-5" />
        Keluar
      </button>
    </div>
  </aside>
  <ConfirmModal
    :show="showLogoutModal"
    title="Konfirmasi Logout"
    message="Apakah Anda yakin ingin keluar dari akun?"
    confirm-text="Keluar"
    cancel-text="Batal"
    :loading="isLoggingOut"
    @cancel="showLogoutModal = false"
    @confirm="confirmLogout"
  />
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { LayoutDashboard, Users, CalendarDays, Settings, LogOut, BookOpen, Building2, FileBarChart } from 'lucide-vue-next'
import { logoutUser, getUserData } from '../../../utils/auth'
import ConfirmModal from '../../shared/ConfirmModal.vue'

const userData = getUserData()
const adminName = computed(() => userData?.name || 'Administrator')
const adminInitial = computed(() => adminName.value.charAt(0).toUpperCase())

// Props `isOpen` digunakan buat ngatur Sidebar kebuka/ketutup di mode mobile (HP)
defineProps({
  isOpen: {
    type: Boolean,
    required: true
  }
})

// Event `close` dipanggil pas user ngeklik tombol silang (X) di mobile

// Pakai useRoute buat tau sekarang lagi di halaman apa (biar warna menu aktif nyala)
const route = useRoute()
// Pakai useRouter buat action pindah halaman (misal abis logout)
const router = useRouter()
const showLogoutModal = ref(false)
const isLoggingOut = ref(false)

// Fungsi logout untuk Admin
// TODO (Backend): Hapus session Admin dari storage dan panggil API revoke token
const logout = async () => {
  showLogoutModal.value = true
}

const confirmLogout = async () => {
  isLoggingOut.value = true
  await logoutUser()
  isLoggingOut.value = false
  showLogoutModal.value = false
  router.push('/login')
}
</script>
