<!-- Struktur utama UI komponen ini -->
<template>
  <span
    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium"
    :class="chipClass"
  >
    <span class="w-1.5 h-1.5 rounded-full" :class="dotClass"></span>
    {{ label }}
  </span>
</template>

<script setup>
import { computed } from 'vue'

// Definisikan props yang diterima dari parent komponen
const props = // Definisikan props yang diterima dari parent komponen
defineProps({
  status: { type: String, required: true }, // 'Tersedia' | 'Penuh' | 'Menunggu' | 'Dibatalkan' | 'Selesai'
  label: { type: String, default: '' },
})

// Bikin computed property 'chipClass' yang otomatis ngalkulasi ulang kalau state berubah

const chipClass = computed(() => {
  switch (props.status) {
    case 'Tersedia':
    case 'Selesai':
      return 'bg-green-100 text-green-700'
    case 'Menunggu':
      return 'bg-gray-100 text-gray-600'
    case 'Penuh':
    case 'Dibatalkan':
      return 'bg-red-50 text-red-600'
    default:
      return 'bg-gray-100 text-gray-600'
  }
})

// Bikin computed property 'dotClass' yang otomatis ngalkulasi ulang kalau state berubah

const dotClass = computed(() => {
  switch (props.status) {
    case 'Tersedia':
    case 'Selesai':
      return 'bg-green-500'
    case 'Menunggu':
      return 'bg-gray-400'
    case 'Penuh':
    case 'Dibatalkan':
      return 'bg-red-500'
    default:
      return 'bg-gray-400'
  }
})
</script>
