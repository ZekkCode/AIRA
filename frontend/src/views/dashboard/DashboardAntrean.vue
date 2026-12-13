<!-- Struktur utama UI komponen ini -->
<template>
  <div class="space-y-6 max-w-4xl mx-auto">
    <div
      v-if="loading"
      class="bg-white rounded-2xl border border-light-border p-8 text-sm text-gray-text"
    >
      Memuat data antrean...
    </div>
    <div
      v-else-if="errorMessage"
      class="bg-white rounded-2xl border border-light-border p-8 text-sm text-error"
    >
      {{ errorMessage }}
    </div>
    <div
      v-else-if="!activeQueue"
      class="bg-white rounded-2xl border border-light-border p-8 text-sm text-gray-text"
    >
      Belum ada antrean aktif.
    </div>

    <!-- Active Queue Ticket -->
    <div
      v-else
      class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden flex flex-col md:flex-row relative"
    >
      <!-- Decor left -->
      <div class="hidden md:block w-3 bg-action shrink-0"></div>

      <div
        class="p-6 md:p-8 flex-1 border-b md:border-b-0 md:border-r border-dashed border-gray-200 relative"
      >
        <div class="flex justify-between items-start mb-6">
          <div>
            <h3 class="font-bold text-dark text-lg mb-1">{{ activeQueue.poli }}</h3>
            <p class="text-gray-text text-sm flex items-center gap-1.5">
              <Stethoscope class="w-4 h-4 text-action" />
              {{ activeQueue.doctor }}
            </p>
          </div>
          <span
            class="bg-blue-50 text-blue-600 px-3 py-1.5 rounded-lg text-xs font-bold tracking-wide"
            >AKTIF</span
          >
        </div>

        <div class="text-left my-8">
          <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest mb-2">
            Nomor Antrean Anda
          </p>
          <div
            class="inline-flex items-center justify-center bg-mint text-primary rounded-3xl px-8 py-4 mb-2"
          >
            <span class="text-6xl font-black tracking-tighter">{{ activeQueue.myNumber }}</span>
          </div>
          <p class="text-sm text-gray-text mt-4">
            Panggilan saat ini:
            <span class="font-bold text-dark text-lg">{{ activeQueue.currentNumber }}</span>
          </p>
        </div>

        <div class="grid grid-cols-2 gap-4 mt-6 pt-6 border-t border-gray-100">
          <div>
            <p class="text-xs text-gray-400 mb-1">Estimasi Dilayani</p>
            <p class="font-bold text-dark text-sm">{{ activeQueue.estimatedTime }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-400 mb-1">Tanggal</p>
            <p class="font-bold text-dark text-sm">{{ activeQueue.date }}</p>
          </div>
        </div>
      </div>

      <!-- Actions -->
      <div class="p-6 md:p-8 w-full md:w-72 bg-gray-50 flex flex-col justify-center gap-4 shrink-0">
        <div class="text-center mb-4">
          <div
            class="w-24 h-24 bg-white rounded-2xl mx-auto shadow-sm border border-gray-100 flex items-center justify-center p-1 mb-3"
          >
            <img v-if="qrDataUrl" :src="qrDataUrl" alt="QR Code" class="w-full h-full" />
            <QrCode v-else class="w-full h-full text-dark" />
          </div>
          <p class="text-xs text-gray-500">Tunjukkan QR ini saat dipanggil</p>
        </div>

        <button
          @click="downloadTicket"
          class="w-full bg-white border border-light-border hover:border-action text-action font-semibold py-2.5 rounded-lg text-sm transition-colors shadow-sm active:scale-95 flex items-center justify-center gap-2"
        >
          <Download class="w-4 h-4" /> Unduh Tiket
        </button>
        <button
          @click="cancelQueue"
          class="w-full text-red-500 hover:bg-red-50 font-semibold py-2.5 rounded-lg text-sm transition-colors active:scale-95 flex items-center justify-center gap-2"
        >
          <XCircle class="w-4 h-4" /> Batalkan Antrean
        </button>
      </div>

      <!-- Half circle cutouts for ticket effect -->
      <div
        class="absolute -top-3 right-0 md:right-72 w-6 h-6 bg-[#F8FAFC] rounded-full border-b border-light-border hidden md:block"
      ></div>
      <div
        class="absolute -bottom-3 right-0 md:right-72 w-6 h-6 bg-[#F8FAFC] rounded-full border-t border-light-border hidden md:block"
      ></div>
    </div>

    <!-- Info Box -->
    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex gap-3">
      <Info class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" />
      <div>
        <h4 class="text-sm font-bold text-blue-900 mb-1">Informasi Antrean</h4>
        <p class="text-xs text-blue-800 leading-relaxed">
          Mohon hadir 15 menit sebelum estimasi waktu panggilan Anda. Jika Anda terlewat 3 panggilan
          berturut-turut, antrean akan otomatis diulang dari awal.
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
/*
 * HALAMAN TIKET ANTREAN AKTIF (PASIEN)
 * Halaman ini nampilin tiket digital antrean pasien yang belum selesai.
 * Lengkap dengan QR Code palsu dan informasi estimasi waktu.
 * Animasi dan styling menggunakan Tailwind CSS.
 */

import { computed, onMounted, ref } from 'vue';
import {
  Stethoscope,
  QrCode,
  Download,
  XCircle,
  Info,
} from 'lucide-vue-next';
import QRCode from 'qrcode'
import Swal from 'sweetalert2'
const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000';

// State untuk menyimpan data tiket antrean yang sedang aktif
// TODO (Backend): Tarik data antrean terbaru (status = 'menunggu') milik pasien dari database

const loading = ref(false);
const errorMessage = ref('');
const activeQueueRaw = ref(null);
const qrDataUrl = ref('');

const activeQueue = computed(() => {
  if (!activeQueueRaw.value) return null;

  const queueNumber = Number(activeQueueRaw.value.queue_estimate || 0);
  const currentNumber = Number(activeQueueRaw.value.current_number || 0);
  const startTime = String(activeQueueRaw.value.start_time || '').slice(0, 5);
  const date = activeQueueRaw.value.appointment_date || '-';

  const prefix = activeQueueRaw.value.patient_type === 'bpjs' ? 'B' : 'A';
  return {
    poli: activeQueueRaw.value.poli_name || '-',
    doctor: activeQueueRaw.value.doctor_name || '-',
    myNumber: `${prefix}-${String(queueNumber).padStart(2, '0')}`,
    currentNumber: `${prefix}-${String(currentNumber).padStart(2, '0')}`,
    estimatedTime: startTime ? `${startTime} WIB` : '-',
    date,
  };
});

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

const generateQr = async () => {
  const token = activeQueueRaw.value?.qr_token
  if (!token) { qrDataUrl.value = ''; return }
  try {
    qrDataUrl.value = await QRCode.toDataURL(token, { width: 200, margin: 2, color: { dark: '#1a1a2e' } })
  } catch { qrDataUrl.value = '' }
}

const loadActiveQueue = async () => {
  loading.value = true;
  errorMessage.value = '';
  try {
    const patientData = JSON.parse(localStorage.getItem('patientData') || '{}');
    const patientId = patientData?.id;
    const url = patientId
      ? `${API_BASE_URL}/api/patient/queues/active?patient_id=${patientId}`
      : `${API_BASE_URL}/api/patient/queues/active`;

    const result = await fetchJson(url);
    activeQueueRaw.value = result?.data || null;
    await generateQr();
  } catch (error) {
    errorMessage.value = error.message || 'Gagal memuat antrean.';
  } finally {
    loading.value = false;
  }
};

const downloadTicket = () => {
  if (!activeQueueRaw.value?.id) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: 'Data antrean tidak ditemukan.' })
    return
  }
  const raw = activeQueueRaw.value
  const qrImg = qrDataUrl.value || ''
  const prefix = raw.patient_type === 'bpjs' ? 'B' : 'A'
  const queueNumber = `${prefix}-${String(Number(raw.queue_estimate || 0)).padStart(2, '0')}`
  const date = raw.appointment_date || '-'
  const startTime = String(raw.start_time || '').slice(0, 5)
  const patientName = raw.patient_name || '-'
  const doctorName = raw.doctor_name || '-'
  const win = window.open('', '_blank')
  if (!win) return
  win.document.write(`
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tiket Antrean</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', system-ui, sans-serif; background: #f1f5f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
.ticket { max-width: 360px; width: 100%; background: #fff; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); overflow: hidden; position: relative; }
.ticket-header { background: linear-gradient(135deg, #0ea5e9, #059669); padding: 24px; text-align: center; }
.ticket-header h1 { color: #fff; font-size: 14px; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; }
.ticket-body { padding: 24px 24px 16px; text-align: center; }
.queue-label { font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 4px; }
.queue-number { font-size: 52px; font-weight: 900; color: #0f172a; letter-spacing: -2px; line-height: 1; }
.ticket-divider { border: none; border-top: 2px dashed #e2e8f0; margin: 16px 0; }
.info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; text-align: left; }
.info-item { }
.info-item label { font-size: 10px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; }
.info-item p { font-size: 14px; font-weight: 700; color: #0f172a; margin-top: 2px; }
.qr-section { padding: 16px 24px 24px; text-align: center; }
.qr-section img { width: 120px; height: 120px; margin-bottom: 8px; }
.qr-section p { font-size: 11px; color: #94a3b8; }
.footer { background: #f8fafc; padding: 12px; text-align: center; font-size: 10px; color: #94a3b8; }
@media print { body { padding: 0; background: #fff; } .ticket { box-shadow: none; } }
</style></head>
<body>
<div class="ticket">
  <div class="ticket-header"><h1>AIRA - Antrean Instan Rawat Jalan</h1></div>
  <div class="ticket-body">
    <p class="queue-label">Nomor Antrean</p>
    <p class="queue-number">${queueNumber}</p>
    <hr class="ticket-divider">
    <div class="info-grid">
      <div class="info-item"><label>Pasien</label><p>${patientName}</p></div>
      <div class="info-item"><label>Dokter</label><p>${doctorName}</p></div>
      <div class="info-item"><label>Poli</label><p>${raw.poli_name || '-'}</p></div>
      <div class="info-item"><label>Tanggal</label><p>${date}</p></div>
    </div>
  </div>
  ${qrImg ? `<div class="qr-section"><img src="${qrImg}" alt="QR Code"><p>Scan QR ini saat pendaftaran</p></div>` : ''}
  <div class="footer">Tiket digital ini adalah bukti antrean yang sah. Hadir 15 menit sebelum estimasi.</div>
</div>
<script>window.onload=function(){setTimeout(function(){window.print()},500)}<' + '/script>
</body></html>`)
  win.document.close()
}

const cancelQueue = async () => {
  if (!activeQueueRaw.value?.id) return
  const result = await Swal.fire({
    title: 'Batalkan Antrean?',
    text: 'Apakah Anda yakin ingin membatalkan antrean ini? Tindakan ini tidak dapat diurungkan.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#dc2626',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Ya, Batalkan',
    cancelButtonText: 'Batal',
  })
  if (!result.isConfirmed) return
  try {
    const res = await fetch(`${API_BASE_URL}/api/patient/queues/${activeQueueRaw.value.id}/cancel`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      credentials: 'include',
    })
    const body = await res.json().catch(() => ({}))
    if (!res.ok) throw new Error(body?.message || 'Gagal membatalkan antrean.')
    activeQueueRaw.value = null
  } catch (e) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: e.message })
  }
}

onMounted(loadActiveQueue);
</script>
