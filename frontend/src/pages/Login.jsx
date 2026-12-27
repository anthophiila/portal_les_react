import { useState } from 'react'
import { api } from '../api'

export default function Login({ onLogin }) {
  const [username, setUsername] = useState('')
  const [password, setPassword] = useState('')
  const [error, setError] = useState('')

  async function handleSubmit(e) {
    e.preventDefault()
    setError('')
    try {
      const user = await api('login.php', {
        method: 'POST',
        body: JSON.stringify({ username, password }),
      })
      onLogin(user)
    } catch (err) {
      setError(err.message)
    }
  }

  return (
    <div className="container mt-5" style={{ maxWidth: 380 }}>
      <h3 className="mb-3 text-center">Portal Les</h3>
      {error && <div className="alert alert-danger">{error}</div>}
      <form onSubmit={handleSubmit}>
        <input className="form-control mb-2" placeholder="Username" required
          value={username} onChange={(e) => setUsername(e.target.value)} />
        <input className="form-control mb-3" type="password" placeholder="Password" required
          value={password} onChange={(e) => setPassword(e.target.value)} />
        <button className="btn btn-primary w-100">Login</button>
      </form>
    </div>
  )
}
