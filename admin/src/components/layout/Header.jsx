
import {
  Search,
  Bell,
  ChevronDown,
  CalendarDays,
} from 'lucide-react'

function Header({ title = 'Tổng quan', subtitle }) {
  return (
    <header className="flex min-h-[88px] items-center justify-between gap-6 border-b border-[#E6E1D6] bg-white px-8 py-4">

      {/* Left: Page title */}
      <div>
        <h1 className="font-heading text-2xl font-bold text-[#1F1F1D]">
          {title}
        </h1>

        <p className="mt-1 text-sm text-[#8A8379]">
          {subtitle || 'Chào mừng bạn quay trở lại với KhangAn RentalRoom.'}
        </p>
      </div>

      {/* Right: Actions */}
      <div className="flex items-center gap-5">

        {/* Search */}
        <div className="hidden items-center gap-2 rounded-xl border border-[#E6E1D6] bg-[#FAF8F5] px-4 py-2.5 md:flex">
          <Search size={18} className="text-[#8A8379]" />

          <input
            type="text"
            placeholder="Tìm kiếm..."
            className="w-40 bg-transparent text-sm text-[#1F1F1D] outline-none placeholder:text-[#A49D93]"
          />

          <span className="rounded border border-[#E6E1D6] bg-white px-1.5 py-0.5 text-[10px] text-[#8A8379]">
            /
          </span>
        </div>

        {/* Calendar */}
        <button
          type="button"
          aria-label="Lịch"
          className="hidden rounded-xl p-2.5 text-[#6E6A63] transition hover:bg-[#F5F2EB] sm:block"
        >
          <CalendarDays size={21} strokeWidth={1.7} />
        </button>

        {/* Notification */}
        <button
          type="button"
          aria-label="Thông báo"
          className="relative rounded-xl p-2.5 text-[#6E6A63] transition hover:bg-[#F5F2EB]"
        >
          <Bell size={21} strokeWidth={1.7} />

          <span className="absolute right-2 top-2 h-2 w-2 rounded-full border border-white bg-[#C86D51]" />
        </button>

        {/* Divider */}
        <div className="hidden h-10 w-px bg-[#E6E1D6] sm:block" />

        {/* Admin profile */}
        <button
          type="button"
          className="flex items-center gap-3"
        >
          <div className="flex h-10 w-10 items-center justify-center rounded-full bg-[#EAD9CA] font-heading text-sm font-bold text-[#8D563F]">
            KA
          </div>

          <div className="hidden text-left sm:block">
            <p className="text-sm font-semibold text-[#1F1F1D]">
              Khang An
            </p>
            <p className="text-xs text-[#8A8379]">
              Quản trị viên
            </p>
          </div>

          <ChevronDown
            size={16}
            className="hidden text-[#8A8379] sm:block"
          />
        </button>
      </div>
    </header>
  )
}

export default Header
