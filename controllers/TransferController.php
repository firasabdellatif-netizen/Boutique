<?php
// controllers/TransferController.php
// Gère les transferts entre filiales

require_once 'models/Transfer.php';
require_once 'models/Branch.php';
require_once 'models/Stock.php';

class TransferController {

    public function index() {
        // Vérifier connexion
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $user = $_SESSION['user'];

        // Traiter le transfert
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['items'])) {
            $fromBranch = (int)$_POST['from_branch_id'];
            $toBranch   = (int)$_POST['to_branch_id'];
            $items      = json_decode($_POST['items'], true);

            // Vérifier que les filiales sont différentes
            if ($fromBranch === $toBranch) {
                $_SESSION['error'] = 'La filiale source et destination doivent être différentes !';
                header('Location: index.php?page=transfert');
                exit;
            }

            // Créer le transfert
            $transferId = Transfer::create($fromBranch, $toBranch, $user['id'], $items);

            if ($transferId) {
                $_SESSION['success'] = 'Transfert #' . $transferId . ' effectué avec succès !';
            } else {
                $_SESSION['error'] = 'Erreur lors du transfert';
            }
            header('Location: index.php?page=transfert');
            exit;
        }

        // Récupérer les données
        $branches  = Branch::getAll();
        $transfers = Transfer::getAll();

        // Récupérer le stock de la filiale source (par défaut : filiale 1 ou celle du vendeur)
        $fromBranchId = $_GET['from_branch_id'] ?? ($user['role'] === 'admin' ? 1 : $user['branch_id']);
        $stock        = Stock::getByBranch($fromBranchId);
        $currentBranch = Branch::getById($fromBranchId);

        require 'views/transfert.php';
    }

    // Voir les détails d'un transfert
    public function details() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $transferId = $_GET['id'] ?? 0;
        $items      = Transfer::getItems((int)$transferId);

        require 'views/transfert_details.php';
    }
}
?>