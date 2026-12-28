// Semua pemanggilan backend lewat fungsi ini
export async function api(file, options = {}) {
  const res = await fetch(`/api/${file}`, options)
  const data = await res.json()
  if (!res.ok) throw new Error(data.pesan || 'Terjadi kesalahan')
  return data
}
