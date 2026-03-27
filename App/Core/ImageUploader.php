<?php

namespace App\Core;

class ImageUploader
{
    public static function upload(): string
    {
        $file = $_FILES['image'] ?? null;

        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return '';
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            die("Erreur lors de l'upload.");
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExtensions)) {
            die("Extension non autorisée.");
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $mime = mime_content_type($file['tmp_name']);
        if (!in_array($mime, $allowedMimes)) {
            die("Type de fichier non autorisé.");
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            die("Fichier trop lourd. Maximum : 2 Mo.");
        }

        if (getimagesize($file['tmp_name']) === false) {
            die("Le fichier n'est pas une image valide.");
        }

        $newName   = uniqid('img_', true) . '.' . $ext;
        $uploadDir = __DIR__ . '/../../public/assets/images/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
            die("Erreur lors du déplacement du fichier.");
        }

        return $newName;
    }
}