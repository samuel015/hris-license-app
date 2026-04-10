<?php
$startDate = $startDate ?? '2026-02-28';
$endDate = $endDate ?? '2026-03-19';
$overview = $overview ?? ['hadir' => 0, 'check_out' => 0, 'pengajuan' => 0, 'rows' => 0];
if (!function_exists('rekap_human_date')) {
    function rekap_human_date($value) {
        $time = strtotime((string) $value);
        return $time ? date('d/m/Y', $time) : (string) $value;
    }
}
?>
<style>
.rekap-page{max-width:980px;margin:0 auto;padding:18px 0 6px;display:grid;gap:24px}
.rekap-heading{text-align:center;display:grid;gap:10px}
.rekap-heading h1{margin:0;font-size:38px;line-height:1.08;font-weight:900;letter-spacing:-.04em;color:#111b38}
.rekap-heading p{margin:0;font-size:17px;line-height:1.65;color:#6f7f99}
.rekap-card{max-width:670px;width:100%;margin:0 auto;background:#fff;border:1px solid #e7edf7;border-radius:32px;box-shadow:0 18px 50px rgba(15,23,42,.08);overflow:hidden}
.rekap-card-main{padding:38px 40px 34px;display:grid;gap:26px}
.rekap-date-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:22px 38px}
.rekap-field{display:grid;gap:10px}
.rekap-field label{font-size:12px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;color:#98a5bd}
.rekap-date-shell{display:flex;align-items:center;gap:14px;min-height:62px;border:1px solid #dfe7f1;border-radius:999px;padding:0 18px;background:#fbfcff;box-shadow:inset 0 1px 0 rgba(255,255,255,.65)}
.rekap-date-shell svg{width:22px;height:22px;stroke:#93a3be;fill:none;stroke-width:1.85;flex:0 0 auto}
.rekap-date-shell input{width:100%;border:none;background:transparent;outline:none;font-size:17px;font-weight:700;color:#202b48;font-family:inherit}
.rekap-actions{display:flex;gap:16px;flex-wrap:wrap}
.rekap-btn{height:60px;padding:0 30px;border-radius:999px;border:1px solid #dfe6f1;background:#f7f9fc;color:#586783;font-size:16px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;gap:12px;text-decoration:none;cursor:pointer;transition:all .18s ease;position:relative}
.rekap-btn svg{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:1.9}
.rekap-btn:hover{transform:translateY(-1px);box-shadow:0 10px 22px rgba(15,23,42,.08)}
.rekap-btn.primary{min-width:178px;border:none;background:linear-gradient(135deg,#5f55ff,#4d38eb);color:#fff;box-shadow:0 16px 30px rgba(79,57,234,.22)}
.rekap-btn.secondary{min-width:232px;background:#f2f5fa;color:#55647f}
.rekap-export-wrap{position:relative}
.rekap-export-menu{position:absolute;top:calc(100% + 10px);left:0;display:none;min-width:210px;padding:10px;background:#fff;border:1px solid #e6ecf5;border-radius:18px;box-shadow:0 18px 36px rgba(15,23,42,.12);z-index:30}
.rekap-export-wrap.is-open .rekap-export-menu{display:grid;gap:8px}
.rekap-export-link{display:flex;align-items:center;gap:10px;padding:12px 14px;border-radius:14px;color:#273452;text-decoration:none;font-weight:700}
.rekap-export-link:hover{background:#f5f8fd}
.rekap-preview{display:grid;grid-template-columns:auto 1fr;gap:18px;align-items:start;padding:22px 40px;border-top:1px solid #edf2f8;background:#fff}
.rekap-preview-icon{width:44px;height:44px;border-radius:50%;border:1px solid #dbe5f0;display:grid;place-items:center;color:#7f8ea6;background:#fff;box-shadow:0 10px 18px rgba(15,23,42,.05)}
.rekap-preview-icon svg{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:1.9}
.rekap-preview-content{display:grid;gap:6px}
.rekap-preview-content h3{margin:0;font-size:16px;font-weight:900;color:#1a2540}
.rekap-preview-content p{margin:0;font-size:15px;line-height:1.55;color:#70809b}
.rekap-preview-meta{display:flex;gap:10px;flex-wrap:wrap;margin-top:4px}
.rekap-meta-pill{display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border-radius:999px;background:#f5f8fd;border:1px solid #e8eef7;color:#61718b;font-size:13px;font-weight:800}
@media (max-width: 900px){.rekap-page{max-width:100%;padding:8px 0 0}.rekap-heading h1{font-size:34px}.rekap-card{max-width:100%}.rekap-card-main{padding:28px 24px 26px}.rekap-preview{padding:20px 24px}}
@media (max-width: 720px){.rekap-heading{text-align:left}.rekap-date-grid{grid-template-columns:1fr}.rekap-actions{flex-direction:column}.rekap-btn,.rekap-btn.primary,.rekap-btn.secondary{width:100%;min-width:0}.rekap-preview{grid-template-columns:1fr}.rekap-preview-icon{width:40px;height:40px}.rekap-heading h1{font-size:30px}}
</style>

<div class="rekap-page">
    <div class="rekap-heading">
        <h1>Rekap Data Absensi</h1>
        <p>Generate comprehensive attendance reports for a specific date range.</p>
    </div>

    <div class="rekap-card">
        <form class="rekap-card-main" method="get" action="index.php">
            <input type="hidden" name="route" value="reports">
            <div class="rekap-date-grid">
                <div class="rekap-field">
                    <label>Tanggal Mulai</label>
                    <div class="rekap-date-shell">
                        <svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="15" rx="2"></rect><path d="M8 3v4"></path><path d="M16 3v4"></path><path d="M4 10h16"></path></svg>
                        <input type="date" name="start_date" value="<?php echo e($startDate); ?>">
                    </div>
                </div>
                <div class="rekap-field">
                    <label>Tanggal Akhir</label>
                    <div class="rekap-date-shell">
                        <svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="15" rx="2"></rect><path d="M8 3v4"></path><path d="M16 3v4"></path><path d="M4 10h16"></path></svg>
                        <input type="date" name="end_date" value="<?php echo e($endDate); ?>">
                    </div>
                </div>
            </div>
            <div class="rekap-actions">
                <button class="rekap-btn primary" type="submit">
                    <svg viewBox="0 0 24 24"><path d="m22 2-7 20-4-9-9-4Z"></path><path d="M22 2 11 13"></path></svg>
                    <span>Submit</span>
                </button>
                <div class="rekap-export-wrap" data-rekap-export>
                    <button class="rekap-btn secondary" type="button" data-rekap-export-toggle>
                        <svg viewBox="0 0 24 24"><path d="M12 4v11"></path><path d="m7 10 5 5 5-5"></path><path d="M4 20h16"></path></svg>
                        <span>Export Excel</span>
                    </button>
                    <div class="rekap-export-menu">
                        <a class="rekap-export-link" href="index.php?route=reports&start_date=<?php echo e(urlencode($startDate)); ?>&end_date=<?php echo e(urlencode($endDate)); ?>&export=csv">Export Excel</a>
                        <a class="rekap-export-link" href="javascript:window.print()">Print Preview</a>
                    </div>
                </div>
            </div>
        </form>

        <div class="rekap-preview">
            <div class="rekap-preview-icon">
                <svg viewBox="0 0 24 24"><path d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"></path><path d="M14 3v5h5"></path><path d="M9 13h6"></path><path d="M9 17h6"></path></svg>
            </div>
            <div class="rekap-preview-content">
                <h3>Report Preview</h3>
                <p>Once submitted, the system will compile all attendance logs, including check-ins, check-outs, and external duties for the selected period.</p>
                <div class="rekap-preview-meta">
                    <div class="rekap-meta-pill">Rentang: <?php echo e(rekap_human_date($startDate)); ?> - <?php echo e(rekap_human_date($endDate)); ?></div>
                    <div class="rekap-meta-pill">Check-in: <?php echo e((string) ($overview['hadir'] ?? 0)); ?></div>
                    <div class="rekap-meta-pill">Check-out: <?php echo e((string) ($overview['check_out'] ?? 0)); ?></div>
                    <div class="rekap-meta-pill">Pengajuan: <?php echo e((string) ($overview['pengajuan'] ?? 0)); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function(){
  const wrap = document.querySelector('[data-rekap-export]');
  if(!wrap) return;
  const toggle = wrap.querySelector('[data-rekap-export-toggle]');
  const closeMenu = (e) => {
    if (!wrap.contains(e.target)) {
      wrap.classList.remove('is-open');
    }
  };
  toggle.addEventListener('click', function(){
    wrap.classList.toggle('is-open');
  });
  document.addEventListener('click', closeMenu);
})();
</script>
