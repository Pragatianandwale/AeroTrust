import { useAuth } from '../context/AuthContext'
import { useNavigate } from 'react-router-dom'

const Navbar = () => {
  const { user, logout } = useAuth()
  const navigate = useNavigate()

  const handleLogout = () => {
    logout()
    navigate('/login')
  }

  return (
    <nav className="bg-primary text-white shadow-lg">
      <div className="container mx-auto px-4 py-4 flex justify-between items-center">
        <div className="flex items-center space-x-2">
          <span className="text-2xl font-bold">✈️ AeroTrust</span>
        </div>
        <div className="flex items-center space-x-4">
          <span className="text-sm">
            {user?.role === 'passenger' ? '👤 Passenger' : '👨‍💼 Admin'}
          </span>
          <button
            onClick={handleLogout}
            className="bg-white text-primary px-4 py-2 rounded hover:bg-gray-100 transition"
          >
            Logout
          </button>
        </div>
      </div>
    </nav>
  )
}

export default Navbar
