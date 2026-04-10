<?php $financeRequestEmployees = $financeRequestEmployees ?? []; ?>
<style>
.finance-request-form-page{max-width:1220px;margin:0 auto;padding:26px 8px 36px;color:#21324b}
.finance-request-form-header{background:#fff;border:1px solid #e6edf5;border-radius:28px;padding:18px 26px;display:flex;align-items:center;justify-content:space-between;gap:18px;box-shadow:0 10px 30px rgba(27,39,94,.04)}
.finance-request-form-header-left{display:flex;align-items:center;gap:16px;min-width:0}
.finance-request-form-header a{display:inline-flex;align-items:center;gap:8px;color:#6c7a95;text-decoration:none;font-weight:700}
.finance-request-form-divider{width:1px;height:18px;background:#e7edf4}
.finance-request-form-title{font-size:18px;font-weight:900;color:#25354f}
.finance-request-form-save{display:inline-flex;align-items:center;justify-content:center;height:44px;min-width:104px;padding:0 22px;border:none;border-radius:16px;background:#6b43ff;color:#fff;font-size:15px;font-weight:800;box-shadow:0 18px 28px rgba(107,67,255,.18);cursor:pointer}
.finance-request-form-grid{margin-top:24px;display:grid;grid-template-columns:minmax(0,1.5fr) 300px;gap:18px}
.finance-request-panel{background:#fff;border:1px solid #e6edf5;border-radius:28px;padding:24px 28px;box-shadow:0 10px 30px rgba(27,39,94,.04)}
.finance-request-section-label{display:flex;align-items:center;gap:10px;margin:0 0 16px;font-size:11px;font-weight:900;letter-spacing:.16em;text-transform:uppercase;color:#a2b0c9}
.finance-request-section-label::before{content:"";display:block;width:3px;height:16px;border-radius:999px;background:#6b43ff}
.finance-request-form-two{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.finance-request-field{display:flex;flex-direction:column;gap:8px;margin-bottom:16px}
.finance-request-field label{font-size:11px;font-weight:900;letter-spacing:.16em;text-transform:uppercase;color:#a2b0c9}
.finance-request-field input,.finance-request-field select,.finance-request-field textarea{width:100%;height:48px;border:1px solid #dce6f1;border-radius:16px;padding:0 16px;background:#fdfefe;color:#24364f;font-size:14px;outline:none}
.finance-request-field textarea{height:132px;padding-top:14px;resize:vertical}
.finance-request-side-total{font-size:12px;color:#8191ab}
.finance-request-side-row{display:flex;align-items:center;justify-content:space-between;margin-top:14px;font-size:15px;color:#314567}
.finance-request-side-row strong{font-size:16px;color:#17263d}
.finance-request-side-final{margin-top:18px;padding-top:16px;border-top:1px solid #edf2f7;display:flex;align-items:center;justify-content:space-between;font-size:18px;font-weight:900;color:#6b43ff}
@media (max-width: 960px){.finance-request-form-grid{grid-template-columns:1fr}.finance-request-form-two{grid-template-columns:1fr}}
</style>

<div class="finance-request-form-page">
    <form method="post" action="<?php echo e(route_url('finance-requests/save')); ?>" id="financeRequestForm">
        <div class="finance-request-form-header">
            <div class="finance-request-form-header-left">
                <a href="<?php echo e(route_url('finance-requests')); ?>">&larr; Kembali</a>
                <div class="finance-request-form-divider"></div>
                <div class="finance-request-form-title">Buat Pengajuan Baru</div>
            </div>
            <button class="finance-request-form-save" type="submit">Simpan</button>
        </div>

        <div class="finance-request-form-grid">
            <div>
                <div class="finance-request-panel">
                    <div class="finance-request-section-label">Informasi Dasar</div>
                    <div class="finance-request-form-two">
                        <div class="finance-request-field">
                            <label>Tanggal</label>
                            <input type="date" name="request_date" value="<?php echo e(date('Y-m-d')); ?>">
                        </div>
                        <div class="finance-request-field">
                            <label>Nama Karyawan</label>
                            <select name="employee_id" id="financeEmployeeSelect">
                                <?php foreach ($financeRequestEmployees as $employee): ?>
                                    <option value="<?php echo e((string) ($employee['id'] ?? 0)); ?>" data-name="<?php echo e($employee['employee_name'] ?? ''); ?>"><?php echo e($employee['employee_name'] ?? '-'); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="hidden" name="employee_name" id="financeEmployeeName" value="<?php echo e($financeRequestEmployees[0]['employee_name'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="finance-request-form-two">
                        <div class="finance-request-field">
                            <label>Nomor Pengajuan</label>
                            <input type="text" name="request_number" value="PK-<?php echo e(date('Ymd')); ?>-<?php echo e(strtoupper(substr(bin2hex(random_bytes(3)),0,6))); ?>">
                        </div>
                        <div class="finance-request-field">
                            <label>Status</label>
                            <select name="status">
                                <option>Diajukan</option>
                                <option>Review</option>
                                <option>Disetujui</option>
                                <option>Ditolak</option>
                            </select>
                        </div>
                    </div>
                    <div class="finance-request-form-two">
                        <div class="finance-request-field">
                            <label>Item Pengajuan</label>
                            <input type="text" name="item_name" placeholder="Masukkan item atau keperluan pengajuan">
                        </div>
                        <div class="finance-request-field">
                            <label>Jumlah Item</label>
                            <input type="number" min="1" name="items_count" id="financeItemsCount" value="1">
                        </div>
                    </div>
                    <div class="finance-request-field">
                        <label>Catatan / Keterangan</label>
                        <textarea name="notes" placeholder="Tulis keterangan pengajuan keuangan..."></textarea>
                    </div>
                </div>
            </div>
            <div>
                <div class="finance-request-panel">
                    <div class="finance-request-section-label">Kalkulasi</div>
                    <div class="finance-request-field">
                        <label>Nominal per Item</label>
                        <input type="number" min="0" step="0.01" name="unit_amount" id="financeUnitAmount" value="0">
                    </div>
                    <div class="finance-request-side-total">Total akan dihitung otomatis berdasarkan jumlah item dan nominal per item.</div>
                    <div class="finance-request-side-row"><span>Jumlah Item</span><strong id="financeItemsPreview">1</strong></div>
                    <div class="finance-request-side-row"><span>Nominal / Item</span><strong id="financeUnitPreview">Rp 0</strong></div>
                    <div class="finance-request-side-final"><span>Total</span><span id="financeTotalPreview">Rp 0</span></div>
                    <input type="hidden" name="total_amount" id="financeTotalInput" value="0">
                </div>
            </div>
        </div>
    </form>
</div>

<script>
(function(){
  const select = document.getElementById('financeEmployeeSelect');
  const employeeName = document.getElementById('financeEmployeeName');
  const items = document.getElementById('financeItemsCount');
  const unit = document.getElementById('financeUnitAmount');
  const itemsPreview = document.getElementById('financeItemsPreview');
  const unitPreview = document.getElementById('financeUnitPreview');
  const totalPreview = document.getElementById('financeTotalPreview');
  const totalInput = document.getElementById('financeTotalInput');
  function formatRupiah(v){ return 'Rp ' + Number(v || 0).toLocaleString('id-ID'); }
  function syncEmployee(){ const option = select.options[select.selectedIndex]; employeeName.value = option ? (option.dataset.name || option.text) : ''; }
  function syncTotal(){ const qty = Math.max(1, parseInt(items.value || '1', 10)); const amount = Math.max(0, parseFloat(unit.value || '0')); const total = qty * amount; itemsPreview.textContent = qty; unitPreview.textContent = formatRupiah(amount); totalPreview.textContent = formatRupiah(total); totalInput.value = total.toFixed(2); }
  if(select){ select.addEventListener('change', syncEmployee); syncEmployee(); }
  if(items){ items.addEventListener('input', syncTotal); }
  if(unit){ unit.addEventListener('input', syncTotal); }
  syncTotal();
})();
</script>
