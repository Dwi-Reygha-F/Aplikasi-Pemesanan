<?php

function validateFile($file, $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], $maxSize = 2097152) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['valid' => false, 'msg' => 'Error upload file'];
    }
    if (!in_array($file['type'], $allowedTypes)) {
        return ['valid' => false, 'msg' => 'Tipe file tidak diizinkan. Hanya JPG, PNG, GIF, WEBP'];
    }
    if ($file['size'] > $maxSize) {
        return ['valid' => false, 'msg' => 'Ukuran file maksimal 2MB'];
    }
    return ['valid' => true];
}
