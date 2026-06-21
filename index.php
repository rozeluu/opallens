<?php
session_start();
require_once 'config/db_connect.php';

// Add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $pid = (int)$_POST['product_id'];
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$pid])) {
        $_SESSION['cart'][$pid]++;
    } else {
        $_SESSION['cart'][$pid] = 1;
    }
    header('Location: cart.php');
    exit;
}

$page_title = 'Shop';
$stmt = $pdo->query("SELECT * FROM products ORDER BY id");
$products = $stmt->fetchAll();

include 'includes/header.php';
?>

<!-- ===== HERO SECTION ===== -->
<section class="hero">
    <div class="hero-content">
        <p class="hero-tag">✨ Premium Colored Contact Lenses</p>
        <h1 class="hero-title">See the World Through <span>Opal Lens</span></h1>
        <p class="hero-subtitle">Elevate your natural beauty with our stunning collection — all-day comfort, breathtaking color.</p>
        <a href="#shop" class="hero-btn">Shop Collection ↓</a>
    </div>
</section>

<!-- ===== FEATURES STRIP ===== -->
<section class="features">
    <div class="feature-item">
        <span class="feature-icon">🚚</span>
        <h3>Free Shipping</h3>
        <p>On orders over 1500 NTD</p>
    </div>
    <div class="feature-item">
        <span class="feature-icon">💧</span>
        <h3>All-Day Comfort</h3>
        <p>Breathable & moisturizing</p>
    </div>
    <div class="feature-item">
        <span class="feature-icon">✨</span>
        <h3>Natural Look</h3>
        <p>Subtle, beautiful colors</p>
    </div>
    <div class="feature-item">
        <span class="feature-icon">🔒</span>
        <h3>Safe & Certified</h3>
        <p>FDA-approved quality</p>
    </div>
</section>

<!-- ===== PRODUCT SECTION ===== -->
<h1 class="page-title" id="shop">Colored Contact Lenses</h1>
<p class="page-subtitle">Discover your perfect look — 499 NTD each</p>

<div class="product-grid">
    <?php foreach ($products as $p): ?>
        <div class="product-card">
            <img src="/ecommerce/assets/images/<?php echo htmlspecialchars($p['image']); ?>"
                 alt="<?php echo htmlspecialchars($p['name']); ?>"
                 class="product-image"
                 onerror="this.style.background='#ede4d8';this.src='';">
            <div class="product-info">
                <h3 class="product-name"><?php echo htmlspecialchars($p['name']); ?></h3>
                <p class="product-desc"><?php echo htmlspecialchars($p['description']); ?></p>
                <p class="product-price"><?php echo number_format($p['price']); ?> NTD</p>
                <p class="product-stock">
                    <?php echo $p['stock'] > 0 ? $p['stock'] . ' in stock' : 'Out of stock'; ?>
                </p>
                <?php if ($p['stock'] > 0): ?>
                    <form method="post">
                        <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                        <button type="submit" name="add_to_cart" class="btn btn-block">Add to Cart</button>
                    </form>
                <?php else: ?>
                    <button class="btn btn-block" disabled>Sold Out</button>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>




