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
} from 'lucide-react'

export const adminNavigation = [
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
