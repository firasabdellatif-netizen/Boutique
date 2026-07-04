<?php require 'views/partials/header.php'; ?>

<div class="page-title">
    <h2>📦 Gestion des produits</h2>
    <p>Ajouter, modifier ou supprimer des produits</p>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <p class="success"><?= $_SESSION['success'] ?></p>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <p class="error"><?= $_SESSION['error'] ?></p>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div style="text-align: right; padding: 20px;">
    <a href="index.php?page=produit_create" class="btn-primary" style="display: inline-block; width: auto; padding: 12px 25px; text-decoration: none;">
        ➕ Ajouter un produit
    </a>
</div>

<table>
    <thead>
        <tr>
            <th style="width: 80px;">Image</th>
            <th>ID</th>
            <th>Nom</th>
            <th>Prix</th>
            <th>Catégorie</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($products)): ?>
            <tr>
                <td colspan="6" class="empty">Aucun produit</td>
            </tr>
        <?php else: ?>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td style="width: 80px;">
                        <?php if (!empty($p['image'])): ?>
                            <img src="assets/uploads/products/<?= $p['image'] ?>" 
                                 alt="<?= htmlspecialchars($p['name']) ?>"
                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px; display: block;">
                        <?php else: ?>
                            <div style="width: 60px; height: 60px; background: #ecf0f1; display: flex; align-items: center; justify-content: center; border-radius: 6px;">📷</div>
                        <?php endif; ?>
                    </td>
                    <td>#<?= $p['id'] ?></td>
                    <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                    <td><strong style="color: #e74c3c;"><?= $p['price'] ?> DH</strong></td>
                    <td>
                        <span class="category"><?= htmlspecialchars($p['category_name'] ?? 'Non classé') ?></span>
                    </td>
                    <td>
                        <a href="index.php?page=produit_edit&id=<?= $p['id'] ?>" class="btn-small">
                            ✏️ Modifier
                        </a>
                        <a href="index.php?page=produit_delete&id=<?= $p['id'] ?>" 
                           class="btn-small" 
                           style="background: #e74c3c;"
                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                            🗑️ Supprimer
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require 'views/partials/footer.php'; ?>