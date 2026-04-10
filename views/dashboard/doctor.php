<?php
if (!function_exists('doctor_dashboard_rupiah')) {
    function doctor_dashboard_rupiah($value)
    {
        return 'Rp ' . number_format((int) $value, 0, ',', '.');
    }
}
if (!function_exists('doctor_dashboard_initials')) {
    function doctor_dashboard_initials($name)
    {
        $name = trim((string) $name);
        if ($name === '') {
            return 'DR';
        }
        $parts = preg_split('/\s+/', $name) ?: [];
        $letters = '';
        foreach ($parts as $part) {
            if ($part !== '') {
                $letters .= strtoupper(substr($part, 0, 1));
            }
            if (strlen($letters) >= 2) {
                break;
            }
        }
        return $letters ?: 'DR';
    }
}
if (!function_exists('doctor_dashboard_icon')) {
    function doctor_dashboard_icon($name)
    {
        switch ($name) {
            case 'calendar':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="6" width="16" height="14" rx="3"></rect><path d="M8 3v4M16 3v4M4 10h16"></path></svg>';
            case 'chart':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19V9"></path><path d="M12 19V5"></path><path d="M19 19v-8"></path><path d="M3 19h18"></path></svg>';
            case 'heart':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s-7-4.6-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.4-7 10-7 10Z"></path><path d="M9 12h6"></path><path d="M12 9v6"></path></svg>';
            case 'brief':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="7" width="16" height="12" rx="3"></rect><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"></path><path d="M4 12h16"></path></svg>';
            case 'file':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8Z"></path><path d="M14 3v5h5"></path><path d="M9 13h6M9 17h4"></path></svg>';
            case 'lock':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="10" rx="3"></rect><path d="M8 10V8a4 4 0 1 1 8 0v2"></path></svg>';
            case 'grid':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="6" height="6" rx="1.5"></rect><rect x="14" y="4" width="6" height="6" rx="1.5"></rect><rect x="4" y="14" width="6" height="6" rx="1.5"></rect><rect x="14" y="14" width="6" height="6" rx="1.5"></rect></svg>';
            case 'history':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.71"></path><path d="M3 4v5h5"></path><path d="M12 7v5l3 2"></path></svg>';
            case 'wallet':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7Z"></path><path d="M4 9V7a2 2 0 0 1 2-2h10"></path><path d="M16 13h4"></path></svg>';
            case 'home':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 10.5 12 4l8 6.5"></path><path d="M6 9.5V20h12V9.5"></path></svg>';
            case 'profile':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"></circle><path d="M5 19c1.5-3 4.2-4.5 7-4.5S17.5 16 19 19"></path></svg>';
            case 'clock':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l2.5 2.5"></path></svg>';
            case 'arrow-in':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14"></path><path d="M12 5l7 7-7 7"></path></svg>';
            case 'arrow-out':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5"></path><path d="M12 5 5 12l7 7"></path></svg>';
            case 'fingerprint':
            default:
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a6 6 0 0 0-6 6"></path><path d="M12 3a6 6 0 0 1 6 6"></path><path d="M6 11c0-3.31 2.69-6 6-6s6 2.69 6 6"></path><path d="M9 12v1.5a4.5 4.5 0 0 0 9 0V11"></path><path d="M12 10v6.5a3 3 0 0 1-6 0V13"></path><path d="M15 13v1.75a1.75 1.75 0 1 1-3.5 0V12"></path></svg>';
        }
    }
}

$todayShift = trim((string) ($todayAttendance['nama_shift'] ?? '')) ?: 'Belum ada jadwal';
$shiftMasuk = trim((string) ($todayAttendance['shift_masuk'] ?? ''));
$shiftKeluar = trim((string) ($todayAttendance['shift_keluar'] ?? ''));
$jamKerja = ($shiftMasuk !== '' && $shiftKeluar !== '') ? ($shiftMasuk . ' - ' . $shiftKeluar) : '--:--';
$jamMasuk = trim((string) ($todayAttendance['jam_absen'] ?? $todayAttendance['jam_masuk'] ?? '')) ?: 'Belum';
$jamPulang = trim((string) ($todayAttendance['jam_pulang'] ?? $todayAttendance['jam_keluar'] ?? '')) ?: 'Belum';
$userInitials = doctor_dashboard_initials($userName ?? 'Dokter');
$payrollAmount = (int) ($doctorMetrics['payroll_amount'] ?? 0);
$reimbursementTotal = (int) ($doctorMetrics['reimbursement_total'] ?? 0);
$clinicToday = (int) ($doctorMetrics['clinic_today'] ?? 0);
$visitToday = (int) ($doctorMetrics['visit_today'] ?? 0);
$roundsToday = (int) ($doctorMetrics['rounds_today'] ?? 0);

$currentHour = (int) date('H');
$greeting = 'Selamat malam';
if ($currentHour >= 4 && $currentHour < 11) {
    $greeting = 'Selamat pagi';
} elseif ($currentHour >= 11 && $currentHour < 15) {
    $greeting = 'Selamat siang';
} elseif ($currentHour >= 15 && $currentHour < 19) {
    $greeting = 'Selamat sore';
}

$serviceTiles = [
    ['label' => 'Absensi', 'route' => 'attendance-check', 'accent' => 'indigo', 'icon' => 'fingerprint'],
    ['label' => 'Jadwal', 'route' => 'meetings', 'accent' => 'blue', 'icon' => 'calendar'],
    ['label' => 'Reimburse', 'route' => 'reimbursements', 'accent' => 'orange', 'icon' => 'wallet'],
    ['label' => 'Lembur', 'route' => 'overtime-request', 'accent' => 'amber', 'icon' => 'chart'],
    ['label' => 'Password', 'route' => 'profile', 'accent' => 'slate', 'icon' => 'lock'],
    ['label' => 'Lainnya', 'route' => 'dashboard/menu', 'accent' => 'violet', 'icon' => 'grid'],
];

$activityCards = [
    ['title' => 'Riwayat Kehadiran', 'caption' => 'Cek log praktik masuk & pulang', 'route' => 'attendance-log', 'icon' => 'history', 'tone' => 'indigo'],
    ['title' => 'Jadwal Klinik', 'caption' => 'Agenda poli, visit, dan rapat medis', 'route' => 'meetings', 'icon' => 'calendar', 'tone' => 'sky'],
    ['title' => 'Reimburse Dokter', 'caption' => 'Pantau klaim dan insentif operasional', 'route' => 'reimbursements', 'icon' => 'wallet', 'tone' => 'sand'],
];
?>
<style>
body[data-route="dashboard"].immersive-role-dashboard{background:linear-gradient(180deg,#f1f7ff 0%,#edf2f8 100%)}
body[data-route="dashboard"] .page-body--no-topbar{padding:0 !important;display:flex;justify-content:center}
body[data-route="dashboard"] .main-panel--full{padding:0;background:transparent}
.doctor-mobile{width:min(100%,390px);min-height:100vh;margin:0 auto;padding:0 0 116px;display:flex;flex-direction:column;gap:18px;position:relative}
.doctor-hero{position:relative;overflow:hidden;background:linear-gradient(160deg,#1f7ed4 0%,#1764d1 52%,#23a0e0 100%);border-radius:0 0 34px 34px;padding:18px 18px 118px;color:#fff;box-shadow:0 20px 46px rgba(26,93,190,.22)}
.doctor-hero::after{content:'';position:absolute;right:-34px;bottom:10px;width:140px;height:140px;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.18),rgba(255,255,255,0));pointer-events:none}
.doctor-topbar{display:flex;align-items:flex-start;justify-content:space-between;gap:12px}
.doctor-user{display:flex;align-items:center;gap:12px;min-width:0}
.doctor-avatar{width:48px;height:48px;border-radius:50%;background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;border:2px solid rgba(255,255,255,.28);font-size:17px;font-weight:900;box-shadow:0 10px 20px rgba(17,24,39,.16)}
.doctor-user-meta span{display:block;font-size:10px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;opacity:.84}
.doctor-user-meta strong{display:block;margin-top:5px;font-size:18px;line-height:1.2;max-width:210px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.doctor-bell{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.28);backdrop-filter:blur(10px)}
.doctor-bell svg{width:18px;height:18px;stroke:#fff;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.doctor-clock{text-align:center;margin-top:20px}
.doctor-clock strong{display:block;font-size:54px;line-height:.95;font-weight:900;letter-spacing:-.06em;text-shadow:0 6px 18px rgba(22,18,80,.18)}
.doctor-clock span{display:block;margin-top:10px;font-size:12px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;opacity:.88}
.doctor-card{background:#fff;border:1px solid #edf1f7;box-shadow:0 16px 30px rgba(15,23,42,.08)}
.doctor-summary{margin:-78px 14px 0;padding:16px 14px 18px;border-radius:30px}
.doctor-attendance{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0}
.doctor-attendance-item{padding:14px 8px;text-align:center;position:relative}
.doctor-attendance-item + .doctor-attendance-item::before{content:'';position:absolute;left:0;top:16px;bottom:16px;width:1px;background:#ebeff6}
.doctor-attendance-icon{width:36px;height:36px;margin:0 auto 10px;border-radius:14px;background:#ecf6ff;display:flex;align-items:center;justify-content:center;color:#1b7bdb}
.doctor-attendance-icon.success{background:#ebfbf1;color:#14a65f}.doctor-attendance-icon.danger{background:#fff0f0;color:#ff5a6f}
.doctor-attendance-icon svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.doctor-attendance-item small{display:block;font-size:10px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#8c99b2}
.doctor-attendance-item strong{display:block;margin-top:8px;font-size:16px;color:#152238;letter-spacing:-.04em;line-height:1.25}
.doctor-attendance-item .sub{display:block;margin-top:4px;font-size:12px;color:#7b879a;line-height:1.45}
.doctor-clinic-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-top:12px}
.doctor-clinic-card{padding:16px 12px;border-radius:20px;text-decoration:none;color:#162338;text-align:center}
.doctor-clinic-card small{display:block;font-size:10px;font-weight:800;letter-spacing:.13em;text-transform:uppercase;color:#8c99b2}
.doctor-clinic-card strong{display:block;margin-top:10px;font-size:17px;letter-spacing:-.04em}
.doctor-clinic-icon{width:38px;height:38px;border-radius:14px;margin:0 auto 10px;display:flex;align-items:center;justify-content:center}
.doctor-clinic-icon svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.doctor-clinic-card.schedule .doctor-clinic-icon{background:#eef7ff;color:#1b7bdb}.doctor-clinic-card.visit .doctor-clinic-icon{background:#eefcf4;color:#12a05c}.doctor-clinic-card.rounds .doctor-clinic-icon{background:#fff6ea;color:#e68a00}
.doctor-cta{margin:0 14px;border-radius:24px;padding:18px 18px;background:linear-gradient(135deg,#1a7be6 0%,#0f5dd7 55%,#32a6f0 100%);color:#fff;display:flex;align-items:center;justify-content:space-between;gap:12px;text-decoration:none;box-shadow:0 20px 34px rgba(26,93,190,.2)}
.doctor-cta small{display:block;font-size:11px;font-weight:800;letter-spacing:.13em;text-transform:uppercase;opacity:.84}
.doctor-cta strong{display:block;margin-top:8px;font-size:18px;letter-spacing:-.04em}
.doctor-cta-badge{width:58px;height:58px;border-radius:18px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;border:1px solid rgba(255,255,255,.18)}
.doctor-cta-badge svg{width:26px;height:26px;stroke:#fff;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.doctor-section{padding:0 14px}.doctor-section-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px}.doctor-section-head h3{margin:0;font-size:15px;letter-spacing:-.03em;color:#17253d}.doctor-section-head a{text-decoration:none;font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#1b7bdb}
.doctor-services{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px 10px}
.doctor-service{text-decoration:none;color:#556277;display:flex;flex-direction:column;gap:10px;align-items:center}
.doctor-service-icon{width:100%;max-width:70px;aspect-ratio:1/1;border-radius:18px;display:flex;align-items:center;justify-content:center;box-shadow:0 12px 22px rgba(15,23,42,.08)}
.doctor-service-icon svg{width:24px;height:24px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.doctor-service span{font-size:11px;font-weight:800;line-height:1.35;text-align:center;letter-spacing:-.02em;color:#34435e}
.doctor-service.indigo .doctor-service-icon{background:linear-gradient(160deg,#635cff 0%,#5751ff 100%);color:#fff}.doctor-service.blue .doctor-service-icon{background:linear-gradient(160deg,#19a2f4 0%,#0b8add 100%);color:#fff}.doctor-service.orange .doctor-service-icon{background:linear-gradient(160deg,#ff9f1a 0%,#ff9300 100%);color:#fff}.doctor-service.amber .doctor-service-icon{background:linear-gradient(160deg,#ffbf00 0%,#ffa600 100%);color:#fff}.doctor-service.slate .doctor-service-icon{background:linear-gradient(160deg,#42526d 0%,#31435f 100%);color:#fff}.doctor-service.violet .doctor-service-icon{background:linear-gradient(160deg,#8a35ff 0%,#5d33ff 100%);color:#fff}
.doctor-activities{padding:0 14px}.doctor-activity-list{display:flex;flex-direction:column;gap:14px;margin-top:12px}.doctor-activity-card{display:flex;align-items:center;gap:14px;padding:18px;border-radius:24px;background:#fff;border:1px solid #edf1f7;box-shadow:0 10px 24px rgba(15,23,42,.06);text-decoration:none;color:#17253d}.doctor-activity-icon{width:46px;height:46px;border-radius:16px;display:flex;align-items:center;justify-content:center;flex:0 0 auto}.doctor-activity-icon svg{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}.doctor-activity-icon.indigo{background:#f1efff;color:#5851ff}.doctor-activity-icon.sky{background:#eef8ff;color:#1b7bdb}.doctor-activity-icon.sand{background:#fff9ea;color:#f59e0b}.doctor-activity-meta{min-width:0;flex:1 1 auto}.doctor-activity-meta strong{display:block;font-size:15px;color:#17253d;letter-spacing:-.03em}.doctor-activity-meta span{display:block;margin-top:4px;font-size:12px;color:#7a879d;line-height:1.5}.doctor-activity-arrow{width:20px;height:20px;stroke:#c6cfdd;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:0 0 auto}
.doctor-bottom-nav{position:fixed;left:50%;bottom:10px;transform:translateX(-50%);width:min(calc(100% - 28px),362px);display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:0;align-items:end;padding:12px 14px 14px;background:#fff;border:1px solid #e8edf5;border-radius:24px;box-shadow:0 -10px 28px rgba(15,23,42,.08);z-index:50;box-sizing:border-box}
.doctor-bottom-link{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;text-decoration:none;color:#8b98af;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;position:relative;min-height:54px}.doctor-bottom-link svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}.doctor-bottom-link.active{color:#1b7bdb}.doctor-bottom-link.center{margin-top:-28px}.doctor-bottom-link.center .doctor-bottom-icon{width:54px;height:54px;border-radius:18px;background:#0f1835;color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 14px 22px rgba(15,24,53,.24);border:4px solid #fff}.doctor-bottom-link.center .doctor-bottom-icon svg{width:26px;height:26px}.doctor-bottom-link.center .doctor-bottom-text{margin-top:4px}
@media (min-width:700px){body[data-route="dashboard"] .page-body--no-topbar{padding:16px 0 32px !important}.doctor-mobile{width:390px;border-radius:36px;overflow:hidden;box-shadow:0 28px 70px rgba(48,60,110,.18)}.doctor-bottom-nav{bottom:16px;width:362px}}
@media (max-width:389px){.doctor-mobile{width:100%}.doctor-clock strong{font-size:46px}.doctor-services{gap:10px}.doctor-service-icon{max-width:68px}.doctor-bottom-nav{width:calc(100% - 28px)}}
</style>
<div class="doctor-mobile">
    <section class="doctor-hero">
        <div class="doctor-topbar">
            <div class="doctor-user">
                <div class="doctor-avatar"><?php echo e($userInitials); ?></div>
                <div class="doctor-user-meta">
                    <span><?php echo e($greeting); ?></span>
                    <strong><?php echo e($userName); ?></strong>
                </div>
            </div>
            <a class="doctor-bell" href="index.php?route=notifications" aria-label="Buka notifikasi">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4a4 4 0 0 0-4 4v2.2c0 .8-.24 1.58-.68 2.25L6 14.5h12l-1.32-2.05A4.23 4.23 0 0 1 16 10.2V8a4 4 0 0 0-4-4Z"></path><path d="M10 18a2 2 0 0 0 4 0"></path></svg>
            </a>
        </div>
        <div class="doctor-clock">
            <strong id="doctor-live-clock"><?php echo e(date('H.i.s')); ?></strong>
            <span id="doctor-live-date"><?php echo e(strtoupper(date('l, j F Y'))); ?></span>
        </div>
    </section>

    <section class="doctor-card doctor-summary">
        <div class="doctor-attendance">
            <div class="doctor-attendance-item">
                <div class="doctor-attendance-icon"><?php echo doctor_dashboard_icon('clock'); ?></div>
                <small>Jam Praktik</small>
                <strong><?php echo e($jamKerja); ?></strong>
                <span class="sub"><?php echo e($todayShift); ?></span>
            </div>
            <div class="doctor-attendance-item">
                <div class="doctor-attendance-icon success"><?php echo doctor_dashboard_icon('arrow-in'); ?></div>
                <small>Jam Masuk</small>
                <strong><?php echo e($jamMasuk); ?></strong>
                <span class="sub"><?php echo $jamMasuk === 'Belum' ? 'Belum check-in' : 'Tercatat'; ?></span>
            </div>
            <div class="doctor-attendance-item">
                <div class="doctor-attendance-icon danger"><?php echo doctor_dashboard_icon('arrow-out'); ?></div>
                <small>Jam Pulang</small>
                <strong><?php echo e($jamPulang); ?></strong>
                <span class="sub"><?php echo $jamPulang === 'Belum' ? 'Belum check-out' : 'Tercatat'; ?></span>
            </div>
        </div>

        <div class="doctor-clinic-grid">
            <a class="doctor-card doctor-clinic-card schedule" href="index.php?route=meetings">
                <div class="doctor-clinic-icon"><?php echo doctor_dashboard_icon('calendar'); ?></div>
                <small>Jadwal Klinik</small>
                <strong><?php echo e((string) $clinicToday); ?></strong>
            </a>
            <a class="doctor-card doctor-clinic-card visit" href="index.php?route=attendance-log">
                <div class="doctor-clinic-icon"><?php echo doctor_dashboard_icon('heart'); ?></div>
                <small>Visit Hari Ini</small>
                <strong><?php echo e((string) $visitToday); ?></strong>
            </a>
            <a class="doctor-card doctor-clinic-card rounds" href="index.php?route=attendance-log">
                <div class="doctor-clinic-icon"><?php echo doctor_dashboard_icon('brief'); ?></div>
                <small>Ronde / Tugas</small>
                <strong><?php echo e((string) $roundsToday); ?></strong>
            </a>
        </div>
    </section>

    <a class="doctor-cta" href="index.php?route=attendance/in">
        <div>
            <small>Mulai pelayanan</small>
            <strong>Check-in Dokter</strong>
        </div>
        <div class="doctor-cta-badge"><?php echo doctor_dashboard_icon('fingerprint'); ?></div>
    </a>

    <section class="doctor-section">
        <div class="doctor-section-head">
            <h3>Layanan Cepat</h3>
            <a href="index.php?route=dashboard/menu">Semua</a>
        </div>
        <div class="doctor-services">
            <?php foreach ($serviceTiles as $tile): ?>
                <a class="doctor-service <?php echo e($tile['accent']); ?>" href="index.php?route=<?php echo e($tile['route']); ?>">
                    <div class="doctor-service-icon"><?php echo doctor_dashboard_icon($tile['icon']); ?></div>
                    <span><?php echo e($tile['label']); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="doctor-section">
        <div class="doctor-section-head">
            <h3>Ringkasan Hari Ini</h3>
        </div>
        <div class="doctor-clinic-grid">
            <a class="doctor-card doctor-clinic-card schedule" href="index.php?route=payroll">
                <div class="doctor-clinic-icon"><?php echo doctor_dashboard_icon('wallet'); ?></div>
                <small>Slip Gaji</small>
                <strong><?php echo e(doctor_dashboard_rupiah($payrollAmount)); ?></strong>
            </a>
            <a class="doctor-card doctor-clinic-card visit" href="index.php?route=reimbursements">
                <div class="doctor-clinic-icon"><?php echo doctor_dashboard_icon('chart'); ?></div>
                <small>Reimburse</small>
                <strong><?php echo e(doctor_dashboard_rupiah($reimbursementTotal)); ?></strong>
            </a>
            <a class="doctor-card doctor-clinic-card rounds" href="index.php?route=meetings">
                <div class="doctor-clinic-icon"><?php echo doctor_dashboard_icon('file'); ?></div>
                <small>Jadwal Aktif</small>
                <strong><?php echo e($todayShift); ?></strong>
            </a>
        </div>
    </section>

    <section class="doctor-activities">
        <div class="doctor-section-head">
            <h3>Aktivitas Terakhir</h3>
            <a href="index.php?route=attendance-log">Lihat</a>
        </div>
        <div class="doctor-activity-list">
            <?php foreach ($activityCards as $card): ?>
                <a class="doctor-activity-card" href="index.php?route=<?php echo e($card['route']); ?>">
                    <div class="doctor-activity-icon <?php echo e($card['tone']); ?>"><?php echo doctor_dashboard_icon($card['icon']); ?></div>
                    <div class="doctor-activity-meta">
                        <strong><?php echo e($card['title']); ?></strong>
                        <span><?php echo e($card['caption']); ?></span>
                    </div>
                    <svg class="doctor-activity-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"></path></svg>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
</div>
<nav class="doctor-bottom-nav" aria-label="Navigasi dashboard dokter">
    <a class="doctor-bottom-link active" href="index.php?route=dashboard">
        <span class="doctor-bottom-icon"><?php echo doctor_dashboard_icon('home'); ?></span>
        <span class="doctor-bottom-text">Home</span>
    </a>
    <a class="doctor-bottom-link" href="index.php?route=attendance-log">
        <span class="doctor-bottom-icon"><?php echo doctor_dashboard_icon('history'); ?></span>
        <span class="doctor-bottom-text">History</span>
    </a>
    <a class="doctor-bottom-link center" href="index.php?route=attendance/in" aria-label="Absen cepat">
        <span class="doctor-bottom-icon"><?php echo doctor_dashboard_icon('fingerprint'); ?></span>
        <span class="doctor-bottom-text">Absen</span>
    </a>
    <a class="doctor-bottom-link" href="index.php?route=meetings">
        <span class="doctor-bottom-icon"><?php echo doctor_dashboard_icon('calendar'); ?></span>
        <span class="doctor-bottom-text">Jadwal</span>
    </a>
    <a class="doctor-bottom-link" href="index.php?route=profile">
        <span class="doctor-bottom-icon"><?php echo doctor_dashboard_icon('profile'); ?></span>
        <span class="doctor-bottom-text">Profile</span>
    </a>
</nav>
<script>
(function(){
    const clockEl = document.getElementById('doctor-live-clock');
    const dateEl = document.getElementById('doctor-live-date');
    if (!clockEl || !dateEl) return;
    const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const pad = (n) => String(n).padStart(2, '0');
    const tick = () => {
        const now = new Date();
        clockEl.textContent = `${pad(now.getHours())}.${pad(now.getMinutes())}.${pad(now.getSeconds())}`;
        dateEl.textContent = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`.toUpperCase();
    };
    tick();
    setInterval(tick, 1000);
})();
</script>
