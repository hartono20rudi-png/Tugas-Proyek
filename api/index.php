<?php
declare(strict_types=1);

/**
 * SIPAPD JSON API
 * Base path: /api
 */
require_once __DIR__ . '/../config/database.php';
date_default_timezone_set('Asia/Jakarta');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(int $httpCode, bool $success, string $message, array $data = [], array $meta = [], array $errors = []): void {
    http_response_code($httpCode);
    $body = ['success' => $success, 'message' => $message, 'data' => $data];
    if ($meta) $body['meta'] = $meta;
    if ($errors) $body['errors'] = $errors;
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
function api_method(): string { return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'); }
function api_body(): array {
    $raw = file_get_contents('php://input');
    if (!$raw) return [];
    $v = json_decode($raw, true);
    if (!is_array($v)) respond(422, false, 'Format JSON tidak valid.', [], [], ['body' => ['Harus berupa objek JSON.']]);
    return $v;
}
function bearer_token(): string {
    $h = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (!$h && function_exists('getallheaders')) {
        $headers = getallheaders();
        $h = $headers['Authorization'] ?? $headers['authorization'] ?? '';
    }
    return preg_match('/Bearer\s+(.+)/i', $h, $m) ? trim($m[1]) : '';
}
function authenticated_user(): array {
    $token = bearer_token();
    if ($token === '') respond(401, false, 'Token tidak ada atau tidak valid.');
    $q = db()->prepare('SELECT u.id,u.nama,u.email,u.role,u.unit_id,u.aktif FROM api_tokens t JOIN users u ON u.id=t.user_id WHERE t.token_hash=? AND t.expires_at > NOW() AND u.aktif=1 LIMIT 1');
    $q->execute([hash('sha256', $token)]);
    $user = $q->fetch();
    if (!$user) respond(401, false, 'Token salah, tidak aktif, atau kedaluwarsa.');
    return $user;
}
function enum_value(string $value): string {
    $map = [
        'Aplikasi Baru' => 'aplikasi_baru',
        'Pengembangan Fitur' => 'pengembangan_fitur',
        'Perbaikan Bug' => 'perbaikan_bug',
        'Diajukan' => 'diajukan', 'Diverifikasi' => 'diverifikasi',
        'Disetujui' => 'disetujui', 'Dikerjakan' => 'dikerjakan',
        'Selesai' => 'selesai', 'Ditolak' => 'ditolak',
        'Rendah' => 'rendah', 'Sedang' => 'sedang',
        'Tinggi' => 'tinggi', 'Kritis' => 'kritis'
    ];
    return $map[$value] ?? strtolower(str_replace(' ', '_', $value));
}
function request_data(array $r): array {
    return [
        'id' => (int)$r['id'],
        'nomor' => $r['kode'],
        'judul' => $r['judul'],
        'jenis' => enum_value($r['jenis']),
        'status' => enum_value($r['status']),
        'prioritas' => $r['prioritas'] !== null ? enum_value($r['prioritas']) : null,
        'perangkat_daerah' => $r['nama_unit'],
        'target_tanggal' => $r['target_tanggal'] ?: null,
        'updated_at' => date(DATE_ATOM, strtotime($r['updated_at']))
    ];
}
try {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $path = preg_replace('#^.*/api(?:/|$)#', '', (string)$path);
    $path = trim($path, '/');
    $method = api_method();

    if ($path === 'login' && $method === 'POST') {
        $body = api_body();
        $errors = [];
        if (empty($body['email']) || !filter_var($body['email'], FILTER_VALIDATE_EMAIL)) $errors['email'][] = 'Email wajib diisi dengan format yang valid.';
        if (!isset($body['password']) || $body['password'] === '') $errors['password'][] = 'Password wajib diisi.';
        if ($errors) respond(422, false, 'Validasi input gagal.', [], [], $errors);
        $q = db()->prepare('SELECT id,nama,email,password,role,unit_id FROM users WHERE email=? AND aktif=1 LIMIT 1');
        $q->execute([trim($body['email'])]);
        $u = $q->fetch();
        if (!$u || !password_verify((string)$body['password'], $u['password'])) respond(401, false, 'Email atau password salah.');
        $plain = bin2hex(random_bytes(32));
        $ins = db()->prepare('INSERT INTO api_tokens(user_id,token_hash,expires_at) VALUES(?,?,DATE_ADD(NOW(), INTERVAL 12 HOUR))');
        $ins->execute([(int)$u['id'], hash('sha256', $plain)]);
        respond(200, true, 'Login berhasil.', [[
            'token' => $plain, 'token_type' => 'Bearer', 'expires_in' => 43200,
            'user' => ['id'=>(int)$u['id'], 'nama'=>$u['nama'], 'email'=>$u['email'], 'role'=>$u['role'], 'unit_id'=>$u['unit_id'] !== null ? (int)$u['unit_id'] : null]
        ]]);
    }

    if ($path === 'logout' && $method === 'POST') {
        authenticated_user();
        $token = bearer_token();
        db()->prepare('DELETE FROM api_tokens WHERE token_hash=?')->execute([hash('sha256', $token)]);
        respond(200, true, 'Logout berhasil.');
    }

    if ($path === 'permintaan' && $method === 'GET') {
        $u = authenticated_user();
        $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
        $perPage = filter_input(INPUT_GET, 'per_page', FILTER_VALIDATE_INT);
        $page = $page && $page > 0 ? $page : 1;
        $perPage = $perPage && $perPage > 0 ? min($perPage, 100) : 10;
        $where = ''; $params = [];
        if ($u['role'] === 'operator') { $where = ' WHERE r.unit_id=?'; $params[] = (int)$u['unit_id']; }
        elseif ($u['role'] === 'developer') { $where = ' WHERE r.developer_id=?'; $params[] = (int)$u['id']; }
        $count = db()->prepare('SELECT COUNT(*) FROM requests r'.$where);
        $count->execute($params); $total = (int)$count->fetchColumn();
        $sql = 'SELECT r.id,r.kode,r.judul,r.jenis,r.status,r.prioritas,r.target_tanggal,r.updated_at,p.nama_unit FROM requests r JOIN perangkat_daerah p ON p.id=r.unit_id'.$where.' ORDER BY r.updated_at DESC LIMIT ? OFFSET ?';
        $q = db()->prepare($sql);
        $i = 1;
        foreach ($params as $v) $q->bindValue($i++, $v, PDO::PARAM_INT);
        $q->bindValue($i++, $perPage, PDO::PARAM_INT);
        $q->bindValue($i, ($page-1)*$perPage, PDO::PARAM_INT);
        $q->execute();
        $rows = array_map('request_data', $q->fetchAll());
        respond(200, true, 'Data permintaan berhasil diambil', $rows, ['page'=>$page, 'per_page'=>$perPage, 'total'=>$total]);
    }

    if (preg_match('#^permintaan/([0-9]+)$#', $path, $m) && $method === 'GET') {
        $u = authenticated_user();
        $q = db()->prepare('SELECT r.id,r.kode,r.judul,r.jenis,r.status,r.prioritas,r.target_tanggal,r.updated_at,p.nama_unit,r.unit_id,r.developer_id FROM requests r JOIN perangkat_daerah p ON p.id=r.unit_id WHERE r.id=?');
        $q->execute([(int)$m[1]]);
        $r = $q->fetch();
        if (!$r) respond(404, false, 'Data permintaan tidak ditemukan.');
        if (($u['role'] === 'operator' && (int)$r['unit_id'] !== (int)$u['unit_id']) ||
            ($u['role'] === 'developer' && (int)$r['developer_id'] !== (int)$u['id'])) {
            respond(403, false, 'Anda tidak berhak mengakses permintaan ini.');
        }
        respond(200, true, 'Data permintaan berhasil diambil', [request_data($r)]);
    }

    respond(404, false, 'Endpoint tidak ditemukan.');
} catch (Throwable $e) {
    error_log('SIPAPD API error: '.$e->getMessage());
    respond(500, false, 'Terjadi galat pada server. Silakan coba kembali.');
}
