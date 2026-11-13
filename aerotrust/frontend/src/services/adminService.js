import api from './api'

export const getAllClaims = async () => {
  const response = await api.get('/admin/claims')
  return response.data
}

export const getEvidenceFeed = async () => {
  const response = await api.get('/admin/evidence-feed')
  return response.data
}

export const viewLedger = async () => {
  const response = await api.get('/ledger/view')
  return response.data
}
