<!-- Struktur utama UI komponen ini -->
<template>
  <section id="faq" class="py-12 lg:py-16 bg-white">
    <div class="section-container">
      <SectionTitle subtitle="Jawaban untuk beberapa pertanyaan yang sering diajukan mengenai sistem ARIA." data-aos="fade-up">
        Bantuan &amp; Pertanyaan
      </SectionTitle>

      <div class="max-w-3xl mx-auto space-y-3">
        <div
          v-for="(faq, index) in faqList"
          :key="faq.id"
          data-aos="fade-up"
          :data-aos-delay="100 * index"
        >
          <div
            class="bg-white border border-light-border rounded-xl overflow-hidden hover:border-action/20 transition-all duration-300"
            :class="{ 'shadow-sm border-action/30': activeIndex === index }"
          >
            <button
              class="w-full flex items-center justify-between px-5 py-4 text-left"
              @click="toggle(index)"
            >
              <span class="font-semibold text-dark text-sm pr-4">{{ faq.question }}</span>
              <ChevronDown class="w-4 h-4 shrink-0 text-gray-text transition-transform duration-300" :class="{ 'rotate-180 text-action': activeIndex === index }" />
            </button>
            <div v-if="activeIndex === index" class="px-5 pb-4 text-gray-text text-sm leading-relaxed border-t border-light-border pt-3">
              {{ faq.answer }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
/*
 * KOMPONEN FAQ (Frequently Asked Questions)
 * Nampilin daftar tanya-jawab umum menggunakan komponen accordion (bisa buka-tutup).
 */
import { ref } from 'vue'
import { ChevronDown } from 'lucide-vue-next'
import SectionTitle from '../shared/SectionTitle.vue'
import { HomeController } from '../../controllers/HomeController.js'

// Data daftar pertanyaan (biasanya statis, diatur di controller)
const faqList = HomeController.getFAQs()

// State untuk nyimpen indeks pertanyaan mana yang lagi dibuka (expanded)
const activeIndex = ref(0)

// Fungsi untuk toggle (buka/tutup) jawaban FAQ pas diklik
const toggle = (i) => { activeIndex.value = activeIndex.value === i ? -1 : i }
</script>
