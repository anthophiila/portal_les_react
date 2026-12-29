import { useEffect, useState } from 'react'
import { api } from '../../api'

const warna = { Pending: 'warning', Accepted: 'success', Rejected: 'danger' }

export default function Riwayat() {
  const [data, setData] = useState([])
  const [error, setError] = useState('')

  function muat() {git add backend/pengajuan.php frontend/src/pages/siswa/Riwayat.jsx
    api('pengajuan.php')
      .then(setData)
      .catch((err) => setError(err.message))
  }

  useEffect(() => {
    muat()
  }, [])

  async function edit(p) {
    const alasan = window.prompt('Ubah alasan:', p.alasan)
    if (alasan === null) return
    setError('')
    try {
      await api(`pengajuan.php?id=${p.id}`, { method: 'PUT', body: JSON.stringify({ alasan }) })
    } catch (err) {
      setError(err.message)
    }
    muat()
  }

  async function batalkan(p) {
    if (!window.confirm('Batalkan pengajuan ini?')) return
    setError('')
    try {
      await api(`pengajuan.php?id=${p.id}`, { method: 'DELETE' })
    } catch (err) {
      setError(err.message)
    }
    muat()
  }

  return (
    <>
      <h4 className="mb-3">Riwayat Pengajuan</h4>
      {error && <div className="alert alert-danger">{error}</div>}
      <div className="table-responsive">
        <table className="table table-striped">
          <thead>
            <tr><th>Dari</th><th>Ke</th><th>Alasan</th><th>Status</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            {data.map((p) => (
              <tr key={p.id}>
                <td>{p.kelas_lama}</td>
                <td>{p.kelas_pengganti}</td>
                <td>{p.alasan}</td>
                <td>
                  <span className={`badge text-bg-${warna[p.status]}`}>{p.status}</span>
                  {p.alasan_penolakan && <div className="small">{p.alasan_penolakan}</div>}
                </td>
                <td>
                  {p.status === 'Pending' && (
                    <>
                      <button className="btn btn-sm btn-warning me-2" onClick={() => edit(p)}>Edit</button>
                      <button className="btn btn-sm btn-danger" onClick={() => batalkan(p)}>Batalkan</button>
                    </>
                  )}
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </>
  )
}
