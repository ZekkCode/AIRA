<!-- Struktur utama UI komponen ini -->
<template>
  <div class="flex flex-col min-h-screen bg-background">
    <transition name="toast">
      <div
        v-if="toast.show"
        class="fixed top-24 right-4 z-50 max-w-sm w-[calc(100%-2rem)] bg-red-50 border border-red-200 text-red-700 rounded-xl shadow-lg p-4"
        role="alert"
        aria-live="assertive"
      >
        <div class="flex items-start justify-between gap-3">
          <p class="text-sm font-medium leading-relaxed">{{ toast.message }}</p>
          <button
            type="button"
            class="text-red-500 hover:text-red-700 text-lg leading-none"
            @click="hideToast"
            aria-label="Tutup notifikasi"
          >
            &times;
          </button>
        </div>
      </div>
    </transition>

    <Navbar />

    <main class="pt-[88px] pb-12 flex-1 section-container max-w-3xl w-full mx-auto">
      <!-- Header -->
      <div class="text-center mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-dark mb-2">Ambil Antrean</h1>
        <p class="text-gray-text text-sm md:text-base">
          Ikuti langkah mudah berikut untuk mendaftar antrean poliklinik.
        </p>
      </div>

      <!-- Stepper (Hide on Success Step) -->
      <div class="mb-10 px-4" v-if="step < 4">
        <div class="flex justify-between items-center relative">
          <!-- Line Background -->
          <div class="absolute left-0 top-5 w-full h-1 bg-gray-100 rounded-full z-0"></div>
          <!-- Line Progress -->
          <div
            class="absolute left-0 top-5 h-1 bg-primary rounded-full z-0 transition-all duration-500"
            :style="{ width: ((step - 1) / 2) * 100 + '%' }"
          ></div>

          <!-- Step Circles -->
          <div v-for="s in 3" :key="s" class="relative z-10 flex flex-col items-center">
            <div
              class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-colors duration-300 ring-4 ring-background"
              :class="
                step >= s
                  ? 'bg-primary text-white shadow-md'
                  : 'bg-white text-gray-400 border-2 border-gray-200'
              "
            >
              <component :is="stepIcons[s - 1]" class="w-4 h-4" v-if="step >= s" />
              <span v-else>{{ s }}</span>
            </div>
            <span
              class="text-xs font-semibold mt-2 text-center w-20 hidden md:block"
              :class="step >= s ? 'text-primary' : 'text-gray-400'"
            >
              {{ stepTitles[s - 1] }}
            </span>
          </div>
        </div>
      </div>

      <!-- Form Card -->
      <div
        class="bg-white rounded-2xl shadow-sm border border-light-border p-6 md:p-8 relative overflow-hidden"
      >
        <!-- STEP 1: PILIH PASIEN -->
        <transition name="fade" mode="out-in">
          <div v-if="step === 1" key="step1">
            <h2 class="text-lg font-bold text-dark mb-4 flex items-center gap-2">
              <User class="w-5 h-5 text-primary" />
              Siapa yang akan berobat?
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
              <!-- Card Diri Sendiri -->
              <div
                @click="selectPatient('self')"
                class="border-2 rounded-xl p-4 cursor-pointer transition-all duration-200 hover:border-primary/50 relative"
                :class="
                  booking.patientType === 'self' ? 'border-primary bg-mint/30' : 'border-gray-200'
                "
              >
                <div
                  class="absolute top-4 right-4 text-primary"
                  v-if="booking.patientType === 'self'"
                >
                  <CheckCircle2 class="w-5 h-5" />
                </div>
                <div
                  class="w-10 h-10 bg-action/10 text-action rounded-full flex items-center justify-center mb-3"
                >
                  <User class="w-5 h-5" />
                </div>
                <h3 class="font-bold text-dark">Diri Sendiri</h3>
                <p class="text-sm text-gray-text mb-2">Gunakan data profil Anda.</p>
                <div class="bg-white rounded border border-gray-100 p-2 mt-2">
                  <p class="text-xs font-semibold text-dark">{{ loggedInPatientName }}</p>
                  <p class="text-[10px] text-gray-500">NIK: {{ loggedInPatientNik }}</p>
                </div>
              </div>

              <!-- Card Orang Lain / Keluarga -->
              <div
                @click="selectPatient('family')"
                class="border-2 rounded-xl p-4 cursor-pointer transition-all duration-200 hover:border-primary/50 relative"
                :class="
                  booking.patientType === 'family' ? 'border-primary bg-mint/30' : 'border-gray-200'
                "
              >
                <div
                  class="absolute top-4 right-4 text-primary"
                  v-if="booking.patientType === 'family'"
                >
                  <CheckCircle2 class="w-5 h-5" />
                </div>
                <div
                  class="w-10 h-10 bg-gray-100 text-gray-500 rounded-full flex items-center justify-center mb-3"
                >
                  <Users class="w-5 h-5" />
                </div>
                <h3 class="font-bold text-dark">Anggota Keluarga</h3>
                <p class="text-sm text-gray-text mb-2">Daftarkan orang tua/anak.</p>

                <div v-if="booking.patientType === 'family'" class="mt-2 space-y-2">
                  <input
                    type="text"
                    placeholder="Nama Lengkap Pasien"
                    v-model="booking.familyName"
                    class="w-full bg-white border border-gray-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                    @click.stop
                  />
                  <input
                    type="text"
                    placeholder="NIK (16 Digit)"
                    v-model="booking.familyNik"
                    class="w-full bg-white border border-gray-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                    @click.stop
                  />
                </div>
              </div>
            </div>

            <div class="flex justify-end mt-8">
              <button
                @click="nextStep"
                :disabled="!isStep1Valid"
                class="bg-primary hover:bg-primary-hover text-white px-6 py-2.5 rounded-xl font-semibold transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
              >
                Selanjutnya <ChevronRight class="w-4 h-4" />
              </button>
            </div>
          </div>

          <!-- STEP 2: PILIH JADWAL -->
          <div v-else-if="step === 2" key="step2">
            <h2 class="text-lg font-bold text-dark mb-4 flex items-center gap-2">
              <CalendarClock class="w-5 h-5 text-primary" />
              Tentukan Tanggal & Sesi
            </h2>

            <div v-if="!booking.doctor && showDoctorSelector" class="mb-6 space-y-4">
              <div>
                <label class="block text-sm font-semibold text-dark mb-2">Pilih Poli & Dokter</label>
                <select
                  v-model="selectedDoctorId"
                  @change="onDoctorChange"
                  class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                >
                  <option value="">Pilih dokter</option>
                  <option
                    v-for="doc in availableDoctors"
                    :key="doc.doctor_id"
                    :value="String(doc.doctor_id)"
                  >
                    {{ doc.doctor_name }} - {{ doc.poli_name }}
                  </option>
                </select>
              </div>
            </div>

            <div v-if="booking.doctor">
              <div
                class="bg-gray-50 rounded-xl p-3 flex items-center gap-3 mb-6 border border-gray-100"
              >
                <img :src="booking.doctor?.image" class="w-10 h-10 rounded-full object-cover" />
                <div>
                  <p class="text-xs text-gray-500">Pilihan Dokter</p>
                  <p class="font-semibold text-sm text-dark">
                    {{ booking.doctor?.name }}
                    <span class="text-gray-400 font-normal">({{ booking.poli }})</span>
                  </p>
                </div>
              </div>

              <div class="space-y-4">
                <div>
                  <label class="block text-sm font-semibold text-dark mb-2">Pilih Slot Jadwal</label>
                  <select
                    v-model="booking.selectedScheduleId"
                    class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                  >
                    <option value="">Pilih slot jadwal</option>
                    <option
                      v-for="slot in doctorSchedules"
                      :key="slot.doctor_schedule_id"
                      :value="String(slot.doctor_schedule_id)"
                    >
                      {{ slot.day_label }} - {{ slot.start_time.slice(0, 5) }} -
                      {{ slot.end_time.slice(0, 5) }}
                    </option>
                  </select>
                </div>

                <div>
                  <label class="block text-sm font-semibold text-dark mb-2">Tanggal Kunjungan</label>
                  <input
                    v-model="booking.appointmentDate"
                    type="date"
                    class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                  />
                </div>
              </div>
            </div>

            <div v-if="!booking.doctor" class="text-center py-8 text-gray-text">
              <p>Silakan pilih poli dan dokter terlebih dahulu.</p>
            </div>

            <div class="flex justify-between mt-8 pt-4 border-t border-gray-100">
              <button
                @click="prevStep"
                class="text-gray-500 hover:text-dark px-4 py-2 font-medium transition-colors flex items-center gap-1"
              >
                <ChevronLeft class="w-4 h-4" /> Kembali
              </button>
              <button
                @click="nextStep"
                :disabled="!isStep2Valid"
                class="bg-primary hover:bg-primary-hover text-white px-6 py-2.5 rounded-xl font-semibold transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
              >
                Konfirmasi <ChevronRight class="w-4 h-4" />
              </button>
            </div>
          </div>

          <!-- STEP 3: KONFIRMASI -->
          <div v-else-if="step === 3" key="step3">
            <h2 class="text-lg font-bold text-dark mb-4 flex items-center gap-2">
              <FileCheck2 class="w-5 h-5 text-primary" />
              Konfirmasi Antrean
            </h2>

            <div class="bg-mint/30 rounded-xl p-5 mb-6 border border-mint">
              <h3 class="text-sm font-semibold text-primary mb-4 border-b border-primary/10 pb-2">
                Ringkasan Pendaftaran
              </h3>

              <div class="space-y-3">
                <div class="flex justify-between">
                  <span class="text-gray-500 text-sm">Pasien</span>
                  <span class="font-semibold text-dark text-sm text-right">
                    {{ booking.patientType === 'self' ? loggedInPatientName : booking.familyName }}
                  </span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-500 text-sm">Poliklinik</span>
                  <span class="font-semibold text-dark text-sm text-right">{{ booking.poli }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-500 text-sm">Dokter</span>
                  <span class="font-semibold text-dark text-sm text-right">{{
                    booking.doctor?.name
                  }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-500 text-sm">Jadwal</span>
                  <span class="font-semibold text-dark text-sm text-right"
                    >{{ selectedScheduleLabel }} &bull; {{ booking.appointmentDate || '-' }}</span
                  >
                </div>
              </div>
            </div>

            <div class="mb-6">
              <label class="block text-sm font-semibold text-dark mb-3"
                >Metode Bayar / Penjamin</label
              >
              <div class="grid grid-cols-2 gap-3">
                <button
                  @click="booking.payment = 'Umum'"
                  class="p-3 border rounded-xl text-center font-semibold text-sm transition-all"
                  :class="
                    booking.payment === 'Umum'
                      ? 'border-primary bg-primary text-white shadow-md'
                      : 'border-gray-200 text-gray-600 hover:border-primary/50'
                  "
                >
                  Umum (Mandiri)
                </button>
                <button
                  @click="booking.payment = 'BPJS'"
                  class="p-3 border rounded-xl text-center font-semibold text-sm transition-all"
                  :class="
                    booking.payment === 'BPJS'
                      ? 'border-primary bg-primary text-white shadow-md'
                      : 'border-gray-200 text-gray-600 hover:border-primary/50'
                  "
                >
                  BPJS Kesehatan
                </button>
              </div>

              <div
                v-if="booking.payment === 'BPJS'"
                class="mt-4 p-4 bg-gray-50 rounded-xl border border-gray-200 animate-in fade-in slide-in-from-top-2"
              >
                <label class="block text-xs font-semibold text-dark mb-1">Nomor Kartu BPJS</label>
                <input
                  type="text"
                  placeholder="Masukkan 13 digit nomor kartu"
                  class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                />
              </div>
            </div>

            <div class="flex justify-between mt-8 pt-4 border-t border-gray-100">
              <button
                @click="prevStep"
                class="text-gray-500 hover:text-dark px-4 py-2 font-medium transition-colors flex items-center gap-1"
              >
                <ChevronLeft class="w-4 h-4" /> Kembali
              </button>
              <button
                @click="submitBooking"
                :disabled="!booking.payment"
                class="bg-action hover:bg-action-hover text-white px-6 py-2.5 rounded-xl font-bold transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2 shadow-lg shadow-action/30 active:scale-95"
              >
                Ambil Nomor Antrean <Check class="w-4 h-4" />
              </button>
            </div>
          </div>

          <!-- STEP 4: SUCCESS TICKETS -->
          <div v-else-if="step === 4" key="step4" class="text-center py-6">
            <div
              class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6"
            >
              <CheckCircle2 class="w-10 h-10 text-green-500" />
            </div>

            <h2 class="text-2xl font-bold text-dark mb-2">Pendaftaran Berhasil!</h2>
            <p class="text-gray-500 text-sm mb-6">
              Tunjukkan tiket digital ini kepada petugas saat Anda tiba di rumah sakit.
            </p>

            <div
              class="bg-gradient-to-br from-primary to-action rounded-2xl p-1 max-w-sm mx-auto shadow-xl"
            >
              <div class="bg-white rounded-xl p-6 relative overflow-hidden">
                <!-- Ticket Notch -->
                <div
                  class="absolute -left-3 top-1/2 -translate-y-1/2 w-6 h-6 bg-primary rounded-full"
                ></div>
                <div
                  class="absolute -right-3 top-1/2 -translate-y-1/2 w-6 h-6 bg-action rounded-full"
                ></div>

                <p class="text-xs text-gray-500 font-bold uppercase tracking-widest mb-1">
                  Nomor Antrean Anda
                </p>
                <h1 class="text-5xl font-black text-dark mb-4 tracking-tighter">
                  {{ queueNumberDisplay }}
                </h1>

                <div class="border-t border-dashed border-gray-300 pt-4 mb-4">
                  <p class="text-sm font-bold text-dark">{{ booking.doctor?.name }}</p>
                  <p class="text-xs text-gray-500">{{ booking.poli }}</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-3 text-left flex justify-between items-center">
                  <div>
                    <p class="text-[10px] text-gray-400 uppercase">Jadwal Periksa</p>
                    <p class="text-xs font-bold text-dark">
                      {{ selectedScheduleLabel }} &bull; {{ booking.appointmentDate || '-' }}
                    </p>
                  </div>
                  <div class="text-right">
                    <p class="text-[10px] text-gray-400 uppercase">Estimasi Waktu</p>
                    <p class="text-sm font-bold text-action">{{ estimatedTimeDisplay }}</p>
                  </div>
                </div>
              </div>
            </div>

            <div class="mt-8 flex flex-col sm:flex-row justify-center gap-3">
              <button
                @click="$router.push('/dashboard/pasien/antrean')"
                class="bg-primary hover:bg-primary-hover text-white px-6 py-3 rounded-xl font-bold transition-all shadow-lg shadow-primary/20 active:scale-95"
              >
                Pantau Live Antrean
              </button>
              <button
                @click="$router.push('/')"
                class="bg-gray-100 hover:bg-gray-200 text-dark px-6 py-3 rounded-xl font-bold transition-colors"
              >
                Kembali ke Beranda
              </button>
            </div>
          </div>
        </transition>
      </div>
    </main>

    <Footer />
  </div>
</template>

<script setup>
/*
 * HALAMAN AMBIL ANTREAN (WIZARD FORM)
 * Komponen ini nanganin form multi-step (wizard) buat pendaftaran pasien.
 * Ada 5 langkah: Pilih Pasien -> Pilih Poli & Dokter -> Tentukan Jadwal -> Konfirmasi -> Sukses.
 * Saya pakai transition fade buat animasi perpindahan langkah biar mulus.
 */

import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import Navbar from '../components/layout/Navbar.vue';
import Footer from '../components/layout/Footer.vue';
import {
  User,
  Users,
  CheckCircle2,
  ChevronRight,
  ChevronLeft,
  Stethoscope,
  CalendarClock,
  FileCheck2,
  Check,
} from 'lucide-vue-next';

// Inisialisasi router buat pindah-pindah halaman
const router = useRouter();
const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000';

// State Wizard
// nyimpen posisi step sekarang (1 sampai 4)
const step = ref(1);
const stepTitles = ['Pasien', 'Jadwal', 'Konfirmasi'];
const stepIcons = [User, CalendarClock, FileCheck2];

// State Form Pendaftaran
// Ini objek form utama yang nanti bakal dikirim ke API backend (payload)
const booking = ref({
  patientType: '',
  familyName: '',
  familyNik: '',
  poli: '',
  doctor: null,
  selectedScheduleId: '',
  appointmentDate: '',
  payment: '',
});
const bookingResult = ref(null);
const toast = ref({
  show: false,
  message: '',
});
let toastTimer = null;

const patientDataLocal = ref({});
const userDataLocal = ref({});
const availableDoctors = ref([]);
const showDoctorSelector = ref(false);
const selectedDoctorId = ref('');

const loggedInPatientName = computed(() => {
  return patientDataLocal.value?.name || userDataLocal.value?.name || 'Pasien';
});

const loggedInPatientNik = computed(() => {
  return patientDataLocal.value?.nik || '-';
});

// --- VALIDASI STEP (Computed Properties) ---
// Validasi step 1: Pastikan pasien udah dipilih. Kalau milih keluarga, nama dan NIK (16 digit) harus diisi.
const isStep1Valid = computed(() => {
  if (booking.value.patientType === 'self') return true;
  if (booking.value.patientType === 'family') {
    return booking.value.familyName.length > 3 && booking.value.familyNik.length === 16;
  }
  return false;
});

// Validasi step 2: Pastikan slot jadwal dan tanggal sudah dipilih
const isStep2Valid = computed(
  () => !!booking.value.selectedScheduleId && !!booking.value.appointmentDate,
);

// --- ACTIONS / FUNGSI TOMBOL ---

// Lanjut ke step berikutnya, max sampai step 4 (success), dan scroll ke atas
const nextStep = () => {
  if (step.value < 4) step.value++;
  window.scrollTo({ top: 0, behavior: 'smooth' });
};

// Balik ke step sebelumnya
const prevStep = () => {
  if (step.value > 1) step.value--;
};

// Fungsi pilih tipe pasien (sendiri atau keluarga) pas ngeklik kartu di step 1
const selectPatient = (type) => {
  booking.value.patientType = type;
};

const hideToast = () => {
  toast.value.show = false;
  toast.value.message = '';
  if (toastTimer) {
    clearTimeout(toastTimer);
    toastTimer = null;
  }
};

const showToast = (message) => {
  if (toastTimer) clearTimeout(toastTimer);
  toast.value.message = message;
  toast.value.show = true;
  toastTimer = setTimeout(() => {
    hideToast();
  }, 3500);
};

// Fungsi submit akhir (Step 4 -> Step 5)
// TODO (Backend): Ganti setTimeout ini dengan axios.post('/api/antrean', booking.value)
const submitBooking = async () => {
  try {
    const patientData = JSON.parse(localStorage.getItem('patientData') || '{}');
    const patientId = patientData?.id;

    if (!patientId) {
      showToast('Data pasien tidak ditemukan. Silakan login ulang lalu coba lagi.');
      return;
    }

    const patientType = booking.value.payment === 'BPJS' ? 'bpjs' : 'umum'
    const result = await fetchJson(`${API_BASE_URL}/api/patient/doctor-schedules/choose`, {
      method: 'POST',
      body: JSON.stringify({
        doctor_schedule_id: Number(booking.value.selectedScheduleId),
        appointment_date: booking.value.appointmentDate,
        patient_id: patientId,
        patient_type: patientType,
      }),
    });

    bookingResult.value = result?.data || null;
    step.value = 4;
    window.scrollTo({ top: 0, behavior: 'smooth' });
  } catch (error) {
    showToast(error?.message || 'Terjadi kesalahan saat mengambil antrean. Silakan coba lagi.');
  }
};
const selectedScheduleContext = ref(null);

const doctorSchedules = computed(() => booking.value.doctor?.schedules || []);

const selectedScheduleLabel = computed(() => {
  const selected = doctorSchedules.value.find(
    (s) => String(s.doctor_schedule_id) === String(booking.value.selectedScheduleId),
  );
  if (!selected) return '-';
  return `${selected.day_label} (${selected.start_time.slice(0, 5)} - ${selected.end_time.slice(0, 5)})`;
});

const queueNumberDisplay = computed(() => {
  const estimate = Number(bookingResult.value?.queue_estimate || 0);
  if (!estimate) return '-';
  const prefix = bookingResult.value?.patient_type === 'bpjs' ? 'B' : 'A';
  return `${prefix}-${String(estimate).padStart(2, '0')}`;
});

const estimatedTimeDisplay = computed(() => {
  const selected = doctorSchedules.value.find(
    (s) => String(s.doctor_schedule_id) === String(booking.value.selectedScheduleId),
  );
  if (!selected?.start_time) return '-';
  return `${selected.start_time.slice(0, 5)} WIB`;
});

const fetchDoctors = async () => {
  try {
    const res = await fetch(`${API_BASE_URL}/api/patient/doctor-schedules?day_of_week=${new Date().getDay()}`, {
      headers: { Accept: 'application/json' },
      credentials: 'include',
    })
    const result = await res.json()
    availableDoctors.value = result?.data || []
  } catch {
    // silent
  }
}

const onDoctorChange = () => {
  const doc = availableDoctors.value.find(d => String(d.doctor_id) === selectedDoctorId.value)
  if (!doc) return
  booking.value.poli = doc.poli_name || ''
  booking.value.doctor = {
    id: doc.doctor_id,
    name: doc.doctor_name,
    image: '/images/logo-rs.jpg',
    schedules: doc.schedules || [],
  }
  booking.value.selectedScheduleId = ''
}

const fetchJson = async (url, options = {}) => {
  const response = await fetch(url, {
    headers: {
      'Content-Type': 'application/json',
      Accept: 'application/json',
    },
    credentials: 'include',
    ...options,
  });

  const result = await response.json().catch(() => ({}));
  if (!response.ok) throw new Error(result?.message || 'Terjadi kesalahan.');
  return result;
};

onMounted(() => {
  patientDataLocal.value = JSON.parse(localStorage.getItem('patientData') || '{}');
  userDataLocal.value = JSON.parse(localStorage.getItem('userData') || '{}');

  const raw = sessionStorage.getItem('selected_schedule_context');
  if (raw) {
    try {
      const parsed = JSON.parse(raw);
      selectedScheduleContext.value = parsed;
      booking.value.poli = parsed?.poli_name || '';
      booking.value.doctor = {
        id: parsed?.doctor_id,
        name: parsed?.doctor_name,
        image: '/images/logo-rs.jpg',
        schedules: parsed?.schedules || [],
      };
      booking.value.patientType = 'self';
    } catch {
      // ignore invalid storage
    }
  }

  if (!booking.value.doctor) {
    showDoctorSelector.value = true
    fetchDoctors()
  }
});
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition:
    opacity 0.3s ease,
    transform 0.3s ease;
}
.fade-enter-from {
  opacity: 0;
  transform: translateX(10px);
}
.fade-leave-to {
  opacity: 0;
  transform: translateX(-10px);
}

.scrollbar-hide::-webkit-scrollbar {
  display: none;
}
.scrollbar-hide {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

.toast-enter-active,
.toast-leave-active {
  transition: all 0.25s ease;
}
.toast-enter-from,
.toast-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}
</style>
