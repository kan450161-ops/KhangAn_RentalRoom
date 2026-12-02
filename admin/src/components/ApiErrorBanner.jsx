function ApiErrorBanner({ error }) {
  if (!error) return null

  return (
    <div
      role="alert"
      className="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
    >
      Không thể tải dữ liệu từ máy chủ: {error}
    </div>
  )
}

export default ApiErrorBanner
