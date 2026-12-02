
import { useEffect, useState } from 'react'
import {
  UserRound,
  LockKeyhole,
  Bell,
  Settings as SettingsIcon,
  Save,
  Eye,
  EyeOff,
  ShieldCheck,
  Info,
} from 'lucide-react'
import ApiErrorBanner from '../../components/ApiErrorBanner'
import { getApiError, getCollection, updateRecord } from '../../lib/api'

const initialProfile = {
  name: 'Quản trị viên',
  email: '',
  phone: '',
  role: 'Quản trị viên hệ thống',
}

const initialNotifications = {
  room: true,
  appointment: true,
  rental: true,
  deposit: false,
}

function SectionTitle({ icon: Icon, title, description }) {
  return (
    <div className="mb-5 flex items-start gap-3">
      <div className="rounded-lg bg-[#F7F1EB] p-2.5 text-[#C86D51]">
        <Icon size={20} />
      </div>
      <div>
        <h2 className="font-semibold text-[#1F1F1D]">{title}</h2>
        <p className="mt-1 text-sm text-[#6E6A63]">{description}</p>
      </div>
    </div>
  )
}

function SettingsPage() {
  const [profile, setProfile] = useState(initialProfile)
  const [notifications, setNotifications] = useState(initialNotifications)
  const [apiError, setApiError] = useState('')

  useEffect(() => {
    getCollection('/admin/settings')
      .then((settings) => {
        setProfile({ ...initialProfile, ...settings.profile })
        setNotifications({ ...initialNotifications, ...settings.notifications })
      })
      .catch((error) => setApiError(getApiError(error)))
  }, [])

  const [password, setPassword] = useState({
    current: '',
    newPassword: '',
    confirm: '',
  })

  const [showCurrent, setShowCurrent] = useState(false)
  const [showNew, setShowNew] = useState(false)
  const [showConfirm, setShowConfirm] = useState(false)

  const handleProfileChange = (event) => {
    const { name, value } = event.target
    setProfile((prev) => ({ ...prev, [name]: value }))
  }

  const saveSettings = async () => {
    try {
      await updateRecord('/admin/settings', {
        profile: {
          name: profile.name,
          email: profile.email,
          phone: profile.phone,
        },
        notifications,
      })
      setApiError('')
      return true
    } catch (error) {
      setApiError(getApiError(error))
      return false
    }
  }

  const handleSaveProfile = async (event) => {
    event.preventDefault()

    if (!profile.name.trim() || !profile.email.trim() || !profile.phone.trim()) {
      alert('Vui lòng nhập đầy đủ thông tin quản trị viên.')
      return
    }

    if (await saveSettings()) {
      window.dispatchEvent(new CustomEvent('admin-profile-updated', {
        detail: { name: profile.name, email: profile.email },
      }))
      alert('Đã lưu thông tin quản trị viên.')
    }
  }

  const handlePasswordChange = (event) => {
    const { name, value } = event.target
    setPassword((prev) => ({ ...prev, [name]: value }))
  }

  const handleChangePassword = (event) => {
    event.preventDefault()

    if (!password.current || !password.newPassword || !password.confirm) {
      alert('Vui lòng nhập đầy đủ thông tin mật khẩu.')
      return
    }

    if (password.newPassword.length < 6) {
      alert('Mật khẩu mới phải có ít nhất 6 ký tự.')
      return
    }

    if (password.newPassword !== password.confirm) {
      alert('Mật khẩu xác nhận không khớp.')
      return
    }

    alert('Giao diện đổi mật khẩu đã có, nhưng API cập nhật mật khẩu chưa được triển khai.')
  }

  const toggleNotification = (key) => {
    setNotifications((prev) => ({
      ...prev,
      [key]: !prev[key],
    }))
  }

  const inputClass =
    'form-input mt-2'

  const passwordFields = [
    {
      label: 'Mật khẩu hiện tại',
      name: 'current',
      visible: showCurrent,
      toggle: () => setShowCurrent((prev) => !prev),
    },
    {
      label: 'Mật khẩu mới',
      name: 'newPassword',
      visible: showNew,
      toggle: () => setShowNew((prev) => !prev),
    },
    {
      label: 'Xác nhận mật khẩu mới',
      name: 'confirm',
      visible: showConfirm,
      toggle: () => setShowConfirm((prev) => !prev),
    },
  ]

  const notificationItems = [
    {
      key: 'room',
      title: 'Thông báo phòng trọ',
      description: 'Khi có phòng trọ mới cần xét duyệt.',
    },
    {
      key: 'appointment',
      title: 'Thông báo lịch hẹn',
      description: 'Khi có yêu cầu đặt lịch xem phòng mới.',
    },
    {
      key: 'rental',
      title: 'Thông báo yêu cầu thuê',
      description: 'Khi có yêu cầu thuê phòng mới.',
    },
    {
      key: 'deposit',
      title: 'Thông báo đặt cọc',
      description: 'Khi có giao dịch đặt cọc cần theo dõi.',
    },
  ]

  return (
    <div className="min-h-screen space-y-6 bg-[#FAF8F5] p-4 md:p-6">
    <ApiErrorBanner error={apiError} />
      {/* Page heading */}
      <div>
        <p className="mb-1 text-sm text-[#8A847B]">
          Hệ thống / Cài đặt
        </p>
        <h1 className="text-2xl font-bold text-[#1F1F1D]">
          Cài đặt hệ thống
        </h1>
        <p className="mt-1 text-sm text-[#6E6A63]">
          Quản lý thông tin tài khoản và tùy chỉnh hoạt động của hệ thống.
        </p>
      </div>

      {/* Profile */}
      <section className="rounded-xl border border-[#E6E1D6] bg-white p-5 md:p-6">
        <SectionTitle
          icon={UserRound}
          title="Thông tin quản trị viên"
          description="Cập nhật thông tin cá nhân của tài khoản quản trị."
        />

        <form onSubmit={handleSaveProfile}>
          <div className="mb-6 flex items-center gap-4 rounded-lg bg-[#FAF8F5] p-4">
            <div className="flex h-16 w-16 items-center justify-center rounded-full bg-[#F1DFD5] text-[#C86D51]">
              <UserRound size={30} />
            </div>
            <div>
              <p className="font-semibold text-[#1F1F1D]">
                {profile.name || 'Chưa có tên'}
              </p>
              <p className="mt-1 text-sm text-[#6E6A63]">
                {profile.role}
              </p>
              <p className="mt-1 text-xs text-[#8A847B]">
                Tài khoản quản trị hệ thống
              </p>
            </div>
          </div>

          <div className="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
              <label className="text-sm font-medium text-[#1F1F1D]">
                Họ và tên
              </label>
              <input
                className={inputClass}
                name="name"
                value={profile.name}
                onChange={handleProfileChange}
                placeholder="Nhập họ và tên"
              />
            </div>

            <div>
              <label className="text-sm font-medium text-[#1F1F1D]">
                Email
              </label>
              <input
                className={inputClass}
                type="email"
                name="email"
                value={profile.email}
                onChange={handleProfileChange}
                placeholder="Nhập email"
              />
            </div>

            <div>
              <label className="text-sm font-medium text-[#1F1F1D]">
                Số điện thoại
              </label>
              <input
                className={inputClass}
                name="phone"
                value={profile.phone}
                onChange={handleProfileChange}
                placeholder="Nhập số điện thoại"
              />
            </div>

            <div>
              <label className="text-sm font-medium text-[#1F1F1D]">
                Vai trò
              </label>
              <input
                className={`${inputClass} bg-[#F7F5F1]`}
                value={profile.role}
                readOnly
              />
            </div>
          </div>

          <div className="mt-6 flex justify-end">
            <button
              type="submit"
              className="inline-flex items-center gap-2 rounded-lg bg-[#C86D51] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#B65D43]"
            >
              <Save size={17} />
              Lưu thông tin
            </button>
          </div>
        </form>
      </section>

      {/* Password */}
      <section className="rounded-xl border border-[#E6E1D6] bg-white p-5 md:p-6">
        <SectionTitle
          icon={LockKeyhole}
          title="Đổi mật khẩu"
          description="Thay đổi mật khẩu đăng nhập của tài khoản quản trị."
        />

        <form onSubmit={handleChangePassword}>
          <div className="grid grid-cols-1 gap-5 md:grid-cols-2">
            {passwordFields.map((field) => (
              <div key={field.name}>
                <label className="text-sm font-medium text-[#1F1F1D]">
                  {field.label}
                </label>
                <div className="relative">
                  <input
                    className={`${inputClass} pr-11`}
                    type={field.visible ? 'text' : 'password'}
                    name={field.name}
                    value={password[field.name]}
                    onChange={handlePasswordChange}
                    placeholder="Nhập mật khẩu"
                  />
                  <button
                    type="button"
                    onClick={field.toggle}
                    className="absolute right-3 top-[21px] text-[#8A847B] hover:text-[#1F1F1D]"
                    aria-label={field.visible ? 'Ẩn mật khẩu' : 'Hiện mật khẩu'}
                  >
                    {field.visible ? <EyeOff size={18} /> : <Eye size={18} />}
                  </button>
                </div>
              </div>
            ))}
          </div>

          <p className="mt-3 text-xs text-[#8A847B]">
            Mật khẩu mới cần có ít nhất 6 ký tự.
          </p>

          <div className="mt-6 flex justify-end">
            <button
              type="submit"
              className="inline-flex items-center gap-2 rounded-lg border border-[#C86D51] px-5 py-2.5 text-sm font-medium text-[#C86D51] transition hover:bg-[#FBF3EF]"
            >
              <LockKeyhole size={17} />
              Cập nhật mật khẩu
            </button>
          </div>
        </form>
      </section>

      {/* Notifications */}
      <section className="rounded-xl border border-[#E6E1D6] bg-white p-5 md:p-6">
        <SectionTitle
          icon={Bell}
          title="Cài đặt thông báo"
          description="Tùy chỉnh các loại thông báo mà quản trị viên muốn nhận."
        />

        <div className="divide-y divide-[#F0ECE5]">
          {notificationItems.map((item) => (
            <div
              key={item.key}
              className="flex items-center justify-between gap-4 py-4 first:pt-0 last:pb-0"
            >
              <div>
                <p className="text-sm font-medium text-[#1F1F1D]">
                  {item.title}
                </p>
                <p className="mt-1 text-xs text-[#8A847B]">
                  {item.description}
                </p>
              </div>

              <button
                type="button"
                role="switch"
                aria-checked={notifications[item.key]}
                onClick={() => toggleNotification(item.key)}
                className={`relative h-6 w-11 shrink-0 rounded-full transition ${
                  notifications[item.key] ? 'bg-[#7A8B7A]' : 'bg-[#D6D1C9]'
                }`}
              >
                <span
                  className={`absolute top-1 h-4 w-4 rounded-full bg-white transition ${
                    notifications[item.key] ? 'left-6' : 'left-1'
                  }`}
                />
              </button>
            </div>
          ))}
        </div>
        <div className="mt-5 flex justify-end">
          <button
            type="button"
            onClick={async () => {
              if (await saveSettings()) alert('Đã lưu cài đặt thông báo.')
            }}
            className="rounded-lg bg-[#C86D51] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#B65D43]"
          >
            Lưu cài đặt thông báo
          </button>
        </div>
      </section>

      {/* System information */}
      <section className="rounded-xl border border-[#E6E1D6] bg-white p-5 md:p-6">
        <SectionTitle
          icon={SettingsIcon}
          title="Thông tin hệ thống"
          description="Thông tin cơ bản về website quản trị."
        />

        <div className="space-y-4">
          <div className="flex items-center justify-between gap-4 border-b border-[#F0ECE5] pb-4">
            <span className="text-sm text-[#6E6A63]">Tên hệ thống</span>
            <span className="text-right text-sm font-medium text-[#1F1F1D]">
              KhangAn RentalRoom
            </span>
          </div>

          <div className="flex items-center justify-between gap-4 border-b border-[#F0ECE5] pb-4">
            <span className="text-sm text-[#6E6A63]">Phiên bản</span>
            <span className="text-sm font-medium text-[#1F1F1D]">
              1.0.0
            </span>
          </div>

          <div className="flex items-center justify-between gap-4">
            <span className="text-sm text-[#6E6A63]">Nền tảng quản trị</span>
            <span className="text-sm font-medium text-[#1F1F1D]">
              React + Tailwind CSS
            </span>
          </div>
        </div>

        <div className="mt-5 flex gap-3 rounded-lg bg-[#F7F5F1] p-4">
          <Info size={19} className="mt-0.5 shrink-0 text-[#8A847B]" />
          <p className="text-xs leading-5 text-[#6E6A63]">
            Thông tin hồ sơ và tùy chọn thông báo được lưu qua API Laravel.
            API đổi mật khẩu quản trị chưa được triển khai.
          </p>
        </div>
      </section>

      {/* Security note */}
      <div className="flex items-start gap-3 rounded-xl border border-[#E6E1D6] bg-[#F7F5F1] p-4">
        <ShieldCheck size={20} className="mt-0.5 shrink-0 text-[#7A8B7A]" />
        <div>
          <p className="text-sm font-medium text-[#1F1F1D]">
            Lưu ý bảo mật
          </p>
          <p className="mt-1 text-xs leading-5 text-[#6E6A63]">
            Đăng nhập quản trị được xác thực bằng phiên bảo mật ở Laravel.
            Mật khẩu không được lưu trực tiếp trên trình duyệt.
          </p>
        </div>
      </div>
    </div>
  )
}

export default SettingsPage
