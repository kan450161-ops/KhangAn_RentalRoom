import { useEffect, useMemo, useRef, useState } from 'react'
import {
  Search,
  Bell,
  ChevronDown,
  CalendarDays,
  LogOut,
} from 'lucide-react'
import { Link, useLocation, useNavigate } from 'react-router-dom'
import { getApiError } from '../../lib/api'
import { adminNavigation } from './adminNavigation'
import { useAuth } from '../../context/useAuth'

function getGreeting() {
  const hour = new Date().getHours()

  if (hour < 12) return 'Chào buổi sáng'
  if (hour < 18) return 'Chào buổi chiều'
  return 'Chào buổi tối'
}

function getInitials(name) {
  if (!name || name === 'Quản trị viên') return 'QV'

  return name
    .trim()
    .split(/\s+/)
    .slice(-2)
    .map((part) => part[0])
    .join('')
    .toUpperCase()
}

function Header({ title, subtitle }) {
  const [searchTerm, setSearchTerm] = useState('')
  const [isSearchOpen, setIsSearchOpen] = useState(false)
  const [isProfileOpen, setIsProfileOpen] = useState(false)
  const [isLoggingOut, setIsLoggingOut] = useState(false)
  const [logoutError, setLogoutError] = useState('')
  const searchInputRef = useRef(null)
  const searchWrapperRef = useRef(null)
  const profileWrapperRef = useRef(null)
  const location = useLocation()
  const navigate = useNavigate()
  const { user, logout } = useAuth()

  useEffect(() => {
    const handleGlobalKeyDown = (event) => {
      const target = event.target
      const isTyping =
        target instanceof HTMLElement &&
        (target.isContentEditable || ['INPUT', 'TEXTAREA', 'SELECT'].includes(target.tagName))

      if (event.key === '/' && !isTyping && !event.ctrlKey && !event.metaKey && !event.altKey) {
        event.preventDefault()
        searchInputRef.current?.focus()
      }

      if (event.key === 'Escape') {
        setIsSearchOpen(false)
        setIsProfileOpen(false)
      }
    }

    window.addEventListener('keydown', handleGlobalKeyDown)
    return () => window.removeEventListener('keydown', handleGlobalKeyDown)
  }, [])

  useEffect(() => {
    if (!isSearchOpen && !isProfileOpen) return undefined

    const handleOutsidePointerDown = (event) => {
      if (!searchWrapperRef.current?.contains(event.target)) setIsSearchOpen(false)
      if (!profileWrapperRef.current?.contains(event.target)) setIsProfileOpen(false)
    }

    document.addEventListener('mousedown', handleOutsidePointerDown)
    return () => document.removeEventListener('mousedown', handleOutsidePointerDown)
  }, [isSearchOpen, isProfileOpen])

  const filteredNavigation = useMemo(() => {
    const query = searchTerm.trim().toLocaleLowerCase('vi')
    if (!query) return []

    return adminNavigation.filter((item) =>
      item.label.toLocaleLowerCase('vi').includes(query),
    )
  }, [searchTerm])

  const pageTitle =
    title ||
    adminNavigation.find((item) => item.path === location.pathname)?.label ||
    'Tổng quan'
  const adminName = user?.name || 'Quản trị viên'

  const handleLogout = async () => {
    setIsLoggingOut(true)
    setLogoutError('')

    try {
      await logout()
      navigate('/admin/login', { replace: true })
    } catch (error) {
      setLogoutError(getApiError(error))
    } finally {
      setIsLoggingOut(false)
    }
  }

  const openFirstSearchResult = () => {
    if (!filteredNavigation.length) return

    navigate(filteredNavigation[0].path)
    setSearchTerm('')
    setIsSearchOpen(false)
  }

  return (
    <header className="flex min-h-[88px] items-center justify-between gap-6 border-b border-[#E6E1D6] bg-white px-8 py-4">
      <div className="min-w-0">
        <h1 className="truncate font-heading text-2xl font-bold text-[#1F1F1D]">
          {pageTitle}
        </h1>
        <p className="mt-1 truncate text-sm text-[#8A8379]">
          {subtitle || `${getGreeting()}, ${adminName}. Chúc bạn làm việc hiệu quả.`}
        </p>
      </div>

      <div className="flex shrink-0 items-center gap-3 sm:gap-5">
        <div className="relative hidden md:block" ref={searchWrapperRef}>
          <div className="flex items-center gap-2 rounded-xl border border-[#E6E1D6] bg-[#FAF8F5] px-4 py-2.5 focus-within:border-[#C86D51] focus-within:ring-2 focus-within:ring-[#C86D51]/15">
            <Search size={18} aria-hidden="true" className="text-[#8A8379]" />
            <input
              ref={searchInputRef}
              type="search"
              value={searchTerm}
              onChange={(event) => {
                setSearchTerm(event.target.value)
                setIsSearchOpen(true)
              }}
              onFocus={() => setIsSearchOpen(true)}
              onKeyDown={(event) => {
                if (event.key === 'Enter') {
                  event.preventDefault()
                  openFirstSearchResult()
                }
              }}
              placeholder="Tìm trang quản trị..."
              aria-label="Tìm trang quản trị"
              aria-expanded={isSearchOpen}
              aria-controls="admin-search-results"
              className="w-48 bg-transparent text-sm text-[#1F1F1D] outline-none placeholder:text-[#8A8379]"
            />
            <kbd className="rounded border border-[#E6E1D6] bg-white px-1.5 py-0.5 text-[10px] text-[#6E6A63]">
              /
            </kbd>
          </div>

          {isSearchOpen && (
            <div
              id="admin-search-results"
              className="absolute right-0 top-full z-50 mt-2 w-72 rounded-xl border border-[#E6E1D6] bg-white p-2 shadow-lg"
            >
              {searchTerm.trim() ? (
                filteredNavigation.length ? (
                  <ul aria-label="Kết quả tìm kiếm" className="space-y-1">
                    {filteredNavigation.map((item) => (
                      <li key={item.path}>
                        <button
                          type="button"
                          onClick={() => {
                            navigate(item.path)
                            setSearchTerm('')
                            setIsSearchOpen(false)
                          }}
                          className="w-full rounded-lg px-3 py-2 text-left text-sm text-[#1F1F1D] transition hover:bg-[#FAF8F5] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#C86D51]"
                        >
                          {item.label}
                        </button>
                      </li>
                    ))}
                  </ul>
                ) : (
                  <p className="px-3 py-2 text-sm text-[#6E6A63]">
                    Không tìm thấy mục quản trị phù hợp.
                  </p>
                )
              ) : (
                <p className="px-3 py-2 text-sm text-[#6E6A63]">
                  Nhập tên mục cần mở, ví dụ “Phòng trọ”.
                </p>
              )}
            </div>
          )}
        </div>

        <button
          type="button"
          onClick={() => navigate('/admin/appointments')}
          aria-label="Mở lịch hẹn xem phòng"
          title="Lịch hẹn xem phòng"
          className="hidden rounded-xl p-2.5 text-[#6E6A63] transition hover:bg-[#F5F2EB] hover:text-[#1F1F1D] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#C86D51] sm:block"
        >
          <CalendarDays size={21} strokeWidth={1.7} />
        </button>

        <button
          type="button"
          onClick={() => navigate('/admin/notifications')}
          aria-label="Mở trang thông báo"
          title="Thông báo"
          className="rounded-xl p-2.5 text-[#6E6A63] transition hover:bg-[#F5F2EB] hover:text-[#1F1F1D] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#C86D51]"
        >
          <Bell size={21} strokeWidth={1.7} />
        </button>

        <div className="hidden h-10 w-px bg-[#E6E1D6] sm:block" />

        <div className="relative" ref={profileWrapperRef}>
          <button
            type="button"
            onClick={() => setIsProfileOpen((open) => !open)}
            aria-label={`Tài khoản ${adminName}`}
            aria-haspopup="menu"
            aria-expanded={isProfileOpen}
            className="flex items-center gap-3 rounded-xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#C86D51]"
          >
            <span className="flex h-10 w-10 items-center justify-center rounded-full bg-[#EAD9CA] font-heading text-sm font-bold text-[#8D563F]">
              {getInitials(adminName)}
            </span>
            <span className="hidden text-left sm:block">
              <span className="block max-w-36 truncate text-sm font-semibold text-[#1F1F1D]">
                {adminName}
              </span>
              <span className="block text-xs text-[#6E6A63]">Quản trị viên</span>
            </span>
            <ChevronDown
              size={16}
              aria-hidden="true"
              className="hidden text-[#8A8379] sm:block"
            />
          </button>

          {isProfileOpen && (
            <div
              role="menu"
              className="absolute right-0 top-full z-50 mt-2 w-64 rounded-xl border border-[#E6E1D6] bg-white p-3 shadow-lg"
            >
              <p className="truncate px-2 text-sm font-semibold text-[#1F1F1D]">
                {adminName}
              </p>
              {user?.email && (
                <p className="truncate px-2 pt-1 text-xs text-[#6E6A63]">
                  {user.email}
                </p>
              )}
              {logoutError && (
                <p role="status" className="px-2 pt-2 text-xs text-[#A13D32]">
                  Không thể đăng xuất: {logoutError}
                </p>
              )}
              <div className="my-2 border-t border-[#E6E1D6]" />
              <Link
                to="/admin/settings"
                role="menuitem"
                onClick={() => setIsProfileOpen(false)}
                className="block rounded-lg px-2 py-2 text-sm text-[#1F1F1D] transition hover:bg-[#FAF8F5] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#C86D51]"
              >
                Cài đặt tài khoản
              </Link>
              <button
                type="button"
                role="menuitem"
                disabled={isLoggingOut}
                onClick={handleLogout}
                className="flex w-full items-center gap-2 rounded-lg px-2 py-2 text-left text-sm text-[#8F3D2D] transition hover:bg-[#FBF0EC] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#C86D51] disabled:cursor-not-allowed disabled:opacity-60"
              >
                <LogOut size={16} aria-hidden="true" />
                {isLoggingOut ? 'Đang đăng xuất...' : 'Đăng xuất'}
              </button>
            </div>
          )}
        </div>
      </div>
    </header>
  )
}

export default Header
