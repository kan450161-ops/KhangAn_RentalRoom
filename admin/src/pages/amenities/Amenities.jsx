// Import các hook React dùng để quản lý state và tối ưu dữ liệu
import { useMemo, useState } from 'react'

// Import các icon từ thư viện lucide-react
import {
  Search,
  Plus,
  Pencil,
  Trash2,
  X,
  Wifi,
  Wind,
  Car,
  Refrigerator,
  WashingMachine,
  CookingPot,
  Tv,
  ShieldCheck,
  Bath,
  Building2,
  CheckCircle2,
  XCircle,
  Eye,
} from 'lucide-react'

// Danh sách tiện ích ban đầu được sử dụng làm dữ liệu mẫu trên giao diện
const initialAmenities = [
  {
    id: 1,
    name: 'Wi-Fi',
    description: 'Có kết nối Internet không dây trong phòng.',
    status: 'active',
  },
  {
    id: 2,
    name: 'Máy lạnh',
    description: 'Phòng được trang bị máy điều hòa nhiệt độ.',
    status: 'active',
  },
  {
    id: 3,
    name: 'Chỗ để xe',
    description: 'Có khu vực gửi xe dành cho người thuê.',
    status: 'active',
  },
  {
    id: 4,
    name: 'Tủ lạnh',
    description: 'Phòng được trang bị tủ lạnh.',
    status: 'active',
  },
  {
    id: 5,
    name: 'Máy giặt',
    description: 'Có máy giặt sử dụng riêng hoặc chung.',
    status: 'active',
  },
  {
    id: 6,
    name: 'Nhà bếp',
    description: 'Có khu vực nấu ăn trong phòng.',
    status: 'inactive',
  },
  {
    id: 7,
    name: 'Tivi',
    description: 'Phòng được trang bị tivi.',
    status: 'active',
  },
  {
    id: 8,
    name: 'Nhà vệ sinh riêng',
    description: 'Phòng có nhà vệ sinh khép kín.',
    status: 'active',
  },
  {
    id: 9,
    name: 'Camera an ninh',
    description: 'Có hệ thống camera giám sát khu vực chung.',
    status: 'active',
  },
]

// Danh sách icon tương ứng với các tiện ích
const amenityIcons = [
  Wifi,
  Wind,
  Car,
  Refrigerator,
  WashingMachine,
  CookingPot,
  Tv,
  Bath,
  ShieldCheck,
]

// Lấy icon tương ứng dựa trên vị trí của tiện ích trong danh sách
function getAmenityIcon(index) {
  const Icon = amenityIcons[index % amenityIcons.length]
  return Icon
}

// Component hiển thị một ô thống kê
// title: tên thống kê
// value: giá trị thống kê
// icon: icon hiển thị
// color: màu nền của icon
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

// Component Modal dùng để tạo cửa sổ popup
// title: tiêu đề popup
// onClose: hàm đóng popup
// children: nội dung được hiển thị bên trong popup
function Modal({ title, onClose, children }) {
  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
      <div className="w-full max-w-lg rounded-xl bg-white shadow-xl">
        <div className="flex items-center justify-between border-b border-[#E6E1D6] px-6 py-4">
          <h2 className="text-lg font-semibold text-[#1F1F1D]">
            {title}
          </h2>

          {/* Nút đóng popup */}
          <button
            onClick={onClose}
            className="rounded-lg p-2 text-[#6E6A63] hover:bg-[#F5F2EB]"
          >
            <X size={19} />
          </button>
        </div>

        {/* Nội dung được truyền vào Modal */}
        <div className="p-6">{children}</div>
      </div>
    </div>
  )
}

// Component chính của trang quản lý tiện ích
function AmenitiesPage() {
  // State lưu danh sách tiện ích
  const [amenities, setAmenities] = useState(initialAmenities)

  // State lưu từ khóa tìm kiếm
  const [searchTerm, setSearchTerm] = useState('')

  // State lưu bộ lọc trạng thái
  const [statusFilter, setStatusFilter] = useState('all')

  // State điều khiển việc hiển thị form thêm/chỉnh sửa
  const [showForm, setShowForm] = useState(false)

  // State lưu tiện ích đang được chỉnh sửa
  const [editingAmenity, setEditingAmenity] = useState(null)

  // State lưu tiện ích đang được chọn để xem chi tiết
  const [selectedAmenity, setSelectedAmenity] = useState(null)

  // State lưu dữ liệu của form
  const [formData, setFormData] = useState({
    name: '',
    description: '',
    status: 'active',
  })

  // Đếm số lượng tiện ích đang được sử dụng
  const activeCount = amenities.filter(
    (item) => item.status === 'active',
  ).length

  // Đếm số lượng tiện ích đang ngừng sử dụng
  const inactiveCount = amenities.filter(
    (item) => item.status === 'inactive',
  ).length

  // Lọc danh sách tiện ích dựa trên từ khóa tìm kiếm và trạng thái
  const filteredAmenities = useMemo(() => {
    return amenities.filter((item) => {
      const keyword = searchTerm.toLowerCase()

      // Kiểm tra tên hoặc mô tả có chứa từ khóa tìm kiếm hay không
      const matchesSearch =
        item.name.toLowerCase().includes(keyword) ||
        item.description.toLowerCase().includes(keyword)

      // Kiểm tra trạng thái của tiện ích có phù hợp với bộ lọc hay không
      const matchesStatus =
        statusFilter === 'all' || item.status === statusFilter

      // Chỉ giữ lại tiện ích thỏa mãn cả điều kiện tìm kiếm và trạng thái
      return matchesSearch && matchesStatus
    })
  }, [amenities, searchTerm, statusFilter])

  // Mở form thêm tiện ích mới
  function openAddForm() {
    // Xóa thông tin tiện ích đang chỉnh sửa
    setEditingAmenity(null)

    // Reset dữ liệu form về trạng thái ban đầu
    setFormData({
      name: '',
      description: '',
      status: 'active',
    })

    // Hiển thị form
    setShowForm(true)
  }

  // Mở form chỉnh sửa một tiện ích
  function openEditForm(amenity) {
    // Lưu tiện ích đang được chỉnh sửa
    setEditingAmenity(amenity)

    // Đưa dữ liệu của tiện ích vào form
    setFormData({
      name: amenity.name,
      description: amenity.description,
      status: amenity.status,
    })

    // Hiển thị form
    setShowForm(true)
  }

  // Xử lý khi người dùng submit form thêm hoặc chỉnh sửa
  function handleSubmit(event) {
    // Ngăn form reload lại trang
    event.preventDefault()

    // Loại bỏ khoảng trắng thừa ở tên tiện ích
    const name = formData.name.trim()

    // Loại bỏ khoảng trắng thừa ở mô tả
    const description = formData.description.trim()

    // Kiểm tra tên tiện ích có được nhập hay chưa
    if (!name) {
      alert('Vui lòng nhập tên tiện ích.')
      return
    }

    // Kiểm tra tiện ích có bị trùng tên hay không
    const isDuplicate = amenities.some(
      (item) =>
        item.name.toLowerCase() === name.toLowerCase() &&
        item.id !== editingAmenity?.id,
    )

    // Nếu đã tồn tại tiện ích cùng tên thì thông báo lỗi
    if (isDuplicate) {
      alert('Tiện ích này đã tồn tại.')
      return
    }

    // Nếu đang chỉnh sửa tiện ích
    if (editingAmenity) {
      // Cập nhật lại tiện ích trong danh sách
      setAmenities((current) =>
        current.map((item) =>
          item.id === editingAmenity.id
            ? { ...item, name, description, status: formData.status }
            : item,
        ),
      )

      // Thông báo cập nhật thành công
      alert('Cập nhật tiện ích thành công.')
    } else {
      // Tạo một tiện ích mới
      const newAmenity = {
        id: Date.now(),
        name,
        description,
        status: formData.status,
      }

      // Thêm tiện ích mới vào đầu danh sách
      setAmenities((current) => [newAmenity, ...current])

      // Thông báo thêm thành công
      alert('Thêm tiện ích thành công.')
    }

    // Đóng form sau khi xử lý
    setShowForm(false)
  }

  // Xử lý xóa một tiện ích
  function deleteAmenity(amenity) {
    // Hiển thị hộp thoại xác nhận trước khi xóa
    const confirmed = window.confirm(
      `Bạn có chắc chắn muốn xóa tiện ích "${amenity.name}" không?`,
    )

    // Nếu người dùng không xác nhận thì dừng xử lý
    if (!confirmed) return

    // Xóa tiện ích khỏi danh sách
    setAmenities((current) =>
      current.filter((item) => item.id !== amenity.id),
    )

    // Nếu tiện ích đang được xem chi tiết thì đóng popup chi tiết
    if (selectedAmenity?.id === amenity.id) {
      setSelectedAmenity(null)
    }
  }

  // Chuyển đổi trạng thái của tiện ích
  function toggleStatus(amenity) {
    // Nếu đang active thì chuyển sang inactive và ngược lại
    const nextStatus =
      amenity.status === 'active' ? 'inactive' : 'active'

    // Cập nhật trạng thái tiện ích
    setAmenities((current) =>
      current.map((item) =>
        item.id === amenity.id
          ? { ...item, status: nextStatus }
          : item,
      ),
    )
  }

  return (
    <div className="space-y-6">
      {/* Tiêu đề trang */}
      <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
          <h1 className="text-2xl font-semibold text-[#1F1F1D]">
            Quản lý tiện ích
          </h1>
          <p className="mt-1 text-sm text-[#6E6A63]">
            Quản lý các tiện ích được cung cấp tại phòng trọ.
          </p>
        </div>

        {/* Nút mở form thêm tiện ích */}
        <button
          onClick={openAddForm}
          className="flex items-center justify-center gap-2 rounded-lg bg-[#C86D51] px-4 py-2.5 text-sm font-medium text-white transition hover:bg-[#B75C43]"
        >
          <Plus size={18} />
          Thêm tiện ích
        </button>
      </div>

      {/* Thống kê */}
      <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
        {/* Thống kê tổng số tiện ích */}
        <StatCard
          title="Tổng tiện ích"
          value={amenities.length}
          icon={Building2}
          color="#F5E9DF"
        />

        {/* Thống kê tiện ích đang sử dụng */}
        <StatCard
          title="Đang sử dụng"
          value={activeCount}
          icon={CheckCircle2}
          color="#E7EFE5"
        />

        {/* Thống kê tiện ích ngừng sử dụng */}
        <StatCard
          title="Ngừng sử dụng"
          value={inactiveCount}
          icon={XCircle}
          color="#F4E8E4"
        />
      </div>

      {/* Bộ lọc */}
      <div className="rounded-xl border border-[#E6E1D6] bg-white p-4">
        <div className="flex flex-col gap-3 md:flex-row">
          {/* Ô tìm kiếm tiện ích */}
          <div className="relative flex-1">
            <Search
              size={18}
              className="absolute left-3 top-1/2 -translate-y-1/2 text-[#9A958B]"
            />

            <input
              type="text"
              placeholder="Tìm kiếm tên hoặc mô tả tiện ích..."
              value={searchTerm}
              onChange={(event) => setSearchTerm(event.target.value)}
                className="w-full rounded-lg border border-[#E6E1D6] py-2.5 pl-10 pr-3 text-sm outline-none focus:border-[#C86D51]"
            />
          </div>

          {/* Bộ lọc theo trạng thái */}
          <select
            value={statusFilter}
            onChange={(event) => setStatusFilter(event.target.value)}
            className="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
          >
            <option value="all">Tất cả trạng thái</option>
            <option value="active">Đang sử dụng</option>
            <option value="inactive">Ngừng sử dụng</option>
          </select>
        </div>
      </div>

      {/* Bảng tiện ích */}
      <div className="overflow-hidden rounded-xl border border-[#E6E1D6] bg-white">
        <div className="border-b border-[#E6E1D6] px-5 py-4">
          <h2 className="font-semibold text-[#1F1F1D]">
            Danh sách tiện ích
          </h2>
          <p className="mt-1 text-sm text-[#6E6A63]">
            Hiển thị {filteredAmenities.length} / {amenities.length} tiện ích
          </p>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full min-w-[750px] text-left text-sm">
            <thead className="bg-[#FAF8F5] text-[#6E6A63]">
              <tr>
                <th className="px-5 py-3 font-medium">Tiện ích</th>
                <th className="px-5 py-3 font-medium">Mô tả</th>
                <th className="px-5 py-3 font-medium">Trạng thái</th>
                <th className="px-5 py-3 text-right font-medium">Thao tác</th>
              </tr>
            </thead>

            {/* Hiển thị từng tiện ích trong danh sách */}
            <tbody className="divide-y divide-[#E6E1D6]">
              {filteredAmenities.map((amenity, index) => {
                // Lấy icon tương ứng với tiện ích
                const Icon = getAmenityIcon(index)

                return (
                  <tr
                    key={amenity.id}
                    className="transition hover:bg-[#FAF8F5]"
                  >
                    {/* Tên tiện ích */}
                    <td className="px-5 py-4">
                      <div className="flex items-center gap-3">
                        <div className="rounded-lg bg-[#F5F2EB] p-2.5">
                          <Icon size={19} className="text-[#8A6657]" />
                        </div>

                        <span className="font-medium text-[#1F1F1D]">
                          {amenity.name}
                        </span>
                      </div>
                    </td>

                    {/* Mô tả tiện ích */}
                    <td className="max-w-xs px-5 py-4 text-[#6E6A63]">
                      {amenity.description || 'Chưa có mô tả'}
                    </td>

                    {/* Hiển thị trạng thái */}
                    <td className="px-5 py-4">
                      {amenity.status === 'active' ? (
                        <span className="rounded-full bg-[#E7EFE5] px-3 py-1 text-xs font-medium text-[#557253]">
                          Đang sử dụng
                        </span>
                      ) : (
                        <span className="rounded-full bg-[#F1ECE7] px-3 py-1 text-xs font-medium text-[#81776D]">
                          Ngừng sử dụng
                        </span>
                      )}
                    </td>

                    {/* Các nút thao tác */}
                    <td className="px-5 py-4">
                      <div className="flex justify-end gap-1">
                        {/* Nút xem chi tiết */}
                        <button
                          onClick={() => setSelectedAmenity(amenity)}
                          title="Xem chi tiết"
                          className="rounded-lg p-2 text-[#6E6A63] hover:bg-[#F5F2EB]"
                        >
                          <Eye size={17} />
                        </button>

                        {/* Nút chỉnh sửa */}
                        <button
                          onClick={() => openEditForm(amenity)}
                          title="Chỉnh sửa"
                          className="rounded-lg p-2 text-[#8A6657] hover:bg-[#F5F2EB]"
                        >
                          <Pencil size={17} />
                        </button>

                        {/* Nút thay đổi trạng thái */}
                        <button
                          onClick={() => toggleStatus(amenity)}
                          title={
                            amenity.status === 'active'
                              ? 'Ngừng sử dụng'
                              : 'Kích hoạt'
                          }
                          className="rounded-lg p-2 text-[#557253] hover:bg-[#E7EFE5]"
                        >
                          {amenity.status === 'active' ? (
                            <XCircle size={17} />
                          ) : (
                            <CheckCircle2 size={17} />
                          )}
                        </button>

                        {/* Nút xóa tiện ích */}
                        <button
                          onClick={() => deleteAmenity(amenity)}
                          title="Xóa"
                          className="rounded-lg p-2 text-[#C86D51] hover:bg-[#F8EAE5]"
                        >
                          <Trash2 size={17} />
                        </button>
                      </div>
                    </td>
                  </tr>
                )
              })}

              {/* Hiển thị thông báo khi không có kết quả */}
              {filteredAmenities.length === 0 && (
                <tr>
                  <td
                    colSpan="4"
                    className="px-5 py-12 text-center text-[#9A958B]"
                  >
                    Không tìm thấy tiện ích phù hợp.
                  </td>
                </tr>
              )}
            </tbody>
          </table>
        </div>
      </div>

      {/* Form thêm / chỉnh sửa */}
      {showForm && (
        <Modal
          title={editingAmenity ? 'Chỉnh sửa tiện ích' : 'Thêm tiện ích mới'}
          onClose={() => setShowForm(false)}
        >
          <form onSubmit={handleSubmit} className="space-y-4">
            {/* Nhập tên tiện ích */}
            <div>
              <label className="mb-2 block text-sm font-medium text-[#1F1F1D]">
                Tên tiện ích <span className="text-red-500">*</span>
              </label>

              <input
                type="text"
                value={formData.name}
                onChange={(event) =>
                  setFormData({ ...formData, name: event.target.value })
                }
                placeholder="Ví dụ: Máy lạnh, Wi-Fi..."
                className="form-input"
                required
              />
            </div>

            {/* Nhập mô tả tiện ích */}
            <div>
              <label className="mb-2 block text-sm font-medium text-[#1F1F1D]">
                Mô tả
              </label>

              <textarea
                value={formData.description}
                onChange={(event) =>
                  setFormData({
                    ...formData,
                    description: event.target.value,
                  })
                }
                placeholder="Nhập mô tả tiện ích..."
                rows="3"
                className="form-input resize-none"
              />
            </div>

            {/* Chọn trạng thái tiện ích */}
            <div>
              <label className="mb-2 block text-sm font-medium text-[#1F1F1D]">
                Trạng thái
              </label>

              <select
                value={formData.status}
                onChange={(event) =>
                  setFormData({ ...formData, status: event.target.value })
                }
                className="form-input"
              >
                <option value="active">Đang sử dụng</option>
                <option value="inactive">Ngừng sử dụng</option>
              </select>
            </div>

            {/* Nút hủy và lưu */}
            <div className="flex justify-end gap-3 border-t border-[#E6E1D6] pt-4">
              <button
                type="button"
                onClick={() => setShowForm(false)}
                className="rounded-lg border border-[#E6E1D6] px-4 py-2 text-sm text-[#6E6A63] hover:bg-[#FAF8F5]"
              >
                Hủy
              </button>

              <button
                type="submit"
                className="rounded-lg bg-[#C86D51] px-5 py-2 text-sm font-medium text-white hover:bg-[#B75C43]"
              >
                {editingAmenity ? 'Lưu thay đổi' : 'Thêm tiện ích'}
              </button>
            </div>
          </form>
        </Modal>
      )}

      {/* Chi tiết tiện ích */}
      {selectedAmenity && (
        <Modal
          title="Chi tiết tiện ích"
          onClose={() => setSelectedAmenity(null)}
        >
          <div className="space-y-4">
            {/* Hiển thị tên tiện ích */}
            <div>
              <p className="text-sm text-[#6E6A63]">Tên tiện ích</p>
              <p className="mt-1 font-medium text-[#1F1F1D]">
                {selectedAmenity.name}
              </p>
            </div>

            {/* Hiển thị mô tả tiện ích */}
            <div>
              <p className="text-sm text-[#6E6A63]">Mô tả</p>
              <p className="mt-1 text-[#1F1F1D]">
                {selectedAmenity.description || 'Chưa có mô tả'}
              </p>
            </div>

            {/* Hiển thị trạng thái tiện ích */}
            <div>
              <p className="text-sm text-[#6E6A63]">Trạng thái</p>
              <p className="mt-1 font-medium text-[#1F1F1D]">
                {selectedAmenity.status === 'active'
                  ? 'Đang sử dụng'
                  : 'Ngừng sử dụng'}
              </p>
            </div>

            {/* Nút đóng popup chi tiết */}
            <div className="flex justify-end border-t border-[#E6E1D6] pt-4">
              <button
                onClick={() => setSelectedAmenity(null)}
                className="rounded-lg bg-[#C86D51] px-5 py-2 text-sm font-medium text-white hover:bg-[#B75C43]"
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

// Export component để sử dụng ở các file khác
export default AmenitiesPage