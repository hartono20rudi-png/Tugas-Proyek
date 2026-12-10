<?php
require_once __DIR__.'/includes/functions.php'; require_login(); $id=(int)($_GET['id']??0); $r=request_by_id($id);
if(!$r || !can_view_request($r) || !$r['lampiran']){http_response_code(404);exit('File tidak ditemukan.');}
$path=UPLOAD_DIR.basename($r['lampiran']); if(!is_file($path)){http_response_code(404);exit('File tidak tersedia.');}
header('Content-Type: application/octet-stream'); header('Content-Disposition: attachment; filename="'.basename($path).'"'); header('Content-Length: '.filesize($path)); readfile($path); exit;
