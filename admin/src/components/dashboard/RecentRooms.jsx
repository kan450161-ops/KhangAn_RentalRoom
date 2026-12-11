
import { MapPin, MoreHorizontal } from 'lucide-react'
import heroImage from '../../assets/hero.png'

function RecentRooms({ rooms }) {
  return (
    <section className="rounded-2xl border border-[#E6E1D6] bg-white">
      <div className="flex items-center justify-between border-b border-[#E6E1D6] px-5 py-4">
        <div>
          <h3 className="font-heading font-semibold text-[#1F1F1D]">
            Phòng trọ mới đăng
          </h3>
          <p className="mt-1 text-xs text-[#8A8379]">
            Danh sách tin đăng gần đây
          </p>
        </div>

        <button type="button" aria-label="Tùy chọn">
          <MoreHorizontal size={20} className="text-[#8A8379]" />
        </button>
      </div>

      <div className="divide-y divide-[#F0ECE5]">
        {rooms.map((room) => (
          <div key={room.id} className="flex items-center gap-4 p-5">
            <img
              src={room.images?.find((image) => image.is_thumbnail)?.image_url || room.images?.[0]?.image_url || heroImage}
              alt={room.title}
              className="h-16 w-20 shrink-0 rounded-xl object-cover"
            />

            <div className="min-w-0 flex-1">
              <p className="truncate text-sm font-semibold text-[#1F1F1D]">
                {room.title}
              </p>

              <p className="mt-1 flex items-center gap-1 text-xs text-[#8A8379]">
                <MapPin size={13} />
                {room.address}
              </p>

              <p className="mt-1 text-xs text-[#6E6A63]">
                {room.area} m² · {new Intl.NumberFormat('vi-VN').format(room.price)}đ/tháng
              </p>
            </div>

            <span className={`shrink-0 rounded-full px-3 py-1 text-[11px] ${
              room.approval_status === 'pending'
                ? 'bg-[#F7F0DF] text-[#A77D36]'
                : 'bg-[#EAF0E8] text-[#71896E]'
            }`}>
              {room.approval_status === 'pending' ? 'Chờ duyệt' : room.approval_status === 'approved' ? 'Đã duyệt' : 'Từ chối'}
            </span>
          </div>
        ))}
      </div>

      <div className="border-t border-[#E6E1D6] p-4 text-center">
        <button type="button" className="text-sm font-medium text-[#C86D51] hover:underline">
          Xem tất cả phòng trọ
        </button>
      </div>
    </section>
  )
}

export default RecentRooms
