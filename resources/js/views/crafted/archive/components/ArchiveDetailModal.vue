<template>
  <div v-if="show && archive" class="modal fade show d-block" style="background:rgba(0,0,0,.5);z-index:1055">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">

        <!-- Header -->
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Detail Arsip</h5>
          <button class="btn-close" @click="$emit('close')"/>
        </div>

        <!-- Body -->
        <div class="modal-body p-7">
          <div class="row g-7">

            <!-- Kolom Kiri: Info -->
            <div class="col-md-7">
              <div class="d-flex align-items-center gap-4 mb-6">
                <div :class="`bg-light-${typeColor} rounded p-4`">
                  <i :class="`ki-duotone ${typeIcon} fs-2x text-${typeColor}`">
                    <span class="path1"/><span class="path2"/>
                  </i>
                </div>
                <div>
                  <h3 class="fw-bold mb-1">{{ archive.title }}</h3>
                  <span :class="`badge badge-light-${typeColor}`">{{ typeLabel }}</span>
                </div>
              </div>

              <table class="table table-borderless fs-6 mb-0">
                <tbody>
                  <tr v-if="archive.reference_number">
                    <td class="text-muted w-150px fw-semibold">No. Referensi</td>
                    <td>{{ archive.reference_number }}</td>
                  </tr>
                  <tr v-if="archive.document_date">
                    <td class="text-muted fw-semibold">Tanggal</td>
                    <td>{{ formatDate(archive.document_date) }}</td>
                  </tr>
                  <tr v-if="archive.sender">
                    <td class="text-muted fw-semibold">Pengirim</td>
                    <td>{{ archive.sender }}</td>
                  </tr>
                  <tr v-if="archive.recipient">
                    <td class="text-muted fw-semibold">Penerima</td>
                    <td>{{ archive.recipient }}</td>
                  </tr>
                  <tr v-if="archive.category">
                    <td class="text-muted fw-semibold">Kategori</td>
                    <td>
                      <span
                        class="badge"
                        :style="`background-color:${archive.category.color}20;color:${archive.category.color}`"
                      >{{ archive.category.name }}</span>
                    </td>
                  </tr>
                  <tr v-if="isAdmin">
                    <td class="text-muted fw-semibold">Visibilitas</td>
                    <td>
                      <span :class="archive.visibility === 'public' ? 'badge badge-light-success' : 'badge badge-light-warning'">
                        {{ archive.visibility === 'public' ? 'Publik' : 'Admin Only' }}
                      </span>
                    </td>
                  </tr>
                  <tr v-if="archive.uploaded_by">
                    <td class="text-muted fw-semibold">Diupload</td>
                    <td>{{ archive.uploaded_by.name }}</td>
                  </tr>
                  <tr v-if="archive.file_size">
                    <td class="text-muted fw-semibold">Ukuran File</td>
                    <td>{{ archive.file_size }}</td>
                  </tr>
                </tbody>
              </table>

              <div v-if="archive.description" class="mt-5">
                <div class="text-muted fw-semibold mb-2">Deskripsi</div>
                <p class="text-gray-700">{{ archive.description }}</p>
              </div>

              <div v-if="archive.tags?.length" class="mt-4 d-flex flex-wrap gap-2">
                <span
                  v-for="tag in archive.tags"
                  :key="tag"
                  class="badge badge-secondary text-white"
                >{{ tag }}</span>
              </div>
            </div>

            <!-- Kolom Kanan: File Preview + Download -->
            <div class="col-md-5">
              <div class="card bg-light border-0 h-100">
                <div class="card-body d-flex flex-column align-items-center justify-content-center p-6 gap-4">

                  <template v-if="archive.file_url">
                    <!-- Preview Gambar -->
                    <template v-if="isImage">
                      <img
                        :src="archive.file_url"
                        class="img-fluid rounded shadow-sm"
                        style="max-height:200px;object-fit:contain"
                        alt="preview"
                      />
                    </template>

                    <!-- Icon file non-gambar -->
                    <template v-else>
                      <div class="bg-white rounded-circle p-6 shadow-sm">
                        <i :class="`ki-duotone ${fileIcon} fs-3x text-primary`">
                          <span class="path1"/><span class="path2"/>
                        </i>
                      </div>
                      <div class="text-center">
                        <div class="fw-bold text-gray-800">{{ fileName }}</div>
                        <div class="text-muted fs-7 mt-1 text-uppercase">{{ fileExt }}</div>
                      </div>
                    </template>

                    <!-- Tombol Download -->
                    <button
                      class="btn btn-primary w-100"
                      :disabled="downloading"
                      @click="handleDownload"
                    >
                      <span v-if="downloading" class="spinner-border spinner-border-sm me-2"/>
                      <i v-else class="ki-duotone ki-arrow-down fs-4 me-2">
                        <span class="path1"/><span class="path2"/>
                      </i>
                      {{ downloading ? 'Mengunduh...' : 'Download File' }}
                    </button>

                  </template>

                  <!-- Tidak ada file -->
                  <template v-else>
                    <div class="bg-white rounded-circle p-6 shadow-sm">
                      <i class="ki-duotone ki-folder fs-3x text-muted">
                        <span class="path1"/><span class="path2"/>
                      </i>
                    </div>
                    <span class="text-muted fs-7">Tidak ada file terlampir</span>
                  </template>

                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- Footer -->
        <div class="modal-footer">
          <button class="btn btn-light" @click="$emit('close')">Tutup</button>
          <button
            v-if="canEdit"
            class="btn btn-warning"
            @click="$emit('edit', archive)"
          >
            <i class="ki-duotone ki-pencil fs-4 me-1"><span class="path1"/><span class="path2"/></i>
            Edit
          </button>
          <button
            v-if="canDelete"
            class="btn btn-danger"
            @click="$emit('delete', archive)"
          >
            <i class="ki-duotone ki-trash fs-4 me-1"><span class="path1"/><span class="path2"/><span class="path3"/><span class="path4"/><span class="path5"/></i>
            Hapus
          </button>
        </div>

      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useArchive } from '@/composables/useArchive'

const props = defineProps({
  show:    { type: Boolean, default: false },
  archive: { type: Object,  default: null  },
  isAdmin: { type: Boolean, default: false },
})

const emit = defineEmits(['close', 'edit', 'delete', 'download'])

const { downloadArchive } = useArchive()
const downloading = ref(false)

// ── Current user ──────────────────────────────────────────────────────
const authStore   = useAuthStore()
const currentUser = computed(() => authStore.user)

const canEdit   = computed(() => props.isAdmin || props.archive?.uploaded_by?.id === currentUser.value?.id)
const canDelete = computed(() => props.isAdmin || props.archive?.uploaded_by?.id === currentUser.value?.id)

// ── Type helpers ──────────────────────────────────────────────────────
const typeIcon = computed(() => ({
  document:   'ki-document',
  letter_in:  'ki-sms',
  letter_out: 'ki-send',
  image:      'ki-picture',
  other:      'ki-folder',
}[props.archive?.type] ?? 'ki-folder'))

const typeColor = computed(() => ({
  document:   'info',
  letter_in:  'success',
  letter_out: 'warning',
  image:      'danger',
  other:      'secondary',
}[props.archive?.type] ?? 'secondary'))

const typeLabel = computed(() => ({
  document:   'Dokumen',
  letter_in:  'Surat Masuk',
  letter_out: 'Surat Keluar',
  image:      'Foto/Gambar',
  other:      'Lainnya',
}[props.archive?.type] ?? props.archive?.type))

// ── File helpers ──────────────────────────────────────────────────────
const fileName = computed(() => props.archive?.file_name ?? '')
const fileExt  = computed(() => fileName.value.split('.').pop()?.toLowerCase() ?? '')
const isImage  = computed(() => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'].includes(fileExt.value))
const fileIcon = computed(() => {
  if (['pdf'].includes(fileExt.value)) return 'ki-file-pdf'
  if (['doc', 'docx'].includes(fileExt.value)) return 'ki-file-word'
  if (['xls', 'xlsx'].includes(fileExt.value)) return 'ki-file-sheet'
  return 'ki-file'
})

const formatDate = (d) =>
  d ? new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }) : '-'

// ── Download ──────────────────────────────────────────────────────────
async function handleDownload() {
  if (downloading.value || !props.archive) return
  downloading.value = true
  try {
    await downloadArchive(props.archive)
    emit('download', props.archive)
  } catch (e) {
    alert(e.message || 'Gagal mengunduh file')
  } finally {
    downloading.value = false
  }
}
</script>