<?php
// controllers/SaleController.php
// Gère la caisse (vente en magasin)

require_once 'models/Sale.php';
require_once 'models/Stock.php';
require_once 'models/Branch.php';

class SaleController {

    public function index() {
        // Vérifier connexion
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $user = $_SESSION['user'];

        // Si admin → il peut choisir la filiale
        // Si vendeur → sa filiale est fixée
        if ($user['role'] === 'admin') {
            $branchId = $_GET['branch_id'] ?? $_POST['branch_id'] ?? 1;
        } else {
            $branchId = $user['branch_id'];
        }

        // Traiter la vente
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['items'])) {
            $items  = json_decode($_POST['items'], true);
            $saleId = Sale::create($branchId, $user['id'], $items);

            if ($saleId) {
                $_SESSION['success'] = 'Vente enregistrée avec succès (ID: ' . $saleId . ')';
            } else {
                $_SESSION['error'] = 'Erreur lors de l\'enregistrement';
            }
            header('Location: index.php?page=vente' . ($user['role'] === 'admin' ? '&branch_id=' . $branchId : ''));
            exit;
        }

        // Récupérer le stock disponible dans la filiale
        $stock         = Stock::getByBranch($branchId);
        $branches      = Branch::getAll();
        $currentBranch = Branch::getById($branchId);
        
        require 'views/vente.php';
    }
}
?>