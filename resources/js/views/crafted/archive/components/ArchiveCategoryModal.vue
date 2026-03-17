<template>
  <!-- resources/js/views/crafted/archive/components/ArchiveCategoryModal.vue -->

  <div
    v-if="open"
    class="modal fade show d-block"
    tabindex="-1"
    style="background: rgba(0,0,0,0.4)"
  >
    <div class="modal-dialog modal-dialog-centered mw-650px">
      <div class="modal-content">

        <!-- Header -->
        <div class="modal-header">
          <h2 class="fw-bold">Kelola Kategori Arsip</h2>
          <button
            class="btn btn-icon btn-sm btn-active-icon-primary"
            @click="close"
          >
            <i class="ki-duotone ki-cross fs-1">
              <span class="path1"></span><span class="path2"></span>
            </i>
          </button>
        </div>

        <!-- Body -->
        <div class="modal-body mx-5 my-5">

          <!-- Form Tambah / Edit Kategori -->
          <div class="p-5 bg-light rounded mb-7">
            <h5 class="fw-semibold mb-4">
              {{ editingCat ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
            </h5>

            <div class="row g-3 align-items-end">
              <!-- Nama -->
              <div class="col-lg-5">
                <label class="form-label fw-semibold fs-7">
                  Nama <span class="text-danger">*</span>
                </label>
                <input
                  v-model="catForm.name"
                  type="text"
                  class="form-control form-control-solid"
                  :class="{ 'is-invalid': catError }"
                  placeholder="contoh: Surat Masuk"
                />
              </div>

              <!-- Deskripsi -->
              <div class="col-lg-4">
                <label class="form-label fw-semibold fs-7">Deskripsi</label>
                <input
                  v-model="catForm.description"
                  type="text"
                  class="form-control form-control-solid"
                  placeholder="Opsional"
                />
              </div>

              <!-- Warna -->
              <div class="col-lg-1">
                <label class="form-label fw-semibold fs-7">Warna</label>
                <input
                  v-model="catForm.color"
                  type="color"
                  class="form-control form-control-color form-control-solid w-100"
                  style="height: 44px"
                />
              </div>

              <!-- Tombol Simpan / Batal -->
              <div class="col-lg-2 d-flex gap-2">
                <button
                  class="btn btn-primary btn-sm flex-grow-1"
                  @click="saveCategory"
                  :disabled="saving || !catForm.name"
                >
                  <span v-if="saving" class="spinner-border spinner-border-sm"></span>
                  <span v-else>{{ editingCat ? 'Simpan' : 'Tambah' }}</span>
                </button>
                <button
                  v-if="editingCat"
                  class="btn btn-light btn-sm"
                  @click="cancelEdit"
                  title="Batal edit"
                >
                  ✕
                </button>
              </div>
            </div>

            <!-- Pesan error -->
            <div v-if="catError" class="text-danger fs-7 mt-2">
              {{ catError }}
            </div>
          </div>

          <!-- Daftar Kategori -->
          <div>
            <!-- Kosong -->
            <div v-if="categories.length === 0" class="text-center text-muted py-8">
              <i class="ki-duotone ki-category fs-3x text-gray-400 mb-3">
                <span class="path1"></span><span class="path2"></span>
              </i>
              <div class="fs-6">Belum ada kategori.</div>
              <div class="fs-7">Tambahkan kategori pertama di atas.</div>
            </div>

            <!-- List kategori -->
            <div v-else class="d-flex flex-column gap-3">
              <div
                v-for="cat in categories"
                :key="cat.id"
                class="d-flex align-items-center justify-content-between
                       p-4 border border-gray-200 rounded"
                :class="editingCat?.id === cat.id ? 'border-primary bg-light-primary' : ''"
              >
                <!-- Info kategori -->
                <div class="d-flex align-items-center gap-3">
                  <!-- Bulat warna -->
                  <div
                    class="w-20px h-20px rounded-circle flex-shrink-0"
                    :style="`background-color: ${cat.color}`"
                  ></div>
                  <div>
                    <div class="fw-semibold text-gray-800">{{ cat.name }}</div>
                    <div class="text-muted fs-7">
                      {{ cat.description || 'Tanpa deskripsi' }}
                      &nbsp;·&nbsp;
                      <span class="text-primary fw-semibold">
                        {{ cat.archive_count }} arsip
                      </span>
                    </div>
                  </div>
                </div>

                <!-- Tombol aksi -->
                <div class="d-flex gap-2 flex-shrink-0">
                  <button
                    class="btn btn-icon btn-sm btn-light-primary"
                    @click="startEdit(cat)"
                    title="Edit"
                  >
                    <i class="ki-duotone ki-pencil fs-5">
                      <span class="path1"></span><span class="path2"></span>
                    </i>
                  </button>
                  <button
                    class="btn btn-icon btn-sm btn-light-danger"
                    @click="removeCategory(cat)"
                    title="Hapus"
                  >
                    <i class="ki-duotone ki-trash fs-5">
                      <span class="path1"></span><span class="path2"></span>
                    </i>
                  </button>
                </div>
              </div>
            </div>
          </div>

        </div>

        <!-- Footer -->
        <div class="modal-footer">
          <button class="btn btn-primary" @click="close">Selesai</button>
        </div>

      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useArchive } from '@/composables/useArchive'

const props = defineProps({
  open:       Boolean,
  categories: { type: Array, default: () => [] },
})

const emit = defineEmits(['update:open', 'updated'])

const { createCategory, updateCategory, deleteCategory } = useArchive()

const saving     = ref(false)
const catError   = ref('')
const editingCat = ref(null)

// Form default kategori
const defaultCatForm = () => ({
  name:        '',
  description: '',
  color:       '#3B82F6',
})

const catForm = ref(defaultCatForm())

// Mulai mode edit kategori
function startEdit(cat) {
  editingCat.value = cat
  catForm.value = {
    name:        cat.name,
    description: cat.description ?? '',
    color:       cat.color,
  }
  catError.value = ''
}

// Batal edit
function cancelEdit() {
  editingCat.value = null
  catForm.value    = defaultCatForm()
  catError.value   = ''
}

// Simpan kategori (tambah atau edit)
async function saveCategory() {
  if (!catForm.value.name) return
  catError.value = ''
  saving.value   = true

  try {
    if (editingCat.value) {
      await updateCategory(editingCat.value.id, catForm.value)
    } else {
      await createCategory(catForm.value)
    }
    cancelEdit()
    emit('updated') // Beritahu parent untuk reload daftar kategori
  } catch (e) {
    catError.value = e?.errors?.name ?? 'Gagal menyimpan kategori'
  } finally {
    saving.value = false
  }
}

// Hapus kategori
async function removeCategory(cat) {
  const konfirmasi = confirm(
    `Hapus kategori "${cat.name}"?\n\nArsip dalam kategori ini tidak akan terhapus.`
  )
  if (!konfirmasi) return

  try {
    await deleteCategory(cat.id)
    emit('updated')
  } catch (e) {
    alert('Gagal menghapus kategori. Coba lagi.')
  }
}

function close() {
  cancelEdit()
  emit('update:open', false)
}
</script>