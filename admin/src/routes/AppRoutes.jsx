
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
import AdminLoginPage from '../pages/auth/AdminLogin'
import RequireAdmin from '../components/auth/RequireAdmin'


function AppRoutes() {
  return (
    <Routes>
      <Route path="/" element={<Navigate to="/admin/dashboard" replace />} />
      <Route path="/admin/login" element={<AdminLoginPage />} />

      <Route element={<RequireAdmin />}>
        <Route path="/admin/dashboard" element={<Dashboard />} />
        <Route path="/admin/users" element={<UsersPage />} />
        <Route path="/admin/rooms" element={<RoomsPage />} />
        <Route path="/admin/room-approvals" element={<RoomApprovalsPage />} />
        <Route
          path="/admin/amenities"
          element={
            <AdminLayout>
              <AmenitiesPage />
            </AdminLayout>
          }
        />
        <Route
          path="/admin/appointments"
          element={
            <AdminLayout>
              <AppointmentsPage />
            </AdminLayout>
          }
        />
        <Route
          path="/admin/rental-requests"
          element={
            <AdminLayout>
              <RentalRequestsPage />
            </AdminLayout>
          }
        />
        <Route
          path="/admin/deposits"
          element={
            <AdminLayout>
              <DepositsPage />
            </AdminLayout>
          }
        />
        <Route
          path="/admin/reviews"
          element={
            <AdminLayout>
              <ReviewsPage />
            </AdminLayout>
          }
        />
        <Route
          path="/admin/notifications"
          element={
            <AdminLayout>
              <NotificationsPage />
            </AdminLayout>
          }
        />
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
      </Route>

      <Route path="*" element={<Navigate to="/admin/dashboard" replace />} />
    </Routes>
  )
}

export default AppRoutes
