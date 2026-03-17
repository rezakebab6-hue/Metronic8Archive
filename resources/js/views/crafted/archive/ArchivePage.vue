<template>
  <!-- resources/js/views/crafted/archive/ArchivePage.vue -->

  <div class="d-flex flex-column flex-column-fluid">

    <!-- ══ Toolbar ══════════════════════════════════════════════ -->
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
      <div class="app-container container-xxl d-flex flex-stack">

        <!-- Judul & Breadcrumb -->
        <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
          <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
            {{ isAdmin ? 'Manajemen Arsip' : 'Arsip Saya' }}
          </h1>
          <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
            <li class="breadcrumb-item text-muted">
              <a href="#" class="text-muted text-hover-primary">
                {{ isAdmin ? 'Admin' : 'Dashboard' }}
              </a>
            </li>
            <li class="breadcrumb-item">
              <span class="bullet bg-gray-500 w-5px h-2px"></span>
            </li>
            <li class="breadcrumb-item text-muted">Arsip</li>
          </ul>
        </div>

        <!-- Tombol Aksi -->
        <div class="d-flex align-items-center gap-2 gap-lg-3">

          <!-- Tombol Filter -->
          <button
            class="btn btn-sm btn-light-primary fw-bold"
            @click="drawerOpen = true"
          >
            <i class="ki-duotone ki-filter fs-4 me-1">
              <span class="path1"></span><span class="path2"></span>
            </i>
            Filter
            <span
              v-if="activeFilterCount > 0"
              class="badge badge-circle badge-primary ms-1"
            >
              {{ activeFilterCount }}
            </span>
          </button>

          <!-- Tombol Tambah Arsip -->
          <button
            class="btn btn-sm btn-primary fw-bold"
            @click="openFormModal()"
          >
            <i class="ki-duotone ki-plus fs-4 me-1"></i>
            Tambah Arsip
          </button>

          <!-- Tombol Kelola Kategori (hanya admin) -->
          <button
            v-if="isAdmin"
            class="btn btn-sm btn-light-info fw-bold"
            @click="categoryModalOpen = true"
          >
            <i class="ki-duotone ki-category fs-4 me-1">
              <span class="path1"></span><span class="path2"></span>
            </i>
            Kategori
          </button>

        </div>
      </div>
    </div>

    <!-- ══ Content ═══════════════════════════════════════════════ -->
    <div id="kt_app_content" class="app-content flex-column-fluid">
      <div class="app-container container-xxl">

      <!-- Stat Cards -->
<div class="row g-5 g-xl-8 mb-5">
  <div class="col-xl-3 col-md-6" v-for="stat in stats" :key="stat.label">
    <div class="card h-150px" :style="`background-color: ${stat.bg}18; border: 1px solid ${stat.bg}40;`">
      <div class="card-body d-flex flex-column justify-content-between p-6">
        <!-- Icon -->
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div
            class="rounded-circle d-flex align-items-center justify-content-center"
            :style="`background-color: ${stat.bg}30; width:42px; height:42px;`"
          >
            <i :class="`ki-duotone ${stat.icon} fs-2`" :style="`color: ${stat.bg}`">
              <span class="path1"/><span class="path2"/>
            </i>
          </div>
        </div>

        <!-- Angka & Label -->
        <div>
          <div class="fs-2hx fw-bold lh-1 mb-1" :style="`color: ${stat.bg}`">
            {{ stat.value }}
          </div>
          <div class="fw-semibold fs-6 text-gray-400">{{ stat.label }}</div>
        </div>
        </div>
      </div>
    </div>
  </div>
</div>

        <!-- Info Banner (hanya user) -->
        <div
          v-if="!isAdmin"
          class="notice d-flex bg-light-primary rounded border-primary border border-dashed mb-6 p-6"
        >
          <i class="ki-duotone ki-information-5 fs-2tx text-primary me-4">
            <span class="path1"></span><span class="path2"></span><span class="path3"></span>
          </i>
          <div class="fw-semibold">
            <div class="fs-6 text-gray-700">
              Kamu bisa melihat semua arsip publik dan mengelola arsip yang kamu upload sendiri.
              Arsip berlabel <strong>🔒 Admin Only</strong> hanya bisa diakses oleh admin.
            </div>
          </div>
        </div>

        <!-- Main Card DataTable -->
        <div class="card card-flush">

          <!-- Card Header: Search & Filter Tabs -->
          <div class="card-header align-items-center py-5 gap-2 gap-md-5">
            <div class="card-title">
              <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4">
                  <span class="path1"></span><span class="path2"></span>
                </i>
                <input
                  v-model="filters.search"
                  type="text"
                  class="form-control form-control-solid w-250px ps-14"
                  placeholder="Cari arsip..."
                  @input="debouncedFetch"
                />
              </div>
            </div>

            <!-- Tab Tipe -->
            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
              <div class="d-flex gap-2 flex-wrap">
                <span
                  v-for="tab in typeTabs"
                  :key="tab.value"
                  class="badge fs-7 fw-bold cursor-pointer py-3 px-4"
                  :class="filters.type === tab.value
                    ? 'badge-primary'
                    : 'badge-light text-gray-600'"
                  @click="setTypeFilter(tab.value)"
                >
                  {{ tab.label }}
                </span>
              </div>
            </div>
          </div>

          <!-- Card Body -->
          <div class="card-body pt-0">

            <!-- Loading -->
            <div v-if="loading" class="d-flex justify-content-center py-10">
              <div class="spinner-border text-primary" role="status"></div>
            </div>

            <!-- Empty State -->
            <div v-else-if="archives.length === 0" class="text-center py-15">
              <i class="ki-duotone ki-folder-up fs-5tx text-gray-300 mb-5">
                <span class="path1"></span><span class="path2"></span>
              </i>
              <h3 class="text-gray-600 fw-bold mb-2">Belum ada arsip</h3>
              <p class="text-gray-500 mb-5">
                {{ isAdmin
                  ? 'Tambahkan arsip pertama.'
                  : 'Belum ada arsip yang tersedia.' }}
              </p>
              <button class="btn btn-primary" @click="openFormModal()">
                <i class="ki-duotone ki-plus fs-4 me-1"></i>
                Tambah Arsip
              </button>
            </div>

            <!-- Tabel -->
            <div v-else class="table-responsive">
              <table class="table align-middle table-row-dashed fs-6 gy-5">
                <thead>
                  <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                    <th v-if="isAdmin" class="w-10px pe-2">
                      <div class="form-check form-check-sm form-check-custom form-check-solid">
                        <input
                          class="form-check-input"
                          type="checkbox"
                          v-model="selectAll"
                        />
                      </div>
                    </th>
                    <th class="min-w-250px">Arsip</th>
                    <th class="min-w-100px">Tipe</th>
                    <th class="min-w-150px">Kategori</th>
                    <th class="min-w-120px">Tanggal</th>
                    <th v-if="isAdmin" class="min-w-100px">Akses</th>
                    <th v-if="isAdmin" class="min-w-130px">Diupload Oleh</th>
                    <th class="text-end min-w-100px">Aksi</th>
                  </tr>
                </thead>
                <tbody class="fw-semibold text-gray-600">
                  <tr v-for="archive in archives" :key="archive.id">

                    <!-- Checkbox (admin only) -->
                    <td v-if="isAdmin">
                      <div class="form-check form-check-sm form-check-custom form-check-solid">
                        <input
                          class="form-check-input"
                          type="checkbox"
                          :value="archive.id"
                          v-model="selectedIds"
                        />
                      </div>
                    </td>

<!-- Judul & Nomor Referensi -->
                    <td>
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-45px me-4">
                          <template v-if="archive.type === 'image' && archive.file_url">
                            <img
                              :src="archive.file_url"
                              class="symbol-label"
                              style="object-fit:cover;"
                              alt="preview"
                              @error="e => e.target.style.display='none'"
                            />
                          </template>
                          <template v-else>
                            <span
                              class="symbol-label"
                              :style="`background-color: ${getTypeColor(archive.type)}20`"
                            >
                              <i
                                :class="`ki-duotone ${getTypeIcon(archive.type)} fs-2`"
                                :style="`color: ${getTypeColor(archive.type)}`"
                              >
                                <span class="path1"></span><span class="path2"></span>
                              </i>
                            </span>
                          </template>
                        </div>
                        <div class="d-flex flex-column">
                          <span
                            class="text-gray-800 text-hover-primary fw-bold mb-1 cursor-pointer"
                            @click="openDetail(archive)"
                          >
                            {{ archive.title }}
                          </span>
                          <span class="text-muted fs-7">
                            {{ archive.reference_number || 'Tanpa nomor referensi' }}
                          </span>
                        </div>
                      </div>
                    </td>

                    <!-- Tipe -->
                    <td>
                      <span
                        class="badge fs-8 fw-bold py-2 px-3"
                        :style="`background-color: ${getTypeColor(archive.type)}20;
                                 color: ${getTypeColor(archive.type)}`"
                      >
                        {{ getTypeLabel(archive.type) }}
                        <span v-if="archive.letter_type" class="ms-1 opacity-75">
                          ({{ archive.letter_type }})
                        </span>
                      </span>
                    </td>

                    <!-- Kategori -->
                    <td>
                      <span
                        v-if="archive.category"
                        class="badge fw-semibold fs-8 px-3 py-2"
                        :style="`background-color: ${archive.category.color}20;
                                 color: ${archive.category.color}`"
                      >
                        {{ archive.category.name }}
                      </span>
                      <span v-else class="text-muted fs-7">—</span>
                    </td>

                    <!-- Tanggal -->
                    <td>
                      <span class="text-gray-700 fw-semibold fs-7">
                        {{ formatDate(archive.document_date || archive.created_at) }}
                      </span>
                    </td>

                    <!-- Akses (admin only) -->
                    <td v-if="isAdmin">
                      <span
                        class="badge"
                        :class="archive.visibility === 'admin_only'
                          ? 'badge-light-danger'
                          : 'badge-light-success'"
                      >
                        {{ archive.visibility === 'admin_only' ? '🔒 Admin Only' : '🌐 Public' }}
                      </span>
                    </td>

                    <!-- Uploader (admin only) -->
                    <td v-if="isAdmin">
                      <div class="d-flex align-items-center gap-2">
                        <div class="symbol symbol-30px">
                          <span class="symbol-label bg-light-primary text-primary fw-bold fs-7">
                            {{ archive.uploaded_by?.name?.charAt(0)?.toUpperCase() ?? '?' }}
                          </span>
                        </div>
                        <span class="text-gray-700 fw-semibold fs-7">
                          {{ archive.uploaded_by?.name ?? '—' }}
                        </span>
                      </div>
                    </td>

                    <!-- Aksi -->
                    <td class="text-end">
                      <div class="d-flex justify-content-end align-items-center gap-2">

                        <!-- Download -->
                        <button
                          v-if="archive.file_path"
                          class="btn btn-icon btn-light-success btn-sm"
                          title="Download"
                          :disabled="downloadingId === archive.id"
                          @click="handleDownload(archive)"
                        >
                          <span v-if="downloadingId === archive.id" class="spinner-border spinner-border-sm"/>
                          <i v-else class="ki-duotone ki-cloud-download fs-4">
                            <span class="path1"></span><span class="path2"></span>
                          </i>
                        </button>

                        <!-- Detail -->
                         <button
                          class="btn btn-icon btn-light-info btn-sm"
                          @click="openDetail(archive)"
                           title="Lihat Detail"
                        >
                         <i class="ki-duotone ki-eye fs-4">
                             <span class="path1"></span><span class="path2"></span>
                             <span class="path3"></span>
                           </i>
                        </button>

                        <!-- Edit -->
                        <button
                          v-if="canEdit(archive)"
                          class="btn btn-icon btn-light-primary btn-sm"
                          @click="openFormModal(archive)"
                          title="Edit"
                        >
                          <i class="ki-duotone ki-pencil fs-4">
                            <span class="path1"></span><span class="path2"></span>
                          </i>
                        </button>

                        <!-- Hapus -->
                        <button
                          v-if="canDelete(archive)"
                          class="btn btn-icon btn-light-danger btn-sm"
                          @click="confirmDelete(archive)"
                          title="Hapus"
                        >
                          <i class="ki-duotone ki-trash fs-4">
                            <span class="path1"></span><span class="path2"></span>
                          </i>
                        </button>

                        <!-- Badge milik sendiri (user only) -->
                        <span
                          v-if="!isAdmin && archive.uploaded_by?.id === currentUser.id"
                          class="badge badge-light-primary fw-semibold fs-8 py-2 px-3"
                        >
                          Milik Saya
                        </span>

                      </div>
                    </td>

                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Pagination -->
            <div v-if="meta.last_page > 1" class="d-flex flex-stack flex-wrap pt-5">
              <div class="fs-6 fw-semibold text-gray-700">
                Menampilkan {{ archives.length }} dari {{ meta.total }} arsip
              </div>
              <ul class="pagination">
                <li
                  class="page-item previous"
                  :class="{ disabled: meta.current_page === 1 }"
                >
                  <a class="page-link cursor-pointer" @click="changePage(meta.current_page - 1)">
                    <i class="previous"></i>
                  </a>
                </li>
                <li
                  v-for="p in pageNumbers"
                  :key="p"
                  class="page-item"
                  :class="{ active: p === meta.current_page }"
                >
                  <a class="page-link cursor-pointer" @click="changePage(p)">{{ p }}</a>
                </li>
                <li
                  class="page-item next"
                  :class="{ disabled: meta.current_page === meta.last_page }"
                >
                  <a class="page-link cursor-pointer" @click="changePage(meta.current_page + 1)">
                    <i class="next"></i>
                  </a>
                </li>
              </ul>
            </div>

          </div>
        </div>

      </div>
    </div>

    <!-- ══ Komponen Pendukung ═════════════════════════════════════ -->

    <ArchiveFilterDrawer
      v-model:open="drawerOpen"
      :categories="categories"
      :filters="filters"
      @apply="applyFilters"
      @reset="resetFilters"
    />

    <ArchiveFormModal
      v-model:open="formModalOpen"
      :archive="selectedArchive"
      :categories="categories"
      :is-admin="isAdmin"
      @saved="onSaved"
    />

    <ArchiveDetailModal
        :show="detailModalOpen"
        :archive="selectedArchive"
        @close="detailModalOpen = false"
        @download="handleDownload"
/>

    <ArchiveCategoryModal
      v-if="isAdmin"
      v-model:open="categoryModalOpen"
      :categories="categories"
      @updated="loadCategories"
    />

    <!-- Modal Konfirmasi Hapus -->
    <div
      v-if="archiveToDelete"
      class="modal fade show d-block"
      tabindex="-1"
      style="background: rgba(0,0,0,0.4)"
    >
      <div class="modal-dialog modal-dialog-centered mw-400px">
        <div class="modal-content">
          <div class="modal-body text-center py-10 px-lg-17">
            <i class="ki-duotone ki-trash-square fs-5tx text-danger mb-5">
              <span class="path1"></span><span class="path2"></span><span class="path3"></span>
            </i>
            <div class="fs-1 fw-bold mb-3">Hapus Arsip?</div>
            <div class="fs-6 text-muted mb-7">
              Arsip <strong>"{{ archiveToDelete.title }}"</strong>
              akan dihapus permanen. Tindakan ini tidak bisa dibatalkan.
            </div>
            <div class="d-flex gap-3 justify-content-center">
              <button
                class="btn btn-light"
                @click="archiveToDelete = null"
              >
                Batal
              </button>
              <button
                class="btn btn-danger"
                @click="doDelete"
                :disabled="loading"
              >
                <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
                Ya, Hapus
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Toast Notifikasi Download -->
    <div
      v-if="toast.show"
      :class="`alert alert-${toast.type} d-flex align-items-center p-5`"
      style="position:fixed;bottom:24px;right:24px;z-index:9999;min-width:280px;box-shadow:0 4px 24px rgba(0,0,0,.15)"
    >
      <i :class="`ki-duotone ${toast.type === 'success' ? 'ki-check-circle' : 'ki-cross-circle'} fs-2hx me-4`">
        <span class="path1"/><span class="path2"/>
      </i>
      <span class="fw-semibold fs-6">{{ toast.message }}</span>
    </div>

</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useArchive } from '@/composables/useArchive'
import ArchiveFilterDrawer  from './components/ArchiveFilterDrawer.vue'
import ArchiveFormModal     from './components/ArchiveFormModal.vue'
import ArchiveDetailModal   from './components/ArchiveDetailModal.vue'
import ArchiveCategoryModal from './components/ArchiveCategoryModal.vue'

// ── Props ──────────────────────────────────────────────────────
const props = defineProps({
  mode: {
    type:      String,
    default:   'user',
    validator: (v) => ['admin', 'user'].includes(v),
  },
})

// ── Data User Login ────────────────────────────────────────────
const authStore   = useAuthStore()
const currentUser = computed(() => authStore.user)
const isAdmin     = computed(() => props.mode === 'admin')

// ── Composable ─────────────────────────────────────────────────
const { loading, archives: archivesData, categories: categoriesData, pagination, fetchArchives, deleteArchive, fetchCategories, downloadArchive } = useArchive()

// ── State ──────────────────────────────────────────────────────
const archives        = ref([])
const categories      = ref([])
const selectedIds     = ref([])
const selectedArchive = ref(null)
const archiveToDelete = ref(null)
const downloadingId   = ref(null)
const meta = ref({
  current_page: 1,
  last_page:    1,
  total:        0,
  per_page:     15,
})

// Kontrol buka/tutup modal & drawer
const drawerOpen        = ref(false)
const formModalOpen     = ref(false)
const detailModalOpen   = ref(false)
const categoryModalOpen = ref(false)

// Toast
const toast = ref({ show: false, type: 'success', message: '' })
function showToast(message, type = 'success') {
  toast.value = { show: true, type, message }
  setTimeout(() => { toast.value.show = false }, 3500)
}

// Nilai filter
const filters = ref({
  search:      '',
  type:        '',
  category_id: '',
  letter_type: '',
  date_from:   '',
  date_to:     '',
  sort_by:     'created_at',
  sort_order:  'desc',
  page:        1,
  per_page:    15,
})

// ── Computed ───────────────────────────────────────────────────
const selectAll = computed({
  get: () =>
    archives.value.length > 0 &&
    selectedIds.value.length === archives.value.length,
  set: (val) => {
    selectedIds.value = val ? archives.value.map((a) => a.id) : []
  },
})

const activeFilterCount = computed(() =>
  ['type', 'category_id', 'letter_type', 'date_from', 'date_to']
    .filter((k) => filters.value[k] !== '').length
)

const pageNumbers = computed(() => {
  const pages = []
  const c = meta.value.current_page
  const l = meta.value.last_page
  for (let i = Math.max(1, c - 2); i <= Math.min(l, c + 2); i++) {
    pages.push(i)
  }
  return pages
})

const stats = computed(() => {
  const total = meta.value.total || archives.value.length || 1
  const mine = archives.value.filter(
    (a) => a.uploaded_by?.id === currentUser.value?.id
  )
  return isAdmin.value
    ? [
        { label: 'Total Arsip',  value: meta.value.total || archives.value.length, sub: 'Semua tipe',     bg: '#009ef7', icon: 'ki-folder', percent: 100 },
        { label: 'Dokumen',      value: countByType('document'), sub: 'PDF, Word, dll', bg: '#50cd89', icon: 'ki-document', percent: Math.round(countByType('document') / total * 100) },
        { label: 'Surat',        value: countByType('letter_in') + countByType('letter_out'), sub: 'Masuk & Keluar', bg: '#ffc700', icon: 'ki-sms', percent: Math.round((countByType('letter_in') + countByType('letter_out')) / total * 100) },
        { label: 'Foto/Gambar',  value: countByType('image'), sub: 'JPG, PNG, dll', bg: '#f1416c', icon: 'ki-picture', percent: Math.round(countByType('image') / total * 100) },
      ]
    : [
        { label: 'Total Tersedia', value: meta.value.total || archives.value.length, sub: 'Arsip public', bg: '#009ef7', icon: 'ki-folder', percent: 100 },
        { label: 'Arsip Saya',     value: mine.length, sub: 'Yang saya upload', bg: '#50cd89', icon: 'ki-profile-circle', percent: Math.round(mine.length / total * 100) },
        { label: 'Dokumen',        value: countByType('document'), sub: 'PDF, Word, dll', bg: '#ffc700', icon: 'ki-document', percent: Math.round(countByType('document') / total * 100) },
        { label: 'Surat',          value: countByType('letter_in') + countByType('letter_out'), sub: 'Masuk & Keluar', bg: '#f1416c', icon: 'ki-sms', percent: Math.round((countByType('letter_in') + countByType('letter_out')) / total * 100) },
      ]
})

// ── Konfigurasi Tipe ───────────────────────────────────────────
const typeTabs = [
  { value: '',           label: 'Semua' },
  { value: 'document',   label: 'Dokumen' },
  { value: 'letter_in',  label: 'Surat Masuk' },
  { value: 'letter_out', label: 'Surat Keluar' },
  { value: 'image',      label: 'Foto/Gambar' },
]

const typeMap = {
  document:   { label: 'Dokumen',      icon: 'ki-document', color: '#009ef7' },
  letter_in:  { label: 'Surat Masuk',  icon: 'ki-sms',      color: '#50cd89' },
  letter_out: { label: 'Surat Keluar', icon: 'ki-send',      color: '#ffc700' },
  image:      { label: 'Foto/Gambar',  icon: 'ki-picture',  color: '#f1416c' },
}

const getTypeLabel = (t) => typeMap[t]?.label ?? t
const getTypeIcon  = (t) => typeMap[t]?.icon  ?? 'ki-file'
const getTypeColor = (t) => typeMap[t]?.color ?? '#a1a5b7'

// ── Hak Akses ──────────────────────────────────────────────────
const canEdit   = (a) => isAdmin.value || a.uploaded_by?.id === currentUser.value.id
const canDelete = (a) => isAdmin.value || a.uploaded_by?.id === currentUser.value.id

// ── Methods ────────────────────────────────────────────────────
async function loadArchives() {
  await fetchArchives(filters.value)
  archives.value = archivesData.value
  meta.value = {
    current_page: pagination.value.current_page,
    last_page:    pagination.value.last_page,
    total:        pagination.value.total,
    per_page:     pagination.value.per_page,
  }
}

async function loadCategories() {
  await fetchCategories()
  categories.value = categoriesData.value
}

const countByType = (type) =>
  archives.value.filter((a) => a.type === type).length

const formatDate = (date) =>
  date
    ? new Date(date).toLocaleDateString('id-ID', {
        day: '2-digit', month: 'short', year: 'numeric',
      })
    : '—'

function setTypeFilter(type) {
  filters.value.type = type
  filters.value.page = 1
  loadArchives()
}

function applyFilters(f) {
  filters.value = { ...filters.value, ...f, page: 1 }
  drawerOpen.value = false
  loadArchives()
}

function resetFilters() {
  filters.value = {
    search: '', type: '', category_id: '', letter_type: '',
    date_from: '', date_to: '', sort_by: 'created_at',
    sort_order: 'desc', page: 1, per_page: 15,
  }
  drawerOpen.value = false
  loadArchives()
}

function changePage(p) {
  if (p < 1 || p > meta.value.last_page) return
  filters.value.page = p
  loadArchives()
}

let searchTimeout = null
function debouncedFetch() {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    filters.value.page = 1
    loadArchives()
  }, 400)
}

function openFormModal(archive = null) {
  selectedArchive.value = archive
  formModalOpen.value   = true
}

function openDetail(archive) {
  selectedArchive.value = archive
  detailModalOpen.value = true
}

function confirmDelete(archive) {
  archiveToDelete.value = archive
}

async function doDelete() {
  if (!archiveToDelete.value) return
  await deleteArchive(archiveToDelete.value.id)
  archiveToDelete.value = null
  loadArchives()
}

function onSaved() {
  formModalOpen.value = false
  loadArchives()
}

// ── Download ───────────────────────────────────────────────────
async function handleDownload(archive) {
  if (downloadingId.value) return
  downloadingId.value = archive.id
  try {
    await downloadArchive(archive)
    showToast(`File "${archive.title}" berhasil diunduh!`, 'success')
  } catch (e) {
    showToast(e.message || 'Gagal mengunduh file', 'danger')
  } finally {
    downloadingId.value = null
  }
}

onMounted(() => {
  loadArchives()
  loadCategories()
})
</script>