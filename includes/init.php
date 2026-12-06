<?php
// Dipanggil paling atas di setiap halaman: memulai session dan menyediakan fungsi bantu.
date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

define('COOKIE_EMAIL', 'singgah_email');

// pengaturan database (default XAMPP/Laragon)
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_singgah');
define('DB_USER', 'root');
define('DB_PASS', '');

// escape output agar aman dari XSS
function e($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

// huruf pertama nama (huruf besar), aman walau ekstensi mbstring belum aktif
function inisial($nama)
{
    $c = function_exists('mb_substr') ? mb_substr($nama, 0, 1) : substr($nama, 0, 1);
    return function_exists('mb_strtoupper') ? mb_strtoupper($c) : strtoupper($c);
}

function is_logged_in()
{
    return !empty($_SESSION['user']);
}

// id user yang sedang login; session lama yang belum punya id dicari lewat email
function user_id()
{
    if (empty($_SESSION['user']['id']) && !empty($_SESSION['user']['email'])) {
        $u = find_user($_SESSION['user']['email']);
        if ($u) {
            $_SESSION['user']['id'] = (int) $u['id'];
        }
    }
    return (int) ($_SESSION['user']['id'] ?? 0);
}

function require_login()
{
    if (!is_logged_in() || user_id() === 0) {
        if (is_logged_in()) {
            // session lama dari data file, akunnya tidak ada di database
            $_SESSION = [];
            flash_set('Silakan masuk lagi atau daftar akun baru.');
        }
        header('Location: login.php');
        exit;
    }
}

function redirect($to)
{
    header('Location: ' . $to);
    exit;
}

// pesan sekali tampil (flash) yang disimpan di session
function flash_set($msg)
{
    $_SESSION['flash'] = $msg;
}

function flash_get()
{
    $m = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    return $m;
}

// token CSRF sederhana untuk form POST
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_ok()
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

// koneksi database (PDO), dibuat sekali lalu dipakai ulang
function db()
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '+07:00'",
                ]
            );
        } catch (PDOException $ex) {
            http_response_code(500);
            exit('Koneksi database gagal. Cek pengaturan DB_* di includes/init.php dan pastikan MySQL menyala.');
        }
    }
    return $pdo;
}

// jalankan query berparameter, kembalikan statement-nya
function ambil($sql, array $args = [])
{
    $s = db()->prepare($sql);
    $s->execute($args);
    return $s;
}

// pengguna: kolom full_name dan password dipetakan ke nama dan hash
function find_user($email)
{
    $s = ambil('SELECT id, full_name AS nama, email, password AS hash, role FROM users WHERE email = ?', [$email]);
    return $s->fetch() ?: null;
}

function create_user($nama, $email, $hash)
{
    ambil('INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)', [$nama, $email, $hash]);
}

// ---- helper tampilan dan validasi ----

function rupiah($n)
{
    return 'Rp ' . number_format((int) $n, 0, ',', '.');
}

function tgl_valid($v)
{
    $d = DateTime::createFromFormat('Y-m-d', (string) $v);
    return $d && $d->format('Y-m-d') === $v;
}

// 14 Okt
function tgl_id($d)
{
    static $b = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($d);
    return date('j', $t) . ' ' . $b[(int) date('n', $t)];
}

// "5 mnt", "2 jam", "Kemarin"
function waktu_lalu($dt)
{
    $s = time() - strtotime($dt);
    if ($s < 60) return 'Baru saja';
    if ($s < 3600) return floor($s / 60) . ' mnt';
    if ($s < 86400) return floor($s / 3600) . ' jam';
    if ($s < 172800) return 'Kemarin';
    return tgl_id($dt);
}

// satu baris field form, memakai kelas fld/inp/err
function fld($name, $label, $inner, array $err)
{
    echo '<div class="fld' . (isset($err[$name]) ? ' bad' : '') . '"><label for="' . $name . '">' . $label . '</label>'
        . '<div class="inp">' . $inner . '</div><p class="err">' . e($err[$name] ?? '') . '</p></div>';
}

// daftar <option> untuk select
function opsi(array $pilihan, $dipilih)
{
    $h = '';
    foreach ($pilihan as $p) {
        $h .= '<option value="' . e($p) . '"' . ($p === $dipilih ? ' selected' : '') . '>' . e(ucfirst($p)) . '</option>';
    }
    return $h;
}

// data properti milik user, lengkap dengan jumlah pesanan dan pendapatan per properti
function data_properti($uid, $status = '')
{
    $sql = "SELECT p.*,
        (SELECT COUNT(*) FROM pemesanan b
          WHERE b.properti_id = p.id AND b.status <> 'dibatalkan') AS jml_pesanan,
        (SELECT COALESCE(SUM(b.total), 0) FROM pemesanan b
          WHERE b.properti_id = p.id AND b.status IN ('dikonfirmasi','selesai')) AS pendapatan
        FROM properti p WHERE p.owner_id = ?";
    $args = [$uid];
    if ($status !== '') {
        $sql .= ' AND p.status = ?';
        $args[] = $status;
    }
    return ambil($sql . ' ORDER BY p.dibuat DESC', $args)->fetchAll();
}