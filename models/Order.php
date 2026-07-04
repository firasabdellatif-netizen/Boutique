<?php
// models/Order.php
// Ce modèle gère les commandes en ligne

require_once 'models/Database.php';
require_once 'models/Stock.php';

class Order {

    // Créer une commande complète
    public static function create(
        string $name,
        string $phone,
        string $email,
        string $address,
        string $deliveryType,
        ?int $branchId,
        array $items,
        string $notes = ''
    ): int|false {
        $pdo = Database::connect();

        // Calculer le total
        $total = 0;
        foreach ($items as $item) {
            $total += $item['unit_price'] * $item['quantity'];
        }

        try {
            $pdo->beginTransaction();

            // 1. Créer la commande
            $stmt = $pdo->prepare('
                INSERT INTO orders 
                (customer_name, customer_phone, customer_email, customer_address, delivery_type, branch_id, total, notes) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ');
            $stmt->execute([$name, $phone, $email, $address, $deliveryType, $branchId, $total, $notes]);
            $orderId = $pdo->lastInsertId();

            // 2. Ajouter les articles
            foreach ($items as $item) {
                $stmt = $pdo->prepare('
                    INSERT INTO order_items (order_id, variant_id, quantity, unit_price) 
                    VALUES (?, ?, ?, ?)
                ');
                $stmt->execute([$orderId, $item['variant_id'], $item['quantity'], $item['unit_price']]);
            }

            $pdo->commit();
            return $orderId;

        } catch (PDOException $e) {
            $pdo->rollBack();
            return false;
        }
    }

    // Récupérer toutes les commandes
    public static function getAll(): array {
        $pdo  = Database::connect();
        $stmt = $pdo->query('
            SELECT o.*, b.name as branch_name 
            FROM orders o 
            LEFT JOIN branches b ON o.branch_id = b.id 
            ORDER BY o.created_at DESC
        ');
        return $stmt->fetchAll();
    }

    // Récupérer les commandes par statut
    public static function getByStatus(string $status): array {
        $pdo  = Database::connect();
        $stmt = $pdo->prepare('
            SELECT o.*, b.name as branch_name 
            FROM orders o 
            LEFT JOIN branches b ON o.branch_id = b.id 
            WHERE o.status = ?
            ORDER BY o.created_at DESC
        ');
        $stmt->execute([$status]);
        return $stmt->fetchAll();
    }

    // Récupérer une commande par ID
    public static function getById(int $id): array|false {
        $pdo  = Database::connect();
        $stmt = $pdo->prepare('
            SELECT o.*, b.name as branch_name 
            FROM orders o 
            LEFT JOIN branches b ON o.branch_id = b.id 
            WHERE o.id = ?
        ');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Récupérer les articles d'une commande
    public static function getItems(int $orderId): array {
        $pdo  = Database::connect();
        $stmt = $pdo->prepare('
            SELECT 
                oi.quantity,
                oi.unit_price,
                p.name as product_name,
                p.image,
                v.size,
                v.color,
                v.id as variant_id
            FROM order_items oi
            JOIN variants v ON oi.variant_id = v.id
            JOIN products p ON v.product_id = p.id
            WHERE oi.order_id = ?
        ');
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    // Mettre à jour le statut
    public static function updateStatus(int $id, string $status): bool {
        $pdo  = Database::connect();
        $stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
        return $stmt->execute([$status, $id]);
    }

    // Confirmer une commande (décrémenter le stock)
    public static function confirm(int $orderId): bool {
        $pdo = Database::connect();
        
        $order = self::getById($orderId);
        $items = self::getItems($orderId);
        
        if (!$order || !$items) return false;

        try {
            $pdo->beginTransaction();

            // Décrémenter le stock de la filiale
            foreach ($items as $item) {
                Stock::decrement($item['variant_id'], $order['branch_id'], $item['quantity']);
            }

            // Mettre à jour le statut
            self::updateStatus($orderId, 'confirmee');

            $pdo->commit();
            return true;

        } catch (PDOException $e) {
            $pdo->rollBack();
            return false;
        }
    }

    // Compter les commandes par statut
    public static function countByStatus(): array {
        $pdo  = Database::connect();
        $stmt = $pdo->query('
            SELECT status, COUNT(*) as count 
            FROM orders 
            GROUP BY status
        ');
        return $stmt->fetchAll();
    }
}
?>