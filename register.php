<?php
include 'auth.php';

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '') $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $stmt = mysqli_prepare($conn, 'SELECT id FROM users WHERE email = ?');
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = 'An account already exists with that email.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = 'customer';
            $stmt = mysqli_prepare($conn, 'INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'ssss', $name, $email, $hash, $role);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['user'] = ['id' => mysqli_insert_id($conn), 'name' => $name, 'email' => $email, 'role' => 'customer'];
                header('Location: customer-dashboard.php');
                exit;
            }
            $errors[] = 'Unable to create account.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SamShop</title><link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>SamShop</h1>
    <nav><a href="index.php">Home</a><a href="products.php">Products</a><a href="cart.php">Cart</a><a href="contact.php">Contact Us</a><?php echo authNav(); ?></nav>
</header>
<main class="auth-page">
    <form class="checkout-form auth-form" method="post">
        <h2>Create Customer Account</h2>
        <?php if ($errors): ?><div class="error-box"><?php foreach ($errors as $error): ?><p><?php echo htmlspecialchars($error); ?></p><?php endforeach; ?></div><?php endif; ?>
        <label>Full Name<input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required></label>
        <label>Email Address<input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required></label>
        <label>Password<input type="password" name="password" required></label>
        <label>Confirm Password<input type="password" name="confirm_password" required></label>
        <button type="submit">Create Account</button>
        <p>Already registered? <a href="login.php">Login</a></p>
    </form>
</main>
<footer><p>&copy; 2026 SamShop. All rights reserved.</p></footer>
</body>
</html>
