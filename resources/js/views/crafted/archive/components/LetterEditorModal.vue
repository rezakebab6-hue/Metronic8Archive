<template>
  <div
    v-if="open"
    class="modal fade show d-block"
    tabindex="-1"
    style="background: rgba(0,0,0,0.6); z-index: 1060"
  >
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content">

        <!-- Header -->
        <div class="modal-header">
          <h2 class="fw-bold">
            <i class="ki-duotone ki-sms fs-2 me-2 text-primary">
              <span class="path1"/><span class="path2"/>
            </i>
            {{ letterType === 'letter_in' ? 'Buat Surat Masuk' : 'Buat Surat Keluar' }}
          </h2>
          <button class="btn btn-icon btn-sm btn-active-icon-primary" @click="$emit('close')">
            <i class="ki-duotone ki-cross fs-1">
              <span class="path1"/><span class="path2"/>
            </i>
          </button>
        </div>

        <!-- Body -->
        <div class="modal-body p-0">
          <div class="row g-0" style="min-height: 600px">

            <!-- Kolom Kiri: Form -->
            <div class="col-lg-5 border-end p-7" style="overflow-y: auto; max-height: 75vh">
              <h5 class="fw-bold text-gray-700 mb-5">Isi Data Surat</h5>

              <!-- Kepala Surat -->
              <div class="mb-5">
                <div class="fw-semibold text-primary fs-7 text-uppercase mb-3">Kepala Surat</div>
                <div class="mb-3">
                  <label class="form-label fw-semibold fs-7">Nama Instansi</label>
                  <input v-model="letter.instansi" type="text" class="form-control form-control-sm form-control-solid" placeholder="contoh: SMKN 2 Surabaya"/>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold fs-7">Alamat</label>
                  <input v-model="letter.alamat" type="text" class="form-control form-control-sm form-control-solid" placeholder="Jl. Contoh No. 1, Kota"/>
                </div>
                <div class="row g-2">
                  <div class="col-6">
                    <label class="form-label fw-semibold fs-7">Telepon</label>
                    <input v-model="letter.telepon" type="text" class="form-control form-control-sm form-control-solid" placeholder="031-xxxxxxx"/>
                  </div>
                  <div class="col-6">
                    <label class="form-label fw-semibold fs-7">Email</label>
                    <input v-model="letter.email" type="text" class="form-control form-control-sm form-control-solid" placeholder="info@instansi.com"/>
                  </div>
                </div>
              </div>

              <div class="separator mb-5"/>

              <!-- Info Surat -->
              <div class="mb-5">
                <div class="fw-semibold text-primary fs-7 text-uppercase mb-3">Info Surat</div>
                <div class="mb-3">
                  <label class="form-label fw-semibold fs-7">Nomor Surat</label>
                  <input v-model="letter.nomor" type="text" class="form-control form-control-sm form-control-solid" placeholder="001/SRT/III/2026"/>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold fs-7">Tanggal</label>
                  <input v-model="letter.tanggal" type="date" class="form-control form-control-sm form-control-solid"/>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold fs-7">Perihal</label>
                  <input v-model="letter.perihal" type="text" class="form-control form-control-sm form-control-solid" placeholder="contoh: Undangan Rapat"/>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold fs-7">Lampiran</label>
                  <input v-model="letter.lampiran" type="text" class="form-control form-control-sm form-control-solid" placeholder="contoh: 1 berkas / -"/>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold fs-7">
                    {{ letterType === 'letter_in' ? 'Pengirim' : 'Kepada Yth.' }}
                  </label>
                  <input v-model="letter.kepada" type="text" class="form-control form-control-sm form-control-solid" :placeholder="letterType === 'letter_in' ? 'Nama/instansi pengirim' : 'Nama/instansi penerima'"/>
                </div>
              </div>

              <div class="separator mb-5"/>

              <!-- Isi Surat -->
              <div class="mb-5">
                <div class="fw-semibold text-primary fs-7 text-uppercase mb-3">Isi Surat</div>
                <div class="mb-3">
                  <label class="form-label fw-semibold fs-7">Paragraf Pembuka</label>
                  <textarea v-model="letter.pembuka" class="form-control form-control-sm form-control-solid" rows="2" placeholder="Dengan hormat, ..."/>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold fs-7">Isi Surat</label>
                  <textarea v-model="letter.isi" class="form-control form-control-sm form-control-solid" rows="4" placeholder="Isi utama surat ..."/>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold fs-7">Paragraf Penutup</label>
                  <textarea v-model="letter.penutup" class="form-control form-control-sm form-control-solid" rows="2" placeholder="Demikian surat ini kami sampaikan ..."/>
                </div>
              </div>

              <div class="separator mb-5"/>

              <!-- Tanda Tangan -->
              <div class="mb-5">
                <div class="fw-semibold text-primary fs-7 text-uppercase mb-3">Tanda Tangan</div>
                <div class="mb-3">
                  <label class="form-label fw-semibold fs-7">Jabatan Penandatangan</label>
                  <input v-model="letter.jabatan" type="text" class="form-control form-control-sm form-control-solid" placeholder="contoh: Kepala Sekolah"/>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold fs-7">Nama Penandatangan</label>
                  <input v-model="letter.namaTtd" type="text" class="form-control form-control-sm form-control-solid" placeholder="contoh: Drs. Budi Santoso, M.Pd"/>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold fs-7">NIP / No. Identitas</label>
                  <input v-model="letter.nip" type="text" class="form-control form-control-sm form-control-solid" placeholder="contoh: 196501011990031001"/>
                </div>
              </div>
            </div>

            <!-- Kolom Kanan: Preview -->
            <div class="col-lg-7 bg-gray-100 p-7" style="overflow-y: auto; max-height: 75vh">
              <h5 class="fw-bold text-gray-700 mb-5">Preview Surat</h5>
              <div
                ref="previewRef"
                style="
                  background: white;
                  padding: 40px 50px;
                  font-family: 'Times New Roman', serif;
                  font-size: 13px;
                  line-height: 1.6;
                  color: #000;
                  min-height: 500px;
                  box-shadow: 0 2px 12px rgba(0,0,0,0.1);
                "
              >
                <!-- Kepala Surat -->
                <div style="border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; text-align: center">
                  <div style="font-size: 16px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px">
                    {{ letter.instansi || 'NAMA INSTANSI' }}
                  </div>
                  <div style="font-size: 12px">{{ letter.alamat || 'Alamat Instansi' }}</div>
                  <div style="font-size: 11px; color: #333">
                    <span v-if="letter.telepon">Telp: {{ letter.telepon }}</span>
                    <span v-if="letter.telepon && letter.email"> | </span>
                    <span v-if="letter.email">Email: {{ letter.email }}</span>
                  </div>
                </div>

                <!-- Info Surat -->
                <div style="margin-bottom: 20px">
                  <table style="font-size: 13px">
                    <tr>
                      <td style="width: 100px">Nomor</td>
                      <td style="padding: 0 8px">:</td>
                      <td>{{ letter.nomor || '...' }}</td>
                    </tr>
                    <tr>
                      <td>Lampiran</td>
                      <td style="padding: 0 8px">:</td>
                      <td>{{ letter.lampiran || '-' }}</td>
                    </tr>
                    <tr>
                      <td>Perihal</td>
                      <td style="padding: 0 8px">:</td>
                      <td><strong>{{ letter.perihal || '...' }}</strong></td>
                    </tr>
                  </table>
                </div>

                <!-- Kepada -->
                <div style="margin-bottom: 20px">
                  <div>{{ letterType === 'letter_in' ? 'Dari' : 'Kepada Yth.' }}</div>
                  <div style="font-weight: bold">{{ letter.kepada || '...' }}</div>
                  <div>di Tempat</div>
                </div>

                <!-- Tanggal kanan atas -->
                <div style="text-align: right; margin-bottom: 20px; font-size: 12px">
                  {{ letter.instansi || 'Kota' }}, {{ formatTanggal(letter.tanggal) }}
                </div>

                <!-- Isi Surat -->
                <div style="margin-bottom: 10px; text-align: justify">
                  {{ letter.pembuka || 'Dengan hormat,' }}
                </div>
                <div style="margin-bottom: 10px; text-align: justify; white-space: pre-line">
                  {{ letter.isi || '[Isi surat]' }}
                </div>
                <div style="margin-bottom: 30px; text-align: justify">
                  {{ letter.penutup || 'Demikian surat ini kami sampaikan, atas perhatiannya kami ucapkan terima kasih.' }}
                </div>

                <!-- Tanda Tangan -->
                <div style="text-align: right; margin-top: 20px">
                  <div>{{ letter.jabatan || 'Jabatan' }},</div>
                  <div style="margin-top: 60px; font-weight: bold; text-decoration: underline">
                    {{ letter.namaTtd || 'Nama Penandatangan' }}
                  </div>
                  <div style="font-size: 12px">NIP. {{ letter.nip || '-' }}</div>
                </div>

              </div>
            </div>

          </div>
        </div>

        <!-- Footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-light me-3" @click="$emit('close')">
            Batal
          </button>
          <button
            type="button"
            class="btn btn-primary"
            :disabled="generating"
            @click="generatePDF"
          >
            <span v-if="generating" class="spinner-border spinner-border-sm me-2"/>
            <i v-else class="ki-duotone ki-file-down fs-4 me-1">
              <span class="path1"/><span class="path2"/>
            </i>
            {{ generating ? 'Membuat PDF...' : 'Gunakan Surat Ini' }}
          </button>
        </div>

      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'

const props = defineProps({
  open:       { type: Boolean, default: false },
  letterType: { type: String,  default: 'letter_out' },
})

const emit = defineEmits(['close', 'generated'])

const previewRef = ref(null)
const generating = ref(false)

const letter = reactive({
  instansi: '',
  alamat:   '',
  telepon:  '',
  email:    '',
  nomor:    '',
  tanggal:  new Date().toISOString().split('T')[0],
  perihal:  '',
  lampiran: '-',
  kepada:   '',
  pembuka:  'Dengan hormat,',
  isi:      '',
  penutup:  'Demikian surat ini kami sampaikan, atas perhatian dan kerjasamanya kami ucapkan terima kasih.',
  jabatan:  '',
  namaTtd:  '',
  nip:      '',
})

function formatTanggal(dateStr) {
  if (!dateStr) return '...'
  return new Date(dateStr).toLocaleDateString('id-ID', {
    day: '2-digit', month: 'long', year: 'numeric'
  })
}

async function generatePDF() {
  generating.value = true
  try {
    // Load html2canvas dan jsPDF dari CDN
    await loadScript('https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js')
    await loadScript('https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js')

    const element = previewRef.value
    const canvas  = await window.html2canvas(element, { scale: 2, useCORS: true })
    const imgData = canvas.toDataURL('image/png')

    const { jsPDF } = window.jspdf
    const pdf = new jsPDF('p', 'mm', 'a4')
    const pageW = pdf.internal.pageSize.getWidth()
    const pageH = pdf.internal.pageSize.getHeight()
    const ratio = canvas.height / canvas.width
    const imgW  = pageW
    const imgH  = pageW * ratio

    // Jika konten lebih dari 1 halaman
    let heightLeft = imgH
    let position   = 0
    pdf.addImage(imgData, 'PNG', 0, position, imgW, imgH)
    heightLeft -= pageH

    while (heightLeft > 0) {
      position = heightLeft - imgH
      pdf.addPage()
      pdf.addImage(imgData, 'PNG', 0, position, imgW, imgH)
      heightLeft -= pageH
    }

    // Convert PDF ke File object
    const pdfBlob = pdf.output('blob')
    const fileName = `surat-${props.letterType === 'letter_in' ? 'masuk' : 'keluar'}-${letter.nomor?.replace(/\//g, '-') || Date.now()}.pdf`
    const pdfFile  = new File([pdfBlob], fileName, { type: 'application/pdf' })

    // Emit file + data surat ke parent
    emit('generated', {
      file:             pdfFile,
      reference_number: letter.nomor,
      document_date:    letter.tanggal,
      perihal:          letter.perihal,
      sender:           props.letterType === 'letter_in' ? letter.kepada : letter.instansi,
      recipient:        props.letterType === 'letter_in' ? letter.instansi : letter.kepada,
    })

  } catch (e) {
    alert('Gagal membuat PDF: ' + e.message)
  } finally {
    generating.value = false
  }
}

function loadScript(src) {
  return new Promise((resolve, reject) => {
    if (document.querySelector(`script[src="${src}"]`)) return resolve()
    const s = document.createElement('script')
    s.src = src
    s.onload = resolve
    s.onerror = reject
    document.head.appendChild(s)
  })
}
</script>