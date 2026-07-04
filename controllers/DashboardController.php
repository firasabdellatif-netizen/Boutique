<?php
// controllers/DashboardController.php
// Gère le tableau de bord

require_once 'models/Sale.php';
require_once 'models/Branch.php';

class DashboardController {

    public function index() {
        // Vérifier connexion
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $user = $_SESSION['user'];

        // Récupérer les ventes selon le rôle
        if ($user['role'] === 'admin') {
            $branches = Branch::getAll();
            $sales    = [];
            foreach ($branches as $b) {
                $sales[$b['name']] = Sale::getByBranch($b['id']);
            }
        } else {
            $branches = [Branch::getById($user['branch_id'])];
            $sales    = [$branches[0]['name'] => Sale::getByBranch($user['branch_id'])];
        }

        require 'views/dashboard.php';
    }
}
?>