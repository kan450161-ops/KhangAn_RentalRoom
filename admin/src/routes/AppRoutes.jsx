
import { Routes, Route, Navigate } from 'react-router-dom'
import Dashboard from '../pages/dashboard/Dashboard'
// import PlaceholderPage from '../pages/PlaceholderPage'
import UsersPage from '../pages/users/Users'
import RoomsPage from '../pages/rooms/Rooms'
import RoomApprovalsPage from '../pages/room-approvals/RoomApprovals'
import AmenitiesPage from '../pages/amenities/Amenities'
import AdminLayout from '../components/layout/AdminLayout'
import AppointmentsPage from '../pages/appointments/Appointments'
import RentalRequestsPage from '../pages/rental-requests/RentalRequests'
import DepositsPage from '../pages/deposits/Deposits'
import ReviewsPage from '../pages/reviews/Reviews'
import NotificationsPage from '../pages/notifications/Notifications'
import StatisticsPage from '../pages/statistics/Statistics'
import SettingsPage from '../pages/settings/Settings'


function AppRoutes() {
  return (
    <Routes>
      <Route path="/" element={<Navigate to="/admin/dashboard" replace />} />

      {/* // Admin routes */}
      <Route path="/admin/dashboard" element={<Dashboard />} />
      {/* // User management */}
      <Route path="/admin/users" element={<UsersPage />} />
      {/* // Room management */}
      <Route path="/admin/rooms" element={<RoomsPage />} />
      {/* // Room approvals */}
      <Route path="/admin/room-approvals" element={<RoomApprovalsPage />} />
      {/* // Amenity management */}
      <Route
        path="/admin/amenities"
        element={
          <AdminLayout>
            <AmenitiesPage />
          </AdminLayout>
        }
      />
      {/* // Appointment management */}
      <Route
        path="/admin/appointments"
        element={
          <AdminLayout>
            <AppointmentsPage />
          </AdminLayout>
        }
      />
      {/* // Rental requests */}
      <Route
        path="/admin/rental-requests"
        element={
          <AdminLayout>
            <RentalRequestsPage />
          </AdminLayout>
        }
      />

      {/* // Deposit management */}
      <Route
        path="/admin/deposits"
        element={
          <AdminLayout>
            <DepositsPage />
          </AdminLayout>
        }
      />
      {/* review management */}
      <Route
        path="/admin/reviews"
        element={
          <AdminLayout>
            <ReviewsPage />
          </AdminLayout>
        }
      />
      {/* notification management */}
      <Route
        path="/admin/notifications"
        element={
          <AdminLayout>
            <NotificationsPage />
          </AdminLayout>
        }
      />
       {/* staticstics */}
      <Route
        path="/admin/statistics"
        element={
          <AdminLayout>
            <StatisticsPage />
          </AdminLayout>
        }
      />

      <Route
        path="/admin/settings"
        element={
          <AdminLayout>
            <SettingsPage />
          </AdminLayout>
        }
      />

      <Route path="*" element={<Navigate to="/admin/dashboard" replace />} />
    </Routes>
  )
}

export default AppRoutes
