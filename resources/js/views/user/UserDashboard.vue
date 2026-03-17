<template>
  <div class="dash-root">

    <!-- HERO -->
    <div class="hero mb-8">
      <div class="hero-blur-1"></div>
      <div class="hero-blur-2"></div>
      <div class="hero-inner">
        <div class="d-flex align-items-center gap-5 flex-wrap">
          <div class="hero-av-wrap">
            <img v-if="authStore.user.avatar" :src="avatarUrl" alt="avatar" class="hero-av-img" />
            <span v-else class="hero-av-init">{{ authStore.user.name?.charAt(0).toUpperCase() ?? 'U' }}</span>
            <span class="hero-av-dot"></span>
          </div>
          <div class="flex-grow-1">
            <p class="hero-greet">Selamat datang kembali 👋</p>
            <h1 class="hero-name">{{ authStore.user.name || 'Pengguna' }}</h1>
            <p class="hero-email">{{ authStore.user.email }}</p>
            <div class="d-flex gap-2 flex-wrap mt-3">
              <span class="dk-chip dk-chip-blue">🛡️ {{ authStore.user.role || 'User' }}</span>
              <span class="dk-chip dk-chip-green"><span class="pulse-dot"></span> Akun Aktif</span>
              <span class="dk-chip dk-chip-dim">🗓️ Bergabung {{ joinDate }}</span>
            </div>
          </div>
          <div class="d-none d-md-flex flex-column gap-2 align-items-end">
            <router-link to="/user/profile" class="hero-cta">✏️ &nbsp;Edit Profil</router-link>
            <span class="hero-session">● Sesi aktif sekarang</span>
          </div>
        </div>
      </div>
      <div class="hero-dots"><span v-for="n in 16" :key="n"></span></div>
    </div>

    <!-- STAT CARDS -->
    <div class="row g-5 mb-8">
      <div class="col-6 col-md-3">
        <div class="dk-stat dk-stat-blue">
          <div class="dk-stat-emoji">👤</div>
          <div class="dk-stat-val">{{ profileCompletion }}%</div>
          <div class="dk-stat-label">Profil Lengkap</div>
          <div class="dk-stat-track"><div class="dk-stat-fill" :style="{ width: profileCompletion + '%' }"></div></div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="dk-stat dk-stat-green">
          <div class="dk-stat-emoji">✅</div>
          <div class="dk-stat-val">{{ filledCount }}/{{ totalFields }}</div>
          <div class="dk-stat-label">Field Terisi</div>
          <div class="dk-stat-track"><div class="dk-sta11111111111111111t-fill" :style="{ width: profileCompletion + '%' }"></div></div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="dk-stat dk-stat-purple">
          <div class="dk-stat-emoji">🛡️</div>
          <div class="dk-stat-val text-capitalize">{{ authStore.user.role || 'User' }}</div>
          <div class="dk-stat-label">Role Akun</div>
          <div class="dk-stat-track"><div class="dk-stat-fill" style="width:100%"></div></div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="dk-stat dk-stat-amber">
          <div class="dk-stat-emoji">⚡</div>
          <div class="dk-stat-val">Aktif</div>
          <div class="dk-stat-label">Status Akun</div>
          <div class="dk-stat-track"><div class="dk-stat-fill" style="width:100%"></div></div>
        </div>
      </div>
    </div>

    <!-- MAIN ROW -->
    <div class="row g-5 mb-8">
      <!-- Informasi Profil -->
      <div class="col-lg-8 d-flex flex-column gap-5">
        <!-- Informasi Profil -->
        <div class="dk-card">
          <div class="dk-card-header">
            <div>
              <h3 class="dk-card-title">Informasi Profil</h3>
              <p class="dk-card-sub">Data akun kamu saat ini</p>
            </div>
            <router-link to="/user/profile" class="dk-edit-btn">✏️ Edit</router-link>
          </div>
          <div class="dk-card-body">
            <div class="pf-grid">
              <div v-for="item in profileFields" :key="item.key" class="pf-item">
                <div class="pf-icon-wrap" :class="'pfi-' + item.colorKey">{{ item.emoji }}</div>
                <div class="pf-body">
                  <div class="pf-label">{{ item.label }}</div>
                  <div v-if="item.value" class="pf-value">{{ item.value }}</div>
                  <span v-else class="pf-empty">Belum diisi</span>
                </div>
                <span v-if="item.value" class="pf-check">✓</span>
              </div>
            </div>

            <div class="dk-divider-label">Ringkasan Akun</div>

            <div class="sum-strip">
              <div class="sum-item"><span class="sum-emoji">🗓️</span><div><div class="sum-label">Bergabung</div><div class="sum-val">{{ joinDate }}</div></div></div>
              <div class="sum-sep"></div>
              <div class="sum-item"><span class="sum-emoji">🔒</span><div><div class="sum-label">Keamanan</div><div class="sum-val">Standard</div></div></div>
              <div class="sum-sep"></div>
              <div class="sum-item"><span class="sum-emoji">🎯</span><div><div class="sum-label">Kelengkapan</div><div class="sum-val">{{ profileCompletion }}% terisi</div></div></div>
              <div class="sum-sep"></div>
              <div class="sum-item"><span class="sum-emoji">👑</span><div><div class="sum-label">Level Akses</div><div class="sum-val text-capitalize">{{ authStore.user.role || 'User' }}</div></div></div>
            </div>

            <div v-if="profileCompletion < 100" class="inline-tip">
              <span class="tip-emoji">💡</span>
              <div class="flex-grow-1">
                <span class="tip-text">Profil kamu baru <strong>{{ profileCompletion }}%</strong> — lengkapi <strong>{{ totalFields - filledCount }} field</strong> yang masih kosong.</span>
              </div>
              <router-link to="/user/profile" class="tip-cta">Lengkapi →</router-link>
            </div>
            <div v-else class="inline-tip inline-tip-green">
              <span class="tip-emoji">🎉</span>
              <span class="tip-text">Profil kamu <strong>100% lengkap!</strong> Semua informasi sudah terisi.</span>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="dk-card">
          <div class="dk-card-header">
            <div>
              <h3 class="dk-card-title">Quick Actions</h3>
              <p class="dk-card-sub">Aksi yang sering digunakan</p>
            </div>
          </div>
          <div class="dk-card-body">
            <div class="qa-grid">
              <router-link to="/user/profile" class="qa-card qa-blue">
                <div class="qa-emoji">🙋</div>
                <div class="qa-title">Update Profil</div>
                <div class="qa-desc">Lengkapi informasi data diri kamu</div>
                <div class="qa-arrow">→</div>
              </router-link>
              <div class="qa-card qa-amber cursor-pointer">
                <div class="qa-emoji">🔐</div>
                <div class="qa-title">Ubah Password</div>
                <div class="qa-desc">Perbarui keamanan akun kamu</div>
                <div class="qa-arrow">→</div>
              </div>
              <div class="qa-card qa-teal cursor-pointer">
                <div class="qa-emoji">🔔</div>
                <div class="qa-title">Notifikasi</div>
                <div class="qa-desc">Atur preferensi notifikasi kamu</div>
                <div class="qa-arrow">→</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Sidebar kanan -->
      <div class="col-lg-4 d-flex flex-column gap-5">
        <!-- Kelengkapan -->
        <div class="dk-card">
          <div class="dk-card-header">
            <div>
              <h3 class="dk-card-title">Kelengkapan Profil</h3>
              <p class="dk-card-sub">{{ filledCount }} dari {{ totalFields }} field terisi</p>
            </div>
            <div class="donut-wrap">
              <svg viewBox="0 0 36 36" class="donut-svg">
                <path class="donut-bg" d="M18 2.0845 a15.9155 15.9155 0 0 1 0 31.831 a15.9155 15.9155 0 0 1 0-31.831"/>
                <path class="donut-fill" :stroke-dasharray="`${profileCompletion}, 100`" d="M18 2.0845 a15.9155 15.9155 0 0 1 0 31.831 a15.9155 15.9155 0 0 1 0-31.831"/>
              </svg>
              <span class="donut-text">{{ profileCompletion }}%</span>
            </div>
          </div>
          <div class="dk-card-body">
            <div class="d-flex flex-column gap-2">
              <div v-for="field in fieldStatus" :key="field.key" class="fci-row">
                <span class="fci-dot" :class="field.filled ? 'fci-ok' : 'fci-no'"></span>
                <span class="fci-label">{{ field.label }}</span>
                <span class="fci-badge" :class="field.filled ? 'fci-badge-ok' : 'fci-badge-no'">{{ field.filled ? '✓' : '✗' }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Status & Keamanan -->
        <div class="dk-card">
          <div class="dk-card-header">
            <h3 class="dk-card-title">Status &amp; Keamanan</h3>
          </div>
          <div class="dk-card-body">
            <div class="sec-row sec-green">
              <div class="sec-left"><span class="sec-ico">✅</span><div><div class="sec-title">Status Akun</div><div class="sec-sub">Akun berjalan normal</div></div></div>
              <span class="sec-pill sec-pill-green">Aktif</span>
            </div>
            <div class="sec-row sec-green">
              <div class="sec-left"><span class="sec-ico">📧</span><div><div class="sec-title">Verifikasi Email</div><div class="sec-sub">Email sudah dikonfirmasi</div></div></div>
              <span class="sec-pill sec-pill-green">Verified</span>
            </div>
            <div class="sec-row sec-amber">
              <div class="sec-left"><span class="sec-ico">🔐</span><div><div class="sec-title">Keamanan</div><div class="sec-sub">Aktifkan 2FA untuk perlindungan lebih</div></div></div>
              <span class="sec-pill sec-pill-amber">Standard</span>
            </div>
          </div>
        </div>

        <!-- Tip Card -->
        <div v-if="profileCompletion < 100" class="tip-card tip-panel-amber">
          <div class="tip-card-badge">⚡ Tips</div>
          <h4 class="tip-card-title">Profil belum lengkap</h4>
          <p class="tip-card-body">Lengkapi profil kamu untuk pengalaman yang lebih baik.</p>
          <div class="tip-prog-label"><span>Progress</span><span>{{ profileCompletion }}%</span></div>
          <div class="tip-prog-track"><div class="tip-prog-fill" :style="{ width: profileCompletion + '%' }"></div></div>
          <router-link to="/user/profile" class="tip-card-btn">Lengkapi →</router-link>
        </div>
        <div v-else class="tip-card tip-panel-green">
          <div class="tip-card-badge tip-badge-green">✓ Selesai</div>
          <h4 class="tip-card-title">Profil Lengkap! 🎉</h4>
          <p class="tip-card-body">Semua informasi sudah terisi dengan lengkap.</p>
          <div class="d-flex flex-column gap-2 mt-3">
            <div v-for="field in fieldStatus" :key="field.key" class="tip-check-row">
              <span class="tip-check-ico">✓</span>
              <span class="tip-check-label">{{ field.label }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script lang="ts">
import { defineComponent, computed } from "vue";
import { useAuthStore } from "@/stores/auth";

export default defineComponent({
  name: "user-dashboard",
  setup() {
    const authStore = useAuthStore();

    const avatarUrl = computed(() =>
      authStore.user.avatar
        ? `${import.meta.env.VITE_APP_API_URL?.replace('/api', '')}/storage/${authStore.user.avatar}`
        : null
    );

    const fieldConfig = [
      { key: "name",      label: "Nama Lengkap", colorKey: "blue",   emoji: "👤" },
      { key: "email",     label: "Email",         colorKey: "indigo", emoji: "✉️" },
      { key: "phone",     label: "No. Telepon",   colorKey: "green",  emoji: "📞" },
      { key: "job_title", label: "Jabatan",       colorKey: "amber",  emoji: "💼" },
      { key: "company",   label: "Perusahaan",    colorKey: "rose",   emoji: "🏢" },
      { key: "bio",       label: "Bio",           colorKey: "purple", emoji: "📝" },
    ];

    const profileFields = computed(() =>
      fieldConfig.map(f => ({ ...f, value: authStore.user[f.key as keyof typeof authStore.user] || "" }))
    );
    const fieldStatus = computed(() =>
      fieldConfig.map(f => ({ key: f.key, label: f.label, filled: !!authStore.user[f.key as keyof typeof authStore.user] }))
    );
    const filledCount = computed(() => fieldStatus.value.filter(f => f.filled).length);
    const totalFields = fieldConfig.length;
    const profileCompletion = computed(() => Math.round((filledCount.value / totalFields) * 100));
    const joinDate = computed(() => {
      const d = (authStore.user as any).created_at;
      return d ? new Date(d).toLocaleDateString("id-ID", { day: "numeric", month: "long", year: "numeric" }) : "—";
    });

    return { authStore, avatarUrl, profileCompletion, profileFields, fieldStatus, filledCount, totalFields, joinDate };
  },
});
</script>

<style scoped>
/* TOKENS */
:root {
  --tx:      #f1f1f6; --sub: #8b8ba8; --hint: #5a5a78;
  --blue:    #3b7af6; --blue-d: rgba(59,122,246,.15);
  --green:   #22c55e; --green-d: rgba(34,197,94,.12);
  --amber:   #f59e0b; --amber-d: rgba(245,158,11,.12);
  --yellow:  #f5c842; --yellow-d: rgba(245,200,66,.12);
  --purple:  #a78bfa; --purple-d: rgba(167,139,250,.12);
  --teal:    #2dd4bf; --teal-d:   rgba(45,212,191,.12);
  --rose:    #fb7185; --rose-d:   rgba(251,113,133,.12);
}

/* HERO */
.hero { position: relative; background: linear-gradient(135deg,#0d0d1a,#151530,#1a1a40); border: 1px solid var(--bd2); border-radius: 20px; overflow: hidden; }
.hero-blur-1 { position:absolute; top:-80px; right:-60px; width:300px; height:300px; border-radius:50%; background:radial-gradient(circle,rgba(59,122,246,.25),transparent 70%); pointer-events:none; }
.hero-blur-2 { position:absolute; bottom:-60px; left:100px; width:200px; height:200px; border-radius:50%; background:radial-gradient(circle,rgba(245,200,66,.12),transparent 70%); pointer-events:none; }
.hero-inner  { position:relative; z-index:2; padding:36px 40px; }
.hero-dots   { position:absolute; bottom:18px; right:28px; z-index:1; display:grid; grid-template-columns:repeat(4,1fr); gap:8px; }
.hero-dots span { display:block; width:5px; height:5px; border-radius:50%; background:rgba(255,255,255,.1); }

.hero-av-wrap { position:relative; flex-shrink:0; width:80px; height:80px; }
.hero-av-img  { width:80px; height:80px; border-radius:50%; object-fit:cover; border:2px solid rgba(59,122,246,.5); box-shadow:0 0 0 4px rgba(59,122,246,.15); }
.hero-av-init { width:80px; height:80px; border-radius:50%; background:var(--blue-d); border:2px solid rgba(59,122,246,.4); display:flex; align-items:center; justify-content:center; font-size:2rem; font-weight:800; color:var(--blue); }
.hero-av-dot  { position:absolute; bottom:4px; right:4px; width:14px; height:14px; border-radius:50%; background:#22c55e; border:2.5px solid #0d0d1a; box-shadow:0 0 8px rgba(34,197,94,.6); }

.hero-greet   { font-size:.78rem; color:var(--sub); margin-bottom:4px; }
.hero-name    { font-size:1.65rem; font-weight:800; color:#fff; margin:0 0 4px; letter-spacing:-.5px; line-height:1.2; }
.hero-email   { font-size:.8rem; color:var(--hint); margin:0; }
.hero-session { font-size:.7rem; color:rgba(34,197,94,.6); text-align:right; }

.dk-chip      { display:inline-flex; align-items:center; gap:5px; padding:4px 12px; border-radius:99px; font-size:.7rem; font-weight:600; border:1px solid transparent; white-space:nowrap; }
.dk-chip-blue { background:var(--blue-d);  color:#93bbfd; border-color:rgba(59,122,246,.25); }
.dk-chip-green{ background:var(--green-d); color:#4ade80; border-color:rgba(34,197,94,.25); }
.dk-chip-dim  { background:rgba(255,255,255,.05); color:var(--sub); border-color:var(--bd); }
.pulse-dot    { display:inline-block; width:6px; height:6px; border-radius:50%; background:#4ade80; animation:pdot 1.8s infinite; }
@keyframes pdot { 0%,100%{opacity:1} 50%{opacity:.3} }

.hero-cta { display:inline-flex; align-items:center; padding:10px 22px; border-radius:10px; background:var(--blue); color:#fff !important; font-size:.82rem; font-weight:700; text-decoration:none; box-shadow:0 4px 20px rgba(59,122,246,.35); transition:background .15s; }
.hero-cta:hover { background:#2563eb; }

/* STAT CARDS */
.dk-stat { border-radius:16px; padding:22px 20px; border:1px solid var(--bd2); }
.dk-stat-blue   { background:linear-gradient(135deg,#1a2a50,#1e3a7a); }
.dk-stat-green  { background:linear-gradient(135deg,#0f2e1a,#14522a); }
.dk-stat-purple { background:linear-gradient(135deg,#231840,#3b1f6e); }
.dk-stat-amber  { background:linear-gradient(135deg,#2a1e08,#4a3010); }
.dk-stat-emoji  { font-size:1.5rem; margin-bottom:12px; }
.dk-stat-val    { font-size:1.55rem; font-weight:800; color:#fff; line-height:1; margin-bottom:4px; letter-spacing:-.5px; }
.dk-stat-label  { font-size:.72rem; font-weight:500; margin-bottom:14px; }
.dk-stat-blue   .dk-stat-label { color:#93bbfd; }
.dk-stat-green  .dk-stat-label { color:#86efac; }
.dk-stat-purple .dk-stat-label { color:#c4b5fd; }
.dk-stat-amber  .dk-stat-label { color:#fcd34d; }
.dk-stat-track  { height:4px; border-radius:99px; background:rgba(255,255,255,.1); overflow:hidden; }
.dk-stat-fill   { height:100%; border-radius:99px; transition:width .5s ease; }
.dk-stat-blue   .dk-stat-fill { background:#93bbfd; }
.dk-stat-green  .dk-stat-fill { background:#86efac; }
.dk-stat-purple .dk-stat-fill { background:#c4b5fd; }
.dk-stat-amber  .dk-stat-fill { background:#fcd34d; }

/* CARD BASE */
.dk-card         { background:#252538; border:1px solid rgba(255,255,255,.18); border-radius:16px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,.4); }
.dk-card-header  { display:flex; align-items:center; justify-content:space-between; padding:20px 24px 0; }
.dk-card-title   { font-size:.95rem; font-weight:700; color:var(--tx); margin:0; }
.dk-card-sub     { font-size:.75rem; color:var(--hint); margin:3px 0 0; }
.dk-card-body    { padding:18px 24px 24px; }
.dk-edit-btn     { display:inline-flex; align-items:center; padding:6px 14px; border-radius:8px; font-size:.75rem; font-weight:600; background:var(--blue-d); color:#93bbfd !important; border:1px solid rgba(59,122,246,.3); text-decoration:none; transition:background .12s; }
.dk-edit-btn:hover { background:rgba(59,122,246,.25); }

/* PROFILE GRID */
.pf-grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
@media(max-width:576px){ .pf-grid { grid-template-columns:1fr; } }
.pf-item      { display:flex; align-items:flex-start; gap:12px; padding:13px 14px; border-radius:12px; background:#1e1e30; border:1px solid rgba(255,255,255,.1); position:relative; }
.pf-icon-wrap { width:36px; height:36px; border-radius:9px; flex-shrink:0; display:flex; align-items:center; justify-content:center; font-size:1rem; }
.pfi-blue     { background:var(--blue-d); }
.pfi-indigo   { background:var(--purple-d); }
.pfi-green    { background:var(--green-d); }
.pfi-amber    { background:var(--amber-d); }
.pfi-rose     { background:var(--rose-d); }
.pfi-purple   { background:var(--purple-d); }
.pf-body  { flex:1; min-width:0; }
.pf-label { font-size:.65rem; font-weight:700; color:var(--hint); text-transform:uppercase; letter-spacing:.07em; margin-bottom:4px; }
.pf-value { font-size:.85rem; font-weight:600; color:var(--tx); word-break:break-word; }
.pf-empty { display:inline-block; font-size:.7rem; font-weight:600; color:var(--rose); background:var(--rose-d); border:1px solid rgba(251,113,133,.25); padding:2px 8px; border-radius:6px; }
.pf-check { font-size:.75rem; color:var(--green); font-weight:800; position:absolute; top:10px; right:12px; }

/* DIVIDER + SUMMARY */
.dk-divider-label { display:flex; align-items:center; gap:10px; font-size:.62rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--hint); margin:18px 0 14px; }
.dk-divider-label::before,.dk-divider-label::after { content:''; flex:1; height:1px; background:var(--bd2); }
.sum-strip { display:flex; align-items:stretch; background:#1e1e30; border:1px solid rgba(255,255,255,.1); border-radius:12px; overflow:hidden; margin-bottom:14px; }
.sum-item  { display:flex; align-items:center; gap:10px; padding:13px 14px; flex:1; }
.sum-sep   { width:1px; background:rgba(255,255,255,.1); flex-shrink:0; margin:8px 0; }
.sum-emoji { font-size:1.1rem; flex-shrink:0; }
.sum-label { font-size:.62rem; font-weight:600; color:var(--hint); text-transform:uppercase; letter-spacing:.06em; margin-bottom:3px; }
.sum-val   { font-size:.78rem; font-weight:700; color:var(--tx); }

/* INLINE TIP */
.inline-tip       { display:flex; align-items:center; gap:12px; padding:12px 16px; border-radius:10px; background:var(--amber-d); border:1px solid rgba(245,158,11,.25); }
.inline-tip-green { background:var(--green-d); border-color:rgba(34,197,94,.25); }
.tip-emoji { font-size:1.1rem; flex-shrink:0; }
.tip-text  { font-size:.78rem; color:#d4a84b; line-height:1.5; }
.inline-tip-green .tip-text { color:#86efac; }
.tip-text strong  { color:var(--yellow); }
.inline-tip-green .tip-text strong { color:var(--green); }
.tip-cta { display:inline-flex; align-items:center; white-space:nowrap; padding:6px 14px; border-radius:8px; background:var(--amber); color:#000 !important; font-size:.75rem; font-weight:700; text-decoration:none; flex-shrink:0; }

/* DONUT */
.donut-wrap { position:relative; width:52px; height:52px; flex-shrink:0; }
.donut-svg  { width:52px; height:52px; transform:rotate(-90deg); }
.donut-bg   { fill:none; stroke:rgba(255,255,255,.08); stroke-width:3.5; }
.donut-fill { fill:none; stroke:var(--blue); stroke-width:3.5; stroke-linecap:round; transition:stroke-dasharray .5s; }
.donut-text { position:absolute; inset:0; display:flex; align-items:center; justify-content:center; font-size:.6rem; font-weight:800; color:#93bbfd; }

/* FIELD CHECKLIST */
.fci-row      { display:flex; align-items:center; gap:10px; padding:8px 12px; border-radius:8px; background:#1e1e30; border:1px solid rgba(255,255,255,.1); }
.fci-dot      { width:7px; height:7px; border-radius:50%; flex-shrink:0; }
.fci-ok       { background:var(--green); box-shadow:0 0 6px rgba(34,197,94,.5); }
.fci-no       { background:var(--rose); }
.fci-label    { flex:1; font-size:.78rem; font-weight:500; color:var(--sub); }
.fci-badge    { font-size:.7rem; font-weight:800; padding:2px 8px; border-radius:6px; }
.fci-badge-ok { background:rgba(34,197,94,.15); color:#4ade80; }
.fci-badge-no { background:rgba(251,113,133,.15); color:#fb7185; }

/* SECURITY */
.sec-row  { display:flex; align-items:center; justify-content:space-between; padding:12px 14px; border-radius:10px; margin-bottom:8px; border:1px solid transparent; }
.sec-row:last-child { margin-bottom:0; }
.sec-green { background:rgba(34,197,94,.07);  border-color:rgba(34,197,94,.15); }
.sec-amber { background:rgba(245,158,11,.07); border-color:rgba(245,158,11,.15); }
.sec-left  { display:flex; align-items:center; gap:12px; }
.sec-ico   { font-size:1.3rem; flex-shrink:0; }
.sec-title { font-size:.8rem; font-weight:700; color:var(--tx); }
.sec-sub   { font-size:.7rem; color:var(--hint); margin-top:1px; }
.sec-pill  { font-size:.7rem; font-weight:700; padding:4px 10px; border-radius:99px; white-space:nowrap; }
.sec-pill-green { background:rgba(34,197,94,.15); color:#4ade80; }
.sec-pill-amber { background:rgba(245,158,11,.15); color:#fcd34d; }

/* QUICK ACTIONS */
.qa-card  { display:flex; flex-direction:column; padding:22px 20px; border-radius:14px; border:1px solid transparent; text-decoration:none; transition:transform .15s,box-shadow .15s; cursor:pointer; height:100%; position:relative; overflow:hidden; }
.qa-card::after { content:''; position:absolute; top:0; left:0; right:0; height:3px; }
.qa-card:hover  { transform:translateY(-3px); }
.qa-blue  { background:var(--blue-d);   border-color:rgba(59,122,246,.2); }
.qa-amber { background:var(--amber-d);  border-color:rgba(245,158,11,.2); }
.qa-teal  { background:var(--teal-d);   border-color:rgba(45,212,191,.2); }
.qa-blue::after  { background:var(--blue); }
.qa-amber::after { background:var(--amber); }
.qa-teal::after  { background:var(--teal); }
.qa-blue:hover  { box-shadow:0 8px 24px rgba(59,122,246,.2); }
.qa-amber:hover { box-shadow:0 8px 24px rgba(245,158,11,.2); }
.qa-teal:hover  { box-shadow:0 8px 24px rgba(45,212,191,.2); }
.qa-emoji { font-size:2rem; margin-bottom:14px; line-height:1; }
.qa-title { font-size:.88rem; font-weight:800; margin-bottom:6px; }
.qa-blue  .qa-title { color:#93bbfd; }
.qa-amber .qa-title { color:#fcd34d; }
.qa-teal  .qa-title { color:#5eead4; }
.qa-desc  { font-size:.74rem; line-height:1.55; flex:1; }
.qa-blue  .qa-desc { color:rgba(147,187,253,.6); }
.qa-amber .qa-desc { color:rgba(252,211,77,.6); }
.qa-teal  .qa-desc { color:rgba(94,234,212,.6); }
.qa-arrow { font-size:1.1rem; font-weight:700; margin-top:14px; }
.qa-blue  .qa-arrow { color:var(--green); }
.qa-amber .qa-arrow { color:var(--amber); }
.qa-teal  .qa-arrow { color:var(--teal); }

/* QUICK ACTIONS */
.qa-grid  { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; }

/* TIP CARD */
.tip-card        { border-radius:16px; padding:22px; display:flex; flex-direction:column; border:1px solid transparent; }
.tip-panel-amber { background:linear-gradient(145deg,#1f1600,#2a1e00); border-color:rgba(245,200,66,.2); }
.tip-panel-green { background:linear-gradient(145deg,#0a1f10,#0f2e18); border-color:rgba(34,197,94,.2); }
.tip-card-badge { display:inline-flex; align-items:center; font-size:.68rem; font-weight:700; padding:4px 10px; border-radius:99px; width:fit-content; margin-bottom:12px; background:var(--yellow-d); color:var(--yellow); border:1px solid rgba(245,200,66,.25); }
.tip-badge-green{ background:var(--green-d); color:#4ade80; border-color:rgba(34,197,94,.25); }
.tip-card-title { font-size:.95rem; font-weight:800; color:var(--tx); margin:0 0 8px; }
.tip-card-body  { font-size:.78rem; color:var(--sub); line-height:1.6; flex:1; margin:0 0 18px; }
.tip-prog-label { display:flex; justify-content:space-between; font-size:.7rem; font-weight:600; color:#fcd34d; margin-bottom:6px; }
.tip-prog-track { height:6px; border-radius:99px; background:rgba(255,255,255,.06); overflow:hidden; margin-bottom:20px; }
.tip-prog-fill  { height:100%; border-radius:99px; background:var(--yellow); transition:width .5s; }
.tip-card-btn   { display:inline-flex; align-items:center; justify-content:center; padding:11px 18px; border-radius:10px; background:var(--yellow); color:#000 !important; font-size:.82rem; font-weight:800; text-decoration:none; width:100%; box-shadow:0 4px 14px rgba(245,200,66,.3); }
.tip-check-row  { display:flex; align-items:center; gap:10px; }
.tip-check-ico  { width:20px; height:20px; border-radius:50%; background:rgba(34,197,94,.2); color:#4ade80; font-size:.65rem; font-weight:800; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.tip-check-label{ font-size:.8rem; font-weight:500; color:var(--sub); }
</style>