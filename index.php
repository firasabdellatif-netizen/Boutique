<?php
// index.php
// Point d'entrée principal de l'application
session_start();

// Récupérer la page demandée
$page = $_GET['page'] ?? 'home';

// Router - dirige vers le bon controller
switch ($page) {
    case 'home':
        require_once 'controllers/HomeController.php';
        (new HomeController())->index();
        break;

    case 'catalogue':
        require_once 'controllers/ProductController.php';
        (new ProductController())->catalogue();
        break;

    case 'login':
        require_once 'controllers/AuthController.php';
        (new AuthController())->login();
        break;

    case 'logout':
        require_once 'controllers/AuthController.php';
        (new AuthController())->logout();
        break;

    case 'dashboard':
        require_once 'controllers/DashboardController.php';
        (new DashboardController())->index();
        break;

    case 'stock':
        require_once 'controllers/StockController.php';
        (new StockController())->index();
        break;

    case 'vente':
        require_once 'controllers/SaleController.php';
        (new SaleController())->index();
        break;
    case 'transfert':
        require_once 'controllers/TransferController.php';
        (new TransferController())->index();
        break;

    case 'transfert_details':
        require_once 'controllers/TransferController.php';
        (new TransferController())->details();
        break;
            case 'produits':
        require_once 'controllers/ProductController.php';
        (new ProductController())->index();
        break;

    case 'produit_create':
        require_once 'controllers/ProductController.php';
        (new ProductController())->create();
        break;

    case 'produit_edit':
        require_once 'controllers/ProductController.php';
        (new ProductController())->edit();
        break;

    case 'produit_delete':
        require_once 'controllers/ProductController.php';
        (new ProductController())->delete();
        break;
            // === COMMANDES EN LIGNE ===
    case 'cart':
        require_once 'controllers/OrderController.php';
        (new OrderController())->cart();
        break;

    case 'checkout':
        require_once 'controllers/OrderController.php';
        (new OrderController())->checkout();
        break;

    case 'order_success':
        require_once 'controllers/OrderController.php';
        (new OrderController())->success();
        break;

    case 'orders':
        require_once 'controllers/OrderController.php';
        (new OrderController())->index();
        break;

    case 'order_details':
        require_once 'controllers/OrderController.php';
        (new OrderController())->details();
        break;

    case 'order_confirm':
        require_once 'controllers/OrderController.php';
        (new OrderController())->confirm();
        break;

    case 'order_update_status':
        require_once 'controllers/OrderController.php';
        (new OrderController())->updateStatus();
        break;
            case 'product':
        require_once 'controllers/ProductController.php';
        (new ProductController())->show();
        break;
    default:
        require_once 'controllers/HomeController.php';
        (new HomeController())->index();
        break;
        
}
?>