import { useState, useEffect } from 'react'
import Navbar from '../components/Navbar'
import { viewLedger } from '../services/adminService'

const LedgerView = () => {
  const [ledger, setLedger] = useState({ evidence_ledger: [], settlements: [] })
  const [activeTab, setActiveTab] = useState('evidence')

  useEffect(() => {
    loadLedger()
  }, [])

  const loadLedger = async () => {
    try {
      const data = await viewLedger()
      setLedger(data)
    } catch (error) {
      console.error('Failed to load ledger:', error)
    }
  }

  return (
    <div className="min-h-screen bg-gray-100">
      <Navbar />
      
      <div className="container mx-auto px-4 py-8">
        <h1 className="text-3xl font-bold mb-4">Blockchain-like Ledger</h1>
        <p className="text-gray-600 mb-8">
          Immutable cryptographic proof of all transactions and evidence
        </p>

        {/* Tabs */}
        <div className="flex space-x-4 mb-6">
          <button
            onClick={() => setActiveTab('evidence')}
            className={`px-6 py-3 rounded-lg font-semibold transition ${
              activeTab === 'evidence'
                ? 'bg-primary text-white'
                : 'bg-white text-gray-700 hover:bg-gray-50'
            }`}
          >
            Evidence Ledger
          </button>
          <button
            onClick={() => setActiveTab('settlements')}
            className={`px-6 py-3 rounded-lg font-semibold transition ${
              activeTab === 'settlements'
                ? 'bg-primary text-white'
                : 'bg-white text-gray-700 hover:bg-gray-50'
            }`}
          >
            Settlements
          </button>
        </div>

        {/* Evidence Ledger */}
        {activeTab === 'evidence' && (
          <div className="space-y-4">
            {ledger.evidence_ledger.map((item, index) => (
              <div key={index} className="bg-white rounded-lg shadow-md p-6">
                <div className="flex items-center justify-between mb-4">
                  <h3 className="font-bold text-lg">🔒 {item.case_uuid}</h3>
                  <span className="text-xs text-gray-500">
                    {new Date(item.timestamp).toLocaleString()}
                  </span>
                </div>
                <div className="grid grid-cols-2 gap-4 text-sm">
                  <div>
                    <p className="text-gray-600">Flight ID:</p>
                    <p className="font-semibold">{item.flight_id}</p>
                  </div>
                  <div>
                    <p className="text-gray-600">Fault Type:</p>
                    <p className="font-semibold">{item.fault_type}</p>
                  </div>
                  <div className="col-span-2">
                    <p className="text-gray-600">YOLO Log:</p>
                    <p className="font-mono text-xs bg-gray-50 p-2 rounded">
                      {item.yolo_log}
                    </p>
                  </div>
                  <div className="col-span-2">
                    <p className="text-gray-600">Whisper Hash (SHA-256):</p>
                    <p className="font-mono text-xs bg-gray-50 p-2 rounded break-all">
                      {item.whisper_hash}
                    </p>
                  </div>
                </div>
              </div>
            ))}
          </div>
        )}

        {/* Settlements */}
        {activeTab === 'settlements' && (
          <div className="space-y-4">
            {ledger.settlements.map((item, index) => (
              <div key={index} className="bg-white rounded-lg shadow-md p-6">
                <div className="flex items-center justify-between mb-4">
                  <h3 className="font-bold text-lg">💰 {item.claim_id}</h3>
                  <span className={`px-3 py-1 rounded-full text-xs font-semibold ${
                    item.status === 'Approved'
                      ? 'bg-green-100 text-green-800'
                      : 'bg-yellow-100 text-yellow-800'
                  }`}>
                    {item.status}
                  </span>
                </div>
                <div className="grid grid-cols-2 gap-4 text-sm">
                  <div>
                    <p className="text-gray-600">PNR:</p>
                    <p className="font-mono">{item.pnr}</p>
                  </div>
                  <div>
                    <p className="text-gray-600">Flight ID:</p>
                    <p className="font-semibold">{item.flight_id}</p>
                  </div>
                  <div>
                    <p className="text-gray-600">Fault Type:</p>
                    <p className="font-semibold">{item.fault_type}</p>
                  </div>
                  <div>
                    <p className="text-gray-600">Payout:</p>
                    <p className="font-bold text-green-600">₹{item.payout.toLocaleString()}</p>
                  </div>
                  {item.transaction_hash && (
                    <div className="col-span-2">
                      <p className="text-gray-600">Transaction Hash (SHA-256):</p>
                      <p className="font-mono text-xs bg-gray-50 p-2 rounded break-all">
                        {item.transaction_hash}
                      </p>
                    </div>
                  )}
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  )
}

export default LedgerView
