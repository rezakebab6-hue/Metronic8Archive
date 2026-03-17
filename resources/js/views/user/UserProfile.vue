<template>
  <div class="profile-wrapper row g-6 g-xl-10">

    <!-- Sidebar -->
    <div class="col-xl-4">

      <!-- Identity Card -->
      <div class="dk-card mb-6 mb-xl-8">
        <div class="dk-card-body">

          <!-- Avatar -->
          <div class="d-flex flex-column align-items-center text-center mb-8">
            <div class="av-wrap mb-5">
              <div class="av-ring">
                <img v-if="avatarPreview || authStore.user.avatar" :src="avatarPreview || avatarUrl" alt="avatar" class="av-img" />
                <div v-else class="av-init">{{ authStore.user.name?.charAt(0).toUpperCase() ?? 'U' }}</div>
              </div>
              <label for="avatar-input" class="av-edit-btn" title="Ganti foto profil">✏️</label>
              <input id="avatar-input" type="file" accept="image/jpg,image/jpeg,image/png,image/webp" class="d-none" @change="onAvatarChange" />
            </div>

            <div v-if="avatarPreview" class="d-flex gap-2 mb-4">
              <button type="button" class="dk-btn dk-btn-primary" :disabled="avatarUploading" @click="onAvatarUpload">
                <span v-if="!avatarUploading">Simpan Foto</span>
                <span v-else>Mengupload... <span class="spinner-border spinner-border-sm ms-1"></span></span>
              </button>
              <button type="button" class="dk-btn dk-btn-ghost" @click="onAvatarCancel">Batal</button>
            </div>
            <div v-else class="hint-text mb-5">JPG, PNG, WEBP · Maks 2MB</div>

            <h4 class="pf-name mb-1">{{ authStore.user.name || '—' }}</h4>
            <span class="pf-role">{{ authStore.user.job_title || 'User' }}</span>
            <div class="d-flex gap-2 mt-4">
              <span class="dk-chip dk-chip-blue">{{ authStore.user.role || 'user' }}</span>
              <span class="dk-chip dk-chip-green">Aktif</span>
            </div>
          </div>

          <div class="dk-divider"></div>

          <!-- Kontak -->
          <div class="pt-6 pb-4">
            <p class="sec-label mb-4">Kontak</p>
            <div class="info-row">
              <span class="info-ico">✉</span>
              <div><span class="info-meta">Email</span><span class="info-val">{{ authStore.user.email || '—' }}</span></div>
            </div>
            <div class="info-row">
              <span class="info-ico">☏</span>
              <div><span class="info-meta">Telepon</span><span class="info-val">{{ authStore.user.phone || '—' }}</span></div>
            </div>
            <div class="info-row">
              <span class="info-ico">⊞</span>
              <div><span class="info-meta">Perusahaan</span><span class="info-val">{{ authStore.user.company || '—' }}</span></div>
            </div>
            <div class="info-row mb-0">
              <span class="info-ico">◈</span>
              <div><span class="info-meta">Jabatan</span><span class="info-val">{{ authStore.user.job_title || '—' }}</span></div>
            </div>
          </div>

          <div v-if="authStore.user.bio" class="dk-divider mt-2 mb-5"></div>
          <div v-if="authStore.user.bio">
            <p class="sec-label mb-3">Bio</p>
            <p class="bio-text">{{ authStore.user.bio }}</p>
          </div>
        </div>
      </div>

      <!-- Profile Completion -->
      <div class="dk-card">
        <div class="dk-card-body">
          <div class="d-flex justify-content-between align-items-start mb-5">
            <div>
              <p class="sec-label mb-1">Kelengkapan Profil</p>
              <span class="hint-text">{{ filledCount }} dari {{ totalFields }} field terisi</span>
            </div>
            <span class="pct-num">{{ profileCompletion }}%</span>
          </div>
          <div class="prog-track mb-6">
            <div class="prog-fill" :style="{ width: profileCompletion + '%' }"></div>
          </div>
          <div class="d-flex flex-column gap-3">
            <div v-for="field in fieldStatus" :key="field.key" class="field-row">
              <span class="field-dot" :class="field.filled ? 'dot-ok' : 'dot-no'"></span>
              <span class="field-lbl">{{ field.label }}</span>
              <span class="field-tag" :class="field.filled ? 'tag-ok' : 'tag-no'">{{ field.filled ? 'Terisi' : 'Kosong' }}</span>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- Main Form -->
    <div class="col-xl-8">
      <div class="dk-card h-100">
        <div class="dk-card-body p-xl-10">
          <div class="mb-8">
            <h3 class="form-ttl mb-1">Edit Profil</h3>
            <p class="hint-text">Perbarui informasi akun kamu</p>
          </div>

          <VForm @submit="onSubmitProfile" :validation-schema="profileSchema" :initial-values="initialValues">

            <p class="sec-label mb-5">Data Pribadi</p>

            <div class="fg mb-5">
              <label class="fg-label">Nama Lengkap <span class="req">*</span></label>
              <Field type="text" name="name" class="dk-input" placeholder="Masukkan nama lengkap" />
              <div class="fv-err"><ErrorMessage name="name" /></div>
            </div>

            <div class="fg mb-8">
              <label class="fg-label">No. Telepon</label>
              <Field type="text" name="phone" class="dk-input" placeholder="+62812xxxxxxxx" />
            </div>

            <p class="sec-label mb-5">Pekerjaan</p>

            <div class="row g-5 mb-8">
              <div class="col-md-6">
                <div class="fg">
                  <label class="fg-label">Jabatan</label>
                  <Field type="text" name="job_title" class="dk-input" placeholder="Jabatan kamu" />
                </div>
              </div>
              <div class="col-md-6">
                <div class="fg">
                  <label class="fg-label">Perusahaan</label>
                  <Field type="text" name="company" class="dk-input" placeholder="Nama perusahaan" />
                </div>
              </div>
            </div>

            <p class="sec-label mb-5">Tentang Kamu</p>

            <div class="fg mb-10">
              <label class="fg-label">Bio <span class="optional">Opsional</span></label>
              <Field as="textarea" name="bio" class="dk-input dk-textarea" rows="4" placeholder="Ceritakan sedikit tentang kamu..." />
              <span class="hint-text mt-2 d-block">Maksimal 300 karakter</span>
            </div>

            <div class="d-flex justify-content-between align-items-center pt-6 border-top border-dashed border-secondary">
              <span class="hint-text">Perubahan diterapkan setelah disimpan.</span>
              <div class="d-flex gap-3">
                <button type="reset" class="dk-btn dk-btn-ghost">Reset</button>
                <button type="submit" ref="submitButton" class="dk-btn dk-btn-primary px-6">
                  <span class="indicator-label">Simpan Perubahan</span>
                  <span class="indicator-progress">Menyimpan... <span class="spinner-border spinner-border-sm ms-2"></span></span>
                </button>
              </div>
            </div>

          </VForm>
        </div>
      </div>
    </div>

  </div>
</template>

<script lang="ts">
import { defineComponent, computed, ref } from "vue";
import { ErrorMessage, Field, Form as VForm } from "vee-validate";
import { useAuthStore } from "@/stores/auth";
import Swal from "sweetalert2/dist/sweetalert2.js";
import * as Yup from "yup";

export default defineComponent({
  name: "user-profile",
  components: { Field, VForm, ErrorMessage },
  setup() {
    const authStore = useAuthStore();
    const submitButton = ref<HTMLButtonElement | null>(null);

    const avatarPreview = ref<string | null>(null);
    const avatarFile    = ref<File | null>(null);
    const avatarUploading = ref(false);

    const avatarUrl = computed(() =>
      authStore.user.avatar
        ? `${import.meta.env.VITE_APP_API_URL?.replace('/api', '')}/storage/${authStore.user.avatar}`
        : null
    );

    const onAvatarChange = (event: Event) => {
      const input = event.target as HTMLInputElement;
      if (!input.files?.[0]) return;
      const file = input.files[0];
      if (file.size > 2 * 1024 * 1024) {
        Swal.fire({ text: "Ukuran foto maksimal 2MB!", icon: "error", buttonsStyling: false, confirmButtonText: "Ok", heightAuto: false, customClass: { confirmButton: "btn btn-light-danger" } });
        return;
      }
      avatarFile.value = file;
      avatarPreview.value = URL.createObjectURL(file);
    };

    const onAvatarUpload = async () => {
      if (!avatarFile.value) return;
      avatarUploading.value = true;
      await authStore.uploadAvatar(avatarFile.value);
      const error = Object.values(authStore.errors);
      if (error.length === 0) {
        Swal.fire({ text: "Foto profil berhasil diperbarui!", icon: "success", buttonsStyling: false, confirmButtonText: "Ok!", heightAuto: false, customClass: { confirmButton: "btn btn-light-primary" } });
        avatarPreview.value = null;
        avatarFile.value = null;
      } else {
        Swal.fire({ text: error[0] as string, icon: "error", buttonsStyling: false, confirmButtonText: "Coba lagi!", heightAuto: false, customClass: { confirmButton: "btn btn-light-danger" } });
      }
      avatarUploading.value = false;
    };

    const onAvatarCancel = () => {
      avatarPreview.value = null;
      avatarFile.value = null;
      const input = document.getElementById('avatar-input') as HTMLInputElement;
      if (input) input.value = '';
    };

    const fieldConfig = [
      { key: "name",      label: "Nama Lengkap" },
      { key: "email",     label: "Email" },
      { key: "phone",     label: "No. Telepon" },
      { key: "job_title", label: "Jabatan" },
      { key: "company",   label: "Perusahaan" },
      { key: "bio",       label: "Bio" },
    ];

    const fieldStatus = computed(() =>
      fieldConfig.map(f => ({ key: f.key, label: f.label, filled: !!authStore.user[f.key as keyof typeof authStore.user] }))
    );
    const filledCount = computed(() => fieldStatus.value.filter(f => f.filled).length);
    const totalFields = fieldConfig.length;
    const profileCompletion = computed(() => Math.round((filledCount.value / totalFields) * 100));

    const profileSchema = Yup.object().shape({
      name:      Yup.string().required("Nama wajib diisi").label("Nama"),
      phone:     Yup.string().nullable().label("Telepon"),
      job_title: Yup.string().nullable().label("Jabatan"),
      company:   Yup.string().nullable().label("Perusahaan"),
      bio:       Yup.string().max(300, "Bio maksimal 300 karakter").nullable().label("Bio"),
    });

    const initialValues = computed(() => ({
      name:      authStore.user.name      || "",
      phone:     authStore.user.phone     || "",
      job_title: authStore.user.job_title || "",
      company:   authStore.user.company   || "",
      bio:       authStore.user.bio       || "",
    }));

    const onSubmitProfile = async (values: any) => {
      if (submitButton.value) {
        submitButton.value.disabled = true;
        submitButton.value.setAttribute("data-kt-indicator", "on");
      }
      await authStore.updateProfile(values);
      const error = Object.values(authStore.errors);
      if (error.length === 0) {
        Swal.fire({ text: "Profil berhasil diperbarui!", icon: "success", buttonsStyling: false, confirmButtonText: "Ok, Lanjutkan!", heightAuto: false, customClass: { confirmButton: "btn fw-semibold btn-light-primary" } });
      } else {
        Swal.fire({ text: error[0] as string, icon: "error", buttonsStyling: false, confirmButtonText: "Coba Lagi", heightAuto: false, customClass: { confirmButton: "btn fw-semibold btn-light-danger" } });
      }
      submitButton.value?.removeAttribute("data-kt-indicator");
      submitButton.value!.disabled = false;
    };

    return {
      authStore, submitButton, profileSchema, initialValues, onSubmitProfile,
      fieldStatus, filledCount, totalFields, profileCompletion,
      avatarPreview, avatarUploading, avatarUrl, onAvatarChange, onAvatarUpload, onAvatarCancel,
    };
  },
});
</script>

<style scoped>
/* TOKENS — match dashboard dark theme */
:root {
  --s1:   #1c1c2e; --s2: #22223a;
  --bd:   rgba(255,255,255,.08); --bd2: rgba(255,255,255,.12);
  --tx:   #f1f1f6; --sub: #8b8ba8; --hint: #5a5a78;
  --blue: #3b7af6; --blue-d: rgba(59,122,246,.15);
  --green:#22c55e; --green-d: rgba(34,197,94,.12);
  --rose: #fb7185; --rose-d:  rgba(251,113,133,.12);
}

/* CARD */
.dk-card      { background:var(--s1); border:1px solid var(--bd2); border-radius:16px; overflow:hidden; }
.dk-card-body { padding:28px; }
.dk-divider   { height:1px; background:var(--bd2); margin:0; }

/* AVATAR */
.av-wrap    { position:relative; display:inline-block; }
.av-ring    { width:96px; height:96px; border-radius:50%; border:2px solid rgba(59,122,246,.4); overflow:hidden; background:var(--blue-d); display:flex; align-items:center; justify-content:center; }
.av-img     { width:100%; height:100%; object-fit:cover; }
.av-init    { font-size:2rem; font-weight:800; color:var(--blue); }
.av-edit-btn{ position:absolute; bottom:0; right:0; width:28px; height:28px; background:var(--s2); border:1.5px solid var(--bd2); border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; font-size:.75rem; transition:border-color .15s; }
.av-edit-btn:hover { border-color:var(--blue); }

/* TYPOGRAPHY */
.pf-name  { font-size:1.1rem; font-weight:700; color:var(--tx); letter-spacing:-.3px; }
.pf-role  { font-size:.8rem; color:var(--sub); font-weight:500; }
.form-ttl { font-size:1.25rem; font-weight:700; color:var(--tx); letter-spacing:-.4px; }
.sec-label{ font-size:.65rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--hint); margin-bottom:0; }
.hint-text{ font-size:.75rem; color:var(--hint); }
.bio-text { font-size:.8rem; color:var(--sub); line-height:1.65; margin:0; }
.pct-num  { font-size:1.25rem; font-weight:800; color:var(--blue); letter-spacing:-1px; }

/* CHIPS */
.dk-chip       { display:inline-flex; align-items:center; padding:3px 10px; border-radius:99px; font-size:.7rem; font-weight:600; text-transform:capitalize; }
.dk-chip-blue  { background:var(--blue-d); color:#93bbfd; border:1px solid rgba(59,122,246,.25); }
.dk-chip-green { background:var(--green-d); color:#4ade80; border:1px solid rgba(34,197,94,.25); }

/* INFO ROWS */
.info-row  { display:flex; align-items:flex-start; gap:12px; margin-bottom:16px; }
.info-ico  { width:28px; height:28px; flex-shrink:0; display:flex; align-items:center; justify-content:center; background:var(--s2); border-radius:6px; font-size:.85rem; border:1px solid var(--bd); color:var(--sub); }
.info-meta { display:block; font-size:.65rem; color:var(--hint); font-weight:600; text-transform:uppercase; letter-spacing:.07em; line-height:1; margin-bottom:3px; }
.info-val  { display:block; font-size:.8rem; font-weight:600; color:var(--tx); }

/* PROGRESS */
.prog-track { height:4px; border-radius:99px; background:var(--bd2); overflow:hidden; }
.prog-fill  { height:100%; border-radius:99px; background:var(--blue); transition:width .4s ease; }

/* FIELD ROWS */
.field-row { display:flex; align-items:center; gap:10px; }
.field-dot { width:6px; height:6px; border-radius:50%; flex-shrink:0; }
.dot-ok    { background:var(--green); }
.dot-no    { background:var(--rose); }
.field-lbl { flex:1; font-size:.8rem; font-weight:500; color:var(--sub); }
.field-tag { font-size:.7rem; font-weight:600; }
.tag-ok    { color:#4ade80; }
.tag-no    { color:var(--rose); }

/* FORM */
.fg        { display:flex; flex-direction:column; gap:6px; }
.fg-label  { font-size:.78rem; font-weight:600; color:var(--sub); }
.req       { color:var(--rose); }
.optional  { font-size:.68rem; font-weight:400; color:var(--hint); margin-left:6px; }
.fv-err    { font-size:.75rem; color:var(--rose); min-height:1.2em; }

/* INPUT — dark theme fix: explicit bg + text color */
.dk-input {
  width:100%; padding:10px 14px;
  border:1.5px solid var(--bd2);
  border-radius:8px;
  background:#22223a;
  color:#f1f1f6;
  font-size:.875rem; font-weight:500;
  outline:none;
  transition:border-color .15s, box-shadow .15s;
  font-family:inherit; appearance:none;
}
.dk-input::placeholder { color:var(--hint); font-weight:400; }
.dk-input:focus { border-color:var(--blue); box-shadow:0 0 0 3px rgba(59,122,246,.15); }
.dk-textarea { resize:vertical; min-height:100px; }

/* BUTTONS */
.dk-btn         { display:inline-flex; align-items:center; gap:6px; padding:8px 16px; border-radius:8px; font-size:.8rem; font-weight:600; border:1.5px solid transparent; cursor:pointer; transition:all .15s; line-height:1; font-family:inherit; }
.dk-btn-primary { background:var(--blue); color:#fff; border-color:var(--blue); box-shadow:0 4px 14px rgba(59,122,246,.3); }
.dk-btn-primary:hover:not(:disabled) { background:#2563eb; }
.dk-btn-primary:disabled { opacity:.6; cursor:not-allowed; }
.dk-btn-ghost   { background:transparent; color:var(--sub); border-color:var(--bd2); }
.dk-btn-ghost:hover { background:var(--s2); color:var(--tx); }
</style>