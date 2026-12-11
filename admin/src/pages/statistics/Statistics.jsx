
import { useEffect, useMemo, useState } from 'react'
import {
    Users,
    House,
    CalendarDays,
    FileText,
    Wallet,
    TrendingUp,
    //   UserRound,
    Building2,
    Clock3,
    CheckCircle2,
    //   XCircle,
    //   ArrowUpRight,
    //   Star,
    //   ChartNoAxesCombined,
} from 'lucide-react'
import ApiErrorBanner from '../../components/ApiErrorBanner'
import { getApiError, getCollection } from '../../lib/api'
function formatCurrency(value) {
    return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND',
        maximumFractionDigits: 0,
    }).format(value)
}

function StatCard({ title, value, description, icon: Icon, color }) {
    return (
        <div className="rounded-xl border border-[#E6E1D6] bg-white p-5">
            <div className="flex items-start justify-between gap-3">
                <div>
                    <p className="text-sm text-[#6E6A63]">{title}</p>

                    <h3 className="mt-2 text-2xl font-semibold text-[#1F1F1D]">
                        {value}
                    </h3>

                    <p className="mt-1 text-xs text-[#8A857C]">
                        {description}
                    </p>
                </div>

                <div className={`rounded-xl p-3 ${color}`}>
                    <Icon size={22} />
                </div>
            </div>
        </div>
    )
}

function SectionCard({ title, description, children }) {
    return (
        <section className="rounded-xl border border-[#E6E1D6] bg-white p-5">
            <div className="mb-5">
                <h2 className="font-semibold text-[#1F1F1D]">{title}</h2>

                {description && (
                    <p className="mt-1 text-xs text-[#8A857C]">{description}</p>
                )}
            </div>

            {children}
        </section>
    )
}

function HorizontalStats({ items }) {
    const total = items.reduce((sum, item) => sum + item.value, 0)

    return (
        <div className="space-y-4">
            <div className="flex h-3 overflow-hidden rounded-full bg-[#F1EEE8]">
                {items.map((item) => (
                    <div
                        key={item.label}
                        title={`${item.label}: ${item.value}`}
                        style={{
                            width: `${total > 0 ? (item.value / total) * 100 : 0}%`,
                            backgroundColor: item.color,
                        }}
                    />
                ))}
            </div>

            <div className="space-y-3">
                {items.map((item) => (
                    <div
                        key={item.label}
                        className="flex items-center justify-between gap-3"
                    >
                        <div className="flex items-center gap-2">
                            <span
                                className="h-2.5 w-2.5 rounded-full"
                                style={{ backgroundColor: item.color }}
                            />

                            <span className="text-sm text-[#6E6A63]">
                                {item.label}
                            </span>
                        </div>

                        <span className="text-sm font-semibold text-[#1F1F1D]">
                            {item.value}
                        </span>
                    </div>
                ))}
            </div>
        </div>
    )
}

function MonthlyChart({ data }) {
    const maxAmount = Math.max(...data.map((item) => item.amount), 1)

    return (
        <div>
            <div className="flex h-64 items-end gap-2 border-b border-[#E6E1D6] pb-2 sm:gap-3">
                {data.map((item) => {
                    const height = (item.amount / maxAmount) * 100

                    return (
                        <div
                            key={item.month}
                            className="group flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-2"
                        >
                            <div className="relative flex h-full w-full items-end justify-center">
                                <div
                                    title={`${item.month}: ${formatCurrency(item.amount)}`}
                                    style={{ height: `${height}%` }}
                                    className="w-full max-w-10 rounded-t-md bg-[#C86D51] transition-colors group-hover:bg-[#A9553D]"
                                />
                            </div>

                            <span className="text-[10px] text-[#8A857C] sm:text-xs">
                                {item.month.replace('Tháng ', 'T')}
                            </span>
                        </div>
                    )
                })}
            </div>

            <div className="mt-4 flex items-center justify-between gap-3">
                <div>
                    <p className="text-xs text-[#8A857C]">
                        Tổng tiền đặt cọc trong kỳ
                    </p>

                    <p className="mt-1 text-lg font-semibold text-[#C86D51]">
                        {formatCurrency(
                            data.reduce((sum, item) => sum + item.amount, 0),
                        )}
                    </p>
                </div>

                <div className="flex items-center gap-2 text-xs text-[#6E6A63]">
                    <span className="h-2.5 w-2.5 rounded-sm bg-[#C86D51]" />
                    Tiền cọc theo tháng
                </div>
            </div>
        </div>
    )
}

function StatisticsPage() {
    const [period, setPeriod] = useState('12')
    const [statistics, setStatistics] = useState(null)
    const [apiError, setApiError] = useState('')

    useEffect(() => {
        getCollection('/admin/statistics')
            .then(setStatistics)
            .catch((error) => setApiError(getApiError(error)))
    }, [])

    const counts = statistics?.counts || {}
    const userStats = statistics?.user_stats || []
    const roomStats = statistics?.room_stats || []
    const appointmentStats = statistics?.appointment_stats || []
    const rentalStats = statistics?.rental_stats || []

    const chartData = useMemo(() => {
        const count = Number(period)
        return (statistics?.monthly_deposits || []).slice(-count)
    }, [period, statistics])

    const totalDepositAmount = useMemo(
        () => chartData.reduce((sum, item) => sum + item.amount, 0),
        [chartData],
    )

    return (
        <div className="space-y-6">
            <ApiErrorBanner error={apiError} />
            {/* Tiêu đề */}
            <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 className="text-2xl font-semibold text-[#1F1F1D]">
                        Thống kê và báo cáo
                    </h1>

                    <p className="mt-1 text-sm text-[#6E6A63]">
                        Theo dõi tình hình hoạt động của nền tảng đặt phòng trọ.
                    </p>
                </div>

                <div className="flex items-center gap-2">
                    <CalendarDays size={18} className="text-[#6E6A63]" />

                    <select
                        value={period}
                        onChange={(e) => setPeriod(e.target.value)}
                        className="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                    >
                        <option value="6">6 tháng gần nhất</option>
                        <option value="12">12 tháng</option>
                    </select>
                </div>
            </div>

            {/* Các thẻ tổng quan */}
            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <StatCard
                    title="Tổng người dùng"
                    value={counts.users ?? 0}
                    description="Dữ liệu tài khoản hiện có"
                    icon={Users}
                    color="bg-[#F5F2EB] text-[#8A735B]"
                />

                <StatCard
                    title="Tổng phòng trọ"
                    value={counts.rooms ?? 0}
                    description="Phòng trọ trên hệ thống"
                    icon={House}
                    color="bg-green-50 text-green-700"
                />

                <StatCard
                    title="Lịch xem phòng"
                    value={counts.appointments ?? 0}
                    description="Tổng lịch xem đã ghi nhận"
                    icon={CalendarDays}
                    color="bg-amber-50 text-amber-700"
                />

                <StatCard
                    title="Yêu cầu thuê"
                    value={counts.rental_requests ?? 0}
                    description="Tổng yêu cầu thuê đã ghi nhận"
                    icon={FileText}
                    color="bg-[#FAF0EC] text-[#C86D51]"
                />
            </div>

            {/* Tổng quan đặt cọc */}
            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <StatCard
                    title="Khoản đặt cọc đã xác nhận"
                    value={counts.confirmed_deposits ?? 0}
                    description="Các khoản cọc được ghi nhận thành công"
                    icon={CheckCircle2}
                    color="bg-green-50 text-green-700"
                />

                <StatCard
                    title="Tổng tiền đặt cọc"
                    value={formatCurrency(totalDepositAmount)}
                    description={`Tổng tiền đã xác nhận trong ${period} tháng được chọn`}
                    icon={Wallet}
                    color="bg-[#FAF0EC] text-[#C86D51]"
                />
            </div>

            {/* Biểu đồ đặt cọc */}
            <SectionCard
                title="Thống kê tiền đặt cọc"
                description="Biểu đồ minh họa tổng số tiền đặt cọc đã xác nhận theo tháng."
            >
                <MonthlyChart data={chartData} />
            </SectionCard>

            {/* Thống kê người dùng và phòng trọ */}
            <div className="grid grid-cols-1 gap-5 xl:grid-cols-2">
                <SectionCard
                    title="Thống kê người dùng"
                    description="Phân loại tài khoản theo vai trò."
                >
                    <HorizontalStats items={userStats} />
                </SectionCard>

                <SectionCard
                    title="Thống kê phòng trọ"
                    description="Phân loại theo trạng thái phòng."
                >
                    <HorizontalStats items={roomStats} />
                </SectionCard>
            </div>

            {/* Thống kê hoạt động */}
            <div className="grid grid-cols-1 gap-5 xl:grid-cols-2">
                <SectionCard
                    title="Thống kê lịch xem phòng"
                    description="Số lượng lịch xem theo trạng thái."
                >
                    <HorizontalStats items={appointmentStats} />
                </SectionCard>

                <SectionCard
                    title="Thống kê yêu cầu thuê"
                    description="Số lượng yêu cầu thuê theo trạng thái."
                >
                    <HorizontalStats items={rentalStats} />
                </SectionCard>
            </div>

            {/* Tổng kết */}
            <SectionCard
                title="Tổng kết hoạt động"
                description="Một số chỉ số tổng hợp từ dữ liệu hệ thống."
            >
                <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div className="rounded-lg bg-[#FAF8F5] p-4">
                        <div className="flex items-center gap-2 text-[#6E6A63]">
                            <Building2 size={18} />
                            <span className="text-sm">Phòng đang trống</span>
                        </div>

                        <p className="mt-2 text-xl font-semibold text-[#1F1F1D]">
                            {roomStats.find((item) => item.label === 'Đang trống')?.value ?? 0} phòng
                        </p>
                    </div>

                    <div className="rounded-lg bg-[#FAF8F5] p-4">
                        <div className="flex items-center gap-2 text-[#6E6A63]">
                            <Clock3 size={18} />
                            <span className="text-sm">Lịch xem chờ xử lý</span>
                        </div>

                        <p className="mt-2 text-xl font-semibold text-[#1F1F1D]">
                            {appointmentStats.find((item) => item.label === 'Chờ xác nhận')?.value ?? 0} lịch
                        </p>
                    </div>

                    <div className="rounded-lg bg-[#FAF8F5] p-4">
                        <div className="flex items-center gap-2 text-[#6E6A63]">
                            <TrendingUp size={18} />
                            <span className="text-sm">Yêu cầu thuê đã chấp nhận</span>
                        </div>

                        <p className="mt-2 text-xl font-semibold text-[#1F1F1D]">
                            {rentalStats.find((item) => item.label === 'Đã chấp nhận')?.value ?? 0} yêu cầu
                        </p>
                    </div>
                </div>
            </SectionCard>
        </div>
    )
}

export default StatisticsPage
