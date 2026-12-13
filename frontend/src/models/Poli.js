/**
 * Poli Model — Data model for poliklinik (clinic) information
 */
export class Poli {
  constructor({ id, name, doctor, specialty, status, patientCount, maxPatient, icon }) {
    this.id = id
    this.name = name
    this.doctor = doctor
    this.specialty = specialty
    this.status = status       // 'Tersedia' | 'Penuh'
    this.patientCount = patientCount
    this.maxPatient = maxPatient
    this.icon = icon
  }

  get isAvailable() {
    return this.status === 'Tersedia'
  }

  get statusLabel() {
    return this.status
  }
}

/**
 * Static seed data for homepage
 */
export const poliData = [
  new Poli({
    id: 1,
    name: 'Poli Anak',
    doctor: 'dr. Agustin, Sp.A',
    specialty: 'Spesialis Anak',
    status: 'Tersedia',
    patientCount: 15,
    maxPatient: 30,
    icon: 'child',
  }),
  new Poli({
    id: 2,
    name: 'Poli Kandungan',
    doctor: 'dr. M. Yusri, Sp.OG',
    specialty: 'Obstetri & Ginekologi',
    status: 'Penuh',
    patientCount: 3,
    maxPatient: 20,
    icon: 'pregnancy',
  }),
  new Poli({
    id: 3,
    name: 'Penyakit Dalam',
    doctor: 'dr. A. Syifa, Sp.PD',
    specialty: 'Penyakit Dalam',
    status: 'Tersedia',
    patientCount: 0,
    maxPatient: 25,
    icon: 'stethoscope',
  }),
  new Poli({
    id: 4,
    name: 'Poli Gigi',
    doctor: 'drg. Kusnng',
    specialty: 'Kedokteran Gigi',
    status: 'Tersedia',
    patientCount: 8,
    maxPatient: 15,
    icon: 'tooth',
  }),
  new Poli({
    id: 5,
    name: 'Poli Jantung',
    doctor: 'dr. Budi, Sp.JP',
    specialty: 'Jantung & Pembuluh Darah',
    status: 'Tersedia',
    patientCount: 4,
    maxPatient: 20,
    icon: 'heart',
  }),
  new Poli({
    id: 6,
    name: 'Poli Orthopedi',
    doctor: 'dr. A. Yusrin, Sp.OT',
    specialty: 'Bedah Ortopedi',
    status: 'Tersedia',
    patientCount: 2,
    maxPatient: 15,
    icon: 'bone',
  }),
]
