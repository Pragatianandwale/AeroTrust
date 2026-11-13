import { useNavigate } from 'react-router-dom'

const Home = () => {
  const navigate = useNavigate()

  return (
    <div className="min-h-screen bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center p-4">
      <div className="max-w-4xl w-full">
        <div className="text-center mb-12">
          <h1 className="text-6xl font-bold text-white mb-4">✈️ AeroTrust</h1>
          <p className="text-2xl text-blue-100 mb-2">AI-Powered Aviation Compensation Platform</p>
          <p className="text-lg text-blue-200">Instant, Transparent, Automated Flight Delay Compensation</p>
        </div>

        <div className="grid md:grid-cols-2 gap-6">
          {/* Passenger Card */}
          <div className="bg-white rounded-lg shadow-2xl p-8 hover:shadow-3xl transition transform hover:-translate-y-1">
            <div className="text-center mb-6">
              <div className="text-6xl mb-4">👤</div>
              <h2 className="text-3xl font-bold text-gray-800 mb-2">Passenger</h2>
              <p className="text-gray-600">File claims and track compensation</p>
            </div>
            
            <div className="space-y-3 mb-6">
              <div className="flex items-center text-gray-700">
                <span className="text-green-500 mr-2">✓</span>
                <span>One-click claim generation</span>
              </div>
              <div className="flex items-center text-gray-700">
                <span className="text-green-500 mr-2">✓</span>
                <span>AI-verified fault detection</span>
              </div>
              <div className="flex items-center text-gray-700">
                <span className="text-green-500 mr-2">✓</span>
                <span>Instant UPI payment</span>
              </div>
              <div className="flex items-center text-gray-700">
                <span className="text-green-500 mr-2">✓</span>
                <span>Real-time status tracking</span>
              </div>
            </div>

            <button
              onClick={() => navigate('/passenger')}
              className="w-full bg-blue-600 text-white py-4 rounded-lg hover:bg-blue-700 transition font-bold text-lg"
            >
              Enter as Passenger
            </button>
          </div>

          {/* Admin Card */}
          <div className="bg-white rounded-lg shadow-2xl p-8 hover:shadow-3xl transition transform hover:-translate-y-1">
            <div className="text-center mb-6">
              <div className="text-6xl mb-4">👨‍💼</div>
              <h2 className="text-3xl font-bold text-gray-800 mb-2">Admin</h2>
              <p className="text-gray-600">Manage claims and view evidence</p>
            </div>
            
            <div className="space-y-3 mb-6">
              <div className="flex items-center text-gray-700">
                <span className="text-green-500 mr-2">✓</span>
                <span>Live AI evidence feed</span>
              </div>
              <div className="flex items-center text-gray-700">
                <span className="text-green-500 mr-2">✓</span>
                <span>Claims management</span>
              </div>
              <div className="flex items-center text-gray-700">
                <span className="text-green-500 mr-2">✓</span>
                <span>Payment authorization</span>
              </div>
              <div className="flex items-center text-gray-700">
                <span className="text-green-500 mr-2">✓</span>
                <span>Immutable ledger view</span>
              </div>
            </div>

            <button
              onClick={() => navigate('/admin')}
              className="w-full bg-indigo-600 text-white py-4 rounded-lg hover:bg-indigo-700 transition font-bold text-lg"
            >
              Enter as Admin
            </button>
          </div>
        </div>

        <div className="mt-8 text-center">
          <p className="text-blue-100 text-sm">
            Demo Mode: No login required • Full platform access
          </p>
        </div>
      </div>
    </div>
  )
}

export default Home
