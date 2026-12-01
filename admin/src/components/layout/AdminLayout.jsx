
import Sidebar from './Sidebar'
import Header from './Header'

function AdminLayout({ children, title, subtitle }) {
  return (
    <div className="flex min-h-screen bg-[#FAF8F5]">
      <Sidebar />

      <div className="flex min-w-0 flex-1 flex-col">
        <Header title={title || 'Tổng quan'} subtitle={subtitle} />

        <main className="flex-1 overflow-y-auto p-8">
          {children}
        </main>
      </div>
    </div>
  )
}

export default AdminLayout
