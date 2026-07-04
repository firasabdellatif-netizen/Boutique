<?php require 'views/partials/header.php'; ?>

<div class="page-title">
    <h2>🛒 Mon Panier</h2>
</div>

<div class="cart-container">
    <div id="cartItems">
        <p class="empty">Chargement...</p>
    </div>

    <div id="cartSummary" style="display: none;">
        <hr>
        <p class="total">Total : <span id="cartTotal">0</span> DH</p>
        
        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <a href="index.php?page=catalogue" class="btn-cancel">← Continuer mes achats</a>
            <a href="index.php?page=checkout" class="btn-primary" style="text-decoration: none;">
                ✅ Passer la commande
            </a>
        </div>
    </div>
</div>

<script>
function displayCart() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const container = document.getElementById('cartItems');
    const summary = document.getElementById('cartSummary');
    
    if (cart.length === 0) {
        container.innerHTML = `
            <div style="text-align: center; padding: 40px;">
                <p style="font-size: 3rem;">🛒</p>
                <p class="empty">Votre panier est vide</p>
                <a href="index.php?page=catalogue" class="btn-primary" style="display: inline-block; margin-top: 20px; text-decoration: none; width: auto; padding: 12px 25px;">
                    Voir le catalogue
                </a>
            </div>
        `;
        summary.style.display = 'none';
        return;
    }
    
    let total = 0;
    container.innerHTML = cart.map((item, index) => {
        const subtotal = item.price * item.quantity;
        total += subtotal;
        return `
            <div class="cart-row">
                <div class="cart-image">
                    ${item.image ? 
                        `<img src="assets/uploads/products/${item.image}" alt="${item.name}">` :
                        `<div class="no-img">📷</div>`
                    }
                </div>
                <div class="cart-info">
                    <h4>${item.name}</h4>
                    <p><strong>Taille :</strong> ${item.size} • <strong>Couleur :</strong> ${item.color}</p>
                    <p>${item.price} DH × ${item.quantity} = <strong>${subtotal} DH</strong></p>
                </div>
                <div class="cart-actions">
                    <button onclick="updateQty(${index}, ${item.quantity - 1})">-</button>
                    <span>${item.quantity}</span>
                    <button onclick="updateQty(${index}, ${item.quantity + 1})">+</button>
                    <button onclick="removeItem(${index})" class="btn-remove">✖</button>
                </div>
            </div>
        `;
    }).join('');
    
    document.getElementById('cartTotal').textContent = total;
    summary.style.display = 'block';
}

function updateQty(index, newQty) {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    if (newQty <= 0) {
        cart.splice(index, 1);
    } else {
        cart[index].quantity = newQty;
    }
    localStorage.setItem('cart', JSON.stringify(cart));
    displayCart();
}

function removeItem(index) {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    displayCart();
}

displayCart();
</script>

<?php require 'views/partials/footer.php'; ?>