
import {
  LayoutDashboard,
  Users,
  House,
  ShieldCheck,
  CalendarDays,
  ClipboardList,
  Wallet,
  Star,
  Bell,
  ChartNoAxesColumn,
  Settings,
  Headset,
  ChevronRight,
} from 'lucide-react'

import { useLocation, useNavigate } from 'react-router-dom'

const menuItems = [
  { label: 'Tổng quan', icon: LayoutDashboard, path: '/admin/dashboard' },
  { label: 'Người dùng', icon: Users, path: '/admin/users' },
  { label: 'Phòng trọ', icon: House, path: '/admin/rooms' },
  { label: 'Kiểm duyệt phòng', icon: ShieldCheck, path: '/admin/room-approvals', badge: 3 },
  { label: 'Tiện ích', icon: ClipboardList, path: '/admin/amenities' },
  { label: 'Lịch hẹn xem phòng', icon: CalendarDays, path: '/admin/appointments' },
  { label: 'Yêu cầu thuê', icon: ClipboardList, path: '/admin/rental-requests' },
  { label: 'Đặt cọc', icon: Wallet, path: '/admin/deposits' },
  { label: 'Đánh giá', icon: Star, path: '/admin/reviews' },
  { label: 'Thông báo', icon: Bell, path: '/admin/notifications' },
  { label: 'Thống kê', icon: ChartNoAxesColumn, path: '/admin/statistics' },
  { label: 'Cài đặt', icon: Settings, path: '/admin/settings' },
]

function Sidebar() {
  const navigate = useNavigate()
  const location = useLocation()

  return (
    <aside className="flex min-h-screen w-64 shrink-0 flex-col border-r border-[#E6E1D6] bg-white px-4 py-6">
      <div className="mb-9 flex items-center gap-3 px-2">
        <div className="flex h-10 w-10 items-center justify-center rounded-xl bg-[#C86D51] text-lg font-bold text-white">
          R
        </div>
        <div>
          <h1 className="font-heading text-lg font-bold text-[#1F1F1D]">
            RentalRoom
          </h1>
          <p className="text-xs text-[#6E6A63]">ADMINISTRATION</p>
        </div>
      </div>

      <p className="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-[#A09A90]">
        Menu chính
      </p>

      <nav className="flex-1 space-y-1">
        {menuItems.map((item) => {
          const Icon = item.icon
          const active = location.pathname === item.path

          return (
            <button
              key={item.path}
              onClick={() => navigate(item.path)}
              className={`flex w-full items-center gap-3 rounded-lg px-3 py-3 text-left text-sm transition ${
                active
                  ? 'bg-[#F7E9E2] font-semibold text-[#C86D51]'
                  : 'text-[#6E6A63] hover:bg-[#FAF8F5] hover:text-[#1F1F1D]'
              }`}
            >
              <Icon size={19} strokeWidth={1.7} />
              <span className="flex-1">{item.label}</span>

              {item.badge && (
                <span className="rounded-full bg-[#C86D51] px-2 py-0.5 text-xs text-white">
                  {item.badge}
                </span>
              )}

              {active && <ChevronRight size={16} />}
            </button>
          )
        })}
      </nav>

      <div className="mt-6 rounded-xl bg-[#FAF8F5] p-4">
        <Headset size={20} className="mb-2 text-[#C86D51]" />
        <p className="text-sm font-semibold text-[#1F1F1D]">
          Cần hỗ trợ?
        </p>
        <p className="mt-1 text-xs text-[#6E6A63]">
          Liên hệ bộ phận kỹ thuật khi cần trợ giúp.
        </p>
      </div>
    </aside>
  )
}

export default Sidebar
