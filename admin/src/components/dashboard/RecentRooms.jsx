
import { MapPin, MoreHorizontal } from 'lucide-react'

const rooms = [
  {
    name: 'Phòng trọ cao cấp Quận 7',
    address: 'Tân Phong, Quận 7, TP.HCM',
    price: '4.500.000đ/tháng',
    area: '28 m²',
    status: 'Chờ duyệt',
    image: 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=400',
  },
  {
    name: 'Phòng trọ tiện nghi Bình Thạnh',
    address: 'Phường 25, Bình Thạnh, TP.HCM',
    price: '3.800.000đ/tháng',
    area: '24 m²',
    status: 'Đã duyệt',
    image: 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=400',
  },
  {
    name: 'Căn hộ mini Thủ Đức',
    address: 'Linh Trung, TP. Thủ Đức, TP.HCM',
    price: '5.000.000đ/tháng',
    area: '32 m²',
    status: 'Chờ duyệt',
    image: 'https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=400',
  },
]

function RecentRooms() {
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
          <div key={room.name} className="flex items-center gap-4 p-5">
            <img
              src={room.image}
              alt={room.name}
              className="h-16 w-20 shrink-0 rounded-xl object-cover"
            />

            <div className="min-w-0 flex-1">
              <p className="truncate text-sm font-semibold text-[#1F1F1D]">
                {room.name}
              </p>

              <p className="mt-1 flex items-center gap-1 text-xs text-[#8A8379]">
                <MapPin size={13} />
                {room.address}
              </p>

              <p className="mt-1 text-xs text-[#6E6A63]">
                {room.area} · {room.price}
              </p>
            </div>

            <span className={`shrink-0 rounded-full px-3 py-1 text-[11px] ${
              room.status === 'Chờ duyệt'
                ? 'bg-[#F7F0DF] text-[#A77D36]'
                : 'bg-[#EAF0E8] text-[#71896E]'
            }`}>
              {room.status}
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
