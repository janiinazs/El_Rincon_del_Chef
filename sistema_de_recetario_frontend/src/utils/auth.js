export function getToken() {
  return localStorage.getItem('token') || ''
}


export function getUsuario() {
  return JSON.parse(localStorage.getItem('usuario'))
}

export function logout() {
  localStorage.removeItem('token')
  localStorage.removeItem('usuario')
  window.location.href = '/login'
}
