<!-- Struktur utama UI komponen ini -->
<template>
  <div class="min-h-screen bg-white">
    <Navbar />
    
    <main class="pt-24 lg:pt-32 pb-16">
      <div class="section-container">
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto mb-16 animate-fade-in-up">
          <SectionTitle 
            title="Profil RS Umum Rahman Rahim" 
            subtitle="Mengenal Lebih Dekat Dedikasi Kami"
          />
          <p class="text-gray-text mt-4 leading-relaxed text-sm sm:text-base">
            Rumah Sakit Kelas D yang berkomitmen memberikan pelayanan kesehatan berkualitas dengan pendekatan humanis, didukung oleh tenaga medis profesional dan teknologi modern.
          </p>
        </div>

        <!-- Sejarah & Visi Misi -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-20">
          <div class="animate-slide-in-left">
            <img src="/images/doctor-hero.webp" alt="Gedung RS Rahman Rahim" class="w-full rounded-2xl shadow-lg object-cover h-[400px] border border-light-border" />
          </div>
          <div class="animate-slide-in-right">
            <h3 class="text-2xl font-bold text-dark mb-4">Visi & Misi</h3>
            <div class="space-y-6">
              <div class="bg-mint rounded-xl p-6 border border-action/20">
                <h4 class="font-semibold text-primary mb-2 flex items-center gap-2">
                  <Eye class="w-5 h-5" /> Visi
                </h4>
                <p class="text-sm text-gray-text">
                  Menjadi rumah sakit terpercaya yang memberikan pelayanan kesehatan paripurna, mengutamakan keselamatan pasien, dan inovasi medis berkelanjutan di wilayah Sidoarjo dan sekitarnya.
                </p>
              </div>
              <div class="bg-gray-50 rounded-xl p-6 border border-light-border">
                <h4 class="font-semibold text-dark mb-2 flex items-center gap-2">
                  <Target class="w-5 h-5 text-action" /> Misi
                </h4>
                <ul class="text-sm text-gray-text space-y-2 list-disc list-inside">
                  <li>Memberikan pelayanan medis berbasis bukti dengan standar mutu tinggi.</li>
                  <li>Mengedepankan budaya kerja yang berpusat pada empati (Senyum, Sapa, Salam).</li>
                  <li>Meningkatkan kompetensi SDM melalui pelatihan berkelanjutan.</li>
                  <li>Mengintegrasikan teknologi informasi untuk kemudahan akses pasien.</li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <!-- Nilai Inti -->
        <div class="mb-20 text-center">
          <h3 class="text-2xl font-bold text-dark mb-10">Nilai-Nilai Inti (Core Values)</h3>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-light-border hover:shadow-md transition-shadow">
              <div class="w-12 h-12 bg-mint rounded-full flex items-center justify-center mx-auto mb-4 text-primary">
                <Heart class="w-6 h-6" />
              </div>
              <h4 class="font-bold text-dark mb-2">Empati</h4>
              <p class="text-sm text-gray-text">Melayani pasien dengan tulus, penuh kasih sayang, layaknya melayani keluarga sendiri.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-light-border hover:shadow-md transition-shadow">
              <div class="w-12 h-12 bg-mint rounded-full flex items-center justify-center mx-auto mb-4 text-primary">
                <Shield class="w-6 h-6" />
              </div>
              <h4 class="font-bold text-dark mb-2">Integritas</h4>
              <p class="text-sm text-gray-text">Menjunjung tinggi etika profesi, transparansi, dan kejujuran dalam setiap tindakan medis.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-light-border hover:shadow-md transition-shadow">
              <div class="w-12 h-12 bg-mint rounded-full flex items-center justify-center mx-auto mb-4 text-primary">
                <Award class="w-6 h-6" />
              </div>
              <h4 class="font-bold text-dark mb-2">Profesionalisme</h4>
              <p class="text-sm text-gray-text">Bekerja sesuai standar operasional yang ketat dan selalu memperbarui ilmu pengetahuan.</p>
            </div>
          </div>
        </div>

        <!-- Fasilitas & Layanan -->
        <div>
          <h3 class="text-2xl font-bold text-dark mb-6 text-center">Fasilitas Unggulan</h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-gray-50 p-4 rounded-xl border border-light-border flex items-center gap-3">
              <Stethoscope class="w-6 h-6 text-action" />
              <span class="font-medium text-dark text-sm">Poliklinik Spesialis</span>
            </div>
            <div class="bg-gray-50 p-4 rounded-xl border border-light-border flex items-center gap-3">
              <Activity class="w-6 h-6 text-action" />
              <span class="font-medium text-dark text-sm">IGD 24 Jam & Ambulans</span>
            </div>
            <div class="bg-gray-50 p-4 rounded-xl border border-light-border flex items-center gap-3">
              <Microscope class="w-6 h-6 text-action" />
              <span class="font-medium text-dark text-sm">Laboratorium Modern</span>
            </div>
            <div class="bg-gray-50 p-4 rounded-xl border border-light-border flex items-center gap-3">
              <BedDouble class="w-6 h-6 text-action" />
              <span class="font-medium text-dark text-sm">Rawat Inap Nyaman</span>
            </div>
          </div>
        </div>

      </div>
    </main>
    <Footer />
  </div>
</template>

<script setup>
/* 
 * HALAMAN PROFIL RUMAH SAKIT
 * Halaman statis publik yang menceritakan Sejarah, Visi, Misi, Core Values, dan Fasilitas RS.
 * Sengaja dibuat panjang pakai scroll (landing-page style).
 */

import Navbar from '../components/layout/Navbar.vue'
import Footer from '../components/layout/Footer.vue'
import SectionTitle from '../components/shared/SectionTitle.vue'
import { Eye, Target, Heart, Shield, Award, Stethoscope, Activity, Microscope, BedDouble } from 'lucide-vue-next'
</script>
