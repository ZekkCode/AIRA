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
      <router-link to="/dashboard/dokter" class="flex items-center gap-3 group">
        <div class="w-10 h-10 rounded-xl bg-mint flex items-center justify-center p-2 group-hover:scale-105 transition-transform">
          <img src="/images/logo-rs.jpg" alt="Logo RS" class="w-full h-full object-contain" />
        </div>
        <div>
          <h1 class="text-xl font-bold text-primary leading-tight tracking-tight">ARIA</h1>
          <p class="text-[10px] text-gray-text font-medium uppercase tracking-wider">Management System</p>
        </div>
      </router-link>
      <button class="md:hidden ml-auto text-gray-text" @click="$emit('close')">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>

    <!-- Panggil Antrean Button -->
    <div class="px-4 pt-5 pb-2">
      <button @click="router.push('/dashboard/dokter/antrean')" class="w-full flex items-center justify-center gap-2 py-3 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95">
        <Megaphone class="w-5 h-5" />
        Panggil Antrean
      </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-4 px-4 space-y-1.5 custom-scrollbar">
      <router-link 
        to="/dashboard/dokter" 
        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/dokter' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <LayoutDashboard class="w-5 h-5" />
        Dashboard
      </router-link>
      <router-link 
        to="/dashboard/dokter/antrean" 
        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/dokter/antrean' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <ClipboardList class="w-5 h-5" />
        Antrean
      </router-link>
      <router-link 
        to="/dashboard/dokter/jadwal" 
        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/dokter/jadwal' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <Calendar class="w-5 h-5" />
        Jadwal
      </router-link>
      <router-link 
        to="/dashboard/dokter/pasien" 
        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/dokter/pasien' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <Users class="w-5 h-5" />
        Pasien
      </router-link>
      <router-link 
        to="/dashboard/dokter/laporan" 
        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/dokter/laporan' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <FileBarChart class="w-5 h-5" />
        Laporan
      </router-link>
    </nav>

    <!-- Bottom Section -->
    <div class="p-4 border-t border-light-border shrink-0 space-y-1.5">
      <router-link 
        to="/dashboard/dokter/settings" 
        class="flex items-center gap-3 px-3 py-2.5 w-full rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/dokter/settings' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <Settings class="w-5 h-5" />
        Pengaturan
      </router-link>
      <router-link 
        to="/dashboard/dokter/bantuan" 
        class="flex items-center gap-3 px-3 py-2.5 w-full rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/dokter/bantuan' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <CircleHelp class="w-5 h-5" />
        Bantuan
      </router-link>
      <button @click="logout" class="flex items-center gap-3 px-3 py-2.5 w-full rounded-lg text-sm font-medium text-danger hover:bg-red-50 transition-colors">
        <LogOut class="w-5 h-5" />
        Keluar
      </button>
    </div>

    <!-- User Info / Profil Dokter Link -->
    <div class="px-4 pb-4 shrink-0">
      <router-link 
        to="/dashboard/dokter/profil"
        class="flex items-center gap-3 px-3 py-2.5 rounded-xl border border-transparent hover:border-light-border hover:bg-gray-50 transition-all cursor-pointer group"
        :class="route.path === '/dashboard/dokter/profil' ? 'bg-mint/30 border-mint' : ''"
      >
        <div class="w-9 h-9 rounded-full bg-primary/10 flex items-center justify-center overflow-hidden ring-2 ring-transparent group-hover:ring-primary/20 transition-all">
          <img src="/images/logo-rs.jpg" alt="Avatar" class="w-full h-full object-cover" />
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-sm font-semibold text-dark truncate group-hover:text-primary transition-colors">{{ doctorName }}</p>
          <p class="text-xs text-gray-text truncate">{{ doctorSpecialty }}</p>
        </div>
      </router-link>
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
import { LayoutDashboard, ClipboardList, Calendar, Users, FileBarChart, Settings, CircleHelp, Megaphone, LogOut } from 'lucide-vue-next'
import { logoutUser, getUserData } from '../../../utils/auth'
import ConfirmModal from '../../shared/ConfirmModal.vue'

const route = useRoute()
const router = useRouter()
const showLogoutModal = ref(false)
const isLoggingOut = ref(false)

const userData = getUserData()
const doctorName = computed(() => userData?.name || 'dr. Hendra')
const doctorSpecialty = computed(() => userData?.specialty || 'Sp. Penyakit Dalam')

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

defineProps({
  isOpen: {
    type: Boolean,
    required: true
  }
})
</script>
