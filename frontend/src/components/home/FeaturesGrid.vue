<!-- Struktur utama UI komponen ini -->
<template>
  <section id="features" class="py-12 lg:py-16 bg-mint">
    <div class="section-container">
      <SectionTitle subtitle="Semua kemudahan akses layanan rumah sakit dalam satu genggaman Anda." data-aos="fade-up">
        Fitur Utama Sistem ARIA
      </SectionTitle>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="(feature, index) in features"
          :key="index"
          class="bg-white rounded-xl border border-light-border p-5 hover:shadow-md hover:border-action/30 hover:-translate-y-0.5 transition-all duration-300 group"
          data-aos="fade-up"
          :data-aos-delay="100 * index"
        >
          <!-- Icon -->
          <div class="w-10 h-10 bg-mint group-hover:bg-action/10 rounded-lg flex items-center justify-center text-primary group-hover:text-action mb-4 transition-colors duration-300">
            <SvgIcon :name="feature.icon" size="sm" />
          </div>

          <!-- Title -->
          <h3 class="font-semibold text-dark text-base mb-1.5 group-hover:text-primary transition-colors duration-200">
            {{ feature.title }}
          </h3>

          <!-- Description -->
          <p class="text-gray-text text-sm leading-relaxed">
            {{ feature.description }}
          </p>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
/*
 * KOMPONEN FEATURES GRID
 * Menampilkan kotak-kotak fitur unggulan aplikasi dalam bentuk grid.
 */
import SectionTitle from '../shared/SectionTitle.vue'
import SvgIcon from '../shared/SvgIcon.vue'
import { HomeController } from '../../controllers/HomeController.js'

// Data fitur aplikasi (statik).
const features = HomeController.getFeatures()
</script>
