import { Routes, Route, Navigate } from 'react-router-dom'
import { useAuth } from '../context/AuthContext'
import Home from '../pages/Home'
import Login from '../pages/Login'
import PassengerDashboard from '../pages/PassengerDashboard'
import AdminDashboard from '../pages/AdminDashboard'
import LedgerView from '../pages/LedgerView'

const PrivateRoute = ({ children, role }) => {
  const { user } = useAuth()
  
  console.log('🔒 PrivateRoute check:', { user, requiredRole: role })
  
  if (!user) {
    console.log('❌ No user found, redirecting to login')
    return <Navigate to="/login" />
  }
  
  if (role && user.role !== role) {
    console.log('❌ Role mismatch, redirecting to login')
    return <Navigate to="/login" />
  }
  
  console.log('✅ Access granted')
  return children
}

const AppRoutes = () => {
  return (
    <Routes>
      <Route path="/" element={<Home />} />
      <Route path="/login" element={<Login />} />
      {/* Direct access without authentication for demo */}
      <Route path="/passenger" element={<PassengerDashboard />} />
      <Route path="/admin" element={<AdminDashboard />} />
      <Route path="/ledger" element={<LedgerView />} />
    </Routes>
  )
}

export default AppRoutes
