<?php
class Controller
{
    protected function model($name)
    {
        require_once __DIR__ . "/../models/$name.php";
        return new $name;
    }

    protected function view($view, $data = [])
    {
        extract($data);
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . "/../views/$view.php";
        require __DIR__ . '/../views/layout/footer.php';
        // input lama & error field hanya berlaku untuk satu kali tampil
        unset($_SESSION['_old'], $_SESSION['_errors']);
    }

    protected function redirect($path)
    {
        header('Location: ' . BASEURL . '/' . ltrim($path, '/'));
        exit;
    }

    protected function flash($msg, $type = 'success')
    {
        $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
    }

    protected function isPost()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    // Simpan error per field + input lama (tanpa password) lalu kembali ke form
    protected function backWithErrors($path, array $errors, array $old = [])
    {
        $_SESSION['_errors'] = $errors;
        $_SESSION['_old'] = $old;
        $this->redirect($path);
    }

    // Tolak POST tanpa token CSRF yang valid
    protected function verifyCsrf($backTo)
    {
        if (!csrf_valid()) {
            $this->flash('Sesi formulir kedaluwarsa. Silakan coba lagi.', 'error');
            $this->redirect($backTo);
        }
    }

    // Pengguna yang sudah login tidak perlu melihat halaman login/daftar lagi
    protected function redirectIfLoggedIn()
    {
        if (Auth::check()) {
            $this->redirect(Auth::homeFor(Auth::user()['role']));
        }
    }

    // Batasi akses berdasarkan role. Boleh satu role ('admin') atau beberapa (['admin', 'kasir']).
    protected function requireRole($roles)
    {
        if (!Auth::check()) {
            $this->flash('Silakan login terlebih dahulu.', 'error');
            $this->redirect('auth/login');
        }
        if (!in_array(Auth::user()['role'], (array)$roles, true)) {
            $this->redirect(Auth::homeFor(Auth::user()['role']));
        }
    }
}
