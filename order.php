<?php
session_start();
require_once 'config/db_connect.php';

$page_title = 'My Orders';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$success = isset($_GET['success']);

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$itemStmt = $pdo->prepare("
    SELECT oi.*, p.name
    FROM order_items oi
    JOIN products p ON p.id = oi.product_id
    WHERE oi.order_id = ?
");

include 'includes/header.php';
?>

<h1 class="page-title">My Orders</h1>

<?php if ($success): ?>
    <div class="alert alert-success">🎉 Your order was placed successfully!</div>
<?php endif; ?>

<?php if (empty($orders)): ?>
    <div class="empty-state">
        <p>You have no orders yet.</p>
        <a href="index.php" class="btn" style="margin-top:16px;">Start Shopping</a>
    </div>
<?php else: ?>
    <?php foreach ($orders as $o): ?>
        <div style="background:#fff;border-radius:10px;padding:20px;margin-bottom:24px;box-shadow:0 2px 10px rgba(0,0,0,0.05);">
            <h3 style="color:var(--brown);">Order #<?php echo $o['id']; ?></h3>
            <p style="color:var(--tan);font-size:0.85rem;margin-bottom:14px;">
                <?php echo $o['created_at']; ?>
            </p>
            <table class="cart-table">
                <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead>
                <tbody>
                    <?php
                    $itemStmt->execute([$o['id']]);
                    foreach ($itemStmt->fetchAll() as $it):
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($it['name']); ?></td>
                            <td><?php echo $it['quantity']; ?></td>
                            <td><?php echo number_format($it['price']); ?> NTD</td>
                            <td><?php echo number_format($it['price'] * $it['quantity']); ?> NTD</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="cart-total">Total: <?php echo number_format($o['total']); ?> NTD</div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
