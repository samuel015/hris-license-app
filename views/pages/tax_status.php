<?php
$rows = $taxStatusRows ?? [];
$search = $taxStatusSearch ?? '';
$editRow = $taxStatusEditRow ?? null;
$openModal = !empty($taxStatusOpenModal);
$formAction = route_url('tax-status/save');
$deleteAction = route_url('tax-status/delete');
$baseUrl = route_url('tax-status');
$isEditing = is_array($editRow) && !empty($editRow['id']);
$formValues = [
    'id' => $isEditing ? (int) ($editRow['id'] ?? 0) : 0,
    'status_name' => $isEditing ? (string) ($editRow['status_name'] ?? '') : '',
    'ptkp_value' => $isEditing ? (string) ($editRow['ptkp_value'] ?? '') : '',
    'status_label' => $isEditing ? (string) ($editRow['status_label'] ?? 'Aktif') : 'Aktif',
];
?>
<style>
.tax-status-page{display:grid;gap:18px;max-width:1280px;padding:8px 2px 0}.tax-status-head{display:flex;justify-content:space-between;align-items:center;gap:18px;background:#fff;border:1px solid #e8edf5;border-radius:24px;padding:18px 18px;box-shadow:0 14px 30px rgba(18,32,72,.06)}.tax-status-head h1{margin:0;font-size:20px;font-weight:800;letter-spacing:-.02em;color:#18253d}.tax-status-add{height:42px;padding:0 18px;border:none;border-radius:10px;background:#233c67;color:#fff;font-size:13px;font-weight:800;display:inline-flex;align-items:center;gap:8px;cursor:pointer;box-shadow:0 12px 22px rgba(35,60,103,.2)}.tax-status-add svg{width:14px;height:14px;stroke:currentColor;stroke-width:2;fill:none}.tax-status-shell{background:#fff;border:1px solid #e8edf5;border-radius:26px;box-shadow:0 14px 30px rgba(18,32,72,.06);padding:18px 18px 6px}.tax-status-search-bar{position:relative;max-width:620px}.tax-status-search-bar input{width:100%;height:36px;border:1px solid #d8e0eb;border-radius:9px;padding:0 14px;font-size:13px;color:#24324d;background:#fbfcff}.tax-status-search-bar input::placeholder{color:#9aa8bc}.tax-status-table-wrap{overflow-x:auto;padding-top:18px}.tax-status-table{width:100%;min-width:820px;border-collapse:collapse}.tax-status-table th{padding:16px 12px;border-bottom:1px solid #edf2f8;font-size:11px;font-weight:800;color:#7385a2;text-align:left}.tax-status-table td{padding:14px 12px;border-bottom:1px solid #edf2f8;font-size:13px;color:#24324d;vertical-align:middle}.tax-status-table tbody tr:last-child td{border-bottom:none}.tax-status-no{width:56px;color:#74859e;font-weight:700}.tax-status-name{font-weight:700;color:#24324d}.tax-status-money{display:inline-flex;align-items:center;justify-content:center;min-width:96px;height:24px;padding:0 10px;border-radius:7px;background:#eef0ff;color:#5752ff;font-size:12px;font-weight:800}.tax-status-badge{display:inline-flex;align-items:center;justify-content:center;min-width:78px;height:24px;padding:0 10px;border-radius:999px;font-size:11px;font-weight:800}.tax-status-badge.active{background:#e8f7ed;color:#12a46d}.tax-status-badge.inactive{background:#ffe9ee;color:#ff5374}.tax-status-actions{display:flex;align-items:center;gap:10px}.tax-status-icon{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border:1px solid #edf2f8;border-radius:999px;background:#fff;color:#1ac88d;box-shadow:0 8px 16px rgba(18,32,72,.05);cursor:pointer;text-decoration:none}.tax-status-icon.delete{color:#ff6b8f}.tax-status-icon svg{width:14px;height:14px;stroke:currentColor;stroke-width:2;fill:none}.tax-status-empty{padding:42px 18px;text-align:center;color:#8c9bb1}.tax-status-empty strong{display:block;color:#19263c;font-size:16px;margin-bottom:6px}.tax-status-modal{position:fixed;inset:0;display:none;align-items:center;justify-content:center;z-index:80;padding:20px}.tax-status-modal.open{display:flex}.tax-status-modal-backdrop{position:absolute;inset:0;background:rgba(15,23,42,.24);backdrop-filter:blur(2px)}.tax-status-modal-card{position:relative;width:min(100%,380px);background:#fff;border-radius:22px;overflow:hidden;box-shadow:0 28px 60px rgba(15,23,42,.22)}.tax-status-modal-head{padding:18px 18px 14px;border-bottom:1px solid #eef2f8;display:flex;justify-content:space-between;align-items:flex-start;gap:16px}.tax-status-modal-head h2{margin:0 0 4px;font-size:16px;font-weight:800;color:#1c2840}.tax-status-modal-head p{margin:0;font-size:11px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;color:#9aa8bc}.tax-status-modal-close{width:28px;height:28px;border:none;background:none;color:#99a8bd;cursor:pointer;padding:0;display:inline-flex;align-items:center;justify-content:center}.tax-status-modal-close svg{width:16px;height:16px;stroke:currentColor;stroke-width:2;fill:none}.tax-status-modal-form{padding:18px;display:grid;gap:14px}.tax-status-field{display:grid;gap:8px}.tax-status-field label{font-size:11px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;color:#97a6bc}.tax-status-field input,.tax-status-field select{width:100%;height:40px;border:1px solid #e1e8f2;border-radius:18px;background:#f9fbff;padding:0 16px;font-size:13px;color:#24324d}.tax-status-field input::placeholder{color:#a1aec1}.tax-status-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.tax-status-modal-actions{display:flex;justify-content:space-between;align-items:center;padding-top:8px}.tax-status-modal-link{border:none;background:none;color:#5f6f88;font-size:13px;font-weight:700;cursor:pointer;padding:0 8px}.tax-status-modal-submit{min-width:154px;height:44px;border:none;border-radius:18px;background:linear-gradient(135deg,#6557ff 0%,#4a3af0 100%);color:#fff;font-size:13px;font-weight:800;box-shadow:0 16px 28px rgba(85,66,242,.25);cursor:pointer}.tax-status-modal-select-wrap{position:relative}.tax-status-modal-select-wrap:after{content:"";position:absolute;right:18px;top:50%;width:8px;height:8px;border-right:2px solid #8ca0bf;border-bottom:2px solid #8ca0bf;transform:translateY(-70%) rotate(45deg);pointer-events:none}.tax-status-modal-select-wrap select{appearance:none;-webkit-appearance:none;padding-right:40px}.tax-status-search-form{display:block}@media (max-width:900px){.tax-status-page{padding:0}.tax-status-head{flex-direction:column;align-items:stretch}.tax-status-add{width:100%;justify-content:center}}@media (max-width:640px){.tax-status-shell{padding:16px 12px 6px}.tax-status-grid{grid-template-columns:1fr}.tax-status-modal{padding:10px}.tax-status-modal-card{width:100%}.tax-status-modal-submit{min-width:140px}}
</style>
<div class="tax-status-page">
  <div class="tax-status-head">
    <h1>Status Pajak</h1>
    <button type="button" class="tax-status-add" data-tax-status-open>
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
      <span>Tambah</span>
    </button>
  </div>
  <div class="tax-status-shell">
    <form class="tax-status-search-form" method="get" action="<?php echo e($baseUrl); ?>">
      <input type="hidden" name="route" value="tax-status">
      <div class="tax-status-search-bar"><input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Search...."></div>
    </form>
    <div class="tax-status-table-wrap">
      <table class="tax-status-table">
        <thead><tr><th>No.</th><th>Nama Status</th><th>Nilai PTKP</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if ($rows): ?>
          <?php foreach ($rows as $index => $row): ?>
            <tr>
              <td class="tax-status-no"><?php echo e((string)($index+1)); ?>.</td>
              <td class="tax-status-name"><?php echo e($row['status_name'] ?? '-'); ?></td>
              <td><span class="tax-status-money"><?php echo e($row['ptkp_formatted'] ?? 'Rp 0'); ?></span></td>
              <td>
                <div class="tax-status-actions">
                  <a href="<?php echo e($baseUrl); ?>?edit=<?php echo e((string)($row['id'] ?? 0)); ?>&modal=edit" class="tax-status-icon" aria-label="Edit">
                    <svg viewBox="0 0 24 24"><path d="M4 20h4l10-10-4-4L4 16v4Z"></path><path d="m13 7 4 4"></path></svg>
                  </a>
                  <form method="post" action="<?php echo e($deleteAction); ?>" onsubmit="return confirm('Hapus status pajak ini?');" style="margin:0">
                    <input type="hidden" name="id" value="<?php echo e((string)($row['id'] ?? 0)); ?>">
                    <button type="submit" class="tax-status-icon delete" aria-label="Hapus">
                      <svg viewBox="0 0 24 24"><path d="M4 7h16"></path><path d="M9 7V5h6v2"></path><path d="M8 7v12"></path><path d="M16 7v12"></path><path d="M6 7l1 13h10l1-13"></path></svg>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="4" class="tax-status-empty"><strong>Belum ada status pajak.</strong>Tambahkan status pajak baru menggunakan tombol Tambah.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="tax-status-modal<?php echo $openModal ? ' open' : ''; ?>" data-tax-status-modal>
  <div class="tax-status-modal-backdrop" data-tax-status-close></div>
  <div class="tax-status-modal-card">
    <div class="tax-status-modal-head">
      <div>
        <h2><?php echo $isEditing ? 'Edit Kategori' : 'Tambah Status Pajak'; ?></h2>
        <p>Informasi Reimbursement</p>
      </div>
      <button type="button" class="tax-status-modal-close" data-tax-status-close><svg viewBox="0 0 24 24"><path d="m6 6 12 12"></path><path d="m18 6-12 12"></path></svg></button>
    </div>
    <form class="tax-status-modal-form" method="post" action="<?php echo e($formAction); ?>">
      <input type="hidden" name="id" value="<?php echo e((string)$formValues['id']); ?>">
      <div class="tax-status-field">
        <label>Nama Status</label>
        <input type="text" name="status_name" placeholder="Contoh: TK/0" value="<?php echo e($formValues['status_name']); ?>" required>
      </div>
      <div class="tax-status-grid">
        <div class="tax-status-field">
          <label>Nilai PTKP</label>
          <input type="text" name="ptkp_value" placeholder="Contoh: 54000000" value="<?php echo e($formValues['ptkp_value']); ?>" required>
        </div>
        <div class="tax-status-field">
          <label>Status</label>
          <div class="tax-status-modal-select-wrap">
            <select name="status_label">
              <option value="Aktif" <?php echo ($formValues['status_label'] === 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
              <option value="Non-Aktif" <?php echo ($formValues['status_label'] === 'Non-Aktif') ? 'selected' : ''; ?>>Non-Aktif</option>
            </select>
          </div>
        </div>
      </div>
      <div class="tax-status-modal-actions">
        <button type="button" class="tax-status-modal-link" data-tax-status-close>Batal</button>
        <button type="submit" class="tax-status-modal-submit"><?php echo $isEditing ? 'Simpan Kategori' : 'Simpan Data'; ?></button>
      </div>
    </form>
  </div>
</div>
<script>
(function(){
  var modal=document.querySelector('[data-tax-status-modal]'); if(!modal) return;
  document.querySelectorAll('[data-tax-status-open]').forEach(function(btn){btn.addEventListener('click',function(){modal.classList.add('open');});});
  document.querySelectorAll('[data-tax-status-close]').forEach(function(btn){btn.addEventListener('click',function(){modal.classList.remove('open'); if (window.location.search.indexOf('modal=') !== -1 || window.location.search.indexOf('edit=') !== -1) { window.location.href = <?php echo json_encode($baseUrl); ?>; }});});
})();
</script>
