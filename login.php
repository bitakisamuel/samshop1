<?php
include 'auth.php';

$errors = [];
$email = '';
$adminEmail = 'bitakisamuel@gmail.com';
$isLocalRequest = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
$adminRows = [];
$adminResult = mysqli_query($conn, "SELECT id, email FROM users WHERE role = 'admin' ORDER BY id ASC");
$adminLookupFailed = !$adminResult;
if ($adminResult) {
    while ($row = mysqli_fetch_assoc($adminResult)) {
        $adminRows[] = $row;
    }
}
$canSetUpAdmin = $isLocalRequest && !$adminLookupFailed && (
    count($adminRows) === 0 ||
    (count($adminRows) === 1 && $adminRows[0]['email'] === 'admin@samshop.com')
);

if (empty($_SESSION['login_token'])) {
    $_SESSION['login_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $token = is_string($_POST['login_token'] ?? null) ? $_POST['login_token'] : '';

    if (!hash_equals($_SESSION['login_token'], $token)) {
        $errors[] = 'Your session expired. Reload the page and try again.';
    } else {
        $user = null;
        $stmt = mysqli_prepare($conn, 'SELECT id, name, email, password, role FROM users WHERE email = ?');
        if (!$stmt) {
            $errors[] = 'Unable to check your login. Please try again.';
        } else {
            mysqli_stmt_bind_param($stmt, 's', $email);
            if (!mysqli_stmt_execute($stmt)) {
                $errors[] = 'Unable to check your login. Please try again.';
            } else {
                $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            }
        }

        $isAdminSetupLogin = strcasecmp($email, $adminEmail) === 0 && $canSetUpAdmin && strlen($password) >= 12;
        if (!$errors && $user && password_verify($password, $user['password']) && !($isAdminSetupLogin && $user['role'] === 'customer')) {
            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ];
            $redirect = $_SESSION['auth_redirect'] ?? null;
            unset($_SESSION['auth_redirect'], $_SESSION['login_token']);
            header('Location: ' . ($redirect ?: ($user['role'] === 'admin' ? 'admin-dashboard.php' : 'index.php')));
            exit;
        }

        if (!$errors && strcasecmp($email, $adminEmail) === 0 && $canSetUpAdmin && strlen($password) >= 12) {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $adminName = 'Administrator';
            $saved = false;
            $adminId = 0;

            if (count($adminRows) === 1) {
                if ($user) {
                    $errors[] = 'An account already uses that email. Sign in to that account first.';
                } else {
                    $adminId = (int) $adminRows[0]['id'];
                    $stmt = mysqli_prepare($conn, 'UPDATE users SET name = ?, email = ?, password = ? WHERE id = ? AND role = \'admin\'');
                    if ($stmt) {
                        mysqli_stmt_bind_param($stmt, 'sssi', $adminName, $adminEmail, $passwordHash, $adminId);
                        $saved = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1;
                    }
                }
            } elseif (!$user) {
                $role = 'admin';
                $stmt = mysqli_prepare($conn, 'INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, 'ssss', $adminName, $adminEmail, $passwordHash, $role);
                    $saved = mysqli_stmt_execute($stmt);
                    if ($saved) {
                        $adminId = (int) mysqli_insert_id($conn);
                    }
                }
            } elseif ($user['role'] === 'customer' && password_verify($password, $user['password'])) {
                $adminName = $user['name'];
                $stmt = mysqli_prepare($conn, "UPDATE users SET role = 'admin' WHERE id = ? AND role = 'customer'");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, 'i', $user['id']);
                    $saved = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1;
                    $adminId = (int) $user['id'];
                }
            }

            if ($saved) {
                $_SESSION['user'] = [
                    'id' => $adminId,
                    'name' => $adminName,
                    'email' => $adminEmail,
                    'role' => 'admin'
                ];
                unset($_SESSION['auth_redirect'], $_SESSION['login_token']);
                header('Location: admin-dashboard.php');
                exit;
            }
            if (!$errors) {
                $errors[] = 'Unable to set up administrator access. Please try again.';
            }
        } elseif (!$errors) {
            $errors[] = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SamShop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>SamShop</h1>
    <nav>
        <a href="index.php">Home</a><a href="products.php">Products</a>
        <a href="cart.php">Cart</a><a href="contact.php">Contact Us</a>
        <?php echo authNav(); ?>
    </nav>
</header>
<main class="auth-page">
    <form class="checkout-form auth-form" method="post">
        <h2>Login</h2>
        <?php if ($errors): ?><div class="error-box" role="alert"><?php foreach ($errors as $error): ?><p><?php echo htmlspecialchars($error); ?></p><?php endforeach; ?></div><?php endif; ?>
        <input type="hidden" name="login_token" value="<?php echo htmlspecialchars($_SESSION['login_token']); ?>">
        <label>Email Address<input type="email" name="email" value="<?php echo htmlspecialchars($email !== '' ? $email : $adminEmail); ?>" required></label>
        <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
        <button type="submit">Login</button>
        <p>New customer? <a href="register.php">Create an account</a></p>
        <?php if ($canSetUpAdmin): ?><p>First login from this computer will set up the administrator account with the email above and the password you enter.</p><?php endif; ?>
    </form>
</main>
<footer><p>&copy; 2026 SamShop. All rights reserved.</p></footer>
</body>
</html>
