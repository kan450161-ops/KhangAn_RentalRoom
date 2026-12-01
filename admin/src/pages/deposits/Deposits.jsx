
import { useMemo, useState } from 'react'
import {
    Search,
    Wallet,
    Clock3,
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
    FileText,
    Building2,
    CircleDollarSign,
} from 'lucide-react'

// Dữ liệu đặt cọc mẫu
const initialDeposits = [
    {
        id: 'DC001',
        roomTitle: 'Phòng trọ cao cấp gần Đại học',
        tenant: 'Nguyễn Văn An',
        tenantPhone: '0901234567',
        landlord: 'Trần Thị Hoa',
        landlordPhone: '0912345678',
        address: 'Phường 7, Tuy Hòa, Đắk Lắk',
        rentalRequestId: 'RT001',
        amount: 2000000,
        paymentMethod: 'Chuyển khoản mô phỏng',
        transactionCode: 'TXN20261120001',
        depositedAt: '2026-11-20',
        confirmedAt: '2026-11-20',
        status: 'confirmed',
        note: 'Đã xác nhận khoản đặt cọc.',
    },
    {
        id: 'DC002',
        roomTitle: 'Phòng trọ full nội thất',
        tenant: 'Lê Thị Mai',
        tenantPhone: '0902345678',
        landlord: 'Nguyễn Minh Tuấn',
        landlordPhone: '0923456789',
        address: 'Phường 5, Tuy Hòa, Đắk Lắk',
        rentalRequestId: 'RT002',
        amount: 1500000,
        paymentMethod: 'Tiền mặt mô phỏng',
        transactionCode: 'TXN20261122002',
        depositedAt: '2026-11-22',
        confirmedAt: '',
        status: 'pending',
        note: 'Đang chờ quản trị viên xác nhận.',
    },
    {
        id: 'DC003',
        roomTitle: 'Phòng trọ có gác và máy lạnh',
        tenant: 'Phạm Quốc Bảo',
        tenantPhone: '0933456789',
        landlord: 'Lê Văn Hùng',
        landlordPhone: '0934567890',
        address: 'Phường 9, Tuy Hòa, Đắk Lắk',
        rentalRequestId: 'RT003',
        amount: 2500000,
        paymentMethod: 'Chuyển khoản mô phỏng',
        transactionCode: 'TXN20261123003',
        depositedAt: '2026-11-23',
        confirmedAt: '',
        status: 'cancelled',
        note: 'Khoản đặt cọc đã bị hủy theo yêu cầu.',
    },
    {
        id: 'DC004',
        roomTitle: 'Phòng trọ gần chợ',
        tenant: 'Hoàng Thị Lan',
        tenantPhone: '0944567890',
        landlord: 'Phạm Văn Nam',
        landlordPhone: '0945678901',
        address: 'Phường 4, Tuy Hòa, Đắk Lắk',
        rentalRequestId: 'RT004',
        amount: 1800000,
        paymentMethod: 'Chuyển khoản mô phỏng',
        transactionCode: 'TXN20261124004',
        depositedAt: '2026-11-24',
        confirmedAt: '',
        status: 'pending',
        note: 'Chờ kiểm tra thông tin đặt cọc.',
    },
    {
        id: 'DC005',
        roomTitle: 'Phòng trọ mới xây, có ban công',
        tenant: 'Đặng Minh Khoa',
        tenantPhone: '0955678901',
        landlord: 'Trần Thị Hoa',
        landlordPhone: '0912345678',
        address: 'Phường 6, Tuy Hòa, Đắk Lắk',
        rentalRequestId: 'RT005',
        amount: 3000000,
        paymentMethod: 'Tiền mặt mô phỏng',
        transactionCode: 'TXN20261125005',
        depositedAt: '2026-11-25',
        confirmedAt: '2026-11-25',
        status: 'confirmed',
        note: 'Đã xác nhận khoản đặt cọc.',
    },
    {
        id: 'DC006',
        roomTitle: 'Phòng trọ giá rẻ cho sinh viên',
        tenant: 'Võ Thị Ngọc',
        tenantPhone: '0966789012',
        landlord: 'Nguyễn Minh Tuấn',
        landlordPhone: '0923456789',
        address: 'Phường 2, Tuy Hòa, Đắk Lắk',
        rentalRequestId: 'RT006',
        amount: 1000000,
        paymentMethod: 'Chuyển khoản mô phỏng',
        transactionCode: 'TXN20261126006',
        depositedAt: '2026-11-26',
        confirmedAt: '',
        status: 'pending',
        note: 'Đang chờ xác nhận.',
    },
]

const statusOptions = [
    { value: 'all', label: 'Tất cả trạng thái' },
    { value: 'pending', label: 'Chờ xác nhận' },
    { value: 'confirmed', label: 'Đã xác nhận' },
    { value: 'cancelled', label: 'Đã hủy' },
]

const statusLabels = {
    pending: 'Chờ xác nhận',
    confirmed: 'Đã xác nhận',
    cancelled: 'Đã hủy',
}

const statusStyles = {
    pending: 'bg-amber-50 text-amber-700',
    confirmed: 'bg-green-50 text-green-700',
    cancelled: 'bg-red-50 text-red-700',
}

function formatCurrency(value) {
    return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND',
    }).format(value)
}

function formatDate(value) {
    if (!value) return 'Chưa có'

    const [year, month, day] = value.split('-')
    return `${day}/${month}/${year}`
}

function StatCard({ title, value, icon: Icon, color }) {
    return (
        <div className="rounded-xl border border-[#E6E1D6] bg-white p-5">
            <div className="flex items-center justify-between">
                <div>
                    <p className="text-sm text-[#6E6A63]">{title}</p>
                    <h3 className="mt-2 text-2xl font-semibold text-[#1F1F1D]">
                        {value}
                    </h3>
                </div>

                <div className={`rounded-xl p-3 ${color}`}>
                    <Icon size={22} />
                </div>
            </div>
        </div>
    )
}

function Modal({ title, onClose, children, width = 'max-w-2xl' }) {
    return (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div className={`w-full ${width} max-h-[90vh] overflow-y-auto rounded-xl bg-white shadow-xl`}>
                <div className="sticky top-0 flex items-center justify-between border-b border-[#E6E1D6] bg-white px-6 py-4">
                    <h2 className="text-lg font-semibold text-[#1F1F1D]">
                        {title}
                    </h2>

                    <button
                        onClick={onClose}
                        className="rounded-lg p-2 text-[#6E6A63] hover:bg-[#F5F2EB]"
                    >
                        <X size={20} />
                    </button>
                </div>

                <div className="p-6">{children}</div>
            </div>
        </div>
    )
}

function DetailItem({ label, value, icon: Icon }) {
    return (
        <div className="rounded-lg bg-[#FAF8F5] p-3">
            <div className="mb-1 flex items-center gap-2 text-xs text-[#6E6A63]">
                {Icon && <Icon size={14} />}
                {label}
            </div>

            <p className="text-sm font-medium text-[#1F1F1D]">
                {value || 'Chưa có thông tin'}
            </p>
        </div>
    )
}

function DepositsPage() {
    const [deposits, setDeposits] = useState(initialDeposits)
    const [searchTerm, setSearchTerm] = useState('')
    const [statusFilter, setStatusFilter] = useState('all')
    const [selectedDeposit, setSelectedDeposit] = useState(null)

    // Tìm kiếm và lọc đặt cọc
    const filteredDeposits = useMemo(() => {
        return deposits.filter((deposit) => {
            const keyword = searchTerm.toLowerCase().trim()

            const matchesSearch =
                deposit.id.toLowerCase().includes(keyword) ||
                deposit.roomTitle.toLowerCase().includes(keyword) ||
                deposit.tenant.toLowerCase().includes(keyword) ||
                deposit.landlord.toLowerCase().includes(keyword) ||
                deposit.transactionCode.toLowerCase().includes(keyword)

            const matchesStatus =
                statusFilter === 'all' || deposit.status === statusFilter

            return matchesSearch && matchesStatus
        })
    }, [deposits, searchTerm, statusFilter])

    // Thống kê
    const statistics = useMemo(() => {
        return {
            total: deposits.length,
            pending: deposits.filter((item) => item.status === 'pending').length,
            confirmed: deposits.filter((item) => item.status === 'confirmed').length,
            cancelled: deposits.filter((item) => item.status === 'cancelled').length,
            totalAmount: deposits
                .filter((item) => item.status === 'confirmed')
                .reduce((sum, item) => sum + item.amount, 0),
        }
    }, [deposits])

    // Cập nhật trạng thái đặt cọc
    const updateStatus = (deposit, newStatus) => {
        const actionText =
            newStatus === 'confirmed' ? 'xác nhận' : 'hủy'

        const confirmed = window.confirm(
            `Bạn có chắc chắn muốn ${actionText} khoản đặt cọc ${deposit.id}?`,
        )

        if (!confirmed) return

        const updatedDeposit = {
            ...deposit,
            status: newStatus,
            confirmedAt:
                newStatus === 'confirmed'
                    ? new Date().toISOString().slice(0, 10)
                    : '',
            note:
                newStatus === 'confirmed'
                    ? 'Quản trị viên đã xác nhận khoản đặt cọc.'
                    : 'Quản trị viên đã hủy khoản đặt cọc.',
        }

        setDeposits((prev) =>
            prev.map((item) =>
                item.id === deposit.id ? updatedDeposit : item,
            ),
        )

        if (selectedDeposit?.id === deposit.id) {
            setSelectedDeposit(updatedDeposit)
        }
    }

    return (
        <div className="space-y-6">
            {/* Tiêu đề */}
            <div>
                <h1 className="text-2xl font-semibold text-[#1F1F1D]">
                    Quản lý đặt cọc
                </h1>

                <p className="mt-1 text-sm text-[#6E6A63]">
                    Theo dõi và quản lý các khoản đặt cọc phòng trọ trong hệ thống.
                </p>
            </div>

            {/* Thống kê */}
            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <StatCard
                    title="Tổng khoản đặt cọc"
                    value={statistics.total}
                    icon={Wallet}
                    color="bg-[#F5F2EB] text-[#8A735B]"
                />

                <StatCard
                    title="Chờ xác nhận"
                    value={statistics.pending}
                    icon={Clock3}
                    color="bg-amber-50 text-amber-600"
                />

                <StatCard
                    title="Đã xác nhận"
                    value={statistics.confirmed}
                    icon={CheckCircle2}
                    color="bg-green-50 text-green-600"
                />

                <StatCard
                    title="Đã hủy"
                    value={statistics.cancelled}
                    icon={XCircle}
                    color="bg-red-50 text-red-600"
                />
            </div>

            {/* Tổng tiền đặt cọc đã xác nhận */}
            <div className="flex flex-col gap-3 rounded-xl border border-[#E6E1D6] bg-white p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p className="text-sm text-[#6E6A63]">
                        Tổng tiền đặt cọc đã xác nhận
                    </p>

                    <p className="mt-1 text-2xl font-semibold text-[#C86D51]">
                        {formatCurrency(statistics.totalAmount)}
                    </p>
                </div>

                <div className="flex h-12 w-12 items-center justify-center rounded-xl bg-[#FAF0EC] text-[#C86D51]">
                    <CircleDollarSign size={25} />
                </div>
            </div>

            {/* Tìm kiếm và bộ lọc */}
            <div className="flex flex-col gap-3 rounded-xl border border-[#E6E1D6] bg-white p-4 md:flex-row">
                <div className="relative flex-1">
                    <Search
                        size={18}
                        className="absolute left-3 top-1/2 -translate-y-1/2 text-[#9A958B]"
                    />

                    <input
                        type="text"
                        value={searchTerm}
                        onChange={(e) => setSearchTerm(e.target.value)}
                        placeholder="Tìm mã cọc, phòng, người thuê, chủ trọ..."
                        className="w-full rounded-lg border border-[#E6E1D6] py-2.5 pl-10 pr-3 text-sm outline-none focus:border-[#C86D51]"
                    />
                </div>

                <select
                    value={statusFilter}
                    onChange={(e) => setStatusFilter(e.target.value)}
                    className="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                >
                    {statusOptions.map((option) => (
                        <option key={option.value} value={option.value}>
                            {option.label}
                        </option>
                    ))}
                </select>
            </div>

            {/* Bảng đặt cọc */}
            <div className="overflow-hidden rounded-xl border border-[#E6E1D6] bg-white">
                <div className="flex items-center justify-between border-b border-[#E6E1D6] px-5 py-4">
                    <h2 className="font-semibold text-[#1F1F1D]">
                        Danh sách đặt cọc
                    </h2>

                    <span className="text-sm text-[#6E6A63]">
                        {filteredDeposits.length} kết quả
                    </span>
                </div>

                <div className="overflow-x-auto">
                    <table className="w-full min-w-[1050px] text-left text-sm">
                        <thead className="bg-[#FAF8F5] text-xs uppercase text-[#6E6A63]">
                            <tr>
                                <th className="px-5 py-4 font-medium">Mã đặt cọc</th>
                                <th className="px-5 py-4 font-medium">Phòng trọ</th>
                                <th className="px-5 py-4 font-medium">Người thuê</th>
                                <th className="px-5 py-4 font-medium">Số tiền cọc</th>
                                <th className="px-5 py-4 font-medium">Ngày đặt cọc</th>
                                <th className="px-5 py-4 font-medium">Trạng thái</th>
                                <th className="px-5 py-4 text-center font-medium">Thao tác</th>
                            </tr>
                        </thead>

                        <tbody className="divide-y divide-[#E6E1D6]">
                            {filteredDeposits.map((deposit) => (
                                <tr key={deposit.id} className="hover:bg-[#FAF8F5]">
                                    <td className="px-5 py-4 font-medium text-[#C86D51]">
                                        {deposit.id}
                                    </td>

                                    <td className="px-5 py-4">
                                        <p className="max-w-[220px] font-medium text-[#1F1F1D]">
                                            {deposit.roomTitle}
                                        </p>
                                        <p className="mt-1 text-xs text-[#8A857C]">
                                            Yêu cầu thuê: {deposit.rentalRequestId}
                                        </p>
                                    </td>

                                    <td className="px-5 py-4 text-[#1F1F1D]">
                                        {deposit.tenant}
                                    </td>

                                    <td className="px-5 py-4 font-medium text-[#1F1F1D]">
                                        {formatCurrency(deposit.amount)}
                                    </td>

                                    <td className="px-5 py-4 text-[#6E6A63]">
                                        {formatDate(deposit.depositedAt)}
                                    </td>

                                    <td className="px-5 py-4">
                                        <span
                                            className={`rounded-full px-3 py-1 text-xs font-medium ${statusStyles[deposit.status]}`}
                                        >
                                            {statusLabels[deposit.status]}
                                        </span>
                                    </td>

                                    <td className="px-5 py-4">
                                        <div className="flex items-center justify-center gap-2">
                                            <button
                                                onClick={() => setSelectedDeposit(deposit)}
                                                title="Xem chi tiết"
                                                className="rounded-lg p-2 text-[#6E6A63] hover:bg-[#F5F2EB] hover:text-[#1F1F1D]"
                                            >
                                                <Eye size={17} />
                                            </button>

                                            {deposit.status === 'pending' && (
                                                <>
                                                    <button
                                                        onClick={() =>
                                                            updateStatus(deposit, 'confirmed')
                                                        }
                                                        title="Xác nhận đặt cọc"
                                                        className="rounded-lg p-2 text-green-700 hover:bg-green-50"
                                                    >
                                                        <Check size={17} />
                                                    </button>

                                                    <button
                                                        onClick={() =>
                                                            updateStatus(deposit, 'cancelled')
                                                        }
                                                        title="Hủy đặt cọc"
                                                        className="rounded-lg p-2 text-red-600 hover:bg-red-50"
                                                    >
                                                        <Ban size={17} />
                                                    </button>
                                                </>
                                            )}
                                        </div>
                                    </td>
                                </tr>
                            ))}

                            {filteredDeposits.length === 0 && (
                                <tr>
                                    <td
                                        colSpan="7"
                                        className="px-5 py-12 text-center text-[#8A857C]"
                                    >
                                        Không tìm thấy khoản đặt cọc phù hợp.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>

            {/* Chi tiết đặt cọc */}
            {selectedDeposit && (
                <Modal
                    title={`Chi tiết đặt cọc ${selectedDeposit.id}`}
                    onClose={() => setSelectedDeposit(null)}
                >
                    <div className="space-y-5">
                        <div className="rounded-xl bg-[#FAF8F5] p-4 text-center">
                            <p className="text-sm text-[#6E6A63]">
                                Số tiền đặt cọc
                            </p>

                            <p className="mt-2 text-2xl font-semibold text-[#C86D51]">
                                {formatCurrency(selectedDeposit.amount)}
                            </p>

                            <span
                                className={`mt-3 inline-block rounded-full px-3 py-1 text-xs font-medium ${statusStyles[selectedDeposit.status]}`}
                            >
                                {statusLabels[selectedDeposit.status]}
                            </span>
                        </div>

                        <div>
                            <h3 className="mb-3 flex items-center gap-2 font-semibold text-[#1F1F1D]">
                                <House size={18} />
                                Thông tin phòng trọ
                            </h3>

                            <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <DetailItem
                                    label="Tên phòng"
                                    value={selectedDeposit.roomTitle}
                                    icon={Building2}
                                />

                                <DetailItem
                                    label="Mã yêu cầu thuê"
                                    value={selectedDeposit.rentalRequestId}
                                    icon={FileText}
                                />

                                <DetailItem
                                    label="Địa chỉ"
                                    value={selectedDeposit.address}
                                    icon={MapPin}
                                />
                            </div>
                        </div>

                        <div>
                            <h3 className="mb-3 flex items-center gap-2 font-semibold text-[#1F1F1D]">
                                <UserRound size={18} />
                                Thông tin người thuê và chủ trọ
                            </h3>

                            <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <DetailItem
                                    label="Người thuê"
                                    value={selectedDeposit.tenant}
                                    icon={UserRound}
                                />

                                <DetailItem
                                    label="Số điện thoại người thuê"
                                    value={selectedDeposit.tenantPhone}
                                    icon={Phone}
                                />

                                <DetailItem
                                    label="Chủ trọ"
                                    value={selectedDeposit.landlord}
                                    icon={UserRound}
                                />

                                <DetailItem
                                    label="Số điện thoại chủ trọ"
                                    value={selectedDeposit.landlordPhone}
                                    icon={Phone}
                                />
                            </div>
                        </div>

                        <div>
                            <h3 className="mb-3 flex items-center gap-2 font-semibold text-[#1F1F1D]">
                                <Wallet size={18} />
                                Thông tin giao dịch mô phỏng
                            </h3>

                            <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <DetailItem
                                    label="Mã giao dịch"
                                    value={selectedDeposit.transactionCode}
                                    icon={FileText}
                                />

                                <DetailItem
                                    label="Phương thức"
                                    value={selectedDeposit.paymentMethod}
                                    icon={Wallet}
                                />

                                <DetailItem
                                    label="Ngày đặt cọc"
                                    value={formatDate(selectedDeposit.depositedAt)}
                                    icon={CalendarDays}
                                />

                                <DetailItem
                                    label="Ngày xác nhận"
                                    value={
                                        selectedDeposit.confirmedAt
                                            ? formatDate(selectedDeposit.confirmedAt)
                                            : 'Chưa xác nhận'
                                    }
                                    icon={CalendarDays}
                                />
                            </div>
                        </div>

                        <div className="rounded-lg border border-[#E6E1D6] p-4">
                            <p className="mb-1 text-xs text-[#6E6A63]">
                                Ghi chú
                            </p>

                            <p className="text-sm text-[#1F1F1D]">
                                {selectedDeposit.note}
                            </p>
                        </div>

                        {selectedDeposit.status === 'pending' && (
                            <div className="flex flex-col gap-2 border-t border-[#E6E1D6] pt-4 sm:flex-row sm:justify-end">
                                <button
                                    onClick={() => updateStatus(selectedDeposit, 'cancelled')}
                                    className="flex items-center justify-center gap-2 rounded-lg border border-red-200 px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50"
                                >
                                    <Ban size={16} />
                                    Hủy đặt cọc
                                </button>

                                <button
                                    onClick={() => updateStatus(selectedDeposit, 'confirmed')}
                                    className="flex items-center justify-center gap-2 rounded-lg bg-[#C86D51] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#B85D43]"
                                >
                                    <Check size={16} />
                                    Xác nhận đặt cọc
                                </button>
                            </div>
                        )}
                    </div>
                </Modal>
            )}
        </div>
    )
}

export default DepositsPage
