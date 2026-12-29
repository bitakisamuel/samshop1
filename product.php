<?php
include 'auth.php';

$fallbackProducts = [
    'phone' => ['id' => 'phone', 'name' => 'Samsung Phone', 'description' => 'Quality smartphone with excellent features.', 'price' => 25000, 'image' => 'phone.jpg'],
    'laptop' => ['id' => 'laptop', 'name' => 'HP Laptop', 'description' => 'Powerful laptop for work and study.', 'price' => 45000, 'image' => 'laptop.jpg'],
    'headphones' => ['id' => 'headphones', 'name' => 'Wireless Headphones', 'description' => 'Enjoy clear sound and comfortable listening.', 'price' => 3500, 'image' => 'headphones.jpg'],
    'smarttv' => ['id' => 'smarttv', 'name' => 'Smart TV', 'description' => 'A vibrant smart television for movies, shows and streaming.', 'price' => 38000, 'image' => 'SmartTv.jpg']
];

$id = isset($_GET['id']) ? trim($_GET['id']) : '';
$product = null;
$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 's', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);
}
if (!$product && isset($fallbackProducts[$id])) {
    $product = $fallbackProducts[$id];
}

$cartCount = 0;
foreach ($_SESSION['cart'] ?? [] as $item) {
    $cartCount += $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product ? htmlspecialchars($product['name']) : 'Product'; ?> - SamShop</title>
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

<main class="product-detail">
    <?php if (!$product): ?>
        <div class="empty-state">
            <h2>Product not found</h2>
            <a class="btn" href="products.php">Back to Products</a>
        </div>
    <?php else: ?>
        <div class="detail-grid">
            <div class="detail-image">
                <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
            <div class="detail-info">
                <p class="eyebrow">SamShop Collection</p>
                <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                <p class="detail-price">KSh <?php echo number_format((float) $product['price'], 2); ?></p>
                <p class="detail-description"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                <form method="post" action="cart.php" class="detail-cart-form">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($product['id']); ?>">
                    <label for="quantity">Quantity</label>
                    <input id="quantity" type="number" name="quantity" value="1" min="1" max="99" required>
                    <button type="submit">Add to Cart</button>
                </form>
                <aside class="order-help product-order-help">
                    <h3>Need help ordering?</h3>
                    <p>Call or WhatsApp <a href="tel:+254794045181">0794 045 181</a> or <a href="tel:+254742688614">0742 688 614</a>.</p>
                    <p>Pay directly by M-Pesa to <strong>0742 688 614</strong>.</p>
                    <a class="btn" href="https://wa.me/254794045181?text=<?php echo rawurlencode('Hello, I would like to order ' . $product['name']); ?>">Order this product on WhatsApp</a>
                </aside>
                <a class="back-link" href="products.php">&larr; Continue Shopping</a>
            </div>
        </div>
    <?php endif; ?>
</main>

<footer>
    <p>&copy; 2026 SamShop. All rights reserved.</p>
</footer>
</body>
</html>
