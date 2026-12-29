<?php
include 'auth.php';
include_once __DIR__ . '/orders.php';
requireRole(['customer', 'admin', 'seller']);
ensureOrderTables($conn);
$user = currentUser();
$stmt = mysqli_prepare($conn, 'SELECT order_number, total, payment_method, order_status, payment_status, created_at FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT 10');
mysqli_stmt_bind_param($stmt, 'i', $user['id']);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - SamShop</title><link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>SamShop</h1>
    <nav><a href="index.php">Store</a><a href="products.php">Products</a><a href="cart.php">Cart</a><a href="contact.php">Contact Us</a><?php echo authNav(); ?></nav>
</header>
<main class="dashboard-page">
    <div class="dashboard-heading"><div><p class="eyebrow">My Account</p><h2>Welcome, <?php echo htmlspecialchars($user['name']); ?></h2></div></div>
    <div class="stats-grid">
        <article><span>Account Role</span><strong><?php echo roleName($user['role']); ?></strong></article>
        <article><span>Cart Items</span><strong><?php echo array_sum(array_column($_SESSION['cart'] ?? [], 'quantity')); ?></strong></article>
    </div>
    <section class="dashboard-section">
        <h3>Recent orders</h3>
        <?php if (mysqli_num_rows($orders) === 0): ?>
            <p>You haven’t placed an order yet. <a href="products.php">Browse the store</a>.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Order</th><th>Date</th><th>Total</th><th>Payment</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                            <td><?php echo htmlspecialchars($order['created_at']); ?></td>
                            <td>KSh <?php echo number_format((float) $order['total'], 2); ?></td>
                            <td><?php echo htmlspecialchars($order['payment_method']); ?> · <?php echo htmlspecialchars(ucfirst($order['payment_status'])); ?></td>
                            <td><?php echo htmlspecialchars(ucfirst($order['order_status'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
    <section class="dashboard-section">
        <h3>Customer Actions</h3>
        <div class="dashboard-actions">
            <a class="btn" href="products.php">Browse Products</a>
            <a class="btn" href="cart.php">View Cart</a>
            <a class="btn" href="checkout.php">Checkout</a>
        </div>
    </section>
</main>
<footer><p>&copy; 2026 SamShop. All rights reserved.</p></footer>
</body>
</html>
