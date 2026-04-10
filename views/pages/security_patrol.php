<?php
$officeLocation = $officeLocation ?? ['name' => 'Area Utama', 'lat' => '', 'lng' => '', 'radius' => 0];
$checkpoints = $checkpoints ?? [];
$todayLogs = $todayLogs ?? [];
$summary = $summary ?? [];
$todayDate = $todayDate ?? date('Y-m-d');
?>

<div class="security-patrol-page">
    <section class="security-patrol-hero">
        <div class="security-patrol-date">TANGGAL SHIFT : <?php echo e($todayDate); ?></div>
        <div class="security-patrol-clock" data-patrol-clock>
            <span data-clock-hour><?php echo e(date('H')); ?></span>
            <span data-clock-minute><?php echo e(date('i')); ?></span>
            <span data-clock-second><?php echo e(date('s')); ?></span>
        </div>
        <div class="security-patrol-actions">
            <button type="button" class="patrol-location-btn" data-get-location>
                <span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s6-5.33 6-10a6 6 0 1 0-12 0c0 4.67 6 10 6 10Z"></path><circle cx="12" cy="10" r="2"></circle></svg>
                </span>
                Lihat Lokasi Saya
            </button>
            <div class="patrol-location-status" data-location-status>Lokasi belum diambil.</div>
        </div>
    </section>

    <section class="patrol-scanner-card">
        <div class="patrol-card-frame">
            <div class="patrol-info-note">i</div>
            <div class="patrol-scanner-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8V5a1 1 0 0 1 1-1h3"></path><path d="M20 8V5a1 1 0 0 0-1-1h-3"></path><path d="M4 16v3a1 1 0 0 0 1 1h3"></path><path d="M20 16v3a1 1 0 0 1-1 1h-3"></path><path d="M8.5 8.5h2v2h-2z"></path><path d="M13.5 8.5h2v2h-2z"></path><path d="M8.5 13.5h2v2h-2z"></path><path d="M13.5 13.5h2v2h-2z"></path></svg>
                <div class="patrol-scanner-badge">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16"></path><path d="M7 11h10"></path><rect x="4" y="5" width="16" height="12" rx="2"></rect><path d="M9 17v2"></path><path d="M15 17v2"></path></svg>
                </div>
            </div>
            <h3>Scanner Patroli</h3>
            <p>Scan QR Code titik patroli setelah mendapatkan lokasi Anda.</p>

            <form method="post" action="index.php?route=security-patrol/save" class="patrol-form" data-patrol-form>
                <input type="hidden" name="latitude" value="" data-gps-lat>
                <input type="hidden" name="longitude" value="" data-gps-lng>
                <div class="patrol-scanner-panel">
                    <button type="button" class="patrol-open-camera" data-open-scanner disabled>
                        <span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5h6l1.2 2H20a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h3.8L9 5Z"></path><circle cx="12" cy="13" r="3.5"></circle></svg>
                        </span>
                        Buka Kamera Scanner
                    </button>
                    <div class="patrol-warning" data-scan-warning>* Dapatkan lokasi terlebih dahulu</div>

                    <div class="patrol-video-wrap" data-video-wrap hidden>
                        <video playsinline autoplay muted data-scanner-video></video>
                    </div>

                    <div class="patrol-manual-wrap">
                        <label for="patrol_token">Kode Titik / hasil QR</label>
                        <input id="patrol_token" type="text" name="patrol_token" placeholder="Contoh: PT-001" data-patrol-token>
                        <div class="muted small">Browser yang belum mendukung scanner tetap bisa input kode titik manual.</div>
                    </div>

                    <div class="patrol-scanner-status" data-scanner-status>Scanner belum aktif.</div>
                </div>

                <div class="patrol-summary-grid">
                    <div class="patrol-summary-box">
                        <span>Area patroli utama</span>
                        <strong><?php echo e($officeLocation['name'] ?: 'Area Utama'); ?></strong>
                        <small><?php echo e(($officeLocation['lat'] ?: '-') . ', ' . ($officeLocation['lng'] ?: '-')); ?></small>
                    </div>
                    <div class="patrol-summary-box">
                        <span>Radius validasi</span>
                        <strong><?php echo e((string) ((float) ($officeLocation['radius'] ?? 0) > 0 ? (float) $officeLocation['radius'] : 0)); ?> meter</strong>
                        <small>Dipakai untuk cek posisi saat scan.</small>
                    </div>
                    <div class="patrol-summary-box">
                        <span>Scan hari ini</span>
                        <strong><?php echo e($summary['scans_today'] ?? 0); ?></strong>
                        <small>Checkpoint terakhir: <?php echo e($summary['last_checkpoint'] ?? '-'); ?></small>
                    </div>
                </div>

                <div class="patrol-notes-wrap">
                    <label for="patrol_notes">Catatan patroli</label>
                    <textarea id="patrol_notes" name="notes" rows="3" placeholder="Contoh: area aman, tidak ada temuan, pintu gudang terkunci."></textarea>
                </div>

                <div class="patrol-submit-row">
                    <button type="submit" class="btn">Simpan Hasil Patroli</button>
                    <a class="btn btn-outline" href="index.php?route=attendance">Lihat Data Absen</a>
                </div>
            </form>
        </div>
    </section>

    <section class="patrol-kpi-grid">
        <div class="patrol-kpi-card">
            <span>Titik patroli aktif</span>
            <strong><?php echo e($summary['total_checkpoints'] ?? 0); ?></strong>
        </div>
        <div class="patrol-kpi-card">
            <span>Scan tersimpan hari ini</span>
            <strong><?php echo e($summary['scans_today'] ?? 0); ?></strong>
        </div>
        <div class="patrol-kpi-card">
            <span>Checkpoint terakhir</span>
            <strong><?php echo e($summary['last_checkpoint'] ?? '-'); ?></strong>
        </div>
        <div class="patrol-kpi-card">
            <span>Jam scan terakhir</span>
            <strong><?php echo e($summary['last_scan_time'] ?? '-'); ?></strong>
        </div>
    </section>

    <section class="patrol-content-grid">
        <div class="card patrol-list-card">
            <div class="section-head compact-head">
                <div>
                    <h3 style="margin:0">Daftar Titik Patroli</h3>
                    <div class="muted">QR sebaiknya memuat kode titik seperti PT-001, PT-002, dan seterusnya.</div>
                </div>
            </div>
            <div class="patrol-checkpoint-grid">
                <?php foreach ($checkpoints as $point): ?>
                    <div class="patrol-checkpoint-item">
                        <div class="patrol-checkpoint-code"><?php echo e($point['kode_titik']); ?></div>
                        <strong><?php echo e($point['nama_titik']); ?></strong>
                        <div class="muted"><?php echo e($point['lokasi'] ?: '-'); ?></div>
                        <small><?php echo e($point['deskripsi'] ?: '-'); ?></small>
                    </div>
                <?php endforeach; ?>
                <?php if (!$checkpoints): ?>
                    <div class="muted">Belum ada titik patroli aktif.</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card patrol-log-card">
            <div class="section-head compact-head">
                <div>
                    <h3 style="margin:0">Riwayat Patroli Hari Ini</h3>
                    <div class="muted">Menampilkan checkpoint yang sudah discan hari ini.</div>
                </div>
            </div>
            <div class="table-wrap" style="margin-top:14px">
                <table>
                    <thead>
                        <tr>
                            <th>Jam</th>
                            <th>Kode</th>
                            <th>Titik</th>
                            <th>Status</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($todayLogs as $log): ?>
                            <tr>
                                <td><?php echo e($log['jam'] ?: '-'); ?></td>
                                <td><strong><?php echo e($log['kode_titik'] ?: $log['patrol_code']); ?></strong></td>
                                <td>
                                    <strong><?php echo e($log['nama_titik'] ?: '-'); ?></strong>
                                    <div class="muted small"><?php echo e($log['checkpoint_lokasi'] ?: '-'); ?></div>
                                </td>
                                <td>
                                    <span class="badge<?php echo ($log['status'] ?? '') === 'diluar-radius' ? ' badge-warning' : ''; ?>">
                                        <?php echo e(ucfirst(str_replace('-', ' ', (string) ($log['status'] ?: 'valid')))); ?>
                                    </span>
                                </td>
                                <td><?php echo e($log['notes'] ?: '-'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$todayLogs): ?>
                            <tr>
                                <td colspan="5" class="muted">Belum ada scan patroli hari ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<style>
.security-patrol-page{display:grid;gap:24px}
.security-patrol-hero{display:grid;justify-items:center;gap:14px;padding-top:10px}
.security-patrol-date{font-size:14px;font-weight:800;letter-spacing:.12em;color:#98a6c2}
.security-patrol-clock{display:flex;gap:10px;flex-wrap:wrap;justify-content:center}
.security-patrol-clock span{display:inline-flex;align-items:center;justify-content:center;min-width:48px;height:40px;padding:0 14px;border-radius:12px;background:#635bff;color:#fff;font-size:22px;font-weight:900;box-shadow:0 12px 24px rgba(99,91,255,.22)}
.security-patrol-actions{display:grid;gap:10px;justify-items:center}
.patrol-location-btn{display:inline-flex;align-items:center;gap:10px;height:48px;padding:0 22px;border:none;border-radius:16px;background:#5abf60;color:#fff;font-size:16px;font-weight:800;box-shadow:0 18px 32px rgba(90,191,96,.26);cursor:pointer}
.patrol-location-btn span{width:18px;height:18px;display:grid;place-items:center}
.patrol-location-btn svg,.patrol-open-camera svg,.patrol-scanner-icon svg,.patrol-scanner-badge svg{width:100%;height:100%;stroke:currentColor;stroke-width:1.8;fill:none;stroke-linecap:round;stroke-linejoin:round}
.patrol-location-status{font-size:12px;color:#7d8ca6}
.patrol-scanner-card{display:flex;justify-content:center}
.patrol-card-frame{position:relative;width:min(100%,720px);padding:28px;border-radius:28px;background:#f8f9fd;border:1px solid #e7ebf4;box-shadow:0 16px 40px rgba(15,23,42,.04);text-align:center}
.patrol-info-note{position:absolute;top:14px;right:14px;width:18px;height:18px;border-radius:50%;border:1px solid #b8c3d9;color:#71809c;font-size:12px;display:grid;place-items:center}
.patrol-scanner-icon{position:relative;width:76px;height:76px;margin:12px auto 16px;border-radius:50%;display:grid;place-items:center;background:#eef1ff;color:#736bff}
.patrol-scanner-icon svg{width:36px;height:36px}
.patrol-scanner-badge{position:absolute;right:-2px;bottom:2px;width:28px;height:28px;border-radius:12px;background:#fff;border:1px solid #dbe2f1;color:#736bff;display:grid;place-items:center;box-shadow:0 10px 18px rgba(15,23,42,.08)}
.patrol-scanner-badge svg{width:15px;height:15px}
.patrol-card-frame h3{margin:0;font-size:30px}
.patrol-card-frame p{margin:6px 0 0;color:#7c89a3}
.patrol-form{display:grid;gap:18px;margin-top:18px}
.patrol-scanner-panel{display:grid;gap:14px;justify-items:center}
.patrol-open-camera{display:inline-flex;align-items:center;justify-content:center;gap:10px;width:min(100%,280px);height:44px;padding:0 16px;border-radius:14px;border:1px solid #dde4f1;background:#fff;color:#5d6c86;font-weight:800;cursor:pointer}
.patrol-open-camera[disabled]{opacity:.65;cursor:not-allowed;background:#f3f5fa}
.patrol-open-camera span{width:16px;height:16px;display:grid;place-items:center}
.patrol-warning{font-size:12px;color:#ff3e52}
.patrol-video-wrap{width:min(100%,380px);border-radius:20px;overflow:hidden;background:#111827;box-shadow:0 12px 24px rgba(15,23,42,.14)}
.patrol-video-wrap video{display:block;width:100%;height:260px;object-fit:cover}
.patrol-manual-wrap{display:grid;gap:8px;width:min(100%,380px);text-align:left}
.patrol-manual-wrap label,.patrol-notes-wrap label{font-weight:700;color:#344256}
.patrol-manual-wrap input,.patrol-notes-wrap textarea{width:100%;border:1px solid #dbe3f0;background:#fff;border-radius:16px;padding:14px 16px;font-size:15px;outline:none}
.patrol-scanner-status{font-size:13px;color:#56637e}
.patrol-summary-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;text-align:left}
.patrol-summary-box{padding:16px 18px;border-radius:18px;background:#fff;border:1px solid #e2e8f4;display:grid;gap:6px}
.patrol-summary-box span{font-size:12px;font-weight:800;letter-spacing:.06em;color:#8a97b0;text-transform:uppercase}
.patrol-summary-box strong{font-size:18px;color:#1d2a42}
.patrol-summary-box small{color:#7b879f}
.patrol-notes-wrap{text-align:left}
.patrol-submit-row{display:flex;gap:10px;flex-wrap:wrap;justify-content:center}
.patrol-kpi-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}
.patrol-kpi-card{padding:20px 22px;border-radius:22px;background:#fff;border:1px solid #e7ebf4;box-shadow:0 12px 26px rgba(15,23,42,.04);display:grid;gap:10px}
.patrol-kpi-card span{font-size:12px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#8e9bb4}
.patrol-kpi-card strong{font-size:26px;color:#22314d}
.patrol-content-grid{display:grid;grid-template-columns:1.05fr .95fr;gap:18px}
.patrol-list-card,.patrol-log-card{border-radius:26px}
.patrol-checkpoint-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.patrol-checkpoint-item{padding:18px;border-radius:20px;background:#f8faff;border:1px solid #e4ebf5;display:grid;gap:8px}
.patrol-checkpoint-code{display:inline-flex;align-items:center;justify-content:center;width:max-content;min-width:76px;height:30px;padding:0 12px;border-radius:999px;background:#ede9ff;color:#5d4fff;font-size:12px;font-weight:800;letter-spacing:.08em}
.badge-warning{background:#fff5d8;color:#8d6c00}
@media (max-width: 1080px){.patrol-summary-grid,.patrol-kpi-grid,.patrol-content-grid,.patrol-checkpoint-grid{grid-template-columns:1fr 1fr}.patrol-content-grid{grid-template-columns:1fr}}
@media (max-width: 680px){.security-patrol-clock span{min-width:42px;height:38px;font-size:20px}.patrol-card-frame{padding:22px}.patrol-card-frame h3{font-size:26px}.patrol-summary-grid,.patrol-kpi-grid,.patrol-checkpoint-grid{grid-template-columns:1fr}.patrol-submit-row{flex-direction:column}.patrol-submit-row .btn{width:100%}}
</style>

<script>
(function () {
    var locationButton = document.querySelector('[data-get-location]');
    var locationStatus = document.querySelector('[data-location-status]');
    var latInput = document.querySelector('[data-gps-lat]');
    var lngInput = document.querySelector('[data-gps-lng]');
    var openScannerButton = document.querySelector('[data-open-scanner]');
    var scanWarning = document.querySelector('[data-scan-warning]');
    var scannerStatus = document.querySelector('[data-scanner-status]');
    var videoWrap = document.querySelector('[data-video-wrap]');
    var video = document.querySelector('[data-scanner-video]');
    var tokenInput = document.querySelector('[data-patrol-token]');
    var form = document.querySelector('[data-patrol-form]');
    var stream = null;
    var detector = null;
    var scanTimer = null;

    function setLocationStatus(text) {
        if (locationStatus) locationStatus.textContent = text;
    }

    function setScannerStatus(text) {
        if (scannerStatus) scannerStatus.textContent = text;
    }

    function stopScanner() {
        if (scanTimer) {
            window.clearInterval(scanTimer);
            scanTimer = null;
        }
        if (stream) {
            stream.getTracks().forEach(function (track) { track.stop(); });
            stream = null;
        }
        if (video) {
            video.pause();
            video.srcObject = null;
        }
    }

    function enableScanner() {
        if (openScannerButton) openScannerButton.disabled = false;
        if (scanWarning) scanWarning.textContent = 'Lokasi siap. Anda bisa mulai scan QR checkpoint.';
    }

    function getLocation() {
        if (!navigator.geolocation) {
            setLocationStatus('Browser ini belum mendukung GPS.');
            return;
        }
        setLocationStatus('Mengambil lokasi...');
        navigator.geolocation.getCurrentPosition(function (position) {
            if (latInput) latInput.value = position.coords.latitude;
            if (lngInput) lngInput.value = position.coords.longitude;
            setLocationStatus('Lokasi didapat: ' + position.coords.latitude.toFixed(6) + ', ' + position.coords.longitude.toFixed(6));
            enableScanner();
        }, function (error) {
            setLocationStatus(error && error.message ? error.message : 'Gagal mengambil lokasi.');
        }, {
            enableHighAccuracy: true,
            timeout: 15000,
            maximumAge: 0
        });
    }

    function applyScanResult(rawValue) {
        if (!rawValue || !tokenInput) return;
        tokenInput.value = rawValue;
        setScannerStatus('QR berhasil dibaca: ' + rawValue);
        stopScanner();
        if (videoWrap) videoWrap.hidden = true;
    }

    function startDetectorLoop() {
        if (!detector || !video) return;
        scanTimer = window.setInterval(function () {
            if (!video.videoWidth || !video.videoHeight) return;
            detector.detect(video).then(function (codes) {
                if (codes && codes.length > 0) {
                    var first = codes[0];
                    applyScanResult(first.rawValue || '');
                }
            }).catch(function () {
                setScannerStatus('Scanner aktif, arahkan kamera ke QR checkpoint.');
            });
        }, 900);
    }

    function startScanner() {
        if (!latInput || !latInput.value || !lngInput || !lngInput.value) {
            setLocationStatus('Ambil lokasi terlebih dahulu sebelum membuka scanner.');
            return;
        }
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            setScannerStatus('Browser ini belum mendukung kamera langsung. Masukkan kode titik secara manual.');
            return;
        }
        setScannerStatus('Mengaktifkan kamera scanner...');
        navigator.mediaDevices.getUserMedia({ video: { facingMode: { ideal: 'environment' } }, audio: false }).then(function (mediaStream) {
            stopScanner();
            stream = mediaStream;
            if (videoWrap) videoWrap.hidden = false;
            video.srcObject = mediaStream;
            video.play();
            if ('BarcodeDetector' in window) {
                try {
                    detector = new window.BarcodeDetector({ formats: ['qr_code'] });
                    setScannerStatus('Scanner aktif. Arahkan kamera ke QR checkpoint.');
                    startDetectorLoop();
                } catch (error) {
                    detector = null;
                    setScannerStatus('BarcodeDetector tidak siap. Gunakan input manual untuk kode titik.');
                }
            } else {
                setScannerStatus('Browser ini belum mendukung auto scan QR. Gunakan input manual untuk kode titik.');
            }
        }).catch(function (error) {
            setScannerStatus('Kamera gagal diakses: ' + (error && error.message ? error.message : 'izin ditolak'));
        });
    }

    function updateClock() {
        var now = new Date();
        var hour = String(now.getHours()).padStart(2, '0');
        var minute = String(now.getMinutes()).padStart(2, '0');
        var second = String(now.getSeconds()).padStart(2, '0');
        var hourEl = document.querySelector('[data-clock-hour]');
        var minuteEl = document.querySelector('[data-clock-minute]');
        var secondEl = document.querySelector('[data-clock-second]');
        if (hourEl) hourEl.textContent = hour;
        if (minuteEl) minuteEl.textContent = minute;
        if (secondEl) secondEl.textContent = second;
    }

    if (locationButton) locationButton.addEventListener('click', getLocation);
    if (openScannerButton) openScannerButton.addEventListener('click', startScanner);
    if (form) {
        form.addEventListener('submit', function (event) {
            if (!latInput || !latInput.value || !lngInput || !lngInput.value) {
                event.preventDefault();
                setLocationStatus('Lokasi GPS belum tersedia.');
                return;
            }
            if (!tokenInput || tokenInput.value.trim() === '') {
                event.preventDefault();
                setScannerStatus('QR belum discan. Isi kode titik atau scan QR terlebih dahulu.');
            }
        });
    }

    updateClock();
    window.setInterval(updateClock, 1000);
})();
</script>
