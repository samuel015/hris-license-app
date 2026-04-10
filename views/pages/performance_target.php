<style>
.tgt-wrap{padding:28px 26px 34px;display:flex;flex-direction:column;gap:26px}
.tgt-hero{background:#fff;border:1px solid #e8eef7;border-radius:32px;padding:26px 28px;display:flex;align-items:center;justify-content:space-between;gap:18px;box-shadow:0 12px 35px rgba(18,34,74,.04)}
.tgt-hero-main{display:flex;align-items:center;gap:18px;min-width:0}
.tgt-hero-icon{width:48px;height:48px;border-radius:18px;background:linear-gradient(180deg,#635bff,#4c3ff0);display:grid;place-items:center;box-shadow:0 14px 24px rgba(87,72,255,.22)}
.tgt-hero-icon svg{width:24px;height:24px;stroke:#fff;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.tgt-hero-copy h1{margin:0;font-size:23px;line-height:1.15;color:#0d1b3b;letter-spacing:-.03em}
.tgt-hero-copy p{margin:5px 0 0;font-size:13px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#97a7c4}
.tgt-hero-actions{display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.tgt-search{display:flex;align-items:center;gap:10px;height:48px;min-width:240px;border:1px solid #edf1f7;background:#f7f9fc;border-radius:18px;padding:0 16px}
.tgt-search svg{width:18px;height:18px;stroke:#9aa8bf;fill:none;stroke-width:2}
.tgt-search input{border:none;outline:none;background:transparent;width:100%;font-size:14px;color:#213251}
.tgt-search input::placeholder{color:#a2aec4}
.tgt-add-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-width:166px;height:48px;border:none;border-radius:18px;padding:0 24px;background:#0b1738;color:#fff;text-decoration:none;font-size:15px;font-weight:800;box-shadow:0 14px 28px rgba(8,18,48,.18)}
.tgt-add-btn svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2.2}
.tgt-card{background:#fff;border:1px solid #e8eef7;border-radius:28px;box-shadow:0 10px 26px rgba(18,34,74,.04);overflow:hidden}
.tgt-table-wrap{overflow:auto}
.tgt-table{width:100%;border-collapse:separate;border-spacing:0;min-width:760px}
.tgt-table thead th{padding:20px 22px;border-bottom:1px solid #eef2f8;font-size:11px;letter-spacing:.13em;text-transform:uppercase;color:#93a0b8;text-align:left;white-space:nowrap}
.tgt-table tbody td{padding:20px 22px;border-bottom:1px solid #eef2f8;font-size:14px;color:#22314d;vertical-align:middle}
.tgt-table tbody tr:last-child td{border-bottom:none}
.tgt-no{width:52px;color:#9fb0c7;font-weight:800}
.tgt-number-pill{display:inline-flex;align-items:center;justify-content:center;padding:6px 10px;border-radius:10px;background:#eef1ff;color:#6154ff;font-size:11px;font-weight:800;line-height:1}
.tgt-employee{display:flex;align-items:center;gap:12px;min-width:0}
.tgt-avatar{width:30px;height:30px;border-radius:12px;background:linear-gradient(180deg,#655cff,#5546ee);display:grid;place-items:center;color:#fff;font-weight:800;font-size:13px;box-shadow:0 10px 18px rgba(87,72,255,.16)}
.tgt-employee-name{font-weight:700;color:#1d2d4d}
.tgt-job{color:#7e8ba3;font-size:13px}
.tgt-value{font-weight:800;color:#1f2d4d;white-space:nowrap}
.tgt-percent{color:#5951ff;font-weight:800;white-space:nowrap}
.tgt-empty{padding:42px 24px 54px;text-align:center;color:#93a0b8}
.tgt-empty strong{display:block;margin-bottom:6px;font-size:18px;color:#1b2b49}
@media (max-width: 860px){.tgt-wrap{padding:18px 14px 24px}.tgt-hero{padding:20px 18px;border-radius:24px;flex-direction:column;align-items:flex-start}.tgt-hero-actions{width:100%}.tgt-search{min-width:0;width:100%}.tgt-add-btn{width:100%}}
</style>

<div class="tgt-wrap">
    <section class="tgt-hero">
        <div class="tgt-hero-main">
            <div class="tgt-hero-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M12 4v4"></path><path d="M8 4h8"></path><path d="M7 8h10"></path><path d="M8 8v2a4 4 0 0 0 8 0V8"></path><path d="M6 20h12"></path><path d="M12 14v6"></path></svg>
            </div>
            <div class="tgt-hero-copy">
                <h1>Target Kinerja</h1>
                <p>Sistem pemantauan capaian pegawai</p>
            </div>
        </div>
        <div class="tgt-hero-actions">
            <form class="tgt-search" method="get" action="index.php">
                <input type="hidden" name="route" value="performance-target">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
                <input type="text" name="q" value="<?php echo e($performanceTargetSearch ?? ''); ?>" placeholder="Cari nama pegawai...">
            </form>
            <a class="tgt-add-btn" href="index.php?route=target-detail">
                <svg viewBox="0 0 24 24"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
                <span>Tambah Target</span>
            </a>
        </div>
    </section>

    <section class="tgt-card">
        <div class="tgt-table-wrap">
            <table class="tgt-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Target</th>
                        <th>Nama Pegawai</th>
                        <th>Jabatan</th>
                        <th>Target Pribadi</th>
                        <th>%</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($performanceTargetRows)): ?>
                        <?php foreach ($performanceTargetRows as $index => $row): ?>
                            <tr>
                                <td class="tgt-no"><?php echo e((string) ($index + 1)); ?>.</td>
                                <td><span class="tgt-number-pill"><?php echo e((string) ($row['target_number'] ?? '-')); ?></span></td>
                                <td>
                                    <div class="tgt-employee">
                                        <div class="tgt-avatar"><?php echo e(strtoupper(substr((string) ($row['employee_name'] ?? 'T'), 0, 1))); ?></div>
                                        <div class="tgt-employee-name"><?php echo e((string) ($row['employee_name'] ?? '-')); ?></div>
                                    </div>
                                </td>
                                <td class="tgt-job"><?php echo e((string) ($row['job_title'] ?? '-')); ?></td>
                                <td class="tgt-value"><?php echo e((string) ($row['personal_target_label'] ?? 'Rp 0')); ?></td>
                                <td class="tgt-percent"><?php echo e((string) ($row['percent_label'] ?? '0%')); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="tgt-empty"><strong>Belum ada target.</strong>Tambahkan target pertama untuk mulai memantau capaian tim.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
