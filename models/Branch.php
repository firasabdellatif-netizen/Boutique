<?php
// models/Branch.php
// Ce modèle gère toutes les requêtes SQL sur la table branches.

require_once 'models/Database.php';

class Branch {

    // Récupérer toutes les filiales
    public static function getAll(): array {
        $pdo  = Database::connect();
        $stmt = $pdo->query('SELECT * FROM branches ORDER BY id ASC');
        return $stmt->fetchAll();
    }

    // Récupérer une filiale par son ID
    public static function getById(int $id): array|false {
        $pdo  = Database::connect();
        $stmt = $pdo->prepare('SELECT * FROM branches WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
?>