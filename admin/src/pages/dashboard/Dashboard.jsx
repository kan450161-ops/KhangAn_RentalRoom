
import { useEffect, useState } from 'react'
import {
  Users,
  House,
  CalendarDays,
  ClipboardList,
  TrendingUp,
  Activity,
} from 'lucide-react'

import AdminLayout from '../../components/layout/AdminLayout'
import StatCard from '../../components/dashboard/StatCard'
import RecentUsers from '../../components/dashboard/RecentUsers'
import RecentRooms from '../../components/dashboard/RecentRooms'
import ApiErrorBanner from '../../components/ApiErrorBanner'
import { getApiError, getCollection } from '../../lib/api'

function Dashboard() {
  const [dashboard, setDashboard] = useState(null)
  const [apiError, setApiError] = useState('')

  useEffect(() => {
    getCollection('/admin/dashboard')
      .then(setDashboard)
      .catch((error) => setApiError(getApiError(error)))
  }, [])

  const counts = dashboard?.counts || {}

  return (
    <AdminLayout
      title="Tổng quan"
    >
      <div className="space-y-7">
        <ApiErrorBanner error={apiError} />

        {/* Welcome */}
        <section>
          <h2 className="font-heading text-2xl font-bold text-[#1F1F1D]">
            Tổng quan hoạt động
          </h2>
          <p className="mt-1 text-sm text-[#8A8379]">
            Theo dõi tình hình hoạt động của nền tảng.
          </p>
        </section>

        {/* Statistics */}
        <section className="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
          <StatCard
            title="Tổng người dùng"
            value={counts.users ?? 0}
            change={null}
            icon={Users}
            color="terracotta"
          />

          <StatCard
            title="Tổng phòng trọ"
            value={counts.rooms ?? 0}
            change={null}
            icon={House}
            color="sage"
          />

          <StatCard
            title="Lịch hẹn mới"
            value={counts.new_appointments ?? 0}
            change={null}
            icon={CalendarDays}
            color="amber"
          />

          <StatCard
            title="Yêu cầu thuê"
            value={counts.new_rental_requests ?? 0}
            change={null}
            icon={ClipboardList}
            color="charcoal"
          />
        </section>

        {/* Activity placeholder */}
        <section className="grid grid-cols-1 gap-5 xl:grid-cols-3">
          <div className="rounded-2xl border border-[#E6E1D6] bg-white p-6 xl:col-span-2">
            <div className="flex items-center justify-between">
              <div>
                <h3 className="font-heading font-semibold text-[#1F1F1D]">
                  Hoạt động nền tảng
                </h3>
                <p className="mt-1 text-xs text-[#8A8379]">
                  Tổng quan đăng ký và tin đăng
                </p>
              </div>

              <TrendingUp className="text-[#C86D51]" size={22} />
            </div>

            <div className="mt-8 flex h-40 items-center justify-center rounded-xl bg-[#FAF8F5]">
              <div className="text-center">
                <Activity className="mx-auto mb-2 text-[#C86D51]" size={30} />
                <p className="text-sm text-[#6E6A63]">Dữ liệu hoạt động hiện tại</p>
                <p className="mt-1 text-xs text-[#A49D93]">
                  {counts.users ?? 0} người dùng · {counts.rooms ?? 0} phòng trọ
                </p>
              </div>
            </div>
          </div>

          <div className="rounded-2xl border border-[#E6E1D6] bg-white p-6">
            <h3 className="font-heading font-semibold text-[#1F1F1D]">
              Trạng thái tin đăng
            </h3>

            <div className="mt-6 space-y-5">
              {[
                { label: 'Đã duyệt', value: counts.approved_approvals ?? 0, percent: counts.rooms ? `${Math.round((counts.approved_approvals / counts.rooms) * 100)}%` : '0%', color: '#7A8B7A' },
                { label: 'Chờ duyệt', value: counts.pending_approvals ?? 0, percent: counts.rooms ? `${Math.round((counts.pending_approvals / counts.rooms) * 100)}%` : '0%', color: '#C69A54' },
                { label: 'Bị từ chối', value: counts.rejected_approvals ?? 0, percent: counts.rooms ? `${Math.round((counts.rejected_approvals / counts.rooms) * 100)}%` : '0%', color: '#C86D51' },
              ].map((item) => (
                <div key={item.label}>
                  <div className="mb-2 flex justify-between text-sm">
                    <span className="text-[#6E6A63]">{item.label}</span>
                    <span className="font-semibold text-[#1F1F1D]">
                      {item.value}
                    </span>
                  </div>

                  <div className="h-2 overflow-hidden rounded-full bg-[#F0ECE5]">
                    <div
                      className="h-full rounded-full"
                      style={{
                        width: item.percent,
                        backgroundColor: item.color,
                      }}
                    />
                  </div>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* Recent data */}
        <section className="grid grid-cols-1 gap-5 xl:grid-cols-2">
          <RecentRooms rooms={dashboard?.recent_rooms || []} />
          <RecentUsers users={dashboard?.recent_users || []} />
        </section>

      </div>
    </AdminLayout>
  )
}

export default Dashboard
