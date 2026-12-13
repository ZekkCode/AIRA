<!-- Struktur utama UI komponen ini -->
<template>
  <div class="flex flex-col min-h-screen">
    <Navbar />
    <main class="pt-[56px] flex-1 bg-white flex items-center">
    <div class="section-container w-full py-8 lg:py-10">
      <div class="flex flex-col lg:flex-row gap-8 lg:gap-10 items-stretch">

        <!-- LEFT: Registration Form — 2 Column Grid -->
        <div class="w-full lg:w-[55%]">
          <!-- GREETING -->
          <div class="mb-5">
            <div class="flex lg:hidden items-center gap-3 mb-4">
              <img src="/images/logo-rs.jpg" alt="Logo AIRA" class="w-10 h-10 rounded-full object-cover ring-2 ring-primary/20" />
              <div>
                <div class="text-primary font-bold text-xl tracking-tight leading-none">AIRA</div>
                <div class="text-[10px] text-gray-text font-medium mt-0.5 uppercase tracking-wide">Antrean Instan Rawat Jalan</div>
              </div>
            </div>
            <h1 class="text-xl font-bold text-dark mb-1">Daftar Akun Baru</h1>
            <p class="text-gray-text text-sm">Silakan lengkapi data diri Anda untuk membuat akun pasien baru. Jika sudah punya akun, silakan masuk ke portal.</p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <!-- Section: Informasi Pribadi -->
            <div class="border border-light-border rounded-xl p-4">
              <div class="flex items-center gap-2 mb-3 pb-2 border-b border-light-border">
                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <h3 class="font-semibold text-dark text-sm">Informasi Pribadi</h3>
              </div>
              <label class="block mb-1 text-xs font-medium text-dark">Nama Lengkap</label>
              <input v-model="form.namaLengkap" type="text" placeholder="Sesuai dengan KTP Anda"
                class="w-full border border-light-border rounded-lg px-3 py-2 text-sm placeholder:text-gray-400 focus:border-action focus:ring-1 focus:ring-action outline-none transition-all duration-200 mb-3" />
              <label class="block mb-1 text-xs font-medium text-dark">NIK (Nomor Induk Kependudukan)</label>
              <input v-model="form.nik" type="text" placeholder="16 digit NIK" maxlength="16"
                class="w-full border border-light-border rounded-lg px-3 py-2 text-sm placeholder:text-gray-400 focus:border-action focus:ring-1 focus:ring-action outline-none transition-all duration-200 mb-3" />
              <label class="block mb-1 text-xs font-medium text-dark">Jenis Kelamin</label>
              <div class="flex gap-3">
                <label class="flex items-center gap-2 px-3 py-2 border border-light-border rounded-lg cursor-pointer transition-colors" :class="form.gender === 'L' ? 'bg-primary/10 border-primary text-primary' : 'hover:bg-gray-50'">
                  <input type="radio" v-model="form.gender" value="L" class="sr-only" />
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 8V2m0 0h-6m6 0l-7 7"/></svg>
                  <span class="text-sm font-medium">Laki-laki</span>
                </label>
                <label class="flex items-center gap-2 px-3 py-2 border border-light-border rounded-lg cursor-pointer transition-colors" :class="form.gender === 'P' ? 'bg-primary/10 border-primary text-primary' : 'hover:bg-gray-50'">
                  <input type="radio" v-model="form.gender" value="P" class="sr-only" />
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v12m0 0l-3-3m3 3l3-3"/></svg>
                  <span class="text-sm font-medium">Perempuan</span>
                </label>
              </div>
              <label class="block mt-3 mb-1 text-xs font-medium text-dark">Tanggal Lahir</label>
              <input v-model="form.dateOfBirth" type="date" max="2018-01-01"
                class="w-full border border-light-border rounded-lg px-3 py-2 text-sm focus:border-action focus:ring-1 focus:ring-action outline-none transition-all duration-200" />
            </div>

            <!-- Section: Kontak & Komunikasi -->
            <div class="border border-light-border rounded-xl p-4">
              <div class="flex items-center gap-2 mb-3 pb-2 border-b border-light-border">
                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <h3 class="font-semibold text-dark text-sm">Kontak & Komunikasi</h3>
              </div>
              <label class="block mb-1 text-xs font-medium text-dark">Alamat Email</label>
              <input v-model="form.email" type="email" placeholder="email@contoh.com"
                class="w-full border border-light-border rounded-lg px-3 py-2 text-sm placeholder:text-gray-400 focus:border-action focus:ring-1 focus:ring-action outline-none transition-all duration-200 mb-3" />
              <label class="block mb-1 text-xs font-medium text-dark">Nomor WhatsApp / Telepon</label>
              <input v-model="form.phone" type="tel" placeholder="08xxxxxxxxxx"
                class="w-full border border-light-border rounded-lg px-3 py-2 text-sm placeholder:text-gray-400 focus:border-action focus:ring-1 focus:ring-action outline-none transition-all duration-200" />
            </div>
          </div>

          <!-- Section: Keamanan Akun — full width -->
          <div class="border border-light-border rounded-xl p-4 mb-4">
            <div class="flex items-center gap-2 mb-3 pb-2 border-b border-light-border">
              <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
              <h3 class="font-semibold text-dark text-sm">Keamanan Akun</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block mb-1 text-xs font-medium text-dark">Kata Sandi</label>
                <div class="relative">
                  <input v-model="form.password" :type="showPassword ? 'text' : 'password'" placeholder="Minimal 8 karakter"
                    class="w-full border border-light-border rounded-lg px-3 py-2 text-sm placeholder:text-gray-400 focus:border-action focus:ring-1 focus:ring-action outline-none transition-all duration-200 pr-9" />
                  <button type="button" @click="showPassword = !showPassword" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-primary transition-colors">
                    <svg v-if="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                  </button>
                </div>
              </div>
              <div>
                <label class="block mb-1 text-xs font-medium text-dark">Konfirmasi Kata Sandi</label>
                <div class="relative">
                  <input v-model="form.confirmPassword" :type="showConfirmPassword ? 'text' : 'password'" placeholder="Ketik ulang kata sandi"
                    class="w-full border border-light-border rounded-lg px-3 py-2 text-sm placeholder:text-gray-400 focus:border-action focus:ring-1 focus:ring-action outline-none transition-all duration-200 pr-9" />
                  <button type="button" @click="showConfirmPassword = !showConfirmPassword" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-primary transition-colors">
                    <svg v-if="!showConfirmPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Submit -->
          <p v-if="errorMessage" class="text-red-600 text-xs mb-3">{{ errorMessage }}</p>
          <p v-if="successMessage" class="text-green-600 text-xs mb-3">{{ successMessage }}</p>
          <button id="btn-register-submit" type="button" @click="handleRegister" :disabled="isSubmitting"
            class="w-full bg-action hover:bg-action-hover text-white font-semibold py-2.5 rounded-lg transition-all duration-300 hover:shadow-lg hover:shadow-action/30 active:scale-[0.98] flex items-center justify-center gap-2 text-sm">
            {{ isSubmitting ? 'Memproses...' : 'Buat Akun Pasien' }}
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </button>
          <p class="text-center text-xs text-gray-text mt-3">
            Sudah terdaftar sebelumnya?
            <router-link to="/login" class="text-action hover:text-primary font-semibold transition-colors underline">Masuk ke Portal</router-link>
          </p>
        </div>

        <!-- RIGHT: Hospital Image + Info -->
        <div class="flex-1 hidden lg:block relative">
          <div class="absolute inset-0 rounded-2xl overflow-hidden">
            <img src="/images/Gedung RS Rahman Rahim.webp" alt="Gedung RS Rahman Rahim" class="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-b from-primary/60 via-primary/40 to-primary/80"></div>

            <!-- Content Overlay -->
            <div class="absolute inset-0 p-6 flex flex-col justify-between">
              <div>
                <!-- Logo in Image Container -->
                <div class="flex items-center justify-center gap-4 mt-4 mb-6">
                  <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center shadow-lg overflow-hidden ring-4 ring-white/20">
                    <img src="/images/logo-rs.jpg" alt="Logo AIRA" class="w-full h-full object-cover" />
                  </div>
                  <div class="text-left">
                    <div class="text-white font-bold text-4xl tracking-tight leading-none mb-1.5">AIRA</div>
                    <div class="text-xs text-white/90 font-medium uppercase tracking-[0.15em]">Antrean Instan Rawat Jalan</div>
                  </div>
                </div>

                <!-- Top Text -->
                <div class="text-center mb-6 mt-2">
                  <h2 class="text-white font-bold text-base mb-1">Selamat Datang di RS Rahman Rahim</h2>
                  <p class="text-white/80 text-xs leading-relaxed max-w-sm mx-auto">
                    Satu langkah menuju layanan kesehatan yang penuh ketulusan dan ketepatan. Daftar akun hari ini untuk mempermudah pendaftaran layanan kesehatan Anda dan keluarga.
                  </p>
                </div>

                <!-- Benefit Cards -->
                <div class="flex gap-3">
                  <div class="bg-white/15 backdrop-blur-md rounded-xl p-3 flex-1 border border-white/20">
                    <div class="w-6 h-6 bg-action rounded-lg flex items-center justify-center mb-1.5">
                      <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h4 class="text-white font-semibold text-xs mb-0.5">Proses Cepat</h4>
                    <p class="text-white/70 text-[10px] leading-relaxed">Pendaftaran lebih cepat untuk kunjungan berikutnya.</p>
                  </div>
                  <div class="bg-white/15 backdrop-blur-md rounded-xl p-3 flex-1 border border-white/20">
                    <div class="w-6 h-6 bg-white/20 rounded-lg flex items-center justify-center mb-1.5">
                      <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h4 class="text-white font-semibold text-xs mb-0.5">Riwayat Medis</h4>
                    <p class="text-white/70 text-[10px] leading-relaxed">Akses riwayat pemeriksaan Anda secara mudah.</p>
                  </div>
                </div>
              </div>

              <!-- Testimonial Card -->
              <div>
                <h3 class="text-white font-semibold text-sm mb-2 flex items-center gap-2">
                  <svg class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                  Testimoni Pasien
                </h3>
                <div class="bg-white/15 backdrop-blur-md rounded-xl p-3 border border-white/20">
                  <div class="flex items-center gap-2 mb-2">
                  <div class="w-7 h-7 bg-action/30 rounded-full flex items-center justify-center text-white font-bold text-[10px]">A</div>
                  <div>
                    <h4 class="text-white font-semibold text-xs">Amanda Susanti</h4>
                    <p class="text-white/60 text-[10px]">Pasien Klinik Spesialis Kandungan</p>
                  </div>
                  <div class="ml-auto flex gap-0.5">
                    <svg v-for="i in 5" :key="i" class="w-2.5 h-2.5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                  </div>
                </div>
                <p class="text-white/85 text-[11px] leading-relaxed italic">
                  "Pendaftaran online di RS Rahman Rahim benar-benar membantu. Pelayanannya tepat waktu dan stafnya melayani dengan penuh ketulusan."
                </p>
                </div>
              </div>
            </div>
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
 * HALAMAN REGISTRASI
 * Form pendaftaran pasien baru. Validasi input sederhana udah ditambahin.
 * TODO (Backend): Nanti, tambahkan validasi NIK terhubung dengan Dukcapil (jika ada API-nya),
 * dan buatkan endpoint POST /api/register untuk menyimpan data pasien baru.
 */

import { ref } from 'vue'
import { useRouter } from 'vue-router'
import Navbar from '../components/layout/Navbar.vue'
import Footer from '../components/layout/Footer.vue'

const router = useRouter()
const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000'

// State form utama buat nyimpen input pendaftaran dari user
const form = ref({
  namaLengkap: '',
  nik: '',
  gender: '',
  dateOfBirth: '',
  email: '',
  phone: '',
  password: '',
  confirmPassword: '',
})

// State untuk toggle mata (hide/show) password
const showPassword = ref(false)
const showConfirmPassword = ref(false)
const isSubmitting = ref(false)
const errorMessage = ref('')
const successMessage = ref('')

const handleRegister = async () => {
  errorMessage.value = ''
  successMessage.value = ''

  if (!form.value.namaLengkap || !form.value.nik || !form.value.email || !form.value.password) {
    errorMessage.value = 'Nama, NIK, email, dan password wajib diisi.'
    return
  }

  isSubmitting.value = true
  try {
    const { confirmPassword, dateOfBirth, ...rest } = form.value
    const payload = { ...rest, date_of_birth: dateOfBirth || null, confirmPassword }
    const response = await fetch(`${API_BASE_URL}/api/register`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      credentials: 'include',
      body: JSON.stringify(payload),
    })

    const result = await response.json()

    if (!response.ok) {
      const firstError = result?.errors ? Object.values(result.errors)[0]?.[0] : null
      throw new Error(firstError || result?.message || 'Registrasi gagal.')
    }

    successMessage.value = 'Registrasi berhasil. Mengarahkan ke halaman login...'
    setTimeout(() => router.push('/login'), 1200)
  } catch (error) {
    errorMessage.value = error.message || 'Terjadi kesalahan saat registrasi.'
  } finally {
    isSubmitting.value = false
  }
}
</script>
