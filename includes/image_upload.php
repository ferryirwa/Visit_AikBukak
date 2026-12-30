<?php
// Only accept raster images. Generate the stored name from the detected type.
function save_uploaded_image(string $field, string $existing = ''): string {
    $file = $_FILES[$field] ?? null;
    if ($file === null || ($file['error'] ?? null) === UPLOAD_ERR_NO_FILE) {
        return $existing;
    }

    $reject = static function (): void {
        http_response_code(400);
        exit('Upload gagal. Gunakan gambar JPEG, PNG, GIF, atau WebP maksimal 5 MB.');
    };
    if (!is_array($file) || ($file['error'] ?? null) !== UPLOAD_ERR_OK ||
        !isset($file['tmp_name'], $file['size']) || !is_string($file['tmp_name']) ||
        !is_uploaded_file($file['tmp_name']) || $file['size'] > 5 * 1024 * 1024) {
        $reject();
    }
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $image = @getimagesize($file['tmp_name']);
    if (!isset($types[$mime]) || !$image || ($image['mime'] ?? '') !== $mime) {
        $reject();
    }
    $name = bin2hex(random_bytes(16)) . '.' . $types[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/' . $name)) {
        $reject();
    }
    return $name;
}
