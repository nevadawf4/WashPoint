<?php
class AuthController extends Controller
{
    // Hash dummy agar waktu respon sama baik user ada maupun tidak (cegah user enumeration via timing)
    const DUMMY_HASH = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

    // ---------------------------------------------------------------- US-01 Login multi role
    public function login()
    {
        $this->redirectIfLoggedIn();

        if ($this->isPost()) {
            $this->verifyCsrf('auth/login');

            $identifier = trim(input('identifier'));
            $password   = input('password');
            $remember   = !empty($_POST['remember']);

            if ($identifier === '' || $password === '') {
                $this->backWithErrors('auth/login', [], ['identifier' => $identifier]);
            }

            $attempts = $this->model('LoginAttempt');
            $key = $this->attemptKey($identifier);
            $ip  = $_SERVER['REMOTE_ADDR'] ?? '';

            if ($attempts->recentFailures($key, $ip, LOGIN_LOCK_MINUTES) >= LOGIN_MAX_ATTEMPTS) {
                $this->flash('Terlalu banyak percobaan login. Coba lagi dalam ' . LOGIN_LOCK_MINUTES . ' menit.', 'error');
                $this->backWithErrors('auth/login', [], ['identifier' => $identifier]);
            }

            $users = $this->model('User');
            $user  = $users->findByIdentifier($identifier);

            if (password_verify($password, $user['password'] ?? self::DUMMY_HASH) && $user) {
                $attempts->clear($key, $ip);
                if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
                    $users->updatePasswordHash($user['id'], password_hash($password, PASSWORD_DEFAULT));
                }
                Auth::login($user, $remember);
                $this->redirect(Auth::homeFor($user['role']));
            }

            $attempts->record($key, $ip);
            $this->flash('Nomor/email atau password salah.', 'error');
            $this->backWithErrors('auth/login', [], ['identifier' => $identifier]);
        }

        $this->view('auth/login');
    }

    // ---------------------------------------------------------------- US-03 Register pelanggan
    public function register()
    {
        $this->redirectIfLoggedIn();

        if ($this->isPost()) {
            $this->verifyCsrf('auth/register');

            $nama     = trim(preg_replace('/\s+/', ' ', input('nama')));
            $phoneRaw = trim(input('phone'));
            $phone    = normalize_phone($phoneRaw);
            $email    = strtolower(trim(input('email')));
            $pass     = input('password');
            $confirm  = input('password_confirm');
            $terms    = !empty($_POST['terms']);

            $users  = $this->model('User');
            $errors = [];

            if (text_length($nama) < 2 || text_length($nama) > 100) {
                $errors['nama'] = 'Nama lengkap wajib diisi (2-100 karakter).';
            }
            if ($phone === null) {
                $errors['phone'] = 'Masukkan nomor WhatsApp yang valid, contoh 0812 3456 7890 atau +62 812 3456 7890.';
            } elseif ($users->findByPhone($phone)) {
                $errors['phone'] = 'Nomor WhatsApp sudah terdaftar.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
                $errors['email'] = 'Format email tidak valid.';
            } elseif ($users->findByEmail($email)) {
                $errors['email'] = 'Email sudah terdaftar.';
            }
            if (strlen($pass) < PASSWORD_MIN) {
                $errors['password'] = 'Password minimal ' . PASSWORD_MIN . ' karakter.';
            } elseif (strlen($pass) > 72) {
                $errors['password'] = 'Password maksimal 72 karakter.';
            }
            if (!isset($errors['password']) && $pass !== $confirm) {
                $errors['password_confirm'] = 'Konfirmasi password tidak sama.';
            }
            if (!$terms) {
                $errors['terms'] = 'Anda harus menyetujui Terms of Service.';
            }

            $old = ['nama' => $nama, 'phone' => $phoneRaw, 'email' => $email];
            if ($errors) {
                $this->flash('Periksa kembali data yang Anda isi.', 'error');
                $this->backWithErrors('auth/register', $errors, $old);
            }

            try {
                $users->create($nama, $phone, $email, $pass);
            } catch (PDOException $ex) {
                // Dua pendaftaran bersamaan dengan data sama: constraint UNIQUE di database yang menang
                if (($ex->errorInfo[1] ?? 0) === 1062) {
                    $field = stripos($ex->getMessage(), 'phone') !== false ? 'phone' : 'email';
                    $this->flash('Periksa kembali data yang Anda isi.', 'error');
                    $this->backWithErrors('auth/register', [$field => 'Data ini sudah terdaftar.'], $old);
                }
                throw $ex;
            }

            $this->flash('Pendaftaran berhasil, silakan login.');
            $this->redirect('auth/login');
        }

        $this->view('auth/register');
    }

    public function logout()
    {
        Auth::logout();
        header('Location: ' . BASEURL . '/');
        exit;
    }

    // Kunci pembatasan percobaan: email huruf kecil, atau nomor HP versi baku
    private function attemptKey($identifier)
    {
        if (strpos($identifier, '@') !== false) {
            return substr(strtolower($identifier), 0, 100);
        }
        return normalize_phone($identifier) ?? substr(strtolower($identifier), 0, 100);
    }
}
