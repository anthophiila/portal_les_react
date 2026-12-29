import { useEffect, useState } from 'react'
import { api } from '../../api'

const kosong = { nama: '', username: '', password: '', kelas_id: '' }

export default function Siswa() {
  const [siswa, setSiswa] = useState([])
  const [kelas, setKelas] = useState([])
  const [form, setForm] = useState(kosong)
  const [editId, setEditId] = useState(null)
  const [error, setError] = useState('')

  async function muat() {
    try {
      setSiswa(await api('siswa.php'))
      setKelas(await api('kelas.php'))
    } catch (err) {
      setError(err.message)
    }
  }

  useEffect(() => {
    muat()
  }, [])

  function ubah(e) {
    setForm({ ...form, [e.target.name]: e.target.value })
  }

  function batal() {
    setForm(kosong)
    setEditId(null)
    setError('')
  }

  function edit(s) {
    setEditId(s.id)
    setForm({ nama: s.nama, username: s.username, password: '', kelas_id: s.kelas_id ?? '' })
    setError('')
  }

  async function simpan(e) {
    e.preventDefault()
    setError('')
    try {
      await api(editId ? `siswa.php?id=${editId}` : 'siswa.php', {
        method: editId ? 'PUT' : 'POST',
        body: JSON.stringify(form),
      })
      batal()
      muat()
    } catch (err) {
      setError(err.message)
    }
  }

  async function hapus(s) {
    if (!window.confirm(`Hapus ${s.nama}? Riwayat pengajuannya ikut terhapus.`)) return
    try {
      await api(`siswa.php?id=${s.id}`, { method: 'DELETE' })
      if (editId === s.id) batal()
      muat()
    } catch (err) {
      setError(err.message)
    }
  }

  return (
    <>
      <h4 className="mb-3">Data Siswa</h4>
      {error && <div className="alert alert-danger">{error}</div>}

      <form className="row g-2 mb-4" onSubmit={simpan}>
        <div className="col-md-3">
          <input className="form-control" name="nama" placeholder="Nama" required
            value={form.nama} onChange={ubah} />
        </div>
        <div className="col-md-2">
          <input className="form-control" name="username" placeholder="Username" required
            value={form.username} onChange={ubah} />
        </div>
        <div className="col-md-3">
          <input className="form-control" name="password" type="password" minLength={6}
            placeholder={editId ? 'Password baru (opsional)' : 'Password'}
            required={!editId} value={form.password} onChange={ubah} />
        </div>
        <div className="col-md-2">
          <select className="form-select" name="kelas_id" value={form.kelas_id} onChange={ubah}>
            <option value="">Tanpa kelas</option>
            {kelas.map((k) => (
              <option key={k.id} value={k.id}>{k.nama_kelas}</option>
            ))}
          </select>
        </div>
        <div className="col-md-2 d-flex gap-2">
          <button className="btn btn-primary">{editId ? 'Simpan' : 'Tambah'}</button>
          {editId && <button type="button" className="btn btn-secondary" onClick={batal}>Batal</button>}
        </div>
      </form>

      <div className="table-responsive">
        <table className="table table-striped">
          <thead>
            <tr><th>Nama</th><th>Username</th><th>Kelas</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            {siswa.map((s) => (
              <tr key={s.id}>
                <td>{s.nama}</td>
                <td>{s.username}</td>
                <td>{s.nama_kelas ?? '-'}</td>
                <td>
                  <button className="btn btn-sm btn-warning me-2" onClick={() => edit(s)}>Edit</button>
                  <button className="btn btn-sm btn-danger" onClick={() => hapus(s)}>Hapus</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </>
  )
}