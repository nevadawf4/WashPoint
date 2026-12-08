<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'laundry_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('APP_NAME', 'LaundryKu');
// Otomatis mendeteksi folder aplikasi, mis. /laundry/public
define('BASEURL', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'));

// Role => controller tujuan setelah login. Tambah role baru cukup dengan menambah satu baris di sini
// (dan menambah nilai ENUM role di tabel users).
define('ROLE_HOME', ['admin' => 'admin', 'pelanggan' => 'customer']);

// Pengaturan autentikasi
define('REMEMBER_DAYS', 30);        // lama "Ingat perangkat ini"
define('LOGIN_MAX_ATTEMPTS', 5);    // gagal berturut-turut sebelum dikunci sementara
define('LOGIN_LOCK_MINUTES', 15);   // lama penguncian
define('PASSWORD_MIN', 8);          // sesuai desain: "at least 8 characters"
