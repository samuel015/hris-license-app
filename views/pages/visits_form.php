<style>
.visit-form-page{display:flex;flex-direction:column;gap:18px;padding:8px 0 0}
.visit-form-card{background:#fff;border:1px solid #e7ecf4;border-radius:26px;box-shadow:0 14px 30px rgba(30,41,59,.06)}
.visit-form-header{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 20px}
.visit-form-header h1{margin:0;font-size:20px;color:#0f1f3d}
.visit-form-header-actions{display:flex;gap:10px;flex-wrap:wrap}
.visit-top-btn{display:inline-flex;align-items:center;justify-content:center;height:40px;padding:0 18px;border-radius:14px;font-weight:700;font-size:14px;color:#fff;text-decoration:none;box-shadow:0 10px 20px rgba(30,41,59,.1)}
.visit-top-btn-green{background:#65c466}
.visit-top-btn-pink{background:#ff3f7c}
.visit-form-shell{padding:22px 24px 24px}
.visit-form-grid{display:grid;grid-template-columns:1fr;gap:18px}
.visit-field label{display:block;margin-bottom:8px;font-size:13px;font-weight:700;color:#21314f}
.visit-field select,.visit-field input[type=file],.visit-field textarea{width:100%;border:1px solid #d9e0ec;border-radius:14px;background:#fff;color:#22314f;font-size:14px}
.visit-field select{height:40px;padding:0 14px}
.visit-field input[type=file]{padding:8px 10px}
.visit-field textarea{min-height:120px;padding:14px;resize:vertical}
.visit-submit{margin-top:10px;display:inline-flex;align-items:center;justify-content:center;min-width:84px;height:42px;padding:0 24px;border:none;border-radius:14px;background:#1f4170;color:#fff;font-weight:700;box-shadow:0 10px 20px rgba(23,43,77,.14);cursor:pointer}
.visit-help{font-size:12px;color:#8b99b1;margin-top:6px}
.visit-location{display:none;margin-top:10px;padding:12px 14px;border-radius:14px;background:#f7f9fc;color:#4d5d79;font-size:12px;border:1px solid #e5ebf5}
.visit-location.is-visible{display:block}
@media (max-width:640px){.visit-form-header{flex-direction:column;align-items:stretch}.visit-form-header-actions a{width:100%}.visit-top-btn{width:100%}.visit-form-shell{padding:18px 16px 20px}}
</style>

<?php $employees = $employees ?? []; ?>
<div class="visit-form-page">
    <div class="visit-form-card">
        <div class="visit-form-header">
            <h1>Visit In</h1>
            <div class="visit-form-header-actions">
                <a href="#" class="visit-top-btn visit-top-btn-green" id="visit-geo-button">Lihat Lokasi Saya</a>
                <a href="index.php?route=visits" class="visit-top-btn visit-top-btn-pink">Back</a>
            </div>
        </div>
    </div>

    <div class="visit-form-card">
        <div class="visit-form-shell">
            <form method="post" action="index.php?route=visits/save" enctype="multipart/form-data" class="visit-form-grid">
                <div class="visit-field">
                    <label for="visit-employee">Nama</label>
                    <select id="visit-employee" name="employee_id" required>
                        <option value="">-- Pilih --</option>
                        <?php foreach ($employees as $employee): ?>
                            <option value="<?php echo e((string) $employee['id']); ?>"><?php echo e((string) $employee['label']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="visit-field">
                    <label for="visit-photo">Foto</label>
                    <input id="visit-photo" type="file" name="photo" accept="image/*">
                </div>

                <div class="visit-field">
                    <label for="visit-notes">Keterangan</label>
                    <textarea id="visit-notes" name="notes" placeholder="Tulis catatan kunjungan..."></textarea>
                </div>

                <input type="hidden" name="latitude" id="visit-latitude" value="">
                <input type="hidden" name="longitude" id="visit-longitude" value="">
                <div id="visit-location-box" class="visit-location"></div>

                <div>
                    <button class="visit-submit" type="submit">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function(){
  var button = document.getElementById('visit-geo-button');
  var box = document.getElementById('visit-location-box');
  var lat = document.getElementById('visit-latitude');
  var lng = document.getElementById('visit-longitude');
  if (!button) return;
  button.addEventListener('click', function(e){
    e.preventDefault();
    if (!navigator.geolocation) {
      box.textContent = 'Browser ini tidak mendukung geolocation.';
      box.classList.add('is-visible');
      return;
    }
    box.textContent = 'Mengambil lokasi...';
    box.classList.add('is-visible');
    navigator.geolocation.getCurrentPosition(function(position){
      lat.value = position.coords.latitude.toFixed(6);
      lng.value = position.coords.longitude.toFixed(6);
      box.textContent = 'Lokasi tersimpan: ' + lat.value + ', ' + lng.value;
    }, function(){
      box.textContent = 'Lokasi tidak bisa diambil. Pastikan izin lokasi aktif.';
    }, {enableHighAccuracy:true, timeout:10000, maximumAge:0});
  });
})();
</script>
