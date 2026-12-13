<!-- Struktur utama UI komponen ini -->
<template>
  <section id="how-it-works" class="py-12 lg:py-16 bg-white">
    <div class="section-container">
      <SectionTitle subtitle="Hanya butuh 4 langkah mudah untuk mendapatkan pelayanan kesehatan tanpa harus antre lama di rumah sakit." data-aos="fade-up">
        Cara Mudah Menggunakan ARIA
      </SectionTitle>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-4 relative">
        <!-- Connector lines (desktop only) -->
        <div class="hidden lg:block absolute top-16 left-[calc(25%+20px)] right-[calc(25%+20px)] h-0.5 border-t-2 border-dashed border-action/30"></div>

        <div
          v-for="(step, index) in steps"
          :key="step.number"
          class="relative group"
          data-aos="fade-up"
          :data-aos-delay="100 * index"
        >
          <div class="bg-white rounded-xl border border-light-border p-5 text-center hover:shadow-md hover:border-action/30 transition-all duration-300 h-full">
            <!-- Step Number -->
            <div class="relative z-10 w-10 h-10 mx-auto mb-3 bg-primary text-white rounded-full flex items-center justify-center text-sm font-bold shadow-sm group-hover:bg-action group-hover:scale-105 transition-all duration-300">
              {{ step.number }}
            </div>

            <!-- Icon -->
            <div class="w-12 h-12 mx-auto mb-3 bg-mint rounded-lg flex items-center justify-center text-primary group-hover:text-action transition-colors duration-300">
              <SvgIcon :name="step.icon" size="sm" />
            </div>

            <!-- Title -->
            <h3 class="font-semibold text-dark text-base mb-1.5">{{ step.title }}</h3>

            <!-- Description -->
            <p class="text-gray-text text-sm leading-relaxed">{{ step.description }}</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
/*
 * KOMPONEN HOW IT WORKS (CARA KERJA)
 * Menampilkan 4 langkah mudah cara daftar antrean pakai ARIA.
 */
import SectionTitle from '../shared/SectionTitle.vue'
import SvgIcon from '../shared/SvgIcon.vue'
import { HomeController } from '../../controllers/HomeController.js'

// Data langkah-langkah ditarik dari controller (saat ini hardcode).
// Bisa dibiarkan statis karena jarang berubah.
const steps = HomeController.getSteps()
</script>
