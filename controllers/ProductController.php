<?php
// controllers/ProductController.php
// Gère l'affichage et la gestion des produits (CRUD Admin)

require_once 'models/Product.php';
require_once 'controllers/UploadHelper.php';

class ProductController {

    // === CÔTÉ CLIENT ===

    public function catalogue() {
        $products = Product::getAll();
        require 'views/catalogue.php';
    }

    // === CÔTÉ ADMIN (CRUD) ===

    // READ - Liste des produits
    public function index() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: index.php?page=login');
            exit;
        }

        $products = Product::getAll();
        require 'views/produits.php';
    }

    // CREATE - Formulaire d'ajout COMPLET avec IMAGE
    public function create() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: index.php?page=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name        = $_POST['name']        ?? '';
            $description = $_POST['description'] ?? '';
            $price       = $_POST['price']       ?? 0;
            $categoryId  = $_POST['category_id'] ?? 0;
            $size        = $_POST['size']        ?? '';
            $color       = $_POST['color']       ?? '';
            $stocks      = $_POST['stocks']      ?? [];

            if (empty($name) || $price <= 0 || empty($size) || empty($color)) {
                $_SESSION['error'] = 'Tous les champs obligatoires doivent être remplis';
                header('Location: index.php?page=produit_create');
                exit;
            }

            // Upload de l'image
            $imageName = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $imageName = UploadHelper::uploadImage($_FILES['image']);
                if (empty($imageName) && isset($_SESSION['error'])) {
                    header('Location: index.php?page=produit_create');
                    exit;
                }
            }

            // Créer le produit complet
            $success = Product::createComplete(
                $name, 
                $description, 
                (float)$price, 
                (int)$categoryId,
                $size,
                $color,
                $stocks,
                $imageName
            );

            if ($success) {
                $_SESSION['success'] = 'Produit ajouté avec succès !';
                header('Location: index.php?page=produits');
                exit;
            } else {
                $_SESSION['error'] = 'Erreur lors de l\'ajout';
            }
        }

        $categories = Product::getCategories();
        $branches   = Product::getBranches();
        $product    = null;
        require 'views/produit_form.php';
    }

    // UPDATE - Modifier un produit (avec nouvelle image possible)
    public function edit() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: index.php?page=login');
            exit;
        }

        $id = $_GET['id'] ?? 0;
        $product = Product::getById((int)$id);

        if (!$product) {
            $_SESSION['error'] = 'Produit introuvable';
            header('Location: index.php?page=produits');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name        = $_POST['name']        ?? '';
            $description = $_POST['description'] ?? '';
            $price       = $_POST['price']       ?? 0;
            $categoryId  = $_POST['category_id'] ?? 0;

            if (empty($name) || $price <= 0) {
                $_SESSION['error'] = 'Nom et prix sont obligatoires';
                header('Location: index.php?page=produit_edit&id=' . $id);
                exit;
            }

            // Upload de la nouvelle image (si fournie)
            $imageName = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $imageName = UploadHelper::uploadImage($_FILES['image']);
                
                // Supprimer l'ancienne image si upload OK
                if (!empty($imageName) && !empty($product['image'])) {
                    UploadHelper::deleteImage($product['image']);
                }
            }

            if (Product::update((int)$id, $name, $description, (float)$price, (int)$categoryId, $imageName)) {
                $_SESSION['success'] = 'Produit modifié avec succès !';
                header('Location: index.php?page=produits');
                exit;
            } else {
                $_SESSION['error'] = 'Erreur lors de la modification';
            }
        }

        $categories = Product::getCategories();
        $branches   = Product::getBranches();
        require 'views/produit_form.php';
    }

    // DELETE - Supprimer un produit
    public function delete() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: index.php?page=login');
            exit;
        }

        $id = $_GET['id'] ?? 0;
        $product = Product::getById((int)$id);

        // Supprimer l'image associée
        if ($product && !empty($product['image'])) {
            UploadHelper::deleteImage($product['image']);
        }

        if (Product::delete((int)$id)) {
            $_SESSION['success'] = 'Produit supprimé avec succès !';
        } else {
            $_SESSION['error'] = 'Erreur lors de la suppression';
        }

        header('Location: index.php?page=produits');
        exit;
    }
        // Détails d'un produit (côté client) avec sélection de variante
    public function show() {
        $id = $_GET['id'] ?? 0;
        $product = Product::getById((int)$id);

        if (!$product) {
            $_SESSION['error'] = 'Produit introuvable';
            header('Location: index.php?page=catalogue');
            exit;
        }

        // Récupérer les variantes avec stock
        $variants = Product::getVariantsWithStock((int)$id);
        $sizes    = Product::getSizes((int)$id);
        $colors   = Product::getColors((int)$id);

        // Récupérer la catégorie
        $categories = Product::getCategories();
        $categoryName = '';
        foreach ($categories as $cat) {
            if ($cat['id'] == $product['category_id']) {
                $categoryName = $cat['name'];
                break;
            }
        }
        $product['category_name'] = $categoryName;

        require 'views/product_detail.php';
    }
}
?>