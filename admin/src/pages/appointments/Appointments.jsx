
import { useMemo, useState } from 'react'
import {
    Search,
    CalendarDays,
    Clock,
    UserRound,
    House,
    MapPin,
    Phone,
    Eye,
    CheckCircle2,
    XCircle,
    Ban,
    Check,
    X,
} from 'lucide-react'

// Dữ liệu lịch hẹn mẫu
const initialAppointments = [
    {
        id: 1,
        roomTitle: 'Phòng trọ mini gần Đại học Quốc gia',
        tenant: 'Nguyễn Văn An',
        tenantPhone: '0901234567',
        landlord: 'Trần Minh Tuấn',
        landlordPhone: '0912345678',
        address: 'Linh Trung, Thủ Đức, TP. Hồ Chí Minh',
        appointmentDate: '2026-11-28',
        appointmentTime: '08:30',
        message: 'Tôi muốn đến xem phòng và tìm hiểu thêm về chi phí điện nước.',
        status: 'pending',
        note: '',
    },
    {
        id: 2,
        roomTitle: 'Phòng trọ đầy đủ nội thất',
        tenant: 'Lê Thị Mai',
        tenantPhone: '0902345678',
        landlord: 'Phạm Quốc Bảo',
        landlordPhone: '0923456789',
        address: 'Dĩ An, Bình Dương',
        appointmentDate: '2026-11-29',
        appointmentTime: '14:00',
        message: 'Tôi muốn xem phòng vào cuối tuần.',
        status: 'confirmed',
        note: 'Chủ trọ đã xác nhận lịch hẹn.',
    },
    {
        id: 3,
        roomTitle: 'Phòng trọ có ban công',
        tenant: 'Trần Hoàng Nam',
        tenantPhone: '0903456789',
        landlord: 'Nguyễn Thanh Hùng',
        landlordPhone: '0934567890',
        address: 'Hiệp Bình Chánh, Thủ Đức',
        appointmentDate: '2026-11-25',
        appointmentTime: '09:00',
        message: 'Tôi muốn xem phòng vào buổi sáng.',
        status: 'completed',
        note: 'Người thuê đã đến xem phòng.',
    },
    {
        id: 4,
        roomTitle: 'Phòng trọ giá rẻ cho sinh viên',
        tenant: 'Phạm Gia Huy',
        tenantPhone: '0904567890',
        landlord: 'Trần Minh Tuấn',
        landlordPhone: '0912345678',
        address: 'Đông Hòa, Dĩ An, Bình Dương',
        appointmentDate: '2026-11-30',
        appointmentTime: '15:30',
        message: 'Tôi muốn đặt lịch xem phòng.',
        status: 'rejected',
        note: 'Phòng đã có người thuê.',
    },
    {
        id: 5,
        roomTitle: 'Phòng trọ có máy lạnh và Wi-Fi',
        tenant: 'Đỗ Ngọc Linh',
        tenantPhone: '0905678901',
        landlord: 'Phạm Quốc Bảo',
        landlordPhone: '0923456789',
        address: 'Linh Chiểu, Thủ Đức, TP. Hồ Chí Minh',
        appointmentDate: '2026-11-27',
        appointmentTime: '10:00',
        message: 'Tôi muốn xem phòng trước khi quyết định thuê.',
        status: 'cancelled',
        note: 'Người thuê đã hủy lịch.',
    },
    {
        id: 6,
        roomTitle: 'Phòng trọ gần khu công nghệ cao',
        tenant: 'Võ Thành Đạt',
        tenantPhone: '0906789012',
        landlord: 'Nguyễn Thanh Hùng',
        landlordPhone: '0934567890',
        address: 'Tăng Nhơn Phú, Thủ Đức',
        appointmentDate: '2026-12-01',
        appointmentTime: '17:00',
        message: 'Tôi có thể xem phòng sau giờ làm không?',
        status: 'pending',
        note: '',
    },
]
// Các trạng thái lịch hẹn và thông tin hiển thị
const statusOptions = [
    { value: 'all', label: 'Tất cả trạng thái' },
    { value: 'pending', label: 'Chờ xác nhận' },
    { value: 'confirmed', label: 'Đã xác nhận' },
    { value: 'rejected', label: 'Đã từ chối' },
    { value: 'cancelled', label: 'Đã hủy' },
    { value: 'completed', label: 'Đã hoàn thành' },
]
// Hàm lấy thông tin trạng thái dựa trên giá trị status
function getStatusInfo(status) {
    const statuses = {
        pending: {
            label: 'Chờ xác nhận',
            className: 'bg-[#FFF3DF] text-[#A66B20]',
        },
        confirmed: {
            label: 'Đã xác nhận',
            className: 'bg-[#E7EFE5] text-[#557253]',
        },
        rejected: {
            label: 'Đã từ chối',
            className: 'bg-[#F8EAE5] text-[#B75C43]',
        },
        cancelled: {
            label: 'Đã hủy',
            className: 'bg-[#F1ECE7] text-[#81776D]',
        },
        completed: {
            label: 'Đã hoàn thành',
            className: 'bg-[#E9EDF0] text-[#52616B]',
        },
    }

    return statuses[status]
}
// Hàm định dạng ngày tháng từ "YYYY-MM-DD" sang "DD/MM/YYYY"
function formatDate(date) {
    if (!date) return 'Chưa có'

    const [year, month, day] = date.split('-')
    return `${day}/${month}/${year}`
}
// Component hiển thị thẻ thống kê
function StatCard({ title, value, icon: Icon, color }) {
    return (
        <div className="rounded-xl border border-[#E6E1D6] bg-white p-5">
            <div className="flex items-center justify-between">
                <div>
                    <p className="text-sm text-[#6E6A63]">{title}</p>
                    <p className="mt-2 text-2xl font-semibold text-[#1F1F1D]">
                        {value}
                    </p>
                </div>

                <div className="rounded-lg p-3" style={{ backgroundColor: color }}>
                    <Icon size={21} className="text-[#1F1F1D]" />
                </div>
            </div>
        </div>
    )
}
// Component hiển thị popup modal
function Modal({ title, onClose, children }) {
    return (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div className="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-xl bg-white shadow-xl">
                <div className="sticky top-0 flex items-center justify-between border-b border-[#E6E1D6] bg-white px-6 py-4">
                    <h2 className="text-lg font-semibold text-[#1F1F1D]">
                        {title}
                    </h2>

                    <button
                        type="button"
                        onClick={onClose}
                        className="rounded-lg p-2 text-[#6E6A63] hover:bg-[#F5F2EB]"
                    >
                        <X size={19} />
                    </button>
                </div>

                <div className="p-6">{children}</div>
            </div>
        </div>
    )
}
// Component hiển thị thông tin chi tiết của một mục
function DetailItem({ icon: Icon, label, value }) {
    return (
        <div className="flex gap-3">
            <div className="mt-0.5 rounded-lg bg-[#F5F2EB] p-2">
                <Icon size={17} className="text-[#8A6657]" />
            </div>

            <div className="min-w-0">
                <p className="text-xs text-[#6E6A63]">{label}</p>
                <p className="mt-1 break-words text-sm font-medium text-[#1F1F1D]">
                    {value || 'Chưa có thông tin'}
                </p>
            </div>
        </div>
    )
}
// Component chính hiển thị trang quản lý lịch hẹn
function AppointmentsPage() {
    const [appointments, setAppointments] = useState(initialAppointments)
    const [searchTerm, setSearchTerm] = useState('')
    const [statusFilter, setStatusFilter] = useState('all')
    const [selectedAppointment, setSelectedAppointment] = useState(null)

    const pendingCount = appointments.filter(
        (item) => item.status === 'pending',
    ).length

    const confirmedCount = appointments.filter(
        (item) => item.status === 'confirmed',
    ).length

    const completedCount = appointments.filter(
        (item) => item.status === 'completed',
    ).length

    const filteredAppointments = useMemo(() => {
        const keyword = searchTerm.trim().toLowerCase()

        return appointments.filter((item) => {
            const matchesSearch =
                item.roomTitle.toLowerCase().includes(keyword) ||
                item.tenant.toLowerCase().includes(keyword) ||
                item.landlord.toLowerCase().includes(keyword) ||
                item.address.toLowerCase().includes(keyword)

            const matchesStatus =
                statusFilter === 'all' || item.status === statusFilter

            return matchesSearch && matchesStatus
        })
    }, [appointments, searchTerm, statusFilter])

    // Hàm cập nhật trạng thái của một lịch hẹn
    function updateStatus(appointment, nextStatus) {
        const statusLabels = {
            confirmed: 'xác nhận',
            rejected: 'từ chối',
            cancelled: 'hủy',
            completed: 'hoàn thành',
        }

        const confirmed = window.confirm(
            `Bạn có chắc chắn muốn ${statusLabels[nextStatus]} lịch hẹn này không?`,
        )

        if (!confirmed) return

        const defaultNotes = {
            confirmed: 'Lịch hẹn đã được xác nhận.',
            rejected: 'Lịch hẹn đã bị từ chối bởi quản trị viên.',
            cancelled: 'Lịch hẹn đã bị hủy bởi quản trị viên.',
            completed: 'Lịch hẹn đã được đánh dấu hoàn thành.',
        }

        setAppointments((current) =>
            current.map((item) =>
                item.id === appointment.id
                    ? {
                        ...item,
                        status: nextStatus,
                        note: defaultNotes[nextStatus],
                    }
                    : item,
            ),
        )

        setSelectedAppointment((current) =>
            current?.id === appointment.id
                ? {
                    ...current,
                    status: nextStatus,
                    note: defaultNotes[nextStatus],
                }
                : current,
        )
    }

    return (
        <div className="space-y-6">
            {/* Tiêu đề */}
            <div>
                <h1 className="text-2xl font-semibold text-[#1F1F1D]">
                    Quản lý lịch hẹn xem phòng
                </h1>
                <p className="mt-1 text-sm text-[#6E6A63]">
                    Theo dõi và xử lý các yêu cầu đặt lịch xem phòng trọ.
                </p>
            </div>

            {/* Thống kê */}
            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <StatCard
                    title="Tổng lịch hẹn"
                    value={appointments.length}
                    icon={CalendarDays}
                    color="#F5E9DF"
                />

                <StatCard
                    title="Chờ xác nhận"
                    value={pendingCount}
                    icon={Clock}
                    color="#FFF3DF"
                />

                <StatCard
                    title="Đã xác nhận"
                    value={confirmedCount}
                    icon={CheckCircle2}
                    color="#E7EFE5"
                />

                <StatCard
                    title="Đã hoàn thành"
                    value={completedCount}
                    icon={Check}
                    color="#E9EDF0"
                />
            </div>

            {/* Tìm kiếm và lọc */}
            <div className="rounded-xl border border-[#E6E1D6] bg-white p-4">
                <div className="flex flex-col gap-3 md:flex-row">
                    <div className="relative flex-1">
                        <Search
                            size={18}
                            className="absolute left-3 top-1/2 -translate-y-1/2 text-[#9A958B]"
                        />

                        <input
                            type="text"
                            value={searchTerm}
                            onChange={(event) => setSearchTerm(event.target.value)}
                            placeholder="Tìm theo phòng, người thuê, chủ trọ hoặc địa chỉ..."
                            className="w-full rounded-lg border border-[#E6E1D6] py-2.5 pl-10 pr-3 text-sm outline-none focus:border-[#C86D51]"
                        />
                    </div>

                    <select
                        value={statusFilter}
                        onChange={(event) => setStatusFilter(event.target.value)}
                        className="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                    >
                        {statusOptions.map((option) => (
                            <option key={option.value} value={option.value}>
                                {option.label}
                            </option>
                        ))}
                    </select>
                </div>
            </div>

            {/* Danh sách lịch hẹn */}
            <div className="overflow-hidden rounded-xl border border-[#E6E1D6] bg-white">
                <div className="border-b border-[#E6E1D6] px-5 py-4">
                    <h2 className="font-semibold text-[#1F1F1D]">
                        Danh sách lịch hẹn
                    </h2>

                    <p className="mt-1 text-sm text-[#6E6A63]">
                        Hiển thị {filteredAppointments.length} / {appointments.length} lịch hẹn
                    </p>
                </div>

                <div className="overflow-x-auto">
                    <table className="w-full min-w-[950px] text-left text-sm">
                        <thead className="bg-[#FAF8F5] text-[#6E6A63]">
                            <tr>
                                <th className="px-5 py-3 font-medium">Phòng trọ</th>
                                <th className="px-5 py-3 font-medium">Người thuê</th>
                                <th className="px-5 py-3 font-medium">Ngày và giờ</th>
                                <th className="px-5 py-3 font-medium">Trạng thái</th>
                                <th className="px-5 py-3 text-right font-medium">Thao tác</th>
                            </tr>
                        </thead>

                        <tbody className="divide-y divide-[#E6E1D6]">
                            {filteredAppointments.map((appointment) => {
                                const status = getStatusInfo(appointment.status)

                                return (
                                    <tr
                                        key={appointment.id}
                                        className="transition hover:bg-[#FAF8F5]"
                                    >
                                        <td className="max-w-xs px-5 py-4">
                                            <p className="font-medium text-[#1F1F1D]">
                                                {appointment.roomTitle}
                                            </p>
                                            <p className="mt-1 text-xs text-[#6E6A63]">
                                                {appointment.address}
                                            </p>
                                        </td>

                                        <td className="px-5 py-4">
                                            <p className="font-medium text-[#1F1F1D]">
                                                {appointment.tenant}
                                            </p>
                                            <p className="mt-1 text-xs text-[#6E6A63]">
                                                {appointment.tenantPhone}
                                            </p>
                                        </td>

                                        <td className="px-5 py-4">
                                            <p className="font-medium text-[#1F1F1D]">
                                                {formatDate(appointment.appointmentDate)}
                                            </p>
                                            <p className="mt-1 text-xs text-[#6E6A63]">
                                                {appointment.appointmentTime}
                                            </p>
                                        </td>

                                        <td className="px-5 py-4">
                                            <span
                                                className={`rounded-full px-3 py-1 text-xs font-medium ${status.className}`}
                                            >
                                                {status.label}
                                            </span>
                                        </td>

                                        <td className="px-5 py-4">
                                            <div className="flex justify-end gap-1">
                                                <button
                                                    type="button"
                                                    title="Xem chi tiết"
                                                    onClick={() => setSelectedAppointment(appointment)}
                                                    className="rounded-lg p-2 text-[#6E6A63] hover:bg-[#F5F2EB]"
                                                >
                                                    <Eye size={17} />
                                                </button>

                                                {appointment.status === 'pending' && (
                                                    <>
                                                        <button
                                                            type="button"
                                                            title="Xác nhận"
                                                            onClick={() => updateStatus(appointment, 'confirmed')}
                                                            className="rounded-lg p-2 text-[#557253] hover:bg-[#E7EFE5]"
                                                        >
                                                            <CheckCircle2 size={17} />
                                                        </button>

                                                        <button
                                                            type="button"
                                                            title="Từ chối"
                                                            onClick={() => updateStatus(appointment, 'rejected')}
                                                            className="rounded-lg p-2 text-[#C86D51] hover:bg-[#F8EAE5]"
                                                        >
                                                            <XCircle size={17} />
                                                        </button>
                                                    </>
                                                )}

                                                {appointment.status === 'confirmed' && (
                                                    <>
                                                        <button
                                                            type="button"
                                                            title="Đánh dấu hoàn thành"
                                                            onClick={() => updateStatus(appointment, 'completed')}
                                                            className="rounded-lg p-2 text-[#557253] hover:bg-[#E7EFE5]"
                                                        >
                                                            <Check size={17} />
                                                        </button>

                                                        <button
                                                            type="button"
                                                            title="Hủy lịch"
                                                            onClick={() => updateStatus(appointment, 'cancelled')}
                                                            className="rounded-lg p-2 text-[#C86D51] hover:bg-[#F8EAE5]"
                                                        >
                                                            <Ban size={17} />
                                                        </button>
                                                    </>
                                                )}
                                            </div>
                                        </td>
                                    </tr>
                                )
                            })}

                            {filteredAppointments.length === 0 && (
                                <tr>
                                    <td
                                        colSpan="5"
                                        className="px-5 py-12 text-center text-[#9A958B]"
                                    >
                                        Không tìm thấy lịch hẹn phù hợp.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>

            {/* Popup chi tiết lịch hẹn */}
            {selectedAppointment && (
                <Modal
                    title="Chi tiết lịch hẹn"
                    onClose={() => setSelectedAppointment(null)}
                >
                    <div className="space-y-5">
                        <div className="flex items-start justify-between gap-3">
                            <div>
                                <p className="text-xs text-[#6E6A63]">Mã lịch hẹn</p>
                                <p className="mt-1 font-semibold text-[#1F1F1D]">
                                    LH-{String(selectedAppointment.id).padStart(4, '0')}
                                </p>
                            </div>

                            <span
                                className={`rounded-full px-3 py-1 text-xs font-medium ${getStatusInfo(selectedAppointment.status).className
                                    }`}
                            >
                                {getStatusInfo(selectedAppointment.status).label}
                            </span>
                        </div>

                        <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <DetailItem
                                icon={House}
                                label="Phòng trọ"
                                value={selectedAppointment.roomTitle}
                            />

                            <DetailItem
                                icon={MapPin}
                                label="Địa chỉ"
                                value={selectedAppointment.address}
                            />

                            <DetailItem
                                icon={UserRound}
                                label="Người thuê"
                                value={selectedAppointment.tenant}
                            />

                            <DetailItem
                                icon={Phone}
                                label="Số điện thoại người thuê"
                                value={selectedAppointment.tenantPhone}
                            />

                            <DetailItem
                                icon={UserRound}
                                label="Chủ trọ"
                                value={selectedAppointment.landlord}
                            />

                            <DetailItem
                                icon={Phone}
                                label="Số điện thoại chủ trọ"
                                value={selectedAppointment.landlordPhone}
                            />

                            <DetailItem
                                icon={CalendarDays}
                                label="Ngày xem phòng"
                                value={formatDate(selectedAppointment.appointmentDate)}
                            />

                            <DetailItem
                                icon={Clock}
                                label="Giờ xem phòng"
                                value={selectedAppointment.appointmentTime}
                            />
                        </div>

                        <div className="rounded-lg bg-[#FAF8F5] p-4">
                            <p className="text-xs text-[#6E6A63]">Lời nhắn của người thuê</p>
                            <p className="mt-2 text-sm text-[#1F1F1D]">
                                {selectedAppointment.message || 'Không có lời nhắn.'}
                            </p>
                        </div>

                        <div>
                            <p className="text-xs text-[#6E6A63]">Ghi chú xử lý</p>
                            <p className="mt-1 text-sm text-[#1F1F1D]">
                                {selectedAppointment.note || 'Chưa có ghi chú.'}
                            </p>
                        </div>

                        <div className="flex flex-wrap justify-end gap-2 border-t border-[#E6E1D6] pt-4">
                            {selectedAppointment.status === 'pending' && (
                                <>
                                    <button
                                        type="button"
                                        onClick={() => updateStatus(selectedAppointment, 'rejected')}
                                        className="rounded-lg border border-[#E6E1D6] px-4 py-2 text-sm text-[#B75C43] hover:bg-[#F8EAE5]"
                                    >
                                        Từ chối
                                    </button>

                                    <button
                                        type="button"
                                        onClick={() => updateStatus(selectedAppointment, 'confirmed')}
                                        className="rounded-lg bg-[#C86D51] px-4 py-2 text-sm font-medium text-white hover:bg-[#B75C43]"
                                    >
                                        Xác nhận lịch
                                    </button>
                                </>
                            )}

                            {selectedAppointment.status === 'confirmed' && (
                                <>
                                    <button
                                        type="button"
                                        onClick={() => updateStatus(selectedAppointment, 'cancelled')}
                                        className="rounded-lg border border-[#E6E1D6] px-4 py-2 text-sm text-[#B75C43] hover:bg-[#F8EAE5]"
                                    >
                                        Hủy lịch
                                    </button>

                                    <button
                                        type="button"
                                        onClick={() => updateStatus(selectedAppointment, 'completed')}
                                        className="rounded-lg bg-[#C86D51] px-4 py-2 text-sm font-medium text-white hover:bg-[#B75C43]"
                                    >
                                        Hoàn thành
                                    </button>
                                </>
                            )}

                            <button
                                type="button"
                                onClick={() => setSelectedAppointment(null)}
                                className="rounded-lg border border-[#E6E1D6] px-4 py-2 text-sm text-[#6E6A63] hover:bg-[#FAF8F5]"
                            >
                                Đóng
                            </button>
                        </div>
                    </div>
                </Modal>
            )}
        </div>
    )
}

export default AppointmentsPage
