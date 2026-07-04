<?php
// controllers/UploadHelper.php
// Classe utilitaire pour gérer l'upload d'images

class UploadHelper {

    // Dossier de destination
    private static $uploadDir = 'assets/uploads/products/';

    // Extensions autorisées
    private static $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    // Taille max (5 MB)
    private static $maxSize = 5 * 1024 * 1024;

    /**
     * Upload une image et retourne le nom du fichier
     * Retourne '' si aucun fichier ou en cas d'erreur
     */
    public static function uploadImage(array $file): string {
        // Pas de fichier envoyé
        if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return '';
        }

        // Erreur d'upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return '';
        }

        // Vérifier la taille
        if ($file['size'] > self::$maxSize) {
            $_SESSION['error'] = 'L\'image est trop lourde (max 5 MB)';
            return '';
        }

        // Vérifier l'extension
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, self::$allowedExtensions)) {
            $_SESSION['error'] = 'Format non autorisé. Utilisez : JPG, PNG, GIF, WEBP';
            return '';
        }

        // Créer le dossier s'il n'existe pas
        if (!is_dir(self::$uploadDir)) {
            mkdir(self::$uploadDir, 0755, true);
        }

        // Générer un nom unique
        $newName = uniqid('product_', true) . '.' . $extension;
        $destination = self::$uploadDir . $newName;

        // Déplacer le fichier
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return $newName;
        }

        return '';
    }

    /**
     * Supprimer une image
     */
    public static function deleteImage(string $filename): bool {
        if (empty($filename)) {
            return false;
        }
        $filepath = self::$uploadDir . $filename;
        if (file_exists($filepath)) {
            return unlink($filepath);
        }
        return false;
    }

    /**
     * Récupérer le chemin complet d'une image (pour l'afficher)
     */
    public static function getImagePath(string $filename): string {
        if (empty($filename)) {
            return 'assets/uploads/products/default.png';
        }
        return self::$uploadDir . $filename;
    }
}
?>