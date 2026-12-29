import { useEffect, useState } from 'react'
import { api } from '../../api'

const kosong = { nama_kelas: '', level: 'Basic', tanggal: '', waktu_sesi: '', kuota_maksimal: 10 }

export default function Kelas() {
  const [kelas, setKelas] = useState([])
  const [form, setForm] = useState(kosong)
  const [editId, setEditId] = useState(null)
  const [error, setError] = useState('')

  async function muat() {
    try {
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

  function edit(k) {
    setEditId(k.id)
    setForm({ ...k })
    setError('')
  }

  async function simpan(e) {
    e.preventDefault()
    setError('')
    try {
      await api(editId ? `kelas.php?id=${editId}` : 'kelas.php', {
        method: editId ? 'PUT' : 'POST',
        body: JSON.stringify(form),
      })
      batal()
      muat()
    } catch (err) {
      setError(err.message)
    }
  }

  async function hapus(k) {
    if (!window.confirm(`Hapus kelas ${k.nama_kelas}?`)) return
    setError('')
    try {
      await api(`kelas.php?id=${k.id}`, { method: 'DELETE' })
      if (editId === k.id) batal()
      muat()
    } catch (err) {
      setError(err.message)
    }
  }

  return (
    <>
      <h4 className="mb-3">Data Kelas</h4>
      {error && <div className="alert alert-danger">{error}</div>}

      <form className="row g-2 mb-4" onSubmit={simpan}>
        <div className="col-md-3">
          <input className="form-control" name="nama_kelas" placeholder="Nama kelas" required
            value={form.nama_kelas} onChange={ubah} />
        </div>
        <div className="col-md-2">
          <select className="form-select" name="level" value={form.level} onChange={ubah}>
            <option>Basic</option>
            <option>Intermediate</option>
            <option>Advanced</option>
          </select>
        </div>
        <div className="col-md-2">
          <input className="form-control" type="date" name="tanggal" required
            value={form.tanggal} onChange={ubah} />
        </div>
        <div className="col-md-2">
          <input className="form-control" name="waktu_sesi" placeholder="Sesi" required
            value={form.waktu_sesi} onChange={ubah} />
        </div>
        <div className="col-md-1">
          <input className="form-control" type="number" min="1" name="kuota_maksimal" required
            title="Kuota" value={form.kuota_maksimal} onChange={ubah} />
        </div>
        <div className="col-md-2 d-flex gap-2">
          <button className="btn btn-primary">{editId ? 'Simpan' : 'Tambah'}</button>
          {editId && <button type="button" className="btn btn-secondary" onClick={batal}>Batal</button>}
        </div>
      </form>

      <div className="table-responsive">
        <table className="table table-striped">
          <thead>
            <tr><th>Nama</th><th>Level</th><th>Tanggal</th><th>Sesi</th><th>Sisa / Kuota</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            {kelas.map((k) => (
              <tr key={k.id}>
                <td>{k.nama_kelas}</td>
                <td>{k.level}</td>
                <td>{k.tanggal}</td>
                <td>{k.waktu_sesi}</td>
                <td>{k.sisa_kuota} / {k.kuota_maksimal}</td>
                <td>
                  <button className="btn btn-sm btn-warning me-2" onClick={() => edit(k)}>Edit</button>
                  <button className="btn btn-sm btn-danger" onClick={() => hapus(k)}>Hapus</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </>
  )
}
