import { useState } from 'react'
import { Link, useNavigate, useParams } from 'react-router-dom'
import { api } from '../../api'

export default function FormPengajuan() {
  const { kelasId } = useParams()
  const navigate = useNavigate()
  const [alasan, setAlasan] = useState('')
  const [error, setError] = useState('')

  async function kirim(e) {
    e.preventDefault()
    setError('')
    const data = new FormData()
    data.append('kelas_id', kelasId)
    data.append('alasan', alasan)
    try {
      await api('pengajuan.php', { method: 'POST', body: data })
      navigate('/siswa/riwayat')
    } catch (err) {
      setError(err.message)
    }
  }

  return (
    <div style={{ maxWidth: 520 }}>
      <h4 className="mb-3">Ajukan Kelas Pengganti</h4>
      {error && <div className="alert alert-danger">{error}</div>}
      <form onSubmit={kirim}>
        <label className="form-label" htmlFor="alasan">Alasan</label>
        <textarea id="alasan" className="form-control mb-3" rows="4" required
          value={alasan} onChange={(e) => setAlasan(e.target.value)} />
        <button className="btn btn-primary me-2">Kirim</button>
        <Link to="/siswa" className="btn btn-secondary">Kembali</Link>
      </form>
    </div>
  )
}
