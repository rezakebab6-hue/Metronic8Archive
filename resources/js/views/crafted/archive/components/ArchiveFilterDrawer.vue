<template>
  <!-- resources/js/views/crafted/archive/components/ArchiveFilterDrawer.vue -->

  <!-- Overlay gelap di belakang drawer -->
  <div
    v-if="open"
    class="drawer-overlay"
    style="z-index: 109;"
    @click="$emit('update:open', false)"
  ></div>

  <!-- Panel Drawer -->
  <div
    class="bg-body drawer drawer-end"
    :class="{ 'drawer-on': open }"
    style="width: 400px !important; z-index: 110;"
  >
    <div class="card w-100 rounded-0 border-0">

      <!-- Header -->
      <div class="card-header pe-5">
        <div class="card-title">
          <div class="d-flex justify-content-center flex-column me-3">
            <span class="fs-4 fw-bold text-gray-900">Filter Arsip</span>
            <span class="fs-7 text-muted mt-1">
              {{ activeCount > 0 ? activeCount + ' filter aktif' : 'Tidak ada filter aktif' }}
            </span>
          </div>
        </div>
        <div class="card-toolbar">
          <button
            type="button"
            class="btn btn-sm btn-icon btn-active-light-primary"
            @click="$emit('update:open', false)"
          >
            <i class="ki-duotone ki-cross fs-2">
              <span class="path1"></span><span class="path2"></span>
            </i>
          </button>
        </div>
      </div>

      <!-- Body -->
      <div class="card-body hover-scroll-overlay-y">

        <!-- Filter: Tipe Arsip -->
        <div class="mb-7">
          <label class="fs-6 fw-semibold text-gray-700 mb-3 d-block">Tipe Arsip</label>
          <div class="d-flex flex-wrap gap-2">
            <label
              v-for="opt in typeOptions" :key="opt.value"
              class="btn btn-sm btn-outline px-4 py-2 cursor-pointer"
              :class="localFilters.type === opt.value
                ? 'btn-primary border-primary'
                : 'btn-light-secondary text-gray-600'"
            >
              <input type="radio" class="d-none" :value="opt.value" v-model="localFilters.type" />
              {{ opt.label }}
            </label>
          </div>
        </div>

        <!-- Filter: Kategori -->
        <div class="mb-7">
          <label class="fs-6 fw-semibold text-gray-700 mb-3 d-block">Kategori</label>
          <select class="form-select form-select-solid" v-model="localFilters.category_id">
            <option value="">Semua Kategori</option>
            <option v-for="cat in categories" :key="cat.id" :value="cat.id">
              {{ cat.name }} ({{ cat.archive_count }})
            </option>
          </select>
        </div>

        <!-- Filter: Jenis Surat -->
        <div class="mb-7">
          <label class="fs-6 fw-semibold text-gray-700 mb-3 d-block">Jenis Surat</label>
          <div class="d-flex gap-3">
            <label class="btn btn-sm btn-outline px-4 py-2 cursor-pointer"
              :class="localFilters.letter_type === '' ? 'btn-primary border-primary' : 'btn-light-secondary text-gray-600'">
              <input type="radio" class="d-none" value="" v-model="localFilters.letter_type" />
              Semua
            </label>
            <label class="btn btn-sm btn-outline px-4 py-2 cursor-pointer"
              :class="localFilters.letter_type === 'masuk' ? 'btn-success border-success' : 'btn-light-secondary text-gray-600'">
              <input type="radio" class="d-none" value="masuk" v-model="localFilters.letter_type" />
              Masuk
            </label>
            <label class="btn btn-sm btn-outline px-4 py-2 cursor-pointer"
              :class="localFilters.letter_type === 'keluar' ? 'btn-warning border-warning' : 'btn-light-secondary text-gray-600'">
              <input type="radio" class="d-none" value="keluar" v-model="localFilters.letter_type" />
              Keluar
            </label>
          </div>
        </div>

        <!-- Filter: Rentang Tanggal -->
        <div class="mb-7">
          <label class="fs-6 fw-semibold text-gray-700 mb-3 d-block">Rentang Tanggal Dokumen</label>
          <div class="d-flex gap-3">
            <div class="flex-grow-1">
              <label class="fs-8 text-muted mb-1 d-block">Dari</label>
              <input type="date" class="form-control form-control-solid" v-model="localFilters.date_from" />
            </div>
            <div class="flex-grow-1">
              <label class="fs-8 text-muted mb-1 d-block">Sampai</label>
              <input type="date" class="form-control form-control-solid" v-model="localFilters.date_to" />
            </div>
          </div>
        </div>

        <!-- Filter: Tampilkan per halaman -->
        <div class="mb-7">
          <label class="fs-6 fw-semibold text-gray-700 mb-3 d-block">Tampilkan per halaman</label>
          <select class="form-select form-select-solid" v-model="localFilters.per_page">
            <option :value="10">10</option>
            <option :value="15">15</option>
            <option :value="25">25</option>
            <option :value="50">50</option>
          </select>
        </div>

        <!-- Filter: Urutan -->
        <div class="mb-7">
          <label class="fs-6 fw-semibold text-gray-700 mb-3 d-block">Urutan</label>
          <div class="d-flex gap-3">
            <select class="form-select form-select-solid flex-grow-1" v-model="localFilters.sort_by">
              <option value="created_at">Tanggal Upload</option>
              <option value="document_date">Tanggal Dokumen</option>
              <option value="title">Judul</option>
            </select>
            <select class="form-select form-select-solid w-120px" v-model="localFilters.sort_order">
              <option value="desc">Terbaru</option>
              <option value="asc">Terlama</option>
            </select>
          </div>
        </div>

      </div>

      <!-- Footer -->
      <div class="card-footer d-flex justify-content-between py-4 px-7">
        <button class="btn btn-light btn-sm fw-semibold" @click="handleReset">
          <i class="ki-duotone ki-arrows-circle fs-4 me-1">
            <span class="path1"></span><span class="path2"></span>
          </i>
          Reset Filter
        </button>
        <button class="btn btn-primary btn-sm fw-semibold" @click="handleApply">
          <i class="ki-duotone ki-check fs-4 me-1"></i>
          Terapkan Filter
        </button>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'

const props = defineProps({
  open:       Boolean,
  categories: { type: Array, default: () => [] },
  filters:    { type: Object, required: true },
})

const emit = defineEmits(['update:open', 'apply', 'reset'])

// Buat salinan local dari filters agar tidak langsung mengubah parent
const localFilters = ref({ ...props.filters })

// Sinkronkan jika filters dari parent berubah
watch(() => props.filters, (val) => {
  localFilters.value = { ...val }
}, { deep: true })

const typeOptions = [
  { value: '',           label: 'Semua' },
  { value: 'document',   label: 'Dokumen' },
  { value: 'letter_in',  label: 'Surat Masuk' },
  { value: 'letter_out', label: 'Surat Keluar' },
  { value: 'image',      label: 'Foto/Gambar' },
]

// Hitung berapa filter yang aktif
const activeCount = computed(() =>
  ['type', 'category_id', 'letter_type', 'date_from', 'date_to']
    .filter(k => localFilters.value[k] !== '').length
)

function handleApply() {
  emit('apply', { ...localFilters.value })
}

function handleReset() {
  localFilters.value = {
    type: '', category_id: '', letter_type: '',
    date_from: '', date_to: '',
    sort_by: 'created_at', sort_order: 'desc',
    per_page: 15,
  }
  emit('reset')
}
</script>