import api from './api'

export const getFlightDetails = async (pnr) => {
  const response = await api.get(`/passenger/flight/${pnr}`)
  return response.data
}

export const generateClaim = async (pnr) => {
  const response = await api.post('/claim/generate', { pnr })
  return response.data
}

export const authorizePayment = async (claim_id) => {
  const response = await api.post('/claim/authorize', { claim_id })
  return response.data
}
