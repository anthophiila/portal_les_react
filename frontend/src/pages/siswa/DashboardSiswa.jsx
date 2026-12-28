import { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'
import { api } from '../../api'

export default function DashboardSiswa() {
  const [data, setData] = useState(null)
  const [error, setError] = useState('')

  useEffect(() => {
    api('kelas.php')
      .then(setData)
      .catch((err) => setError(err.message))
  }, [])

  if (error) return <div className="alert alert-danger">{error}</div>
  if (!data) return <p>Memuat...</p>

  const { kelas_asli, tersedia } = data

  if (!kelas_asli) {
    return <div className="alert alert-warning">Kamu belum punya kelas. Hubungi admin.</div>
  }

  return (
    <>
      <div className="alert alert-info">
        Kelas kamu: <strong>{kelas_asli.nama_kelas}</strong>, {kelas_asli.tanggal}, {kelas_asli.waktu_sesi}
      </div>

      <h4 className="mb-3">Kelas pengganti yang tersedia</h4>
      {tersedia.length === 0 && <p>Belum ada kelas yang tersedia.</p>}

      <div className="row g-3">
        {tersedia.map((k) => (
          <div className="col-md-4" key={k.id}>
            <div className="card h-100">
              <div className="card-body">
                <h5 className="card-title">{k.nama_kelas}</h5>
                <p className="card-text">
                  {k.tanggal}<br />
                  {k.waktu_sesi}<br />
                  Sisa kuota: {k.sisa_kuota}
                </p>
                <Link to={`/siswa/ajukan/${k.id}`} className="btn btn-primary">Ajukan</Link>
              </div>
            </div>
          </div>
        ))}
      </div>
    </>
  )
}
