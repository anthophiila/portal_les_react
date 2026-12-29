import { useEffect, useState } from 'react'
import { api } from '../../api'

const warna = { Pending: 'warning', Accepted: 'success', Rejected: 'danger' }

export default function Approval() {
  const [data, setData] = useState([])
  const [error, setError] = useState('')

  function muat() {
    api('pengajuan.php')
      .then(setData)
      .catch((err) => setError(err.message))
  }

  useEffect(() => {
    muat()
  }, [])

  async function proses(p, aksi) {
    let alasan = ''
    if (aksi === 'tolak') {
      alasan = window.prompt('Alasan penolakan:')
      if (alasan === null) return
    } else if (!window.confirm(`Terima pengajuan ${p.nama_siswa}?`)) {
      return
    }
    setError('')
    try {
      await api(`approval.php?id=${p.id}`, {
        method: 'POST',
        body: JSON.stringify({ aksi, alasan }),
      })
    } catch (err) {
      setError(err.message)
    }
    muat()
  }

  return (
    <>
      <h4 className="mb-3">Pengajuan Siswa</h4>
      {error && <div className="alert alert-danger">{error}</div>}
      <div className="table-responsive">
        <table className="table table-striped">
          <thead>
            <tr><th>Siswa</th><th>Dari</th><th>Ke</th><th>Alasan</th><th>Bukti</th><th>Status</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            {data.map((p) => (
              <tr key={p.id}>
                <td>{p.nama_siswa}</td>
                <td>{p.kelas_lama}</td>
                <td>{p.kelas_pengganti}</td>
                <td>{p.alasan}</td>
                <td>
                  {p.file_bukti
                    ? <a href={`/api/bukti.php?id=${p.id}`} target="_blank" rel="noreferrer">Lihat</a>
                    : '-'}
                </td>
                <td><span className={`badge text-bg-${warna[p.status]}`}>{p.status}</span></td>
                <td>
                  {p.status === 'Pending' && (
                    <>
                      <button className="btn btn-sm btn-success me-2" onClick={() => proses(p, 'terima')}>Terima</button>
                      <button className="btn btn-sm btn-danger" onClick={() => proses(p, 'tolak')}>Tolak</button>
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
