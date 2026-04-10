<?php
$rows = $socialMediaRows ?? [];
$openModal = !empty($socialMediaOpenModal);
$editRow = $socialMediaEditRow ?? null;
$types = $socialMediaTypes ?? ['Instagram', 'Facebook', 'TikTok', 'YouTube', 'LinkedIn', 'Other'];
$isEdit = is_array($editRow) && !empty($editRow['id']);
$formAction = route('social-media/save');
?>
<style>
.social-page{max-width:1150px;margin:0 auto;display:grid;gap:22px}
.social-header{display:flex;align-items:flex-start;justify-content:space-between;gap:18px}
.social-header h1{margin:0;font-size:34px;line-height:1.08;font-weight:800;color:#13213d}
.social-header p{margin:8px 0 0;color:#7f8eaa;font-size:15px}
.social-add-btn{display:inline-flex;align-items:center;gap:10px;padding:0 24px;height:48px;border:none;border-radius:18px;background:linear-gradient(135deg,#5f49ff 0%,#5438ff 100%);box-shadow:0 12px 28px rgba(92,72,255,.26);color:#fff;font-weight:800;font-size:15px;text-decoration:none;cursor:pointer}
.social-add-btn svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:2}
.social-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:22px}
.social-card{background:#fff;border:1px solid #ebeff6;border-radius:28px;overflow:hidden;box-shadow:0 12px 28px rgba(21,31,60,.06)}
.social-card-media{position:relative;height:168px;background:linear-gradient(180deg,#f7f9fd 0%,#eef2f8 45%,#d8dde8 100%)}
.social-card-media img{width:100%;height:100%;object-fit:cover;display:block}
.social-type-badge{position:absolute;right:16px;top:16px;width:34px;height:34px;border-radius:50%;background:#fff;box-shadow:0 10px 18px rgba(24,39,75,.14);display:flex;align-items:center;justify-content:center;color:#5b50ff;font-weight:800;font-size:14px;text-transform:uppercase}
.social-card-body{padding:18px 18px 16px}
.social-card-title{margin:0;color:#142342;font-size:17px;font-weight:800}
.social-card-link{margin-top:8px;display:inline-flex;align-items:center;gap:6px;color:#5a4cff;font-size:14px;font-weight:700;text-decoration:none}
.social-card-link svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2}
.social-card-date{margin-top:16px;padding-top:14px;border-top:1px solid #eef1f6;color:#9aa6bc;font-size:11px;font-weight:700;letter-spacing:.09em;text-transform:uppercase}
.social-card-actions{display:flex;align-items:center;gap:12px;margin-top:16px}
.social-edit-btn{flex:1 1 auto;height:34px;border-radius:999px;background:#f3f5ff;color:#5c4bff;font-weight:800;font-size:13px;display:inline-flex;align-items:center;justify-content:center;gap:8px;text-decoration:none;border:none;cursor:pointer}
.social-edit-btn svg,.social-delete-btn svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2}
.social-delete-btn{width:34px;height:34px;border-radius:50%;background:#fff0f3;color:#ff5a7a;display:inline-flex;align-items:center;justify-content:center;border:none;cursor:pointer}
.social-empty{background:#fff;border:1px solid #ebeff6;border-radius:28px;min-height:260px;display:grid;place-items:center;box-shadow:0 12px 28px rgba(21,31,60,.06)}
.social-empty-inner{text-align:center;color:#9ca9be}
.social-empty-inner strong{display:block;color:#182744;font-size:19px;margin-top:8px}
.social-modal{position:fixed;inset:0;background:rgba(9,16,32,.34);display:none;align-items:center;justify-content:center;padding:24px;z-index:70}
.social-modal.is-open{display:flex}
.social-modal-card{width:min(100%,540px);background:#fff;border-radius:28px;overflow:hidden;box-shadow:0 18px 50px rgba(16,29,69,.24)}
.social-modal-head{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;padding:22px 24px 20px;border-bottom:1px solid #eef2f7}
.social-modal-head h2{margin:0;font-size:18px;font-weight:800;color:#1a2642}
.social-modal-head p{margin:6px 0 0;color:#9aa6bc;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase}
.social-modal-close{width:34px;height:34px;border:none;border-radius:50%;background:#f4f7fc;color:#8fa0bb;cursor:pointer;font-size:22px;line-height:1}
.social-modal-body{padding:24px;display:grid;gap:18px}
.social-form-grid{display:grid;gap:14px}
.social-field label{display:block;margin-bottom:8px;color:#9ba8bf;font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
.social-field input,.social-field select{width:100%;height:44px;border:1px solid #dfe6f0;border-radius:16px;padding:0 16px;background:#f9fbff;color:#23324d;font-size:14px}
.social-field input[type=file]{height:auto;padding:11px 14px;background:#fff}
.social-help{margin-top:6px;color:#9aa6bc;font-size:12px}
.social-modal-actions{display:flex;justify-content:space-between;align-items:center;gap:14px;padding-top:8px}
.social-cancel{height:48px;min-width:120px;border:none;border-radius:18px;background:#eef2f7;color:#6d7d97;font-size:15px;font-weight:800;cursor:pointer}
.social-submit{height:48px;min-width:170px;border:none;border-radius:18px;background:linear-gradient(135deg,#5f49ff 0%,#5438ff 100%);box-shadow:0 12px 26px rgba(92,72,255,.25);color:#fff;font-size:15px;font-weight:800;cursor:pointer}
@media (max-width: 720px){.social-header{flex-direction:column}.social-modal-actions{flex-direction:column-reverse;align-items:stretch}.social-cancel,.social-submit{width:100%}}
</style>

<div class="social-page">
  <div class="social-header">
    <div>
      <h1>Manajemen Sosial Media</h1>
      <p>Kelola tautan dan banner sosial media perusahaan Anda.</p>
    </div>
    <button type="button" class="social-add-btn" data-open-social-modal>
      <svg viewBox="0 0 24 24"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
      <span>Tambah Baru</span>
    </button>
  </div>

  <?php if ($rows): ?>
  <div class="social-grid">
    <?php foreach ($rows as $row): ?>
      <article class="social-card">
        <div class="social-card-media">
          <?php if (!empty($row['image_url'])): ?>
            <img src="<?php echo e($row['image_url']); ?>" alt="<?php echo e($row['title'] ?? 'Sosial Media'); ?>">
          <?php endif; ?>
          <div class="social-type-badge"><?php echo e($row['type_icon'] ?? 'sm'); ?></div>
        </div>
        <div class="social-card-body">
          <h3 class="social-card-title"><?php echo e($row['title'] ?? '-'); ?></h3>
          <a class="social-card-link" href="<?php echo e($row['link_url'] ?? '#'); ?>" target="_blank" rel="noopener noreferrer">
            <svg viewBox="0 0 24 24"><path d="M10 13a5 5 0 0 0 7.07 0l2.83-2.83a5 5 0 0 0-7.07-7.07L11.2 4.72"></path><path d="M14 11a5 5 0 0 0-7.07 0L4.1 13.83a5 5 0 0 0 7.07 7.07l1.41-1.41"></path></svg>
            <span>Kunjungi Tautan</span>
          </a>
          <div class="social-card-date">Ditambahkan: <?php echo e($row['display_date'] ?? '-'); ?></div>
          <div class="social-card-actions">
            <a class="social-edit-btn" href="<?php echo e(route('social-media')); ?>&modal=edit&edit=<?php echo (int) ($row['id'] ?? 0); ?>">
              <svg viewBox="0 0 24 24"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
              <span>Edit</span>
            </a>
            <form method="post" action="<?php echo e(route('social-media/delete')); ?>" onsubmit="return confirm('Hapus data sosial media ini?');">
              <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
              <input type="hidden" name="id" value="<?php echo (int) ($row['id'] ?? 0); ?>">
              <button class="social-delete-btn" type="submit" aria-label="Hapus">
                <svg viewBox="0 0 24 24"><path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path></svg>
              </button>
            </form>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
  <?php else: ?>
  <div class="social-empty">
    <div class="social-empty-inner">
      <div style="font-size:36px">◎</div>
      <strong>Belum ada sosial media</strong>
      <div>Tambahkan kartu sosial media pertama Anda.</div>
    </div>
  </div>
  <?php endif; ?>
</div>

<div class="social-modal<?php echo $openModal ? ' is-open' : ''; ?>" id="socialModal">
  <div class="social-modal-card">
    <div class="social-modal-head">
      <div>
        <h2><?php echo $isEdit ? 'Edit Sosial Media' : 'Tambah Sosial Media'; ?></h2>
        <p>Isi formulir di bawah untuk menyimpan data tautan.</p>
      </div>
      <button type="button" class="social-modal-close" data-close-social-modal>&times;</button>
    </div>
    <form method="post" action="<?php echo e($formAction); ?>" enctype="multipart/form-data">
      <div class="social-modal-body">
        <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
        <?php if ($isEdit): ?>
          <input type="hidden" name="id" value="<?php echo (int) ($editRow['id'] ?? 0); ?>">
        <?php endif; ?>
        <div class="social-form-grid">
          <div class="social-field">
            <label>Tipe</label>
            <select name="type" required>
              <?php $currentType = trim((string) ($editRow['type'] ?? '')); ?>
              <option value="">-- Pilih Tipe --</option>
              <?php foreach ($types as $type): ?>
                <option value="<?php echo e($type); ?>" <?php echo $currentType === $type ? 'selected' : ''; ?>><?php echo e($type); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="social-field">
            <label>Judul</label>
            <input type="text" name="title" placeholder="Contoh: Instagram OZTHETIQUE" value="<?php echo e($editRow['title'] ?? ''); ?>" required>
          </div>
          <div class="social-field">
            <label>Link Tujuan</label>
            <input type="url" name="link_url" placeholder="Masukkan URL lengkap (contoh: https://example.com/)" value="<?php echo e($editRow['link_url'] ?? ''); ?>" required>
          </div>
          <div class="social-field">
            <label>Gambar</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
            <div class="social-help">Upload gambar untuk ditampilkan di kartu (wajib jika baru).</div>
          </div>
        </div>
        <div class="social-modal-actions">
          <button type="button" class="social-cancel" data-close-social-modal>Batal</button>
          <button type="submit" class="social-submit">Simpan Data</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
(() => {
  const modal = document.getElementById('socialModal');
  const openBtn = document.querySelector('[data-open-social-modal]');
  const closeButtons = document.querySelectorAll('[data-close-social-modal]');
  if (openBtn && modal) {
    openBtn.addEventListener('click', () => { modal.classList.add('is-open'); });
  }
  closeButtons.forEach((btn) => btn.addEventListener('click', () => { window.location.href = '<?php echo e(route('social-media')); ?>'; }));
  if (modal) {
    modal.addEventListener('click', (event) => {
      if (event.target === modal) {
        window.location.href = '<?php echo e(route('social-media')); ?>';
      }
    });
  }
})();
</script>
