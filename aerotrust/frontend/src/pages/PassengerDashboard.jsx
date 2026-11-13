import { useState, useEffect } from 'react'
import { useAuth } from '../context/AuthContext'
import Navbar from '../components/Navbar'
import Timeline from '../components/Timeline'
import QRModal from '../components/QRModal'
import { getFlightDetails, generateClaim } from '../services/claimService'

const PassengerDashboard = () => {
  // const { user } = useAuth() // Disabled for demo
  const [flight, setFlight] = useState(null)
  const [claim, setClaim] = useState(null)
  const [loading, setLoading] = useState(false)
  const [showQR, setShowQR] = useState(false)
  const [pnr, setPnr] = useState('PNR123') // Default for demo
  const [pnrInput, setPnrInput] = useState('PNR123')
  const [error, setError] = useState('')

  useEffect(() => {
    loadFlightDetails()
  }, [])

  const loadFlightDetails = async () => {
    setError('')
    try {
      const data = await getFlightDetails(pnr)
      setFlight(data)
      setClaim(null) // Reset claim when loading new flight
    } catch (error) {
      console.error('Failed to load flight details:', error)
      setError('Flight not found for this PNR')
      setFlight(null)
    }
  }

  const handleSearchPNR = () => {
    setPnr(pnrInput)
    setTimeout(loadFlightDetails, 100)
  }

  const handleGenerateClaim = async () => {
    setLoading(true)
    try {
      const claimData = await generateClaim(pnr)
      setClaim(claimData)
    } catch (error) {
      console.error('Failed to generate claim:', error)
      alert('Failed to generate claim')
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="min-h-screen bg-gray-100">
      <Navbar />
      
      <div className="container mx-auto px-4 py-8">
        <h1 className="text-3xl font-bold mb-8">Passenger Dashboard</h1>

        {/* PNR Search */}
        <div className="bg-white rounded-lg shadow-md p-6 mb-6">
          <h2 className="text-xl font-bold mb-4">Search Your Flight</h2>
          <div className="flex gap-4">
            <input
              type="text"
              value={pnrInput}
              onChange={(e) => setPnrInput(e.target.value.toUpperCase())}
              className="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
              placeholder="Enter PNR (e.g., PNR123)"
            />
            <button
              onClick={handleSearchPNR}
              className="px-6 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition font-semibold"
            >
              Search
            </button>
          </div>
          <div className="mt-3 text-sm text-gray-600">
            <p>Try these PNRs: PNR123, PNR789, PNR202, PNR404, PNR606</p>
          </div>
          {error && (
            <div className="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
              {error}
            </div>
          )}
        </div>

        {/* Flight Details Card */}
        {flight && (
          <div className="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 className="text-xl font-bold mb-4">Flight Details</h2>
            <div className="grid grid-cols-2 gap-4">
              <div>
                <p className="text-gray-600">Flight ID</p>
                <p className="font-semibold">{flight.flight_id}</p>
              </div>
              <div>
                <p className="text-gray-600">PNR</p>
                <p className="font-mono">{pnr}</p>
              </div>
              <div>
                <p className="text-gray-600">Scheduled Departure</p>
                <p className="font-semibold">
                  {new Date(flight.scheduled_departure).toLocaleString()}
                </p>
              </div>
              <div>
                <p className="text-gray-600">Actual Departure</p>
                <p className="font-semibold text-red-600">
                  {new Date(flight.actual_departure).toLocaleString()}
                </p>
              </div>
              <div>
                <p className="text-gray-600">Gate</p>
                <p className="font-semibold">{flight.gate_id}</p>
              </div>
              <div>
                <p className="text-gray-600">Status</p>
                <p className="font-semibold text-yellow-600">{flight.status}</p>
              </div>
            </div>
          </div>
        )}

        {/* One-Click Claim Button */}
        {!claim && (
          <button
            onClick={handleGenerateClaim}
            disabled={loading}
            className="w-full bg-primary text-white py-4 rounded-lg hover:bg-secondary transition font-bold text-lg disabled:opacity-50"
          >
            {loading ? 'Generating Claim...' : '🚀 One-Click Claim'}
          </button>
        )}

        {/* Claim Result */}
        {claim && (
          <div className="space-y-6">
            <div className="bg-white rounded-lg shadow-md p-6">
              <h2 className="text-xl font-bold mb-4">Claim Generated</h2>
              <div className="grid grid-cols-2 gap-4 mb-4">
                <div>
                  <p className="text-gray-600">Claim ID</p>
                  <p className="font-mono font-bold">{claim.claim_id}</p>
                </div>
                <div>
                  <p className="text-gray-600">Status</p>
                  <p className={`font-semibold ${
                    claim.status === 'Approved' ? 'text-green-600' : 
                    claim.status === 'Pending' ? 'text-yellow-600' : 'text-red-600'
                  }`}>
                    {claim.status}
                  </p>
                </div>
                <div>
                  <p className="text-gray-600">Fault Type</p>
                  <p className="font-semibold">{claim.fault_type}</p>
                </div>
                <div>
                  <p className="text-gray-600">Payout Amount</p>
                  <p className="font-bold text-green-600 text-2xl">
                    ₹{claim.payout.toLocaleString()}
                  </p>
                </div>
              </div>

              {claim.upi_qr && (
                <button
                  onClick={() => setShowQR(true)}
                  className="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition font-semibold"
                >
                  View Payment QR Code
                </button>
              )}
            </div>

            {/* AI Timeline */}
            <div className="bg-white rounded-lg shadow-md p-6">
              <h2 className="text-xl font-bold mb-4">AI Verification Timeline</h2>
              <Timeline timeline={claim.timeline} />
            </div>
          </div>
        )}
      </div>

      {claim?.upi_qr && (
        <QRModal upiQr={claim.upi_qr} onClose={() => setShowQR(false)} />
      )}
    </div>
  )
}

export default PassengerDashboard
