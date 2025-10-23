<?php

// -----------------------------
// Hier worden alle producten getoond die de gebruiker in de winkelwagen heeft gezet.
// We rekenen hier ook het totaal, de btw en de verzendkosten uit.

$pageTitle = 'Your Shopping Cart | Gym Tiger';
$customCSS = 'styles/cart.css';

// Header met navigatie en opmaak inladen
require_once __DIR__.'/includes/header.php';

// Zorg dat de sessie actief is (anders kunnen we $_SESSION niet gebruiken)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Haal de winkelwagen en het aantal producten op uit de sessie
$cart = $_SESSION['cart'] ?? [];
$cartCount = $_SESSION['cart_count'] ?? 0;

// Beginwaarden voor het totaal
$subtotal = 0;

// Bereken het subtotaal (prijs * aantal)
foreach ($cart as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

// Bereken verzendkosten en btw
$shipping = ($subtotal > 50) ? 0 : 5.99; // Gratis verzending boven 50 dollar
$tax = $subtotal * 0.08; // 8% btw
$total = $subtotal + $shipping + $tax; // Totaalbedrag
?>

<main class="cart-container"> 
<div class="container">
<h1 class="cart-title">Your Shopping Cart</h1>

<?php if ($cartCount > 0): ?>
<!-- Als er producten in de winkelwagen zitten -->            <div class="cart-grid">

<!-- Linkerzijde met alle producten -->
<section class="cart-items">
<div class="cart-header">
<h2>Products</h2>
<span>Price</span>
</div>
                 
<div id="cart-items-container">
<?php foreach ($cart as $item): ?>
<!-- Één productblok -->
<div class="cart-item" data-id="<?= htmlspecialchars($item['id']) ?>">
<div class="item-info">
<!-- Productafbeelding -->
<img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="item-image">

<div class="item-details">
<h3><?= htmlspecialchars($item['name']) ?></h3>
<!-- Optionele extra info -->
<p>
<?php if (!empty($item['size'])): ?>Size: <?= htmlspecialchars($item['size']) ?><?php endif; ?>
<?php if (!empty($item['color'])): ?> | Color: <?= htmlspecialchars($item['color']) ?><?php endif; ?>
</p>
<!-- Knoppen om hoeveelheid aan te passen -->
<div class="item-quantity">
<button class="quantity-btn decrease">-</button>
<span class="quantity"><?= (int)$item['quantity'] ?></span>
<button class="quantity-btn increase">+</button>
</div>
<!-- Product verwijderen -->
<button class="remove-item">Remove</button>
</div>
</div>
<!-- Prijs per item (aantal * prijs) -->
<div class="item-price">$<?= number_format($item['price'] * $item['quantity'], 2) ?></div>
</div>
<?php endforeach; ?>
</div>
</section>

<!-- Rechterzijde: overzicht met totaal -->
<section class="order-summary">
<h2>Order Summary</h2>
<div class="summary-details">
<div class="summary-row">
<span>Subtotal</span>
<span id="cart-subtotal">$<?= number_format($subtotal, 2) ?></span>
</div>

<div class="summary-row">
<span>Shipping</span>
<span id="cart-shipping"><?= $shipping == 0 ? 'FREE' : '$' . number_format($shipping, 2) ?></span>
</div>

<div class="summary-row">
<span id="cart-tax">$<?= number_format($tax, 2) ?></span>
</div>

<div class="summary-divider"></div>
<div class="summary-row total">
<span>Total</span>
<span id="cart-total">$<?= number_format($total, 2) ?></span>
</div>
</div>

<!-- Knop naar checkout -->
<button class="checkout-btn">Proceed to Checkout</button>
<!-- Terug naar productenpagina -->
<div class="continue-shopping">
<a href="products.php"><i class="fas fa-arrow-left"></i> Continue Shopping</a>
</div>
</section>
</div> 

<?php else: ?>
<!-- Als de winkelwagen leeg is -->
<div class="empty-cart"> 
<i class="fas fa-shopping-cart"></i>
<h2>Your cart is empty</h2>
<p>Looks like you haven't added anything to your cart yet</p>
<a href="products.php" class="shop-btn">Shop Now</a>
</div>
<?php endif; ?>
</div>

</main>

<script>
// -----------------------------
// JavaScript deel voor winkelwagen
// -----------------------------
// Dit stuk code zorgt ervoor dat je via AJAX (zonder de pagina te vernieuwen)
// de hoeveelheid producten kunt aanpassen of iets kunt verwijderen.
document.addEventListener('DOMContentLoaded', function() {
const container = document.querySelector('#cart-items-container');
if (!container) return; // niks doen als winkelwagen leeg is

// Event listener voor klikken op de knoppen
container.addEventListener('click', function(e) {
const itemEl = e.target.closest('.cart-item');
if (!itemEl) return;
const productId = itemEl.dataset.id;
let action = '';

// Kijken welke knop is ingedrukt
if (e.target.classList.contains('decrease')) action = 'decrease';
if (e.target.classList.contains('increase')) action = 'increase';
if (e.target.classList.contains('remove-item')) action = 'remove';

// Alleen doorgaan als er een actie is
if (action != '') {
updateCartItem(productId, action);
}
});
// Functie om het winkelmandje te updaten via fetch
function updateCartItem(productId, action) {
fetch('update-cart.php', {
method: 'POST',
headers: {'Content-Type': 'application/json'},
body: JSON.stringify({ product_id: productId, action: action })
})
.then(res => res.json())
.then(data => {
if (data.success) {
// Als het item verwijderd is, haal het uit de HTML
if (action == 'remove') {
                    document.querySelector(`.cart-item[data-id="${productId}"]`).remove();
} else {
// Anders: update hoeveelheid en prijs
const item = document.querySelector(`.cart-item[data-id="${productId}"]`);
item.querySelector('.quantity').textContent = data.new_quantity;
item.querySelector('.item-price').textContent = '$' + data.item_total.toFixed(2);
}
// Werk de samenvatting bij (subtotal, tax, total)
document.querySelector('#cart-subtotal').textContent = '$' + data.subtotal.toFixed(2);
document.querySelector('#cart-tax').textContent = '$' + data.tax.toFixed(2);
document.querySelector('#cart-total').textContent = '$' + data.total.toFixed(2);
document.querySelector('#cart-shipping').textContent = data.shipping == 0 ? 'FREE' : '$' + data.shipping.toFixed(2);
// Update het aantal producten rechtsboven in het winkelmandje icoon
document.querySelectorAll('.cart-count').forEach(el => {
el.textContent = data.cart_count;
el.style.display = data.cart_count > 0 ? 'flex' : 'none';
});
// Als alles verwijderd is → leeg winkelmandje tonen
if (data.cart_count === 0) {
document.querySelector('.cart-grid').innerHTML = `
<div class="empty-cart">
<i class="fas fa-shopping-cart"></i>
<h2>Your cart is empty</h2>
<p>Looks like you haven't added anything to your cart yet</p>
<a href="products.php" class="shop-btn">Shop Now</a>
</div>
`;
}
}
})
.catch(err => console.log('fout bij cart update', err)); // foutmelding als fetch niet lukt
}
});
</script>

<?php
// Footer inladen (onderkant van de website)
require_once __DIR__.'/includes/footer.php';
?>
