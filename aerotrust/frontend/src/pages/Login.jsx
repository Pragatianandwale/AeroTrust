import { useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { useAuth } from '../context/AuthContext'
import { passengerLogin, adminLogin, passengerRegister, adminRegister } from '../services/authService'

const Login = () => {
  const [isLogin, setIsLogin] = useState(true) // Toggle between login and register
  const [isPassenger, setIsPassenger] = useState(true)
  const [formData, setFormData] = useState({
    name: '',
    pnr: '',
    phone: '',
    email: '',
    employee_id: '',
    organization: '',
    password: '',
    confirmPassword: ''
  })
  const [error, setError] = useState('')
  const [success, setSuccess] = useState('')
  const [loading, setLoading] = useState(false)
  
  const { login } = useAuth()
  const navigate = useNavigate()

  const handleSubmit = async (e) => {
    e.preventDefault()
    setError('')
    setSuccess('')
    setLoading(true)

    try {
      if (isLogin) {
        // Login flow
        let response
        if (isPassenger) {
          console.log('🔵 Attempting passenger login:', { pnr: formData.pnr, phone: formData.phone })
          response = await passengerLogin(formData.pnr, formData.phone)
          console.log('✅ Passenger login response:', response)
          login({ role: 'passenger', user_id: response.user_id }, response.access_token)
          navigate('/passenger')
        } else {
          const loginData = {
            employee_id: formData.employee_id,
            organization: formData.organization,
            password: formData.password
          }
          console.log('🔵 Attempting admin login:', {
            employee_id: loginData.employee_id,
            organization: loginData.organization,
            password_length: loginData.password.length,
            employee_id_type: typeof loginData.employee_id,
            organization_type: typeof loginData.organization
          })
          console.log('🔵 Exact values:', JSON.stringify(loginData))
          response = await adminLogin(formData.employee_id, formData.organization, formData.password)
          console.log('✅ Admin login response:', response)
          login({ role: 'admin', user_id: response.user_id }, response.access_token)
          console.log('🔵 Navigating to /admin...')
          navigate('/admin')
        }
      } else {
        // Register flow
        if (!isPassenger && formData.password !== formData.confirmPassword) {
          setError('Passwords do not match')
          setLoading(false)
          return
        }

        let response
        if (isPassenger) {
          console.log('🔵 Attempting passenger registration')
          response = await passengerRegister({
            name: formData.name,
            pnr: formData.pnr,
            phone: formData.phone,
            email: formData.email
          })
          console.log('✅ Passenger registration response:', response)
        } else {
          console.log('🔵 Attempting admin registration')
          response = await adminRegister({
            name: formData.name,
            employee_id: formData.employee_id,
            organization: formData.organization,
            email: formData.email,
            password: formData.password
          })
          console.log('✅ Admin registration response:', response)
        }
        
        setSuccess('Registration successful! Please login.')
        setIsLogin(true)
        setFormData({
          name: '',
          pnr: '',
          phone: '',
          email: '',
          employee_id: '',
          organization: '',
          password: '',
          confirmPassword: ''
        })
      }
    } catch (err) {
      console.error('❌ Error during', isLogin ? 'login' : 'registration', ':', err)
      console.error('❌ Error response:', err.response)
      console.error('❌ Error data:', err.response?.data)
      const errorMessage = err.response?.data?.detail || err.message || (isLogin ? 'Login failed' : 'Registration failed')
      setError(errorMessage)
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="min-h-screen bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center p-4">
      <div className="bg-white rounded-lg shadow-2xl p-8 max-w-md w-full">
        <div className="text-center mb-6">
          <h1 className="text-4xl font-bold text-primary mb-2">✈️ AeroTrust</h1>
          <p className="text-gray-600">Aviation Compensation Platform</p>
        </div>

        {/* Login/Register Toggle */}
        <div className="flex mb-4 bg-gray-100 rounded-lg p-1">
          <button
            onClick={() => {
              setIsLogin(true)
              setError('')
              setSuccess('')
            }}
            className={`flex-1 py-2 rounded-md transition font-semibold ${
              isLogin ? 'bg-primary text-white' : 'text-gray-600'
            }`}
          >
            Login
          </button>
          <button
            onClick={() => {
              setIsLogin(false)
              setError('')
              setSuccess('')
            }}
            className={`flex-1 py-2 rounded-md transition font-semibold ${
              !isLogin ? 'bg-primary text-white' : 'text-gray-600'
            }`}
          >
            Register
          </button>
        </div>

        {/* Role Selection */}
        <div className="flex mb-6 bg-gray-100 rounded-lg p-1">
          <button
            onClick={() => setIsPassenger(true)}
            className={`flex-1 py-2 rounded-md transition ${
              isPassenger ? 'bg-primary text-white' : 'text-gray-600'
            }`}
          >
            Passenger
          </button>
          <button
            onClick={() => setIsPassenger(false)}
            className={`flex-1 py-2 rounded-md transition ${
              !isPassenger ? 'bg-primary text-white' : 'text-gray-600'
            }`}
          >
            Admin
          </button>
        </div>

        <form onSubmit={handleSubmit} className="space-y-4">
          {/* Registration fields */}
          {!isLogin && (
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">
                Full Name
              </label>
              <input
                type="text"
                value={formData.name}
                onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                placeholder="John Doe"
                required
              />
            </div>
          )}

          {isPassenger ? (
            <>
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">
                  PNR Number
                </label>
                <input
                  type="text"
                  value={formData.pnr}
                  onChange={(e) => setFormData({ ...formData, pnr: e.target.value })}
                  className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                  placeholder="PNR123"
                  required
                />
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">
                  Phone Number
                </label>
                <input
                  type="tel"
                  value={formData.phone}
                  onChange={(e) => setFormData({ ...formData, phone: e.target.value })}
                  className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                  placeholder="9876543210"
                  required
                />
              </div>
              {!isLogin && (
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Email (Optional)
                  </label>
                  <input
                    type="email"
                    value={formData.email}
                    onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                    className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                    placeholder="john@example.com"
                  />
                </div>
              )}
            </>
          ) : (
            <>
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">
                  Employee ID
                </label>
                <input
                  type="text"
                  value={formData.employee_id}
                  onChange={(e) => setFormData({ ...formData, employee_id: e.target.value })}
                  className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                  placeholder="EMP778"
                  autoComplete="username"
                  required
                />
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">
                  Organization
                </label>
                <input
                  type="text"
                  value={formData.organization}
                  onChange={(e) => setFormData({ ...formData, organization: e.target.value })}
                  className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                  placeholder="IndiGo"
                  autoComplete="organization"
                  required
                />
              </div>
              {!isLogin && (
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Email
                  </label>
                  <input
                    type="email"
                    value={formData.email}
                    onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                    className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                    placeholder="admin@indigo.com"
                    required
                  />
                </div>
              )}
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">
                  Password
                </label>
                <input
                  type="password"
                  value={formData.password}
                  onChange={(e) => setFormData({ ...formData, password: e.target.value })}
                  className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                  placeholder="••••••••"
                  autoComplete="current-password"
                  required
                />
              </div>
              {!isLogin && (
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Confirm Password
                  </label>
                  <input
                    type="password"
                    value={formData.confirmPassword}
                    onChange={(e) => setFormData({ ...formData, confirmPassword: e.target.value })}
                    className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                    placeholder="••••••••"
                    required
                  />
                </div>
              )}
            </>
          )}

          {success && (
            <div className="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
              {success}
            </div>
          )}

          {error && (
            <div className="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
              {error}
            </div>
          )}

          <button
            type="submit"
            disabled={loading}
            className="w-full bg-primary text-white py-3 rounded-lg hover:bg-secondary transition font-semibold disabled:opacity-50"
          >
            {loading ? (isLogin ? 'Logging in...' : 'Registering...') : (isLogin ? 'Login' : 'Register')}
          </button>
        </form>
      </div>
    </div>
  )
}

export default Login
