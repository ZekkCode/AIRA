const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000'

export function getUserData() {
  try {
    return JSON.parse(localStorage.getItem('userData'))
  } catch {
    return null
  }
}

export function getPatientData() {
  try {
    return JSON.parse(localStorage.getItem('patientData'))
  } catch {
    return null
  }
}

export async function logoutUser() {
  try {
    await fetch(`${API_BASE_URL}/api/logout`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      credentials: 'include',
    })
  } catch (_) {
    // Tetap lanjut clear local session meski API gagal dipanggil.
  } finally {
    localStorage.removeItem('isAuthenticated')
    localStorage.removeItem('userRole')
    localStorage.removeItem('userData')
    localStorage.removeItem('patientData')
  }
}
