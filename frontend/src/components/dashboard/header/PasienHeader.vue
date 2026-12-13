<!-- Struktur utama UI komponen ini -->
<template>
  <header class="h-20 bg-white border-b border-light-border flex items-center justify-between px-6 lg:px-8 shrink-0 sticky top-0 z-30">
    <div class="flex items-center gap-4">
      <button class="md:hidden text-gray-text hover:text-dark" @click="$emit('toggle-menu')">
        <Menu class="w-6 h-6" />
      </button>
      <div>
        <h2 class="text-xl font-bold text-dark hidden sm:block">{{ pageTitle }}</h2>
      </div>
    </div>

    <div class="flex items-center gap-4 sm:gap-6">
      <button @click="$emit('show-notifications')" class="relative p-2 text-gray-text hover:text-action transition-colors rounded-full hover:bg-gray-50">
        <Bell class="w-5 h-5" />
        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-danger rounded-full border-2 border-white"></span>
      </button>
      
      <div @click="$router.push('/dashboard/pasien/profil')" class="flex items-center gap-3 pl-4 sm:pl-6 border-l border-light-border cursor-pointer group">
        <div class="w-8 h-8 bg-mint text-primary rounded-full flex items-center justify-center font-bold text-sm">{{ initial }}</div>
        <div class="hidden sm:block text-left">
          <p class="text-sm font-bold text-dark group-hover:text-primary transition-colors leading-none mb-1">{{ patientName }}</p>
          <p class="text-xs text-gray-text leading-none font-medium">Pasien</p>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { computed } from 'vue'
import { Menu, Bell } from 'lucide-vue-next'
import { useRouter } from 'vue-router'
import { getUserData, getPatientData } from '../../../utils/auth'

const router = useRouter()

defineProps({
  pageTitle: { type: String, required: true }
})
defineEmits(['toggle-menu', 'show-notifications'])

const userData = getUserData()
const patientData = getPatientData()
const patientName = computed(() => {
  const name = userData?.name || patientData?.name || 'Pasien'
  return name.split(' ')[0]
})
const initial = computed(() => (patientName.value.charAt(0) || 'A').toUpperCase())
</script>
