const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000'

async function request(url, options = {}) {
  const { headers: customHeaders, ...restOptions } = options
  const config = {
    ...restOptions,
    headers: {
      'Content-Type': 'application/json',
      Accept: 'application/json',
      ...customHeaders,
    },
    credentials: 'include',
  }

  if (config.body && typeof config.body === 'object' && !(config.body instanceof FormData)) {
    config.body = JSON.stringify(config.body)
  }

  const response = await fetch(`${API_BASE_URL}${url}`, config)

  const result = await response.json().catch(() => ({}))

  if (!response.ok) {
    const firstError = result?.errors
      ? Object.values(result.errors)[0]?.[0]
      : null
    throw new Error(firstError || result?.message || `Request gagal (${response.status})`)
  }

  return result
}

export const api = {
  get(url, params = {}) {
    const query = Object.keys(params).length
      ? '?' + new URLSearchParams(params).toString()
      : ''
    return request(`${url}${query}`, { method: 'GET' })
  },

  post(url, data = {}) {
    return request(url, { method: 'POST', body: data })
  },

  put(url, data = {}) {
    return request(url, { method: 'PUT', body: data })
  },

  delete(url) {
    return request(url, { method: 'DELETE' })
  },
}

export function getUserData() {
  try {
    return JSON.parse(localStorage.getItem('userData') || '{}')
  } catch {
    return {}
  }
}

export function getPatientData() {
  try {
    return JSON.parse(localStorage.getItem('patientData') || '{}')
  } catch {
    return {}
  }
}

export function getAuthHeaders() {
  const userData = getUserData()
  const headers = {
    Accept: 'application/json',
  }
  if (userData?.id) {
    headers['X-User-Id'] = userData.id
  }
  return headers
}
