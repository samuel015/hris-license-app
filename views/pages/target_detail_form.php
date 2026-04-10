<style>
.tdf-wrap{padding:24px 26px 36px;display:flex;flex-direction:column;gap:22px}
.tdf-head{display:flex;align-items:flex-start;gap:16px}.tdf-back-circle{width:34px;height:34px;border-radius:999px;border:1px solid #dce4ef;background:#fff;display:grid;place-items:center;text-decoration:none;color:#96a4bc;box-shadow:0 8px 18px rgba(20,36,76,.06)}
.tdf-back-circle svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2.1}.tdf-head-copy h1{margin:0;font-size:22px;color:#0f1f3f;letter-spacing:-.03em}.tdf-head-copy p{margin:4px 0 0;font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#97a7c3}
.tdf-grid{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(300px,.65fr);gap:24px;align-items:start}.tdf-card{background:#fff;border:1px solid #e8eef7;border-radius:28px;box-shadow:0 14px 36px rgba(18,34,74,.06)}
.tdf-left{padding:24px 24px 28px}.tdf-section-title{display:flex;align-items:center;gap:10px;margin-bottom:18px;font-size:16px;font-weight:900;letter-spacing:.08em;color:#111f3f;text-transform:uppercase}.tdf-section-title small{font-size:12px;font-weight:800;letter-spacing:.16em;color:#96a5bf}.tdf-dot{width:24px;height:24px;border-radius:10px;background:#eef1ff;color:#655bff;display:grid;place-items:center;font-weight:900}
.tdf-grid-2{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.tdf-field{display:flex;flex-direction:column;gap:8px}.tdf-label{font-size:10px;font-weight:800;letter-spacing:.18em;text-transform:uppercase;color:#97a5bf}.tdf-input,.tdf-select,.tdf-text{width:100%;height:44px;border:1px solid #dae3ef;border-radius:16px;background:#f9fbfd;padding:0 14px;font-size:14px;color:#203150;box-sizing:border-box;outline:none}.tdf-text{height:78px;padding:14px;resize:none}
.tdf-right{display:flex;flex-direction:column;gap:22px}.tdf-panel-dark{background:linear-gradient(180deg,#0b1738,#081229);border-radius:28px;padding:24px 24px 22px;color:#fff;box-shadow:0 20px 38px rgba(8,19,47,.24)}.tdf-panel-dark .tdf-label{color:#8190af}.tdf-panel-dark .tdf-input{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.1);color:#fff}
.tdf-panel-light{padding:22px 24px}.tdf-mini-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.tdf-submit{width:100%;height:42px;border:none;border-radius:18px;background:linear-gradient(90deg,#5b48ff,#4a34ef);color:#fff;font-weight:900;font-size:18px;box-shadow:0 16px 30px rgba(86,68,255,.24)}
@media (max-width:980px){.tdf-wrap{padding:18px 14px 26px}.tdf-grid,.tdf-grid-2,.tdf-mini-grid{grid-template-columns:1fr}.tdf-left,.tdf-panel-light,.tdf-panel-dark{padding:20px 18px}}
</style>
<?php $employeeOptions = $performanceTargetEmployees ?? []; $masterOptions = $targetMasterOptions ?? []; ?>
<div class="tdf-wrap">
  <div class="tdf-head">
    <a class="tdf-back-circle" href="index.php?route=target-detail" aria-label="Kembali">
      <svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"></path></svg>
    </a>
    <div class="tdf-head-copy">
      <h1>Tambah Detail Target</h1>
      <p>Manajemen pencapaian & evaluasi pegawai</p>
    </div>
  </div>

  <form method="post" action="index.php?route=target-detail/save" class="tdf-grid" id="target-detail-form">
    <section class="tdf-card tdf-left">
      <div class="tdf-section-title"><span class="tdf-dot">∿</span> Informasi Utama</div>
      <div class="tdf-grid-2">
        <div class="tdf-field">
          <label class="tdf-label" for="td-employee">Pilih Pegawai</label>
          <select class="tdf-select" id="td-employee" name="employee_name" required>
            <option value="">Pilih Pegawai...</option>
            <?php foreach ($employeeOptions as $employee): ?>
              <option value="<?php echo e((string)($employee['name'] ?? '')); ?>" data-job="<?php echo e((string)($employee['job_title'] ?? '')); ?>"><?php echo e((string)($employee['name'] ?? '')); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="tdf-field">
          <label class="tdf-label" for="td-master">Master Target</label>
          <select class="tdf-select" id="td-master" name="target_number" required>
            <option value="">Pilih Master Target...</option>
            <?php foreach ($masterOptions as $master): ?>
              <option value="<?php echo e((string)($master['target_number'] ?? '')); ?>" data-team-bonus="<?php echo e((string)($master['team_bonus'] ?? 0)); ?>" data-jackpot="<?php echo e((string)($master['jackpot_value'] ?? 0)); ?>" data-start="<?php echo e((string)($master['start_date'] ?? '')); ?>" data-end="<?php echo e((string)($master['end_date'] ?? '')); ?>"><?php echo e((string)($master['target_number'] ?? '')); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="tdf-field">
          <label class="tdf-label" for="td-job">Jabatan</label>
          <select class="tdf-select" id="td-job" name="job_title">
            <option value="">Pilih Jabatan...</option>
            <?php foreach ($employeeOptions as $employee): $job = trim((string)($employee['job_title'] ?? '')); if ($job === '') continue; ?>
              <option value="<?php echo e($job); ?>"><?php echo e($job); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="tdf-field">
          <label class="tdf-label" for="td-title">Judul Target</label>
          <input class="tdf-input" id="td-title" type="text" name="target_title" placeholder="Masukkan judul...">
        </div>
        <div class="tdf-field">
          <label class="tdf-label" for="td-personal">Target Pribadi</label>
          <input class="tdf-input" id="td-personal" type="number" min="0" step="0.01" name="personal_target" value="0">
        </div>
        <div class="tdf-field">
          <label class="tdf-label" for="td-sales">Jumlah Penjualan</label>
          <input class="tdf-input" id="td-sales" type="number" min="0" step="0.01" name="sales_amount" value="0">
        </div>
      </div>
      <div class="tdf-field" style="margin-top:16px">
        <label class="tdf-label" for="td-notes">Keterangan</label>
        <textarea class="tdf-text" id="td-notes" name="notes"></textarea>
      </div>
      <input type="hidden" name="start_date" id="td-start-hidden" value="">
      <input type="hidden" name="end_date" id="td-end-hidden" value="">
    </section>

    <aside class="tdf-right">
      <section class="tdf-panel-dark">
        <div class="tdf-section-title" style="color:#fff;margin-bottom:18px"><span class="tdf-dot" style="background:rgba(255,255,255,.12);color:#95a1ff">✣</span> Rewards & Penilaian</div>
        <div class="tdf-field">
          <label class="tdf-label" for="td-bonus-personal">Bonus Pribadi (P)</label>
          <input class="tdf-input" id="td-bonus-personal" type="number" min="0" step="0.01" name="bonus_personal" value="0">
        </div>
        <div class="tdf-field" style="margin-top:14px">
          <label class="tdf-label" for="td-bonus-team">Bonus Team (T)</label>
          <input class="tdf-input" id="td-bonus-team" type="number" min="0" step="0.01" name="bonus_team" value="0">
        </div>
        <div class="tdf-field" style="margin-top:14px">
          <label class="tdf-label" for="td-bonus-jackpot">Bonus Jackpot (J)</label>
          <input class="tdf-input" id="td-bonus-jackpot" type="number" min="0" step="0.01" name="bonus_jackpot" value="0">
        </div>
      </section>

      <section class="tdf-card tdf-panel-light">
        <div class="tdf-mini-grid">
          <div class="tdf-field">
            <label class="tdf-label" for="td-grade">Nilai</label>
            <select class="tdf-select" id="td-grade" name="grade_value">
              <option value="A">A</option>
              <option value="B">B</option>
              <option value="C">C</option>
              <option value="P" selected>P</option>
            </select>
          </div>
          <div class="tdf-field">
            <label class="tdf-label" for="td-achieved">Capai (%)</label>
            <input class="tdf-input" id="td-achieved" type="text" value="0" readonly>
          </div>
        </div>
      </section>

      <button class="tdf-submit" type="submit">Publish Detail Target</button>
    </aside>
  </form>
</div>
<script>
(function(){
  const employeeSelect = document.getElementById('td-employee');
  const jobSelect = document.getElementById('td-job');
  const masterSelect = document.getElementById('td-master');
  const personalInput = document.getElementById('td-personal');
  const salesInput = document.getElementById('td-sales');
  const achievedInput = document.getElementById('td-achieved');
  const teamBonusInput = document.getElementById('td-bonus-team');
  const jackpotInput = document.getElementById('td-bonus-jackpot');
  const startHidden = document.getElementById('td-start-hidden');
  const endHidden = document.getElementById('td-end-hidden');

  function computeAchieved(){
    const target = parseFloat(personalInput.value || '0');
    const sales = parseFloat(salesInput.value || '0');
    const value = target > 0 ? (sales/target)*100 : 0;
    achievedInput.value = value.toFixed(2).replace(/\.00$/, '');
  }
  employeeSelect?.addEventListener('change', function(){
    const opt = employeeSelect.options[employeeSelect.selectedIndex];
    const job = opt ? (opt.getAttribute('data-job') || '') : '';
    if (job) jobSelect.value = job;
  });
  masterSelect?.addEventListener('change', function(){
    const opt = masterSelect.options[masterSelect.selectedIndex];
    if (!opt) return;
    teamBonusInput.value = opt.getAttribute('data-team-bonus') || '0';
    jackpotInput.value = opt.getAttribute('data-jackpot') || '0';
    startHidden.value = opt.getAttribute('data-start') || '';
    endHidden.value = opt.getAttribute('data-end') || '';
  });
  personalInput?.addEventListener('input', computeAchieved);
  salesInput?.addEventListener('input', computeAchieved);
  computeAchieved();
})();
</script>
