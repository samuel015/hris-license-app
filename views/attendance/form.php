<?php
$canChooseEmployee = Auth::isAdmin();
$todayRecord = $todayRecord ?? null;
$todayShift = $todayShift ?? null;
$todayLocation = $todayLocation ?? null;
$quickState = $quickState ?? 'checkin';
$requestedQuickAction = $requestedQuickAction ?? null;
$quickActionStatus = $quickActionStatus ?? 'ready';
$quickActionMessage = $quickActionMessage ?? '';
$canQuickAttendance = !empty($canQuickAttendance);
$isCompleted = $quickState === 'completed';
$effectiveAction = $requestedQuickAction ?: ($quickState === 'checkout' ? 'checkout' : 'checkin');
$quickActionLabel = $effectiveAction === 'checkout' ? 'Absen Keluar' : 'Absen Masuk';
$quickActionHint = $effectiveAction === 'checkout'
    ? 'Selesaikan absensi pulang dengan foto verifikasi dan GPS lokasi kerja.'
    : 'Mulai absensi masuk dengan foto verifikasi dan GPS lokasi kerja.';
$themeMode = $effectiveAction === 'checkout' ? 'checkout' : 'checkin';
$themeTitle = $effectiveAction === 'checkout' ? 'Absen Keluar' : 'Absen Masuk';
$themeClock = date('H.i');
$themeDate = date('d M');
?>

<?php if ($canQuickAttendance): ?>
<div class="attendance-flow attendance-flow-<?php echo e($themeMode); ?>">
    <div class="attendance-flow-hero">
        <div class="attendance-flow-hero-meta">
            <div class="attendance-flow-badge">Absensi Harian</div>
            <h2><?php echo e($themeTitle); ?></h2>
            <p><?php echo e($quickActionHint); ?></p>
        </div>
        <div class="attendance-flow-hero-time">
            <strong><?php echo e($themeClock); ?></strong>
            <span><?php echo e($themeDate); ?></span>
        </div>
    </div>

    <div class="attendance-flow-grid">
        <div class="attendance-flow-camera-card">
            <div class="attendance-flow-card-head">
                <div>
                    <h3>Foto Verifikasi</h3>
                    <span>Gunakan kamera depan untuk validasi absensi.</span>
                </div>
                <div class="attendance-flow-switch">
                    <a class="attendance-switch-btn<?php echo $themeMode === 'checkin' ? ' active' : ''; ?>" href="index.php?route=attendance/in">Masuk</a>
                    <a class="attendance-switch-btn<?php echo $themeMode === 'checkout' ? ' active' : ''; ?>" href="index.php?route=attendance/out">Keluar</a>
                </div>
            </div>

            <?php if ($quickActionMessage !== ''): ?>
                <div class="alert <?php echo $quickActionStatus === 'blocked' ? 'alert-error' : 'alert-success'; ?>"><?php echo e($quickActionMessage); ?></div>
            <?php endif; ?>

            <?php if ($quickActionStatus === 'ready'): ?>
                <form method="post" action="index.php?route=attendance/quick-save" enctype="multipart/form-data" class="attendance-flow-form" data-camera-form>
                    <input type="hidden" name="attendance_action" value="<?php echo e($effectiveAction); ?>">
                    <input type="hidden" name="attendance_photo_data" value="" data-photo-data>
                    <input type="hidden" name="latitude" data-gps-lat>
                    <input type="hidden" name="longitude" data-gps-lng>

                    <div class="camera-shell" data-camera-shell>
                        <div class="camera-preview-wrap">
                            <video playsinline autoplay muted data-camera-video></video>
                            <canvas data-camera-canvas hidden></canvas>
                            <img alt="Preview foto verifikasi" data-camera-preview style="display:none">
                            <div class="camera-empty" data-camera-empty>Aktifkan kamera untuk mengambil foto verifikasi kehadiran.</div>
                        </div>
                        <div class="camera-actions">
                            <button type="button" class="attendance-inline-btn secondary" data-camera-start>Aktifkan Kamera</button>
                            <button type="button" class="attendance-inline-btn secondary" data-camera-capture>Ambil Foto</button>
                            <button type="button" class="attendance-inline-btn secondary" data-camera-retake>Ulangi Foto</button>
                        </div>
                        <div class="attendance-helper" data-camera-status>Kamera belum aktif.</div>
                        <details class="camera-fallback">
                            <summary>Pakai upload file jika kamera browser gagal</summary>
                            <div style="margin-top:10px">
                                <input type="file" name="attendance_photo" accept="image/jpeg,image/png,image/webp" capture="user">
                            </div>
                        </details>
                    </div>

                    <div class="attendance-flow-info-grid">
                        <div class="attendance-mini-card">
                            <span>Shift Hari Ini</span>
                            <strong><?php echo e($todayShift['nama_shift'] ?? 'Belum ada shift'); ?></strong>
                            <small><?php echo e(($todayShift['jam_masuk'] ?? '--:--') . ' - ' . ($todayShift['jam_keluar'] ?? '--:--')); ?></small>
                        </div>
                        <div class="attendance-mini-card">
                            <span>Lokasi Kerja</span>
                            <strong><?php echo e($todayLocation['nama_lokasi'] ?? 'Belum diatur'); ?></strong>
                            <small>Radius <?php echo e($todayLocation['radius'] ?? '0'); ?> meter</small>
                        </div>
                        <div class="attendance-mini-card">
                            <span>Status Masuk</span>
                            <strong><?php echo e($todayRecord['jam_absen'] ?? '-'); ?></strong>
                            <small>Jam masuk hari ini</small>
                        </div>
                        <div class="attendance-mini-card">
                            <span>Status Keluar</span>
                            <strong><?php echo e($todayRecord['jam_pulang'] ?? '-'); ?></strong>
                            <small>Jam pulang hari ini</small>
                        </div>
                    </div>

                    <div class="attendance-gps-box">
                        <div>
                            <strong>GPS Kehadiran</strong>
                            <span data-location-status>Belum mengambil lokasi.</span>
                        </div>
                        <button type="button" class="attendance-inline-btn secondary" data-get-location>Ambil Lokasi Saat Ini</button>
                    </div>

                    <div class="attendance-note-block">
                        <label>Catatan</label>
                        <textarea name="note" placeholder="Contoh: mulai shift pagi, closing shift malam, atau catatan operasional lainnya."></textarea>
                    </div>

                    <div class="attendance-submit-row">
                        <button class="attendance-submit-btn" type="submit"><?php echo e($quickActionLabel); ?></button>
                        <?php if (Auth::isAdmin()): ?><a class="attendance-inline-link" href="index.php?route=attendance">Lihat Data Absen</a><?php else: ?><a class="attendance-inline-link" href="index.php?route=notifications">Info HR</a><?php endif; ?>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if ($canChooseEmployee): ?>
<div class="card" style="margin-top:18px">
    <div class="section-head compact-head">
        <div>
            <h3 style="margin:0"><?php echo e(isset($row['id']) ? 'Edit Absensi Manual' : 'Input / Koreksi Absensi Manual'); ?></h3>
            <div class="muted">Panel HR untuk koreksi, input khusus, atau penyesuaian administratif.</div>
        </div>
    </div>
    <form method="post" action="index.php?route=attendance/save">
        <input type="hidden" name="id" value="<?php echo e(isset($row['id']) ? $row['id'] : ''); ?>">
        <div class="form-grid">
            <div><label>Pegawai</label><select name="user_id"><?php foreach ($users as $user): ?><option value="<?php echo e($user['id']); ?>" <?php echo (isset($row['user_id']) && (int) $row['user_id'] === (int) $user['id']) ? 'selected' : ''; ?>><?php echo e($user['name']); ?></option><?php endforeach; ?></select></div>
            <div><label>Shift</label><select name="shift_id"><?php foreach ($shifts as $shift): ?><option value="<?php echo e($shift['id']); ?>" <?php echo (isset($row['shift_id']) && (int) $row['shift_id'] === (int) $shift['id']) ? 'selected' : ''; ?>><?php echo e($shift['nama_shift']); ?></option><?php endforeach; ?></select></div>
            <div><label>Tanggal</label><input type="date" name="tanggal" value="<?php echo e(isset($row['tanggal']) ? $row['tanggal'] : date('Y-m-d')); ?>"></div>
            <div><label>Jam Masuk</label><input type="time" name="jam_absen" value="<?php echo e(isset($row['jam_absen']) ? $row['jam_absen'] : ''); ?>"></div>
            <div><label>Jam Pulang</label><input type="time" name="jam_pulang" value="<?php echo e(isset($row['jam_pulang']) ? $row['jam_pulang'] : ''); ?>"></div>
            <div><label>Status</label><select name="status_absen"><option value="hadir" <?php echo (!isset($row['status_absen']) || $row['status_absen'] === 'hadir') ? 'selected' : ''; ?>>hadir</option><option value="izin" <?php echo (isset($row['status_absen']) && $row['status_absen'] === 'izin') ? 'selected' : ''; ?>>izin</option><option value="mangkir" <?php echo (isset($row['status_absen']) && $row['status_absen'] === 'mangkir') ? 'selected' : ''; ?>>mangkir</option><option value="belum_absen" <?php echo (isset($row['status_absen']) && $row['status_absen'] === 'belum_absen') ? 'selected' : ''; ?>>belum_absen</option></select></div>
            <div><label>Keterangan Masuk</label><input type="text" name="keterangan_masuk" value="<?php echo e(isset($row['keterangan_masuk']) ? $row['keterangan_masuk'] : ''); ?>"></div>
            <div><label>Keterangan Pulang</label><input type="text" name="keterangan_pulang" value="<?php echo e(isset($row['keterangan_pulang']) ? $row['keterangan_pulang'] : ''); ?>"></div>
            <div style="grid-column:1/-1"><label>Deskripsi</label><textarea name="deskripsi"><?php echo e(isset($row['deskripsi']) ? $row['deskripsi'] : ''); ?></textarea></div>
        </div>
        <div class="actions" style="margin-top:18px"><button class="btn" type="submit">Simpan Absensi</button><a class="btn btn-outline" href="index.php?route=attendance">Kembali</a></div>
    </form>
</div>
<?php endif; ?>

<style>
.attendance-flow{display:flex;flex-direction:column;gap:20px}.attendance-flow-hero{display:flex;align-items:center;justify-content:space-between;gap:18px;padding:26px 28px;border-radius:28px;color:#fff;box-shadow:0 22px 44px rgba(15,23,42,.12)}.attendance-flow-checkin .attendance-flow-hero{background:linear-gradient(135deg,#059669,#047857)}.attendance-flow-checkout .attendance-flow-hero{background:linear-gradient(135deg,#ef4444,#be123c)}.attendance-flow-badge{display:inline-flex;align-items:center;padding:8px 12px;border-radius:999px;background:rgba(255,255,255,.15);font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}.attendance-flow-hero h2{margin:12px 0 8px;font-size:32px}.attendance-flow-hero p{margin:0;max-width:760px;color:rgba(255,255,255,.88);line-height:1.6}.attendance-flow-hero-time{text-align:right;min-width:100px}.attendance-flow-hero-time strong{display:block;font-size:32px;line-height:1}.attendance-flow-hero-time span{display:block;margin-top:6px;color:rgba(255,255,255,.82)}.attendance-flow-grid{display:grid;grid-template-columns:minmax(0,1fr);gap:18px}.attendance-flow-camera-card{background:#fff;border:1px solid #e5edf6;border-radius:28px;box-shadow:0 18px 36px rgba(15,23,42,.05);padding:24px}.attendance-flow-card-head{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:18px}.attendance-flow-card-head h3{margin:0;font-size:22px;color:#10203d}.attendance-flow-card-head span{display:block;margin-top:6px;color:#64748b;font-size:14px}.attendance-flow-switch{display:flex;gap:10px;flex-wrap:wrap}.attendance-switch-btn{display:inline-flex;align-items:center;justify-content:center;min-width:110px;height:42px;padding:0 18px;border-radius:999px;background:#f8fafc;border:1px solid #dbe5f0;color:#334155;text-decoration:none;font-weight:700}.attendance-switch-btn.active{color:#fff;border-color:transparent}.attendance-flow-checkin .attendance-switch-btn.active{background:#059669}.attendance-flow-checkout .attendance-switch-btn.active{background:#ef4444}.camera-shell{display:grid;gap:14px}.camera-preview-wrap{position:relative;border-radius:22px;overflow:hidden;background:#0f172a;min-height:360px;display:flex;align-items:center;justify-content:center}.camera-preview-wrap video,.camera-preview-wrap img{width:100%;height:100%;min-height:360px;object-fit:cover;background:#0f172a}.camera-empty{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;padding:20px;text-align:center;color:#cbd5e1;background:rgba(15,23,42,.82)}.camera-actions{display:flex;gap:10px;flex-wrap:wrap}.attendance-inline-btn{display:inline-flex;align-items:center;justify-content:center;height:44px;padding:0 18px;border:none;border-radius:14px;font-weight:800;cursor:pointer}.attendance-inline-btn.secondary{background:#eef2ff;color:#334155}.attendance-helper{font-size:13px;color:#64748b}.camera-fallback summary{cursor:pointer;color:#475569}.attendance-flow-info-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin-top:6px}.attendance-mini-card{display:flex;flex-direction:column;gap:6px;padding:16px;border-radius:18px;background:#f8fafc;border:1px solid #e5edf6}.attendance-mini-card span{font-size:12px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#94a3b8}.attendance-mini-card strong{font-size:18px;color:#10203d;line-height:1.3}.attendance-mini-card small{font-size:13px;color:#64748b}.attendance-gps-box{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;padding:16px 18px;border-radius:18px;background:#f8fafc;border:1px solid #e5edf6;margin-top:14px}.attendance-gps-box strong{display:block;color:#10203d}.attendance-gps-box span{display:block;margin-top:4px;color:#64748b;font-size:13px}.attendance-note-block{display:grid;gap:8px;margin-top:14px}.attendance-note-block label{font-size:12px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#94a3b8}.attendance-note-block textarea{width:100%;min-height:120px;padding:14px 16px;border-radius:18px;border:1px solid #dbe5f0;background:#fff;color:#0f172a;resize:vertical}.attendance-submit-row{display:flex;align-items:center;gap:14px;flex-wrap:wrap;margin-top:18px}.attendance-submit-btn{display:inline-flex;align-items:center;justify-content:center;min-width:220px;height:54px;border:none;border-radius:18px;color:#fff;font-size:16px;font-weight:800;cursor:pointer;box-shadow:0 16px 30px rgba(15,23,42,.12)}.attendance-flow-checkin .attendance-submit-btn{background:linear-gradient(135deg,#10b981,#059669)}.attendance-flow-checkout .attendance-submit-btn{background:linear-gradient(135deg,#ef4444,#e11d48)}.attendance-inline-link{color:#475569;text-decoration:none;font-weight:700}.attendance-inline-link:hover{text-decoration:underline}.quick-attendance-form .soft-panel{border:1px dashed rgba(148,163,184,.55)}@media (max-width:768px){.attendance-flow-hero{padding:22px}.attendance-flow-hero h2{font-size:28px}.attendance-flow-hero-time{text-align:left}.camera-preview-wrap,.camera-preview-wrap video,.camera-preview-wrap img{min-height:260px}}
</style>

<script>
(function () {
    var button = document.querySelector('[data-get-location]');
    var latInput = document.querySelector('[data-gps-lat]');
    var lngInput = document.querySelector('[data-gps-lng]');
    var status = document.querySelector('[data-location-status]');
    var form = document.querySelector('[data-camera-form]');
    var hiddenPhoto = document.querySelector('[data-photo-data]');
    var video = document.querySelector('[data-camera-video]');
    var canvas = document.querySelector('[data-camera-canvas]');
    var preview = document.querySelector('[data-camera-preview]');
    var emptyState = document.querySelector('[data-camera-empty]');
    var cameraStatus = document.querySelector('[data-camera-status]');
    var startButton = document.querySelector('[data-camera-start]');
    var captureButton = document.querySelector('[data-camera-capture]');
    var retakeButton = document.querySelector('[data-camera-retake]');
    var stream = null;

    function setStatus(text) {
        if (status) status.textContent = text;
    }

    function setCameraStatus(text) {
        if (cameraStatus) cameraStatus.textContent = text;
    }

    function stopStream() {
        if (!stream) return;
        stream.getTracks().forEach(function (track) { track.stop(); });
        stream = null;
    }

    function startCamera() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia || !video) {
            setCameraStatus('Browser ini belum mendukung kamera langsung. Pakai upload file cadangan.');
            return;
        }
        setCameraStatus('Mengaktifkan kamera...');
        navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false }).then(function (mediaStream) {
            stopStream();
            stream = mediaStream;
            video.srcObject = mediaStream;
            video.style.display = 'block';
            if (preview) preview.style.display = 'none';
            if (emptyState) emptyState.style.display = 'none';
            setCameraStatus('Kamera aktif. Silakan ambil foto verifikasi.');
        }).catch(function (error) {
            setCameraStatus('Kamera gagal diakses: ' + (error && error.message ? error.message : 'izin ditolak'));
        });
    }

    function capturePhoto() {
        if (!video || !canvas || !hiddenPhoto) return;
        if (!stream) {
            setCameraStatus('Aktifkan kamera terlebih dahulu.');
            return;
        }
        var width = video.videoWidth || 720;
        var height = video.videoHeight || 960;
        canvas.width = width;
        canvas.height = height;
        var ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, width, height);
        var dataUrl = canvas.toDataURL('image/jpeg', 0.92);
        hiddenPhoto.value = dataUrl;
        if (preview) {
            preview.src = dataUrl;
            preview.style.display = 'block';
        }
        video.style.display = 'none';
        setCameraStatus('Foto verifikasi berhasil diambil dan siap dikirim.');
        stopStream();
    }

    function retakePhoto() {
        if (hiddenPhoto) hiddenPhoto.value = '';
        if (preview) {
            preview.src = '';
            preview.style.display = 'none';
        }
        if (emptyState) emptyState.style.display = 'none';
        startCamera();
    }

    function getLocation() {
        if (!navigator.geolocation) {
            setStatus('Browser ini belum mendukung GPS.');
            return;
        }

        setStatus('Mengambil lokasi...');
        navigator.geolocation.getCurrentPosition(function (position) {
            if (latInput) latInput.value = position.coords.latitude;
            if (lngInput) lngInput.value = position.coords.longitude;
            setStatus('Lokasi GPS berhasil diambil.');
        }, function (error) {
            var message = 'Gagal mengambil lokasi.';
            if (error && error.message) {
                message = error.message;
            }
            setStatus(message);
        }, {
            enableHighAccuracy: true,
            timeout: 15000,
            maximumAge: 0
        });
    }

    if (button) button.addEventListener('click', getLocation);
    if (startButton) startButton.addEventListener('click', startCamera);
    if (captureButton) captureButton.addEventListener('click', capturePhoto);
    if (retakeButton) retakeButton.addEventListener('click', retakePhoto);

    if (form) {
        form.addEventListener('submit', function (event) {
            var hasCameraPhoto = hiddenPhoto && hiddenPhoto.value.trim() !== '';
            var fallbackInput = form.querySelector('input[type="file"][name="attendance_photo"]');
            var hasFallbackFile = fallbackInput && fallbackInput.files && fallbackInput.files.length > 0;
            if (!hasCameraPhoto && !hasFallbackFile) {
                event.preventDefault();
                setCameraStatus('Ambil selfie dari kamera atau upload foto cadangan terlebih dahulu.');
                return;
            }
            if ((!latInput || !latInput.value) || (!lngInput || !lngInput.value)) {
                event.preventDefault();
                setStatus('GPS belum diambil. Klik Ambil Lokasi Saat Ini terlebih dahulu.');
            }
        });
    }

    getLocation();
    startCamera();
    window.addEventListener('beforeunload', stopStream);
})();
</script>
