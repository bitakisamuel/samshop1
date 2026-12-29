<?php
include 'auth.php';
requireRole('admin');

$message = '';
$error = '';
$editProduct = null;
if (empty($_SESSION['product_token'])) {
    $_SESSION['product_token'] = bin2hex(random_bytes(32));
}

if (isset($_GET['edit']) && is_string($_GET['edit']) && $_GET['edit'] !== '') {
    $editId = $_GET['edit'];
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update' && is_string($_POST['id'] ?? null)) {
    $editId = trim($_POST['id']);
} else {
    $editId = '';
}

if ($editId !== '') {
    $stmt = mysqli_prepare($conn, 'SELECT id, name, description, price, image FROM products WHERE id = ?');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $editId);
        mysqli_stmt_execute($stmt);
        $editProduct = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }
    if (!$editProduct) {
        $error = 'That product could not be found.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = is_string($_POST['product_token'] ?? null) ? $_POST['product_token'] : '';
    if (!hash_equals($_SESSION['product_token'], $token)) {
        $error = 'Your session expired. Reload the page and try again.';
    } else {
        $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
        $id = is_string($_POST['id'] ?? null) ? trim($_POST['id']) : '';

        if ($action === 'delete') {
            if ($id === '') {
                $error = 'Choose a product to remove.';
            } else {
                $stmt = mysqli_prepare($conn, 'DELETE FROM products WHERE id = ?');
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, 's', $id);
                    if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1) {
                        $_SESSION['product_message'] = 'Product removed.';
                        header('Location: add-product.php');
                        exit;
                    }
                    $error = 'Unable to remove that product. It may have already been removed.';
                } else {
                    $error = 'Unable to prepare the product removal.';
                }
            }
        } elseif ($action === 'add' || $action === 'update') {
            $name = trim(is_string($_POST['name'] ?? null) ? $_POST['name'] : '');
            $description = trim(is_string($_POST['description'] ?? null) ? $_POST['description'] : '');
            $priceInput = is_string($_POST['price'] ?? null) ? $_POST['price'] : '';
            $price = filter_var($priceInput, FILTER_VALIDATE_FLOAT);
            $upload = $_FILES['image'] ?? null;
            $temporaryImage = null;
            $uploadedImagePath = null;
            $uploadError = is_array($upload) && isset($upload['error']) && is_int($upload['error'])
                ? $upload['error']
                : UPLOAD_ERR_NO_FILE;
            $image = '';

            if ($name === '' || strlen($name) > 150) {
                $error = 'Enter a product name (up to 150 characters).';
            } elseif ($description === '') {
                $error = 'Enter a product description.';
            } elseif ($price === false || $price <= 0) {
                $error = 'Enter a price greater than zero.';
            } elseif ($action === 'update' && $id === '') {
                $error = 'Choose a product to edit.';
            } elseif ($action === 'update' && !$editProduct) {
                $error = 'That product could not be found.';
            } elseif ($uploadError === UPLOAD_ERR_NO_FILE && $action === 'add') {
                $error = 'Choose a product image to upload.';
            } elseif ($uploadError !== UPLOAD_ERR_NO_FILE && $uploadError !== UPLOAD_ERR_OK) {
                $error = $uploadError === UPLOAD_ERR_INI_SIZE || $uploadError === UPLOAD_ERR_FORM_SIZE
                    ? 'The image is too large. Choose an image no larger than 5 MB.'
                    : 'The image could not be uploaded. Please try again.';
            } else {
                if ($uploadError === UPLOAD_ERR_NO_FILE) {
                    $image = $editProduct['image'];
                } elseif (!is_array($upload) || !isset($upload['tmp_name'], $upload['size']) || !is_string($upload['tmp_name']) || !is_uploaded_file($upload['tmp_name'])) {
                    $error = 'Choose a valid image file to upload.';
                } elseif ((int) $upload['size'] > 5 * 1024 * 1024) {
                    $error = 'The image is too large. Choose an image no larger than 5 MB.';
                } else {
                    $imageInfo = @getimagesize($upload['tmp_name']);
                    $imageTypes = [
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/gif' => 'gif',
                        'image/webp' => 'webp'
                    ];
                    $mimeType = is_array($imageInfo) && isset($imageInfo['mime']) ? $imageInfo['mime'] : '';
                    if (!isset($imageTypes[$mimeType])) {
                        $error = 'Choose a valid JPG, PNG, GIF, or WEBP image.';
                    } else {
                        $image = bin2hex(random_bytes(16)) . '.' . $imageTypes[$mimeType];
                        $temporaryImage = $upload['tmp_name'];
                        $uploadedImagePath = __DIR__ . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . $image;
                    }
                }

                if (!$error && $temporaryImage !== null) {
                    if (!move_uploaded_file($temporaryImage, $uploadedImagePath)) {
                        $error = 'Unable to save the uploaded image. Check that the images folder is writable.';
                    }
                }

                if (!$error) {
                    if ($action === 'add') {
                        $stmt = mysqli_prepare($conn, 'INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)');
                        if ($stmt) {
                            mysqli_stmt_bind_param($stmt, 'ssds', $name, $description, $price, $image);
                        }
                    } else {
                        $stmt = mysqli_prepare($conn, 'UPDATE products SET name = ?, description = ?, price = ?, image = ? WHERE id = ?');
                        if ($stmt) {
                            mysqli_stmt_bind_param($stmt, 'ssdss', $name, $description, $price, $image, $id);
                        }
                    }

                    if ($stmt && mysqli_stmt_execute($stmt)) {
                        $_SESSION['product_message'] = $action === 'add' ? 'Product added.' : 'Product updated.';
                        header('Location: add-product.php');
                        exit;
                    }
                    if ($uploadedImagePath && file_exists($uploadedImagePath) && !unlink($uploadedImagePath)) {
                        error_log('Unable to remove an unlinked product image: ' . $uploadedImagePath);
                    }
                    $error = 'Unable to save the product. Please check the details and try again.';
                }
            }
        } else {
            $error = 'Choose a valid product action.';
        }
    }
}

if (isset($_SESSION['product_message'])) {
    $message = $_SESSION['product_message'];
    unset($_SESSION['product_message']);
}

$products = mysqli_query($conn, 'SELECT id, name, price, image FROM products ORDER BY id DESC');
if (!$products) {
    $error = 'Unable to load products. Please try again later.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - SamShop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>SamShop</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="admin-dashboard.php">Admin Dashboard</a>
        <?php echo authNav(); ?>
    </nav>
</header>

<main class="dashboard-page">
    <div class="dashboard-heading"><div><p class="eyebrow">Administration</p><h2>Manage Products</h2></div></div>
    <?php if ($message): ?><div class="success-box" role="status"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="error-box" role="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <section class="dashboard-section">
        <h3><?php echo $editProduct ? 'Edit Product' : 'Add a New Product'; ?></h3>
        <form method="post" class="checkout-form" enctype="multipart/form-data">
            <input type="hidden" name="product_token" value="<?php echo htmlspecialchars($_SESSION['product_token']); ?>">
            <input type="hidden" name="action" value="<?php echo $editProduct ? 'update' : 'add'; ?>">
            <?php if ($editProduct): ?><input type="hidden" name="id" value="<?php echo htmlspecialchars($editProduct['id']); ?>"><?php endif; ?>
            <label>Product Name<input type="text" name="name" maxlength="150" value="<?php echo htmlspecialchars($name ?? ($editProduct['name'] ?? '')); ?>" required></label>
            <label>Description<textarea name="description" required><?php echo htmlspecialchars($description ?? ($editProduct['description'] ?? '')); ?></textarea></label>
            <label>Price (KSh)<input type="number" name="price" step="0.01" min="0.01" value="<?php echo htmlspecialchars($priceInput ?? ($editProduct['price'] ?? '')); ?>" required></label>
            <label>Upload Product Image<input type="file" name="image" accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp" <?php echo $editProduct ? '' : 'required'; ?>></label>
            <p class="upload-note"><?php echo $editProduct ? 'Choose a new image to replace the current one, or leave empty to keep it.' : 'Choose a picture from your device. JPG, PNG, GIF, or WEBP, up to 5 MB.'; ?></p>
            <?php if ($editProduct): ?><img class="product-image-preview" src="images/<?php echo htmlspecialchars($editProduct['image']); ?>" alt="Current image for <?php echo htmlspecialchars($editProduct['name']); ?>"><?php endif; ?>
            <button type="submit"><?php echo $editProduct ? 'Save Changes' : 'Add Product'; ?></button>
            <?php if ($editProduct): ?><p><a href="add-product.php">Cancel editing</a></p><?php endif; ?>
        </form>
    </section>

    <section class="dashboard-section">
        <h3>Products in the catalog</h3>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Product</th><th>Price</th><th>Actions</th></tr></thead>
                <tbody>
                <?php if ($products): ?>
                    <?php while ($product = mysqli_fetch_assoc($products)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td>KSh <?php echo number_format((float) $product['price'], 2); ?></td>
                            <td>
                                <div class="dashboard-actions">
                                    <a class="btn" href="add-product.php?edit=<?php echo urlencode($product['id']); ?>">Edit</a>
                                    <form method="post" class="inline-cart-form" data-confirm="Remove this product from the catalog?">
                                        <input type="hidden" name="product_token" value="<?php echo htmlspecialchars($_SESSION['product_token']); ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($product['id']); ?>">
                                        <button type="submit">Remove</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<footer><p>&copy; 2026 SamShop. All rights reserved.</p></footer>
</body>
</html>
