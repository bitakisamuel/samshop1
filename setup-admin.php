<?php
include 'auth.php';

$errors = [];
$success = false;
$adminRows = [];
$result = mysqli_query($conn, "SELECT id, email, password FROM users WHERE role = 'admin' ORDER BY id ASC");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $adminRows[] = $row;
    }
} else {
    $errors[] = 'Unable to check administrator accounts. Please try again later.';
}

$hasNoAdmin = !$errors && count($adminRows) === 0;
$isLocalRequest = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
$canCreateAdmin = $hasNoAdmin && $isLocalRequest;
$canUpdateLegacyAdmin = count($adminRows) === 1 && $adminRows[0]['email'] === 'admin@samshop.com';
$setupAvailable = $canCreateAdmin || $canUpdateLegacyAdmin;

if (empty($_SESSION['admin_setup_token'])) {
    $_SESSION['admin_setup_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $setupAvailable && !$errors) {
    $token = is_string($_POST['admin_setup_token'] ?? null) ? $_POST['admin_setup_token'] : '';
    if (!hash_equals($_SESSION['admin_setup_token'], $token)) {
        $errors[] = 'Your session expired. Reload the page and try again.';
    }

    $name = trim(is_string($_POST['name'] ?? null) ? $_POST['name'] : '');
    $email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $confirmPassword = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';

    if ($name === '' || strlen($name) > 100) $errors[] = 'Enter your name (up to 100 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 12) $errors[] = 'Choose a password with at least 12 characters.';
    if ($password !== $confirmPassword) $errors[] = 'The passwords do not match.';

    $currentEmail = trim(is_string($_POST['current_email'] ?? null) ? $_POST['current_email'] : '');
    $currentPassword = is_string($_POST['current_password'] ?? null) ? $_POST['current_password'] : '';
    if ($canUpdateLegacyAdmin && ($currentEmail !== $adminRows[0]['email'] || !password_verify($currentPassword, $adminRows[0]['password']))) {
        $errors[] = 'Enter the current administrator email and password to change the login.';
    }

    if (!$errors) {
        $stmt = mysqli_prepare($conn, 'SELECT id FROM users WHERE email = ?');
        if (!$stmt) {
            $errors[] = 'Unable to check that email address. Please try again.';
        } else {
            mysqli_stmt_bind_param($stmt, 's', $email);
            if (!mysqli_stmt_execute($stmt)) {
                $errors[] = 'Unable to check that email address. Please try again.';
            } else {
                $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            }
        }
        $currentAdminId = $canUpdateLegacyAdmin ? (int) $adminRows[0]['id'] : 0;
        if (!$errors) {
            if ($existing && (int) $existing['id'] !== $currentAdminId) {
                $errors[] = 'An account already uses that email address.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($canUpdateLegacyAdmin) {
                    $stmt = mysqli_prepare($conn, 'UPDATE users SET name = ?, email = ?, password = ? WHERE id = ? AND role = \'admin\'');
                    if ($stmt) {
                        mysqli_stmt_bind_param($stmt, 'sssi', $name, $email, $hash, $currentAdminId);
                        $saved = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1;
                    } else {
                        $saved = false;
                    }
                } else {
                    $role = 'admin';
                    $stmt = mysqli_prepare($conn, 'INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
                    if ($stmt) {
                        mysqli_stmt_bind_param($stmt, 'ssss', $name, $email, $hash, $role);
                        $saved = mysqli_stmt_execute($stmt);
                    } else {
                        $saved = false;
                    }
                }

                if ($saved) {
                    $success = true;
                    unset($_SESSION['admin_setup_token']);
                    if ($canUpdateLegacyAdmin && (int) (currentUser()['id'] ?? 0) === $currentAdminId) {
                        unset($_SESSION['user']);
                        session_regenerate_id(true);
                    }
                } else {
                    $errors[] = 'Unable to save the administrator account. Please try again.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrator Setup - SamShop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>SamShop</h1>
    <nav><a href="index.php">Home</a><a href="products.php">Products</a><?php echo authNav(); ?></nav>
</header>
<main class="auth-page">
    <?php if ($success): ?>
        <section class="success-state">
            <h2>Administrator login is ready</h2>
            <p>You can now sign in with the email and password you just set.</p>
            <a class="btn" href="login.php">Go to Login</a>
        </section>
    <?php elseif (!$setupAvailable && $errors): ?>
        <section class="empty-state">
            <div class="error-box" role="alert"><?php foreach ($errors as $error): ?><p><?php echo htmlspecialchars($error); ?></p><?php endforeach; ?></div>
            <a class="btn" href="login.php">Go to Login</a>
        </section>
    <?php elseif (!$setupAvailable): ?>
        <section class="empty-state">
            <h2>Administrator setup is unavailable</h2>
            <?php if ($hasNoAdmin): ?>
                <p>For safety, create the first administrator from the computer running this shop.</p>
            <?php else: ?>
                <p>An administrator account already exists. Sign in and use the administrator dashboard to manage the shop.</p>
            <?php endif; ?>
            <a class="btn" href="login.php">Go to Login</a>
        </section>
    <?php else: ?>
        <form class="checkout-form auth-form" method="post">
            <h2><?php echo $canUpdateLegacyAdmin ? 'Change Administrator Login' : 'Set Up Administrator'; ?></h2>
            <?php if ($errors): ?><div class="error-box" role="alert"><?php foreach ($errors as $error): ?><p><?php echo htmlspecialchars($error); ?></p><?php endforeach; ?></div><?php endif; ?>
            <input type="hidden" name="admin_setup_token" value="<?php echo htmlspecialchars($_SESSION['admin_setup_token']); ?>">
            <?php if ($canUpdateLegacyAdmin): ?>
                <p>Confirm the existing administrator account before replacing its login details.</p>
                <label>Current Administrator Email<input type="email" name="current_email" value="<?php echo htmlspecialchars($_POST['current_email'] ?? $adminRows[0]['email']); ?>" required></label>
                <label>Current Administrator Password<input type="password" name="current_password" required></label>
            <?php else: ?>
                <p>Create the first administrator account for this shop. Your password is stored as a secure hash.</p>
            <?php endif; ?>
            <label>Name<input type="text" name="name" maxlength="100" value="<?php echo htmlspecialchars($_POST['name'] ?? 'Administrator'); ?>" required></label>
            <label>Email Address<input type="email" name="email" maxlength="150" value="<?php echo htmlspecialchars($_POST['email'] ?? 'bitakisamuel@gmail.com'); ?>" required></label>
            <label>New Password<input type="password" name="password" minlength="12" autocomplete="new-password" required></label>
            <label>Confirm New Password<input type="password" name="confirm_password" minlength="12" autocomplete="new-password" required></label>
            <button type="submit"><?php echo $canUpdateLegacyAdmin ? 'Update Administrator Login' : 'Create Administrator'; ?></button>
        </form>
    <?php endif; ?>
</main>
<footer><p>&copy; 2026 SamShop. All rights reserved.</p></footer>
</body>
</html>
