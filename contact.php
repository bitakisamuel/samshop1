<?php
include 'auth.php';

$success = false;
$errors = [];
$messageId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if ($subject === '') $errors[] = 'Subject is required.';
    if ($message === '') $errors[] = 'Message is required.';

    if (!$errors) {
        $stmt = mysqli_prepare($conn, 'INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'ssss', $name, $email, $subject, $message);
        if (mysqli_stmt_execute($stmt)) {
            $success = true;
            $messageId = (int) mysqli_insert_id($conn);
        } else {
            $errors[] = 'Unable to send your message. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - SamShop</title><link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>SamShop</h1>
    <nav>
        <a href="index.php">Home</a><a href="products.php">Products</a><a href="cart.php">Cart</a>
        <a href="contact.php">Contact Us</a><?php echo authNav(); ?>
    </nav>
</header>
<main class="contact-page">
    <div class="contact-intro">
        <p class="eyebrow">SamShop Support</p>
        <h2>Contact Us</h2>
        <p>Questions about an order, product or seller account? Send us a message.</p>
        <div class="contact-details">
            <p><strong>Email</strong><br>support@samshop.com</p>
            <p><strong>Phone / WhatsApp</strong><br>
                <a href="tel:+254794045181">0794 045 181</a><br>
                <a href="tel:+254742688614">0742 688 614</a>
            </p>
            <p><strong>Direct M-Pesa payment</strong><br>Send payment to <a href="tel:+254742688614">0742 688 614</a>.</p>
        </div>
        <div class="social-links" aria-label="Social media links">
            <a class="social-whatsapp" href="https://wa.me/254794045181" target="_blank" rel="noopener" aria-label="Contact SamShop on WhatsApp">
                WhatsApp
            </a>
            <a class="social-instagram" href="https://www.instagram.com/" target="_blank" rel="noopener" aria-label="Visit SamShop on Instagram">
                Instagram
            </a>
            <a class="social-facebook" href="https://www.facebook.com/" target="_blank" rel="noopener" aria-label="Visit SamShop on Facebook">
                Facebook
            </a>
        </div>
    </div>
    <?php if ($success): ?>
        <section class="message-confirmation">
            <button class="secondary-button no-print" type="button" data-print>Print message confirmation</button>
            <div class="print-receipt">
                <h2>Message confirmation</h2>
                <p><strong>Message reference:</strong> SAM-<?php echo str_pad((string) $messageId, 6, '0', STR_PAD_LEFT); ?></p>
                <p><strong>Submitted:</strong> <?php echo date('Y-m-d H:i'); ?></p>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
                <p><strong>Subject:</strong> <?php echo htmlspecialchars($subject); ?></p>
                <p><strong>Message:</strong></p>
                <p class="submitted-message"><?php echo nl2br(htmlspecialchars($message)); ?></p>
            </div>
        </section>
    <?php endif; ?>
    <form class="checkout-form contact-form" method="post">
        <?php if ($success): ?><div class="success-box">Thank you. Your message has been sent.</div><?php endif; ?>
        <?php if ($errors): ?><div class="error-box"><?php foreach ($errors as $error): ?><p><?php echo htmlspecialchars($error); ?></p><?php endforeach; ?></div><?php endif; ?>
        <label>Full Name<input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required></label>
        <label>Email Address<input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required></label>
        <label>Subject<input type="text" name="subject" value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>" required></label>
        <label>Message<textarea name="message" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea></label>
        <button type="submit">Send Message</button>
    </form>
</main>
<footer><p>&copy; 2026 SamShop. All rights reserved.</p></footer>
</body>
</html>
