<?php
// models/Product.php
// Ce modèle gère toutes les requêtes SQL sur la table products.

require_once 'models/Database.php';

class Product {

    // Récupérer tous les produits actifs
    public static function getAll(): array {
        $pdo  = Database::connect();
        $stmt = $pdo->query('
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.active = 1 
            ORDER BY p.id ASC
        ');
        return $stmt->fetchAll();
    }

    // Récupérer un produit par son ID
    public static function getById(int $id): array|false {
        $pdo  = Database::connect();
        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Récupérer toutes les catégories
    public static function getCategories(): array {
        $pdo  = Database::connect();
        $stmt = $pdo->query('SELECT * FROM categories ORDER BY name ASC');
        return $stmt->fetchAll();
    }

    // Récupérer toutes les filiales
    public static function getBranches(): array {
        $pdo  = Database::connect();
        $stmt = $pdo->query('SELECT * FROM branches ORDER BY id ASC');
        return $stmt->fetchAll();
    }

    // Ajouter un produit COMPLET (produit + variante + stock + IMAGE)
    public static function createComplete(
        string $name, 
        string $description, 
        float $price, 
        int $categoryId,
        string $size,
        string $color,
        array $stocks,
        string $image = ''
    ): bool {
        $pdo = Database::connect();

        try {
            $pdo->beginTransaction();

            // 1. Créer le produit avec image
            $stmt = $pdo->prepare('
                INSERT INTO products (name, description, price, category_id, image) 
                VALUES (?, ?, ?, ?, ?)
            ');
            $stmt->execute([$name, $description, $price, $categoryId, $image]);
            $productId = $pdo->lastInsertId();

            // 2. Créer la variante
            $stmt = $pdo->prepare('
                INSERT INTO variants (product_id, size, color) 
                VALUES (?, ?, ?)
            ');
            $stmt->execute([$productId, $size, $color]);
            $variantId = $pdo->lastInsertId();

            // 3. Créer le stock dans chaque filiale
            foreach ($stocks as $branchId => $quantity) {
                $stmt = $pdo->prepare('
                    INSERT INTO stocks (variant_id, branch_id, quantity) 
                    VALUES (?, ?, ?)
                ');
                $stmt->execute([$variantId, (int)$branchId, (int)$quantity]);
            }

            $pdo->commit();
            return true;

        } catch (PDOException $e) {
            $pdo->rollBack();
            return false;
        }
    }

    // Modifier un produit (avec ou sans nouvelle image)
    public static function update(int $id, string $name, string $description, float $price, int $categoryId, string $image = ''): bool {
        $pdo = Database::connect();
        
        // Si une nouvelle image est fournie, on la met à jour
        if (!empty($image)) {
            $stmt = $pdo->prepare('
                UPDATE products 
                SET name = ?, description = ?, price = ?, category_id = ?, image = ? 
                WHERE id = ?
            ');
            return $stmt->execute([$name, $description, $price, $categoryId, $image, $id]);
        } else {
            // Sinon, on garde l'ancienne image
            $stmt = $pdo->prepare('
                UPDATE products 
                SET name = ?, description = ?, price = ?, category_id = ? 
                WHERE id = ?
            ');
            return $stmt->execute([$name, $description, $price, $categoryId, $id]);
        }
    }
    // Récupérer toutes les variantes d'un produit avec le stock par filiale
    public static function getVariantsWithStock(int $productId): array {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('
            SELECT 
                v.id as variant_id,
                v.size,
                v.color,
                v.product_id
            FROM variants v
            WHERE v.product_id = ?
            ORDER BY v.size, v.color
        ');
        $stmt->execute([$productId]);
        $variants = $stmt->fetchAll();

        // Pour chaque variante, récupérer le stock par filiale
        foreach ($variants as &$variant) {
            $stmt = $pdo->prepare('
                SELECT 
                    b.id as branch_id,
                    b.name as branch_name,
                    s.quantity
                FROM stocks s
                JOIN branches b ON s.branch_id = b.id
                WHERE s.variant_id = ?
                ORDER BY b.id
            ');
            $stmt->execute([$variant['variant_id']]);
            $variant['stocks'] = $stmt->fetchAll();
            
            // Stock total
            $variant['total_stock'] = array_sum(array_column($variant['stocks'], 'quantity'));
        }

        return $variants;
    }

    // Récupérer toutes les tailles disponibles pour un produit
    public static function getSizes(int $productId): array {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('
            SELECT DISTINCT size 
            FROM variants 
            WHERE product_id = ? 
            ORDER BY size
        ');
        $stmt->execute([$productId]);
        return array_column($stmt->fetchAll(), 'size');
    }

    // Récupérer toutes les couleurs disponibles pour un produit
    public static function getColors(int $productId): array {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('
            SELECT DISTINCT color 
            FROM variants 
            WHERE product_id = ? 
            ORDER BY color
        ');
        $stmt->execute([$productId]);
        return array_column($stmt->fetchAll(), 'color');
    }
    // Supprimer un produit (soft delete)
    public static function delete(int $id): bool {
        $pdo  = Database::connect();
        $stmt = $pdo->prepare('UPDATE products SET active = 0 WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
?>