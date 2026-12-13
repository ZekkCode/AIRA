<!-- Struktur utama UI komponen ini -->
<template>
  <div class="flex flex-col min-h-screen">
    <Navbar />
    <main class="pt-[56px] flex-1 bg-white flex items-center">
      <div class="section-container w-full py-8 lg:py-10">
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-14 items-stretch w-full max-w-5xl mx-auto">

          <!-- LEFT: Hospital Image Panel -->
          <div class="flex-1 hidden lg:block w-full relative">
            <div class="absolute inset-0 rounded-2xl overflow-hidden">
              <img
                src="/images/Gedung RS Rahman Rahim.webp"
                alt="Gedung RS Rahman Rahim"
                class="w-full h-full object-cover"
              />
              <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/40 to-primary/30"></div>

              <!-- Testimonial Card — centered -->
              <div class="absolute inset-0 flex items-center justify-center px-8">
                <div class="max-w-md w-full">
                  <!-- Logo in Image Container -->
                  <div class="flex items-center gap-4 mb-12">
                    <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center shadow-lg overflow-hidden ring-4 ring-white/20">
                      <img src="/images/logo-rs.jpg" alt="Logo AIRA" class="w-full h-full object-cover" />
                    </div>
                    <div>
                      <div class="text-white font-bold text-4xl tracking-tight leading-none mb-1.5">AIRA</div>
                      <div class="text-xs text-white/90 font-medium uppercase tracking-[0.15em]">Antrean Instan Rawat Jalan</div>
                    </div>
                  </div>

                  <h3 class="text-white font-semibold text-sm mb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    Tentang AIRA
                  </h3>
                  <div class="bg-white/10 backdrop-blur-lg rounded-xl p-4 border border-white/15">
                    <div class="text-white/40 text-3xl font-serif leading-none mb-0.5">"</div>
                  <p class="text-white/90 text-[13px] leading-relaxed mb-4">
                    "Sistem ARIA telah mengubah cara kami memberikan perawatan. Semua terasa lebih terintegrasi, transparan, dan pada akhirnya—lebih manusiawi."
                  </p>
                  <div class="flex items-center gap-2">
                    <img src="/images/logo-rs.jpg" alt="Dr. Andi Pratama" class="w-8 h-8 rounded-full object-cover ring-2 ring-white/30" />
                    <div>
                      <h4 class="text-white font-semibold text-xs">Dr. Andi Pratama</h4>
                      <p class="text-white/60 text-[10px]">Kepala Layanan Medis</p>
                    </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- RIGHT: Login Form -->
          <div class="w-full lg:w-[40%]">
            <div class="w-full max-w-sm mx-auto lg:mx-0">
            <!-- AIRA Logo (Mobile Only) -->
            <div class="flex lg:hidden items-center gap-3 mb-6">
              <img src="/images/logo-rs.jpg" alt="Logo AIRA" class="w-10 h-10 rounded-full object-cover ring-2 ring-primary/20" />
              <div>
                <div class="text-primary font-bold text-xl tracking-tight leading-none">AIRA</div>
                <div class="text-[10px] text-gray-text font-medium mt-0.5 uppercase tracking-wide">Antrean Instan Rawat Jalan</div>
              </div>
            </div>

            <h1 class="text-xl font-bold text-dark mb-0.5">Selamat Datang Kembali</h1>
            <p class="text-gray-text text-sm mb-4">Silakan masuk untuk mengakses rekam medis Anda.</p>

            <form @submit.prevent="handleLogin">
              <label class="block mb-1 text-xs font-semibold text-dark">Email atau NIK</label>
              <div class="relative mb-3">
                <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <input
                  v-model="form.emailOrNik"
                  type="text"
                  placeholder="Masukkan Email atau NIK"
                  class="w-full border border-light-border rounded-lg pl-9 pr-3 py-2 text-sm placeholder:text-gray-400 focus:border-action focus:ring-1 focus:ring-action outline-none transition-all duration-200"
                />
              </div>

              <label class="block mb-1 text-xs font-semibold text-dark">Kata Sandi</label>
              <div class="relative mb-3">
                <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <input
                  v-model="form.password"
                  :type="showPassword ? 'text' : 'password'"
                  placeholder="Masukkan Kata Sandi"
                  class="w-full border border-light-border rounded-lg pl-9 pr-9 py-2 text-sm placeholder:text-gray-400 focus:border-action focus:ring-1 focus:ring-action outline-none transition-all duration-200"
                />
                <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-primary transition-colors">
                  <svg v-if="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                  <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                </button>
              </div>

              <div class="flex items-center justify-between mb-3">
                <label class="flex items-center gap-1.5 cursor-pointer">
                  <input type="checkbox" v-model="rememberMe" class="w-3.5 h-3.5 rounded border-light-border text-action focus:ring-action/30" />
                  <span class="text-xs text-gray-text">Ingat saya di perangkat ini</span>
                </label>
                <a href="#" class="text-xs text-action hover:text-primary font-semibold transition-colors">Lupa Kata Sandi?</a>
              </div>
              <p v-if="errorMessage" class="text-red-600 text-xs mb-3">{{ errorMessage }}</p>

              <button
                type="submit"
                id="btn-login-submit"
                :disabled="isSubmitting"
                class="w-full bg-action hover:bg-action-hover text-white font-semibold py-2.5 rounded-lg transition-all duration-300 hover:shadow-lg hover:shadow-action/30 active:scale-[0.98] text-sm"
              >
                {{ isSubmitting ? 'Memproses...' : 'Masuk' }}
              </button>
            </form>

            <div class="flex items-center gap-3 my-3">
              <div class="flex-1 h-px bg-light-border"></div>
              <span class="text-[11px] text-gray-text">Atau masuk dengan</span>
              <div class="flex-1 h-px bg-light-border"></div>
            </div>

            <button
              id="btn-login-google"
              class="w-full border border-light-border hover:border-gray-300 rounded-lg py-2 text-sm font-semibold text-dark transition-all duration-200 hover:bg-gray-50 active:scale-[0.98] flex items-center justify-center gap-2"
            >
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18A10.96 10.96 0 001 12c0 1.77.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
              </svg>
              Masuk dengan Google
            </button>

            <p class="text-center text-xs text-gray-text mt-3">
              Belum punya akun?
              <router-link to="/register" class="text-action hover:text-primary font-semibold transition-colors">Daftar sekarang</router-link>
            </p>

            </div>
          </div>

        </div>
      </div>
    </main>
    <Footer />
  </div>
</template>

<script setup>

import { ref } from 'vue'
import { useRouter } from 'vue-router'
import Navbar from '../components/layout/Navbar.vue'
import Footer from '../components/layout/Footer.vue'

// Inisialisasi router buat navigasi setelah berhasil login
const router = useRouter()
const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000'

// State form buat nampung inputan user (Email/NIK dan Password)
// Ini yang bakal dikirim ke API backend pas tombol "Masuk" diklik.
const form = ref({
  emailOrNik: '',
  password: '',
})

// State UI buat nampilin/nyembunyiin password & nyimpen preferensi remember me
const showPassword = ref(false)
const rememberMe = ref(false)
const isSubmitting = ref(false)
const errorMessage = ref('')

const handleLogin = async () => {
  errorMessage.value = ''
  isSubmitting.value = true

  try {
    const response = await fetch(`${API_BASE_URL}/api/login`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      credentials: 'include',
      body: JSON.stringify({
        emailOrNik: form.value.emailOrNik,
        password: form.value.password,
      }),
    })

    const result = await response.json()

    if (!response.ok) {
      const firstError = result?.errors ? Object.values(result.errors)[0]?.[0] : null
      throw new Error(firstError || result?.message || 'Login gagal.')
    }

    const role = result?.data?.user?.role || 'pasien'
    localStorage.setItem('isAuthenticated', 'true')
    localStorage.setItem('userRole', role)
    localStorage.setItem('userData', JSON.stringify(result?.data?.user || {}))
    localStorage.setItem('patientData', JSON.stringify(result?.data?.patient || {}))
    router.push(`/dashboard/${role}`)
  } catch (error) {
    errorMessage.value = error.message || 'Terjadi kesalahan saat login.'
  } finally {
    isSubmitting.value = false
  }
}
</script>
