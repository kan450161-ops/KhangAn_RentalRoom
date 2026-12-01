
import { useMemo, useState } from 'react'
import {
  Search,
  Star,
  MessageSquare,
  Eye,
  EyeOff,
  UserRound,
  House,
  CalendarDays,
  X,
  CheckCircle2,
  EyeClosed,
  MessageCircle,
} from 'lucide-react'

// Dữ liệu đánh giá mẫu
const initialReviews = [
  {
    id: 'DG001',
    roomTitle: 'Phòng trọ cao cấp gần Đại học',
    tenant: 'Nguyễn Văn An',
    rating: 5,
    comment:
      'Phòng rất sạch sẽ, thoáng mát. Chủ trọ thân thiện và hỗ trợ nhiệt tình. Vị trí cũng thuận tiện đi học.',
    reviewDate: '2026-11-20',
    status: 'visible',
    landlord: 'Trần Thị Hoa',
    rentalRequestId: 'RT001',
  },
  {
    id: 'DG002',
    roomTitle: 'Phòng trọ full nội thất',
    tenant: 'Lê Thị Mai',
    rating: 4,
    comment:
      'Phòng đầy đủ tiện nghi, giá cả hợp lý. Tuy nhiên khu vực để xe hơi nhỏ.',
    reviewDate: '2026-11-21',
    status: 'visible',
    landlord: 'Nguyễn Minh Tuấn',
    rentalRequestId: 'RT002',
  },
  {
    id: 'DG003',
    roomTitle: 'Phòng trọ có gác và máy lạnh',
    tenant: 'Phạm Quốc Bảo',
    rating: 2,
    comment:
      'Phòng chưa được vệ sinh kỹ trước khi bàn giao. Mong chủ trọ cải thiện vấn đề này.',
    reviewDate: '2026-11-22',
    status: 'visible',
    landlord: 'Lê Văn Hùng',
    rentalRequestId: 'RT003',
  },
  {
    id: 'DG004',
    roomTitle: 'Phòng trọ gần chợ',
    tenant: 'Hoàng Thị Lan',
    rating: 1,
    comment:
      'Nội dung đánh giá có dấu hiệu xúc phạm cá nhân và sử dụng ngôn từ không phù hợp.',
    reviewDate: '2026-11-23',
    status: 'hidden',
    landlord: 'Phạm Văn Nam',
    rentalRequestId: 'RT004',
  },
  {
    id: 'DG005',
    roomTitle: 'Phòng trọ mới xây, có ban công',
    tenant: 'Đặng Minh Khoa',
    rating: 5,
    comment:
      'Phòng mới, đẹp, có ban công thoáng. Mình rất hài lòng với trải nghiệm thuê phòng.',
    reviewDate: '2026-11-25',
    status: 'visible',
    landlord: 'Trần Thị Hoa',
    rentalRequestId: 'RT005',
  },
  {
    id: 'DG006',
    roomTitle: 'Phòng trọ giá rẻ cho sinh viên',
    tenant: 'Võ Thị Ngọc',
    rating: 3,
    comment:
      'Phòng phù hợp với sinh viên, mức giá ổn. Một vài tiện nghi cần được nâng cấp thêm.',
    reviewDate: '2026-11-26',
    status: 'visible',
    landlord: 'Nguyễn Minh Tuấn',
    rentalRequestId: 'RT006',
  },
]

const statusOptions = [
  { value: 'all', label: 'Tất cả trạng thái' },
  { value: 'visible', label: 'Đang hiển thị' },
  { value: 'hidden', label: 'Đã ẩn' },
]

const ratingOptions = [
  { value: 'all', label: 'Tất cả số sao' },
  { value: '5', label: '5 sao' },
  { value: '4', label: '4 sao' },
  { value: '3', label: '3 sao' },
  { value: '2', label: '2 sao' },
  { value: '1', label: '1 sao' },
]

const statusLabels = {
  visible: 'Đang hiển thị',
  hidden: 'Đã ẩn',
}

const statusStyles = {
  visible: 'bg-green-50 text-green-700',
  hidden: 'bg-red-50 text-red-700',
}

function formatDate(value) {
  if (!value) return 'Chưa có'

  const [year, month, day] = value.split('-')
  return `${day}/${month}/${year}`
}

function StarRating({ rating, size = 16 }) {
  return (
    <div className="flex items-center gap-1">
      {Array.from({ length: 5 }, (_, index) => (
        <Star
          key={index}
          size={size}
          className={
            index < rating
              ? 'fill-amber-400 text-amber-400'
              : 'text-[#D8D3C9]'
          }
        />
      ))}

      <span className="ml-1 text-sm font-medium text-[#1F1F1D]">
        {rating}/5
      </span>
    </div>
  )
}

function StatCard({ title, value, icon: Icon, color, description }) {
  return (
    <div className="rounded-xl border border-[#E6E1D6] bg-white p-5">
      <div className="flex items-center justify-between">
        <div>
          <p className="text-sm text-[#6E6A63]">{title}</p>

          <h3 className="mt-2 text-2xl font-semibold text-[#1F1F1D]">
            {value}
          </h3>

          {description && (
            <p className="mt-1 text-xs text-[#8A857C]">{description}</p>
          )}
        </div>

        <div className={`rounded-xl p-3 ${color}`}>
          <Icon size={22} />
        </div>
      </div>
    </div>
  )
}

function Modal({ title, onClose, children }) {
  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
      <div className="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-xl bg-white shadow-xl">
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

function ReviewsPage() {
  const [reviews, setReviews] = useState(initialReviews)
  const [searchTerm, setSearchTerm] = useState('')
  const [statusFilter, setStatusFilter] = useState('all')
  const [ratingFilter, setRatingFilter] = useState('all')
  const [selectedReview, setSelectedReview] = useState(null)

  // Tìm kiếm và lọc đánh giá
  const filteredReviews = useMemo(() => {
    return reviews.filter((review) => {
      const keyword = searchTerm.toLowerCase().trim()

      const matchesSearch =
        review.id.toLowerCase().includes(keyword) ||
        review.roomTitle.toLowerCase().includes(keyword) ||
        review.tenant.toLowerCase().includes(keyword) ||
        review.landlord.toLowerCase().includes(keyword) ||
        review.comment.toLowerCase().includes(keyword)

      const matchesStatus =
        statusFilter === 'all' || review.status === statusFilter

      const matchesRating =
        ratingFilter === 'all' ||
        review.rating === Number(ratingFilter)

      return matchesSearch && matchesStatus && matchesRating
    })
  }, [reviews, searchTerm, statusFilter, ratingFilter])

  // Thống kê đánh giá
  const statistics = useMemo(() => {
    const visibleReviews = reviews.filter(
      (review) => review.status === 'visible',
    )

    const totalRating = visibleReviews.reduce(
      (sum, review) => sum + review.rating,
      0,
    )

    return {
      total: reviews.length,
      visible: visibleReviews.length,
      hidden: reviews.filter((review) => review.status === 'hidden').length,
      average:
        visibleReviews.length > 0
          ? (totalRating / visibleReviews.length).toFixed(1)
          : '0.0',
    }
  }, [reviews])

  // Ẩn hoặc hiển thị lại đánh giá
  const toggleReviewStatus = (review) => {
    const newStatus =
      review.status === 'visible' ? 'hidden' : 'visible'

    const actionText =
      newStatus === 'hidden' ? 'ẩn' : 'hiển thị lại'

    const confirmed = window.confirm(
      `Bạn có chắc chắn muốn ${actionText} đánh giá ${review.id}?`,
    )

    if (!confirmed) return

    const updatedReview = {
      ...review,
      status: newStatus,
    }

    setReviews((prev) =>
      prev.map((item) =>
        item.id === review.id ? updatedReview : item,
      ),
    )

    if (selectedReview?.id === review.id) {
      setSelectedReview(updatedReview)
    }
  }

  return (
    <div className="space-y-6">
      {/* Tiêu đề */}
      <div>
        <h1 className="text-2xl font-semibold text-[#1F1F1D]">
          Quản lý đánh giá
        </h1>

        <p className="mt-1 text-sm text-[#6E6A63]">
          Theo dõi, kiểm duyệt và quản lý đánh giá của người thuê phòng.
        </p>
      </div>

      {/* Thống kê */}
      <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard
          title="Tổng đánh giá"
          value={statistics.total}
          icon={MessageSquare}
          color="bg-[#F5F2EB] text-[#8A735B]"
        />

        <StatCard
          title="Đang hiển thị"
          value={statistics.visible}
          icon={CheckCircle2}
          color="bg-green-50 text-green-600"
        />

        <StatCard
          title="Đã ẩn"
          value={statistics.hidden}
          icon={EyeClosed}
          color="bg-red-50 text-red-600"
        />

        <StatCard
          title="Điểm trung bình"
          value={`${statistics.average}/5`}
          icon={Star}
          color="bg-amber-50 text-amber-600"
          description="Chỉ tính đánh giá đang hiển thị"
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
            placeholder="Tìm mã đánh giá, phòng, người thuê..."
            className="w-full rounded-lg border border-[#E6E1D6] py-2.5 pl-10 pr-3 text-sm outline-none focus:border-[#C86D51]"
          />
        </div>

        <select
          value={ratingFilter}
          onChange={(e) => setRatingFilter(e.target.value)}
          className="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
        >
          {ratingOptions.map((option) => (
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

      {/* Danh sách đánh giá */}
      <div className="overflow-hidden rounded-xl border border-[#E6E1D6] bg-white">
        <div className="flex items-center justify-between border-b border-[#E6E1D6] px-5 py-4">
          <h2 className="font-semibold text-[#1F1F1D]">
            Danh sách đánh giá
          </h2>

          <span className="text-sm text-[#6E6A63]">
            {filteredReviews.length} kết quả
          </span>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full min-w-[1050px] text-left text-sm">
            <thead className="bg-[#FAF8F5] text-xs uppercase text-[#6E6A63]">
              <tr>
                <th className="px-5 py-4 font-medium">Mã đánh giá</th>
                <th className="px-5 py-4 font-medium">Phòng trọ</th>
                <th className="px-5 py-4 font-medium">Người đánh giá</th>
                <th className="px-5 py-4 font-medium">Số sao</th>
                <th className="px-5 py-4 font-medium">Ngày đánh giá</th>
                <th className="px-5 py-4 font-medium">Trạng thái</th>
                <th className="px-5 py-4 text-center font-medium">Thao tác</th>
              </tr>
            </thead>

            <tbody className="divide-y divide-[#E6E1D6]">
              {filteredReviews.map((review) => (
                <tr key={review.id} className="hover:bg-[#FAF8F5]">
                  <td className="px-5 py-4 font-medium text-[#C86D51]">
                    {review.id}
                  </td>

                  <td className="px-5 py-4">
                    <p className="max-w-[220px] font-medium text-[#1F1F1D]">
                      {review.roomTitle}
                    </p>

                    <p className="mt-1 text-xs text-[#8A857C]">
                      Chủ trọ: {review.landlord}
                    </p>
                  </td>

                  <td className="px-5 py-4 text-[#1F1F1D]">
                    {review.tenant}
                  </td>

                  <td className="px-5 py-4">
                    <StarRating rating={review.rating} size={14} />
                  </td>

                  <td className="px-5 py-4 text-[#6E6A63]">
                    {formatDate(review.reviewDate)}
                  </td>

                  <td className="px-5 py-4">
                    <span
                      className={`rounded-full px-3 py-1 text-xs font-medium ${statusStyles[review.status]}`}
                    >
                      {statusLabels[review.status]}
                    </span>
                  </td>

                  <td className="px-5 py-4">
                    <div className="flex items-center justify-center gap-2">
                      <button
                        onClick={() => setSelectedReview(review)}
                        title="Xem chi tiết"
                        className="rounded-lg p-2 text-[#6E6A63] hover:bg-[#F5F2EB] hover:text-[#1F1F1D]"
                      >
                        <Eye size={17} />
                      </button>

                      <button
                        onClick={() => toggleReviewStatus(review)}
                        title={
                          review.status === 'visible'
                            ? 'Ẩn đánh giá'
                            : 'Hiển thị lại'
                        }
                        className={`rounded-lg p-2 ${
                          review.status === 'visible'
                            ? 'text-red-600 hover:bg-red-50'
                            : 'text-green-700 hover:bg-green-50'
                        }`}
                      >
                        {review.status === 'visible' ? (
                          <EyeOff size={17} />
                        ) : (
                          <Eye size={17} />
                        )}
                      </button>
                    </div>
                  </td>
                </tr>
              ))}

              {filteredReviews.length === 0 && (
                <tr>
                  <td
                    colSpan="7"
                    className="px-5 py-12 text-center text-[#8A857C]"
                  >
                    Không tìm thấy đánh giá phù hợp.
                  </td>
                </tr>
              )}
            </tbody>
          </table>
        </div>
      </div>

      {/* Chi tiết đánh giá */}
      {selectedReview && (
        <Modal
          title={`Chi tiết đánh giá ${selectedReview.id}`}
          onClose={() => setSelectedReview(null)}
        >
          <div className="space-y-5">
            <div className="rounded-xl bg-[#FAF8F5] p-5">
              <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                  <p className="text-xs text-[#6E6A63]">
                    Điểm đánh giá
                  </p>

                  <div className="mt-2">
                    <StarRating rating={selectedReview.rating} size={20} />
                  </div>
                </div>

                <span
                  className={`w-fit rounded-full px-3 py-1 text-xs font-medium ${statusStyles[selectedReview.status]}`}
                >
                  {statusLabels[selectedReview.status]}
                </span>
              </div>

              <div className="mt-4 rounded-lg border border-[#E6E1D6] bg-white p-4">
                <div className="mb-2 flex items-center gap-2 text-sm font-medium text-[#1F1F1D]">
                  <MessageCircle size={17} />
                  Nội dung nhận xét
                </div>

                <p className="text-sm leading-6 text-[#6E6A63]">
                  {selectedReview.comment}
                </p>
              </div>
            </div>

            <div>
              <h3 className="mb-3 flex items-center gap-2 font-semibold text-[#1F1F1D]">
                <House size={18} />
                Thông tin phòng trọ
              </h3>

              <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <DetailItem
                  label="Tên phòng"
                  value={selectedReview.roomTitle}
                  icon={House}
                />

                <DetailItem
                  label="Chủ trọ"
                  value={selectedReview.landlord}
                  icon={UserRound}
                />
              </div>
            </div>

            <div>
              <h3 className="mb-3 flex items-center gap-2 font-semibold text-[#1F1F1D]">
                <UserRound size={18} />
                Thông tin người đánh giá
              </h3>

              <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <DetailItem
                  label="Người đánh giá"
                  value={selectedReview.tenant}
                  icon={UserRound}
                />

                <DetailItem
                  label="Ngày đánh giá"
                  value={formatDate(selectedReview.reviewDate)}
                  icon={CalendarDays}
                />

                <DetailItem
                  label="Mã yêu cầu thuê"
                  value={selectedReview.rentalRequestId}
                  icon={MessageSquare}
                />
              </div>
            </div>

            <div className="flex flex-col gap-2 border-t border-[#E6E1D6] pt-4 sm:flex-row sm:justify-end">
              <button
                onClick={() => toggleReviewStatus(selectedReview)}
                className={`flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-medium ${
                  selectedReview.status === 'visible'
                    ? 'border border-red-200 text-red-600 hover:bg-red-50'
                    : 'bg-[#C86D51] text-white hover:bg-[#B85D43]'
                }`}
              >
                {selectedReview.status === 'visible' ? (
                  <>
                    <EyeOff size={16} />
                    Ẩn đánh giá
                  </>
                ) : (
                  <>
                    <Eye size={16} />
                    Hiển thị lại
                  </>
                )}
              </button>
            </div>
          </div>
        </Modal>
      )}
    </div>
  )
}

export default ReviewsPage
