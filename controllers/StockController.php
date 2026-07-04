<?php
// controllers/StockController.php
// Gère la consultation et la modification du stock

require_once 'models/Stock.php';
require_once 'models/Branch.php';

class StockController {

    public function index() {
        // Vérifier que l'utilisateur est connecté
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $user = $_SESSION['user'];

        // Si admin, il peut choisir la filiale ; sinon, il voit la sienne
        if ($user['role'] === 'admin') {
            $branchId = $_GET['branch_id'] ?? 1;
        } else {
            $branchId = $user['branch_id'];
        }

        // Traiter la modification du stock
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
            Stock::update(
                (int)$_POST['variant_id'],
                (int)$_POST['branch_id'],
                (int)$_POST['quantity']
            );
            header('Location: index.php?page=stock');
            exit;
        }

        // Récupérer les données
        $stock         = Stock::getByBranch($branchId);
        $branches      = Branch::getAll();
        $currentBranch = Branch::getById($branchId);

        require 'views/stock.php';
    }
}
?>