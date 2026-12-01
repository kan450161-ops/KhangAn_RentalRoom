
import { useMemo, useState } from 'react'
import {
  Search,
  House,
  CheckCircle,
  Clock,
  KeyRound,
  MapPin,
  Users,
  Ruler,
  Plus,
  Eye,
  Pencil,
  Trash2,
  X,
} from 'lucide-react'
import AdminLayout from '../../components/layout/AdminLayout'

// Dữ liệu phòng trọ mẫu
const initialRooms = [
  {
    id: 1,
    title: 'Phòng trọ cao cấp gần Đại học',
    landlord_id: 'Nguyễn Văn Minh',
    address: 'Đường Nguyễn Huệ, Tuy Hòa',
    price: 2500000,
    area: 25,
    maxPeople: 2,
    status: 'available',
    approvalStatus: 'approved',
    description: 'Phòng sạch sẽ, thoáng mát, gần trường học và chợ.',
  },
  {
    id: 2,
    title: 'Phòng trọ đầy đủ nội thất',
    landlord_id: 'Trần Thị Hồng',
    address: 'Đường Lê Duẩn, Tuy Hòa',
    price: 3200000,
    area: 30,
    maxPeople: 3,
    status: 'rented',
    approvalStatus: 'approved',
    description: 'Có giường, tủ, máy lạnh và nhà vệ sinh riêng.',
  },
  {
    id: 3,
    title: 'Phòng trọ giá rẻ cho sinh viên',
    landlord_id: 'Lê Hoàng Nam',
    address: 'Phường 7, Tuy Hòa',
    price: 1500000,
    area: 18,
    maxPeople: 2,
    status: 'available',
    approvalStatus: 'pending',
    description: 'Phù hợp cho sinh viên, khu vực an ninh.',
  },
  {
    id: 4,
    title: 'Căn phòng rộng rãi, thoáng mát',
    landlord_id: 'Phạm Thị Lan',
    address: 'Đường Trần Phú, Tuy Hòa',
    price: 2800000,
    area: 28,
    maxPeople: 2,
    status: 'held',
    approvalStatus: 'approved',
    description: 'Phòng có cửa sổ lớn, khu vực yên tĩnh.',
  },
  {
    id: 5,
    title: 'Phòng trọ có gác và ban công',
    landlord_id: 'Nguyễn Quốc Bảo',
    address: 'Phường 9, Tuy Hòa',
    price: 2200000,
    area: 22,
    maxPeople: 2,
    status: 'hidden',
    approvalStatus: 'rejected',
    description: 'Có gác lửng và ban công riêng.',
  },
  {
    id: 6,
    title: 'Phòng trọ mới xây sạch đẹp',
    landlord_id: 'Võ Thị Mai',
    address: 'Đường Hùng Vương, Tuy Hòa',
    price: 3500000,
    area: 35,
    maxPeople: 3,
    status: 'available',
    approvalStatus: 'pending',
    description: 'Phòng mới xây, thiết kế hiện đại.',
  },
]

const emptyForm = {
  title: '',
  landlord_id: '',
  address: '',
  price: '',
  area: '',
  maxPeople: '',
  status: 'available',
  approvalStatus: 'pending',
  description: '',
}

const formatPrice = (price) =>
  new Intl.NumberFormat('vi-VN').format(price) + 'đ'

const roomStatus = {
  available: {
    label: 'Đang trống',
    className: 'bg-green-50 text-green-700',
  },
  rented: {
    label: 'Đã cho thuê',
    className: 'bg-orange-50 text-orange-700',
  },
  held: {
    label: 'Đã đặt cọc',
    className: 'bg-amber-50 text-amber-700',
  },
  hidden: {
    label: 'Đã ẩn',
    className: 'bg-gray-100 text-gray-600',
  },
}

const approvalStatus = {
  approved: {
    label: 'Đã duyệt',
    className: 'bg-green-50 text-green-700',
  },
  pending: {
    label: 'Chờ duyệt',
    className: 'bg-amber-50 text-amber-700',
  },
  rejected: {
    label: 'Từ chối',
    className: 'bg-red-50 text-red-700',
  },
}

function Rooms() {
  const [rooms, setRooms] = useState(initialRooms)
  const [search, setSearch] = useState('')
  const [statusFilter, setStatusFilter] = useState('all')
  const [approvalFilter, setApprovalFilter] = useState('all')

  // Trạng thái điều khiển các cửa sổ
  const [selectedRoom, setSelectedRoom] = useState(null)
  const [showForm, setShowForm] = useState(false)
  const [editingRoom, setEditingRoom] = useState(null)
  const [formData, setFormData] = useState(emptyForm)

  // Tìm kiếm và lọc phòng
  const filteredRooms = useMemo(() => {
    return rooms.filter((room) => {
      const keyword = search.toLowerCase()

      const matchesSearch =
        room.title.toLowerCase().includes(keyword) ||
        room.landlord_id.toLowerCase().includes(keyword) ||
        room.address.toLowerCase().includes(keyword)

      const matchesStatus =
        statusFilter === 'all' || room.status === statusFilter

      const matchesApproval =
        approvalFilter === 'all' ||
        room.approvalStatus === approvalFilter

      return matchesSearch && matchesStatus && matchesApproval
    })
  }, [rooms, search, statusFilter, approvalFilter])

  // Thống kê
  const totalRooms = rooms.length
  const availableRooms = rooms.filter(
    (room) => room.status === 'available'
  ).length
  const rentedRooms = rooms.filter(
    (room) => room.status === 'rented'
  ).length
  const pendingRooms = rooms.filter(
    (room) => room.approvalStatus === 'pending'
  ).length

  // Mở biểu mẫu thêm phòng
  const openAddForm = () => {
    setEditingRoom(null)
    setFormData(emptyForm)
    setShowForm(true)
  }

  // Mở biểu mẫu chỉnh sửa phòng
  const openEditForm = (room) => {
    setEditingRoom(room)
    setFormData({
      title: room.title,
      landlord_id: room.landlord_id,
      address: room.address,
      price: room.price,
      area: room.area,
      maxPeople: room.maxPeople,
      status: room.status,
      approvalStatus: room.approvalStatus,
      description: room.description || '',
    })
    setShowForm(true)
  }

  // Cập nhật dữ liệu khi nhập biểu mẫu
  const handleFormChange = (e) => {
    const { name, value } = e.target

    setFormData((current) => ({
      ...current,
      [name]: value,
    }))
  }

  // Lưu phòng mới hoặc cập nhật phòng
  const handleSubmit = (e) => {
    e.preventDefault()

    const roomData = {
      ...formData,
      price: Number(formData.price),
      area: Number(formData.area),
      maxPeople: Number(formData.maxPeople),
    }

    if (editingRoom) {
      setRooms((currentRooms) =>
        currentRooms.map((room) =>
          room.id === editingRoom.id
            ? { ...room, ...roomData }
            : room
        )
      )
    } else {
      const newRoom = {
        id: Date.now(),
        ...roomData,
      }

      setRooms((currentRooms) => [newRoom, ...currentRooms])
    }

    setShowForm(false)
    setEditingRoom(null)
    setFormData(emptyForm)
  }

  // Xóa phòng
  const deleteRoom = (room) => {
    const confirmDelete = window.confirm(
      `Bạn có chắc chắn muốn xóa phòng "${room.title}" không?`
    )

    if (!confirmDelete) return

    setRooms((currentRooms) =>
      currentRooms.filter((item) => item.id !== room.id)
    )

    if (selectedRoom?.id === room.id) {
      setSelectedRoom(null)
    }
  }

  return (
    <AdminLayout>
      <div className="space-y-6">
        {/* Tiêu đề và nút thêm phòng */}
        <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
          <div>
            <h1 className="text-2xl font-semibold text-[#1F1F1D]">
              Quản lý phòng trọ
            </h1>
            <p className="mt-1 text-sm text-[#6E6A63]">
              Theo dõi và quản lý các phòng trọ được đăng trên hệ thống.
            </p>
          </div>

          <button
            type="button"
            onClick={openAddForm}
            className="flex items-center justify-center gap-2 rounded-lg bg-[#C86D51] px-4 py-2.5 text-sm font-medium text-white transition hover:bg-[#B85D43]"
          >
            <Plus size={18} />
            Thêm phòng trọ
          </button>
        </div>

        {/* Thẻ thống kê */}
        <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
          <StatCard
            title="Tổng số phòng"
            value={totalRooms}
            icon={<House size={20} />}
          />
          <StatCard
            title="Đang trống"
            value={availableRooms}
            icon={<KeyRound size={20} />}
          />
          <StatCard
            title="Đã cho thuê"
            value={rentedRooms}
            icon={<CheckCircle size={20} />}
          />
          <StatCard
            title="Chờ duyệt"
            value={pendingRooms}
            icon={<Clock size={20} />}
          />
        </div>

        {/* Tìm kiếm và bộ lọc */}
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
              <option value="all">Tất cả trạng thái phòng</option>
              <option value="available">Đang trống</option>
              <option value="held">Đã đặt cọc</option>
              <option value="rented">Đã cho thuê</option>
              <option value="hidden">Đã ẩn</option>
            </select>

            <select
              value={approvalFilter}
              onChange={(e) => setApprovalFilter(e.target.value)}
              className="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
            >
              <option value="all">Tất cả trạng thái duyệt</option>
              <option value="pending">Chờ duyệt</option>
              <option value="approved">Đã duyệt</option>
              <option value="rejected">Từ chối</option>
            </select>
          </div>
        </div>

        {/* Bảng danh sách phòng */}
        <div className="overflow-hidden rounded-xl border border-[#E6E1D6] bg-white">
          <div className="border-b border-[#E6E1D6] px-5 py-4">
            <h2 className="font-semibold text-[#1F1F1D]">
              Danh sách phòng trọ
            </h2>
            <p className="mt-1 text-xs text-[#6E6A63]">
              Hiển thị {filteredRooms.length} / {totalRooms} phòng
            </p>
          </div>

          <div className="overflow-x-auto">
            <table className="w-full min-w-[1150px] text-left">
              <thead className="bg-[#FAF8F5] text-xs uppercase text-[#6E6A63]">
                <tr>
                  <th className="px-5 py-3 font-medium">Thông tin phòng</th>
                  <th className="px-5 py-3 font-medium">Chủ trọ</th>
                  <th className="px-5 py-3 font-medium">Giá thuê</th>
                  <th className="px-5 py-3 font-medium">Diện tích</th>
                  <th className="px-5 py-3 font-medium">Trạng thái phòng</th>
                  <th className="px-5 py-3 font-medium">Trạng thái duyệt</th>
                  <th className="px-5 py-3 text-center font-medium">Thao tác</th>
                </tr>
              </thead>

              <tbody className="divide-y divide-[#F0ECE5]">
                {filteredRooms.map((room) => (
                  <tr
                    key={room.id}
                    className="transition-colors hover:bg-[#FCFBF9]"
                  >
                    <td className="px-5 py-4">
                      <div className="font-medium text-[#1F1F1D]">
                        {room.title}
                      </div>
                      <div className="mt-1 flex items-center gap-1 text-xs text-[#8A857D]">
                        <MapPin size={13} />
                        {room.address}
                      </div>
                      <div className="mt-1 flex items-center gap-1 text-xs text-[#8A857D]">
                        <Users size={13} />
                        Tối đa {room.maxPeople} người
                      </div>
                    </td>

                    <td className="px-5 py-4 text-sm text-[#4E4A44]">
                      {room.landlord_id}
                    </td>

                    <td className="px-5 py-4 text-sm font-semibold text-[#C86D51]">
                      {formatPrice(room.price)}
                      <span className="font-normal text-[#8A857D]">
                        /tháng
                      </span>
                    </td>

                    <td className="px-5 py-4 text-sm text-[#4E4A44]">
                      <div className="flex items-center gap-1">
                        <Ruler size={14} />
                        {room.area} m²
                      </div>
                    </td>

                    <td className="px-5 py-4">
                      <span
                        className={`rounded-full px-2.5 py-1 text-xs font-medium ${roomStatus[room.status].className}`}
                      >
                        {roomStatus[room.status].label}
                      </span>
                    </td>

                    <td className="px-5 py-4">
                      <span
                        className={`rounded-full px-2.5 py-1 text-xs font-medium ${approvalStatus[room.approvalStatus].className}`}
                      >
                        {approvalStatus[room.approvalStatus].label}
                      </span>
                    </td>

                    {/* Các nút thao tác */}
                    <td className="px-5 py-4">
                      <div className="flex items-center justify-center gap-3">
                        <button
                          type="button"
                          onClick={() => setSelectedRoom(room)}
                          title="Xem chi tiết"
                          className="text-[#6E6A63] transition hover:text-[#C86D51]"
                        >
                          <Eye size={17} />
                        </button>

                        <button
                          type="button"
                          onClick={() => openEditForm(room)}
                          title="Chỉnh sửa"
                          className="text-[#6E6A63] transition hover:text-[#C86D51]"
                        >
                          <Pencil size={17} />
                        </button>

                        <button
                          type="button"
                          onClick={() => deleteRoom(room)}
                          title="Xóa phòng"
                          className="text-[#9B6256] transition hover:text-red-600"
                        >
                          <Trash2 size={17} />
                        </button>
                      </div>
                    </td>
                  </tr>
                ))}

                {filteredRooms.length === 0 && (
                  <tr>
                    <td
                      colSpan="7"
                      className="px-5 py-12 text-center text-sm text-[#8A857D]"
                    >
                      Không tìm thấy phòng trọ phù hợp.
                    </td>
                  </tr>
                )}
              </tbody>
            </table>
          </div>
        </div>
      </div>

      {/* Popup xem chi tiết phòng */}
      {selectedRoom && (
        <Modal onClose={() => setSelectedRoom(null)} title="Chi tiết phòng trọ">
          <div className="space-y-4">
            <div>
              <p className="text-xs text-[#8A857D]">Tên phòng</p>
              <p className="mt-1 font-semibold text-[#1F1F1D]">
                {selectedRoom.title}
              </p>
            </div>

            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <DetailItem label="Mã phòng" value={`#${selectedRoom.id}`} />
              <DetailItem label="Chủ trọ" value={selectedRoom.landlord_id} />
              <DetailItem label="Địa chỉ" value={selectedRoom.address} />
              <DetailItem
                label="Giá thuê"
                value={`${formatPrice(selectedRoom.price)} / tháng`}
              />
              <DetailItem label="Diện tích" value={`${selectedRoom.area} m²`} />
              <DetailItem
                label="Số người tối đa"
                value={`${selectedRoom.maxPeople} người`}
              />
            </div>

            <div>
              <p className="mb-2 text-xs text-[#8A857D]">Trạng thái phòng</p>
              <span
                className={`rounded-full px-2.5 py-1 text-xs font-medium ${roomStatus[selectedRoom.status].className}`}
              >
                {roomStatus[selectedRoom.status].label}
              </span>
            </div>

            <div>
              <p className="mb-2 text-xs text-[#8A857D]">Trạng thái duyệt</p>
              <span
                className={`rounded-full px-2.5 py-1 text-xs font-medium ${approvalStatus[selectedRoom.approvalStatus].className}`}
              >
                {approvalStatus[selectedRoom.approvalStatus].label}
              </span>
            </div>

            <div>
              <p className="text-xs text-[#8A857D]">Mô tả</p>
              <p className="mt-1 text-sm leading-6 text-[#4E4A44]">
                {selectedRoom.description || 'Chưa có mô tả.'}
              </p>
            </div>

            <div className="flex justify-end border-t border-[#E6E1D6] pt-4">
              <button
                type="button"
                onClick={() => setSelectedRoom(null)}
                className="rounded-lg border border-[#E6E1D6] px-4 py-2 text-sm text-[#4E4A44] hover:bg-[#FAF8F5]"
              >
                Đóng
              </button>
            </div>
          </div>
        </Modal>
      )}

      {/* Popup thêm và chỉnh sửa phòng */}
      {showForm && (
        <Modal
          onClose={() => setShowForm(false)}
          title={editingRoom ? 'Chỉnh sửa phòng trọ' : 'Thêm phòng trọ mới'}
        >
          <form onSubmit={handleSubmit} className="space-y-4">
            <FormField label="Tên phòng trọ">
              <input
                name="title"
                value={formData.title}
                onChange={handleFormChange}
                required
                placeholder="Nhập tên phòng trọ"
                className="form-input"
              />
            </FormField>

            <FormField label="Tên chủ trọ">
              <input
                name="landlord_id"
                value={formData.landlord_id}
                onChange={handleFormChange}
                required
                placeholder="Nhập tên chủ trọ"
                className="form-input"
              />
            </FormField>

            <FormField label="Địa chỉ">
              <input
                name="address"
                value={formData.address}
                onChange={handleFormChange}
                required
                placeholder="Nhập địa chỉ phòng"
                className="form-input"
              />
            </FormField>

            <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
              <FormField label="Giá thuê (VNĐ/tháng)">
                <input
                  type="number"
                  name="price"
                  value={formData.price}
                  onChange={handleFormChange}
                  min="1"
                  required
                  placeholder="2500000"
                  className="form-input"
                />
              </FormField>

              <FormField label="Diện tích (m²)">
                <input
                  type="number"
                  name="area"
                  value={formData.area}
                  onChange={handleFormChange}
                  min="1"
                  required
                  placeholder="25"
                  className="form-input"
                />
              </FormField>

              <FormField label="Số người tối đa">
                <input
                  type="number"
                  name="maxPeople"
                  value={formData.maxPeople}
                  onChange={handleFormChange}
                  min="1"
                  required
                  placeholder="2"
                  className="form-input"
                />
              </FormField>
            </div>

            <FormField label="Trạng thái phòng">
              <select
                name="status"
                value={formData.status}
                onChange={handleFormChange}
                className="form-input"
              >
                <option value="available">Đang trống</option>
                <option value="held">Đã đặt cọc</option>
                <option value="rented">Đã cho thuê</option>
                <option value="hidden">Đã ẩn</option>
              </select>
            </FormField>

            <FormField label="Trạng thái duyệt">
              <select
                name="approvalStatus"
                value={formData.approvalStatus}
                onChange={handleFormChange}
                className="form-input"
              >
                <option value="pending">Chờ duyệt</option>
                <option value="approved">Đã duyệt</option>
                <option value="rejected">Từ chối</option>
              </select>
            </FormField>

            <FormField label="Mô tả phòng trọ">
              <textarea
                name="description"
                value={formData.description}
                onChange={handleFormChange}
                rows="3"
                placeholder="Nhập mô tả phòng trọ..."
                className="form-input resize-none"
              />
            </FormField>

            <div className="flex justify-end gap-3 border-t border-[#E6E1D6] pt-4">
              <button
                type="button"
                onClick={() => setShowForm(false)}
                className="rounded-lg border border-[#E6E1D6] px-4 py-2 text-sm text-[#4E4A44] hover:bg-[#FAF8F5]"
              >
                Hủy
              </button>

              <button
                type="submit"
                className="rounded-lg bg-[#C86D51] px-4 py-2 text-sm font-medium text-white hover:bg-[#B85D43]"
              >
                {editingRoom ? 'Lưu thay đổi' : 'Thêm phòng'}
              </button>
            </div>
          </form>
        </Modal>
      )}
    </AdminLayout>
  )
}

// Component thẻ thống kê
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

// Component cửa sổ popup dùng chung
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

// Component hiển thị từng thông tin chi tiết
function DetailItem({ label, value }) {
  return (
    <div>
      <p className="text-xs text-[#8A857D]">{label}</p>
      <p className="mt-1 text-sm font-medium text-charcoal">{value}</p>
    </div>
  )
}

// Component nhãn và ô nhập liệu
function FormField({ label, children }) {
  return (
    <label className="block space-y-1.5">
      <span className="text-sm font-medium text-[#4E4A44]">{label}</span>
      {children}
    </label>
  )
}

export default Rooms
