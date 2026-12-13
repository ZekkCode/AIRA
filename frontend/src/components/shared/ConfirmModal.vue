<template>
  <div v-if="show" class="fixed inset-0 z-[100] flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/40" @click="$emit('cancel')"></div>
    <div
      class="relative w-full max-w-sm rounded-2xl bg-white p-5 shadow-xl border border-light-border"
    >
      <h3 class="text-lg font-bold text-dark">{{ title }}</h3>
      <p class="text-sm text-gray-text mt-2">{{ message }}</p>
      <div class="mt-5 flex justify-end gap-2">
        <button
          type="button"
          class="px-4 py-2 text-sm rounded-lg border border-light-border text-black hover:bg-gray-50 transition-colors"
          @click="$emit('cancel')"
          :disabled="loading"
        >
          {{ cancelText }}
        </button>
        <button
          type="button"
          class="px-4 py-2 text-sm rounded-lg bg-red-500 text-white hover:opacity-90 transition-opacity disabled:opacity-60"
          @click="$emit('confirm')"
          :disabled="loading"
        >
          {{ loading ? 'Memproses...' : confirmText }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  show: { type: Boolean, default: false },
  title: { type: String, default: 'Konfirmasi' },
  message: { type: String, default: '' },
  confirmText: { type: String, default: 'Ya' },
  cancelText: { type: String, default: 'Batal' },
  loading: { type: Boolean, default: false },
});

defineEmits(['confirm', 'cancel']);
</script>
