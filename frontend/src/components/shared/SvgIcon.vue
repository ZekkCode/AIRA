<!-- Struktur utama UI komponen ini -->
<template>
  <component
    :is="resolvedIcon"
    :class="sizeClass"
    :stroke-width="1.5"
    class="shrink-0"
  />
</template>

<script setup>
import { computed } from 'vue'
import { 
  Hospital, Calendar, Ticket, Monitor, ClipboardList, Clock, 
  FileText, Pill, Bell, Baby, Activity, Stethoscope, HeartPulse, 
  Bone, ListOrdered, Settings, MapPin, MessageCircle, Info, Stethoscope as Tooth
} from 'lucide-vue-next'

// Props untuk menentukan icon apa yang dirender dan ukurannya
const props = defineProps({
  name: { type: String, required: true },
  size: { type: String, default: 'md' }, // sm, md, lg, xl
})

// Bikin computed property 'sizeClass' yang otomatis ngalkulasi ulang kalau state berubah

const sizeClass = computed(() => {
  const map = { sm: 'w-4 h-4', md: 'w-5 h-5', lg: 'w-6 h-6', xl: 'w-8 h-8' }
  return map[props.size] || 'w-5 h-5'
})

const iconMap = {
  hospital: Hospital,
  calendar: Calendar,
  ticket: Ticket,
  monitor: Monitor,
  clipboard: ClipboardList,
  desktop: Monitor,
  clock: Clock,
  document: FileText,
  pill: Pill,
  bell: Bell,
  child: Baby,
  pregnancy: Activity,
  stethoscope: Stethoscope,
  tooth: Activity,
  heart: HeartPulse,
  bone: Bone,
  queue: ListOrdered,
  settings: Settings,
  mappin: MapPin,
  chat: MessageCircle,
}

// Bikin computed property 'resolvedIcon' yang otomatis ngalkulasi ulang kalau state berubah

const resolvedIcon = computed(() => {
  return iconMap[props.name] || Info
})
</script>
