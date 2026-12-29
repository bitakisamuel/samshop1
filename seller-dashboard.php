<?php
include 'auth.php';
requireRole('seller');

$productCount = mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM products'))[0];
$products = mysqli_query($conn, 'SELECT id, name, price FROM products ORDER BY id DESC LIMIT 10');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard - SamShop</title><link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>SamShop</h1>
    <nav><a href="index.php">Store</a><a href="products.php">Products</a><a href="contact.php">Contact Us</a><?php echo authNav(); ?></nav>
</header>
<main class="dashboard-page">
    <div class="dashboard-heading"><div><p class="eyebrow">Seller Workspace</p><h2>Seller Dashboard</h2></div></div>
    <div class="stats-grid">
        <article><span>Available Products</span><strong><?php echo $productCount; ?></strong></article>
        <article><span>Role</span><strong>Seller</strong></article>
    </div>
    <section class="dashboard-section">
        <h3>Catalog Access</h3>
        <p>As a seller, you can browse products and manage customer-facing sales activity. Only administrators can add or remove store products.</p>
        <div class="permission-list">
            <span class="allowed">View products</span><span class="allowed">View seller dashboard</span><span class="denied">Add products (Admin only)</span>
        </div>
        <div class="table-wrap">
            <table><thead><tr><th>Product</th><th>Price</th><th>Status</th></tr></thead><tbody>
            <?php while ($product = mysqli_fetch_assoc($products)): ?>
                <tr><td><?php echo htmlspecialchars($product['name']); ?></td><td>KSh <?php echo number_format((float) $product['price'], 2); ?></td><td><span class="allowed">Listed</span></td></tr>
            <?php endwhile; ?>
            </tbody></table>
        </div>
    </section>
</main>
<footer><p>&copy; 2026 SamShop. All rights reserved.</p></footer>
</body>
</html>
