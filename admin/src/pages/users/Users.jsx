
import { useMemo, useState } from 'react'
import {
  Search,
  Plus,
  Users,
  UserRound,
  House,
  Trash2,
  Eye,
  Lock,
  Unlock,
  X,
  Pencil,
} from 'lucide-react'

import AdminLayout from '../../components/layout/AdminLayout'
import ApiErrorBanner from '../../components/ApiErrorBanner'
import useApiCollection from '../../hooks/useApiCollection'
import { createRecord, deleteRecord, getApiError, patchRecord, updateRecord } from '../../lib/api'

const roleLabels = {
  tenant: 'Người thuê',
  landlord: 'Chủ trọ',
  admin: 'Quản trị viên',
}

const roleValues = Object.fromEntries(
  Object.entries(roleLabels).map(([value, label]) => [label, value]),
)

const statusLabels = { active: 'Hoạt động', locked: 'Đã khóa' }

function mapUser(user) {
  return {
    ...user,
    role: roleLabels[user.role] || user.role,
    status: statusLabels[user.status] || user.status,
    date: user.created_at
      ? new Date(user.created_at).toLocaleDateString('vi-VN')
      : '',
  }
}

function UsersPage() {
  const { items, error: apiError, setError: setApiError, reload: loadUsers } = useApiCollection('/admin/users')
  const [search, setSearch] = useState('')
  const [roleFilter, setRoleFilter] = useState('Tất cả')
  const [statusFilter, setStatusFilter] = useState('Tất cả')
  const [selectedUser, setSelectedUser] = useState(null)
  const [showAddForm, setShowAddForm] = useState(false)
  const [editingUser, setEditingUser] = useState(null)

  const users = items.map(mapUser)


  const filteredUsers = useMemo(() => {
    return users.filter((user) => {
      const keyword = search.toLowerCase().trim()

      const matchesSearch =
        user.name.toLowerCase().includes(keyword) ||
        user.email.toLowerCase().includes(keyword) ||
        user.phone.includes(keyword)

      const matchesRole =
        roleFilter === 'Tất cả' || user.role === roleFilter

      const matchesStatus =
        statusFilter === 'Tất cả' || user.status === statusFilter

      return matchesSearch && matchesRole && matchesStatus
    })
  }, [users, search, roleFilter, statusFilter])

  const toggleStatus = async (id) => {
    try {
      await patchRecord(`/admin/users/${id}/toggle-status`)
      await loadUsers()
    } catch (error) {
      setApiError(getApiError(error))
    }
  }

  const deleteUser = async (user) => {
    const confirmDelete = window.confirm(
      `Bạn có chắc chắn muốn xóa người dùng "${user.name}" không?`
    )

    if (!confirmDelete) return

    try {
      await deleteRecord(`/admin/users/${user.id}`)
      await loadUsers()
    } catch (error) {
      setApiError(getApiError(error))
    }
  }

  const totalTenants = users.filter((u) => u.role === 'Người thuê').length
  const totalLandlords = users.filter((u) => u.role === 'Chủ trọ').length
  const activeUsers = users.filter((u) => u.status === 'Hoạt động').length

  return (
    <AdminLayout
      title="Quản lý người dùng"
      subtitle="Theo dõi và quản lý tài khoản người dùng trên hệ thống."
    >
      <div className="space-y-6">
        <ApiErrorBanner error={apiError} />
        {/* Thống kê */}
        <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
          <StatBox title="Tổng người dùng" value={users.length} icon={Users} />
          <StatBox title="Người thuê" value={totalTenants} icon={UserRound} />
          <StatBox title="Chủ trọ" value={totalLandlords} icon={House} />
          <StatBox title="Đang hoạt động" value={activeUsers} icon={Users} />
        </div>

        {/* Danh sách */}
        <div className="rounded-xl border border-[#E6E1D6] bg-white">
          <div className="flex flex-col justify-between gap-4 border-b border-[#E6E1D6] p-5 lg:flex-row lg:items-center">
            <div>
              <h2 className="font-heading text-lg font-semibold">
                Danh sách người dùng
              </h2>
              <p className="mt-1 text-sm text-[#6E6A63]">
                Quản lý thông tin và trạng thái tài khoản.
              </p>
            </div>

            <button
              onClick={() => setShowAddForm(true)}
              className="flex items-center justify-center gap-2 rounded-lg bg-[#C86D51] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#AD5941]"
            >
              <Plus size={18} />
              Thêm người dùng
            </button>
          </div>

          {/* Tìm kiếm và bộ lọc */}
          <div className="flex flex-col gap-3 border-b border-[#E6E1D6] p-5 md:flex-row">
            <div className="relative flex-1">
              <Search
                size={18}
                className="absolute left-3 top-1/2 -translate-y-1/2 text-[#A09A90]"
              />
              <input
                value={search}
                onChange={(e) => setSearch(e.target.value)}
                placeholder="Tìm theo tên, email hoặc số điện thoại..."
                className="w-full rounded-lg border border-[#E6E1D6] py-2.5 pl-10 pr-3 text-sm outline-none focus:border-[#C86D51]"
              />
            </div>

            <select
              value={roleFilter}
              onChange={(e) => setRoleFilter(e.target.value)}
              className="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
            >
              <option>Tất cả</option>
              <option>Người thuê</option>
              <option>Chủ trọ</option>
            </select>

            <select
              value={statusFilter}
              onChange={(e) => setStatusFilter(e.target.value)}
              className="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
            >
              <option>Tất cả</option>
              <option>Hoạt động</option>
              <option>Đã khóa</option>
            </select>
          </div>

          {/* Bảng người dùng */}
          <div className="overflow-x-auto">
            <table className="w-full min-w-[850px] text-left text-sm">
              <thead className="bg-[#FAF8F5] text-xs uppercase text-[#6E6A63]">
                <tr>
                  <th className="px-5 py-4 font-semibold">Người dùng</th>
                  <th className="px-5 py-4 font-semibold">Số điện thoại</th>
                  <th className="px-5 py-4 font-semibold">Vai trò</th>
                  <th className="px-5 py-4 font-semibold">Ngày tham gia</th>
                  <th className="px-5 py-4 font-semibold">Trạng thái</th>
                  <th className="px-5 py-4 text-right font-semibold">Thao tác</th>
                </tr>
              </thead>

              <tbody className="divide-y divide-[#E6E1D6]">
                {filteredUsers.map((user) => (
                  <tr key={user.id} className="hover:bg-[#FAF8F5]/70">
                    <td className="px-5 py-4">
                      <div className="flex items-center gap-3">
                        <div className="flex h-10 w-10 items-center justify-center rounded-full bg-[#F7E9E2] font-semibold text-[#C86D51]">
                          {user.name
                            .split(' ')
                            .slice(-2)
                            .map((word) => word[0])
                            .join('')}
                        </div>
                        <div>
                          <p className="font-semibold text-[#1F1F1D]">
                            {user.name}
                          </p>
                          <p className="mt-1 text-xs text-[#6E6A63]">
                            {user.email}
                          </p>
                        </div>
                      </div>
                    </td>

                    <td className="px-5 py-4 text-[#6E6A63]">
                      {user.phone}
                    </td>

                    <td className="px-5 py-4">
                      <span className="rounded-full bg-[#EEECE8] px-3 py-1 text-xs font-medium text-[#514B43]">
                        {user.role}
                      </span>
                    </td>

                    <td className="px-5 py-4 text-[#6E6A63]">
                      {user.date}
                    </td>

                    <td className="px-5 py-4">
                      <span
                        className={`rounded-full px-3 py-1 text-xs font-medium ${user.status === 'Hoạt động'
                          ? 'bg-[#EAF0E8] text-[#627B60]'
                          : 'bg-[#FBEAE6] text-[#B85E4A]'
                          }`}
                      >
                        {user.status}
                      </span>
                    </td>

                    <td className="px-5 py-4">
                      <div className="flex justify-end gap-2">
                        <button
                          onClick={() => setEditingUser({ ...user })}
                          title="Chỉnh sửa thông tin"
                          className="rounded-lg p-2 text-[#6E6A63] hover:bg-[#EEECE8]"
                        >
                          <Pencil size={17} />
                        </button>
                        <button
                          onClick={() => setSelectedUser(user)}
                          title="Xem chi tiết"
                          className="rounded-lg p-2 text-[#6E6A63] hover:bg-[#EEECE8]"
                        >
                          <Eye size={17} />
                        </button>

                        <button
                          onClick={() => toggleStatus(user.id)}
                          title={user.status === 'Hoạt động' ? 'Khóa tài khoản' : 'Mở khóa tài khoản'}
                          className="rounded-lg p-2 text-[#6E6A63] hover:bg-[#EEECE8]"
                        >
                          {user.status === 'Hoạt động' ? (
                            <Lock size={17} />
                          ) : (
                            <Unlock size={17} />
                          )}
                        </button>

                        <button
                          type="button"
                          onClick={() => deleteUser(user)}
                          title="Xóa người dùng"
                          className="text-[#9B6256] hover:text-red-600 transition-colors"
                        >
                          <Trash2 size={17} strokeWidth={1.7} />
                        </button>
                      </div>
                    </td>
                  </tr>
                ))}

                {filteredUsers.length === 0 && (
                  <tr>
                    <td colSpan="6" className="px-5 py-12 text-center text-[#6E6A63]">
                      Không tìm thấy người dùng phù hợp.
                    </td>
                  </tr>
                )}
              </tbody>
            </table>
          </div>

          <div className="border-t border-[#E6E1D6] px-5 py-4 text-sm text-[#6E6A63]">
            Đang hiển thị {filteredUsers.length} / {users.length} người dùng
          </div>
        </div>
      </div>

      {/* Popup chi tiết */}
      {selectedUser && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
          <div className="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
            <div className="mb-5 flex items-center justify-between">
              <h3 className="text-lg font-semibold">Thông tin người dùng</h3>
              <button onClick={() => setSelectedUser(null)}>
                <X size={20} />
              </button>
            </div>

            <div className="space-y-4 text-sm">
              <Detail label="Họ và tên" value={selectedUser.name} />
              <Detail label="Email" value={selectedUser.email} />
              <Detail label="Số điện thoại" value={selectedUser.phone} />
              <Detail label="Vai trò" value={selectedUser.role} />
              <Detail label="Ngày tham gia" value={selectedUser.date} />
              <Detail label="Trạng thái" value={selectedUser.status} />
            </div>

            <button
              onClick={() => setSelectedUser(null)}
              className="mt-6 w-full rounded-lg bg-[#C86D51] py-2.5 text-sm font-medium text-white"
            >
              Đóng
            </button>
          </div>
        </div>
      )}

      {/* Popup chỉnh sửa người dùng */}
      {editingUser && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
          <form
            onSubmit={async (e) => {
              e.preventDefault()
              try {
                await updateRecord(`/admin/users/${editingUser.id}`, {
                  name: editingUser.name,
                  email: editingUser.email,
                  phone: editingUser.phone,
                  role: roleValues[editingUser.role] || editingUser.role,
                  address: editingUser.address,
                  status: editingUser.status === 'Hoạt động' ? 'active' : 'locked',
                })
                setEditingUser(null)
                await loadUsers()
              } catch (error) {
                setApiError(getApiError(error))
              }
            }}
            className="w-full max-w-lg rounded-xl bg-white p-6 shadow-xl"
          >
            <div className="mb-5 flex items-center justify-between">
              <div>
                <h3 className="text-lg font-semibold text-[#1F1F1D]">
                  Chỉnh sửa người dùng
                </h3>
                <p className="mt-1 text-sm text-[#6E6A63]">
                  Cập nhật thông tin tài khoản.
                </p>
              </div>

              <button
                type="button"
                onClick={() => setEditingUser(null)}
                className="rounded-lg p-2 hover:bg-[#FAF8F5]"
              >
                <X size={20} />
              </button>
            </div>

            <div className="space-y-4">
              <div>
                <label className="mb-1.5 block text-sm font-medium">
                  Họ và tên
                </label>
                <input
                  required
                  value={editingUser.name}
                  onChange={(e) =>
                    setEditingUser({
                      ...editingUser,
                      name: e.target.value,
                    })
                  }
                  className="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                />
              </div>

              <div>
                <label className="mb-1.5 block text-sm font-medium">
                  Email
                </label>
                <input
                  required
                  type="email"
                  value={editingUser.email}
                  onChange={(e) =>
                    setEditingUser({
                      ...editingUser,
                      email: e.target.value,
                    })
                  }
                  className="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                />
              </div>

              <div>
                <label className="mb-1.5 block text-sm font-medium">
                  Số điện thoại
                </label>
                <input
                  required
                  type="tel"
                  value={editingUser.phone}
                  onChange={(e) =>
                    setEditingUser({
                      ...editingUser,
                      phone: e.target.value,
                    })
                  }
                  className="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                />
              </div>

              <div>
                <label className="mb-1.5 block text-sm font-medium">
                  Vai trò
                </label>
                <select
                  value={editingUser.role}
                  onChange={(e) =>
                    setEditingUser({
                      ...editingUser,
                      role: e.target.value,
                    })
                  }
                  className="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                >
                  <option value="Người thuê">Người thuê</option>
                  <option value="Chủ trọ">Chủ trọ</option>
                  <option value="Quản trị viên">Quản trị viên</option>
                </select>
              </div>
            </div>

            <div className="mt-6 flex justify-end gap-3">
              <button
                type="button"
                onClick={() => setEditingUser(null)}
                className="rounded-lg border border-[#E6E1D6] px-4 py-2.5 text-sm"
              >
                Hủy
              </button>

              <button
                type="submit"
                className="rounded-lg bg-[#C86D51] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#AD5941]"
              >
                Lưu thay đổi
              </button>
            </div>
          </form>
        </div>
      )}

      {/* Form thêm người dùng sẽ hoàn thiện ở bước tiếp theo */}
      {showAddForm && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
          <form
            onSubmit={async (e) => {
              e.preventDefault()

              const formData = new FormData(e.currentTarget)
              try {
                await createRecord('/admin/users', {
                  name: formData.get('name').trim(),
                  email: formData.get('email').trim(),
                  phone: formData.get('phone').trim(),
                  role: roleValues[formData.get('role')],
                  status: 'active',
                })
                setShowAddForm(false)
                await loadUsers()
              } catch (error) {
                setApiError(getApiError(error))
              }
            }}
            className="w-full max-w-lg rounded-xl bg-white p-6 shadow-xl"
          >
            <div className="mb-5 flex items-center justify-between">
              <div>
                <h3 className="text-lg font-semibold text-[#1F1F1D]">
                  Thêm người dùng mới
                </h3>
                <p className="mt-1 text-sm text-[#6E6A63]">
                  Nhập thông tin tài khoản cần tạo.
                </p>
              </div>

              <button
                type="button"
                onClick={() => setShowAddForm(false)}
                className="rounded-lg p-2 hover:bg-[#FAF8F5]"
              >
                <X size={20} />
              </button>
            </div>

            <div className="space-y-4">
              <div>
                <label className="mb-1.5 block text-sm font-medium">
                  Họ và tên
                </label>
                <input
                  name="name"
                  required
                  placeholder="Nhập họ và tên"
                  className="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                />
              </div>

              <div>
                <label className="mb-1.5 block text-sm font-medium">
                  Email
                </label>
                <input
                  name="email"
                  type="email"
                  required
                  placeholder="example@gmail.com"
                  className="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                />
              </div>

              <div>
                <label className="mb-1.5 block text-sm font-medium">
                  Số điện thoại
                </label>
                <input
                  name="phone"
                  type="tel"
                  required
                  placeholder="Nhập số điện thoại"
                  className="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                />
              </div>

              <div>
                <label className="mb-1.5 block text-sm font-medium">
                  Vai trò
                </label>
                <select
                  name="role"
                  required
                  className="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                >
                  <option value="Người thuê">Người thuê</option>
                  <option value="Chủ trọ">Chủ trọ</option>
                  <option value="Quản trị viên">Quản trị viên</option>
                </select>
              </div>
            </div>

            <div className="mt-6 flex justify-end gap-3">
              <button
                type="button"
                onClick={() => setShowAddForm(false)}
                className="rounded-lg border border-[#E6E1D6] px-4 py-2.5 text-sm"
              >
                Hủy
              </button>

              <button
                type="submit"
                className="rounded-lg bg-[#C86D51] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#AD5941]"
              >
                Lưu người dùng
              </button>
            </div>
          </form>
        </div>
      )}
    </AdminLayout>
  )
}

function StatBox({ title, value, icon: Icon }) {
  return (
    <div className="flex items-center justify-between rounded-xl border border-[#E6E1D6] bg-white p-5">
      <div>
        <p className="text-sm text-[#6E6A63]">{title}</p>
        <p className="mt-2 font-heading text-2xl font-bold text-[#1F1F1D]">
          {value}
        </p>
      </div>
      <div className="rounded-xl bg-[#F7E9E2] p-3 text-[#C86D51]">
        <Icon size={22} />
      </div>
    </div>
  )
}

function Detail({ label, value }) {
  return (
    <div className="flex justify-between gap-4 border-b border-[#E6E1D6] pb-3">
      <span className="text-[#6E6A63]">{label}</span>
      <span className="text-right font-medium text-[#1F1F1D]">{value}</span>
    </div>
  )
}

export default UsersPage
