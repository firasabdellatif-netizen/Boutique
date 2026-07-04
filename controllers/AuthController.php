<?php
// controllers/AuthController.php
// Gère la connexion et la déconnexion

require_once 'models/User.php';

class AuthController {

    // Connexion
    public function login() {
        $error = '';

        // Si le formulaire est soumis
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = $_POST['email']    ?? '';
            $password = $_POST['password'] ?? '';

            // Vérifier les identifiants
            $user = User::login($email, $password);

            if ($user) {
                // Stocker les infos en session
                $_SESSION['user'] = [
                    'id'        => $user['id'],
                    'name'      => $user['name'],
                    'role'      => $user['role'],
                    'branch_id' => $user['branch_id']
                ];
                // Rediriger vers le dashboard
                header('Location: index.php?page=dashboard');
                exit;
            } else {
                $error = 'Email ou mot de passe incorrect';
            }
        }

        require 'views/login.php';
    }

    // Déconnexion
    public function logout() {
        session_destroy();
        header('Location: index.php?page=home');
        exit;
    }
}
?>