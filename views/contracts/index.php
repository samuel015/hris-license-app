<?php
$rows = $rows ?? [];
$stats = $stats ?? ['total' => count($rows), 'aktif' => 0, 'akan_berakhir' => 0, 'habis' => 0];
$employees = $employees ?? [];

if (!function_exists('kontrak_format_date')) {
    function kontrak_format_date($value)
    {
        if (empty($value)) {
            return '-';
        }
        $time = strtotime((string) $value);
        if (!$time) {
            return (string) $value;
        }
        return date('d M Y', $time);
    }
}
?>
<div class="kontrak-page">
    <div class="kontrak-header">
        <div class="kontrak-heading">
            <h1>Kontrak Kerja</h1>
            <p>Manage and track employee employment contracts.</p>
        </div>
        <div class="kontrak-header-actions">
            <a class="kontrak-action-btn" href="index.php?route=contracts/export">
                <span class="kontrak-action-icon success"><?php echo nav_icon('report'); ?></span>
                <span>Export Excel</span>
            </a>
            <button class="kontrak-add-btn" type="button" data-open-contract-modal>
                <svg viewBox="0 0 24 24"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
                <span>Tambah Kontrak</span>
            </button>
        </div>
    </div>

    <div class="kontrak-kpi-grid">
        <div class="kontrak-kpi-card">
            <div class="kontrak-kpi-icon purple"><?php echo nav_icon('contract'); ?></div>
            <div class="kontrak-kpi-meta"><span>Total Kontrak</span><strong><?php echo e((string) $stats['total']); ?></strong></div>
        </div>
        <div class="kontrak-kpi-card">
            <div class="kontrak-kpi-icon green"><?php echo nav_icon('role'); ?></div>
            <div class="kontrak-kpi-meta"><span>Aktif</span><strong><?php echo e((string) $stats['aktif']); ?></strong></div>
        </div>
        <div class="kontrak-kpi-card">
            <div class="kontrak-kpi-icon orange"><?php echo nav_icon('shift'); ?></div>
            <div class="kontrak-kpi-meta"><span>Akan Berakhir</span><strong><?php echo e((string) $stats['akan_berakhir']); ?></strong></div>
        </div>
        <div class="kontrak-kpi-card">
            <div class="kontrak-kpi-icon pink"><?php echo nav_icon('notifications'); ?></div>
            <div class="kontrak-kpi-meta"><span>Habis Kontrak</span><strong><?php echo e((string) $stats['habis']); ?></strong></div>
        </div>
    </div>

    <div class="kontrak-table-card">
        <form class="kontrak-filter-grid" method="get" action="index.php">
            <input type="hidden" name="route" value="contracts">
            <div class="kontrak-filter-item kontrak-search-field">
                <label>Cari Kontrak</label>
                <div class="kontrak-input-shell">
                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
                    <input type="text" name="search" value="<?php echo e($search ?? ''); ?>" placeholder="Jenis kontrak, keterangan...">
                </div>
            </div>
            <div class="kontrak-filter-item">
                <label>Tanggal Mulai</label>
                <div class="kontrak-input-shell date-shell">
                    <svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="15" rx="2"></rect><path d="M8 3v4"></path><path d="M16 3v4"></path><path d="M4 10h16"></path></svg>
                    <input type="date" name="start_date" value="<?php echo e($startDate ?? ''); ?>">
                </div>
            </div>
            <div class="kontrak-filter-item">
                <label>Tanggal Akhir</label>
                <div class="kontrak-input-shell date-shell">
                    <svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="15" rx="2"></rect><path d="M8 3v4"></path><path d="M16 3v4"></path><path d="M4 10h16"></path></svg>
                    <input type="date" name="end_date" value="<?php echo e($endDate ?? ''); ?>">
                </div>
            </div>
            <div class="kontrak-filter-actions">
                <button class="kontrak-filter-submit" type="submit">Terapkan</button>
                <a class="kontrak-clear-link" href="index.php?route=contracts">Clear All</a>
            </div>
            <div class="kontrak-counter">SHOWING <?php echo e((string) count($rows)); ?> OF <?php echo e((string) count($rows)); ?> RECORDS</div>
        </form>

        <div class="kontrak-table-wrap">
            <table class="kontrak-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pegawai / ID</th>
                        <th>Jenis Kontrak</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $index => $row): ?>
                    <?php
                        $status = strtolower((string) ($row['status'] ?? 'aktif'));
                        $statusClass = $status === 'aktif' ? 'active' : ($status === 'habis' ? 'expired' : 'ending');
                        $avatarLetter = strtoupper(substr((string) ($row['employee_name'] ?? 'U'), 0, 1));
                    ?>
                    <tr>
                        <td class="kontrak-number"><?php echo e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?></td>
                        <td>
                            <div class="kontrak-person-cell">
                                <div class="kontrak-avatar"><?php echo e($avatarLetter); ?></div>
                                <div class="kontrak-person-meta">
                                    <strong><?php echo e($row['employee_name'] ?? '-'); ?></strong>
                                    <span><?php echo e(strtoupper((string) ($row['employee_job'] ?? '-'))); ?></span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="kontrak-type-pill"><?php echo e($row['jenis_kontrak'] ?? '-'); ?></span>
                        </td>
                        <td><?php echo e(kontrak_format_date($row['tanggal_mulai'] ?? null)); ?></td>
                        <td><?php echo e(kontrak_format_date($row['tanggal_selesai'] ?? null)); ?></td>
                        <td><span class="kontrak-status <?php echo e($statusClass); ?>"><?php echo e(strtoupper($status)); ?></span></td>
                        <td>
                            <div class="kontrak-actions">
                                <a class="kontrak-icon-btn view" href="index.php?route=contracts/form&id=<?php echo e($row['id']); ?>" title="Lihat"><?php echo nav_icon('attendance'); ?></a>
                                <a class="kontrak-icon-btn edit" href="index.php?route=contracts/form&id=<?php echo e($row['id']); ?>" title="Edit"><?php echo nav_icon('profile'); ?></a>
                                <form method="post" action="index.php?route=contracts/delete" onsubmit="return confirm('Hapus kontrak ini?')">
                                    <input type="hidden" name="id" value="<?php echo e($row['id']); ?>">
                                    <button class="kontrak-icon-btn delete" type="submit" title="Hapus"><?php echo nav_icon('notifications'); ?></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (!$rows): ?>
                    <tr>
                        <td colspan="7" class="kontrak-empty">Belum ada data kontrak.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<style>
.kontrak-modal-backdrop{position:fixed;inset:0;background:rgba(15,23,42,.34);display:none;align-items:center;justify-content:center;padding:20px;z-index:9999;backdrop-filter:blur(3px)}
.kontrak-modal-backdrop.is-open{display:flex}
.kontrak-modal{width:min(560px,100%);max-height:min(92vh,760px);background:#fff;border:1px solid #e6ecf5;border-radius:24px;box-shadow:0 22px 50px rgba(15,23,42,.16);overflow:hidden}
.kontrak-modal-head{display:flex;align-items:center;justify-content:space-between;padding:18px 20px 16px;border-bottom:1px solid #edf1f7}
.kontrak-modal-head h3{margin:0;font-size:18px;font-weight:800;color:#111b38;letter-spacing:-.02em}
.kontrak-modal-close{width:34px;height:34px;border:none;border-radius:50%;background:#f4f7fb;color:#9ba8bf;display:grid;place-items:center;cursor:pointer;font-size:24px;line-height:1;transition:all .18s ease}
.kontrak-modal-close:hover{background:#edf2f9;color:#6f7d94}
.kontrak-modal-body{padding:18px 20px 20px;display:grid;gap:16px;max-height:calc(92vh - 70px);overflow:auto}
.kontrak-modal-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 16px}
.kontrak-modal-field{display:grid;gap:8px}
.kontrak-modal-field.full{grid-column:1/-1}
.kontrak-modal-field label{font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#98a5bd}
.kontrak-modal-shell{min-height:44px;border:1px solid #dde5f0;border-radius:18px;background:#fbfcff;display:flex;align-items:center;padding:0 14px;gap:10px;transition:border-color .18s ease, box-shadow .18s ease}
.kontrak-modal-shell:focus-within{border-color:#c9d5ea;box-shadow:0 0 0 3px rgba(95,85,255,.08)}
.kontrak-modal-shell input,.kontrak-modal-shell select,.kontrak-modal-shell textarea{width:100%;border:none;background:transparent;outline:none;font-size:14px;color:#3f4c67;font-family:inherit}
.kontrak-modal-shell select{appearance:none;-webkit-appearance:none;-moz-appearance:none}
.kontrak-modal-shell textarea{padding-top:12px;resize:vertical;min-height:78px;line-height:1.45}
.kontrak-modal-shell.is-textarea{height:auto;padding:0 14px 10px}
.kontrak-modal-actions{display:grid;grid-template-columns:1fr 1fr;gap:12px;padding-top:2px}
.kontrak-modal-btn{height:44px;border-radius:999px;border:1px solid #dbe3ef;background:#fff;color:#596682;font-weight:800;font-size:15px;cursor:pointer;transition:all .18s ease}
.kontrak-modal-btn:hover{border-color:#cfd9e8;background:#fbfcff}
.kontrak-modal-btn.primary{background:linear-gradient(135deg,#5f55ff,#4d38eb);border:none;color:#fff;box-shadow:0 12px 26px rgba(79,57,234,.20)}
.kontrak-modal-btn.primary:hover{transform:translateY(-1px);box-shadow:0 16px 28px rgba(79,57,234,.24)}
.kontrak-modal-file input[type=file]{font-size:13px}
@media (max-width: 720px){.kontrak-modal-backdrop{padding:12px}.kontrak-modal{width:100%;max-height:94vh;border-radius:22px}.kontrak-modal-grid{grid-template-columns:1fr}.kontrak-modal-actions{grid-template-columns:1fr}}
</style>

<div class="kontrak-modal-backdrop" id="contractModal" aria-hidden="true">
  <div class="kontrak-modal" role="dialog" aria-modal="true" aria-labelledby="contractModalTitle">
    <div class="kontrak-modal-head">
      <h3 id="contractModalTitle">Tambah Kontrak</h3>
      <button type="button" class="kontrak-modal-close" data-close-contract-modal aria-label="Tutup">&times;</button>
    </div>
    <form method="post" action="index.php?route=contracts/save" enctype="multipart/form-data" class="kontrak-modal-body">
      <div class="kontrak-modal-grid">
        <div class="kontrak-modal-field full">
          <label>Pegawai *</label>
          <div class="kontrak-modal-shell">
            <select name="user_id" required>
              <option value="">Pilih pegawai...</option>
              <?php foreach ($employees as $employee): ?>
              <option value="<?php echo e($employee['id']); ?>"><?php echo e($employee['name']); ?><?php echo !empty($employee['jabatan_name']) ? ' - ' . e($employee['jabatan_name']) : ''; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="kontrak-modal-field">
          <label>Tanggal Kontrak</label>
          <div class="kontrak-modal-shell"><input type="date" name="tanggal_kontrak" value="<?php echo e(date('Y-m-d')); ?>"></div>
        </div>
        <div class="kontrak-modal-field">
          <label>Jenis Kontrak</label>
          <div class="kontrak-modal-shell">
            <select name="jenis_kontrak" required>
              <option value="">-- Pilih Jenis Kontrak --</option>
              <option value="PERJANJIAN KERJA WAKTU TERTENTU (PKWT)">PERJANJIAN KERJA WAKTU TERTENTU (PKWT)</option>
              <option value="PERJANJIAN KERJA WAKTU TIDAK TERTENTU (PKWTT)">PERJANJIAN KERJA WAKTU TIDAK TERTENTU (PKWTT)</option>
              <option value="KONTRAK MAGANG">KONTRAK MAGANG</option>
            </select>
          </div>
        </div>
        <div class="kontrak-modal-field">
          <label>Tanggal Mulai</label>
          <div class="kontrak-modal-shell"><input type="date" name="tanggal_mulai"></div>
        </div>
        <div class="kontrak-modal-field">
          <label>Tanggal Selesai</label>
          <div class="kontrak-modal-shell"><input type="date" name="tanggal_selesai"></div>
        </div>
        <div class="kontrak-modal-field full kontrak-modal-file">
          <label>File Kontrak</label>
          <div class="kontrak-modal-shell"><input type="file" name="file_kontrak" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"></div>
        </div>
        <div class="kontrak-modal-field full">
          <label>Keterangan</label>
          <div class="kontrak-modal-shell is-textarea"><textarea name="keterangan" placeholder="Keterangan kontrak..."></textarea></div>
        </div>
      </div>
      <div class="kontrak-modal-actions">
        <button type="button" class="kontrak-modal-btn" data-close-contract-modal>Batal</button>
        <button type="submit" class="kontrak-modal-btn primary">Simpan</button>
      </div>
    </form>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function(){
  var modal = document.getElementById('contractModal');
  var openBtn = document.querySelector('[data-open-contract-modal]');
  if (!modal || !openBtn) return;
  function openModal(){ modal.classList.add('is-open'); document.body.style.overflow='hidden'; }
  function closeModal(){ modal.classList.remove('is-open'); document.body.style.overflow=''; }
  openBtn.addEventListener('click', function(e){ e.preventDefault(); openModal(); });
  modal.querySelectorAll('[data-close-contract-modal]').forEach(function(el){ el.addEventListener('click', closeModal); });
  modal.addEventListener('click', function(e){ if (e.target === modal) closeModal(); });
  document.addEventListener('keydown', function(e){ if (e.key === 'Escape') closeModal(); });
});
</script>
