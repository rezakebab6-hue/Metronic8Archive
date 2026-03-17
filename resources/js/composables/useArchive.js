import { ref } from 'vue'

const BASE_URL = '/api'

export function useArchive() {
  const archives = ref([])
  const categories = ref([])
  const loading = ref(false)
  const error = ref(null)
  const pagination = ref({ current_page: 1, last_page: 1, total: 0, per_page: 15 })

  function getHeaders() {
    const token = localStorage.getItem('id_token')
    return {
      'Authorization': `Bearer ${token}`,
      'Accept': 'application/json',
    }
  }

  // ─── Fetch Archives ───────────────────────────────────────────────
  async function fetchArchives(params = {}) {
    loading.value = true
    error.value = null
    try {
      const query = new URLSearchParams(params).toString()
      const res = await fetch(`${BASE_URL}/archives?${query}`, { headers: getHeaders() })
      const data = await res.json()
      if (!res.ok) throw new Error(data.message || 'Gagal mengambil data arsip')
      archives.value = data.data
      pagination.value = {
        current_page: data.current_page,
        last_page: data.last_page,
        total: data.total,
        per_page: data.per_page,
      }
    } catch (e) {
      error.value = e.message
    } finally {
      loading.value = false
    }
  }

  // ─── Fetch Single Archive ─────────────────────────────────────────
  async function fetchArchive(id) {
    const res = await fetch(`${BASE_URL}/archives/${id}`, { headers: getHeaders() })
    const data = await res.json()
    if (!res.ok) throw new Error(data.message || 'Gagal mengambil detail arsip')
    return data
  }

  // ─── Create Archive ───────────────────────────────────────────────
  async function createArchive(formData) {
    const res = await fetch(`${BASE_URL}/archives`, {
      method: 'POST',
      headers: { 'Authorization': `Bearer ${localStorage.getItem('id_token')}`, 'Accept': 'application/json' },
      body: formData,
    })
    const data = await res.json()
    if (!res.ok) throw { message: data.message, errors: data.errors }
    return data
  }

  // ─── Update Archive ───────────────────────────────────────────────
  async function updateArchive(id, formData) {
    formData.append('_method', 'PUT')
    const res = await fetch(`${BASE_URL}/archives/${id}`, {
      method: 'POST',
      headers: { 'Authorization': `Bearer ${localStorage.getItem('id_token')}`, 'Accept': 'application/json' },
      body: formData,
    })
    const data = await res.json()
    if (!res.ok) throw { message: data.message, errors: data.errors }
    return data
  }

  // ─── Delete Archive ───────────────────────────────────────────────
  async function deleteArchive(id) {
    const res = await fetch(`${BASE_URL}/archives/${id}`, {
      method: 'DELETE',
      headers: getHeaders(),
    })
    const data = await res.json()
    if (!res.ok) throw new Error(data.message || 'Gagal menghapus arsip')
    return data
  }

  // ─── Download Archive ─────────────────────────────────────────────
  async function downloadArchive(archive) {
    try {
      const res = await fetch(`${BASE_URL}/archives/${archive.id}/download`, {
        headers: getHeaders(),
      })

      if (!res.ok) {
        const data = await res.json()
        throw new Error(data.message || 'Gagal mengunduh file')
      }

      // Ambil nama file dari header Content-Disposition, fallback ke judul arsip
      const disposition = res.headers.get('Content-Disposition')
      let filename = archive.title || 'arsip'
      if (disposition) {
        const match = disposition.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/)
        if (match && match[1]) filename = match[1].replace(/['"]/g, '')
      } else if (archive.file_path) {
        filename = archive.file_path.split('/').pop()
      }

      const blob = await res.blob()
      const url = window.URL.createObjectURL(blob)
      const a = document.createElement('a')
      a.href = url
      a.download = filename
      document.body.appendChild(a)
      a.click()
      document.body.removeChild(a)
      window.URL.revokeObjectURL(url)
    } catch (e) {
      throw new Error(e.message || 'Gagal mengunduh file')
    }
  }

  // ─── Categories ───────────────────────────────────────────────────
 async function fetchCategories() {
  const res = await fetch(`${BASE_URL}/archive/categories`, { headers: getHeaders() })
  const data = await res.json()
  if (!res.ok) throw new Error(data.message || 'Gagal mengambil kategori')
  categories.value = data.data ?? data  // ← tambahkan ?? data
  return categories.value
}

  async function createCategory(payload) {
    const res = await fetch(`${BASE_URL}/archive/categories`, {
      method: 'POST',
      headers: { ...getHeaders(), 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
    })
    const data = await res.json()
    if (!res.ok) throw { message: data.message, errors: data.errors }
    return data
  }

  async function updateCategory(id, payload) {
    const res = await fetch(`${BASE_URL}/archive/categories/${id}`, {
      method: 'PUT',
      headers: { ...getHeaders(), 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
    })
    const data = await res.json()
    if (!res.ok) throw { message: data.message, errors: data.errors }
    return data
  }

  async function deleteCategory(id) {
    const res = await fetch(`${BASE_URL}/archive/categories/${id}`, {
      method: 'DELETE',
      headers: getHeaders(),
    })
    const data = await res.json()
    if (!res.ok) throw new Error(data.message || 'Gagal menghapus kategori')
    return data
  }

  return {
    archives, categories, loading, error, pagination,
    fetchArchives, fetchArchive,
    createArchive, updateArchive, deleteArchive,
    downloadArchive,
    fetchCategories, createCategory, updateCategory, deleteCategory,
  }
}