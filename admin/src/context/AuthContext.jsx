import { useEffect, useState } from 'react'
import { AuthContext } from './auth-context'
import {
  getApiError,
  getCurrentAdmin,
  loginAdmin,
  logoutAdmin,
} from '../lib/api'

export function AuthProvider({ children }) {
  const [user, setUser] = useState(null)
  const [isLoading, setIsLoading] = useState(true)
  const [authError, setAuthError] = useState('')

  useEffect(() => {
    let active = true

    getCurrentAdmin()
      .then((admin) => {
        if (active) setUser(admin)
      })
      .catch((error) => {
        if (active && error.response?.status !== 401) {
          setAuthError(getApiError(error))
        }
      })
      .finally(() => {
        if (active) setIsLoading(false)
      })

    const handleProfileUpdated = (event) => {
      if (!event.detail) return
      setUser((current) => (current ? { ...current, ...event.detail } : current))
    }

    window.addEventListener('admin-profile-updated', handleProfileUpdated)

    return () => {
      active = false
      window.removeEventListener('admin-profile-updated', handleProfileUpdated)
    }
  }, [])

  const login = async (credentials) => {
    setAuthError('')
    try {
      const admin = await loginAdmin(credentials)
      setUser(admin)
      return admin
    } catch (error) {
      setAuthError(getApiError(error))
      throw error
    }
  }

  const logout = async () => {
    try {
      await logoutAdmin()
    } catch (error) {
      if (error.response?.status !== 401) throw error
    }

    setUser(null)
    setAuthError('')
  }

  return (
    <AuthContext.Provider
      value={{ user, isLoading, authError, login, logout }}
    >
      {children}
    </AuthContext.Provider>
  )
}
