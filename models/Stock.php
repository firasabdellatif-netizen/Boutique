<?php
// models/Stock.php
// Ce modèle gère toutes les requêtes SQL sur la table stocks.

require_once 'models/Database.php';

class Stock {

    // Récupérer le stock d'une filiale
    public static function getByBranch(int $branchId): array {
        $pdo  = Database::connect();
        $stmt = $pdo->prepare('
            SELECT 
                s.id,
                s.quantity,
                p.name as product_name,
                p.price,
                v.size,
                v.color,
                v.id as variant_id,
                b.name as branch_name
            FROM stocks s
            JOIN variants v ON s.variant_id = v.id
            JOIN products p ON v.product_id = p.id
            JOIN branches b ON s.branch_id = b.id
            WHERE s.branch_id = ?
            ORDER BY p.name, v.size
        ');
        $stmt->execute([$branchId]);
        return $stmt->fetchAll();
    }

    // Décrémenter le stock (après une vente)
    public static function decrement(int $variantId, int $branchId, int $quantity): bool {
        $pdo  = Database::connect();
        $stmt = $pdo->prepare('
            UPDATE stocks 
            SET quantity = quantity - ? 
            WHERE variant_id = ? AND branch_id = ?
        ');
        return $stmt->execute([$quantity, $variantId, $branchId]);
    }

    // Mettre à jour le stock manuellement
    public static function update(int $variantId, int $branchId, int $quantity): bool {
        $pdo  = Database::connect();
        $stmt = $pdo->prepare('
            UPDATE stocks 
            SET quantity = ? 
            WHERE variant_id = ? AND branch_id = ?
        ');
        return $stmt->execute([$quantity, $variantId, $branchId]);
    }
}
?>