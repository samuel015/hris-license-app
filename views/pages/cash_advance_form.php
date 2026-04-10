<?php
$employees = $cashAdvanceEmployees ?? [];
$today = date('Y-m-d');
?>
<style>
.kasbon-form-shell{display:flex;flex-direction:column;gap:22px;max-width:860px}
.kasbon-form-head{display:flex;align-items:center;justify-content:space-between;gap:16px}
.kasbon-form-head h1{margin:0;font-size:20px;font-weight:900;letter-spacing:-.03em;color:#17253d}
.kasbon-back{display:inline-flex;align-items:center;justify-content:center;min-width:72px;height:42px;padding:0 18px;border-radius:16px;background:#ff2e63;color:#fff;text-decoration:none;font-size:14px;font-weight:800;box-shadow:0 10px 24px rgba(255,46,99,.18)}
.kasbon-form-card{background:#fff;border:1px solid #e8eef6;border-radius:30px;box-shadow:0 16px 30px rgba(15,23,42,.06);padding:28px 30px}
.kasbon-form{display:flex;flex-direction:column;gap:18px}
.kasbon-field{display:flex;flex-direction:column;gap:8px}
.kasbon-field label{font-size:11px;font-weight:900;letter-spacing:.22em;text-transform:uppercase;color:#90a1bb}
.kasbon-input,.kasbon-textarea,.kasbon-select{width:100%;height:52px;border:1px solid #dfe7f2;border-radius:16px;background:#f8fbff;padding:0 16px;font-size:15px;color:#243650;outline:none;box-sizing:border-box}
.kasbon-textarea{height:92px;padding:14px 16px;resize:vertical}
.kasbon-amount{position:relative}
.kasbon-amount span{position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:15px;font-weight:800;color:#8394ad}
.kasbon-amount input{padding-left:42px}
.kasbon-submit{height:48px;border:none;border-radius:18px;background:#2f5b82;color:#fff;font-size:18px;font-weight:800;cursor:pointer;box-shadow:0 12px 24px rgba(47,91,130,.2)}
@media (max-width:700px){.kasbon-form-card{padding:22px 18px}.kasbon-form-head{align-items:flex-start;flex-direction:column}.kasbon-back{width:100%}}
</style>

<div class="kasbon-form-shell">
  <div class="kasbon-form-head">
    <h1>Tambah Data Kasbon</h1>
    <a class="kasbon-back" href="index.php?route=cash-advance">Back</a>
  </div>

  <?php if ($message = flash('error')): ?><div class="alert alert-error"><?php echo e($message); ?></div><?php endif; ?>

  <div class="kasbon-form-card">
    <form class="kasbon-form" method="post" action="index.php?route=cash-advance/save">
      <div class="kasbon-field">
        <label>Nama Pegawai</label>
        <select class="kasbon-select" name="employee_id" required>
          <option value="">Pilih Pegawai</option>
          <?php foreach ($employees as $employee): ?>
            <option value="<?php echo e((string) ($employee['id'] ?? '')); ?>"><?php echo e($employee['name'] ?? '-'); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="kasbon-field">
        <label>Tanggal</label>
        <input class="kasbon-input" type="date" name="advance_date" value="<?php echo e($today); ?>" required>
      </div>

      <div class="kasbon-field">
        <label>Nominal</label>
        <div class="kasbon-amount">
          <span>Rp</span>
          <input class="kasbon-input" type="number" min="0" step="1" name="amount" value="0" required>
        </div>
      </div>

      <div class="kasbon-field">
        <label>Keperluan</label>
        <textarea class="kasbon-textarea" name="purpose_text" placeholder="Tulis alasan kasbon..."></textarea>
      </div>

      <button class="kasbon-submit" type="submit">Submit</button>
    </form>
  </div>
</div>
