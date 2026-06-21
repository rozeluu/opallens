<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cart_count = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_count += $qty;
    }
}

$page_title = isset($page_title) ? $page_title . ' | Opal Lens' : 'Opal Lens';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link rel="stylesheet" href="/ecommerce/assets/style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="/ecommerce/index.php" class="logo">Opal Lens</a>
            <nav class="main-nav">
                <a href="/ecommerce/index.php">Shop</a>
                <a href="/ecommerce/cart.php" class="cart-link">
                    Cart
                    <?php if ($cart_count > 0): ?>
                        <span class="cart-badge"><?php echo $cart_count; ?></span>
                    <?php endif; ?>
                </a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="/ecommerce/order.php">Orders</a>
                    <a href="/ecommerce/logout.php">Logout</a>
                <?php else: ?>
                    <a href="/ecommerce/login.php">Login</a>
                    <a href="/ecommerce/register.php">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="site-main">
