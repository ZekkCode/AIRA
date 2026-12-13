<!-- Struktur utama UI komponen ini -->
<template>
  <div class="space-y-6 max-w-4xl">
    
    <!-- Profile Card -->
    <div class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden relative">
      <div class="h-24 bg-gradient-to-r from-primary to-action"></div>
      <div class="px-6 sm:px-8 pb-8">
        <div class="flex flex-col sm:flex-row gap-5 items-start sm:items-end -mt-10 mb-6">
          <div class="w-24 h-24 rounded-full border-4 border-white bg-mint flex items-center justify-center text-3xl font-bold text-primary shrink-0 relative shadow-sm">
            {{ userProfile.name.charAt(0).toUpperCase() }}
            <button class="absolute bottom-0 right-0 w-8 h-8 bg-white rounded-full border border-light-border flex items-center justify-center text-gray-500 hover:text-action hover:border-action transition-colors shadow-sm active:scale-95">
              <Camera class="w-4 h-4" />
            </button>
          </div>
          <div class="flex-1">
            <h2 class="text-xl font-bold text-dark mb-1">{{ userProfile.name }}</h2>
            <p class="text-sm text-gray-text flex items-center gap-2">
              <span class="inline-block w-2 h-2 rounded-full bg-green-500"></span>
              Pasien Terdaftar
            </p>
          </div>
        </div>

        <form @submit.prevent="saveProfile" class="space-y-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Data Pribadi -->
            <div class="space-y-4">
              <h3 class="font-bold text-dark border-b border-light-border pb-2 text-sm">Informasi Pribadi</h3>
              
              <div>
                <label class="block mb-1 text-xs font-semibold text-dark">Nama Lengkap</label>
                <input v-model="userProfile.name" type="text" class="w-full border border-light-border rounded-lg px-3 py-2 text-sm focus:border-action focus:ring-1 focus:ring-action outline-none transition-colors" />
              </div>
              
              <div>
                <label class="block mb-1 text-xs font-semibold text-dark">NIK</label>
                <input v-model="userProfile.nik" type="text" disabled class="w-full border border-gray-100 bg-gray-50 text-gray-500 rounded-lg px-3 py-2 text-sm cursor-not-allowed" />
                <p class="text-[10px] text-gray-400 mt-1">NIK tidak dapat diubah setelah registrasi.</p>
              </div>

              <div>
                <label class="block mb-1 text-xs font-semibold text-dark">Tanggal Lahir</label>
                <input v-model="userProfile.dob" type="date" class="w-full border border-light-border rounded-lg px-3 py-2 text-sm focus:border-action focus:ring-1 focus:ring-action outline-none transition-colors" />
              </div>
            </div>

            <!-- Kontak -->
            <div class="space-y-4">
              <h3 class="font-bold text-dark border-b border-light-border pb-2 text-sm">Kontak & Komunikasi</h3>
              
              <div>
                <label class="block mb-1 text-xs font-semibold text-dark">Alamat Email</label>
                <input v-model="userProfile.email" type="email" class="w-full border border-light-border rounded-lg px-3 py-2 text-sm focus:border-action focus:ring-1 focus:ring-action outline-none transition-colors" />
              </div>
              
              <div>
                <label class="block mb-1 text-xs font-semibold text-dark">Nomor Telepon / WhatsApp</label>
                <input v-model="userProfile.phone" type="tel" class="w-full border border-light-border rounded-lg px-3 py-2 text-sm focus:border-action focus:ring-1 focus:ring-action outline-none transition-colors" />
              </div>

              <div>
                <label class="block mb-1 text-xs font-semibold text-dark">Alamat Domisili</label>
                <textarea v-model="userProfile.address" rows="3" class="w-full border border-light-border rounded-lg px-3 py-2 text-sm focus:border-action focus:ring-1 focus:ring-action outline-none transition-colors resize-none"></textarea>
              </div>
            </div>
          </div>

          <div class="pt-6 border-t border-light-border flex justify-end gap-3">
            <button type="button" @click="resetProfile" class="px-5 py-2 rounded-lg text-sm font-semibold text-gray-text hover:bg-gray-100 transition-colors border border-transparent active:scale-95">Batal</button>
            <button type="submit" class="bg-action hover:bg-action-hover text-white px-5 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm shadow-action/20 active:scale-95 flex items-center gap-2">
              <Save class="w-4 h-4" /> Simpan Perubahan
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Keamanan -->
    <div class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden p-6 sm:p-8">
      <h3 class="font-bold text-dark border-b border-light-border pb-2 text-sm mb-4">Keamanan Akun</h3>
      <form @submit.prevent="updatePassword" class="space-y-4 max-w-md">
        <div>
          <label class="block mb-1 text-xs font-semibold text-dark">Kata Sandi Saat Ini</label>
          <input v-model="passwords.current" type="password" class="w-full border border-light-border rounded-lg px-3 py-2 text-sm focus:border-action focus:ring-1 focus:ring-action outline-none transition-colors" />
        </div>
        <div>
          <label class="block mb-1 text-xs font-semibold text-dark">Kata Sandi Baru</label>
          <input v-model="passwords.new" type="password" class="w-full border border-light-border rounded-lg px-3 py-2 text-sm focus:border-action focus:ring-1 focus:ring-action outline-none transition-colors" />
        </div>
        <div>
          <label class="block mb-1 text-xs font-semibold text-dark">Konfirmasi Kata Sandi Baru</label>
          <input v-model="passwords.confirm" type="password" class="w-full border border-light-border rounded-lg px-3 py-2 text-sm focus:border-action focus:ring-1 focus:ring-action outline-none transition-colors" />
        </div>
        <div class="pt-2">
          <button type="submit" class="w-full sm:w-auto bg-primary hover:bg-action-hover text-white px-5 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm active:scale-95 flex items-center justify-center gap-2">
            <ShieldCheck class="w-4 h-4" /> Perbarui Kata Sandi
          </button>
        </div>
      </form>
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { Camera, Save, ShieldCheck } from 'lucide-vue-next'
import { api, getUserData, getPatientData } from '../../utils/api'
import Swal from 'sweetalert2'

const userData = getUserData()
const patientData = getPatientData()

const userProfile = ref({
  name: userData?.name || patientData?.name || '',
  nik: patientData?.nik || '',
  dob: patientData?.date_of_birth || '',
  email: userData?.email || '',
  phone: patientData?.phone || '',
  address: patientData?.address || '',
})

const passwords = ref({ current: '', new: '', confirm: '' })
const saving = ref(false)

const saveProfile = async () => {
  saving.value = true
  try {
    await api.put('/api/user/profile', {
      name: userProfile.value.name,
      phone: userProfile.value.phone,
      address: userProfile.value.address,
      date_of_birth: userProfile.value.dob,
    })
    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Data profil berhasil diperbarui!', timer: 2000, showConfirmButton: false })
  } catch (e) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal menyimpan: ' + e.message })
  } finally {
    saving.value = false
  }
}

const resetProfile = () => {
  userProfile.value = {
    name: userData?.name || patientData?.name || '',
    nik: patientData?.nik || '',
    dob: patientData?.date_of_birth || '',
    email: userData?.email || '',
    phone: patientData?.phone || '',
    address: patientData?.address || '',
  }
}

const updatePassword = async () => {
  if (passwords.value.new !== passwords.value.confirm) {
    Swal.fire({ icon: 'error', title: 'Validasi', text: 'Konfirmasi kata sandi baru tidak cocok!' })
    return
  }
  if (!passwords.value.current || !passwords.value.new) {
    Swal.fire({ icon: 'error', title: 'Validasi', text: 'Mohon lengkapi form kata sandi!' })
    return
  }
  try {
    await api.post('/api/user/change-password', {
      current_password: passwords.value.current,
      new_password: passwords.value.new,
    })
    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Kata sandi berhasil diperbarui!', timer: 2000, showConfirmButton: false })
    passwords.value = { current: '', new: '', confirm: '' }
  } catch (e) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: e.message })
  }
}
</script>
