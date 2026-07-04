<?php require 'views/partials/header.php'; ?>

<div class="page-title">
    <h2>Gestion du stock</h2>
</div>

<?php if ($_SESSION['user']['role'] === 'admin'): ?>
    <form method="GET" class="filter-form">
        <input type="hidden" name="page" value="stock">
        <label>Choisir une filiale :</label>
        <select name="branch_id" onchange="this.form.submit()">
            <?php foreach ($branches as $b): ?>
                <option value="<?= $b['id'] ?>" <?= $b['id'] == $currentBranch['id'] ? 'selected' : '' ?>>
                    <?= $b['name'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>
<?php endif; ?>

<h3>📦 Stock : <?= $currentBranch['name'] ?></h3>

<table>
    <thead>
        <tr>
            <th>Produit</th>
            <th>Taille</th>
            <th>Couleur</th>
            <th>Prix</th>
            <th>Quantité</th>
            <th>Statut</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($stock as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['product_name']) ?></td>
                <td><?= $s['size'] ?></td>
                <td><?= $s['color'] ?></td>
                <td><?= $s['price'] ?> DH</td>
                <td>
                    <form method="POST" style="display: flex; gap: 5px; align-items: center;">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="variant_id" value="<?= $s['variant_id'] ?>">
                        <input type="hidden" name="branch_id" value="<?= $currentBranch['id'] ?>">
                        <input type="number" name="quantity" value="<?= $s['quantity'] ?>" style="width: 70px;">
                        <button type="submit" class="btn-small">✔</button>
                    </form>
                </td>
                <td>
                    <?php if ($s['quantity'] == 0): ?>
                        <span class="badge badge-danger">Rupture</span>
                    <?php elseif ($s['quantity'] < 5): ?>
                        <span class="badge badge-warning">Stock bas</span>
                    <?php else: ?>
                        <span class="badge badge-success">Disponible</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require 'views/partials/footer.php'; ?>