<?php
include_once __DIR__ . '/auth.php';
include_once __DIR__ . '/orders.php';

ensureOrderTables($conn);
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$errors = [];
$order = null;
$orderNumber = isset($_GET['order']) && is_string($_GET['order']) ? trim($_GET['order']) : '';
if ($orderNumber !== '') {
    $stmt = mysqli_prepare($conn, 'SELECT * FROM orders WHERE order_number = ?');
    mysqli_stmt_bind_param($stmt, 's', $orderNumber);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $candidate = mysqli_fetch_assoc($result);
    $user = currentUser();
    $isOwner = $candidate && $user && (int) $candidate['user_id'] === (int) $user['id'];
    $isGuestOrder = $candidate && isset($_SESSION['last_order_number']) && hash_equals($_SESSION['last_order_number'], $candidate['order_number']);
    if ($isOwner || $isGuestOrder) {
        $order = $candidate;
    }
}

$receiptItems = [];
$receiptReady = false;
if ($order && $order['payment_status'] === 'paid') {
    $itemStmt = mysqli_prepare($conn, 'SELECT product_name, unit_price, quantity FROM order_items WHERE order_id = ? ORDER BY id ASC');
    if ($itemStmt) {
        mysqli_stmt_bind_param($itemStmt, 'i', $order['id']);
        if (mysqli_stmt_execute($itemStmt)) {
            $itemResult = mysqli_stmt_get_result($itemStmt);
            while ($item = mysqli_fetch_assoc($itemResult)) {
                $receiptItems[] = $item;
            }
            $receiptReady = true;
        } else {
            $errors[] = 'Unable to load the receipt items.';
        }
    } else {
        $errors[] = 'Unable to prepare the receipt.';
    }
}

$subtotal = 0;
$cartCount = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += (float) $item['price'] * (int) $item['quantity'];
    $cartCount += (int) $item['quantity'];
}

if (empty($_SESSION['checkout_token'])) {
    $_SESSION['checkout_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'retry_mpesa') {
    $token = is_string($_POST['checkout_token'] ?? null) ? $_POST['checkout_token'] : '';
    if (!$order || $order['payment_method'] !== 'M-Pesa' || $order['payment_status'] !== 'failed') {
        $errors[] = 'This order is not eligible for an M-Pesa retry.';
    } elseif (!hash_equals($_SESSION['checkout_token'], $token)) {
        $errors[] = 'Your checkout session expired. Please reload the page and try again.';
    } else {
        try {
            $config = mpesaConfiguration();
            $retryOrder = ['id' => (int) $order['id'], 'number' => $order['order_number']];
            $response = startMpesaPayment($config, $retryOrder, $order['phone'], (int) round((float) $order['total']));
            $checkoutId = $response['CheckoutRequestID'];
            $pending = 'pending';
            $stmt = mysqli_prepare($conn, 'UPDATE orders SET mpesa_checkout_request_id = ?, payment_status = ?, order_status = ? WHERE id = ? AND payment_status = \'failed\'');
            $stmt && mysqli_stmt_bind_param($stmt, 'sssi', $checkoutId, $pending, $pending, $order['id']);
            if (!$stmt || !mysqli_stmt_execute($stmt) || mysqli_stmt_affected_rows($stmt) !== 1) {
                throw new RuntimeException($stmt ? mysqli_stmt_error($stmt) : mysqli_error($conn));
            }
            header('Location: checkout.php?order=' . urlencode($order['order_number']));
            exit;
        } catch (Throwable $error) {
            error_log('M-Pesa retry failed for order ' . $order['order_number'] . ': ' . $error->getMessage());
            $errors[] = 'We could not restart your M-Pesa payment. Please try again.';
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(is_string($_POST['name'] ?? null) ? $_POST['name'] : '');
    $email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
    $phoneInput = trim(is_string($_POST['phone'] ?? null) ? $_POST['phone'] : '');
    $phone = preg_replace('/\D+/', '', $phoneInput);
    if (preg_match('/^0[17]\d{8}$/', $phone)) {
        $phone = '254' . substr($phone, 1);
    }
    $address = trim(is_string($_POST['address'] ?? null) ? $_POST['address'] : '');
    $payment = is_string($_POST['payment'] ?? null) ? $_POST['payment'] : '';
    $token = is_string($_POST['checkout_token'] ?? null) ? $_POST['checkout_token'] : '';

    if (!hash_equals($_SESSION['checkout_token'], $token)) {
        $errors[] = 'Your checkout session expired. Please reload the page and try again.';
    }
    if ($name === '' || strlen($name) > 100) $errors[] = 'Enter your name (up to 100 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $errors[] = 'Enter a valid email address.';
    if (!preg_match('/^254[17]\d{8}$/', $phone)) $errors[] = 'Enter a valid Kenyan phone number, such as 0712345678.';
    if ($address === '' || strlen($address) > 4000) $errors[] = 'Enter a delivery address (up to 4,000 characters).';
    if (!in_array($payment, ['M-Pesa', 'Cash on Delivery'], true)) $errors[] = 'Choose a payment method.';
    if (!$cartCount) $errors[] = 'Your cart is empty.';
    if ($payment === 'M-Pesa' && abs($subtotal - round($subtotal)) > 0.001) {
        $errors[] = 'M-Pesa requires a whole-number amount in KSh. Choose Cash on Delivery for this order.';
    }

    $mpesaConfig = null;
    if (!$errors && $payment === 'M-Pesa') {
        try {
            $mpesaConfig = mpesaConfiguration();
        } catch (RuntimeException $error) {
            $errors[] = $error->getMessage();
        }
    }

    if (!$errors) {
        try {
            $user = currentUser();
            $details = ['name' => $name, 'email' => $email, 'phone' => $phone, 'address' => $address, 'payment' => $payment];
            $createdOrder = createOrder($conn, $user ? (int) $user['id'] : null, $details, $_SESSION['cart'], $subtotal);

            if ($payment === 'M-Pesa') {
                try {
                    $response = startMpesaPayment($mpesaConfig, $createdOrder, $phone, (int) round($subtotal));
                    $checkoutId = $response['CheckoutRequestID'];
                    $stmt = mysqli_prepare($conn, 'UPDATE orders SET mpesa_checkout_request_id = ? WHERE id = ?');
                    mysqli_stmt_bind_param($stmt, 'si', $checkoutId, $createdOrder['id']);
                    if (!mysqli_stmt_execute($stmt)) {
                        throw new RuntimeException(mysqli_stmt_error($stmt));
                    }
                } catch (Throwable $error) {
                    $failedStatus = 'failed';
                    $stmt = mysqli_prepare($conn, "UPDATE orders SET payment_status = ? WHERE id = ?");
                    mysqli_stmt_bind_param($stmt, 'si', $failedStatus, $createdOrder['id']);
                    mysqli_stmt_execute($stmt);
                    error_log('M-Pesa payment initiation failed for order ' . $createdOrder['number'] . ': ' . $error->getMessage());
                    $errors[] = 'We could not start your M-Pesa payment. Please check the number and try again.';
                }
            }

            if (!$errors) {
                $_SESSION['last_order_number'] = $createdOrder['number'];
                unset($_SESSION['cart']);
                unset($_SESSION['checkout_token']);
                header('Location: checkout.php?order=' . urlencode($createdOrder['number']));
                exit;
            }
        } catch (Throwable $error) {
            error_log('Order creation failed: ' . $error->getMessage());
            $errors[] = 'We could not save your order. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if ($order && $order['payment_method'] === 'M-Pesa' && $order['payment_status'] === 'pending'): ?><meta http-equiv="refresh" content="10"><?php endif; ?>
    <title>Checkout - SamShop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>SamShop</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart (<span class="cart-count"><?php echo $cartCount; ?></span>)</a>
        <a href="contact.php">Contact Us</a>
        <?php echo authNav(); ?>
    </nav>
</header>

<main class="checkout-page">
    <?php if ($order): ?>
        <section class="success-state order-confirmation">
            <?php if ($errors): ?><div class="error-box" role="alert"><?php foreach ($errors as $error): ?><p><?php echo htmlspecialchars($error); ?></p><?php endforeach; ?></div><?php endif; ?>
            <div class="success-icon"><?php echo $order['payment_status'] === 'paid' || $order['payment_method'] === 'Cash on Delivery' ? '&#10003;' : '&#8230;'; ?></div>
            <p class="eyebrow">Order <?php echo htmlspecialchars($order['order_number']); ?></p>
            <?php if ($order['payment_method'] === 'M-Pesa' && $order['payment_status'] === 'pending'): ?>
                <h2>Approve the M-Pesa prompt</h2>
                <p>Check your phone and enter your M-Pesa PIN to pay KSh <?php echo number_format((float) $order['total'], 2); ?>.</p>
                <p class="order-status">Payment status: <strong>Awaiting payment</strong></p>
            <?php elseif ($order['payment_status'] === 'failed'): ?>
                <h2>Payment was not completed</h2>
                <p>Your order is saved, but payment did not go through. You can try the M-Pesa prompt again.</p>
                <form method="post" action="checkout.php?order=<?php echo urlencode($order['order_number']); ?>" class="retry-payment-form">
                    <input type="hidden" name="checkout_token" value="<?php echo htmlspecialchars($_SESSION['checkout_token']); ?>">
                    <input type="hidden" name="action" value="retry_mpesa">
                    <button type="submit">Retry M-Pesa payment</button>
                </form>
            <?php else: ?>
                <h2>Order received</h2>
                <p>Thank you, <?php echo htmlspecialchars($order['customer_name']); ?>. We’ll process your order and contact you about delivery.</p>
                <p class="order-status">Payment: <strong><?php echo htmlspecialchars($order['payment_method']); ?></strong> · Total: <strong>KSh <?php echo number_format((float) $order['total'], 2); ?></strong></p>
            <?php endif; ?>
            <?php if (!empty($order['mpesa_receipt_number'])): ?><p>M-Pesa receipt: <strong><?php echo htmlspecialchars($order['mpesa_receipt_number']); ?></strong></p><?php endif; ?>
            <?php if ($receiptReady): ?>
                <button class="secondary-button no-print" type="button" data-print>Print receipt</button>
                <section class="print-receipt">
                    <h2>SamShop Payment Receipt</h2>
                    <p><strong>Order number:</strong> <?php echo htmlspecialchars($order['order_number']); ?></p>
                    <p><strong>Date:</strong> <?php echo htmlspecialchars($order['created_at']); ?></p>
                    <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                    <p><strong>Payment:</strong> <?php echo htmlspecialchars($order['payment_method']); ?> · <?php echo htmlspecialchars(ucfirst($order['payment_status'])); ?></p>
                    <?php if (!empty($order['mpesa_receipt_number'])): ?><p><strong>M-Pesa receipt:</strong> <?php echo htmlspecialchars($order['mpesa_receipt_number']); ?></p><?php endif; ?>
                    <table class="receipt-table">
                        <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
                        <tbody>
                        <?php foreach ($receiptItems as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                <td><?php echo (int) $item['quantity']; ?></td>
                                <td>KSh <?php echo number_format((float) $item['unit_price'], 2); ?></td>
                                <td>KSh <?php echo number_format((float) $item['unit_price'] * (int) $item['quantity'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <p class="receipt-total"><strong>Total paid: KSh <?php echo number_format((float) $order['total'], 2); ?></strong></p>
                </section>
            <?php endif; ?>
            <a class="btn" href="products.php">Continue Shopping</a>
        </section>
    <?php elseif (!$_SESSION['cart']): ?>
        <div class="empty-state">
            <h2>Your cart is empty</h2>
            <a class="btn" href="products.php">Shop Products</a>
        </div>
    <?php else: ?>
        <p class="eyebrow">Secure checkout</p>
        <h2>Complete your order</h2>
        <?php if ($errors): ?>
            <div class="error-box" role="alert">
                <?php foreach ($errors as $error): ?><p><?php echo htmlspecialchars($error); ?></p><?php endforeach; ?>
            </div>
        <?php endif; ?>
        <div class="checkout-layout">
            <form method="post" class="checkout-form">
                <input type="hidden" name="checkout_token" value="<?php echo htmlspecialchars($_SESSION['checkout_token']); ?>">
                <h3>Delivery information</h3>
                <label>Full name<input type="text" name="name" autocomplete="name" maxlength="100" value="<?php echo htmlspecialchars($_POST['name'] ?? (currentUser()['name'] ?? '')); ?>" required></label>
                <label>Email address<input type="email" name="email" autocomplete="email" maxlength="150" value="<?php echo htmlspecialchars($_POST['email'] ?? (currentUser()['email'] ?? '')); ?>" required></label>
                <label>Phone number<input type="tel" name="phone" autocomplete="tel" inputmode="tel" placeholder="0712 345 678" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" required></label>
                <label>Delivery address<textarea name="address" autocomplete="street-address" maxlength="4000" required><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea></label>
                <h3>Payment method</h3>
                <label class="radio-option"><input type="radio" name="payment" value="M-Pesa" <?php echo ($_POST['payment'] ?? '') === 'M-Pesa' ? 'checked' : ''; ?> required> M-Pesa · STK Push</label>
                <p class="checkout-note">For direct M-Pesa payment, send to <strong>0742 688 614</strong> and call us to confirm. Online checkout sends an STK prompt to the phone number above.</p>
                <label class="radio-option"><input type="radio" name="payment" value="Cash on Delivery" <?php echo ($_POST['payment'] ?? '') === 'Cash on Delivery' ? 'checked' : ''; ?>> Cash on Delivery</label>
                <button type="submit">Place order</button>
                <p class="checkout-note">M-Pesa payments are securely prompted on your phone. Never share your PIN.</p>
            </form>

            <aside class="order-summary checkout-summary">
                <h3>Your order</h3>
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <div class="summary-item">
                        <span><?php echo htmlspecialchars($item['name']); ?> × <?php echo (int) $item['quantity']; ?></span>
                        <strong>KSh <?php echo number_format((float) $item['price'] * (int) $item['quantity'], 2); ?></strong>
                    </div>
                <?php endforeach; ?>
                <div class="summary-total"><span>Total</span><strong>KSh <?php echo number_format($subtotal, 2); ?></strong></div>
            </aside>
        </div>
    <?php endif; ?>
</main>
<footer><p>&copy; 2026 SamShop. All rights reserved.</p></footer>
</body>
</html>
