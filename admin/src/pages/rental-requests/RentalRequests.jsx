
import { useMemo, useState } from 'react'
import {
    Search,
    FileText,
    Clock,
    CheckCircle2,
    XCircle,
    UserRound,
    House,
    MapPin,
    Phone,
    CalendarDays,
    Eye,
    Check,
    Ban,
    X,
} from 'lucide-react'

// Dữ liệu yêu cầu thuê phòng mẫu
const initialRentalRequests = [
    {
        id: 1,
        roomTitle: 'Phòng trọ mini gần Đại học Quốc gia',
        tenant: 'Nguyễn Văn An',
        tenantPhone: '0901234567',
        landlord: 'Trần Minh Tuấn',
        landlordPhone: '0912345678',
        address: 'Linh Trung, Thủ Đức, TP. Hồ Chí Minh',
        appointmentId: 'LH-0001',
        desiredMoveInDate: '2026-12-05',
        submittedDate: '2026-11-26',
        message: 'Tôi muốn thuê phòng lâu dài, dự kiến ở từ đầu tháng 12.',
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
        appointmentId: 'LH-0002',
        desiredMoveInDate: '2026-12-01',
        submittedDate: '2026-11-24',
        message: 'Tôi đã xem phòng và muốn tiến hành thuê.',
        status: 'accepted',
        note: 'Chủ trọ đã đồng ý yêu cầu thuê.',
    },
    {
        id: 3,
        roomTitle: 'Phòng trọ có ban công',
        tenant: 'Trần Hoàng Nam',
        tenantPhone: '0903456789',
        landlord: 'Nguyễn Thanh Hùng',
        landlordPhone: '0934567890',
        address: 'Hiệp Bình Chánh, Thủ Đức',
        appointmentId: 'LH-0003',
        desiredMoveInDate: '2026-12-10',
        submittedDate: '2026-11-22',
        message: 'Tôi muốn thuê phòng cho hai người ở.',
        status: 'completed',
        note: 'Quá trình thuê đã hoàn tất.',
    },
    {
        id: 4,
        roomTitle: 'Phòng trọ giá rẻ cho sinh viên',
        tenant: 'Phạm Gia Huy',
        tenantPhone: '0904567890',
        landlord: 'Trần Minh Tuấn',
        landlordPhone: '0912345678',
        address: 'Đông Hòa, Dĩ An, Bình Dương',
        appointmentId: 'LH-0004',
        desiredMoveInDate: '2026-12-03',
        submittedDate: '2026-11-23',
        message: 'Tôi muốn thuê phòng gần trường học.',
        status: 'rejected',
        note: 'Phòng không còn phù hợp với nhu cầu thuê.',
    },
    {
        id: 5,
        roomTitle: 'Phòng trọ có máy lạnh và Wi-Fi',
        tenant: 'Đỗ Ngọc Linh',
        tenantPhone: '0905678901',
        landlord: 'Phạm Quốc Bảo',
        landlordPhone: '0923456789',
        address: 'Linh Chiểu, Thủ Đức, TP. Hồ Chí Minh',
        appointmentId: 'LH-0005',
        desiredMoveInDate: '2026-12-15',
        submittedDate: '2026-11-25',
        message: 'Tôi muốn thuê phòng từ giữa tháng 12.',
        status: 'cancelled',
        note: 'Người thuê đã hủy yêu cầu.',
    },
    {
        id: 6,
        roomTitle: 'Phòng trọ gần khu công nghệ cao',
        tenant: 'Võ Thành Đạt',
        tenantPhone: '0906789012',
        landlord: 'Nguyễn Thanh Hùng',
        landlordPhone: '0934567890',
        address: 'Tăng Nhơn Phú, Thủ Đức',
        appointmentId: 'LH-0006',
        desiredMoveInDate: '2026-12-08',
        submittedDate: '2026-11-27',
        message: 'Tôi muốn thuê phòng và có thể chuyển vào đầu tháng.',
        status: 'pending',
        note: '',
    },
]

const statusOptions = [
    { value: 'all', label: 'Tất cả trạng thái' },
    { value: 'pending', label: 'Chờ xử lý' },
    { value: 'accepted', label: 'Đã chấp nhận' },
    { value: 'rejected', label: 'Đã từ chối' },
    { value: 'cancelled', label: 'Đã hủy' },
    { value: 'completed', label: 'Đã hoàn thành' },
]

function getStatusInfo(status) {
    const statuses = {
        pending: {
            label: 'Chờ xử lý',
            className: 'bg-[#FFF3DF] text-[#A66B20]',
        },
        accepted: {
            label: 'Đã chấp nhận',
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

function formatDate(date) {
    if (!date) return 'Chưa có'

    const [year, month, day] = date.split('-')
    return `${day}/${month}/${year}`
}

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

function RentalRequestsPage() {
    const [requests, setRequests] = useState(initialRentalRequests)
    const [searchTerm, setSearchTerm] = useState('')
    const [statusFilter, setStatusFilter] = useState('all')
    const [selectedRequest, setSelectedRequest] = useState(null)

    const pendingCount = requests.filter(
        (item) => item.status === 'pending',
    ).length

    const acceptedCount = requests.filter(
        (item) => item.status === 'accepted',
    ).length

    const completedCount = requests.filter(
        (item) => item.status === 'completed',
    ).length

    const filteredRequests = useMemo(() => {
        const keyword = searchTerm.trim().toLowerCase()

        return requests.filter((item) => {
            const matchesSearch =
                item.roomTitle.toLowerCase().includes(keyword) ||
                item.tenant.toLowerCase().includes(keyword) ||
                item.landlord.toLowerCase().includes(keyword) ||
                item.address.toLowerCase().includes(keyword)

            const matchesStatus =
                statusFilter === 'all' || item.status === statusFilter

            return matchesSearch && matchesStatus
        })
    }, [requests, searchTerm, statusFilter])

    function updateStatus(request, nextStatus) {
        const statusLabels = {
            accepted: 'chấp nhận',
            rejected: 'từ chối',
            cancelled: 'hủy',
            completed: 'hoàn thành',
        }

        const confirmed = window.confirm(
            `Bạn có chắc chắn muốn ${statusLabels[nextStatus]} yêu cầu thuê này không?`,
        )

        if (!confirmed) return

        const defaultNotes = {
            accepted: 'Yêu cầu thuê đã được chấp nhận. Chờ xử lý đặt cọc.',
            rejected: 'Yêu cầu thuê đã bị từ chối.',
            cancelled: 'Yêu cầu thuê đã bị hủy.',
            completed: 'Quá trình thuê phòng đã hoàn thành.',
        }

        setRequests((current) =>
            current.map((item) =>
                item.id === request.id
                    ? {
                        ...item,
                        status: nextStatus,
                        note: defaultNotes[nextStatus],
                    }
                    : item,
            ),
        )

        setSelectedRequest((current) =>
            current?.id === request.id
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
                    Quản lý yêu cầu thuê phòng
                </h1>
                <p className="mt-1 text-sm text-[#6E6A63]">
                    Theo dõi và quản lý các yêu cầu thuê phòng từ người thuê.
                </p>
            </div>

            {/* Thống kê */}
            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <StatCard
                    title="Tổng yêu cầu"
                    value={requests.length}
                    icon={FileText}
                    color="#F5E9DF"
                />

                <StatCard
                    title="Chờ xử lý"
                    value={pendingCount}
                    icon={Clock}
                    color="#FFF3DF"
                />

                <StatCard
                    title="Đã chấp nhận"
                    value={acceptedCount}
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

            {/* Danh sách yêu cầu thuê */}
            <div className="overflow-hidden rounded-xl border border-[#E6E1D6] bg-white">
                <div className="border-b border-[#E6E1D6] px-5 py-4">
                    <h2 className="font-semibold text-[#1F1F1D]">
                        Danh sách yêu cầu thuê
                    </h2>

                    <p className="mt-1 text-sm text-[#6E6A63]">
                        Hiển thị {filteredRequests.length} / {requests.length} yêu cầu
                    </p>
                </div>

                <div className="overflow-x-auto">
                    <table className="w-full min-w-[950px] text-left text-sm">
                        <thead className="bg-[#FAF8F5] text-[#6E6A63]">
                            <tr>
                                <th className="px-5 py-3 font-medium">Phòng trọ</th>
                                <th className="px-5 py-3 font-medium">Người thuê</th>
                                <th className="px-5 py-3 font-medium">Ngày chuyển vào</th>
                                <th className="px-5 py-3 font-medium">Trạng thái</th>
                                <th className="px-5 py-3 text-right font-medium">Thao tác</th>
                            </tr>
                        </thead>

                        <tbody className="divide-y divide-[#E6E1D6]">
                            {filteredRequests.map((request) => {
                                const status = getStatusInfo(request.status)

                                return (
                                    <tr
                                        key={request.id}
                                        className="transition hover:bg-[#FAF8F5]"
                                    >
                                        <td className="max-w-xs px-5 py-4">
                                            <p className="font-medium text-[#1F1F1D]">
                                                {request.roomTitle}
                                            </p>
                                            <p className="mt-1 text-xs text-[#6E6A63]">
                                                {request.address}
                                            </p>
                                        </td>

                                        <td className="px-5 py-4">
                                            <p className="font-medium text-[#1F1F1D]">
                                                {request.tenant}
                                            </p>
                                            <p className="mt-1 text-xs text-[#6E6A63]">
                                                {request.tenantPhone}
                                            </p>
                                        </td>

                                        <td className="px-5 py-4">
                                            <p className="font-medium text-[#1F1F1D]">
                                                {formatDate(request.desiredMoveInDate)}
                                            </p>
                                            <p className="mt-1 text-xs text-[#6E6A63]">
                                                Gửi ngày {formatDate(request.submittedDate)}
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
                                                    onClick={() => setSelectedRequest(request)}
                                                    className="rounded-lg p-2 text-[#6E6A63] hover:bg-[#F5F2EB]"
                                                >
                                                    <Eye size={17} />
                                                </button>

                                                {request.status === 'pending' && (
                                                    <>
                                                        <button
                                                            type="button"
                                                            title="Chấp nhận"
                                                            onClick={() => updateStatus(request, 'accepted')}
                                                            className="rounded-lg p-2 text-[#557253] hover:bg-[#E7EFE5]"
                                                        >
                                                            <CheckCircle2 size={17} />
                                                        </button>

                                                        <button
                                                            type="button"
                                                            title="Từ chối"
                                                            onClick={() => updateStatus(request, 'rejected')}
                                                            className="rounded-lg p-2 text-[#C86D51] hover:bg-[#F8EAE5]"
                                                        >
                                                            <XCircle size={17} />
                                                        </button>
                                                    </>
                                                )}

                                                {request.status === 'accepted' && (
                                                    <>
                                                        <button
                                                            type="button"
                                                            title="Đánh dấu hoàn thành"
                                                            onClick={() => updateStatus(request, 'completed')}
                                                            className="rounded-lg p-2 text-[#557253] hover:bg-[#E7EFE5]"
                                                        >
                                                            <Check size={17} />
                                                        </button>

                                                        <button
                                                            type="button"
                                                            title="Hủy yêu cầu"
                                                            onClick={() => updateStatus(request, 'cancelled')}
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

                            {filteredRequests.length === 0 && (
                                <tr>
                                    <td
                                        colSpan="5"
                                        className="px-5 py-12 text-center text-[#9A958B]"
                                    >
                                        Không tìm thấy yêu cầu thuê phù hợp.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>

            {/* Popup chi tiết */}
            {selectedRequest && (
                <Modal
                    title="Chi tiết yêu cầu thuê"
                    onClose={() => setSelectedRequest(null)}
                >
                    <div className="space-y-5">
                        <div className="flex items-start justify-between gap-3">
                            <div>
                                <p className="text-xs text-[#6E6A63]">Mã yêu cầu thuê</p>
                                <p className="mt-1 font-semibold text-[#1F1F1D]">
                                    YT-{String(selectedRequest.id).padStart(4, '0')}
                                </p>
                            </div>

                            <span
                                className={`rounded-full px-3 py-1 text-xs font-medium ${getStatusInfo(selectedRequest.status).className
                                    }`}
                            >
                                {getStatusInfo(selectedRequest.status).label}
                            </span>
                        </div>

                        <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <DetailItem
                                icon={House}
                                label="Phòng trọ"
                                value={selectedRequest.roomTitle}
                            />

                            <DetailItem
                                icon={MapPin}
                                label="Địa chỉ"
                                value={selectedRequest.address}
                            />

                            <DetailItem
                                icon={UserRound}
                                label="Người thuê"
                                value={selectedRequest.tenant}
                            />

                            <DetailItem
                                icon={Phone}
                                label="Số điện thoại người thuê"
                                value={selectedRequest.tenantPhone}
                            />

                            <DetailItem
                                icon={UserRound}
                                label="Chủ trọ"
                                value={selectedRequest.landlord}
                            />

                            <DetailItem
                                icon={Phone}
                                label="Số điện thoại chủ trọ"
                                value={selectedRequest.landlordPhone}
                            />

                            <DetailItem
                                icon={CalendarDays}
                                label="Ngày dự kiến chuyển vào"
                                value={formatDate(selectedRequest.desiredMoveInDate)}
                            />

                            <DetailItem
                                icon={CalendarDays}
                                label="Ngày gửi yêu cầu"
                                value={formatDate(selectedRequest.submittedDate)}
                            />

                            <DetailItem
                                icon={FileText}
                                label="Mã lịch hẹn xem phòng"
                                value={selectedRequest.appointmentId}
                            />
                        </div>

                        <div className="rounded-lg bg-[#FAF8F5] p-4">
                            <p className="text-xs text-[#6E6A63]">Lời nhắn của người thuê</p>
                            <p className="mt-2 text-sm text-[#1F1F1D]">
                                {selectedRequest.message || 'Không có lời nhắn.'}
                            </p>
                        </div>

                        <div>
                            <p className="text-xs text-[#6E6A63]">Ghi chú xử lý</p>
                            <p className="mt-1 text-sm text-[#1F1F1D]">
                                {selectedRequest.note || 'Chưa có ghi chú.'}
                            </p>
                        </div>

                        <div className="flex flex-wrap justify-end gap-2 border-t border-[#E6E1D6] pt-4">
                            {selectedRequest.status === 'pending' && (
                                <>
                                    <button
                                        type="button"
                                        onClick={() => updateStatus(selectedRequest, 'rejected')}
                                        className="rounded-lg border border-[#E6E1D6] px-4 py-2 text-sm text-[#B75C43] hover:bg-[#F8EAE5]"
                                    >
                                        Từ chối
                                    </button>

                                    <button
                                        type="button"
                                        onClick={() => updateStatus(selectedRequest, 'accepted')}
                                        className="rounded-lg bg-[#C86D51] px-4 py-2 text-sm font-medium text-white hover:bg-[#B75C43]"
                                    >
                                        Chấp nhận yêu cầu
                                    </button>
                                </>
                            )}

                            {selectedRequest.status === 'accepted' && (
                                <>
                                    <button
                                        type="button"
                                        onClick={() => updateStatus(selectedRequest, 'cancelled')}
                                        className="rounded-lg border border-[#E6E1D6] px-4 py-2 text-sm text-[#B75C43] hover:bg-[#F8EAE5]"
                                    >
                                        Hủy yêu cầu
                                    </button>

                                    <button
                                        type="button"
                                        onClick={() => updateStatus(selectedRequest, 'completed')}
                                        className="rounded-lg bg-[#C86D51] px-4 py-2 text-sm font-medium text-white hover:bg-[#B75C43]"
                                    >
                                        Hoàn thành
                                    </button>
                                </>
                            )}

                            <button
                                type="button"
                                onClick={() => setSelectedRequest(null)}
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

export default RentalRequestsPage
