import { useEffect, useState } from 'react'
import { api } from '../../api'

const warna = { Pending: 'warning', Accepted: 'success', Rejected: 'danger' }

export default function Riwayat() {
  const [data, setData] = useState([])
  const [error, setError] = useState('')

  useEffect(() => {
    api('pengajuan.php')
      .then(setData)
      .catch((err) => setError(err.message))
  }, [])

  return (
    <>
      <h4 className="mb-3">Riwayat Pengajuan</h4>
      {error && <div className="alert alert-danger">{error}</div>}
      <div className="table-responsive">
        <table className="table table-striped">
          <thead>
            <tr><th>Dari</th><th>Ke</th><th>Alasan</th><th>Status</th></tr>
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
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </>
  )
}
