<!--
  HALAMAN PENGATURAN SISTEM - DOKTER
  Sesuai Figma node 295-845.
  Left tab nav (Account Preferences, Notifications, Security, Theme) + settings form.
-->
<template>
  <div class="space-y-6">
    <div>
      <h1 class="text-2xl font-bold text-dark">Pengaturan Sistem</h1>
      <p class="text-sm text-gray-text mt-1">Kelola preferensi akun, keamanan, dan tampilan ARIA Anda.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
      <!-- Left Tab Nav -->
      <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl border border-light-border shadow-sm p-2 space-y-1">
          <button v-for="tab in tabs" :key="tab.id" @click="activeTab = tab.id" class="flex items-center justify-between w-full px-4 py-3 rounded-xl text-sm font-medium transition-all" :class="activeTab === tab.id ? 'bg-mint text-primary font-semibold' : 'text-gray-text hover:bg-gray-50'">
            {{ tab.label }}
            <ChevronRight class="w-4 h-4" />
          </button>
        </div>
      </div>

      <!-- Right Content -->
      <div class="lg:col-span-3 space-y-6">
        <!-- Account Preferences -->
        <div v-if="activeTab === 'account'" class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
          <h3 class="text-xl font-bold text-dark mb-6">Profile Information</h3>
          <div class="flex flex-col md:flex-row gap-6">
            <!-- Photo -->
            <div class="flex flex-col items-center gap-2">
              <div class="w-20 h-20 rounded-full border-2 border-primary p-0.5 overflow-hidden">
                <img src="/images/logo-rs.jpg" alt="Photo" class="w-full h-full rounded-full object-cover" />
              </div>
              <button class="text-xs font-semibold text-primary hover:underline">Change Photo</button>
            </div>
            <!-- Form Fields -->
            <div class="flex-1 space-y-4">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-semibold text-dark mb-1.5">Full Name</label>
                  <input v-model="profile.name" type="text" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
                </div>
                <div>
                  <label class="block text-sm font-semibold text-dark mb-1.5">Specialization</label>
                  <input v-model="profile.specialization" type="text" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
                </div>
              </div>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-semibold text-dark mb-1.5">Email Address</label>
                  <input v-model="profile.email" type="email" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
                </div>
                <div>
                  <label class="block text-sm font-semibold text-dark mb-1.5">Phone Number</label>
                  <input v-model="profile.phone" type="text" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
                </div>
              </div>
              <div class="flex justify-end">
                <button class="px-5 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20">Save Changes</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Regional Settings -->
        <div v-if="activeTab === 'account'" class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
          <h3 class="text-xl font-bold text-dark mb-6">Regional Settings</h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Language</label>
              <select v-model="regional.language" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl bg-white focus:border-primary outline-none transition-all">
                <option>Bahasa Indonesia</option>
                <option>English</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Timezone</label>
              <select v-model="regional.timezone" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl bg-white focus:border-primary outline-none transition-all">
                <option>(GMT+07:00) Jakarta</option>
                <option>(GMT+08:00) Makassar</option>
                <option>(GMT+09:00) Jayapura</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Notification Preferences -->
        <div v-if="activeTab === 'notifications' || activeTab === 'account'" class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
          <h3 class="text-xl font-bold text-dark mb-6">Notification Preferences</h3>
          <div class="space-y-4">
            <div v-for="notif in notifications" :key="notif.id" class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
              <div>
                <p class="text-sm font-semibold text-dark">{{ notif.title }}</p>
                <p class="text-xs text-gray-text">{{ notif.desc }}</p>
              </div>
              <button @click="notif.enabled = !notif.enabled" class="w-12 h-7 rounded-full transition-colors flex items-center px-1" :class="notif.enabled ? 'bg-primary' : 'bg-gray-300'">
                <div class="w-5 h-5 bg-white rounded-full shadow-sm transition-transform" :class="notif.enabled ? 'translate-x-5' : 'translate-x-0'"></div>
              </button>
            </div>
          </div>
        </div>

        <!-- Security & Privacy -->
        <div v-if="activeTab === 'security'" class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
          <h3 class="text-xl font-bold text-dark mb-6">Security & Privacy</h3>
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Current Password</label>
              <input type="password" placeholder="••••••••" class="w-full md:w-96 px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">New Password</label>
                <input type="password" placeholder="••••••••" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Confirm Password</label>
                <input type="password" placeholder="••••••••" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
            </div>
            <button class="px-5 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20">Update Password</button>
          </div>
        </div>

        <!-- Theme -->
        <div v-if="activeTab === 'theme'" class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
          <h3 class="text-xl font-bold text-dark mb-6">Theme & Appearance</h3>
          <div class="flex gap-4">
            <button class="p-4 border-2 border-primary rounded-xl bg-white text-center w-28">
              <div class="w-full h-10 bg-white border border-light-border rounded-lg mb-2"></div>
              <p class="text-sm font-semibold text-dark">Light</p>
            </button>
            <button class="p-4 border-2 border-light-border rounded-xl bg-white text-center w-28 opacity-50">
              <div class="w-full h-10 bg-dark rounded-lg mb-2"></div>
              <p class="text-sm font-semibold text-gray-text">Dark</p>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { ChevronRight } from 'lucide-vue-next'
import { api, getUserData } from '../../../utils/api'

const userData = getUserData()
const activeTab = ref('account')
const tabs = [
  { id: 'account', label: 'Account Preferences' },
  { id: 'notifications', label: 'Notifications' },
  { id: 'security', label: 'Security & Privacy' },
  { id: 'theme', label: 'Theme & Appearance' }
]

const profile = ref({ name: userData?.name || '', specialization: '', email: userData?.email || '', phone: userData?.phone || '' })
const regional = ref({ language: 'Bahasa Indonesia', timezone: '(GMT+07:00) Jakarta' })

const notifications = ref([
  { id: 1, title: 'Appointment Reminders', desc: 'Receive notifications for upcoming patient appointments.', enabled: true },
  { id: 2, title: 'Lab Results Alerts', desc: 'Get instant alerts when new lab results are available.', enabled: true }
])

onMounted(() => {
  profile.value = {
    name: userData?.name || '',
    email: userData?.email || '',
    phone: userData?.phone || '',
    specialization: userData?.specialization || '',
  }
})
</script>
