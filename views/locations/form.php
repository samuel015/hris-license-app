<?php
$isEdit = !empty($row['id']);
$lat = (string) ($row['lat_kantor'] ?? '-6.200000');
$lng = (string) ($row['long_kantor'] ?? '106.800000');
$radius = (string) ($row['radius'] ?? '100');
$status = (string) ($row['status'] ?? 'approved');
$type = (string) ($row['tipe_lokasi'] ?? 'Office');
$fieldsCompleted = 0;
foreach ([(string) ($row['nama_lokasi'] ?? ''), $lat, $radius, (string) ($row['keterangan'] ?? '')] as $value) {
    if (trim($value) !== '') {
        $fieldsCompleted++;
    }
}
?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<div class="location-form-page">
    <div class="location-form-header-row">
        <div class="location-form-titlewrap">
            <a class="location-back-btn" href="index.php?route=locations"><?php echo nav_icon('chevron'); ?></a>
            <div>
                <h1><?php echo $isEdit ? 'Edit Lokasi Kantor' : 'Tambah Lokasi Kantor'; ?></h1>
                <p>Isi form dan tentukan titik koordinat pada peta</p>
            </div>
        </div>
        <div class="location-top-actions">
            <div class="location-mode-switch">
                <button type="button" class="mode-pill active" data-mode="manual"><span><?php echo nav_icon('location'); ?></span>MANUAL</button>
                <button type="button" class="mode-pill" data-mode="auto"><span><?php echo nav_icon('report'); ?></span>OTOMATIS</button>
            </div>
            <button class="btn" type="submit" form="location-form-main"><span><?php echo nav_icon('document'); ?></span>Simpan Lokasi</button>
        </div>
    </div>

    <div class="location-builder-grid">
        <div class="location-form-left">
            <div class="card location-input-card accent-top">
                <div class="location-form-grid">
                    <div class="location-field full">
                        <label>NAMA LOKASI</label>
                        <input type="text" name="nama_lokasi" form="location-form-main" value="<?php echo e($row['nama_lokasi'] ?? ''); ?>" placeholder="Mis. Kantor Pusat Jakarta" required>
                    </div>
                    <div class="location-field">
                        <label>LATITUDE</label>
                        <input type="text" name="lat_kantor" form="location-form-main" value="<?php echo e($lat); ?>" placeholder="-6.200000" data-lat-input>
                    </div>
                    <div class="location-field">
                        <label>LONGITUDE</label>
                        <input type="text" name="long_kantor" form="location-form-main" value="<?php echo e($lng); ?>" placeholder="106.800000" data-lng-input>
                    </div>
                    <div class="location-field">
                        <label>RADIUS (METER)</label>
                        <input type="number" name="radius" form="location-form-main" value="<?php echo e($radius); ?>" min="1" step="1" placeholder="100" data-radius-input>
                    </div>
                    <div class="location-field">
                        <label>KETERANGAN</label>
                        <select name="keterangan" form="location-form-main">
                            <?php foreach (['' => '-- Pilih --', 'Office' => 'Office', 'Patroli' => 'Patroli', 'Warehouse' => 'Warehouse', 'Cabang' => 'Cabang'] as $optValue => $optLabel): ?>
                                <option value="<?php echo e($optValue); ?>" <?php echo ($row['keterangan'] ?? '') === $optValue ? 'selected' : ''; ?>><?php echo e($optLabel); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="location-field hidden-field">
                        <input type="hidden" name="tipe_lokasi" form="location-form-main" value="<?php echo e($type); ?>">
                        <input type="hidden" name="status" form="location-form-main" value="<?php echo e($status); ?>">
                    </div>
                </div>
            </div>

            <div class="card location-progress-card">
                <div class="location-progress-head">KELENGKAPAN</div>
                <ul class="location-checklist">
                    <li data-check-item="nama"><span class="location-check-dot"></span>Nama lokasi</li>
                    <li data-check-item="koordinat"><span class="location-check-dot"></span>Koordinat</li>
                    <li data-check-item="radius"><span class="location-check-dot"></span>Radius</li>
                    <li data-check-item="keterangan"><span class="location-check-dot"></span>Keterangan</li>
                </ul>
                <div class="location-progress-footer">
                    <span>Progres</span>
                    <strong data-progress-text><?php echo $fieldsCompleted; ?>/4</strong>
                </div>
                <div class="location-progress-bar"><span data-progress-bar style="width: <?php echo e(($fieldsCompleted / 4) * 100); ?>%"></span></div>
            </div>
        </div>

        <div class="card location-map-card">
            <div class="location-map-head">
                <strong><?php echo nav_icon('location'); ?> Peta Lokasi</strong>
                <span>klik atau drag</span>
            </div>
            <div id="location-map" class="location-map-canvas"></div>
            <div class="location-map-footnote">Klik peta menentukan titik</div>
        </div>
    </div>
</div>

<form id="location-form-main" method="post" action="index.php?route=locations/save">
    <input type="hidden" name="id" value="<?php echo e($row['id'] ?? ''); ?>">
    <input type="hidden" name="maps_url" value="" data-maps-url>
</form>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
(function () {
    var latInput = document.querySelector('[data-lat-input]');
    var lngInput = document.querySelector('[data-lng-input]');
    var radiusInput = document.querySelector('[data-radius-input]');
    var nameInput = document.querySelector('input[name="nama_lokasi"]');
    var noteSelect = document.querySelector('select[name="keterangan"]');
    var progressText = document.querySelector('[data-progress-text]');
    var progressBar = document.querySelector('[data-progress-bar]');
    var checks = {
        nama: document.querySelector('[data-check-item="nama"]'),
        koordinat: document.querySelector('[data-check-item="koordinat"]'),
        radius: document.querySelector('[data-check-item="radius"]'),
        keterangan: document.querySelector('[data-check-item="keterangan"]')
    };

    function updateProgress() {
        var done = 0;
        var hasName = nameInput && nameInput.value.trim() !== '';
        var hasCoord = latInput && latInput.value.trim() !== '' && lngInput && lngInput.value.trim() !== '';
        var hasRadius = radiusInput && radiusInput.value.trim() !== '';
        var hasNote = noteSelect && noteSelect.value.trim() !== '';
        if (checks.nama) checks.nama.classList.toggle('done', hasName);
        if (checks.koordinat) checks.koordinat.classList.toggle('done', hasCoord);
        if (checks.radius) checks.radius.classList.toggle('done', hasRadius);
        if (checks.keterangan) checks.keterangan.classList.toggle('done', hasNote);
        done += hasName ? 1 : 0;
        done += hasCoord ? 1 : 0;
        done += hasRadius ? 1 : 0;
        done += hasNote ? 1 : 0;
        if (progressText) progressText.textContent = done + '/4';
        if (progressBar) progressBar.style.width = (done / 4 * 100) + '%';
    }

    [nameInput, latInput, lngInput, radiusInput, noteSelect].forEach(function (el) {
        if (el) el.addEventListener('input', updateProgress);
        if (el && el.tagName === 'SELECT') el.addEventListener('change', updateProgress);
    });
    updateProgress();

    var autoBtn = document.querySelector('[data-mode="auto"]');
    var manualBtn = document.querySelector('[data-mode="manual"]');
    function setActive(btn) {
        [autoBtn, manualBtn].forEach(function (node) {
            if (!node) return;
            node.classList.toggle('active', node === btn);
        });
    }
    if (manualBtn) manualBtn.addEventListener('click', function () { setActive(manualBtn); });
    if (autoBtn) autoBtn.addEventListener('click', function () {
        setActive(autoBtn);
        if (!navigator.geolocation) return;
        navigator.geolocation.getCurrentPosition(function (pos) {
            latInput.value = pos.coords.latitude.toFixed(6);
            lngInput.value = pos.coords.longitude.toFixed(6);
            updateProgress();
            if (window.locationMap && window.locationMarker) {
                var latlng = [pos.coords.latitude, pos.coords.longitude];
                window.locationMap.setView(latlng, 15);
                window.locationMarker.setLatLng(latlng);
            }
        });
    });

    var mapNode = document.getElementById('location-map');
    if (mapNode && window.L) {
        var startLat = parseFloat(latInput.value || '-6.200000');
        var startLng = parseFloat(lngInput.value || '106.800000');
        var map = L.map('location-map').setView([startLat, startLng], 12);
        window.locationMap = map;
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);
        var marker = L.marker([startLat, startLng], {draggable:true}).addTo(map);
        window.locationMarker = marker;
        function syncLatLng(latlng) {
            latInput.value = latlng.lat.toFixed(6);
            lngInput.value = latlng.lng.toFixed(6);
            updateProgress();
        }
        marker.on('dragend', function (e) { syncLatLng(e.target.getLatLng()); });
        map.on('click', function (e) { marker.setLatLng(e.latlng); syncLatLng(e.latlng); });
    }
})();
</script>
