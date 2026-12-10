<?php
if (version_compare(PHP_VERSION, '8.2.0', '<')) {
    http_response_code(500);
    exit('Aplikasi SIPAPD membutuhkan PHP 8.2 atau lebih baru.');
}
require_once __DIR__ . '/../config/database.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): void { header('Location: ' . BASE_URL . $path); exit; }
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if (!current_user()) redirect('/login.php'); }
function require_role(array $roles): void {
    require_login();
    if (!in_array(current_user()['role'], $roles, true)) {
        http_response_code(403); exit('403 - Anda tidak memiliki hak akses.');
    }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf'] ?? '';
        if (!hash_equals(csrf_token(), $token)) {
            http_response_code(419); exit('Token keamanan tidak valid. Muat ulang halaman.');
        }
    }
}
function flash(string $key, ?string $message = null): ?string {
    if ($message !== null) { $_SESSION['flash'][$key] = $message; return null; }
    $value = $_SESSION['flash'][$key] ?? null; unset($_SESSION['flash'][$key]); return $value;
}
function status_badge(string $status): string {
    $map = ['Diajukan'=>'primary','Diverifikasi'=>'info','Disetujui'=>'success','Dikerjakan'=>'warning','Selesai'=>'success','Ditolak'=>'danger'];
    return '<span class="badge text-bg-' . ($map[$status] ?? 'secondary') . '">' . e($status) . '</span>';
}
function log_history(int $requestId, ?string $old, string $new, string $note = ''): void {
    $stmt = db()->prepare('INSERT INTO request_histories (request_id,user_id,old_status,new_status,note) VALUES (?,?,?,?,?)');
    $stmt->execute([$requestId, current_user()['id'], $old, $new, $note]);
}
function can_view_request(array $r): bool {
    $u = current_user();
    if (!$u) return false;
    if ($u['role'] === 'admin') return true;
    if ($u['role'] === 'developer') return (int)$r['developer_id'] === (int)$u['id'];
    return (int)$r['unit_id'] === (int)$u['unit_id'];
}
function request_by_id(int $id): ?array {
    $s = db()->prepare('SELECT r.*, p.nama_unit, u.nama AS operator_nama, d.nama AS developer_nama FROM requests r JOIN perangkat_daerah p ON p.id=r.unit_id JOIN users u ON u.id=r.operator_id LEFT JOIN users d ON d.id=r.developer_id WHERE r.id=?');
    $s->execute([$id]); return $s->fetch() ?: null;
}
function upload_attachment(string $field): ?string {
    if (empty($_FILES[$field]['name'])) return null;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > MAX_UPLOAD_SIZE) throw new RuntimeException('File gagal diunggah atau melebihi 5 MB.');
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    $allowed = ['pdf','doc','docx','jpg','jpeg','png','xlsx','xls'];
    if (!in_array($ext, $allowed, true)) throw new RuntimeException('Format file tidak diizinkan.');
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
    $name = bin2hex(random_bytes(16)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $name)) throw new RuntimeException('Tidak dapat menyimpan lampiran.');
    return $name;
}
