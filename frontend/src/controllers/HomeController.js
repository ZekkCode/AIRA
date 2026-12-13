/**
 * HomeController — Controller for homepage data and logic
 */
import { poliData } from '../models/Poli.js'
import { faqData } from '../models/FAQ.js'
import { liveMonitorData } from '../models/Antrean.js'

export const HomeController = {
  /**
   * Get all poli schedules for today
   */
  getPoliSchedules() {
    return poliData
  },

  /**
   * Get FAQ list
   */
  getFAQs() {
    return faqData
  },

  /**
   * Get live monitor data
   */
  getLiveMonitor() {
    return liveMonitorData
  },

  /**
   * Get how-it-works steps
   */
  getSteps() {
    return [
      {
        number: 1,
        title: 'Pilih Poli',
        description: 'Pilih poliklinik tujuan sesuai dengan keluhan kesehatan Anda dan daftar yang tersedia.',
        icon: 'hospital',
      },
      {
        number: 2,
        title: 'Pilih Jadwal',
        description: 'Tentukan hari dan pilih dokter spesialis yang sesuai jadwal yang Anda inginkan.',
        icon: 'calendar',
      },
      {
        number: 3,
        title: 'Ambil Antrean',
        description: 'Dapatkan nomor antrean digital secara otomatis, tanpa perlu ke rumah sakit.',
        icon: 'ticket',
      },
      {
        number: 4,
        title: 'Pantau Giliran',
        description: 'Pantau status antrean secara real-time dari HP Anda dan datang saat mendekati giliran.',
        icon: 'monitor',
      },
    ]
  },

  /**
   * Get features list
   */
  getFeatures() {
    return [
      {
        title: 'Cek Jadwal Dokter',
        description: 'Informasi lengkap jadwal praktik seluruh dokter spesialis RS Rahman Rahim.',
        icon: 'clipboard',
      },
      {
        title: 'Ambil Antrean Online',
        description: 'Reservasi antrean poliklinik dari rumah, tanpa harus datang pagi-pagi.',
        icon: 'desktop',
      },
      {
        title: 'Pantau Real-time',
        description: 'Lihat pergerakan nomor antrean saat ini yang sedang berjalan di layar Anda.',
        icon: 'clock',
      },
      {
        title: 'Riwayat Kunjungan',
        description: 'Akses catatan kunjungan Anda sebelumnya untuk rekam medis mandiri.',
        icon: 'document',
      },
      {
        title: 'Status Farmasi',
        description: 'Pantau proses resep obat Anda apakah sudah tersedia beserta lokasinya.',
        icon: 'pill',
      },
      {
        title: 'Notifikasi Pengingat',
        description: 'Dapatkan pengingat ke HP Anda agar tidak melewatkan waktu jadwal berobat.',
        icon: 'bell',
      },
    ]
  },

  /**
   * Get stats for hero section
   */
  getStats() {
    return [
      { value: '12+', label: 'Poliklinik' },
      { value: '30+', label: 'Dokter Spesialis' },
      { value: '24/7', label: 'IGD & Akses' },
      { value: 'Real-time', label: 'Sistem Pantau' },
    ]
  },
}
