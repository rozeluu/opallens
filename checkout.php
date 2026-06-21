<?php
session_start();
require_once 'config/db_connect.php';

$page_title = 'Checkout';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header('Location: cart.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    try {
        $pdo->beginTransaction();

        $ids = implode(',', array_map('intval', array_keys($cart)));
        $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids) FOR UPDATE");
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $total = 0;
        foreach ($products as $p) {
            $qty = $cart[$p['id']];
            if ($qty > $p['stock']) {
                throw new Exception("Not enough stock for {$p['name']}.");
            }
            $total += $p['price'] * $qty;
        }

        // Create order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $total]);
        $order_id = $pdo->lastInsertId();

        // Order items + reduce stock
        $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stockStmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
        foreach ($products as $p) {
            $qty = $cart[$p['id']];
            $itemStmt->execute([$order_id, $p['id'], $qty, $p['price']]);
            $stockStmt->execute([$qty, $p['id']]);
        }

        $pdo->commit();
        unset($_SESSION['cart']);
        header('Location: order.php?success=1');
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}

// Build summary
$ids = implode(',', array_map('intval', array_keys($cart)));
$stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
$products = $stmt->fetchAll();
$total = 0;
foreach ($products as $p) {
    $total += $p['price'] * $cart[$p['id']];
}

include 'includes/header.php';
?>

<h1 class="page-title">Checkout</h1>

<?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<table class="cart-table">
    <thead><tr><th>Product</th><th>Qty</th><th>Subtotal</th></tr></thead>
    <tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?php echo htmlspecialchars($p['name']); ?></td>
                <td><?php echo $cart[$p['id']]; ?></td>
                <td><?php echo number_format($p['price'] * $cart[$p['id']]); ?> NTD</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="cart-total">Total: <?php echo number_format($total); ?> NTD</div>

<form method="post">
    <button type="submit" name="place_order" class="btn btn-block">Place Order</button>
</form>

<?php include 'includes/footer.php'; ?>

