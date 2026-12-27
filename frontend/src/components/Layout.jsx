import { NavLink, Outlet } from 'react-router-dom'

const menu = {
  admin: [['/admin/kelas', 'Kelas'], ['/admin/siswa', 'Siswa'], ['/admin/approval', 'Pengajuan']],
  siswa: [['/siswa', 'Dashboard'], ['/siswa/riwayat', 'Riwayat']],
}

export default function Layout({ user, onLogout }) {
  return (
    <>
      <nav className="navbar navbar-dark bg-primary px-3">
        <span className="navbar-brand">Portal Les</span>
        <div className="d-flex gap-3 align-items-center flex-wrap">
          {menu[user.role].map(([ke, label]) => (
            <NavLink key={ke} to={ke} end className="nav-link text-white">{label}</NavLink>
          ))}
          <span className="text-white-50">{user.nama}</span>
          <button className="btn btn-light btn-sm" onClick={onLogout}>Logout</button>
        </div>
      </nav>
      <main className="container py-4">
        <Outlet />
      </main>
    </>
  )
}
