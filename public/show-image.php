<?php
$file = $_GET['file'] ?? '';
if (!$file) {
    http_response_code(404);
    exit('File tidak ditemukan.');
}

// Cegah akses keluar dari folder storage
$file = str_replace('\\', '/', $file);
$file = ltrim($file, '/');
if (preg_match('/(\.\.\/|\.\.\\\)/', $file)) {
    http_response_code(403);
    exit('Akses ditolak.');
}

$path = __DIR__ . '/storage/' . $file;
if (!file_exists($path)) {
    http_response_code(404);
    exit('File tidak ditemukan: ' . $file);
}

$mime = mime_content_type($path);
header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($path));
readfile($path);