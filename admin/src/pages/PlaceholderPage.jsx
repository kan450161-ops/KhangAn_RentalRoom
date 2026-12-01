
import AdminLayout from '../components/layout/AdminLayout'

function PlaceholderPage({ title, description }) {
  return (
    <AdminLayout title={title} subtitle="Hệ thống quản trị phòng trọ">
      <div className="rounded-xl border border-[#E6E1D6] bg-white p-8">
        <h2 className="text-xl font-semibold text-[#1F1F1D]">
          {title}
        </h2>

        <p className="mt-2 text-sm text-[#6E6A63]">
          {description}
        </p>

        <div className="mt-8 rounded-lg border border-dashed border-[#E6E1D6] bg-[#FAF8F5] p-10 text-center">
          <p className="text-sm text-[#6E6A63]">
            Nội dung trang sẽ được xây dựng ở bước tiếp theo.
          </p>
        </div>
      </div>
    </AdminLayout>
  )
}

export default PlaceholderPage
