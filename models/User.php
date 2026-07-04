<?php
// models/User.php
// Ce modèle gère toutes les requêtes SQL sur la table users.

require_once 'models/Database.php';

class User {

    // Chercher un utilisateur par email
    public static function findByEmail(string $email): array|false {
        $pdo  = Database::connect();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    // Vérifier les identifiants (login)
    public static function login(string $email, string $password): array|false {
        $user = self::findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
?>