
import { useMemo, useState } from 'react'
import {
  Search,
  Eye,
  CheckCircle,
  XCircle,
  Clock,
  House,
  MapPin,
//   UserRound,
//   CalendarDays,
  X,
  Check,
  Ban,
} from 'lucide-react'
import AdminLayout from '../../components/layout/AdminLayout'

// Dữ liệu tin đăng mẫu
const initialListings = [
  {
    id: 1,
    title: 'Phòng trọ cao cấp gần Đại học',
    landlord_id: 'Nguyễn Văn Minh',
    phone: '0901234567',
    address: 'Đường Nguyễn Huệ, Tuy Hòa',
    price: 2500000,
    area: 25,
    maxPeople: 2,
    status: 'available',
    approvalStatus: 'pending',
    description: 'Phòng sạch sẽ, thoáng mát, gần trường học và chợ.',
    submittedAt: '2026-11-25',
    rejectionReason: '',
  },
  {
    id: 2,
    title: 'Phòng trọ đầy đủ nội thất',
    landlord_id: 'Trần Thị Hồng',
    phone: '0912345678',
    address: 'Đường Lê Duẩn, Tuy Hòa',
    price: 3200000,
    area: 30,
    maxPeople: 3,
    status: 'available',
    approvalStatus: 'approved',
    description: 'Có giường, tủ, máy lạnh và nhà vệ sinh riêng.',
    submittedAt: '2026-11-22',
    rejectionReason: '',
  },
  {
    id: 3,
    title: 'Phòng trọ giá rẻ cho sinh viên',
    landlord_id: 'Lê Hoàng Nam',
    phone: '0987654321',
    address: 'Phường 7, Tuy Hòa',
    price: 1500000,
    area: 18,
    maxPeople: 2,
    status: 'available',
    approvalStatus: 'pending',
    description: 'Phù hợp cho sinh viên, khu vực an ninh.',
    submittedAt: '2026-11-26',
    rejectionReason: '',
  },
  {
    id: 4,
    title: 'Căn phòng rộng rãi, thoáng mát',
    landlord_id: 'Phạm Thị Lan',
    phone: '0934567890',
    address: 'Đường Trần Phú, Tuy Hòa',
    price: 2800000,
    area: 28,
    maxPeople: 2,
    status: 'available',
    approvalStatus: 'rejected',
    description: 'Phòng có cửa sổ lớn, khu vực yên tĩnh.',
    submittedAt: '2026-11-20',
    rejectionReason: 'Thông tin địa chỉ phòng chưa đầy đủ.',
  },
  {
    id: 5,
    title: 'Phòng trọ có gác và ban công',
    landlord_id: 'Nguyễn Quốc Bảo',
    phone: '0945678901',
    address: 'Phường 9, Tuy Hòa',
    price: 2200000,
    area: 22,
    maxPeople: 2,
    status: 'available',
    approvalStatus: 'approved',
    description: 'Có gác lửng và ban công riêng.',
    submittedAt: '2026-11-18',
    rejectionReason: '',
  },
  {
    id: 6,
    title: 'Phòng trọ mới xây sạch đẹp',
    landlord_id: 'Võ Thị Mai',
    phone: '0967890123',
    address: 'Đường Hùng Vương, Tuy Hòa',
    price: 3500000,
    area: 35,
    maxPeople: 3,
    status: 'available',
    approvalStatus: 'pending',
    description: 'Phòng mới xây, thiết kế hiện đại.',
    submittedAt: '2026-11-27',
    rejectionReason: '',
  },
]

// Định dạng tiền Việt Nam
const formatPrice = (price) =>
  new Intl.NumberFormat('vi-VN').format(price) + 'đ'

// Thông tin trạng thái duyệt
const statusConfig = {
  pending: {
    label: 'Chờ duyệt',
    className: 'bg-amber-50 text-amber-700',
  },
  approved: {
    label: 'Đã duyệt',
    className: 'bg-green-50 text-green-700',
  },
  rejected: {
    label: 'Từ chối',
    className: 'bg-red-50 text-red-700',
  },
}

function RoomApprovals() {
  const [listings, setListings] = useState(initialListings)
  const [search, setSearch] = useState('')
  const [statusFilter, setStatusFilter] = useState('all')

  const [selectedListing, setSelectedListing] = useState(null)
  const [rejectingListing, setRejectingListing] = useState(null)
  const [rejectionReason, setRejectionReason] = useState('')

  // Lọc danh sách tin đăng
  const filteredListings = useMemo(() => {
    return listings.filter((listing) => {
      const keyword = search.toLowerCase().trim()

      const matchesSearch =
        listing.title.toLowerCase().includes(keyword) ||
        listing.landlord_id.toLowerCase().includes(keyword) ||
        listing.address.toLowerCase().includes(keyword)

      const matchesStatus =
        statusFilter === 'all' ||
        listing.approvalStatus === statusFilter

      return matchesSearch && matchesStatus
    })
  }, [listings, search, statusFilter])

  // Thống kê số lượng tin đăng
  const totalListings = listings.length

  const pendingCount = listings.filter(
    (item) => item.approvalStatus === 'pending'
  ).length

  const approvedCount = listings.filter(
    (item) => item.approvalStatus === 'approved'
  ).length

  const rejectedCount = listings.filter(
    (item) => item.approvalStatus === 'rejected'
  ).length

  // Phê duyệt tin đăng
  const approveListing = (listing) => {
    const confirmed = window.confirm(
      `Bạn có chắc chắn muốn phê duyệt tin "${listing.title}" không?`
    )

    if (!confirmed) return

    setListings((currentListings) =>
      currentListings.map((item) =>
        item.id === listing.id
          ? {
              ...item,
              approvalStatus: 'approved',
              rejectionReason: '',
            }
          : item
      )
    )

    setSelectedListing((current) =>
      current?.id === listing.id
        ? { ...current, approvalStatus: 'approved', rejectionReason: '' }
        : current
    )
  }

  // Mở cửa sổ nhập lý do từ chối
  const openRejectForm = (listing) => {
    setRejectingListing(listing)
    setRejectionReason('')
  }

  // Xác nhận từ chối tin đăng
  const handleReject = (e) => {
    e.preventDefault()

    if (!rejectionReason.trim()) return

    const rejectedData = {
      approvalStatus: 'rejected',
      rejectionReason: rejectionReason.trim(),
    }

    setListings((currentListings) =>
      currentListings.map((item) =>
        item.id === rejectingListing.id
          ? { ...item, ...rejectedData }
          : item
      )
    )

    setSelectedListing((current) =>
      current?.id === rejectingListing.id
        ? { ...current, ...rejectedData }
        : current
    )

    setRejectingListing(null)
    setRejectionReason('')
  }

  return (
    <AdminLayout>
      <div className="space-y-6">
        {/* Tiêu đề */}
        <div>
          <h1 className="text-2xl font-semibold text-[#1F1F1D]">
            Quản lý duyệt tin đăng
          </h1>
          <p className="mt-1 text-sm text-[#6E6A63]">
            Kiểm tra và phê duyệt các tin đăng phòng trọ từ chủ trọ.input
          </p>
        </div>

        {/* Thống kê */}
        <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
          <StatCard
            title="Tổng tin đăng"
            value={totalListings}
            icon={<House size={20} />}
          />
          <StatCard
            title="Chờ duyệt"
            value={pendingCount}
            icon={<Clock size={20} />}
          />
          <StatCard
            title="Đã duyệt"
            value={approvedCount}
            icon={<CheckCircle size={20} />}
          />
          <StatCard
            title="Đã từ chối"
            value={rejectedCount}
            icon={<XCircle size={20} />}
          />
        </div>

        {/* Tìm kiếm và lọc */}
        <div className="rounded-xl border border-[#E6E1D6] bg-white p-4">
          <div className="flex flex-col gap-3 lg:flex-row">
            <div className="relative flex-1">
              <Search
                size={18}
                className="absolute left-3 top-1/2 -translate-y-1/2 text-[#9A958C]"
              />
              <input
                type="text"
                value={search}
                onChange={(e) => setSearch(e.target.value)}
                placeholder="Tìm tên phòng, chủ trọ hoặc địa chỉ..."
                className="w-full rounded-lg border border-[#E6E1D6] py-2.5 pl-10 pr-3 text-sm outline-none focus:border-[#C86D51]"
              />
            </div>

            <select
              value={statusFilter}
              onChange={(e) => setStatusFilter(e.target.value)}
              className="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
            >
              <option value="all">Tất cả tin đăng</option>
              <option value="pending">Chờ duyệt</option>
              <option value="approved">Đã duyệt</option>
              <option value="rejected">Đã từ chối</option>
            </select>
          </div>

          {/* Lọc nhanh */}
          <div className="mt-4 flex flex-wrap gap-2">
            {[
              { value: 'all', label: 'Tất cả' },
              { value: 'pending', label: 'Chờ duyệt' },
              { value: 'approved', label: 'Đã duyệt' },
              { value: 'rejected', label: 'Đã từ chối' },
            ].map((tab) => (
              <button
                key={tab.value}
                type="button"
                onClick={() => setStatusFilter(tab.value)}
                className={`rounded-lg px-3 py-2 text-sm transition ${
                  statusFilter === tab.value
                    ? 'bg-[#C86D51] text-white'
                    : 'bg-[#FAF8F5] text-[#6E6A63] hover:bg-[#F1ECE5]'
                }`}
              >
                {tab.label}
              </button>
            ))}
          </div>
        </div>

        {/* Danh sách tin đăng */}
        <div className="overflow-hidden rounded-xl border border-[#E6E1D6] bg-white">
          <div className="border-b border-[#E6E1D6] px-5 py-4">
            <h2 className="font-semibold text-[#1F1F1D]">
              Danh sách tin đăng
            </h2>
            <p className="mt-1 text-xs text-[#6E6A63]">
              Hiển thị {filteredListings.length} / {totalListings} tin đăng
            </p>
          </div>

          <div className="overflow-x-auto">
            <table className="w-full min-w-[1050px] text-left">
              <thead className="bg-[#FAF8F5] text-xs uppercase text-[#6E6A63]">
                <tr>
                  <th className="px-5 py-3 font-medium">Thông tin phòng</th>
                  <th className="px-5 py-3 font-medium">Chủ trọ</th>
                  <th className="px-5 py-3 font-medium">Giá thuê</th>
                  <th className="px-5 py-3 font-medium">Ngày đăng</th>
                  <th className="px-5 py-3 font-medium">Trạng thái</th>
                  <th className="px-5 py-3 text-center font-medium">Thao tác</th>
                </tr>
              </thead>

              <tbody className="divide-y divide-[#F0ECE5]">
                {filteredListings.map((listing) => (
                  <tr
                    key={listing.id}
                    className="transition-colors hover:bg-[#FCFBF9]"
                  >
                    <td className="px-5 py-4">
                      <p className="font-medium text-[#1F1F1D]">
                        {listing.title}
                      </p>
                      <p className="mt-1 flex items-center gap-1 text-xs text-[#8A857D]">
                        <MapPin size={13} />
                        {listing.address}
                      </p>
                    </td>

                    <td className="px-5 py-4 text-sm text-[#4E4A44]">
                      {listing.landlord_id}
                    </td>

                    <td className="px-5 py-4 text-sm font-semibold text-[#C86D51]">
                      {formatPrice(listing.price)}
                      <span className="font-normal text-[#8A857D]">
                        /tháng
                      </span>
                    </td>

                    <td className="px-5 py-4 text-sm text-[#6E6A63]">
                      {new Date(`${listing.submittedAt}T00:00:00`).toLocaleDateString('vi-VN')}
                    </td>

                    <td className="px-5 py-4">
                      <span
                        className={`rounded-full px-2.5 py-1 text-xs font-medium ${statusConfig[listing.approvalStatus].className}`}
                      >
                        {statusConfig[listing.approvalStatus].label}
                      </span>
                    </td>

                    <td className="px-5 py-4">
                      <div className="flex items-center justify-center gap-3">
                        <button
                          type="button"
                          onClick={() => setSelectedListing(listing)}
                          title="Xem chi tiết"
                          className="text-[#6E6A63] hover:text-[#C86D51]"
                        >
                          <Eye size={17} />
                        </button>

                        {listing.approvalStatus === 'pending' && (
                          <>
                            <button
                              type="button"
                              onClick={() => approveListing(listing)}
                              title="Phê duyệt"
                              className="text-green-700 hover:text-green-800"
                            >
                              <Check size={18} />
                            </button>

                            <button
                              type="button"
                              onClick={() => openRejectForm(listing)}
                              title="Từ chối"
                              className="text-red-600 hover:text-red-700"
                            >
                              <Ban size={17} />
                            </button>
                          </>
                        )}
                      </div>
                    </td>
                  </tr>
                ))}

                {filteredListings.length === 0 && (
                  <tr>
                    <td
                      colSpan="6"
                      className="px-5 py-12 text-center text-sm text-[#8A857D]"
                    >
                      Không tìm thấy tin đăng phù hợp.
                    </td>
                  </tr>
                )}
              </tbody>
            </table>
          </div>
        </div>
      </div>

      {/* Popup xem chi tiết */}
      {selectedListing && (
        <Modal
          title="Chi tiết tin đăng"
          onClose={() => setSelectedListing(null)}
        >
          <div className="space-y-4">
            <div>
              <p className="text-xs text-[#8A857D]">Tên phòng trọ</p>
              <p className="mt-1 text-lg font-semibold text-[#1F1F1D]">
                {selectedListing.title}
              </p>
            </div>

            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <DetailItem
                label="Mã tin đăng"
                value={`#${selectedListing.id}`}
              />
              <DetailItem
                label="Chủ trọ"
                value={selectedListing.landlord_id}
              />
              <DetailItem
                label="Số điện thoại"
                value={selectedListing.phone}
              />
              <DetailItem
                label="Địa chỉ"
                value={selectedListing.address}
              />
              <DetailItem
                label="Giá thuê"
                value={`${formatPrice(selectedListing.price)} / tháng`}
              />
              <DetailItem
                label="Diện tích"
                value={`${selectedListing.area} m²`}
              />
              <DetailItem
                label="Số người tối đa"
                value={`${selectedListing.maxPeople} người`}
              />
              <DetailItem
                label="Ngày đăng"
                value={new Date(`${selectedListing.submittedAt}T00:00:00`).toLocaleDateString('vi-VN')}
              />
            </div>

            <div>
              <p className="mb-2 text-xs text-[#8A857D]">Trạng thái duyệt</p>
              <span
                className={`rounded-full px-2.5 py-1 text-xs font-medium ${statusConfig[selectedListing.approvalStatus].className}`}
              >
                {statusConfig[selectedListing.approvalStatus].label}
              </span>
            </div>

            <div>
              <p className="text-xs text-[#8A857D]">Mô tả phòng</p>
              <p className="mt-1 text-sm leading-6 text-[#4E4A44]">
                {selectedListing.description}
              </p>
            </div>

            {selectedListing.rejectionReason && (
              <div className="rounded-lg bg-red-50 p-3">
                <p className="text-xs font-medium text-red-700">
                  Lý do từ chối
                </p>
                <p className="mt-1 text-sm text-red-700">
                  {selectedListing.rejectionReason}
                </p>
              </div>
            )}

            {selectedListing.approvalStatus === 'pending' && (
              <div className="flex flex-wrap justify-end gap-2 border-t border-[#E6E1D6] pt-4">
                <button
                  type="button"
                  onClick={() => openRejectForm(selectedListing)}
                  className="rounded-lg border border-red-200 px-4 py-2 text-sm text-red-600 hover:bg-red-50"
                >
                  Từ chối
                </button>

                <button
                  type="button"
                  onClick={() => approveListing(selectedListing)}
                  className="rounded-lg bg-[#7A8B7A] px-4 py-2 text-sm font-medium text-white hover:bg-[#687A68]"
                >
                  Phê duyệt
                </button>
              </div>
            )}
          </div>
        </Modal>
      )}

      {/* Popup nhập lý do từ chối */}
      {rejectingListing && (
        <Modal
          title="Từ chối tin đăng"
          onClose={() => setRejectingListing(null)}
        >
          <form onSubmit={handleReject} className="space-y-4">
            <div>
              <p className="text-sm text-[#4E4A44]">
                Bạn đang từ chối tin:
              </p>
              <p className="mt-1 font-semibold text-[#1F1F1D]">
                {rejectingListing.title}
              </p>
            </div>

            <div>
              <label
                htmlFor="rejectionReason"
                className="mb-2 block text-sm font-medium text-[#4E4A44]"
              >
                Lý do từ chối
              </label>
              <textarea
                id="rejectionReason"
                value={rejectionReason}
                onChange={(e) => setRejectionReason(e.target.value)}
                required
                minLength={5}
                rows={4}
                placeholder="Nhập lý do từ chối tin đăng..."
                className="w-full rounded-lg border border-[#E6E1D6] p-3 text-sm outline-none focus:border-[#C86D51]"
              />
              <p className="mt-1 text-xs text-[#8A857D]">
                Vui lòng nhập ít nhất 5 ký tự để chủ trọ biết lý do.
              </p>
            </div>

            <div className="flex justify-end gap-3 border-t border-[#E6E1D6] pt-4">
              <button
                type="button"
                onClick={() => setRejectingListing(null)}
                className="rounded-lg border border-[#E6E1D6] px-4 py-2 text-sm text-[#4E4A44] hover:bg-[#FAF8F5]"
              >
                Hủy
              </button>

              <button
                type="submit"
                disabled={rejectionReason.trim().length < 5}
                className="rounded-lg bg-[#C86D51] px-4 py-2 text-sm font-medium text-white hover:bg-[#B85D43] disabled:cursor-not-allowed disabled:opacity-50"
              >
                Xác nhận từ chối
              </button>
            </div>
          </form>
        </Modal>
      )}
    </AdminLayout>
  )
}

// Thẻ thống kê
function StatCard({ title, value, icon }) {
  return (
    <div className="rounded-xl border border-[#E6E1D6] bg-white p-5">
      <div className="flex items-center justify-between">
        <p className="text-sm text-[#6E6A63]">{title}</p>
        <div className="rounded-lg bg-[#FAF0EC] p-2 text-[#C86D51]">
          {icon}
        </div>
      </div>
      <p className="mt-3 text-2xl font-semibold text-[#1F1F1D]">
        {value}
      </p>
    </div>
  )
}

// Popup dùng chung
function Modal({ title, onClose, children }) {
  return (
    <div
      className="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
      onMouseDown={(e) => {
        if (e.target === e.currentTarget) onClose()
      }}
    >
      <div className="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-xl bg-white p-5 shadow-xl">
        <div className="mb-5 flex items-center justify-between border-b border-[#E6E1D6] pb-4">
          <h2 className="text-lg font-semibold text-[#1F1F1D]">
            {title}
          </h2>
          <button
            type="button"
            onClick={onClose}
            title="Đóng"
            className="text-[#8A857D] hover:text-[#C86D51]"
          >
            <X size={20} />
          </button>
        </div>
        {children}
      </div>
    </div>
  )
}

// Hiển thị thông tin chi tiết
function DetailItem({ label, value }) {
  return (
    <div>
      <p className="text-xs text-[#8A857D]">{label}</p>
      <p className="mt-1 text-sm font-medium text-[#1F1F1D]">{value}</p>
    </div>
  )
}

export default RoomApprovals
