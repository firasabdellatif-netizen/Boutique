<?php
// controllers/HomeController.php
// Gère la page d'accueil

require_once 'models/Product.php';

class HomeController {

    public function index() {
        // Récupérer les produits pour afficher sur la page d'accueil
        $products = Product::getAll();
        
        // Charger la vue
        require 'views/home.php';
    }
}
?>