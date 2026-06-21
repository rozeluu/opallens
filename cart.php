<?php
session_start();
require_once 'config/db_connect.php';

$page_title = 'Cart';

// Update quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    foreach ($_POST['qty'] as $pid => $qty) {
        $pid = (int)$pid;
        $qty = (int)$qty;
        if ($qty > 0) {
            $_SESSION['cart'][$pid] = $qty;
        } else {
            unset($_SESSION['cart'][$pid]);
        }
    }
}

// Remove item
if (isset($_GET['remove'])) {
    $pid = (int)$_GET['remove'];
    unset($_SESSION['cart'][$pid]);
    header('Location: cart.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$items = [];
$total = 0;

if (!empty($cart)) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
    $products = $stmt->fetchAll();
    foreach ($products as $p) {
        $qty = $cart[$p['id']];
        $subtotal = $p['price'] * $qty;
        $total += $subtotal;
        $items[] = ['product' => $p, 'qty' => $qty, 'subtotal' => $subtotal];
    }
}

include 'includes/header.php';
?>

<h1 class="page-title">Your Cart</h1>

<?php if (empty($items)): ?>
    <div class="empty-state">
        <p>Your cart is empty.</p>
        <a href="index.php" class="btn" style="margin-top:16px;">Continue Shopping</a>
    </div>
<?php else: ?>
    <form method="post">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $it): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($it['product']['name']); ?></td>
                        <td><?php echo number_format($it['product']['price']); ?> NTD</td>
                        <td>
                            <input type="number" name="qty[<?php echo $it['product']['id']; ?>]"
                                   value="<?php echo $it['qty']; ?>" min="0"
                                   max="<?php echo $it['product']['stock']; ?>">
                        </td>
                        <td><?php echo number_format($it['subtotal']); ?> NTD</td>
                        <td><a href="cart.php?remove=<?php echo $it['product']['id']; ?>" style="color:#a33;">Remove</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="cart-total">Total: <?php echo number_format($total); ?> NTD</div>

        <div class="cart-actions">
            <button type="submit" name="update" class="btn btn-outline">Update Cart</button>
            <a href="checkout.php" class="btn">Proceed to Checkout</a>
        </div>
    </form>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
