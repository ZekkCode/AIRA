/**
 * FAQ Model — Data model for frequently asked questions
 */
export class FAQ {
  constructor({ id, question, answer }) {
    this.id = id
    this.question = question
    this.answer = answer
  }
}

export const faqData = [
  new FAQ({
    id: 1,
    question: 'Apakah pasien BPJS bisa menggunakan sistem ini?',
    answer: 'Ya, sistem ARIA mendukung pendaftaran baik untuk pasien umum maupun BPJS Kesehatan. Pastikan nomor BPJS Anda sudah terdaftar dan siapkan rujukan yang masih berlaku saat mendaftar secara online.',
  }),
  new FAQ({
    id: 2,
    question: 'Bagaimana jika saya terlambat nomor antrean?',
    answer: 'Jika Anda melewatkan nomor antrean, silakan menghubungi petugas loket untuk mendapatkan nomor antrean ulang. Sistem kami akan otomatis memindahkan Anda ke giliran berikutnya yang tersedia.',
  }),
  new FAQ({
    id: 3,
    question: 'Bisa ambil antrean untuk berapa hari ke depan?',
    answer: 'Anda dapat mengambil antrean maksimal 7 hari ke depan dari tanggal hari ini. Fitur ini memungkinkan Anda merencanakan kunjungan dengan lebih baik dan menghindari antrean panjang.',
  }),
]
