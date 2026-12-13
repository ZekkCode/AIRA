<!-- Struktur utama UI komponen ini -->
<template>
  <div>
    <Navbar />
    <main>
      <HeroSection />
      <HowItWorks />
      <FeaturesGrid />
      <PoliSchedule />
      <LiveMonitor />
      <AboutCTA />
      <FAQSection />
      <LocationContact />
    </main>
    <Footer />
  </div>
</template>

<script setup>
/* 
 * LANDING PAGE (BERANDA)
 * Ini halaman publik pertama. Saya pecah jadi beberapa komponen (Hero, Features, dll)
 * biar file ini nggak terlalu panjang dan gampang di-maintain.
 */

// --- KOMPONEN UTAMA ---
import Navbar from '../components/layout/Navbar.vue'
import Footer from '../components/layout/Footer.vue'
// --- KOMPONEN SEKSI (SECTIONS) HALAMAN ---
import HeroSection from '../components/home/HeroSection.vue' // Bagian paling atas (banner)
import HowItWorks from '../components/home/HowItWorks.vue' // Langkah-langkah ambil antrean
import FeaturesGrid from '../components/home/FeaturesGrid.vue' // Fitur-fitur unggulan
import PoliSchedule from '../components/home/PoliSchedule.vue' // Jadwal dokter per poli
import LiveMonitor from '../components/home/LiveMonitor.vue' // Info antrean realtime
import AboutCTA from '../components/home/AboutCTA.vue' // Tombol call to action & info RS
import FAQSection from '../components/home/FAQSection.vue' // Tanya jawab
import LocationContact from '../components/home/LocationContact.vue' // Maps & kontak
</script>
