<!-- Struktur utama UI komponen ini -->
<template>
  <div id="aria-app" class="font-manrope">
    <router-view />
  </div>
</template>
<script setup>
import { onMounted } from 'vue'
import AOS from 'aos'
import 'aos/dist/aos.css'

onMounted(() => {
  AOS.init({
    duration: 800,
    once: true,
    offset: 100,
    easing: 'ease-out-cubic'
  })
})
</script>
