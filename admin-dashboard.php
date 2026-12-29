<?php
include 'auth.php';
include_once __DIR__ . '/orders.php';
requireRole('admin');
ensureOrderTables($conn);

$message = '';
$orderError = '';
if (empty($_SESSION['admin_order_token'])) {
    $_SESSION['admin_order_token'] = bin2hex(random_bytes(32));
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'change_role') {
    $userId = (int) ($_POST['user_id'] ?? 0);
    $role = $_POST['role'] ?? 'customer';
    if (in_array($role, ['customer', 'seller', 'admin'], true) && $userId !== currentUser()['id']) {
        $stmt = mysqli_prepare($conn, 'UPDATE users SET role = ? WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'si', $role, $userId);
        mysqli_stmt_execute($stmt);
        $message = 'User role updated.';
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_order') {
    $orderNumber = strtoupper(trim(is_string($_POST['order_number'] ?? null) ? $_POST['order_number'] : ''));
    $newStatus = is_string($_POST['order_status'] ?? null) ? $_POST['order_status'] : '';
    $validStatuses = ['pending', 'processing', 'shipped', 'delivered'];
    $submittedToken = is_string($_POST['admin_order_token'] ?? null) ? $_POST['admin_order_token'] : '';
    if (!hash_equals($_SESSION['admin_order_token'], $submittedToken)) {
        $orderError = 'Your session expired. Reload the page and try again.';
    } elseif (!preg_match('/^[A-F0-9]{12}$/', $orderNumber) || !in_array($newStatus, $validStatuses, true)) {
        $orderError = 'Choose a valid order and status.';
    } else {
        $stmt = mysqli_prepare($conn, 'SELECT payment_method, payment_status, order_status FROM orders WHERE order_number = ?');
        mysqli_stmt_bind_param($stmt, 's', $orderNumber);
        mysqli_stmt_execute($stmt);
        $orderToUpdate = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        $statusOrder = ['pending' => 0, 'processing' => 1, 'shipped' => 2, 'delivered' => 3];
        if (!$orderToUpdate || !isset($statusOrder[$orderToUpdate['order_status']]) || $statusOrder[$newStatus] < $statusOrder[$orderToUpdate['order_status']]) {
            $orderError = 'Order status cannot be moved backwards.';
        } elseif ($orderToUpdate['payment_method'] === 'M-Pesa' && $newStatus !== 'pending' && $orderToUpdate['payment_status'] !== 'paid') {
            $orderError = 'M-Pesa orders can only be processed after payment is confirmed.';
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE orders SET order_status = ?, payment_status = CASE WHEN payment_method = 'Cash on Delivery' AND ? = 'delivered' THEN 'paid' ELSE payment_status END WHERE order_number = ?");
            mysqli_stmt_bind_param($stmt, 'sss', $newStatus, $newStatus, $orderNumber);
            if (mysqli_stmt_execute($stmt)) {
                $message = 'Order status updated.';
            } else {
                $orderError = 'Unable to update the order. Please try again.';
            }
        }
    }
}

$userCount = mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM users'))[0];
$productCount = mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM products'))[0];
$messageCount = mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM contact_messages'))[0];
$orderCount = mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM orders'))[0];
$users = mysqli_query($conn, 'SELECT id, name, email, role, created_at FROM users ORDER BY id ASC');
$messages = mysqli_query($conn, 'SELECT id, name, email, subject, created_at FROM contact_messages ORDER BY id DESC LIMIT 10');
$orders = mysqli_query($conn, 'SELECT order_number, customer_name, total, payment_method, order_status, payment_status, created_at FROM orders ORDER BY id DESC LIMIT 10');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrator Dashboard - SamShop</title><link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>SamShop</h1>
    <nav><a href="index.php">Store</a><a href="add-product.php">Manage Products</a><a href="contact.php">Contact Us</a><?php echo authNav(); ?></nav>
</header>
<main class="dashboard-page">
    <div class="dashboard-heading"><div><p class="eyebrow">Administration</p><h2>Administrator Dashboard</h2></div></div>
    <?php if ($message): ?><div class="success-box"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
    <div class="stats-grid">
        <article><span>Users</span><strong><?php echo $userCount; ?></strong></article>
        <article><span>Products</span><strong><?php echo $productCount; ?></strong><a href="add-product.php">Manage products</a></article>
        <article><span>Orders</span><strong><?php echo $orderCount; ?></strong></article>
        <article><span>Messages</span><strong><?php echo $messageCount; ?></strong></article>
    </div>
    <?php if ($orderError): ?><div class="error-box" role="alert"><?php echo htmlspecialchars($orderError); ?></div><?php endif; ?>
    <section class="dashboard-section">
        <h3>Recent orders</h3>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Payment</th><th>Order status</th><th>Payment status</th></tr></thead>
                <tbody>
                <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                        <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                        <td>KSh <?php echo number_format((float) $order['total'], 2); ?></td>
                        <td><?php echo htmlspecialchars($order['payment_method']); ?></td>
                        <td>
                            <form method="post" class="status-form">
                                <input type="hidden" name="action" value="update_order">
                                <input type="hidden" name="admin_order_token" value="<?php echo htmlspecialchars($_SESSION['admin_order_token']); ?>">
                                <input type="hidden" name="order_number" value="<?php echo htmlspecialchars($order['order_number']); ?>">
                                <select name="order_status" aria-label="Update status for order <?php echo htmlspecialchars($order['order_number']); ?>">
                                    <?php foreach (['pending', 'processing', 'shipped', 'delivered'] as $status): ?>
                                        <option value="<?php echo $status; ?>" <?php echo $order['order_status'] === $status ? 'selected' : ''; ?>><?php echo ucfirst($status); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit">Save</button>
                            </form>
                        </td>
                        <td><?php echo htmlspecialchars(ucfirst($order['payment_status'])); ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>
    <section class="dashboard-section">
        <h3>User Roles and Permissions</h3>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Action</th></tr></thead>
                <tbody>
                <?php while ($user = mysqli_fetch_assoc($users)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo roleName($user['role']); ?></td>
                        <td>
                            <?php if ((int) $user['id'] === currentUser()['id']): ?>Current account
                            <?php else: ?>
                                <form method="post" class="role-form">
                                    <input type="hidden" name="action" value="change_role">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <select name="role">
                                        <option value="customer" <?php echo $user['role'] === 'customer' ? 'selected' : ''; ?>>Customer</option>
                                        <option value="seller" <?php echo $user['role'] === 'seller' ? 'selected' : ''; ?>>Seller</option>
                                        <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Administrator</option>
                                    </select>
                                    <button type="submit">Save</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>
    <section class="dashboard-section">
        <h3>Recent Contact Messages</h3>
        <div class="table-wrap">
            <table><thead><tr><th>Name</th><th>Email</th><th>Subject</th></tr></thead><tbody>
            <?php while ($message = mysqli_fetch_assoc($messages)): ?>
                <tr><td><?php echo htmlspecialchars($message['name']); ?></td><td><?php echo htmlspecialchars($message['email']); ?></td><td><?php echo htmlspecialchars($message['subject']); ?></td></tr>
            <?php endwhile; ?>
            </tbody></table>
        </div>
    </section>
</main>
<footer><p>&copy; 2026 SamShop. All rights reserved.</p></footer>
</body>
</html>
