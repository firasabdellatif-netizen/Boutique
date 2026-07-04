<?php require 'views/partials/header.php'; ?>

<div class="page-title">
    <h2>
        <?= isset($product) && $product ? '✏️ Modifier le produit' : '➕ Ajouter un produit' ?>
    </h2>
    <?php if (!isset($product) || !$product): ?>
        <p>Le produit sera créé avec sa variante et son stock initial dans chaque filiale</p>
    <?php endif; ?>
</div>

<?php if (isset($_SESSION['error'])): ?>
    <p class="error"><?= $_SESSION['error'] ?></p>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="form-container">
    <!-- IMPORTANT : enctype="multipart/form-data" pour uploader des fichiers -->
    <form method="POST" 
          action="index.php?page=<?= isset($product) && $product ? 'produit_edit&id=' . $product['id'] : 'produit_create' ?>"
          enctype="multipart/form-data">
        
        <!-- === INFORMATIONS DU PRODUIT === -->
        <h3 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px;">
            📦 Informations du produit
        </h3>

        <label>Nom du produit *</label>
        <input type="text" 
               name="name" 
               value="<?= isset($product) && $product ? htmlspecialchars($product['name']) : '' ?>" 
               placeholder="Ex: T-shirt Basique"
               required>

        <label>Description</label>
        <textarea name="description" 
                  rows="3" 
                  placeholder="Description du produit..."><?= isset($product) && $product ? htmlspecialchars($product['description']) : '' ?></textarea>

        <label>Prix (DH) *</label>
        <input type="number" 
               name="price" 
               step="0.01"
               min="0"
               value="<?= isset($product) && $product ? $product['price'] : '' ?>" 
               placeholder="Ex: 150"
               required>

        <label>Catégorie *</label>
        <select name="category_id" required>
            <option value="">-- Choisir une catégorie --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" 
                    <?= (isset($product) && $product && $product['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <!-- === UPLOAD IMAGE === -->
        <label>🖼️ Image du produit</label>
        
        <?php if (isset($product) && $product && !empty($product['image'])): ?>
            <div class="current-image">
                <p>Image actuelle :</p>
                <img src="assets/uploads/products/<?= $product['image'] ?>" 
                     alt="Image actuelle" 
                     style="max-width: 200px; border-radius: 8px; margin-bottom: 10px;">
            </div>
        <?php endif; ?>
        
        <input type="file" 
               name="image" 
               accept="image/*"
               onchange="previewImage(event)">
        
        <p style="color: #7f8c8d; font-size: 0.9rem; margin-top: 5px;">
            Formats acceptés : JPG, PNG, GIF, WEBP (max 5 MB)
            <?php if (isset($product) && $product && !empty($product['image'])): ?>
                <br>Laissez vide pour garder l'image actuelle
            <?php endif; ?>
        </p>

        <!-- Aperçu de l'image -->
        <div id="imagePreview" style="margin-top: 10px;"></div>

        <!-- === VARIANTE + STOCK (uniquement en mode CREATE) === -->
        <?php if (!isset($product) || !$product): ?>

            <h3 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; margin-top: 30px;">
                🎨 Variante
            </h3>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div>
                    <label>📏 Taille *</label>
                    <input type="text" 
                           name="size" 
                           placeholder="Ex: M, L, 40, 42..."
                           required>
                </div>
                <div>
                    <label>🎨 Couleur *</label>
                    <input type="text" 
                           name="color" 
                           placeholder="Ex: Blanc, Rouge, Bleu..."
                           required>
                </div>
            </div>

            <h3 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; margin-top: 30px;">
                📍 Stock initial par filiale
            </h3>

            <p style="color: #7f8c8d; margin-bottom: 15px;">
                Indiquez la quantité disponible dans chaque filiale
            </p>

            <?php foreach ($branches as $branch): ?>
                <label>📍 <?= htmlspecialchars($branch['name']) ?></label>
                <input type="number" 
                       name="stocks[<?= $branch['id'] ?>]" 
                       value="0"
                       min="0"
                       required>
            <?php endforeach; ?>

        <?php else: ?>
            <p style="background: #fff3cd; padding: 15px; border-radius: 6px; color: #856404; margin-top: 20px;">
                ℹ️ Pour modifier les variantes et le stock, utilisez la page <strong>Stock</strong>.
            </p>
        <?php endif; ?>

        <div class="form-buttons">
            <button type="submit" class="btn-primary">
                <?= isset($product) && $product ? '💾 Enregistrer' : '➕ Ajouter le produit' ?>
            </button>
            <a href="index.php?page=produits" class="btn-cancel">Annuler</a>
        </div>
    </form>
</div>

<script>
// Aperçu de l'image avant l'upload
function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('imagePreview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `
                <p style="color: #27ae60; margin-bottom: 5px;">✅ Aperçu de la nouvelle image :</p>
                <img src="${e.target.result}" 
                     style="max-width: 200px; border-radius: 8px; border: 2px solid #27ae60;">
            `;
        };
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = '';
    }
}
</script>

<?php require 'views/partials/footer.php'; ?>