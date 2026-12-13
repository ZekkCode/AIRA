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
      <router-link to="/dashboard/perawat" class="flex items-center gap-3 group">
        <div class="w-10 h-10 rounded-xl bg-mint flex items-center justify-center p-2 group-hover:scale-105 transition-transform">
          <img src="/images/logo-rs.jpg" alt="Logo RS" class="w-full h-full object-contain" />
        </div>
        <div>
          <h1 class="text-xl font-bold text-primary leading-tight tracking-tight">AIRA</h1>
          <p class="text-[10px] text-gray-text font-medium uppercase tracking-wider">Nurse Panel</p>
        </div>
      </router-link>
      <button class="md:hidden ml-auto text-gray-text" @click="$emit('close')">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1.5 custom-scrollbar">
      <p class="px-3 mb-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Menu Utama</p>
      <router-link 
        to="/dashboard/perawat" 
        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/perawat' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <LayoutDashboard class="w-5 h-5" />
        Dashboard
      </router-link>
      <router-link 
        to="/dashboard/perawat/antrean" 
        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/perawat/antrean' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <ListOrdered class="w-5 h-5" />
        Antrean Pasien
      </router-link>
      <router-link 
        to="/dashboard/perawat/verifikasi" 
        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/perawat/verifikasi' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <ClipboardCheck class="w-5 h-5" />
        Verifikasi Pasien
      </router-link>
      <router-link 
        to="/dashboard/perawat/pendaftaran" 
        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/perawat/pendaftaran' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <UserPlus class="w-5 h-5" />
        Pendaftaran Pasien
      </router-link>

      <p class="px-3 mt-5 mb-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Manajemen</p>
      <router-link 
        to="/dashboard/perawat/manajemen-user" 
        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
        :class="route.path === '/dashboard/perawat/manajemen-user' ? 'bg-mint text-primary' : 'text-gray-text hover:bg-gray-50 hover:text-dark'"
      >
        <Users class="w-5 h-5" />
        Manajemen User
      </router-link>
    </nav>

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
import { LayoutDashboard, ListOrdered, ClipboardCheck, UserPlus, Users, LogOut } from 'lucide-vue-next'
import { logoutUser, getUserData } from '../../../utils/auth'
import ConfirmModal from '../../shared/ConfirmModal.vue'

const userData = getUserData()
const nurseNameSidebar = computed(() => userData?.name || 'Ns. Perawat')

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

// Fungsi logout untuk Perawat
// TODO (Backend): Hapus kredensial/session perawat dan pindah ke /login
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
