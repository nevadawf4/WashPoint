<?php
// ---------- CSRF ----------
function csrf_token()
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

// Taruh di dalam setiap <form method="post">
function csrf_field()
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid()
{
    return isset($_SESSION['_csrf'], $_POST['_csrf'])
        && hash_equals($_SESSION['_csrf'], (string)$_POST['_csrf']);
}

// ---------- Input lama & pesan error per field (dipakai view setelah validasi gagal) ----------
function old($key, $default = '')
{
    return e($_SESSION['_old'][$key] ?? $default);
}

function field_error($key)
{
    $msg = $_SESSION['_errors'][$key] ?? '';
    return $msg === '' ? '' : '<small class="field-error">' . e($msg) . '</small>';
}

// ---------- Nomor telepon ----------
// Menerima: 0812 3456 7890 | +62 812-3456-7890 | 62812... | 812...
// Mengembalikan format baku 62812xxxxxxx, atau null jika bukan nomor seluler Indonesia.
function normalize_phone($raw)
{
    $d = preg_replace('/[\s\-\.\(\)]/', '', (string)$raw);
    if ($d !== '' && $d[0] === '+') $d = substr($d, 1);
    if ($d === '' || !ctype_digit($d)) return null;

    if (strpos($d, '62') === 0)     { /* sudah berawalan 62 */ }
    elseif (strpos($d, '0') === 0)  $d = '62' . substr($d, 1);
    elseif (strpos($d, '8') === 0)  $d = '62' . $d;

    return preg_match('/^628\d{7,11}$/', $d) ? $d : null;
}

// ---------- Teks ----------
// Panjang karakter UTF-8 tanpa bergantung pada ekstensi mbstring. Mengembalikan 0 jika bukan UTF-8 valid.
function text_length($s)
{
    return (int)preg_match_all('/./us', (string)$s);
}

// Ambil nilai POST sebagai string. Jika dikirim sebagai array (mis. nama[]=x) hasilnya string kosong,
// supaya trim()/strlen() tidak melempar TypeError di PHP 8.
function input($key)
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? $v : '';
}
