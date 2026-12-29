<?php include 'auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SamShop - Online Shopping</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>SamShop</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="cart.php">Cart</a>
            <a href="contact.php">Contact Us</a>
            <?php echo authNav(); ?>
        </nav>
    </header>

    <section class="hero">
        <h2>Welcome to SamShop</h2>
        <p>Your simple online shopping destination.</p>
        <a href="products.php" class="btn">Explore Products</a>
    </section>

    <section class="about">
        <h2>Why Shop With Us?</h2>
        <p>Discover quality products at affordable prices.</p>
    </section>

    <footer>
        <p>&copy; 2026 SamShop. All rights reserved.</p>
    </footer>

</body>
</html>
