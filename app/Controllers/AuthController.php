<?php
class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            redirect(Auth::homeRoute());
        }
        $this->view('auth/login', ['title' => 'Login']);
    }

    public function login()
    {
        $username = $this->input('username');
        $password = $this->input('password');
        remember_input($_POST);

        if ($username === '' || $password === '') {
            flash('error', 'Username dan password wajib diisi.');
            redirect('login');
        }

        if (!LicenseManager::isValid()) {
            flash('error', LicenseManager::currentStatus()['message'] ?? 'Lisensi belum aktif.');
            redirect('activate');
        }

        if (!Auth::attempt($username, $password)) {
            flash('error', 'Username atau password salah.');
            redirect('login');
        }

        clear_old_input();
        flash('success', 'Login berhasil.');
        redirect(Auth::homeRoute());
    }

    public function logout()
    {
        Auth::logout();
        flash('success', 'Anda sudah logout.');
        redirect('login');
    }
}
