<?php
// controllers/OrderController.php
// Gère les commandes en ligne (côté client et admin)

require_once 'models/Order.php';
require_once 'models/Product.php';
require_once 'models/Branch.php';

class OrderController {

    // === CÔTÉ CLIENT ===

    // Afficher le panier
    public function cart() {
        require 'views/cart.php';
    }

    // Formulaire de commande (checkout)
    public function checkout() {
        // Traitement de la commande
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name         = $_POST['name']         ?? '';
            $phone        = $_POST['phone']        ?? '';
            $email        = $_POST['email']        ?? '';
            $address      = $_POST['address']      ?? '';
            $deliveryType = $_POST['delivery_type'] ?? 'retrait';
            $branchId     = $_POST['branch_id']    ?? null;
            $notes        = $_POST['notes']        ?? '';
            $items        = json_decode($_POST['items'] ?? '[]', true);

            // Validation
            if (empty($name) || empty($phone) || empty($items)) {
                $_SESSION['error'] = 'Nom, téléphone et articles sont obligatoires';
                header('Location: index.php?page=checkout');
                exit;
            }

            // Créer la commande
            $orderId = Order::create(
                $name, 
                $phone, 
                $email, 
                $address, 
                $deliveryType, 
                $branchId ? (int)$branchId : null,
                $items,
                $notes
            );

            if ($orderId) {
                $_SESSION['success'] = 'Commande #' . $orderId . ' enregistrée avec succès ! Nous vous contacterons bientôt.';
                $_SESSION['last_order_id'] = $orderId;
                header('Location: index.php?page=order_success');
                exit;
            } else {
                $_SESSION['error'] = 'Erreur lors de la commande';
            }
        }

        $branches = Branch::getAll();
        require 'views/checkout.php';
    }

    // Page de succès après commande
    public function success() {
        $orderId = $_SESSION['last_order_id'] ?? 0;
        $order   = Order::getById((int)$orderId);
        $items   = Order::getItems((int)$orderId);
        require 'views/order_success.php';
    }

    // === CÔTÉ ADMIN ===

    // Liste des commandes
    public function index() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        // Filtre par statut
        $status = $_GET['status'] ?? 'all';
        
        if ($status === 'all') {
            $orders = Order::getAll();
        } else {
            $orders = Order::getByStatus($status);
        }

        $counts = Order::countByStatus();
        require 'views/orders_admin.php';
    }

    // Détails d'une commande
    public function details() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $id    = $_GET['id'] ?? 0;
        $order = Order::getById((int)$id);
        $items = Order::getItems((int)$id);

        if (!$order) {
            $_SESSION['error'] = 'Commande introuvable';
            header('Location: index.php?page=orders');
            exit;
        }

        require 'views/order_details.php';
    }

    // Confirmer une commande (décrémente le stock)
    public function confirm() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $id = $_GET['id'] ?? 0;

        if (Order::confirm((int)$id)) {
            $_SESSION['success'] = 'Commande #' . $id . ' confirmée ! Le stock a été mis à jour.';
        } else {
            $_SESSION['error'] = 'Erreur lors de la confirmation';
        }

        header('Location: index.php?page=order_details&id=' . $id);
        exit;
    }

    // Changer le statut
    public function updateStatus() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $id     = $_POST['id']     ?? 0;
        $status = $_POST['status'] ?? '';

        if (Order::updateStatus((int)$id, $status)) {
            $_SESSION['success'] = 'Statut mis à jour';
        }

        header('Location: index.php?page=order_details&id=' . $id);
        exit;
    }
}
?>