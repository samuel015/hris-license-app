<?php
$profile = $profile ?? [];
?>
<div class="profile-page profile-match-page">
    <div class="profile-headline">
        <div>
            <h1>My Profile</h1>
            <p>Manage your personal and professional information</p>
        </div>
        <a class="profile-back-btn" href="index.php?route=dashboard">BACK</a>
    </div>

    <form class="profile-layout" method="post" action="index.php?route=profile/save" enctype="multipart/form-data">
        <section class="profile-summary-card">
            <div class="profile-summary-top"></div>
            <div class="profile-avatar-shell">
                <div class="profile-avatar-frame">
                    <img src="<?php echo e($profile['avatar_url'] ?? asset('assets/profile-avatar.svg')); ?>" alt="Foto Pegawai" class="profile-avatar-image">
                </div>
                <label class="profile-camera-btn" for="profile-photo-input" title="Ganti foto">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5h6l1.3 2H20a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h3.7L9 5Z"></path><circle cx="12" cy="13" r="3.5"></circle></svg>
                </label>
            </div>
            <div class="profile-identity">
                <h3><?php echo e($profile['name'] ?? 'Super Adminn'); ?></h3>
                <p><?php echo e($profile['department_label'] ?? 'TEKNOLOGI INFORMASI'); ?></p>
                <?php if (!empty($profile['position'])): ?><span><?php echo e($profile['position']); ?></span><?php endif; ?>
            </div>
            <div class="profile-mini-divider"></div>
            <div class="profile-mini-meta">
                <div>
                    <small>Username</small>
                    <strong><?php echo e($profile['username'] ?? 'admin'); ?></strong>
                </div>
                <div>
                    <small>Lokasi</small>
                    <strong><?php echo e($profile['office_location'] ?? 'Head Office'); ?></strong>
                </div>
            </div>
        </section>

        <section class="profile-form-card">
            <div class="profile-form-header">
                <div class="profile-form-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Z"></path><path d="M4 20a8 8 0 0 1 16 0"></path></svg>
                </div>
                <div>
                    <h2>Personal Information</h2>
                    <p>Semua field bisa diisi dan disimpan.</p>
                </div>
            </div>

            <input id="profile-photo-input" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp,.gif" hidden>

            <div class="profile-form-grid">
                <label class="profile-field">
                    <span>NAMA PEGAWAI</span>
                    <input type="text" name="name" value="<?php echo e($profile['name'] ?? ''); ?>" placeholder="Masukkan nama pegawai" required>
                </label>

                <label class="profile-field profile-file-field">
                    <span>FOTO PEGAWAI</span>
                    <div class="profile-file-shell">
                        <span class="profile-file-choose">Choose File</span>
                        <span class="profile-file-name" data-profile-file-name><?php echo !empty($profile['avatar']) && strpos((string) $profile['avatar'], 'profile-avatar.svg') === false ? 'File uploaded' : 'No file selected'; ?></span>
                    </div>
                </label>

                <label class="profile-field">
                    <span>EMAIL</span>
                    <input type="email" name="email" value="<?php echo e($profile['email'] ?? ''); ?>" placeholder="nama@email.com">
                </label>

                <label class="profile-field">
                    <span>NOMOR HANDPHONE</span>
                    <input type="text" name="phone" value="<?php echo e($profile['phone'] ?? ''); ?>" placeholder="08xxxxxxxxxx">
                </label>

                <label class="profile-field">
                    <span>USERNAME</span>
                    <input type="text" name="username" value="<?php echo e($profile['username'] ?? ''); ?>" placeholder="Username" required>
                </label>

                <label class="profile-field">
                    <span>LOKASI KANTOR <em>(read only design)</em></span>
                    <input type="text" name="office_location" value="<?php echo e($profile['office_location'] ?? ''); ?>" placeholder="Lokasi kantor">
                </label>

                <label class="profile-field">
                    <span>DIVISI / DEPARTMENT</span>
                    <input type="text" name="department" value="<?php echo e($profile['department'] ?? ''); ?>" placeholder="Divisi atau department">
                </label>

                <label class="profile-field">
                    <span>JABATAN / POSITION</span>
                    <input type="text" name="position" value="<?php echo e($profile['position'] ?? ''); ?>" placeholder="Jabatan atau posisi">
                </label>

                <label class="profile-field profile-field-wide">
                    <span>ALAMAT</span>
                    <textarea name="address" rows="4" placeholder="Masukkan alamat lengkap"><?php echo e($profile['address'] ?? ''); ?></textarea>
                </label>
            </div>

            <div class="profile-form-actions">
                <a class="profile-secondary-btn" href="index.php?route=dashboard">Batal</a>
                <button class="profile-primary-btn" type="submit">Simpan Perubahan</button>
            </div>
        </section>
    </form>
</div>

<script>
(function () {
    var input = document.getElementById('profile-photo-input');
    var nameTarget = document.querySelector('[data-profile-file-name]');
    if (!input || !nameTarget) return;
    var shell = document.querySelector('.profile-file-shell');
    if (shell) {
        shell.addEventListener('click', function () { input.click(); });
    }
    input.addEventListener('change', function () {
        var file = input.files && input.files[0];
        nameTarget.textContent = file ? file.name : 'No file selected';
    });
})();
</script>
