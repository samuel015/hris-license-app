<?php
$employees = $reimbursementEmployees ?? [];
$categories = $reimbursementCategories ?? [];
$today = date('Y-m-d');
?>
<style>
.reimb-form-shell{display:flex;flex-direction:column;gap:22px}
.reimb-form-top{display:flex;align-items:center;justify-content:space-between;gap:16px;background:#fff;border:1px solid #e8eef6;border-radius:28px;padding:14px 22px;box-shadow:0 14px 28px rgba(15,23,42,.05)}
.reimb-top-left{display:flex;align-items:center;gap:14px;color:#5d6f88;font-size:14px}
.reimb-top-left a{text-decoration:none;color:#7b8ea8;font-weight:700}
.reimb-top-left strong{font-size:18px;color:#1a2841}
.reimb-save-btn{display:inline-flex;align-items:center;justify-content:center;height:38px;padding:0 22px;border:none;border-radius:14px;background:#6a41ff;color:#fff;font-size:14px;font-weight:800;cursor:pointer;box-shadow:0 12px 22px rgba(106,65,255,.24)}
.reimb-form-grid{display:grid;grid-template-columns:minmax(0,1fr) 280px;gap:18px;align-items:start}
.reimb-panel{background:#fff;border:1px solid #e8eef6;border-radius:26px;box-shadow:0 14px 28px rgba(15,23,42,.05);padding:18px 20px}
.reimb-panel-title{display:flex;align-items:center;gap:10px;margin:0 0 18px;font-size:11px;font-weight:900;letter-spacing:.16em;text-transform:uppercase;color:#9aa9be}
.reimb-panel-title:before{content:"";width:3px;height:18px;border-radius:999px;background:#6a41ff}
.reimb-panel-title.green:before{background:#12c57d}
.reimb-panel-title.blue:before{background:#15a3ff}
.reimb-field-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.reimb-field{display:flex;flex-direction:column;gap:8px}
.reimb-field label{font-size:11px;font-weight:900;letter-spacing:.16em;text-transform:uppercase;color:#90a0ba}
.reimb-input,.reimb-select,.reimb-textarea{width:100%;box-sizing:border-box;border:1px solid #dfe7f2;border-radius:15px;background:#f9fbff;padding:0 14px;font-size:14px;color:#24364d;outline:none}
.reimb-input,.reimb-select{height:42px}
.reimb-textarea{height:120px;padding:14px;resize:vertical}
.reimb-partner-box{min-height:150px;border:1px solid #e5edf6;border-radius:18px;padding:14px;background:#fbfcff;display:flex;flex-direction:column;gap:10px}
.reimb-partner-empty{margin:auto;text-align:center;font-size:14px;color:#a4b2c8;font-weight:700}
.reimb-partner-actions{display:flex;justify-content:flex-end}
.reimb-partner-add{display:inline-flex;align-items:center;justify-content:center;gap:6px;height:32px;padding:0 14px;border-radius:999px;border:1px solid #8ee6bf;background:#f0fff7;color:#0dac6a;font-size:12px;font-weight:800;cursor:pointer}
.reimb-partner-row{display:grid;grid-template-columns:1fr auto;gap:8px}
.reimb-partner-row button{height:42px;border:none;border-radius:14px;background:#ffecef;color:#f14f72;font-size:18px;cursor:pointer;width:42px}
.reimb-calc-stack{display:flex;flex-direction:column;gap:14px}
.reimb-calc-metric{display:flex;align-items:center;justify-content:space-between;font-size:14px;color:#60748f}
.reimb-calc-metric strong{font-size:16px;color:#14243f}
.reimb-calc-metric.total strong{color:#6a41ff;font-size:18px}
.reimb-upload{border:2px dashed #dbe6f4;border-radius:18px;background:#fcfdff;padding:18px;text-align:center;cursor:pointer}
.reimb-upload input{display:none}
.reimb-upload-icon{width:44px;height:44px;border-radius:14px;margin:0 auto 10px;background:#f5f7fb;display:flex;align-items:center;justify-content:center;color:#9cadc2}
.reimb-upload-icon svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:2}
.reimb-upload strong{display:block;color:#465b78;font-size:13px;margin-bottom:4px}
.reimb-upload span{display:block;font-size:12px;color:#9fb0c6}
.reimb-flash .alert{margin:0}
@media (max-width:980px){.reimb-form-grid{grid-template-columns:1fr}.reimb-field-grid{grid-template-columns:1fr}.reimb-form-top{align-items:flex-start;flex-direction:column}.reimb-save-btn{width:100%}}
</style>

<div class="reimb-form-shell">
  <div class="reimb-form-top">
    <div class="reimb-top-left">
      <a href="index.php?route=reimbursements">Kembali</a>
      <span>|</span>
      <strong>Reimbursement Baru</strong>
    </div>
    <button type="submit" form="reimbursement-form" class="reimb-save-btn">Simpan</button>
  </div>

  <div class="reimb-flash">
    <?php if ($message = flash('error')): ?><div class="alert alert-error"><?php echo e($message); ?></div><?php endif; ?>
  </div>

  <form id="reimbursement-form" method="post" action="index.php?route=reimbursements/save" enctype="multipart/form-data" class="reimb-form-grid">
    <div style="display:flex;flex-direction:column;gap:18px;min-width:0;">
      <div class="reimb-panel">
        <p class="reimb-panel-title">Informasi Dasar</p>
        <div class="reimb-field-grid">
          <div class="reimb-field">
            <label>Tanggal</label>
            <input class="reimb-input" type="date" name="reimbursement_date" value="<?php echo e($today); ?>" required>
          </div>
          <div class="reimb-field">
            <label>Nama Karyawan</label>
            <select class="reimb-select" name="employee_id" required>
              <option value="">Pilih karyawan...</option>
              <?php foreach ($employees as $employee): ?>
                <option value="<?php echo e((string) ($employee['id'] ?? '')); ?>"><?php echo e($employee['name'] ?? '-'); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="reimb-field">
            <label>Kategori</label>
            <select class="reimb-select" name="category_name" required>
              <option value="">Pilih kategori...</option>
              <?php foreach ($categories as $category): ?>
                <option value="<?php echo e((string) $category); ?>"><?php echo e((string) $category); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="reimb-field">
            <label>Event / Keterangan</label>
            <input class="reimb-input" type="text" name="event_name" placeholder="Nama event atau keterangan...">
          </div>
        </div>
      </div>

      <div class="reimb-panel">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
          <p class="reimb-panel-title green" style="margin-bottom:0;">Partner &amp; Peserta</p>
          <button type="button" class="reimb-partner-add" data-add-partner>+ Tambah Partner</button>
        </div>
        <div class="reimb-partner-box" data-partner-box>
          <div class="reimb-partner-empty" data-partner-empty>Belum ada partner ditambahkan</div>
        </div>
      </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:18px;min-width:0;">
      <div class="reimb-panel">
        <p class="reimb-panel-title">Kalkulasi</p>
        <div class="reimb-calc-stack">
          <div class="reimb-field">
            <label>Jumlah / Unit</label>
            <input class="reimb-input" type="number" min="0" step="1" value="0" name="amount_per_unit" data-amount>
          </div>
          <div class="reimb-field">
            <label>Qty</label>
            <input class="reimb-input" type="number" min="1" step="1" value="1" name="qty" data-qty>
          </div>
          <div class="reimb-calc-metric"><span>Total</span><strong data-total>Rp 0</strong></div>
          <div class="reimb-calc-metric"><span>Fee Partner</span><strong style="color:#ff546a;" data-fee>- Rp 0</strong></div>
          <div class="reimb-calc-metric total"><span>Sisa</span><strong data-remaining>Rp 0</strong></div>
        </div>
      </div>

      <div class="reimb-panel">
        <p class="reimb-panel-title blue">Lampiran Bukti</p>
        <label class="reimb-upload">
          <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png" data-upload-input>
          <div class="reimb-upload-icon">
            <svg viewBox="0 0 24 24"><path d="M12 16V4"></path><path d="m7 9 5-5 5 5"></path><path d="M20 16.5a4.5 4.5 0 0 1-1.2 3.1A4.5 4.5 0 0 1 15.5 21h-7A4.5 4.5 0 0 1 4 16.5"></path></svg>
          </div>
          <strong data-upload-label>Klik untuk upload</strong>
          <span>PDF, JPG, PNG - maks 5MB</span>
        </label>
      </div>

      <div class="reimb-panel">
        <div class="reimb-field">
          <label>Catatan Tambahan</label>
          <textarea class="reimb-textarea" name="notes" placeholder="Tuliskan informasi tambahan reimbursement..."></textarea>
        </div>
      </div>
    </div>
  </form>
</div>

<script>
(function(){
  var box = document.querySelector('[data-partner-box]');
  var empty = document.querySelector('[data-partner-empty]');
  var addBtn = document.querySelector('[data-add-partner]');
  function refreshEmpty(){
    var hasRows = box.querySelectorAll('.reimb-partner-row').length > 0;
    empty.style.display = hasRows ? 'none' : 'block';
  }
  function addRow(value){
    var row = document.createElement('div');
    row.className = 'reimb-partner-row';
    row.innerHTML = '<input class="reimb-input" type="text" name="partners[]" placeholder="Nama partner / peserta" value="">' +
                    '<button type="button" aria-label="Hapus">&times;</button>';
    row.querySelector('input').value = value || '';
    row.querySelector('button').addEventListener('click', function(){ row.remove(); refreshEmpty(); updateCalc(); });
    box.appendChild(row);
    refreshEmpty();
    updateCalc();
  }
  if (addBtn) {
    addBtn.addEventListener('click', function(){ addRow(''); });
  }

  var amountInput = document.querySelector('[data-amount]');
  var qtyInput = document.querySelector('[data-qty]');
  var totalEl = document.querySelector('[data-total]');
  var feeEl = document.querySelector('[data-fee]');
  var remainingEl = document.querySelector('[data-remaining]');
  function formatRp(n){
    return 'Rp ' + (n || 0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }
  function updateCalc(){
    var amount = parseInt(amountInput && amountInput.value ? amountInput.value : '0', 10) || 0;
    var qty = parseInt(qtyInput && qtyInput.value ? qtyInput.value : '1', 10) || 1;
    var total = amount * qty;
    var partnerCount = box.querySelectorAll('.reimb-partner-row').length;
    var fee = 0;
    var remaining = total - fee;
    totalEl.textContent = formatRp(total);
    feeEl.textContent = '- ' + formatRp(fee);
    remainingEl.textContent = formatRp(remaining);
  }
  if (amountInput) amountInput.addEventListener('input', updateCalc);
  if (qtyInput) qtyInput.addEventListener('input', updateCalc);
  updateCalc();
  refreshEmpty();

  var uploadInput = document.querySelector('[data-upload-input]');
  var uploadLabel = document.querySelector('[data-upload-label]');
  if (uploadInput) {
    uploadInput.addEventListener('change', function(){
      uploadLabel.textContent = uploadInput.files && uploadInput.files[0] ? uploadInput.files[0].name : 'Klik untuk upload';
    });
  }
})();
</script>
