import { useState } from 'react'
import { Eye, EyeOff, ShieldCheck } from 'lucide-react'
import { Navigate, useLocation, useNavigate } from 'react-router-dom'
import { useAuth } from '../../context/useAuth'
import { getApiError } from '../../lib/api'

function AdminLoginPage() {
  const { user, isLoading, authError, login } = useAuth()
  const location = useLocation()
  const navigate = useNavigate()
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [showPassword, setShowPassword] = useState(false)
  const [isSubmitting, setIsSubmitting] = useState(false)
  const [formError, setFormError] = useState('')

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

  if (user) {
    return <Navigate to="/admin/dashboard" replace />
  }

  const handleSubmit = async (event) => {
    event.preventDefault()
    setIsSubmitting(true)
    setFormError('')

    try {
      await login({ email, password })
      const destination = location.state?.from
      navigate(
        destination
          ? `${destination.pathname}${destination.search || ''}`
          : '/admin/dashboard',
        { replace: true },
      )
    } catch (error) {
      setFormError(getApiError(error))
    } finally {
      setIsSubmitting(false)
    }
  }

  return (
    <main className="min-h-screen bg-[#FAF8F5]">
      <div className="grid min-h-screen lg:grid-cols-2">
        <aside className="hidden flex-col justify-between bg-[#F1E8DE] px-12 py-10 lg:flex xl:px-20">
          <div className="flex items-center gap-3">
            <span className="flex h-11 w-11 items-center justify-center rounded-xl bg-[#C86D51] text-lg font-bold text-white">
              R
            </span>
            <span>
              <span className="block font-heading text-lg font-bold text-[#1F1F1D]">
                RentalRoom
              </span>
              <span className="block text-xs tracking-wide text-[#6E6A63]">
                ADMINISTRATION
              </span>
            </span>
          </div>

          <div className="max-w-xl">
            <div className="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-white text-[#C86D51]">
              <ShieldCheck size={25} strokeWidth={1.7} />
            </div>
            <h1 className="font-heading text-4xl font-bold leading-tight text-[#1F1F1D]">
              Quản trị RentalRoom
              <br />
              trong một nơi.
            </h1>
            <p className="mt-5 max-w-lg text-base leading-7 text-[#6E6A63]">
              Theo dõi người dùng, phòng trọ và hoạt động của nền tảng bằng
              tài khoản quản trị được cấp quyền.
            </p>
          </div>

          <p className="text-xs text-[#6E6A63]">
            Khu vực riêng dành cho đội ngũ quản trị.
          </p>
        </aside>

        <section className="flex items-center justify-center px-6 py-10 sm:px-10">
          <div className="w-full max-w-md">
            <div className="mb-10 flex items-center gap-3 lg:hidden">
              <span className="flex h-11 w-11 items-center justify-center rounded-xl bg-[#C86D51] text-lg font-bold text-white">
                R
              </span>
              <span>
                <span className="block font-heading text-lg font-bold text-[#1F1F1D]">
                  RentalRoom
                </span>
                <span className="block text-xs tracking-wide text-[#6E6A63]">
                  ADMINISTRATION
                </span>
              </span>
            </div>

            <div className="mb-8">
              <p className="mb-2 text-sm font-medium text-[#C86D51]">
                Cổng quản trị viên
              </p>
              <h2 className="font-heading text-3xl font-bold text-[#1F1F1D]">
                Đăng nhập
              </h2>
              <p className="mt-3 text-sm leading-6 text-[#6E6A63]">
                Nhập thông tin tài khoản quản trị đã được cấp để tiếp tục.
              </p>
            </div>

            {(formError || authError) && (
              <div
                role="alert"
                className="mb-5 rounded-lg border border-[#E8C3B9] bg-[#FBF0EC] px-4 py-3 text-sm leading-5 text-[#8F3D2D]"
              >
                {formError || authError}
              </div>
            )}

            <form onSubmit={handleSubmit} className="space-y-5">
              <div>
                <label
                  htmlFor="admin-email"
                  className="text-sm font-medium text-[#1F1F1D]"
                >
                  Email quản trị
                </label>
                <input
                  id="admin-email"
                  type="email"
                  autoComplete="username"
                  required
                  value={email}
                  onChange={(event) => setEmail(event.target.value)}
                  placeholder="admin@example.com"
                  className="form-input mt-2 h-11 focus-visible:ring-2 focus-visible:ring-[#C86D51]/20"
                />
              </div>

              <div>
                <div className="flex items-center justify-between">
                  <label
                    htmlFor="admin-password"
                    className="text-sm font-medium text-[#1F1F1D]"
                  >
                    Mật khẩu
                  </label>
                </div>
                <div className="relative mt-2">
                  <input
                    id="admin-password"
                    type={showPassword ? 'text' : 'password'}
                    autoComplete="current-password"
                    required
                    value={password}
                    onChange={(event) => setPassword(event.target.value)}
                    placeholder="Nhập mật khẩu"
                    className="form-input h-11 pl-10 pr-12 focus-visible:ring-2 focus-visible:ring-[#C86D51]/20"
                  />
                  <button
                    type="button"
                    onClick={() => setShowPassword((visible) => !visible)}
                    aria-label={showPassword ? 'Ẩn mật khẩu' : 'Hiện mật khẩu'}
                    className="absolute right-2 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-md text-[#6E6A63] hover:bg-[#F5F2EB] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#C86D51]"
                  >
                    {showPassword ? <EyeOff size={18} /> : <Eye size={18} />}
                  </button>
                </div>
              </div>

              <button
                type="submit"
                disabled={isSubmitting}
                className="flex h-11 w-full items-center justify-center rounded-lg bg-[#C86D51] px-4 text-sm font-semibold text-white transition hover:bg-[#B65D43] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#C86D51] disabled:cursor-not-allowed disabled:opacity-60"
              >
                {isSubmitting ? 'Đang đăng nhập...' : 'Đăng nhập'}
              </button>
            </form>

            <p className="mt-7 border-t border-[#E6E1D6] pt-5 text-center text-xs leading-5 text-[#6E6A63]">
              Không có đăng ký quản trị công khai. Liên hệ người quản lý để
              được cấp tài khoản.
            </p>
          </div>
        </section>
      </div>
    </main>
  )
}

export default AdminLoginPage
