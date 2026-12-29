<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once __DIR__ . '/db.php';

@mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

@mysqli_query($conn, "CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

function roleName($role) {
    $names = ['admin' => 'Administrator', 'seller' => 'Seller', 'customer' => 'Customer'];
    return $names[$role] ?? 'Customer';
}

function currentUser() {
    return $_SESSION['user'] ?? null;
}

function hasRole($roles) {
    $user = currentUser();
    if (!$user) {
        return false;
    }
    if (!is_array($roles)) {
        $roles = [$roles];
    }
    return in_array($user['role'], $roles, true);
}

function requireLogin() {
    if (!currentUser()) {
        $_SESSION['auth_redirect'] = $_SERVER['REQUEST_URI'] ?? 'index.php';
        header('Location: login.php');
        exit;
    }
}

function requireRole($roles) {
    requireLogin();
    if (!hasRole($roles)) {
        header('Location: index.php');
        exit;
    }
}

function authNav() {
    $user = currentUser();
    $links = '<a href="login.php">Login</a>';
    if ($user) {
        $dashboard = 'customer-dashboard.php';
        if ($user['role'] === 'admin') {
            $dashboard = 'admin-dashboard.php';
        } elseif ($user['role'] === 'seller') {
            $dashboard = 'seller-dashboard.php';
        }
        $name = htmlspecialchars($user['name']);
        $links = '<a href="' . $dashboard . '">' . $name . '</a><a href="logout.php">Logout</a>';
    }

    return $links . '
        <select class="site-language" id="site-language" aria-label="Language" data-no-translate>
            <option value="en">English</option>
            <option value="sw">Kiswahili</option>
            <option value="fr">Français</option>
            <option value="zh">中文</option>
            <option value="ar">العربية</option>
        </select>
        <script src="site-preferences.js" defer></script>
        <a class="whatsapp-float" href="https://wa.me/254794045181" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
            <span aria-hidden="true">💬</span>
            <span>Chat on WhatsApp</span>
        </a>';
}
