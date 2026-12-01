
import { useMemo, useState } from 'react'
import {
  Search,
  Bell,
  Send,
  FileText,
  Users,
  UserRound,
  House,
  CalendarDays,
  Wallet,
  Settings,
  Eye,
  Pencil,
  Trash2,
  Plus,
  X,
//   Clock3,
  CheckCircle2,
  MessageSquare,
} from 'lucide-react'

const initialNotifications = [
  {
    id: 'TB001',
    title: 'Chào mừng đến với KhangAn RentalRoom',
    message:
      'Chào mừng bạn đến với nền tảng tìm kiếm và đặt phòng trọ. Chúc bạn có trải nghiệm tốt khi sử dụng hệ thống.',
    type: 'system',
    audience: 'all',
    status: 'sent',
    createdAt: '2026-11-20',
    recipientCount: 120,
  },
  {
    id: 'TB002',
    title: 'Thông báo duyệt phòng trọ',
    message:
      'Tin đăng phòng trọ của bạn đã được quản trị viên kiểm duyệt và chấp nhận. Phòng hiện đã được hiển thị trên hệ thống.',
    type: 'room',
    audience: 'landlords',
    status: 'sent',
    createdAt: '2026-11-21',
    recipientCount: 35,
  },
  {
    id: 'TB003',
    title: 'Nhắc nhở lịch xem phòng',
    message:
      'Bạn có lịch hẹn xem phòng sắp tới. Vui lòng kiểm tra lại thời gian và địa điểm với chủ trọ.',
    type: 'appointment',
    audience: 'tenants',
    status: 'sent',
    createdAt: '2026-11-22',
    recipientCount: 48,
  },
  {
    id: 'TB004',
    title: 'Cập nhật yêu cầu thuê phòng',
    message:
      'Yêu cầu thuê phòng của bạn đã được chủ trọ tiếp nhận. Vui lòng theo dõi trạng thái trong ứng dụng.',
    type: 'rental',
    audience: 'tenants',
    status: 'draft',
    createdAt: '2026-11-25',
    recipientCount: 0,
  },
  {
    id: 'TB005',
    title: 'Thông báo xác nhận đặt cọc',
    message:
      'Khoản đặt cọc của bạn đã được xác nhận. Vui lòng liên hệ chủ trọ để trao đổi các bước tiếp theo.',
    type: 'deposit',
    audience: 'tenants',
    status: 'sent',
    createdAt: '2026-11-26',
    recipientCount: 27,
  },
  {
    id: 'TB006',
    title: 'Thông báo bảo trì hệ thống',
    message:
      'Hệ thống có thể tạm thời gián đoạn trong thời gian bảo trì. Mong người dùng thông cảm.',
    type: 'system',
    audience: 'all',
    status: 'draft',
    createdAt: '2026-11-27',
    recipientCount: 0,
  },
]

const typeOptions = [
  { value: 'system', label: 'Hệ thống' },
  { value: 'room', label: 'Phòng trọ' },
  { value: 'appointment', label: 'Lịch xem phòng' },
  { value: 'rental', label: 'Yêu cầu thuê' },
  { value: 'deposit', label: 'Đặt cọc' },
]

const audienceOptions = [
  { value: 'all', label: 'Tất cả người dùng' },
  { value: 'tenants', label: 'Người thuê' },
  { value: 'landlords', label: 'Chủ trọ' },
]

const statusOptions = [
  { value: 'all', label: 'Tất cả trạng thái' },
  { value: 'draft', label: 'Bản nháp' },
  { value: 'sent', label: 'Đã gửi' },
]

const typeLabels = {
  system: 'Hệ thống',
  room: 'Phòng trọ',
  appointment: 'Lịch xem phòng',
  rental: 'Yêu cầu thuê',
  deposit: 'Đặt cọc',
}

const audienceLabels = {
  all: 'Tất cả người dùng',
  tenants: 'Người thuê',
  landlords: 'Chủ trọ',
}

const statusLabels = {
  draft: 'Bản nháp',
  sent: 'Đã gửi',
}

const statusStyles = {
  draft: 'bg-amber-50 text-amber-700',
  sent: 'bg-green-50 text-green-700',
}

function formatDate(value) {
  if (!value) return 'Chưa có'

  const [year, month, day] = value.split('-')
  return `${day}/${month}/${year}`
}

function getTypeIcon(type) {
  const icons = {
    system: Settings,
    room: House,
    appointment: CalendarDays,
    rental: FileText,
    deposit: Wallet,
  }

  return icons[type] || Bell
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
      <div className={`max-h-[90vh] w-full ${width} overflow-y-auto rounded-xl bg-white shadow-xl`}>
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

const emptyForm = {
  title: '',
  message: '',
  type: 'system',
  audience: 'all',
}

function NotificationsPage() {
  const [notifications, setNotifications] = useState(initialNotifications)
  const [searchTerm, setSearchTerm] = useState('')
  const [statusFilter, setStatusFilter] = useState('all')
  const [typeFilter, setTypeFilter] = useState('all')

  const [showForm, setShowForm] = useState(false)
  const [editingNotification, setEditingNotification] = useState(null)
  const [formData, setFormData] = useState(emptyForm)
  const [selectedNotification, setSelectedNotification] = useState(null)

  // Tìm kiếm và lọc thông báo
  const filteredNotifications = useMemo(() => {
    return notifications.filter((notification) => {
      const keyword = searchTerm.toLowerCase().trim()

      const matchesSearch =
        notification.id.toLowerCase().includes(keyword) ||
        notification.title.toLowerCase().includes(keyword) ||
        notification.message.toLowerCase().includes(keyword)

      const matchesStatus =
        statusFilter === 'all' ||
        notification.status === statusFilter

      const matchesType =
        typeFilter === 'all' ||
        notification.type === typeFilter

      return matchesSearch && matchesStatus && matchesType
    })
  }, [notifications, searchTerm, statusFilter, typeFilter])

  // Thống kê
  const statistics = useMemo(() => ({
    total: notifications.length,
    draft: notifications.filter((item) => item.status === 'draft').length,
    sent: notifications.filter((item) => item.status === 'sent').length,
  }), [notifications])

  // Mở form thêm thông báo
  const openCreateForm = () => {
    setEditingNotification(null)
    setFormData(emptyForm)
    setShowForm(true)
  }

  // Mở form chỉnh sửa bản nháp
  const openEditForm = (notification) => {
    setEditingNotification(notification)
    setFormData({
      title: notification.title,
      message: notification.message,
      type: notification.type,
      audience: notification.audience,
    })
    setShowForm(true)
  }

  // Lưu thông báo
  const handleSubmit = (e) => {
    e.preventDefault()

    if (!formData.title.trim() || !formData.message.trim()) {
      alert('Vui lòng nhập đầy đủ tiêu đề và nội dung thông báo.')
      return
    }

    if (editingNotification) {
      setNotifications((prev) =>
        prev.map((item) =>
          item.id === editingNotification.id
            ? { ...item, ...formData }
            : item,
        ),
      )
    } else {
      const newNotification = {
        id: `TB${String(Date.now()).slice(-6)}`,
        ...formData,
        status: 'draft',
        createdAt: new Date().toISOString().slice(0, 10),
        recipientCount: 0,
      }

      setNotifications((prev) => [newNotification, ...prev])
    }

    setShowForm(false)
    setEditingNotification(null)
    setFormData(emptyForm)
  }

  // Gửi thông báo
  const sendNotification = (notification) => {
    const confirmed = window.confirm(
      `Bạn có chắc chắn muốn gửi thông báo "${notification.title}" đến ${audienceLabels[notification.audience]}?`,
    )

    if (!confirmed) return

    // Mô phỏng số người nhận, chưa kết nối người dùng thật
    const simulatedRecipients =
      notification.audience === 'all'
        ? 120
        : notification.audience === 'tenants'
          ? 85
          : 35

    const updatedNotification = {
      ...notification,
      status: 'sent',
      recipientCount: simulatedRecipients,
    }

    setNotifications((prev) =>
      prev.map((item) =>
        item.id === notification.id ? updatedNotification : item,
      ),
    )

    if (selectedNotification?.id === notification.id) {
      setSelectedNotification(updatedNotification)
    }
  }

  // Xóa bản nháp
  const deleteNotification = (notification) => {
    if (notification.status !== 'draft') return

    const confirmed = window.confirm(
      `Bạn có chắc chắn muốn xóa bản nháp "${notification.title}"?`,
    )

    if (!confirmed) return

    setNotifications((prev) =>
      prev.filter((item) => item.id !== notification.id),
    )

    if (selectedNotification?.id === notification.id) {
      setSelectedNotification(null)
    }
  }

  return (
    <div className="space-y-6">
      {/* Tiêu đề và nút thêm */}
      <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h1 className="text-2xl font-semibold text-[#1F1F1D]">
            Quản lý thông báo
          </h1>

          <p className="mt-1 text-sm text-[#6E6A63]">
            Tạo, theo dõi và quản lý thông báo gửi đến người dùng.
          </p>
        </div>

        <button
          onClick={openCreateForm}
          className="flex items-center justify-center gap-2 rounded-lg bg-[#C86D51] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#B85D43]"
        >
          <Plus size={18} />
          Thêm thông báo
        </button>
      </div>

      {/* Thống kê */}
      <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <StatCard
          title="Tổng thông báo"
          value={statistics.total}
          icon={Bell}
          color="bg-[#F5F2EB] text-[#8A735B]"
        />

        <StatCard
          title="Bản nháp"
          value={statistics.draft}
          icon={FileText}
          color="bg-amber-50 text-amber-600"
        />

        <StatCard
          title="Đã gửi"
          value={statistics.sent}
          icon={CheckCircle2}
          color="bg-green-50 text-green-600"
        />
      </div>

      {/* Tìm kiếm và bộ lọc */}
      <div className="flex flex-col gap-3 rounded-xl border border-[#E6E1D6] bg-white p-4 lg:flex-row">
        <div className="relative flex-1">
          <Search
            size={18}
            className="absolute left-3 top-1/2 -translate-y-1/2 text-[#9A958B]"
          />

          <input
            type="text"
            value={searchTerm}
            onChange={(e) => setSearchTerm(e.target.value)}
            placeholder="Tìm mã, tiêu đề hoặc nội dung thông báo..."
            className="w-full rounded-lg border border-[#E6E1D6] py-2.5 pl-10 pr-3 text-sm outline-none focus:border-[#C86D51]"
          />
        </div>

        <select
          value={typeFilter}
          onChange={(e) => setTypeFilter(e.target.value)}
          className="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
        >
          <option value="all">Tất cả loại thông báo</option>
          {typeOptions.map((option) => (
            <option key={option.value} value={option.value}>
              {option.label}
            </option>
          ))}
        </select>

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

      {/* Bảng thông báo */}
      <div className="overflow-hidden rounded-xl border border-[#E6E1D6] bg-white">
        <div className="flex items-center justify-between border-b border-[#E6E1D6] px-5 py-4">
          <h2 className="font-semibold text-[#1F1F1D]">
            Danh sách thông báo
          </h2>

          <span className="text-sm text-[#6E6A63]">
            {filteredNotifications.length} kết quả
          </span>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full min-w-[1100px] text-left text-sm">
            <thead className="bg-[#FAF8F5] text-xs uppercase text-[#6E6A63]">
              <tr>
                <th className="px-5 py-4 font-medium">Mã thông báo</th>
                <th className="px-5 py-4 font-medium">Tiêu đề</th>
                <th className="px-5 py-4 font-medium">Loại</th>
                <th className="px-5 py-4 font-medium">Người nhận</th>
                <th className="px-5 py-4 font-medium">Ngày tạo</th>
                <th className="px-5 py-4 font-medium">Trạng thái</th>
                <th className="px-5 py-4 text-center font-medium">Thao tác</th>
              </tr>
            </thead>

            <tbody className="divide-y divide-[#E6E1D6]">
              {filteredNotifications.map((notification) => {
                const TypeIcon = getTypeIcon(notification.type)

                return (
                  <tr key={notification.id} className="hover:bg-[#FAF8F5]">
                    <td className="px-5 py-4 font-medium text-[#C86D51]">
                      {notification.id}
                    </td>

                    <td className="px-5 py-4">
                      <p className="max-w-[250px] font-medium text-[#1F1F1D]">
                        {notification.title}
                      </p>

                      <p className="mt-1 max-w-[250px] truncate text-xs text-[#8A857C]">
                        {notification.message}
                      </p>
                    </td>

                    <td className="px-5 py-4">
                      <div className="flex items-center gap-2 text-[#6E6A63]">
                        <TypeIcon size={16} />
                        {typeLabels[notification.type]}
                      </div>
                    </td>

                    <td className="px-5 py-4 text-[#6E6A63]">
                      {audienceLabels[notification.audience]}
                    </td>

                    <td className="px-5 py-4 text-[#6E6A63]">
                      {formatDate(notification.createdAt)}
                    </td>

                    <td className="px-5 py-4">
                      <span
                        className={`rounded-full px-3 py-1 text-xs font-medium ${statusStyles[notification.status]}`}
                      >
                        {statusLabels[notification.status]}
                      </span>
                    </td>

                    <td className="px-5 py-4">
                      <div className="flex items-center justify-center gap-1">
                        <button
                          onClick={() => setSelectedNotification(notification)}
                          title="Xem chi tiết"
                          className="rounded-lg p-2 text-[#6E6A63] hover:bg-[#F5F2EB]"
                        >
                          <Eye size={17} />
                        </button>

                        {notification.status === 'draft' && (
                          <>
                            <button
                              onClick={() => openEditForm(notification)}
                              title="Chỉnh sửa"
                              className="rounded-lg p-2 text-[#6E6A63] hover:bg-[#F5F2EB] hover:text-[#C86D51]"
                            >
                              <Pencil size={17} />
                            </button>

                            <button
                              onClick={() => sendNotification(notification)}
                              title="Gửi thông báo"
                              className="rounded-lg p-2 text-green-700 hover:bg-green-50"
                            >
                              <Send size={17} />
                            </button>

                            <button
                              onClick={() => deleteNotification(notification)}
                              title="Xóa bản nháp"
                              className="rounded-lg p-2 text-red-600 hover:bg-red-50"
                            >
                              <Trash2 size={17} />
                            </button>
                          </>
                        )}
                      </div>
                    </td>
                  </tr>
                )
              })}

              {filteredNotifications.length === 0 && (
                <tr>
                  <td
                    colSpan="7"
                    className="px-5 py-12 text-center text-[#8A857C]"
                  >
                    Không tìm thấy thông báo phù hợp.
                  </td>
                </tr>
              )}
            </tbody>
          </table>
        </div>
      </div>

      {/* Form thêm và chỉnh sửa */}
      {showForm && (
        <Modal
          title={
            editingNotification
              ? 'Chỉnh sửa thông báo'
              : 'Thêm thông báo mới'
          }
          onClose={() => setShowForm(false)}
        >
          <form onSubmit={handleSubmit} className="space-y-4">
            <div>
              <label className="mb-2 block text-sm font-medium text-[#1F1F1D]">
                Tiêu đề thông báo *
              </label>

              <input
                type="text"
                value={formData.title}
                onChange={(e) =>
                  setFormData({ ...formData, title: e.target.value })
                }
                placeholder="Nhập tiêu đề thông báo"
                className="form-input"
                maxLength={150}
                required
              />
            </div>

            <div>
              <label className="mb-2 block text-sm font-medium text-[#1F1F1D]">
                Loại thông báo *
              </label>

              <select
                value={formData.type}
                onChange={(e) =>
                  setFormData({ ...formData, type: e.target.value })
                }
                className="form-input"
              >
                {typeOptions.map((option) => (
                  <option key={option.value} value={option.value}>
                    {option.label}
                  </option>
                ))}
              </select>
            </div>

            <div>
              <label className="mb-2 block text-sm font-medium text-[#1F1F1D]">
                Đối tượng nhận *
              </label>

              <select
                value={formData.audience}
                onChange={(e) =>
                  setFormData({ ...formData, audience: e.target.value })
                }
                className="form-input"
              >
                {audienceOptions.map((option) => (
                  <option key={option.value} value={option.value}>
                    {option.label}
                  </option>
                ))}
              </select>
            </div>

            <div>
              <label className="mb-2 block text-sm font-medium text-[#1F1F1D]">
                Nội dung thông báo *
              </label>

              <textarea
                value={formData.message}
                onChange={(e) =>
                  setFormData({ ...formData, message: e.target.value })
                }
                placeholder="Nhập nội dung thông báo..."
                className="form-input min-h-32 resize-y"
                maxLength={1000}
                required
              />

              <p className="mt-1 text-right text-xs text-[#8A857C]">
                {formData.message.length}/1000 ký tự
              </p>
            </div>

            <div className="flex flex-col gap-2 border-t border-[#E6E1D6] pt-4 sm:flex-row sm:justify-end">
              <button
                type="button"
                onClick={() => setShowForm(false)}
                className="rounded-lg border border-[#E6E1D6] px-4 py-2.5 text-sm font-medium text-[#6E6A63] hover:bg-[#FAF8F5]"
              >
                Hủy
              </button>

              <button
                type="submit"
                className="flex items-center justify-center gap-2 rounded-lg bg-[#C86D51] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#B85D43]"
              >
                <FileText size={16} />
                {editingNotification ? 'Lưu thay đổi' : 'Lưu bản nháp'}
              </button>
            </div>
          </form>
        </Modal>
      )}

      {/* Chi tiết thông báo */}
      {selectedNotification && (
        <Modal
          title={`Chi tiết thông báo ${selectedNotification.id}`}
          onClose={() => setSelectedNotification(null)}
        >
          <div className="space-y-5">
            <div className="rounded-xl bg-[#FAF8F5] p-4">
              <div className="flex items-center gap-2 text-[#C86D51]">
                <Bell size={19} />
                <span className="text-xs font-medium">
                  {typeLabels[selectedNotification.type]}
                </span>
              </div>

              <h3 className="mt-3 text-lg font-semibold text-[#1F1F1D]">
                {selectedNotification.title}
              </h3>

              <p className="mt-2 whitespace-pre-line text-sm leading-6 text-[#6E6A63]">
                {selectedNotification.message}
              </p>

              <span
                className={`mt-4 inline-block rounded-full px-3 py-1 text-xs font-medium ${statusStyles[selectedNotification.status]}`}
              >
                {statusLabels[selectedNotification.status]}
              </span>
            </div>

            <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
              <DetailItem
                label="Mã thông báo"
                value={selectedNotification.id}
                icon={MessageSquare}
              />

              <DetailItem
                label="Đối tượng nhận"
                value={audienceLabels[selectedNotification.audience]}
                icon={Users}
              />

              <DetailItem
                label="Ngày tạo"
                value={formatDate(selectedNotification.createdAt)}
                icon={CalendarDays}
              />

              <DetailItem
                label="Số người nhận (mô phỏng)"
                value={selectedNotification.recipientCount}
                icon={UserRound}
              />
            </div>

            {selectedNotification.status === 'draft' && (
              <div className="flex flex-col gap-2 border-t border-[#E6E1D6] pt-4 sm:flex-row sm:justify-end">
                <button
                  onClick={() => {
                    openEditForm(selectedNotification)
                    setSelectedNotification(null)
                  }}
                  className="flex items-center justify-center gap-2 rounded-lg border border-[#E6E1D6] px-4 py-2.5 text-sm font-medium text-[#6E6A63] hover:bg-[#FAF8F5]"
                >
                  <Pencil size={16} />
                  Chỉnh sửa
                </button>

                <button
                  onClick={() => sendNotification(selectedNotification)}
                  className="flex items-center justify-center gap-2 rounded-lg bg-[#C86D51] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#B85D43]"
                >
                  <Send size={16} />
                  Gửi thông báo
                </button>
              </div>
            )}
          </div>
        </Modal>
      )}
    </div>
  )
}

export default NotificationsPage
