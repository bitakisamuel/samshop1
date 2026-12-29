
<?php
include 'auth.php';

$fallbackProducts = [
    ['id' => 'phone', 'name' => 'Samsung Phone', 'description' => 'Quality smartphone with excellent features.', 'price' => 25000, 'image' => 'phone.jpg'],
    ['id' => 'laptop', 'name' => 'HP Laptop', 'description' => 'Powerful laptop for work and study.', 'price' => 45000, 'image' => 'laptop.jpg'],
    ['id' => 'headphones', 'name' => 'Wireless Headphones', 'description' => 'Enjoy clear sound and comfortable listening.', 'price' => 3500, 'image' => 'headphones.jpg'],
    ['id' => 'smarttv', 'name' => 'Smart TV', 'description' => 'A vibrant smart television for movies, shows and streaming.', 'price' => 38000, 'image' => 'SmartTv.jpg']
];

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$products = [];

$sql = "SELECT * FROM products";
$params = [];
if ($search !== '') {
    $sql .= " WHERE name LIKE ?";
    $params[] = '%' . $search . '%';
}

$stmt = mysqli_prepare($conn, $sql);
if ($stmt) {
    if ($params) {
        mysqli_stmt_bind_param($stmt, 's', $params[0]);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
}

if (!$products) {
    $products = $fallbackProducts;
    if ($search !== '') {
        $needle = strtolower($search);
        $products = array_values(array_filter($products, function ($product) use ($needle) {
            return strpos(strtolower($product['name'] . ' ' . $product['description']), $needle) !== false;
        }));
    }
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
    <title>Products - SamShop</title>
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

<section class="products">
    <h2>Our Products</h2>
    <div class="order-help order-help-compact">
        <p>Questions or ready to order? Call / WhatsApp <a href="tel:+254794045181">0794 045 181</a> or <a href="tel:+254742688614">0742 688 614</a>. Direct M-Pesa: <strong>0742 688 614</strong>.</p>
    </div>
    <form class="search-form" method="get">
        <input type="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search products">
        <button type="submit">Search</button>
    </form>

    <?php if (!$products): ?>
        <p>No products found.</p>
    <?php else: ?>
        <div class="product-container">
            <?php foreach ($products as $product): ?>
                <?php
                $id = $product['id'];
                $image = htmlspecialchars($product['image']);
                $name = htmlspecialchars($product['name']);
                ?>
                <article class="product-card">
                    <a class="product-image-link" href="product.php?id=<?php echo urlencode($id); ?>">
                        <img src="images/<?php echo $image; ?>" alt="<?php echo $name; ?>">
                    </a>
                    <h3><a href="product.php?id=<?php echo urlencode($id); ?>"><?php echo $name; ?></a></h3>
                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                    <h4>KSh <?php echo number_format((float) $product['price'], 2); ?></h4>
                    <div class="card-actions">
                        <a class="btn" href="product.php?id=<?php echo urlencode($id); ?>">View Details</a>
                        <form class="inline-cart-form" method="post" action="cart.php">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                            <button type="submit">Add to Cart</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<footer>
    <p>&copy; 2026 SamShop. All rights reserved.</p>
</footer>
</body>
</html>
