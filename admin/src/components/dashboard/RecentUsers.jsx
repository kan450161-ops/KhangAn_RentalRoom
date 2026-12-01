
import { MoreHorizontal } from 'lucide-react'

const users = [
  {
    name: 'Nguyễn Minh Anh',
    email: 'minhanh@gmail.com',
    role: 'Người thuê',
    date: '20/11/2026',
    initials: 'MA',
  },
  {
    name: 'Trần Quốc Bảo',
    email: 'quocbao@gmail.com',
    role: 'Chủ trọ',
    date: '19/11/2026',
    initials: 'QB',
  },
  {
    name: 'Lê Hoàng Nam',
    email: 'hoangnam@gmail.com',
    role: 'Người thuê',
    date: '19/11/2026',
    initials: 'HN',
  },
]

function RecentUsers() {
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
          <div key={user.email} className="flex items-center gap-3 px-5 py-4">
            <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#F4E8DF] text-sm font-semibold text-[#A45E46]">
              {user.initials}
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
                user.role === 'Chủ trọ'
                  ? 'bg-[#EAF0E8] text-[#71896E]'
                  : 'bg-[#F7E9E2] text-[#B66A50]'
              }`}>
                {user.role}
              </span>

              <p className="mt-2 text-[10px] text-[#A49D93]">
                {user.date}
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
