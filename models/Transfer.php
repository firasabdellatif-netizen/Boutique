<?php
// models/Transfer.php
// Ce modèle gère les transferts entre filiales.

require_once 'models/Database.php';
require_once 'models/Stock.php';

class Transfer {

    // Créer un transfert (transaction complète)
    public static function create(int $fromBranch, int $toBranch, int $userId, array $items): int|false {
        $pdo = Database::connect();

        // Vérifier que les filiales sont différentes
        if ($fromBranch === $toBranch) {
            return false;
        }

        try {
            $pdo->beginTransaction();

            // 1. Créer le transfert
            $stmt = $pdo->prepare('
                INSERT INTO transfers (from_branch_id, to_branch_id, user_id) 
                VALUES (?, ?, ?)
            ');
            $stmt->execute([$fromBranch, $toBranch, $userId]);
            $transferId = $pdo->lastInsertId();

            // 2. Pour chaque article
            foreach ($items as $item) {
                // Ajouter au transfert
                $stmt = $pdo->prepare('
                    INSERT INTO transfer_items (transfer_id, variant_id, quantity) 
                    VALUES (?, ?, ?)
                ');
                $stmt->execute([$transferId, $item['variant_id'], $item['quantity']]);

                // Décrémenter la filiale source
                $stmt = $pdo->prepare('
                    UPDATE stocks 
                    SET quantity = quantity - ? 
                    WHERE variant_id = ? AND branch_id = ?
                ');
                $stmt->execute([$item['quantity'], $item['variant_id'], $fromBranch]);

                // Incrémenter la filiale destination
                $stmt = $pdo->prepare('
                    UPDATE stocks 
                    SET quantity = quantity + ? 
                    WHERE variant_id = ? AND branch_id = ?
                ');
                $stmt->execute([$item['quantity'], $item['variant_id'], $toBranch]);
            }

            $pdo->commit();
            return $transferId;
        } catch (PDOException $e) {
            $pdo->rollBack();
            return false;
        }
    }

    // Récupérer tous les transferts (historique)
    public static function getAll(): array {
        $pdo  = Database::connect();
        $stmt = $pdo->query('
            SELECT 
                t.id,
                t.created_at,
                bf.name as from_branch_name,
                bt.name as to_branch_name,
                u.name  as user_name
            FROM transfers t
            JOIN branches bf ON t.from_branch_id = bf.id
            JOIN branches bt ON t.to_branch_id = bt.id
            JOIN users    u  ON t.user_id = u.id
            ORDER BY t.created_at DESC
        ');
        return $stmt->fetchAll();
    }

    // Récupérer les articles d'un transfert
    public static function getItems(int $transferId): array {
        $pdo  = Database::connect();
        $stmt = $pdo->prepare('
            SELECT 
                ti.quantity,
                p.name as product_name,
                v.size,
                v.color
            FROM transfer_items ti
            JOIN variants v ON ti.variant_id = v.id
            JOIN products p ON v.product_id = p.id
            WHERE ti.transfer_id = ?
        ');
        $stmt->execute([$transferId]);
        return $stmt->fetchAll();
    }
}
?>