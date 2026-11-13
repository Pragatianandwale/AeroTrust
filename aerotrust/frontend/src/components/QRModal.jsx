import { QRCodeSVG } from 'qrcode.react'

const QRModal = ({ upiQr, onClose }) => {
  if (!upiQr) return null

  return (
    <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div className="bg-white rounded-lg p-8 max-w-md w-full">
        <h2 className="text-2xl font-bold mb-4 text-center">Payment QR Code</h2>
        <div className="flex justify-center mb-4">
          <QRCodeSVG value={upiQr} size={256} />
        </div>
        <p className="text-center text-gray-600 mb-4">
          Scan this QR code with any UPI app to receive your compensation
        </p>
        <button
          onClick={onClose}
          className="w-full bg-primary text-white py-2 rounded hover:bg-secondary transition"
        >
          Close
        </button>
      </div>
    </div>
  )
}

export default QRModal
