<?php
class LicenseController extends Controller
{
    public function activateForm()
    {
        $status = LicenseManager::currentStatus();
        $this->standalone('license/activate', [
            'title' => 'Aktivasi Lisensi',
            'status' => $status,
            'requestCode' => LicenseManager::requestCode(),
            'currentHost' => LicenseManager::currentHost(),
            'basePath' => LicenseManager::appBasePath(),
        ]);
    }

    public function activateSave()
    {
        $licenseText = trim((string) ($_POST['license_text'] ?? ''));
        if ($licenseText === '' && isset($_FILES['license_file']) && is_array($_FILES['license_file']) && (int) ($_FILES['license_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $tmp = (string) ($_FILES['license_file']['tmp_name'] ?? '');
            if ($tmp !== '' && is_uploaded_file($tmp)) {
                $licenseText = (string) file_get_contents($tmp);
            }
        }

        $result = LicenseManager::activateFromInput($licenseText);
        if (!$result['ok']) {
            flash('error', $result['message']);
            redirect('activate');
        }

        flash('success', $result['message']);
        if (Auth::check()) {
            redirect(Auth::homeRoute());
        }
        redirect('login');
    }

    public function remove()
    {
        LicenseManager::removeLicense();
        Auth::logout();
        flash('success', 'Lisensi berhasil dihapus dari instalasi ini.');
        redirect('activate');
    }
}
