<?php
// Unggah gambar: validasi di server, ubah ukuran, konversi ke WebP, nama acak, hapus aman.
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}

const UPLOAD_REL = 'assets/uploads/products';
const MAX_UPLOAD_BYTES = 5242880;       // 5 MB per gambar
const MAX_SIDE_PIXELS = 5000;           // sisi terpanjang gambar yang diterima
const MAX_WIDTH = 1200;                 // hasil dikecilkan ke lebar maksimum ini
const MAX_IMAGES_PER_PRODUCT = 6;

function site_root(): string
{
    return dirname(rtrim($_SERVER['DOCUMENT_ROOT'], '/'));   // public_html (situs utama)
}

function upload_dir(): string
{
    return site_root() . '/' . UPLOAD_REL;
}

function ensure_upload_dir(): void
{
    $dir = upload_dir();
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        throw new RuntimeException('Cannot create the upload directory');
    }
    $ht = $dir . '/.htaccess';
    if (!is_file($ht)) {   // folder unggahan tidak boleh menjalankan skrip
        file_put_contents($ht, "Options -Indexes -ExecCGI\n<FilesMatch \"\\.(php|phtml|php[0-9]|phar|pl|py|cgi|sh|shtml)$\">\n  Require all denied\n</FilesMatch>\n");
    }
}

function upload_error_text(int $code): string
{
    switch ($code) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return 'An image is larger than the server allows.';
        case UPLOAD_ERR_PARTIAL:
            return 'The upload was interrupted. Please try again.';
        default:
            return 'The upload failed. Please try again.';
    }
}

function uploaded_files(string $key): array
{
    $out = [];
    if (empty($_FILES[$key]['name'])) {
        return $out;
    }
    $f = $_FILES[$key];
    foreach ((array)$f['name'] as $i => $name) {
        if (($f['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $out[] = ['name' => $name, 'tmp_name' => $f['tmp_name'][$i], 'error' => $f['error'][$i], 'size' => $f['size'][$i]];
    }
    return $out;
}

function store_uploaded_image(array $file): array
{
    if ((int)$file['error'] !== UPLOAD_ERR_OK) {
        throw new InvalidArgumentException(upload_error_text((int)$file['error']));
    }
    if ((int)$file['size'] > MAX_UPLOAD_BYTES) {
        throw new InvalidArgumentException('Each image must be 5 MB or smaller.');
    }
    if (!is_uploaded_file($file['tmp_name'])) {
        throw new InvalidArgumentException('Invalid upload.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $info = @getimagesize($file['tmp_name']);
    if (!$info || !in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        throw new InvalidArgumentException('Only JPG, PNG or WebP images are allowed.');
    }
    if ($info[0] < 1 || $info[1] < 1 || $info[0] > MAX_SIDE_PIXELS || $info[1] > MAX_SIDE_PIXELS) {
        throw new InvalidArgumentException('An image is too large (max ' . MAX_SIDE_PIXELS . ' px on each side).');
    }
    if ($mime === 'image/jpeg') {
        $src = @imagecreatefromjpeg($file['tmp_name']);
    } elseif ($mime === 'image/png') {
        $src = @imagecreatefrompng($file['tmp_name']);
    } else {
        $src = @imagecreatefromwebp($file['tmp_name']);
    }
    if (!$src) {
        throw new InvalidArgumentException('An image could not be read. Please try another file.');
    }
    if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {   // putar sesuai orientasi kamera
        $exif = @exif_read_data($file['tmp_name']);
        $angle = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 1] ?? 0;
        if ($angle) {
            $rot = imagerotate($src, $angle, 0);
            if ($rot) {
                imagedestroy($src);
                $src = $rot;
            }
        }
    }
    $w = imagesx($src);
    $h = imagesy($src);
    if ($w > MAX_WIDTH) {
        $nh = (int)round($h * MAX_WIDTH / $w);
        $dst = imagecreatetruecolor(MAX_WIDTH, $nh);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, MAX_WIDTH, $nh, $w, $h);
        imagedestroy($src);
        $src = $dst;
        $w = MAX_WIDTH;
        $h = $nh;
    } else {
        imagepalettetotruecolor($src);
        imagealphablending($src, false);
        imagesavealpha($src, true);
    }
    ensure_upload_dir();
    $name = bin2hex(random_bytes(12)) . '.webp';
    $target = upload_dir() . '/' . $name;
    $ok = imagewebp($src, $target, 80);
    imagedestroy($src);
    if (!$ok) {
        throw new RuntimeException('Could not save the image');
    }
    @chmod($target, 0644);
    return [UPLOAD_REL . '/' . $name, $w, $h];
}

function delete_upload_file(string $rel): void
{
    // Hanya berkas hasil unggahan dashboard yang boleh dihapus. Gambar lama (assets/img/...) tidak pernah disentuh.
    if (!preg_match('#^' . preg_quote(UPLOAD_REL, '#') . '/[a-f0-9]{24}\.webp$#', $rel)) {
        return;
    }
    $file = site_root() . '/' . $rel;
    if (is_file($file)) {
        @unlink($file);
    }
}
