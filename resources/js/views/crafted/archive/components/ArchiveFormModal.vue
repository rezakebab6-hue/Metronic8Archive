<template>

  <div
    v-if="open"
    class="modal fade show d-block"
    tabindex="-1"
    style="background: rgba(0,0,0,0.4)"
  >
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">

        <!-- Header -->
        <div class="modal-header">
          <h2 class="fw-bold">
            {{ isEdit ? 'Edit Arsip' : 'Tambah Arsip Baru' }}
          </h2>
          <button class="btn btn-icon btn-sm btn-active-icon-primary" @click="close">
            <i class="ki-duotone ki-cross fs-1">
              <span class="path1"></span><span class="path2"></span>
            </i>
          </button>
        </div>

        <!-- Body -->
        <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
          <form @submit.prevent="handleSubmit">

            <!-- Baris 1: Judul & Tipe -->
            <div class="row mb-6">
              <div class="col-lg-8">
                <label class="col-form-label required fw-semibold fs-6">Judul Arsip</label>
                <input
                  v-model="form.title"
                  type="text"
                  class="form-control form-control-lg form-control-solid"
                  :class="{ 'is-invalid': errors.title }"
                  placeholder="Masukkan judul arsip"
                  required
                />
                <div v-if="errors.title" class="invalid-feedback">{{ errors.title }}</div>
              </div>
              <div class="col-lg-4">
                <label class="col-form-label required fw-semibold fs-6">Tipe</label>
                <select
                  v-model="form.type"
                  class="form-select form-select-lg form-select-solid"
                  required
                >
                  <option value="document">Dokumen</option>
                  <option value="letter_in">Surat Masuk</option>
                  <option value="letter_out">Surat Keluar</option>
                  <option value="image">Foto/Gambar</option>
                </select>
              </div>
            </div>

            <!-- Baris 2: Nomor Referensi & Tanggal -->
            <div class="row mb-6">
              <div class="col-lg-6">
                <label class="col-form-label fw-semibold fs-6">Nomor Referensi</label>
                <input
                  v-model="form.reference_number"
                  type="text"
                  class="form-control form-control-lg form-control-solid"
                  :class="{ 'is-invalid': errors.reference_number }"
                  placeholder="contoh: 001/SRT/2026"
                />
                <div v-if="errors.reference_number" class="invalid-feedback">{{ errors.reference_number }}</div>
              </div>
              <div class="col-lg-6">
                <label class="col-form-label fw-semibold fs-6">Tanggal Dokumen</label>
                <input
                  v-model="form.document_date"
                  type="date"
                  class="form-control form-control-lg form-control-solid"
                />
              </div>
            </div>

            <!-- Baris 3: Pengirim & Penerima (hanya tampil jika tipe surat) -->
            <div v-if="isSurat" class="row mb-6">
              <div class="col-lg-6">
                <label class="col-form-label fw-semibold fs-6">Pengirim</label>
                <input
                  v-model="form.sender"
                  type="text"
                  class="form-control form-control-lg form-control-solid"
                  placeholder="Nama / instansi pengirim"
                />
              </div>
              <div class="col-lg-6">
                <label class="col-form-label fw-semibold fs-6">Penerima</label>
                <input
                  v-model="form.recipient"
                  type="text"
                  class="form-control form-control-lg form-control-solid"
                  placeholder="Nama / instansi penerima"
                />
              </div>
            </div>

            <!-- Baris 4: Kategori & Visibilitas -->
            <div class="row mb-6">
              <div class="col-lg-6">
                <label class="col-form-label fw-semibold fs-6">Kategori</label>
                <select v-model="form.category_id" class="form-select form-select-lg form-select-solid">
                  <option value="">Tanpa Kategori</option>
                  <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                    {{ cat.name }}
                  </option>
                </select>
              </div>
              <!-- Visibilitas hanya tampil untuk admin -->
              <div v-if="isAdmin" class="col-lg-6">
                <label class="col-form-label fw-semibold fs-6">Visibilitas</label>
                <select v-model="form.visibility" class="form-select form-select-lg form-select-solid">
                  <option value="public">Public (Semua user)</option>
                  <option value="admin_only">Admin Only</option>
                </select>
              </div>
            </div>

            <!-- Deskripsi -->
            <div class="mb-6">
              <label class="col-form-label fw-semibold fs-6">Deskripsi</label>
              <textarea
                v-model="form.description"
                class="form-control form-control-lg form-control-solid"
                rows="3"
                placeholder="Deskripsi singkat arsip (opsional)"
              ></textarea>
            </div>

            <!-- Tags -->
            <div class="mb-6">
              <label class="col-form-label fw-semibold fs-6">Tags</label>
              <input
                v-model="form.tags"
                type="text"
                class="form-control form-control-lg form-control-solid"
                placeholder="contoh: penting, rahasia, 2026"
              />
              <div class="form-text text-muted">Pisahkan tag dengan koma</div>
            </div>

            <!-- Upload File -->
            <div class="mb-6">
              <label class="col-form-label fw-semibold fs-6">
                File
                <span v-if="isEdit" class="text-muted fs-7 fw-normal">
                  (kosongkan jika tidak ingin mengganti)
                </span>
              </label>

              <!-- Tombol Buat Surat (hanya muncul jika tipe surat) -->
              <div v-if="isSurat" class="mb-3">
                <button
                  type="button"
                  class="btn btn-light-primary btn-sm"
                  @click="letterEditorOpen = true"
                >
                  <i class="ki-duotone ki-sms fs-4 me-1">
                    <span class="path1"/><span class="path2"/>
                  </i>
                  Buat Surat Otomatis
                </button>
                <span class="text-muted fs-7 ms-3">atau upload file surat manual di bawah</span>
              </div>

              <!-- Preview file yang dibuat dari editor -->
              <div
                v-if="newFile && newFile._fromEditor"
                class="d-flex align-items-center p-4 bg-light-success rounded mb-3"
              >
                <i class="ki-duotone ki-file-down fs-2x text-success me-3">
                  <span class="path1"></span><span class="path2"></span>
                </i>
                <div class="flex-grow-1">
                  <div class="fw-semibold text-gray-800">{{ newFile.name }}</div>
                  <div class="text-muted fs-7">PDF dari editor surat • {{ formatFileSize(newFile.size) }}</div>
                </div>
                <button
                  type="button"
                  class="btn btn-sm btn-icon btn-light-danger"
                  @click.stop="clearFile"
                >
                  <i class="ki-duotone ki-cross fs-4">
                    <span class="path1"></span><span class="path2"></span>
                  </i>
                </button>
              </div>

              <!-- Preview file lama saat edit -->
              <div
                v-else-if="isEdit && archive?.file_name && !newFile"
                class="d-flex align-items-center p-4 bg-light-primary rounded mb-3"
              >
                <i class="ki-duotone ki-file-up fs-2x text-primary me-3">
                  <span class="path1"></span><span class="path2"></span>
                </i>
                <div class="flex-grow-1">
                  <div class="fw-semibold text-gray-800">{{ archive.file_name }}</div>
                  <div class="text-muted fs-7">{{ archive.file_size }}</div>
                </div>
                <a :href="archive.file_url" target="_blank" class="btn btn-sm btn-light-primary">
                  Lihat File
                </a>
              </div>

              <!-- Drop zone upload -->
              <div
                v-if="!newFile || !newFile._fromEditor"
                class="p-8 text-center rounded cursor-pointer"
                :class="isDragging
                  ? 'border border-2 border-primary bg-light-primary'
                  : 'border border-2 border-dashed border-gray-300'"
                @dragover.prevent="isDragging = true"
                @dragleave="isDragging = false"
                @drop.prevent="onDrop"
                @click="fileInputRef.click()"
              >
                <input
                  type="file"
                  ref="fileInputRef"
                  class="d-none"
                  accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.webp,.gif"
                  @change="onFileChange"
                />

                <!-- Belum ada file baru dipilih -->
                <div v-if="!newFile">
                  <i class="ki-duotone ki-file-up fs-3x text-primary mb-3">
                    <span class="path1"></span><span class="path2"></span>
                  </i>
                  <div class="fs-6 fw-semibold text-gray-700 mb-1">
                    Drag & drop atau klik untuk pilih file
                  </div>
                  <div class="fs-7 text-muted">
                    PDF, Word, Excel, JPG, PNG (maks. 10MB)
                  </div>
                </div>

                <!-- File baru sudah dipilih -->
                <div v-else class="d-flex align-items-center justify-content-center gap-3">
                  <i class="ki-duotone ki-check-circle fs-2x text-success">
                    <span class="path1"></span><span class="path2"></span>
                  </i>
                  <div class="text-start">
                    <div class="fw-semibold text-gray-800">{{ newFile.name }}</div>
                    <div class="text-muted fs-7">{{ formatFileSize(newFile.size) }}</div>
                  </div>
                  <button
                    type="button"
                    class="btn btn-sm btn-icon btn-light-danger ms-3"
                    @click.stop="clearFile"
                  >
                    <i class="ki-duotone ki-cross fs-4">
                      <span class="path1"></span><span class="path2"></span>
                    </i>
                  </button>
                </div>
              </div>
              <div v-if="errors.file" class="text-danger fs-7 mt-1">{{ errors.file }}</div>
            </div>

          </form>
        </div>

        <!-- Footer -->
        <div class="modal-footer flex-center">
          <button type="button" class="btn btn-light me-3" @click="close">
            Batal
          </button>
          <button
            type="button"
            class="btn btn-primary"
            @click="handleSubmit"
            :disabled="saving"
          >
            <span v-if="saving" class="spinner-border spinner-border-sm me-2"></span>
            <i v-else class="ki-duotone ki-check fs-4 me-1">
              <span class="path1"></span><span class="path2"></span>
            </i>
            {{ isEdit ? 'Simpan Perubahan' : 'Tambah Arsip' }}
          </button>
        </div>

      </div>
    </div>
  </div>

  <!-- Letter Editor Modal -->
  <LetterEditorModal
    :open="letterEditorOpen"
    :letter-type="form.type"
    @close="letterEditorOpen = false"
    @generated="onLetterGenerated"
  />
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { useArchive } from '@/composables/useArchive'
import LetterEditorModal from './LetterEditorModal.vue'

const props = defineProps({
  open:       Boolean,
  archive:    { type: Object, default: null },
  categories: { type: Array,  default: () => [] },
  isAdmin:    Boolean,
})

const emit = defineEmits(['update:open', 'saved'])

const { createArchive, updateArchive } = useArchive()

const isEdit  = computed(() => !!props.archive?.id)
const isSurat = computed(() => ['letter_in', 'letter_out'].includes(form.value.type))

const saving          = ref(false)
const isDragging      = ref(false)
const newFile         = ref(null)
const fileInputRef    = ref(null)
const errors          = ref({})
const letterEditorOpen = ref(false)

const defaultForm = () => ({
  title:            '',
  type:             'document',
  reference_number: '',
  document_date:    '',
  sender:           '',
  recipient:        '',
  category_id:      '',
  visibility:       'public',
  description:      '',
  tags:             '',
})

const form = ref(defaultForm())

watch(() => props.archive, (val) => {
  if (val) {
    form.value = {
      title:            val.title            ?? '',
      type:             val.type             ?? 'document',
      reference_number: val.reference_number ?? '',
      document_date:    val.document_date    ?? '',
      sender:           val.sender           ?? '',
      recipient:        val.recipient        ?? '',
      category_id:      val.category?.id     ?? '',
      visibility:       val.visibility       ?? 'public',
      description:      val.description      ?? '',
      tags:             Array.isArray(val.tags)
                          ? val.tags.join(', ')
                          : (val.tags ?? ''),
    }
  } else {
    form.value = defaultForm()
  }
  newFile.value = null
  errors.value  = {}
}, { immediate: true })

// Saat editor surat generate PDF
function onLetterGenerated(data) {
  // Tandai file ini dari editor
  const file = data.file
  Object.defineProperty(file, '_fromEditor', { value: true })
  newFile.value = file

  // Auto-isi form dari data surat
  if (data.reference_number) form.value.reference_number = data.reference_number
  if (data.document_date)    form.value.document_date    = data.document_date
  if (data.perihal && !form.value.title) form.value.title = data.perihal
  if (data.sender)           form.value.sender           = data.sender
  if (data.recipient)        form.value.recipient        = data.recipient

  letterEditorOpen.value = false
}

function onFileChange(e) {
  const file = e.target.files[0]
  if (file) newFile.value = file
}

function onDrop(e) {
  isDragging.value = false
  const file = e.dataTransfer.files[0]
  if (file) newFile.value = file
}

function clearFile() {
  newFile.value = null
  if (fileInputRef.value) fileInputRef.value.value = ''
}

function formatFileSize(bytes) {
  if (bytes < 1024)        return bytes + ' B'
  if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB'
  return (bytes / (1024 * 1024)).toFixed(1) + ' MB'
}

async function handleSubmit() {
  errors.value = {}
  saving.value = true
  try {
    const fd = new FormData()
    Object.entries(form.value).forEach(([k, v]) => {
      if (v !== '' && v !== null && v !== undefined) fd.append(k, v)
    })
    if (newFile.value) fd.append('file', newFile.value)

    if (isEdit.value) {
      await updateArchive(props.archive.id, fd)
    } else {
      await createArchive(fd)
    }

    emit('saved')
  } catch (e) {
    if (e?.errors) errors.value = e.errors
  } finally {
    saving.value = false
  }
}

function close() {
  emit('update:open', false)
}
</script>