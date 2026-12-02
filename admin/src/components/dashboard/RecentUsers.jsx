
import { MoreHorizontal } from 'lucide-react'

function RecentUsers({ users }) {
  return (
    <section className="rounded-2xl border border-[#E6E1D6] bg-white">
      <div className="flex items-center justify-between border-b border-[#E6E1D6] px-5 py-4">
        <div>
          <h3 className="font-heading font-semibold text-[#1F1F1D]">
            Người dùng mới
          </h3>
          <p className="mt-1 text-xs text-[#8A8379]">
            Các tài khoản vừa đăng ký
          </p>
        </div>

        <button type="button" aria-label="Tùy chọn">
          <MoreHorizontal size={20} className="text-[#8A8379]" />
        </button>
      </div>

      <div className="divide-y divide-[#F0ECE5]">
        {users.map((user) => (
          <div key={user.id} className="flex items-center gap-3 px-5 py-4">
            <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#F4E8DF] text-sm font-semibold text-[#A45E46]">
              {user.name.split(' ').slice(-2).map((word) => word[0]).join('')}
            </div>

            <div className="min-w-0 flex-1">
              <p className="truncate text-sm font-medium text-[#1F1F1D]">
                {user.name}
              </p>
              <p className="truncate text-xs text-[#8A8379]">
                {user.email}
              </p>
            </div>

            <div className="text-right">
              <span className={`rounded-full px-2.5 py-1 text-[11px] ${
                user.role === 'landlord'
                  ? 'bg-[#EAF0E8] text-[#71896E]'
                  : 'bg-[#F7E9E2] text-[#B66A50]'
              }`}>
                {user.role === 'landlord' ? 'Chủ trọ' : user.role === 'tenant' ? 'Người thuê' : 'Quản trị viên'}
              </span>

              <p className="mt-2 text-[10px] text-[#A49D93]">
                {user.created_at ? new Date(user.created_at).toLocaleDateString('vi-VN') : ''}
              </p>
            </div>
          </div>
        ))}
      </div>

      <div className="border-t border-[#E6E1D6] p-4 text-center">
        <button type="button" className="text-sm font-medium text-[#C86D51] hover:underline">
          Xem tất cả người dùng
        </button>
      </div>
    </section>
  )
}

export default RecentUsers
