/**
 * Antrean Model — Data model for queue/antrean information
 */
export class Antrean {
  constructor({ id, nomorAntrean, nomorPasien, poliName, doctorName, date, estimasiMenit }) {
    this.id = id
    this.nomorAntrean = nomorAntrean
    this.nomorPasien = nomorPasien
    this.poliName = poliName
    this.doctorName = doctorName
    this.date = date
    this.estimasiMenit = estimasiMenit
  }
}

export const liveMonitorData = {
  patientName: 'Poli Anak - dr. Agustin, Sp.A',
  date: 'Selasa, 24 Okt 2025',
  sedangDilayani: 'A-012',
  nomorAnda: 'A-018',
  posisiAntrean: 2,
  sisaAntrean: 6,
  estimasiMenit: 10,
}
