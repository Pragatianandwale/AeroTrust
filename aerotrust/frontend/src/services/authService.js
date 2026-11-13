import api from './api'

export const passengerLogin = async (pnr, phone) => {
  const response = await api.post('/auth/login/passenger', { pnr, phone })
  return response.data
}

export const adminLogin = async (employee_id, organization, password) => {
  const response = await api.post('/auth/login/admin', {
    employee_id,
    organization,
    password
  })
  return response.data
}

export const passengerRegister = async (data) => {
  const response = await api.post('/auth/register/passenger', data)
  return response.data
}

export const adminRegister = async (data) => {
  const response = await api.post('/auth/register/admin', data)
  return response.data
}
