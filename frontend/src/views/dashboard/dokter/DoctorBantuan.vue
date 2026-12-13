<!--
  HALAMAN BANTUAN - DOKTER
  Sesuai Figma node 295-255.
  Hero search, contact support, FAQ accordion, quick guides.
-->
<template>
  <div class="space-y-6">
    <!-- Hero Search -->
    <div class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden">
      <div class="bg-gradient-to-r from-primary/5 to-action/5 p-8 md:p-10">
        <h1 class="text-2xl md:text-3xl font-bold text-dark">How can we help <span class="text-primary">you</span> today?</h1>
        <p class="text-sm text-gray-text mt-2">Search for guides, troubleshooting steps, or contact support directly.</p>
        <div class="mt-6 flex gap-3 max-w-2xl">
          <div class="relative flex-1">
            <Search class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400" />
            <input type="text" placeholder="Search for help topics (e.g., 'Reset Password', 'Patient Records')" class="w-full pl-11 pr-4 py-3 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-white" />
          </div>
          <button class="px-6 py-3 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20">Search</button>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Contact Support -->
      <div class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
        <h3 class="text-xl font-bold text-dark mb-2">Contact Support</h3>
        <p class="text-sm text-gray-text mb-5">Need immediate assistance? Our technical support team is available 24/7.</p>
        <div class="space-y-4">
          <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
            <div class="w-10 h-10 rounded-xl bg-action/10 flex items-center justify-center"><Phone class="w-5 h-5 text-action" /></div>
            <div>
              <p class="text-sm font-bold text-dark">Call Us</p>
              <p class="text-sm text-gray-text">0800-123-4567</p>
            </div>
          </div>
          <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
            <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center"><Mail class="w-5 h-5 text-primary" /></div>
            <div>
              <p class="text-sm font-bold text-dark">Email Support</p>
              <p class="text-sm text-gray-text">support@aria.medical</p>
            </div>
          </div>
        </div>

        <!-- Quick Guides -->
        <h3 class="text-xl font-bold text-dark mt-8 mb-4">Quick Guides</h3>
        <div class="space-y-3">
          <button v-for="guide in quickGuides" :key="guide" class="flex items-center justify-between w-full p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors text-left">
            <span class="text-sm font-medium text-dark">{{ guide }}</span>
            <ArrowRight class="w-4 h-4 text-gray-text" />
          </button>
        </div>
      </div>

      <!-- FAQ -->
      <div class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
        <h3 class="text-xl font-bold text-dark mb-5">Frequently Asked Questions</h3>
        <div class="space-y-3">
          <div v-for="(faq, i) in faqs" :key="i" class="border border-light-border rounded-xl overflow-hidden">
            <button @click="toggleFaq(i)" class="flex items-center justify-between w-full p-4 text-left">
              <span class="text-sm font-medium text-dark pr-4">{{ faq.question }}</span>
              <ChevronDown class="w-4 h-4 text-gray-text shrink-0 transition-transform" :class="openFaq === i ? 'rotate-180' : ''" />
            </button>
            <div v-if="openFaq === i" class="px-4 pb-4">
              <p class="text-sm text-gray-text leading-relaxed">{{ faq.answer }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { Search, Phone, Mail, ArrowRight, ChevronDown } from 'lucide-vue-next'

const openFaq = ref(1)
const toggleFaq = (i) => { openFaq.value = openFaq.value === i ? null : i }

const quickGuides = ['Onboarding for New Doctors', 'Managing Patient Records', 'Prescription Module Overview']

const faqs = [
  { question: 'How do I reset my account password?', answer: 'Go to Settings > Security & Privacy, enter your current password and set a new one. If you forgot your password, contact the IT administrator.' },
  { question: "Where can I find the patient's historical lab results?", answer: 'Navigate to the "Pasien" tab on the sidebar. Select the specific patient to open their profile. Click on the "Riwayat Medis" (Medical History) section, then filter by "Lab Results" using the chip filters at the top of the timeline component.' },
  { question: 'How do I sync my schedule with Google Calendar?', answer: 'Go to Settings > Account Preferences > Calendar Integration and follow the steps to connect your Google account.' },
  { question: 'What should I do if the system is slow or unresponsive?', answer: 'Try clearing your browser cache, refreshing the page, or switching to Chrome. If the issue persists, contact IT support at ext. 1234.' }
]
</script>
