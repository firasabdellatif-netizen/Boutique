<?php require 'views/partials/header.php'; ?>

<div class="page-title">
    <h2>Tableau de bord</h2>
    <p>Bienvenue <strong><?= $_SESSION['user']['name'] ?></strong> (<?= $_SESSION['user']['role'] ?>)</p>
</div>

<?php foreach ($sales as $branchName => $branchSales): ?>
    <div class="branch-section">
        <h3>📍 <?= $branchName ?></h3>

        <?php if (empty($branchSales)): ?>
            <p class="empty">Aucune vente enregistrée pour cette filiale.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Vendeur</th>
                        <th>Total</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    foreach ($branchSales as $sale): 
                        $total += $sale['total'];
                    ?>
                        <tr>
                            <td>#<?= $sale['id'] ?></td>
                            <td><?= htmlspecialchars($sale['vendeur']) ?></td>
                            <td><?= $sale['total'] ?> DH</td>
                            <td><?= $sale['created_at'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2"><strong>TOTAL</strong></td>
                        <td colspan="2"><strong><?= $total ?> DH</strong></td>
                    </tr>
                </tfoot>
            </table>
        <?php endif; ?>
    </div>
<?php endforeach; ?>

<?php require 'views/partials/footer.php'; ?>