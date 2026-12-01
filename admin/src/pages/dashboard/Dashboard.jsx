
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

function Dashboard() {
  return (
    <AdminLayout
      title="Tổng quan"
      subtitle="Chào mừng bạn quay trở lại với KhangAn RentalRoom."
    >
      <div className="space-y-7">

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
            value="1.250"
            change="12"
            icon={Users}
            color="terracotta"
          />

          <StatCard
            title="Tổng phòng trọ"
            value="320"
            change="8"
            icon={House}
            color="sage"
          />

          <StatCard
            title="Lịch hẹn mới"
            value="48"
            change="15"
            icon={CalendarDays}
            color="amber"
          />

          <StatCard
            title="Yêu cầu thuê"
            value="26"
            change="5"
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
                <p className="text-sm text-[#6E6A63]">
                  Khu vực biểu đồ hoạt động
                </p>
                <p className="mt-1 text-xs text-[#A49D93]">
                  Sẽ tích hợp dữ liệu thống kê ở bước tiếp theo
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
                { label: 'Đã duyệt', value: '220', percent: '69%', color: '#7A8B7A' },
                { label: 'Chờ duyệt', value: '65', percent: '20%', color: '#C69A54' },
                { label: 'Bị từ chối', value: '35', percent: '11%', color: '#C86D51' },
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
          <RecentRooms />
          <RecentUsers />
        </section>

      </div>
    </AdminLayout>
  )
}

export default Dashboard
