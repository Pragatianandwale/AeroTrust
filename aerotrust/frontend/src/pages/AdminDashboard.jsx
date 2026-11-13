import { useState, useEffect } from 'react'
import Navbar from '../components/Navbar'
import ClaimCard from '../components/ClaimCard'
import { getAllClaims, getEvidenceFeed } from '../services/adminService'
import { authorizePayment } from '../services/claimService'

const AdminDashboard = () => {
  const [claims, setClaims] = useState([])
  const [evidence, setEvidence] = useState([])
  const [activeTab, setActiveTab] = useState('claims')
  const [loading, setLoading] = useState(false)

  useEffect(() => {
    loadData()
    // Refresh data every 10 seconds for live updates
    const interval = setInterval(loadData, 10000)
    return () => clearInterval(interval)
  }, [])

  const loadData = async () => {
    try {
      const [claimsData, evidenceData] = await Promise.all([
        getAllClaims(),
        getEvidenceFeed()
      ])
      setClaims(claimsData.claims)
      setEvidence(evidenceData.evidence)
    } catch (error) {
      console.error('Failed to load data:', error)
    }
  }

  const handleAuthorize = async (claimId) => {
    setLoading(true)
    try {
      await authorizePayment(claimId)
      alert('Payment authorized successfully!')
      loadData() // Reload data
    } catch (error) {
      console.error('Failed to authorize payment:', error)
      alert('Failed to authorize payment')
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="min-h-screen bg-gray-100">
      <Navbar />
      
      <div className="container mx-auto px-4 py-8">
        <h1 className="text-3xl font-bold mb-8">Admin Dashboard</h1>

        {/* Tabs */}
        <div className="flex space-x-4 mb-6">
          <button
            onClick={() => setActiveTab('claims')}
            className={`px-6 py-3 rounded-lg font-semibold transition ${
              activeTab === 'claims'
                ? 'bg-primary text-white'
                : 'bg-white text-gray-700 hover:bg-gray-50'
            }`}
          >
            Claims ({claims.length})
          </button>
          <button
            onClick={() => setActiveTab('evidence')}
            className={`px-6 py-3 rounded-lg font-semibold transition ${
              activeTab === 'evidence'
                ? 'bg-primary text-white'
                : 'bg-white text-gray-700 hover:bg-gray-50'
            }`}
          >
            Live Evidence Feed
          </button>
        </div>

        {/* Claims Tab */}
        {activeTab === 'claims' && (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {claims.map((claim) => (
              <ClaimCard
                key={claim.claim_id}
                claim={claim}
                onAuthorize={handleAuthorize}
              />
            ))}
            {claims.length === 0 && (
              <div className="col-span-3 text-center py-12 text-gray-500">
                No claims found
              </div>
            )}
          </div>
        )}

        {/* Evidence Feed Tab */}
        {activeTab === 'evidence' && (
          <div className="space-y-4">
            {evidence.map((item, index) => (
              <div key={index} className="bg-white rounded-lg shadow-md p-6">
                <div className="flex justify-between items-start mb-4">
                  <div>
                    <h3 className="font-bold text-lg">{item.case_uuid}</h3>
                    <p className="text-sm text-gray-600">Flight: {item.flight_id}</p>
                  </div>
                  <span className={`px-3 py-1 rounded-full text-xs font-semibold ${
                    item.verified
                      ? 'bg-green-100 text-green-800'
                      : 'bg-red-100 text-red-800'
                  }`}>
                    {item.verified ? 'Verified' : 'Not Verified'}
                  </span>
                </div>
                
                <div className="space-y-2">
                  <div>
                    <p className="text-sm font-semibold text-gray-700">YOLO Detection:</p>
                    <p className="text-sm text-gray-600">{item.yolo_log}</p>
                  </div>
                  <div>
                    <p className="text-sm font-semibold text-gray-700">Whisper Hash:</p>
                    <p className="text-xs font-mono text-gray-500">{item.whisper_hash}</p>
                  </div>
                  <div className="grid grid-cols-3 gap-4">
                    <div>
                      <p className="text-sm font-semibold text-gray-700">Weather:</p>
                      <p className="text-sm text-gray-600">{item.weather}</p>
                    </div>
                    <div>
                      <p className="text-sm font-semibold text-gray-700">Fault Type:</p>
                      <p className="text-sm text-gray-600">{item.fault_type}</p>
                    </div>
                    <div>
                      <p className="text-sm font-semibold text-gray-700">Timestamp:</p>
                      <p className="text-sm text-gray-600">
                        {new Date(item.timestamp).toLocaleString()}
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            ))}
            {evidence.length === 0 && (
              <div className="text-center py-12 text-gray-500">
                No evidence found
              </div>
            )}
          </div>
        )}
      </div>
    </div>
  )
}

export default AdminDashboard
