import { Navigate, Outlet, useLocation } from 'react-router-dom'
import { useAuth } from '../../context/useAuth'

function RequireAdmin() {
  const { user, isLoading } = useAuth()
  const location = useLocation()

  if (isLoading) {
    return (
      <main
        role="status"
        className="flex min-h-screen items-center justify-center bg-[#FAF8F5] px-6 text-sm text-[#6E6A63]"
      >
        Đang kiểm tra phiên quản trị...
      </main>
    )
  }

  if (!user) {
    return (
      <Navigate
        to="/admin/login"
        state={{ from: location }}
        replace
      />
    )
  }

  return <Outlet />
}

export default RequireAdmin
