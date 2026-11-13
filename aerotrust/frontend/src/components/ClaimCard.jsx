const ClaimCard = ({ claim, onAuthorize }) => {
  const getStatusColor = (status) => {
    switch (status) {
      case 'Approved':
        return 'bg-green-100 text-green-800'
      case 'Pending':
        return 'bg-yellow-100 text-yellow-800'
      case 'Rejected':
        return 'bg-red-100 text-red-800'
      default:
        return 'bg-gray-100 text-gray-800'
    }
  }

  return (
    <div className="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
      <div className="flex justify-between items-start mb-4">
        <div>
          <h3 className="text-lg font-bold text-gray-800">{claim.claim_id}</h3>
          <p className="text-sm text-gray-600">Flight: {claim.flight_id}</p>
        </div>
        <span className={`px-3 py-1 rounded-full text-xs font-semibold ${getStatusColor(claim.status)}`}>
          {claim.status}
        </span>
      </div>
      
      <div className="space-y-2 mb-4">
        <div className="flex justify-between">
          <span className="text-gray-600">Fault Type:</span>
          <span className="font-semibold">{claim.fault_type}</span>
        </div>
        <div className="flex justify-between">
          <span className="text-gray-600">Payout:</span>
          <span className="font-bold text-green-600">₹{claim.payout.toLocaleString()}</span>
        </div>
        <div className="flex justify-between">
          <span className="text-gray-600">PNR:</span>
          <span className="font-mono text-sm">{claim.pnr}</span>
        </div>
      </div>

      {claim.status === 'Pending' && onAuthorize && (
        <button
          onClick={() => onAuthorize(claim.claim_id)}
          className="w-full bg-primary text-white py-2 rounded hover:bg-secondary transition"
        >
          Authorize Payment
        </button>
      )}
    </div>
  )
}

export default ClaimCard
