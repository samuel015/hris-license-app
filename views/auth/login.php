<?php
$brandImage = 'assets/brand-avatar.png';
?>
<style>
.auth-login-shell{min-height:100vh;display:grid;grid-template-columns:minmax(0,1fr) minmax(420px,48%);background:#f4f7fc;color:#0f172a}
.auth-login-panel{position:relative;display:flex;align-items:center;justify-content:center;padding:42px 36px}
.auth-login-panel.left{background:linear-gradient(180deg,#f6f8fc 0%,#eef3fb 100%)}
.auth-login-panel.right{background:radial-gradient(circle at 82% 8%,rgba(93,107,255,.15) 0,rgba(93,107,255,0) 18%),linear-gradient(180deg,#0e1735 0%,#09112b 100%);overflow:hidden}
.auth-login-panel.right:before,.auth-login-panel.right:after{content:"";position:absolute;border-radius:999px;border:22px solid rgba(134,149,255,.12)}
.auth-login-panel.right:before{width:220px;height:220px;right:-56px;top:-42px}
.auth-login-panel.right:after{width:160px;height:160px;left:-36px;bottom:188px;border-color:rgba(72,86,213,.12)}
.auth-login-card{width:min(100%,440px)}
.auth-brand-row{display:flex;align-items:center;gap:14px;margin-bottom:34px}
.auth-brand-badge{width:52px;height:52px;border-radius:16px;display:grid;place-items:center;background:linear-gradient(180deg,#5a53ff 0%,#4d46e8 100%);box-shadow:0 18px 28px rgba(76,70,232,.24)}
.auth-brand-badge img{width:34px;height:34px;border-radius:10px;object-fit:cover}
.auth-brand-copy strong{display:block;font-size:1.85rem;line-height:1;font-weight:800;color:#0f172a}
.auth-brand-copy span{display:block;margin-top:4px;font-size:.78rem;font-weight:700;letter-spacing:.18em;color:#6a6eff;text-transform:uppercase}
.auth-greeting{font-size:3rem;line-height:1.05;margin:0 0 12px;font-weight:800;color:#15223b;letter-spacing:-.045em}
.auth-description{margin:0 0 28px;font-size:1.02rem;line-height:1.75;color:#64748b;max-width:360px}
.auth-login-form-wrap{max-width:360px}
.auth-field-label{display:block;margin:0 0 9px;font-size:.77rem;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#9aa8c1}
.auth-input-group{position:relative;margin-bottom:16px}
.auth-input-icon{position:absolute;left:18px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:#9fb0c9;pointer-events:none}
.auth-input{width:100%;height:58px;padding:0 52px 0 50px;border-radius:18px;border:1px solid #dbe4f0;background:#f9fbff;font-size:1rem;font-weight:600;color:#18314f;outline:none;box-sizing:border-box;transition:border-color .2s,box-shadow .2s,background .2s}
.auth-input::placeholder{color:#b1bfd3;font-weight:600}
.auth-input:focus{border-color:#6a6eff;background:#fff;box-shadow:0 0 0 4px rgba(90,83,255,.12)}
.auth-password-toggle{position:absolute;right:14px;top:50%;transform:translateY(-50%);display:grid;place-items:center;width:30px;height:30px;border:none;background:transparent;color:#94a3b8;cursor:pointer}
.auth-password-toggle svg,.auth-input-icon svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.auth-submit{width:100%;height:62px;border:none;border-radius:20px;background:linear-gradient(180deg,#0e1735 0%,#0a1330 100%);color:#fff;font-size:1rem;font-weight:800;letter-spacing:.09em;text-transform:uppercase;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:14px;box-shadow:0 18px 30px rgba(7,18,44,.18);transition:transform .18s ease,box-shadow .18s ease}
.auth-submit:hover{transform:translateY(-1px);box-shadow:0 20px 36px rgba(7,18,44,.22)}
.auth-submit svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.auth-direct-label{margin:22px 0 14px;text-align:center;font-size:.72rem;font-weight:800;letter-spacing:.15em;color:#c5cfdd;text-transform:uppercase;position:relative}
.auth-direct-label:before,.auth-direct-label:after{content:"";position:absolute;top:50%;width:34%;height:1px;background:#e3eaf3}
.auth-direct-label:before{left:0}.auth-direct-label:after{right:0}
.auth-direct-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.auth-direct-btn{min-height:84px;border-radius:20px;display:flex;flex-direction:column;align-items:center;justify-content:center;text-decoration:none;color:#fff;font-weight:800;gap:6px;box-shadow:0 18px 28px rgba(13,22,40,.12)}
.auth-direct-btn small{font-size:.76rem;font-weight:600;opacity:.92}
.auth-direct-btn.green{background:linear-gradient(180deg,#0eaf73 0%,#0a9a67 100%)}
.auth-direct-btn.red{background:linear-gradient(180deg,#ff1f67 0%,#f3044d 100%)}
.auth-direct-icon{width:24px;height:24px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.auth-footnote{margin-top:26px;text-align:center;color:#c4cedc;font-size:.78rem;font-weight:600}
.auth-alert-stack{margin-bottom:16px}
.auth-alert-stack .alert{margin-bottom:10px;border-radius:14px;padding:12px 14px}
.auth-panel-content{position:relative;z-index:1;width:min(100%,500px)}
.auth-pill{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border-radius:999px;background:rgba(91,102,255,.12);color:#a8b7ff;font-size:.72rem;font-weight:800;letter-spacing:.14em;text-transform:uppercase}
.auth-right-title{margin:28px 0 16px;font-size:3.25rem;line-height:1.02;font-weight:800;color:#fff;letter-spacing:-.045em}
.auth-right-title .accent{color:#6e78ff}
.auth-right-desc{margin:0 0 28px;max-width:470px;font-size:1.05rem;line-height:1.8;color:#97a7c8}
.auth-feature-list{display:grid;gap:14px}
.auth-feature-card{display:flex;align-items:center;gap:16px;padding:16px 18px;border-radius:22px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);box-shadow:inset 0 1px 0 rgba(255,255,255,.04)}
.auth-feature-icon{width:40px;height:40px;flex:0 0 40px;display:grid;place-items:center;border-radius:14px;background:rgba(99,110,255,.18);color:#91a0ff}
.auth-feature-icon svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.auth-feature-card strong{display:block;font-size:1.02rem;font-weight:800;color:#fff}
.auth-feature-card span{display:block;margin-top:3px;font-size:.9rem;color:#7f91b7}
@media (max-width:980px){
  .auth-login-shell{grid-template-columns:1fr}
  .auth-login-panel.right{display:none}
  .auth-login-panel.left{padding:26px 18px}
  .auth-login-card{max-width:100%}
  .auth-brand-badge{width:48px;height:48px}
  .auth-brand-copy strong{font-size:1.65rem}
  .auth-greeting{font-size:2.5rem}
}
@media (max-width:640px){
  .auth-login-panel.left{padding:18px 14px}
  .auth-brand-row{margin-bottom:26px}
  .auth-brand-copy strong{font-size:1.45rem}
  .auth-brand-copy span{font-size:.68rem}
  .auth-greeting{font-size:2.1rem}
  .auth-description{font-size:.95rem;line-height:1.6;margin-bottom:22px}
  .auth-input{height:54px;border-radius:16px}
  .auth-submit{height:58px;border-radius:18px}
  .auth-direct-grid{grid-template-columns:1fr;gap:12px}
  .auth-direct-btn{min-height:76px}
}
</style>
<div class="auth-login-shell">
    <section class="auth-login-panel left">
        <div class="auth-login-card">
            <div class="auth-brand-row">
                <div class="auth-brand-badge">
                    <img src="<?php echo e($brandImage); ?>" alt="MeAndPay">
                </div>
                <div class="auth-brand-copy">
                    <strong>MeAndPay</strong>
                    <span>HRIS Platform</span>
                </div>
            </div>

            <h1 class="auth-greeting">Selamat Datang 👋</h1>
            <p class="auth-description">Masukkan kredensial Anda untuk mengakses dashboard.</p>

            <div class="auth-login-form-wrap">
                <div class="auth-alert-stack">
                    <?php if ($message = flash('success')): ?><div class="alert alert-success"><?php echo e($message); ?></div><?php endif; ?>
                    <?php if ($message = flash('error')): ?><div class="alert alert-error"><?php echo e($message); ?></div><?php endif; ?>
                </div>

                <form method="post" action="index.php?route=login" autocomplete="on">
                    <label class="auth-field-label" for="login-username">Username</label>
                    <div class="auth-input-group">
                        <span class="auth-input-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"></circle><path d="M5 19c1.5-3 4.2-4.5 7-4.5S17.5 16 19 19"></path></svg>
                        </span>
                        <input class="auth-input" id="login-username" type="text" name="username" value="<?php echo e(old('username')); ?>" placeholder="Masukkan username" required>
                    </div>

                    <label class="auth-field-label" for="login-password">Password</label>
                    <div class="auth-input-group">
                        <span class="auth-input-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="2"></rect><path d="M8 11V8a4 4 0 0 1 8 0v3"></path></svg>
                        </span>
                        <input class="auth-input" id="login-password" type="password" name="password" placeholder="Masukkan password" required>
                        <button class="auth-password-toggle" type="button" data-password-toggle aria-label="Tampilkan password">
                            <svg viewBox="0 0 24 24"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </button>
                    </div>

                    <button class="auth-submit" type="submit">
                        <span>Sign In</span>
                        <svg viewBox="0 0 24 24"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>
                    </button>
                </form>

                <div class="auth-direct-label">Akses Langsung</div>
                <div class="auth-direct-grid">
                    <a class="auth-direct-btn green" href="index.php?route=attendance/in">
                        <svg class="auth-direct-icon" viewBox="0 0 24 24"><path d="M8 12h8"></path><path d="m13 7 5 5-5 5"></path><path d="M12 19H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h6"></path></svg>
                        <span>ABSEN MASUK</span>
                        <small>Clock In</small>
                    </a>
                    <a class="auth-direct-btn red" href="index.php?route=attendance/out">
                        <svg class="auth-direct-icon" viewBox="0 0 24 24"><path d="M16 12H8"></path><path d="m11 7-5 5 5 5"></path><path d="M12 19h6a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-6"></path></svg>
                        <span>ABSEN KELUAR</span>
                        <small>Clock Out</small>
                    </a>
                </div>

                <div class="auth-footnote">©2026 MeAndPay · HRIS Platform</div>
            </div>
        </div>
    </section>

    <section class="auth-login-panel right">
        <div class="auth-panel-content">
            <div class="auth-pill">All-in-one HRIS</div>
            <h2 class="auth-right-title">Kelola SDM <span class="accent">lebih efisien</span><br>dengan teknologi modern.</h2>
            <p class="auth-right-desc">Platform HRIS lengkap untuk absensi, payroll, manajemen cuti, dan laporan karyawan dalam satu tempat.</p>

            <div class="auth-feature-list">
                <div class="auth-feature-card">
                    <div class="auth-feature-icon">
                        <svg viewBox="0 0 24 24"><path d="M12 3l7 3v5c0 4.5-2.7 7.64-7 9-4.3-1.36-7-4.5-7-9V6l7-3Z"></path><path d="m9.5 12 1.7 1.7 3.8-4.2"></path></svg>
                    </div>
                    <div><strong>Absensi Aman</strong><span>Kamera selfie & GPS tracking</span></div>
                </div>
                <div class="auth-feature-card">
                    <div class="auth-feature-icon">
                        <svg viewBox="0 0 24 24"><path d="M4 16h4l2.5-5 3 8 2.5-5H20"></path><path d="M14 4h6v6"></path><path d="M20 4l-7 7"></path></svg>
                    </div>
                    <div><strong>Payroll Otomatis</strong><span>Kalkulasi gaji real-time</span></div>
                </div>
                <div class="auth-feature-card">
                    <div class="auth-feature-icon">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l3 1.5"></path></svg>
                    </div>
                    <div><strong>Manajemen Cuti</strong><span>Pengajuan & persetujuan mudah</span></div>
                </div>
            </div>
        </div>
    </section>
</div>
<script>
(function(){
  var btn=document.querySelector('[data-password-toggle]');
  var input=document.getElementById('login-password');
  if(!btn||!input) return;
  btn.addEventListener('click',function(){
    var isPassword=input.getAttribute('type')==='password';
    input.setAttribute('type',isPassword?'text':'password');
    btn.setAttribute('aria-label',isPassword?'Sembunyikan password':'Tampilkan password');
  });
})();
</script>
