<?php
$mode = ($mode ?? 'checkin') === 'checkout' ? 'checkout' : 'checkin';
$isCheckout = $mode === 'checkout';
$pageTitle = $isCheckout ? 'Absen Keluar' : 'Absen Masuk';
$themeColor = $isCheckout ? '#ea0048' : '#079764';
$themeSoft = $isCheckout ? '#f3a0b7' : '#95d7c3';
$clockText = date('H.i');
$dateText = date('d M');
$office = $office ?? null;
$officeName = trim((string) ($office['name'] ?? 'Lokasi kantor belum diatur'));
$allowedRadius = (float) ($office['radius'] ?? 1000);
$recognitionEmployees = [];
foreach (($employees ?? []) as $employee) {
    $facePhoto = trim((string) ($employee['foto_face_recognition'] ?? ''));
    if ($facePhoto === '') {
        continue;
    }
    $recognitionEmployees[] = [
        'id' => (int) ($employee['id'] ?? 0),
        'name' => (string) ($employee['name'] ?? 'Pegawai'),
        'photo' => asset($facePhoto),
    ];
}
$officePayload = [
    'name' => $officeName,
    'lat' => isset($office['lat']) ? (float) $office['lat'] : null,
    'lng' => isset($office['lng']) ? (float) $office['lng'] : null,
    'radius' => $allowedRadius,
];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($pageTitle); ?> · Face Scan</title>
    <style>
        :root{
            --theme:<?php echo e($themeColor); ?>;
            --theme-soft:<?php echo e($themeSoft); ?>;
            --page:#edf0f6;
            --ink:#182338;
            --muted:#7e8aa6;
            --card:#1f2940;
            --ok:#dff4ea;
            --ok-text:#167d58;
            --danger:#ffe4ea;
            --danger-text:#b42343;
            --line:#d8e1ed;
        }
        *{box-sizing:border-box}
        html,body{margin:0;padding:0;font-family:Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;background:var(--page);color:var(--ink)}
        body{min-height:100vh}
        button,input,select,textarea{font:inherit}
        .topbar{height:86px;background:var(--theme);color:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 16px 0 14px;box-shadow:0 2px 18px rgba(20,34,56,.08)}
        .topbar-center{text-align:center;flex:1}
        .topbar-title{margin:0;font-size:25px;font-weight:800;line-height:1.08}
        .topbar-sub{display:block;margin-top:4px;font-size:11px;letter-spacing:.08em;font-weight:700;opacity:.88;text-transform:uppercase}
        .topbar-side{width:84px;display:flex;justify-content:flex-start}
        .topbar-time{width:84px;text-align:right}
        .topbar-time strong{display:block;font-size:14px;font-weight:800}
        .topbar-time span{display:block;font-size:10px;opacity:.8;margin-top:2px}
        .back-btn{width:30px;height:30px;border-radius:999px;border:1px solid rgba(255,255,255,.35);display:grid;place-items:center;color:#fff;text-decoration:none;background:rgba(255,255,255,.10)}
        .back-btn svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .page{max-width:430px;margin:0 auto;padding:22px 18px 42px}
        .headline{text-align:center;margin-bottom:16px}
        .headline h1{margin:0 0 6px;font-size:22px;font-weight:800;color:#10203d}
        .headline p{margin:0;color:#8c98b0;font-size:13px;line-height:1.45}
        .flash{margin:0 0 14px;padding:12px 14px;border-radius:16px;font-size:13px;font-weight:700}
        .flash.ok{background:var(--ok);color:var(--ok-text);border:1px solid rgba(22,125,88,.14)}
        .flash.err{background:var(--danger);color:var(--danger-text);border:1px solid rgba(180,35,67,.12)}
        .identity-box{margin-bottom:16px;background:#fff;border:1px solid var(--line);border-radius:22px;padding:16px;box-shadow:0 10px 20px rgba(15,23,42,.04)}
        .identity-label{display:block;margin-bottom:10px;font-size:12px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#73829d}
        .identity-row{display:flex;gap:12px;align-items:flex-start}
        .identity-avatar{width:46px;height:46px;border-radius:16px;flex:0 0 46px;display:grid;place-items:center;color:#fff;font-size:18px;font-weight:900;background:linear-gradient(180deg,var(--theme) 0%, rgba(24,35,56,.9) 100%);box-shadow:0 14px 22px rgba(15,23,42,.12)}
        .identity-main{min-width:0;flex:1}
        .identity-name{display:block;font-size:18px;line-height:1.2;font-weight:800;color:#101b31}
        .identity-help{display:block;margin-top:4px;font-size:13px;line-height:1.5;color:#75829c}
        .identity-badge{display:inline-flex;align-items:center;justify-content:center;min-height:28px;margin-top:10px;padding:0 12px;border-radius:999px;font-size:12px;font-weight:800;letter-spacing:.04em}
        .identity-box.state-pending .identity-badge{background:#eef2ff;color:#4f46e5}
        .identity-box.state-success .identity-badge{background:#dff4ea;color:#167d58}
        .identity-box.state-error .identity-badge{background:#ffe4ea;color:#b42343}
        .camera-card{position:relative;border-radius:30px;background:#222b42;border:3px solid rgba(255,255,255,.75);overflow:hidden;min-height:460px;box-shadow:0 16px 30px rgba(15,23,42,.12)}
        .camera-card video,.camera-card img{width:100%;height:460px;display:block;object-fit:cover;background:#222b42;transform:scaleX(-1)}
        .camera-card canvas{display:none}
        .camera-empty{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;padding:24px;text-align:center;color:#d4dbeb;font-size:13px;line-height:1.6}
        .camera-overlay{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:28px;text-align:center;color:#fff;background:rgba(34,43,66,.92)}
        .camera-overlay.hidden,.camera-empty.hidden,.camera-hint.hidden,.capture-status.hidden,.manual-inner.hidden{display:none}
        .camera-overlay svg{width:34px;height:34px;stroke:#ff6a88;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;margin-bottom:10px}
        .camera-overlay strong{font-size:18px;font-weight:800}
        .camera-overlay p{margin:7px 0 0;font-size:12px;line-height:1.55;color:#cad2e3;max-width:260px}
        .camera-hint,.capture-status{position:absolute;left:14px;right:14px;z-index:2;background:rgba(7,17,34,.58);backdrop-filter:blur(10px);color:#fff;border-radius:14px;padding:10px 12px;font-size:12px;text-align:center}
        .camera-hint{bottom:14px}
        .capture-status{top:14px}
        .retry-btn,.ghost-btn{margin-top:14px;border:none;border-radius:999px;padding:10px 16px;background:rgba(255,255,255,.14);color:#fff;font-weight:800;cursor:pointer}
        .location-box{margin-top:18px;display:flex;align-items:center;gap:10px;padding:14px 16px;border-radius:20px;background:#dfeee8;border:1px solid #b7e3cf;color:#128257;box-shadow:0 10px 18px rgba(18,130,87,.06)}
        .location-box.error{background:#fff0f4;border-color:#fecdd3;color:#b42343}
        .location-icon{width:24px;height:24px;border-radius:999px;background:#0bb36d;color:#fff;display:grid;place-items:center;flex:0 0 24px}
        .location-box.error .location-icon{background:#ef476f}
        .location-icon svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .location-box strong{display:block;font-size:12px;font-weight:800}
        .location-box span{display:block;font-size:12px;line-height:1.45}
        .submit-btn{margin-top:18px;width:100%;height:56px;border:none;border-radius:20px;background:<?php echo $isCheckout ? 'linear-gradient(180deg,#ef8fb0 0%,#df84a8 100%)' : 'linear-gradient(180deg,#8fd5c2 0%,#7ec9b5 100%)'; ?>;color:#fff;font-size:15px;font-weight:900;letter-spacing:.06em;cursor:pointer;box-shadow:0 14px 24px rgba(122,138,163,.18)}
        .submit-btn:disabled{opacity:.72;cursor:not-allowed}
        .submit-btn .icon{display:inline-flex;vertical-align:middle;margin-right:8px}
        .submit-btn svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .tools{margin-top:14px;display:flex;justify-content:center;gap:12px;flex-wrap:wrap}
        .tools a,.tools button{border:none;background:transparent;padding:0;color:#6c7892;font-size:13px;font-weight:800;cursor:pointer;text-decoration:none}
        .tools a.active{color:#101b31}
        .panel{margin-top:18px;background:#fff;border:1px solid var(--line);border-radius:22px;padding:16px 16px 14px;box-shadow:0 10px 20px rgba(15,23,42,.04)}
        .panel summary{cursor:pointer;font-weight:800;color:#24314d;list-style:none}
        .panel summary::-webkit-details-marker{display:none}
        .panel small{display:block;margin-top:6px;color:#8693aa;line-height:1.5}
        .field{margin-top:14px}
        .field label{display:block;margin-bottom:8px;font-size:12px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#74819c}
        .field select,.field textarea,.field input[type="file"]{width:100%;border:1px solid #d9e2ee;border-radius:14px;padding:12px 14px;background:#f8fafc;color:#13213a;font:inherit}
        .field textarea{min-height:92px;resize:vertical}
        .field-help{margin-top:8px;font-size:12px;color:#8894aa;line-height:1.5}
        .footer-note{margin-top:16px;text-align:center;color:#8a95ab;font-size:12px;line-height:1.55}
        @media (max-width:480px){
            .topbar{height:80px}
            .topbar-title{font-size:22px}
            .page{padding:18px 14px 34px}
            .camera-card,.camera-card video,.camera-card img{min-height:420px;height:420px}
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-side">
            <a class="back-btn" href="<?php echo e(route('login')); ?>" aria-label="Kembali ke login">
                <svg viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6"></path></svg>
            </a>
        </div>
        <div class="topbar-center">
            <h1 class="topbar-title"><?php echo e($pageTitle); ?></h1>
            <span class="topbar-sub">Face Scan AI</span>
        </div>
        <div class="topbar-time">
            <strong data-live-clock><?php echo e($clockText); ?></strong>
            <span data-live-date><?php echo e($dateText); ?></span>
        </div>
    </header>

    <main class="page">
        <div class="headline">
            <h1>Pindai Wajah</h1>
            <p>Setelah izin kamera dan lokasi disetujui, verifikasi otomatis langsung aktif. Selfie akan diambil otomatis dan absensi hanya bisa dilakukan maksimal 1 km dari lokasi kerja.</p>
        </div>

        <?php if (!empty($success)): ?>
            <div class="flash ok"><?php echo e($success); ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="flash err"><?php echo e($error); ?></div>
        <?php endif; ?>

        <form method="post" action="<?php echo e(route('public-attendance/save')); ?>" enctype="multipart/form-data" data-face-form>
            <input type="hidden" name="attendance_action" value="<?php echo e($mode); ?>">
            <input type="hidden" name="attendance_photo_data" value="" data-photo-data>
            <input type="hidden" name="latitude" value="" data-gps-lat>
            <input type="hidden" name="longitude" value="" data-gps-lng>
            <input type="hidden" name="user_id" value="" data-user-id>

            <div class="identity-box state-pending" data-identity-box>
                <span class="identity-label">Identitas Pegawai</span>
                <div class="identity-row">
                    <div class="identity-avatar" data-identity-avatar>AI</div>
                    <div class="identity-main">
                        <strong class="identity-name" data-identity-name>Menunggu verifikasi otomatis</strong>
                        <span class="identity-help" data-identity-help><?php echo !empty($recognitionEmployees) ? 'Sistem akan mengenali pegawai dari data wajah yang sudah terdaftar lalu mengirim absensi otomatis.' : 'Belum ada data wajah terdaftar. Foto akan tetap diambil otomatis, lalu pilih pegawai manual pada panel cadangan.'; ?></span>
                        <span class="identity-badge" data-identity-badge><?php echo !empty($recognitionEmployees) ? 'AI siap digunakan' : 'Mode manual cadangan'; ?></span>
                    </div>
                </div>
            </div>

            <div class="camera-card" data-camera-shell>
                <video playsinline autoplay muted data-camera-video hidden></video>
                <img alt="Preview selfie absensi" data-camera-preview hidden>
                <canvas data-camera-canvas hidden></canvas>
                <div class="camera-empty" data-camera-empty>
                    Aplikasi akan meminta izin kamera depan dan lokasi, lalu memulai verifikasi otomatis.
                </div>
                <div class="camera-overlay" data-camera-overlay>
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 8v5"></path><path d="M12 16h.01"></path></svg>
                    <strong data-camera-title>Meminta izin perangkat...</strong>
                    <p data-camera-status>Setujui izin kamera dan lokasi agar absensi bisa langsung diproses.</p>
                    <button class="retry-btn" type="button" data-camera-retry hidden>Coba Lagi</button>
                </div>
                <div class="capture-status hidden" data-capture-status></div>
                <div class="camera-hint hidden" data-camera-hint>Begitu kamera dan GPS siap, selfie verifikasi akan diambil otomatis.</div>
            </div>

            <div class="location-box" data-location-box>
                <div class="location-icon">
                    <svg viewBox="0 0 24 24"><path d="M12 21s7-4.35 7-11a7 7 0 1 0-14 0c0 6.65 7 11 7 11Z"></path><circle cx="12" cy="10" r="2.5"></circle></svg>
                </div>
                <div>
                    <strong data-location-title>Validasi lokasi kerja</strong>
                    <span data-location-status><?php echo $office ? e($officeName . ' · radius maks ' . (int) $allowedRadius . ' m') : 'Lokasi kerja belum diatur di sistem.'; ?></span>
                </div>
            </div>

            <button class="submit-btn" type="submit" data-submit-btn>
                <span class="icon"><svg viewBox="0 0 24 24"><path d="M4 7h4l2-2h4l2 2h4v11H4z"></path><circle cx="12" cy="13" r="3.5"></circle></svg></span>
                VERIFIKASI SEKARANG
            </button>

            <div class="tools">
                <a href="<?php echo e(route('attendance/in')); ?>" class="<?php echo !$isCheckout ? 'active' : ''; ?>">Absen In</a>
                <span>•</span>
                <a href="<?php echo e(route('attendance/out')); ?>" class="<?php echo $isCheckout ? 'active' : ''; ?>">Absen Out</a>
                <span>•</span>
                <button type="button" data-location-refresh>Refresh GPS</button>
                <span>•</span>
                <button type="button" data-retake-photo>Foto Ulang</button>
            </div>

            <details class="panel" data-manual-panel>
                <summary>Cadangan identitas dan foto manual</summary>
                <small>Panel ini otomatis terbuka kalau AI tidak menemukan wajah, data wajah pegawai belum tersedia, atau kamera ditolak browser.</small>

                <div class="manual-inner" data-manual-inner>
                    <div class="field">
                        <label for="user_id_manual">Pegawai</label>
                        <select id="user_id_manual" data-employee-select>
                            <option value="">Pilih pegawai</option>
                            <?php foreach (($employees ?? []) as $employee): ?>
                                <option value="<?php echo e($employee['id']); ?>"><?php echo e($employee['name']); ?><?php echo !empty($employee['foto_face_recognition']) ? ' · wajah terdaftar' : ' · selfie pertama akan jadi referensi'; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="field-help">Jika AI gagal mengenali wajah, pilih pegawai manual lalu tekan tombol verifikasi.</div>
                    </div>

                    <div class="field">
                        <label for="note">Catatan</label>
                        <textarea name="note" id="note" placeholder="Opsional. Contoh: shift pagi, onsite, atau keterangan lain."><?php echo e($isCheckout ? 'Absensi pulang tanpa login' : 'Absensi masuk tanpa login'); ?></textarea>
                    </div>

                    <div class="field">
                        <label for="attendance_photo_file">Cadangan foto manual</label>
                        <input type="file" name="attendance_photo_file" id="attendance_photo_file" accept="image/png,image/jpeg,image/webp">
                        <div class="field-help">Pakai ini hanya jika perangkat tidak bisa membuka kamera.</div>
                    </div>
                </div>
            </details>
        </form>

        <div class="footer-note">
            <?php echo e($officeName); ?> · Radius absensi dibatasi maksimal <?php echo e((int) $allowedRadius); ?> meter dari titik kerja.
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>
    <script>
    (function(){
        var form = document.querySelector('[data-face-form]');
        if (!form) return;

        var office = <?php echo json_encode($officePayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
        var registeredFaces = <?php echo json_encode($recognitionEmployees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;

        var video = document.querySelector('[data-camera-video]');
        var preview = document.querySelector('[data-camera-preview]');
        var canvas = document.querySelector('[data-camera-canvas]');
        var cameraEmpty = document.querySelector('[data-camera-empty]');
        var overlay = document.querySelector('[data-camera-overlay]');
        var cameraTitle = document.querySelector('[data-camera-title]');
        var cameraStatus = document.querySelector('[data-camera-status]');
        var retryBtn = document.querySelector('[data-camera-retry]');
        var hint = document.querySelector('[data-camera-hint]');
        var captureStatus = document.querySelector('[data-capture-status]');
        var submitBtn = document.querySelector('[data-submit-btn]');
        var refreshLocationBtn = document.querySelector('[data-location-refresh]');
        var retakePhotoBtn = document.querySelector('[data-retake-photo]');
        var manualPanel = document.querySelector('[data-manual-panel]');
        var manualInner = document.querySelector('[data-manual-inner]');
        var employeeSelect = document.querySelector('[data-employee-select]');
        var fileInput = document.getElementById('attendance_photo_file');
        var photoField = document.querySelector('[data-photo-data]');
        var userIdField = document.querySelector('[data-user-id]');
        var latField = document.querySelector('[data-gps-lat]');
        var lngField = document.querySelector('[data-gps-lng]');
        var locationBox = document.querySelector('[data-location-box]');
        var locationTitle = document.querySelector('[data-location-title]');
        var locationStatus = document.querySelector('[data-location-status]');
        var identityBox = document.querySelector('[data-identity-box]');
        var identityAvatar = document.querySelector('[data-identity-avatar]');
        var identityName = document.querySelector('[data-identity-name]');
        var identityHelp = document.querySelector('[data-identity-help]');
        var identityBadge = document.querySelector('[data-identity-badge]');
        var liveClock = document.querySelector('[data-live-clock]');
        var liveDate = document.querySelector('[data-live-date]');

        var stream = null;
        var cameraReady = false;
        var gpsReady = false;
        var insideRadius = false;
        var autoTimer = null;
        var countdown = 0;
        var hasCaptured = false;
        var submitting = false;
        var faceApiReady = false;
        var faceMatcher = null;
        var descriptorMap = {};
        var faceOptions = null;
        var recognitionBusy = false;
        var lastDistance = null;
        var autoModeConsumed = false;
        var MODEL_URL = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api/model';

        function pad(v){ return String(v).padStart(2, '0'); }
        function tickClock(){
            var now = new Date();
            if (liveClock) liveClock.textContent = pad(now.getHours()) + '.' + pad(now.getMinutes());
            if (liveDate) liveDate.textContent = now.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
        }
        function setIdentityState(state, name, help, badge){
            if (identityBox) {
                identityBox.classList.remove('state-pending', 'state-success', 'state-error');
                identityBox.classList.add(state);
            }
            if (identityName) identityName.textContent = name;
            if (identityHelp) identityHelp.textContent = help;
            if (identityBadge) identityBadge.textContent = badge;
            if (identityAvatar) {
                if (state === 'state-success') {
                    identityAvatar.textContent = (name || 'P').trim().charAt(0).toUpperCase();
                } else if (state === 'state-error') {
                    identityAvatar.textContent = '!';
                } else {
                    identityAvatar.textContent = 'AI';
                }
            }
        }
        function setCameraState(title, text, showOverlay, allowRetry){
            if (cameraTitle) cameraTitle.textContent = title;
            if (cameraStatus) cameraStatus.textContent = text;
            if (overlay) overlay.classList.toggle('hidden', !showOverlay);
            if (retryBtn) retryBtn.hidden = !allowRetry;
        }
        function setCaptureMessage(text){
            if (!captureStatus) return;
            captureStatus.textContent = text;
            captureStatus.classList.toggle('hidden', !text);
        }
        function showHint(text){
            if (!hint) return;
            hint.textContent = text;
            hint.classList.remove('hidden');
        }
        function hideHint(){ if (hint) hint.classList.add('hidden'); }
        function isSecureRuntime(){
            return window.isSecureContext || window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1';
        }
        function stopCamera(){
            if (stream) {
                stream.getTracks().forEach(function(track){ track.stop(); });
            }
            stream = null;
            cameraReady = false;
            if (video) video.srcObject = null;
        }
        function clearAutoTimer(){
            if (autoTimer) {
                window.clearInterval(autoTimer);
                autoTimer = null;
            }
            countdown = 0;
        }
        function resetCaptureState(){
            hasCaptured = false;
            autoModeConsumed = false;
            if (photoField) photoField.value = '';
            if (preview) {
                preview.hidden = true;
                preview.removeAttribute('src');
            }
            if (video) video.hidden = false;
            setCaptureMessage('');
        }
        function haversine(lat1, lon1, lat2, lon2){
            var R = 6371000;
            var dLat = (lat2 - lat1) * Math.PI / 180;
            var dLon = (lon2 - lon1) * Math.PI / 180;
            var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) * Math.sin(dLon / 2);
            var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            return R * c;
        }
        function setLocationState(ok, title, text){
            if (locationBox) locationBox.classList.toggle('error', !ok);
            if (locationTitle) locationTitle.textContent = title;
            if (locationStatus) locationStatus.textContent = text;
        }
        function updateRadiusStatus(latitude, longitude){
            if (latField) latField.value = latitude;
            if (lngField) lngField.value = longitude;
            gpsReady = true;
            if (office && typeof office.lat === 'number' && typeof office.lng === 'number') {
                lastDistance = haversine(parseFloat(latitude), parseFloat(longitude), office.lat, office.lng);
                insideRadius = lastDistance <= Number(office.radius || 1000);
                if (insideRadius) {
                    setLocationState(true, 'Lokasi valid', latitude + ', ' + longitude + ' · jarak ' + Math.round(lastDistance) + ' m dari ' + office.name + ' · batas ' + Math.round(office.radius || 1000) + ' m');
                } else {
                    setLocationState(false, 'Di luar radius kerja', latitude + ', ' + longitude + ' · jarak ' + Math.round(lastDistance) + ' m dari ' + office.name + '. Absensi dibatasi maksimal ' + Math.round(office.radius || 1000) + ' m.');
                }
            } else {
                insideRadius = false;
                setLocationState(false, 'Lokasi kerja belum diatur', 'Koordinat kantor belum diisi di pengaturan, jadi validasi radius 1 km belum bisa dipakai.');
            }
        }
        function requestLocationPermission(){
            return new Promise(function(resolve, reject){
                if (!navigator.geolocation) {
                    insideRadius = false;
                    setLocationState(false, 'GPS tidak didukung', 'Browser ini belum mendukung geolokasi.');
                    reject(new Error('geolocation_not_supported'));
                    return;
                }
                setLocationState(false, 'Meminta izin lokasi', 'Setujui GPS untuk validasi radius 1 km dari lokasi kerja.');
                navigator.geolocation.getCurrentPosition(function(position){
                    updateRadiusStatus(position.coords.latitude.toFixed(6), position.coords.longitude.toFixed(6));
                    resolve(position);
                }, function(error){
                    var message = 'GPS gagal diambil.';
                    if (error && error.code === 1) {
                        message = 'Izin lokasi ditolak. Aktifkan GPS untuk melanjutkan absensi.';
                    } else if (error && error.message) {
                        message = error.message;
                    }
                    insideRadius = false;
                    setLocationState(false, 'Lokasi belum valid', message);
                    reject(error || new Error(message));
                }, {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0
                });
            });
        }
        function requestCamera(){
            return new Promise(function(resolve, reject){
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    setCameraState('Kamera tidak didukung', 'Browser ini belum mendukung akses kamera. Gunakan upload foto manual di panel bawah.', true, false);
                    if (manualPanel) manualPanel.open = true;
                    reject(new Error('camera_not_supported'));
                    return;
                }
                setCameraState('Meminta izin kamera...', 'Setujui izin kamera agar kamera depan HP atau laptop aktif otomatis.', true, false);
                navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: { ideal: 'user' },
                        width: { ideal: 720 },
                        height: { ideal: 960 }
                    },
                    audio: false
                }).then(function(mediaStream){
                    stopCamera();
                    stream = mediaStream;
                    cameraReady = true;
                    if (video) {
                        video.srcObject = mediaStream;
                        video.hidden = false;
                        var playPromise = video.play && video.play();
                        if (playPromise && typeof playPromise.catch === 'function') {
                            playPromise.catch(function(){});
                        }
                    }
                    if (cameraEmpty) cameraEmpty.classList.add('hidden');
                    if (preview) {
                        preview.hidden = true;
                        preview.removeAttribute('src');
                    }
                    setCameraState('Kamera aktif', 'Kamera siap. Sistem akan mengambil selfie otomatis begitu GPS valid.', false, false);
                    showHint('Kamera aktif. Menunggu GPS valid untuk memulai verifikasi otomatis.');
                    resolve(mediaStream);
                }).catch(function(error){
                    var message = 'Izin kamera ditolak.';
                    if (error && error.name === 'NotAllowedError') {
                        message = 'Izin kamera ditolak. Izinkan akses kamera di browser untuk memakai absen tanpa login.';
                    } else if (error && error.name === 'NotFoundError') {
                        message = 'Kamera tidak ditemukan di perangkat ini.';
                    } else if (error && error.message) {
                        message = error.message;
                    }
                    setCameraState('Permission denied', message, true, true);
                    hideHint();
                    if (manualPanel) manualPanel.open = true;
                    reject(error || new Error(message));
                });
            });
        }
        function capturePhoto(){
            if (hasCaptured && photoField && photoField.value) return true;
            if (!video || !stream || !photoField || !canvas) return false;
            var width = video.videoWidth || 720;
            var height = video.videoHeight || 960;
            canvas.width = width;
            canvas.height = height;
            var ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0, width, height);
            var data = canvas.toDataURL('image/jpeg', 0.92);
            photoField.value = data;
            hasCaptured = true;
            autoModeConsumed = true;
            if (preview) {
                preview.src = data;
                preview.hidden = false;
            }
            if (video) video.hidden = true;
            stopCamera();
            hideHint();
            setCaptureMessage('Selfie verifikasi berhasil diambil otomatis.');
            return true;
        }
        function loadImage(url){
            return new Promise(function(resolve, reject){
                var image = new Image();
                image.crossOrigin = 'anonymous';
                image.onload = function(){ resolve(image); };
                image.onerror = function(){ reject(new Error('Gagal memuat referensi wajah.')); };
                image.src = url;
            });
        }
        async function prepareFaceApi(){
            if (faceApiReady) return true;
            if (!window.faceapi) {
                setIdentityState('state-error', 'AI wajah belum tersedia', 'Library face recognition gagal dimuat. Pastikan koneksi internet aktif atau pakai panel cadangan.', 'AI gagal dimuat');
                return false;
            }
            if (!registeredFaces.length) {
                setIdentityState('state-error', 'Data wajah belum tersedia', 'Belum ada foto face recognition pegawai. Pilih pegawai manual di panel cadangan.', 'Butuh identitas manual');
                return false;
            }
            setIdentityState('state-pending', 'Menyiapkan AI wajah', 'Model wajah sedang dimuat. Tunggu beberapa detik.', 'Memuat model');
            try {
                await Promise.all([
                    window.faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
                    window.faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
                    window.faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL)
                ]);
                faceOptions = new window.faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.45 });
                var labeledDescriptors = [];
                for (var i = 0; i < registeredFaces.length; i++) {
                    var employee = registeredFaces[i];
                    try {
                        var img = await loadImage(employee.photo);
                        var detection = await window.faceapi.detectSingleFace(img, faceOptions).withFaceLandmarks().withFaceDescriptor();
                        if (detection && detection.descriptor) {
                            descriptorMap[String(employee.id)] = employee;
                            labeledDescriptors.push(new window.faceapi.LabeledFaceDescriptors(String(employee.id), [detection.descriptor]));
                        }
                    } catch (err) {}
                }
                if (!labeledDescriptors.length) {
                    setIdentityState('state-error', 'Referensi wajah tidak valid', 'Foto referensi pegawai tidak bisa dibaca AI. Gunakan panel cadangan.', 'Butuh mode manual');
                    return false;
                }
                faceMatcher = new window.faceapi.FaceMatcher(labeledDescriptors, 0.48);
                faceApiReady = true;
                setIdentityState('state-pending', 'AI siap memindai', 'Wajah akan dicocokkan otomatis setelah selfie diambil.', 'AI siap digunakan');
                return true;
            } catch (error) {
                setIdentityState('state-error', 'Model gagal dimuat', 'Model face recognition tidak bisa dimuat dari CDN. Gunakan panel cadangan.', 'AI tidak siap');
                return false;
            }
        }
        async function recognizeFromCanvas(){
            if (recognitionBusy) return null;
            recognitionBusy = true;
            try {
                var ready = await prepareFaceApi();
                if (!ready || !canvas || !faceMatcher) return null;
                setIdentityState('state-pending', 'Menganalisis wajah', 'Sistem sedang mencocokkan wajah dengan data pegawai.', 'Mencocokkan');
                var detection = await window.faceapi.detectSingleFace(canvas, faceOptions).withFaceLandmarks().withFaceDescriptor();
                if (!detection || !detection.descriptor) {
                    userIdField.value = '';
                    setIdentityState('state-error', 'Wajah tidak terbaca', 'Posisikan wajah lebih jelas lalu ambil ulang foto atau gunakan panel cadangan.', 'Wajah belum terbaca');
                    return null;
                }
                var best = faceMatcher.findBestMatch(detection.descriptor);
                if (!best || best.label === 'unknown') {
                    userIdField.value = '';
                    setIdentityState('state-error', 'Wajah belum cocok', 'Sistem belum menemukan kecocokan. Pilih pegawai manual jika perlu.', 'Tidak ada kecocokan');
                    return null;
                }
                var employee = descriptorMap[String(best.label)] || null;
                if (!employee) {
                    userIdField.value = '';
                    setIdentityState('state-error', 'Data pegawai tidak sinkron', 'Hasil pencocokan tidak ditemukan di daftar pegawai. Pilih manual.', 'Data tidak sinkron');
                    return null;
                }
                userIdField.value = String(employee.id);
                if (employeeSelect) employeeSelect.value = String(employee.id);
                setIdentityState('state-success', employee.name, 'Wajah berhasil dikenali. Absensi siap dikirim otomatis.', 'Terverifikasi otomatis');
                return employee;
            } finally {
                recognitionBusy = false;
            }
        }
        function useManualEmployee(){
            if (!employeeSelect || !employeeSelect.value) return false;
            userIdField.value = employeeSelect.value;
            var text = employeeSelect.options[employeeSelect.selectedIndex] ? employeeSelect.options[employeeSelect.selectedIndex].text : 'Pegawai dipilih manual';
            setIdentityState('state-success', text, 'Identitas dipilih manual dari panel cadangan.', 'Mode manual');
            return true;
        }
        function submitFormNow(){
            if (submitting) return;
            submitting = true;
            clearAutoTimer();
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'MEMPROSES...';
            }
            form.submit();
        }
        async function runVerification(isAutomatic){
            if (submitting) return;
            if (!latField.value || !lngField.value || !gpsReady) {
                setLocationState(false, 'GPS wajib aktif', 'Lokasi belum siap. Aktifkan GPS lalu coba lagi.');
                requestLocationPermission().catch(function(){});
                return;
            }
            if (!insideRadius) {
                setIdentityState('state-error', 'Di luar radius kerja', 'Absensi hanya bisa diproses jika lokasi berada maksimal 1 km dari tempat kerja.', 'Lokasi tidak valid');
                if (manualPanel) manualPanel.open = true;
                return;
            }
            var hasFile = !!(fileInput && fileInput.files && fileInput.files.length > 0);
            if (!hasCaptured && !hasFile) {
                if (!capturePhoto()) {
                    setCameraState('Selfie wajib', 'Izinkan kamera atau gunakan upload foto manual di panel cadangan.', true, true);
                    if (manualPanel) manualPanel.open = true;
                    return;
                }
            }
            if (!userIdField.value) {
                if (useManualEmployee()) {
                } else if (!hasFile) {
                    var match = await recognizeFromCanvas();
                    if (!match) {
                        if (manualPanel) manualPanel.open = true;
                        if (isAutomatic) setCaptureMessage('Selfie sudah diambil, tetapi identitas belum cocok. Pilih pegawai manual lalu tekan verifikasi.');
                        return;
                    }
                } else {
                    setIdentityState('state-error', 'Pilih pegawai manual', 'Jika memakai upload foto cadangan, pilih pegawai manual dulu.', 'Butuh identitas manual');
                    if (manualPanel) manualPanel.open = true;
                    return;
                }
            }
            submitFormNow();
        }
        function maybeStartAutomaticVerification(){
            if (submitting || hasCaptured || autoModeConsumed) return;
            if (!cameraReady) {
                showHint('Menunggu kamera aktif...');
                return;
            }
            if (!gpsReady) {
                showHint('Kamera aktif. Menunggu GPS perangkat...');
                return;
            }
            if (!insideRadius) {
                showHint('Lokasi harus berada dalam radius 1 km dari tempat kerja.');
                clearAutoTimer();
                return;
            }
            if (autoTimer) return;
            countdown = 3;
            showHint('Verifikasi otomatis dimulai. Pastikan wajah berada di tengah frame.');
            setCaptureMessage('Selfie otomatis dalam ' + countdown + ' detik...');
            autoTimer = window.setInterval(function(){
                countdown -= 1;
                if (countdown <= 0) {
                    clearAutoTimer();
                    setCaptureMessage('Mengambil selfie dan memverifikasi...');
                    runVerification(true);
                    return;
                }
                setCaptureMessage('Selfie otomatis dalam ' + countdown + ' detik...');
            }, 1000);
        }
        function requestDeviceAccess(force){
            if (!isSecureRuntime()) {
                setCameraState('Butuh HTTPS', 'Halaman absensi harus dibuka lewat HTTPS atau localhost agar izin kamera dan lokasi bisa muncul.', true, true);
                setLocationState(false, 'Butuh HTTPS', 'Lokasi juga membutuhkan HTTPS atau localhost.');
                if (manualPanel) manualPanel.open = true;
                return;
            }
            if (!force && (cameraReady || gpsReady)) {
                maybeStartAutomaticVerification();
                return;
            }
            Promise.allSettled([requestCamera(), requestLocationPermission()]).then(function(){
                maybeStartAutomaticVerification();
            });
        }

        tickClock();
        window.setInterval(tickClock, 1000);

        if (retryBtn) {
            retryBtn.addEventListener('click', function(){
                clearAutoTimer();
                resetCaptureState();
                requestDeviceAccess(true);
            });
        }
        if (refreshLocationBtn) {
            refreshLocationBtn.addEventListener('click', function(){
                clearAutoTimer();
                requestLocationPermission().then(function(){
                    maybeStartAutomaticVerification();
                }).catch(function(){});
            });
        }
        if (retakePhotoBtn) {
            retakePhotoBtn.addEventListener('click', function(){
                clearAutoTimer();
                resetCaptureState();
                userIdField.value = '';
                setIdentityState('state-pending', 'Menyiapkan verifikasi ulang', 'Kamera akan dibuka lagi untuk mengambil selfie baru.', 'Memulai ulang');
                requestCamera().then(function(){
                    maybeStartAutomaticVerification();
                }).catch(function(){});
            });
        }
        if (employeeSelect) {
            employeeSelect.addEventListener('change', function(){
                if (this.value) {
                    useManualEmployee();
                } else {
                    userIdField.value = '';
                    setIdentityState('state-pending', 'Menunggu verifikasi otomatis', 'Sistem akan mencoba mengenali pegawai dari wajah terlebih dahulu.', registeredFaces.length ? 'AI siap digunakan' : 'Mode manual cadangan');
                }
            });
        }
        form.addEventListener('submit', function(event){
            event.preventDefault();
            clearAutoTimer();
            runVerification(false);
        });

        if (!registeredFaces.length && manualPanel) {
            manualPanel.open = true;
        } else {
            prepareFaceApi();
        }

        requestDeviceAccess(true);
        window.addEventListener('beforeunload', function(){
            clearAutoTimer();
            stopCamera();
        });
    })();
    </script>
</body>
</html>
