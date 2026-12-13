<!-- Struktur utama UI komponen ini -->
<template>
  <div class="text-center mb-10 lg:mb-14">
    <h2 class="text-[28px] sm:text-[32px] font-bold text-dark mb-3">
      <slot />
    </h2>
    <p v-if="subtitle" class="text-gray-text text-base lg:text-lg max-w-2xl mx-auto leading-relaxed">
      {{ subtitle }}
    </p>
  </div>
</template>

<script setup>
// Definisikan props yang diterima dari parent komponen
defineProps({
  subtitle: { type: String, default: '' },
})
</script>
