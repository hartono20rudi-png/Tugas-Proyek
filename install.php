<?php
require_once __DIR__ . '/config/config.php';

if (version_compare(PHP_VERSION, '8.2.0', '<')) {
    die('Aplikasi membutuhkan PHP 8.2 atau lebih baru.');
}
if (file_exists(__DIR__ . '/config/installed.lock')) {
    header('Location: login.php');
    exit;
}
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (empty($_SESSION['setup_csrf'])) {
    $_SESSION['setup_csrf'] = bin2hex(random_bytes(32));
}

$error = '';
$success = false;
$defaults = array(
    'host' => 'localhost',
    'name' => 'sipapd',
    'user' => 'root',
    'pass' => '',
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $token = isset($_POST['csrf']) ? $_POST['csrf'] : '';
        if (!hash_equals($_SESSION['setup_csrf'], $token)) {
            throw new RuntimeException('Token keamanan tidak valid. Muat ulang halaman.');
        }

        $host = trim(isset($_POST['db_host']) ? $_POST['db_host'] : 'localhost');
        $name = trim(isset($_POST['db_name']) ? $_POST['db_name'] : 'sipapd');
        $user = trim(isset($_POST['db_user']) ? $_POST['db_user'] : 'root');
        $pass = isset($_POST['db_pass']) ? $_POST['db_pass'] : '';

        if ($host === '' || $user === '' || !preg_match('/^[a-zA-Z0-9_]+$/', $name)) {
            throw new RuntimeException('Host, username, dan nama database harus valid. Nama database hanya boleh berisi huruf, angka, dan underscore.');
        }

        $server = new PDO(
            'mysql:host=' . $host . ';charset=utf8mb4',
            $user,
            $pass,
            array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            )
        );
        $server->exec('CREATE DATABASE IF NOT EXISTS `' . $name . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');

        $pdo = new PDO(
            'mysql:host=' . $host . ';dbname=' . $name . ';charset=utf8mb4',
            $user,
            $pass,
            array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            )
        );

        $schema = file_get_contents(__DIR__ . '/database/sipapd.sql');
        if ($schema === false) {
            throw new RuntimeException('File database/sipapd.sql tidak ditemukan.');
        }

        // The SQL file contains simple DDL and seed statements; remove database-selection lines.
        $schema = preg_replace('/^\s*CREATE DATABASE.*?;\s*$/im', '', $schema);
        $schema = preg_replace('/^\s*USE\s+[^;]+;\s*$/im', '', $schema);
        $schema = preg_replace('/^\s*--.*$/m', '', $schema);
        $statements = preg_split('/;\s*(?:\r?\n|$)/', $schema);
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if ($statement !== '') {
                $pdo->exec($statement);
            }
        }

        $baseUrl = str_replace('\\', '/', dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : ''));
        if ($baseUrl === '/' || $baseUrl === '.') {
            $baseUrl = '';
        }
        $config = "<?php\n"
            . "declare(strict_types=1);\n"
            . "define('APP_NAME', 'SIPAPD - Sistem Pengelolaan Permintaan Aplikasi');\n"
            . "define('BASE_URL', " . var_export($baseUrl, true) . ");\n"
            . "define('DB_HOST', " . var_export($host, true) . ");\n"
            . "define('DB_NAME', " . var_export($name, true) . ");\n"
            . "define('DB_USER', " . var_export($user, true) . ");\n"
            . "define('DB_PASS', " . var_export($pass, true) . ");\n"
            . "define('UPLOAD_DIR', __DIR__ . '/../uploads/');\n"
            . "define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024);\n"
            . "date_default_timezone_set('Asia/Jakarta');\n";

        if (file_put_contents(__DIR__ . '/config/config.php', $config, LOCK_EX) === false) {
            throw new RuntimeException('Database berhasil dibuat, tetapi config/config.php tidak dapat ditulis. Berikan izin tulis pada folder config lalu ulangi instalasi.');
        }
        if (!is_dir(__DIR__ . '/uploads')) {
            mkdir(__DIR__ . '/uploads', 0755, true);
        }
        if (!is_writable(__DIR__ . '/uploads')) {
            @chmod(__DIR__ . '/uploads', 0755);
        }
        if (file_put_contents(__DIR__ . '/config/installed.lock', date('c'), LOCK_EX) === false) {
            throw new RuntimeException('Instalasi database selesai, tetapi file pengunci tidak dapat dibuat. Periksa izin tulis folder config.');
        }
        $success = true;
    } catch (Exception $e) {
        $error = $e->getMessage();
    } catch (Throwable $e) {
        $error = 'Terjadi kesalahan instalasi: ' . $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Instalasi SIPAPD</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f3f6fb}.setup-card{max-width:650px;margin:5vh auto;border:0;border-radius:16px}
</style>
</head>
<body>
<div class="container">
<div class="card shadow-sm setup-card"><div class="card-body p-4 p-md-5">
<h2 class="mb-2">Instalasi SIPAPD</h2>
<p class="text-muted">Atur koneksi MySQL untuk membuat database dan akun login awal.</p>
<?php if ($success): ?>
<div class="alert alert-success">Instalasi berhasil. Database dan akun awal sudah dibuat.</div>
<h5>Akun login awal</h5>
<ul>
<li><strong>Admin:</strong> admin@sipapd.local / password</li>
<li><strong>Developer:</strong> developer@sipapd.local / password</li>
<li><strong>Operator:</strong> operator@sipapd.local / password</li>
</ul>
<p class="text-danger small">Segera ubah password demo setelah login. Hapus atau lindungi file install.php setelah instalasi.</p>
<a class="btn btn-primary" href="login.php">Masuk ke SIPAPD</a>
<?php else: ?>
<?php if ($error !== ''): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['setup_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
<div class="mb-3"><label class="form-label">Host MySQL</label><input class="form-control" name="db_host" value="<?php echo htmlspecialchars(isset($_POST['db_host']) ? $_POST['db_host'] : $defaults['host'], ENT_QUOTES, 'UTF-8'); ?>" required></div>
<div class="mb-3"><label class="form-label">Nama Database</label><input class="form-control" name="db_name" value="<?php echo htmlspecialchars(isset($_POST['db_name']) ? $_POST['db_name'] : $defaults['name'], ENT_QUOTES, 'UTF-8'); ?>" required></div>
<div class="mb-3"><label class="form-label">Username MySQL</label><input class="form-control" name="db_user" value="<?php echo htmlspecialchars(isset($_POST['db_user']) ? $_POST['db_user'] : $defaults['user'], ENT_QUOTES, 'UTF-8'); ?>" required></div>
<div class="mb-3"><label class="form-label">Password MySQL</label><input class="form-control" type="password" name="db_pass" value=""></div>
<button class="btn btn-primary w-100">Pasang Database & Buat Login</button>
</form>
<div class="small text-muted mt-3">Default XAMPP: localhost / sipapd / root / password kosong. Membutuhkan ekstensi PDO MySQL.</div>
<?php endif; ?>
</div></div></div>
</body></html>
