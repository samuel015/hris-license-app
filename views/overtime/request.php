<?php
$activeEntry = $activeEntry ?? null;
$todaySummary = $todaySummary ?? ['sudah_masuk' => 0, 'aktif' => 0, 'selesai' => 0];
$recentEntries = $recentEntries ?? [];
$officeLocation = $officeLocation ?? [];
$serverDate = $serverDate ?? date('Y-m-d');
$serverTime = $serverTime ?? date('H:i:s');

$isCheckout = !empty($activeEntry);
$pageHeading = $isCheckout ? 'Keluar Lembur:' : 'Masuk Lembur:';
$pageSubheading = $isCheckout ? 'Silahkan melakukan absensi pulang lembur.' : 'Silahkan melakukan absensi lembur.';
$buttonLabel = $isCheckout ? 'KELUAR' : 'MASUK';
$buttonAction = $isCheckout ? 'out' : 'in';
$activeBadge = $isCheckout ? 'Sesi lembur aktif sejak ' . e(substr((string) ($activeEntry['jam_masuk'] ?? ''), 0, 5)) : 'Siap input lembur';
?>

<div class="overtime-entry-page">
    <div class="overtime-focus-card">
        <div class="overtime-heading-wrap">
            <h1><?php echo e($pageHeading); ?></h1>
            <p><?php echo e($pageSubheading); ?></p>
            <div class="overtime-status-pill"><?php echo $activeBadge; ?></div>
        </div>

        <div class="overtime-date-label">TANGGAL : <?php echo e($serverDate); ?></div>
        <div class="overtime-clock" data-overtime-clock data-server-time="<?php echo e($serverTime); ?>">
            <span data-clock-hour><?php echo e(substr($serverTime, 0, 2)); ?></span>
            <span data-clock-minute><?php echo e(substr($serverTime, 3, 2)); ?></span>
            <span data-clock-second><?php echo e(substr($serverTime, 6, 2)); ?></span>
        </div>

        <button class="overtime-location-btn" type="button" data-get-location>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s6-5.33 6-10a6 6 0 1 0-12 0c0 4.67 6 10 6 10Z"></path><circle cx="12" cy="10" r="2"></circle></svg>
            <span>Lihat Lokasi Saya</span>
        </button>
        <div class="overtime-location-text" data-location-status>Belum mengambil lokasi.</div>

        <form method="post" action="index.php?route=overtime/save" enctype="multipart/form-data" class="overtime-proof-form" data-overtime-form>
            <input type="hidden" name="overtime_action" value="<?php echo e($buttonAction); ?>">
            <input type="hidden" name="latitude" value="" data-gps-lat>
            <input type="hidden" name="longitude" value="" data-gps-lng>
            <input type="file" name="overtime_photo" accept="image/*" capture="environment" hidden id="overtime-photo-input" data-photo-input>

            <label class="overtime-upload-card" for="overtime-photo-input" data-photo-card>
                <div class="overtime-upload-empty" data-photo-empty>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8h2l1.2-2h3.6L15 8h2a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2Z"></path><circle cx="12" cy="13" r="3"></circle></svg>
                    <span>AMBIL FOTO BUKTI</span>
                </div>
                <img alt="Preview foto bukti" data-photo-preview>
            </label>

            <button class="overtime-submit-btn" type="submit"><?php echo e($buttonLabel); ?></button>
        </form>

        <div class="overtime-helper-note">
            <strong>Lokasi kantor:</strong> <?php echo e($officeLocation['nama_lokasi'] ?? 'Belum diatur'); ?> · Radius <?php echo e($officeLocation['radius'] ?? '0'); ?> m
        </div>
    </div>

    <div class="overtime-mini-grid">
        <div class="overtime-mini-card">
            <span>Input Hari Ini</span>
            <strong><?php echo e((string) ($todaySummary['sudah_masuk'] ?? 0)); ?></strong>
        </div>
        <div class="overtime-mini-card">
            <span>Masih Aktif</span>
            <strong><?php echo e((string) ($todaySummary['aktif'] ?? 0)); ?></strong>
        </div>
        <div class="overtime-mini-card">
            <span>Selesai</span>
            <strong><?php echo e((string) ($todaySummary['selesai'] ?? 0)); ?></strong>
        </div>
    </div>

    <?php if (!empty($recentEntries)): ?>
    <div class="card overtime-history-card">
        <div class="section-head compact-head">
            <div>
                <h3 style="margin:0">Riwayat Lembur Terakhir</h3>
                <div class="muted">Catatan lembur terakhir milik Anda.</div>
            </div>
            <a class="btn btn-outline" href="index.php?route=overtime-data">Lihat Data Lembur</a>
        </div>
        <div class="overtime-history-list">
            <?php foreach ($recentEntries as $entry): ?>
                <div class="overtime-history-item">
                    <div>
                        <strong><?php echo e($entry['tanggal']); ?></strong>
                        <div class="muted small">Masuk <?php echo e(substr((string) ($entry['jam_masuk'] ?? '-'), 0, 5)); ?> · Keluar <?php echo e(!empty($entry['jam_keluar']) ? substr((string) $entry['jam_keluar'], 0, 5) : '-'); ?></div>
                    </div>
                    <span class="badge"><?php echo e($entry['status'] ?? 'aktif'); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
.overtime-entry-page{display:grid;gap:20px;justify-items:center}
.overtime-focus-card{width:min(100%,420px);display:grid;justify-items:center;gap:18px;padding:22px 20px 10px}
.overtime-heading-wrap{text-align:center;display:grid;gap:8px}
.overtime-heading-wrap h1{margin:0;font-size:28px;line-height:1.1;letter-spacing:-.04em;color:#0f2850}
.overtime-heading-wrap p{margin:0;color:#7584a1;font-style:italic}
.overtime-status-pill{display:inline-flex;align-items:center;justify-content:center;padding:8px 14px;border-radius:999px;background:#eef2ff;color:#4f39ea;font-size:12px;font-weight:700}
.overtime-date-label{font-size:12px;font-weight:800;letter-spacing:.18em;color:#8b98b5;text-transform:uppercase}
.overtime-clock{display:flex;align-items:center;gap:8px}
.overtime-clock span{min-width:38px;height:30px;border-radius:8px;display:grid;place-items:center;background:linear-gradient(180deg,#7260ff 0%,#5a49f2 100%);color:#fff;font-weight:800;box-shadow:0 12px 22px rgba(79,57,234,.18)}
.overtime-location-btn{display:inline-flex;align-items:center;gap:8px;border:none;border-radius:14px;padding:16px 24px;background:linear-gradient(180deg,#61d57d 0%,#42be5f 100%);color:#fff;font-weight:800;cursor:pointer;box-shadow:0 14px 26px rgba(66,190,95,.24)}
.overtime-location-btn svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:1.8}
.overtime-location-text{min-height:20px;font-size:13px;color:#7c8ba7;text-align:center}
.overtime-proof-form{width:100%;display:grid;justify-items:center;gap:0}
.overtime-upload-card{width:100%;background:#fff;border-radius:30px;border:1px solid rgba(15,23,42,.05);padding:28px 28px 24px;box-shadow:0 14px 34px rgba(15,23,42,.05);cursor:pointer;display:block}
.overtime-upload-empty{min-height:150px;border-radius:24px;border:1px dashed #d4ddea;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:10px;color:#97a6c1;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
.overtime-upload-empty svg{width:44px;height:44px;fill:none;stroke:currentColor;stroke-width:1.7}
.overtime-upload-card img{width:100%;min-height:150px;max-height:220px;object-fit:cover;border-radius:24px;display:none}
.overtime-submit-btn{margin-top:-10px;width:calc(100% - 28px);height:40px;border:none;border-radius:18px;background:linear-gradient(90deg,#4f39ea 0%,#5a3bff 100%);color:#fff;font-size:24px;font-weight:900;letter-spacing:.12em;cursor:pointer;box-shadow:0 14px 22px rgba(79,57,234,.26)}
.overtime-helper-note{text-align:center;color:#7d8ca8;font-size:13px}
.overtime-mini-grid{width:min(100%,620px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
.overtime-mini-card{background:#fff;border:1px solid #e7ebf4;border-radius:24px;padding:18px 20px;box-shadow:0 12px 28px rgba(15,23,42,.05);display:grid;gap:6px;text-align:center}
.overtime-mini-card span{font-size:12px;color:#8b98b5;text-transform:uppercase;letter-spacing:.12em;font-weight:700}
.overtime-mini-card strong{font-size:28px;letter-spacing:-.04em}
.overtime-history-card{width:min(100%,700px)}
.overtime-history-list{display:grid;gap:12px}
.overtime-history-item{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:14px 16px;border-radius:18px;background:#fafcff;border:1px solid #e7ebf4}
@media (max-width:640px){
  .overtime-focus-card{width:100%;padding-left:0;padding-right:0}
  .overtime-mini-grid{grid-template-columns:1fr}
  .overtime-heading-wrap h1{font-size:24px}
}
</style>

<script>
(function () {
    var clock = document.querySelector('[data-overtime-clock]');
    var hourEl = document.querySelector('[data-clock-hour]');
    var minuteEl = document.querySelector('[data-clock-minute]');
    var secondEl = document.querySelector('[data-clock-second]');
    var locationButton = document.querySelector('[data-get-location]');
    var locationStatus = document.querySelector('[data-location-status]');
    var latInput = document.querySelector('[data-gps-lat]');
    var lngInput = document.querySelector('[data-gps-lng]');
    var photoInput = document.querySelector('[data-photo-input]');
    var photoPreview = document.querySelector('[data-photo-preview]');
    var photoEmpty = document.querySelector('[data-photo-empty]');
    var form = document.querySelector('[data-overtime-form]');

    function pad(value) {
        value = parseInt(value, 10) || 0;
        return value < 10 ? '0' + value : '' + value;
    }

    if (clock && hourEl && minuteEl && secondEl) {
        var rawTime = clock.getAttribute('data-server-time') || '00:00:00';
        var parts = rawTime.split(':');
        var current = new Date();
        current.setHours(parseInt(parts[0] || '0', 10));
        current.setMinutes(parseInt(parts[1] || '0', 10));
        current.setSeconds(parseInt(parts[2] || '0', 10));

        function renderClock() {
            hourEl.textContent = pad(current.getHours());
            minuteEl.textContent = pad(current.getMinutes());
            secondEl.textContent = pad(current.getSeconds());
            current = new Date(current.getTime() + 1000);
        }

        renderClock();
        window.setInterval(renderClock, 1000);
    }

    function setLocationStatus(text) {
        if (locationStatus) {
            locationStatus.textContent = text;
        }
    }

    function getLocation() {
        if (!navigator.geolocation) {
            setLocationStatus('Browser ini belum mendukung GPS.');
            return;
        }

        setLocationStatus('Mengambil lokasi Anda...');
        navigator.geolocation.getCurrentPosition(function (position) {
            if (latInput) latInput.value = position.coords.latitude;
            if (lngInput) lngInput.value = position.coords.longitude;
            setLocationStatus('Lokasi berhasil diambil: ' + position.coords.latitude.toFixed(5) + ', ' + position.coords.longitude.toFixed(5));
        }, function (error) {
            var message = 'Gagal mengambil lokasi.';
            if (error && error.message) {
                message = error.message;
            }
            setLocationStatus(message);
        }, {
            enableHighAccuracy: true,
            timeout: 15000,
            maximumAge: 0
        });
    }

    if (locationButton) {
        locationButton.addEventListener('click', getLocation);
    }

    if (photoInput && photoPreview && photoEmpty) {
        photoInput.addEventListener('change', function () {
            var file = photoInput.files && photoInput.files[0] ? photoInput.files[0] : null;
            if (!file) {
                photoPreview.src = '';
                photoPreview.style.display = 'none';
                photoEmpty.style.display = 'flex';
                return;
            }
            photoPreview.src = URL.createObjectURL(file);
            photoPreview.style.display = 'block';
            photoEmpty.style.display = 'none';
        });
    }

    if (form) {
        form.addEventListener('submit', function (event) {
            var hasPhoto = photoInput && photoInput.files && photoInput.files.length > 0;
            if (!hasPhoto) {
                event.preventDefault();
                setLocationStatus('Ambil foto bukti terlebih dahulu.');
                return;
            }
            if ((!latInput || !latInput.value) || (!lngInput || !lngInput.value)) {
                event.preventDefault();
                setLocationStatus('Klik tombol lokasi terlebih dahulu sebelum submit.');
            }
        });
    }

    getLocation();
})();
</script>
