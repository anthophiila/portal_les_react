import { useEffect, useState } from 'react'
import { Navigate, Route, Routes } from 'react-router-dom'
import { api } from './api'
import Layout from './components/Layout'
import Login from './pages/Login'
import Kelas from './pages/admin/Kelas'
import Siswa from './pages/admin/Siswa'
import Approval from './pages/admin/Approval'
import DashboardSiswa from './pages/siswa/DashboardSiswa'
import FormPengajuan from './pages/siswa/FormPengajuan'
import Riwayat from './pages/siswa/Riwayat'

export default function App() {
  const [user, setUser] = useState(null)
  const [memuat, setMemuat] = useState(true)

  // Cek apakah sudah login (supaya refresh tidak logout)
  useEffect(() => {
    api('me.php')
      .then(setUser)
      .catch(() => setUser(null))
      .finally(() => setMemuat(false))
  }, [])

  async function logout() {
    await api('logout.php', { method: 'POST' })
    setUser(null)
  }

  if (memuat) return <p className="text-center mt-5">Memuat...</p>

  if (!user) {
    return (
      <Routes>
        <Route path="/login" element={<Login onLogin={setUser} />} />
        <Route path="*" element={<Navigate to="/login" replace />} />
      </Routes>
    )
  }

  const awal = user.role === 'admin' ? '/admin/kelas' : '/siswa'

  return (
    <Routes>
      <Route element={<Layout user={user} onLogout={logout} />}>
        {user.role === 'admin' ? (
          <>
            <Route path="/admin/kelas" element={<Kelas />} />
            <Route path="/admin/siswa" element={<Siswa />} />
            <Route path="/admin/approval" element={<Approval />} />
          </>
        ) : (
          <>
            <Route path="/siswa" element={<DashboardSiswa />} />
            <Route path="/siswa/ajukan/:kelasId" element={<FormPengajuan />} />
            <Route path="/siswa/riwayat" element={<Riwayat />} />
          </>
        )}
      </Route>
      <Route path="*" element={<Navigate to={awal} replace />} />
    </Routes>
  )
}
