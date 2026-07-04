<?php
// models/Sale.php
// Ce modèle gère toutes les requêtes SQL sur la table sales.

require_once 'models/Database.php';
require_once 'models/Stock.php';

class Sale {

    // Créer une vente complète (transaction)
    public static function create(int $branchId, int $userId, array $items): int|false {
        $pdo = Database::connect();

        // Calculer le total
        $total = 0;
        foreach ($items as $item) {
            $total += $item['unit_price'] * $item['quantity'];
        }

        try {
            $pdo->beginTransaction();

            // Créer la vente
            $stmt = $pdo->prepare('
                INSERT INTO sales (branch_id, user_id, total) 
                VALUES (?, ?, ?)
            ');
            $stmt->execute([$branchId, $userId, $total]);
            $saleId = $pdo->lastInsertId();

            // Ajouter les articles
            foreach ($items as $item) {
                $stmt = $pdo->prepare('
                    INSERT INTO sale_items (sale_id, variant_id, quantity, unit_price) 
                    VALUES (?, ?, ?, ?)
                ');
                $stmt->execute([$saleId, $item['variant_id'], $item['quantity'], $item['unit_price']]);

                // Décrémenter le stock
                Stock::decrement($item['variant_id'], $branchId, $item['quantity']);
            }

            $pdo->commit();
            return $saleId;
        } catch (PDOException $e) {
            $pdo->rollBack();
            return false;
        }
    }

    // Historique des ventes d'une filiale
    public static function getByBranch(int $branchId): array {
        $pdo  = Database::connect();
        $stmt = $pdo->prepare('
            SELECT s.*, u.name as vendeur 
            FROM sales s 
            JOIN users u ON s.user_id = u.id 
            WHERE s.branch_id = ? 
            ORDER BY s.created_at DESC
        ');
        $stmt->execute([$branchId]);
        return $stmt->fetchAll();
    }
}
?>