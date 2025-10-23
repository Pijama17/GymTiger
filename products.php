<?php
// Show errors for debugging (remove on production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/init.php';

$pageTitle = 'Products | Gym Tiger';
require_once 'includes/header.php';
// Database connection using PDO
require_once 'includes/db_connect.php';  

// Make sure $pdo is used instead of $conn
// If your db_connect.php currently defines $conn, replace it with this:

/*
try {
    $pdo = new PDO("mysql:host=localhost;dbname=gymtiger;charset=utf8mb4", "db_user", "db_pass");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
*/

// Filter by category (optional)
$category = $_GET['category'] ?? '';

// Base query
$sql = "SELECT * FROM products";
$params = [];

// Add filter if category is provided
if (!empty($category)) {
    $sql .= " WHERE category = ?";
    $params[] = ucfirst($category);
}

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
} catch (PDOException $e) {
    echo "<p class='error'>Database error: " . htmlspecialchars($e->getMessage()) . "</p>";
    exit;
}
?>

<section class="section">
    <div class="container">
        <h1 class="section-title">Our Products</h1>

        <div class="products-grid">
<?php while ($product = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
<div class="product-card" data-id="<?= htmlspecialchars($product['id']) ?>">
<div class="product-img">
<img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
</div>
<div class="product-info">
<div class="product-category"><?= htmlspecialchars($product['category']) ?></div>
<h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
<div class="product-price">$<?= number_format($product['price'], 2) ?></div>

<div class="product-actions">
<form class="add-to-cart-form" method="post" action="add-to-cart.php">
<input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
<input type="hidden" name="product_name" value="<?= htmlspecialchars($product['name']) ?>">
<input type="hidden" name="price" value="<?= htmlspecialchars($product['price']) ?>">
<input type="hidden" name="image" value="<?= htmlspecialchars($product['image_url']) ?>">
<button type="submit" class="add-to-cart">
<i class="fas fa-shopping-cart"></i> Add to Cart
</button>
</form>
<button class="wishlist-btn">
<i class="fas fa-heart"></i>
</button>
</div>
</div>
</div>
<?php endwhile; ?>
</div>
</div>
</section>

<script>
// Simple AJAX for Add to Cart
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.add-to-cart-form').forEach(form => {
        form.addEventListener('submit', e => {
e.preventDefault();
const data = new FormData(form)
fetch('add-to-cart.php', { method: 'POST', body: data })
.then(res => res.json())
.then(result => {
if (result.success) {
const cartCount = document.querySelector('.cart-count');
if (cartCount) {
cartCount.textContent = result.cart_count;
cartCount.style.display = 'flex';
}
const btn = form.querySelector('.add-to-cart');
const original = btn.innerHTML;
btn.innerHTML = '<i class="fas fa-check"></i> Added!';
setTimeout(() => btn.innerHTML = original, 2000);
}
})
.catch(err => console.error('Add to cart error:', err));
});
});
});
</script>

<?php require_once 'includes/footer.php'; ?>
