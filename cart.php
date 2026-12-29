<?php
include 'auth.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$fallbackProducts = [
    'phone' => ['id' => 'phone', 'name' => 'Samsung Phone', 'description' => 'Quality smartphone with excellent features.', 'price' => 25000, 'image' => 'phone.jpg'],
    'laptop' => ['id' => 'laptop', 'name' => 'HP Laptop', 'description' => 'Powerful laptop for work and study.', 'price' => 45000, 'image' => 'laptop.jpg'],
    'headphones' => ['id' => 'headphones', 'name' => 'Wireless Headphones', 'description' => 'Enjoy clear sound and comfortable listening.', 'price' => 3500, 'image' => 'headphones.jpg'],
    'smarttv' => ['id' => 'smarttv', 'name' => 'Smart TV', 'description' => 'A vibrant smart television for movies, shows and streaming.', 'price' => 38000, 'image' => 'SmartTv.jpg']
];

function findCartProduct($conn, $id, $fallbackProducts) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $product = mysqli_fetch_assoc($result);
        if ($product) {
            return $product;
        }
    }
    return $fallbackProducts[$id] ?? null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = isset($_POST['id']) ? trim($_POST['id']) : '';

    if ($action === 'add') {
        $quantity = max(1, min(99, (int) ($_POST['quantity'] ?? 1)));
        $product = findCartProduct($conn, $id, $fallbackProducts);
        if ($product) {
            $key = (string) $product['id'];
            if (isset($_SESSION['cart'][$key])) {
                $_SESSION['cart'][$key]['quantity'] = min(99, $_SESSION['cart'][$key]['quantity'] + $quantity);
            } else {
                $_SESSION['cart'][$key] = [
                    'id' => $key,
                    'name' => $product['name'],
                    'price' => (float) $product['price'],
                    'image' => $product['image'],
                    'quantity' => $quantity
                ];
            }
        }
        header('Location: cart.php');
        exit;
    }

    if ($action === 'update') {
        foreach (($_POST['quantity'] ?? []) as $key => $quantity) {
            $quantity = (int) $quantity;
            if ($quantity <= 0) {
                unset($_SESSION['cart'][$key]);
            } elseif (isset($_SESSION['cart'][$key])) {
                $_SESSION['cart'][$key]['quantity'] = min(99, $quantity);
            }
        }
        header('Location: cart.php');
        exit;
    }

    if ($action === 'remove') {
        unset($_SESSION['cart'][$id]);
        header('Location: cart.php');
        exit;
    }
}

$subtotal = 0;
$cartCount = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
    $cartCount += $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - SamShop</title>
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

<main class="cart-page">
    <h2>Shopping Cart</h2>
    <?php if (!$_SESSION['cart']): ?>
        <div class="empty-state">
            <h3>Your cart is empty</h3>
            <p>Browse our products and add something you like.</p>
            <a class="btn" href="products.php">Continue Shopping</a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <form method="post" class="cart-items">
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <article class="cart-item">
                        <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <div class="cart-item-info">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p>KSh <?php echo number_format($item['price'], 2); ?></p>
                        </div>
                        <label>
                            Qty
                            <input type="number" name="quantity[<?php echo htmlspecialchars($item['id']); ?>]" value="<?php echo $item['quantity']; ?>" min="1" max="99">
                        </label>
                        <strong>KSh <?php echo number_format($item['price'] * $item['quantity'], 2); ?></strong>
                        <button class="remove-button" type="submit" name="id" value="<?php echo htmlspecialchars($item['id']); ?>" onclick="this.form.elements.action.value='remove';">Remove</button>
                    </article>
                <?php endforeach; ?>
                <input type="hidden" name="action" value="update">
                <button class="secondary-button" type="submit" name="action" value="update">Update Cart</button>
            </form>

            <aside class="order-summary">
                <h3>Order Summary</h3>
                <div><span>Subtotal</span><strong>KSh <?php echo number_format($subtotal, 2); ?></strong></div>
                <div class="summary-total"><span>Total</span><strong>KSh <?php echo number_format($subtotal, 2); ?></strong></div>
                <a class="btn checkout-button" href="checkout.php">Proceed to Checkout</a>
            </aside>
        </div>
    <?php endif; ?>
</main>

<footer>
    <p>&copy; 2026 SamShop. All rights reserved.</p>
</footer>
</body>
</html>
