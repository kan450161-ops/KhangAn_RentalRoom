import axios from 'axios'

const api = axios.create({
  baseURL: '/api',
  withCredentials: true,
  withXSRFToken: true,
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
})

const sessionApi = axios.create({
  withCredentials: true,
  withXSRFToken: true,
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
})

export async function getCurrentAdmin() {
  const response = await api.get('/admin/session')
  return response.data.data
}

export async function loginAdmin(credentials) {
  await sessionApi.get('/sanctum/csrf-cookie')
  const response = await sessionApi.post('/auth/admin/login', credentials)
  return response.data.data
}

export async function logoutAdmin() {
  await sessionApi.post('/auth/admin/logout')
}

export async function getCollection(path, params) {
  const response = await api.get(path, { params })
  return response.data.data
}

export async function createRecord(path, payload) {
  const response = await api.post(path, payload)
  return response.data.data
}

export async function updateRecord(path, payload) {
  const response = await api.put(path, payload)
  return response.data.data
}

export async function patchRecord(path, payload) {
  const response = await api.patch(path, payload)
  return response.data.data
}

export async function deleteRecord(path) {
  await api.delete(path)
}

export function getApiError(error) {
  const validationErrors = error.response?.data?.errors
  if (validationErrors) {
    return Object.values(validationErrors).flat().join('\n')
  }

  return error.response?.data?.message || error.message || 'Không thể kết nối API.'
}
