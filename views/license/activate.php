<?php
$successMessage = flash('success');
$errorMessage = flash('error');
$payload = $status['payload'] ?? [];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Aktivasi Lisensi'); ?></title>
  <style>
    :root{--bg:#081226;--card:#ffffff;--muted:#6b7280;--text:#0f172a;--primary:#1d4ed8;--success:#15803d;--danger:#dc2626;--border:#dbe4f0}
    *{box-sizing:border-box} body{margin:0;font-family:Inter,Arial,sans-serif;background:linear-gradient(180deg,#0b1730 0%,#101e3e 100%);color:var(--text)}
    .wrap{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:28px}
    .grid{width:min(1120px,100%);display:grid;grid-template-columns:1.1fr .9fr;gap:24px}
    .card{background:var(--card);border-radius:28px;padding:28px;box-shadow:0 25px 70px rgba(2,6,23,.28)}
    .hero{color:#fff;padding:10px 6px}
    .pill{display:inline-flex;align-items:center;padding:8px 14px;border-radius:999px;background:rgba(255,255,255,.08);font-weight:700;font-size:12px;letter-spacing:.12em;text-transform:uppercase}
    h1{margin:18px 0 12px;font-size:44px;line-height:1.05} p{margin:0 0 14px;line-height:1.75}
    .muted{color:var(--muted)} .hero p{color:#cbd5e1}
    .stat{margin-top:18px;padding:18px;border-radius:20px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.1)}
    .stat strong{display:block;font-size:13px;text-transform:uppercase;letter-spacing:.12em;color:#93c5fd;margin-bottom:8px}
    .code{display:block;padding:14px 16px;border-radius:16px;background:#0b1220;color:#f8fafc;font-family:ui-monospace,SFMono-Regular,monospace;word-break:break-all}
    .title{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px}
    .badge{padding:8px 12px;border-radius:999px;font-size:12px;font-weight:700}
    .ok{background:#dcfce7;color:#166534}.bad{background:#fee2e2;color:#991b1b}
    .alert{padding:14px 16px;border-radius:16px;margin-bottom:14px;font-weight:600}
    .alert.ok{background:#dcfce7;color:#166534}.alert.bad{background:#fee2e2;color:#991b1b}
    label{display:block;font-size:13px;font-weight:700;margin:16px 0 8px;color:#334155}
    textarea,input[type=file]{width:100%}
    textarea{min-height:230px;border:1px solid var(--border);border-radius:18px;padding:16px;font-family:ui-monospace,SFMono-Regular,monospace;font-size:13px;resize:vertical}
    input[type=file]{border:1px dashed var(--border);border-radius:18px;padding:14px;background:#f8fafc}
    .row{display:flex;gap:12px;flex-wrap:wrap;margin-top:18px}
    button,.btn{appearance:none;border:none;border-radius:18px;padding:14px 18px;font-weight:800;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;justify-content:center}
    button{background:var(--primary);color:#fff}.btn.secondary{background:#e2e8f0;color:#0f172a}.btn.danger{background:#fee2e2;color:#991b1b}
    .meta{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:18px}
    .meta div{padding:14px;border:1px solid var(--border);border-radius:16px;background:#f8fafc}.meta strong{display:block;font-size:12px;text-transform:uppercase;letter-spacing:.1em;color:#64748b;margin-bottom:6px}
    @media (max-width: 900px){.grid{grid-template-columns:1fr}.hero{order:2}.card{order:1}}
  </style>
</head>
<body>
<div class="wrap">
  <div class="grid">
    <section class="hero">
      <span class="pill">Protected Build</span>
      <h1>Aktivasi lisensi sebelum aplikasi dipakai.</h1>
      <p>Build ini aman untuk dipasang di GitHub sebagai source-available repo. Instalasi hanya akan aktif bila lisensi yang ditandatangani dengan private key penjual berhasil diverifikasi oleh public key aplikasi.</p>
      <div class="stat">
        <strong>Request code instalasi</strong>
        <span class="code"><?= e($requestCode); ?></span>
      </div>
      <div class="meta">
        <div><strong>Host aktif</strong><?= e($currentHost); ?></div>
        <div><strong>Base path</strong><?= e($basePath); ?></div>
      </div>
    </section>
    <section class="card">
      <div class="title">
        <div>
          <h2 style="margin:0 0 6px;font-size:28px;">Aktivasi Lisensi</h2>
          <div class="muted">Tempel JSON lisensi yang sudah ditandatangani, atau upload file lisensi.</div>
        </div>
        <span class="badge <?= !empty($status['valid']) ? 'ok' : 'bad'; ?>"><?= !empty($status['valid']) ? 'Aktif' : 'Belum aktif'; ?></span>
      </div>
      <?php if ($successMessage): ?><div class="alert ok"><?= e($successMessage); ?></div><?php endif; ?>
      <?php if ($errorMessage): ?><div class="alert bad"><?= e($errorMessage); ?></div><?php endif; ?>
      <?php if (!empty($status['message'])): ?><div class="alert <?= !empty($status['valid']) ? 'ok' : 'bad'; ?>"><?= e($status['message']); ?></div><?php endif; ?>

      <?php if (!empty($payload)): ?>
      <div class="meta" style="margin-bottom:14px;">
        <div><strong>Customer</strong><?= e($payload['customer_name'] ?? '-'); ?></div>
        <div><strong>License Key</strong><?= e($payload['license_key'] ?? '-'); ?></div>
        <div><strong>Produk</strong><?= e($payload['product'] ?? '-'); ?></div>
        <div><strong>Expired</strong><?= e($payload['expires_at'] ?? 'Tidak ada'); ?></div>
      </div>
      <?php endif; ?>

      <form method="post" action="<?= e(route('activate')); ?>" enctype="multipart/form-data">
        <label for="license_text">JSON Lisensi</label>
        <textarea id="license_text" name="license_text" placeholder='{"payload": {...}, "signature": "..."}'></textarea>
        <label for="license_file">Atau upload file lisensi (.json / .lic)</label>
        <input id="license_file" type="file" name="license_file" accept=".json,.lic,.txt,application/json">
        <div class="row">
          <button type="submit">Aktifkan Lisensi</button>
          <?php if (!empty($status['valid'])): ?>
            <a class="btn secondary" href="<?= e(route('login')); ?>">Lanjut ke Login</a>
          <?php endif; ?>
        </div>
      </form>
      <?php if (!empty($status['valid'])): ?>
        <form method="post" action="<?= e(route('license/remove')); ?>" style="margin-top:12px;">
          <button type="submit" class="btn danger" onclick="return confirm('Hapus lisensi dari instalasi ini?')">Hapus Lisensi</button>
        </form>
      <?php endif; ?>
    </section>
  </div>
</div>
</body>
</html>
