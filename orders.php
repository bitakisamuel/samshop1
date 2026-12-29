<?php

function ensureOrderTables($conn)
{
    $ordersSql = "CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_number VARCHAR(32) NOT NULL UNIQUE,
        user_id INT NULL,
        customer_name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        address TEXT NOT NULL,
        total DECIMAL(10, 2) NOT NULL,
        payment_method VARCHAR(30) NOT NULL,
        order_status VARCHAR(30) NOT NULL DEFAULT 'pending',
        payment_status VARCHAR(30) NOT NULL DEFAULT 'pending',
        mpesa_checkout_request_id VARCHAR(100) NULL UNIQUE,
        mpesa_receipt_number VARCHAR(50) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX (user_id),
        INDEX (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $itemsSql = "CREATE TABLE IF NOT EXISTS order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        product_id VARCHAR(64) NOT NULL,
        product_name VARCHAR(150) NOT NULL,
        unit_price DECIMAL(10, 2) NOT NULL,
        quantity INT NOT NULL,
        INDEX (order_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    if (!mysqli_query($conn, $ordersSql) || !mysqli_query($conn, $itemsSql)) {
        throw new RuntimeException('Unable to prepare order storage: ' . mysqli_error($conn));
    }
}

function createOrder($conn, $userId, $details, $cart, $total)
{
    mysqli_begin_transaction($conn);
    try {
        $orderNumber = strtoupper(bin2hex(random_bytes(6)));
        if ($userId === null) {
            $stmt = mysqli_prepare($conn, 'INSERT INTO orders (order_number, customer_name, email, phone, address, total, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?)');
            if (!$stmt) {
                throw new RuntimeException(mysqli_error($conn));
            }
            mysqli_stmt_bind_param($stmt, 'sssssds', $orderNumber, $details['name'], $details['email'], $details['phone'], $details['address'], $total, $details['payment']);
        } else {
            $stmt = mysqli_prepare($conn, 'INSERT INTO orders (order_number, user_id, customer_name, email, phone, address, total, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            if (!$stmt) {
                throw new RuntimeException(mysqli_error($conn));
            }
            mysqli_stmt_bind_param($stmt, 'sissssds', $orderNumber, $userId, $details['name'], $details['email'], $details['phone'], $details['address'], $total, $details['payment']);
        }
        if (!mysqli_stmt_execute($stmt)) {
            throw new RuntimeException(mysqli_stmt_error($stmt));
        }
        $orderId = mysqli_insert_id($conn);

        $itemStmt = mysqli_prepare($conn, 'INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity) VALUES (?, ?, ?, ?, ?)');
        if (!$itemStmt) {
            throw new RuntimeException(mysqli_error($conn));
        }
        foreach ($cart as $item) {
            $productId = (string) $item['id'];
            $name = (string) $item['name'];
            $price = (float) $item['price'];
            $quantity = (int) $item['quantity'];
            mysqli_stmt_bind_param($itemStmt, 'issdi', $orderId, $productId, $name, $price, $quantity);
            if (!mysqli_stmt_execute($itemStmt)) {
                throw new RuntimeException(mysqli_stmt_error($itemStmt));
            }
        }

        mysqli_commit($conn);
        return ['id' => $orderId, 'number' => $orderNumber];
    } catch (Throwable $error) {
        mysqli_rollback($conn);
        throw $error;
    }
}

function mpesaConfiguration()
{
    $config = [
        'environment' => getenv('SAMSHOP_MPESA_ENV') ?: 'sandbox',
        'consumer_key' => getenv('SAMSHOP_MPESA_CONSUMER_KEY') ?: '',
        'consumer_secret' => getenv('SAMSHOP_MPESA_CONSUMER_SECRET') ?: '',
        'shortcode' => getenv('SAMSHOP_MPESA_SHORTCODE') ?: '',
        'passkey' => getenv('SAMSHOP_MPESA_PASSKEY') ?: '',
        'callback_url' => getenv('SAMSHOP_MPESA_CALLBACK_URL') ?: '',
        'callback_token' => getenv('SAMSHOP_MPESA_CALLBACK_TOKEN') ?: '',
        'transaction_type' => getenv('SAMSHOP_MPESA_TRANSACTION_TYPE') ?: 'CustomerPayBillOnline'
    ];
    $missing = [];
    foreach (['consumer_key', 'consumer_secret', 'shortcode', 'passkey', 'callback_url', 'callback_token'] as $key) {
        if ($config[$key] === '') {
            $missing[] = $key;
        }
    }
    if (!in_array($config['environment'], ['sandbox', 'production'], true)) {
        $missing[] = 'valid environment (sandbox or production)';
    }
    $callbackParts = $config['callback_url'] !== '' ? parse_url($config['callback_url']) : false;
    if (!filter_var($config['callback_url'], FILTER_VALIDATE_URL) || !is_array($callbackParts) || ($callbackParts['scheme'] ?? '') !== 'https') {
        $missing[] = 'public HTTPS callback URL';
    } else {
        parse_str($callbackParts['query'] ?? '', $callbackQuery);
        if (!isset($callbackQuery['token']) || !hash_equals($config['callback_token'], (string) $callbackQuery['token'])) {
            $missing[] = 'callback URL token matching SAMSHOP_MPESA_CALLBACK_TOKEN';
        }
    }
    if (!in_array($config['transaction_type'], ['CustomerPayBillOnline', 'CustomerBuyGoodsOnline'], true)) {
        $missing[] = 'valid transaction type (CustomerPayBillOnline or CustomerBuyGoodsOnline)';
    }
    if ($missing) {
        throw new RuntimeException('M-Pesa is not configured. Missing or invalid: ' . implode(', ', $missing) . '.');
    }
    return $config;
}

function mpesaApiRequest($url, $headers, $body = null, $username = null, $password = null)
{
    if (!function_exists('curl_init')) {
        throw new RuntimeException('The PHP cURL extension is required for M-Pesa payments.');
    }
    $curl = curl_init($url);
    $options = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 30
    ];
    if ($body !== null) {
        $options[CURLOPT_POST] = true;
        $options[CURLOPT_POSTFIELDS] = json_encode($body);
    }
    if ($username !== null) {
        $options[CURLOPT_USERPWD] = $username . ':' . $password;
    }
    curl_setopt_array($curl, $options);
    $response = curl_exec($curl);
    $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $curlError = curl_error($curl);
    curl_close($curl);

    if ($response === false || $status < 200 || $status >= 300) {
        throw new RuntimeException('M-Pesa request failed' . ($curlError ? ': ' . $curlError : ' (HTTP ' . $status . ')') . '.');
    }
    $decoded = json_decode($response, true);
    if (!is_array($decoded)) {
        throw new RuntimeException('M-Pesa returned an unreadable response.');
    }
    return $decoded;
}

function startMpesaPayment($config, $order, $phone, $amount)
{
    $baseUrl = $config['environment'] === 'production'
        ? 'https://api.safaricom.co.ke'
        : 'https://sandbox.safaricom.co.ke';
    $token = mpesaApiRequest(
        $baseUrl . '/oauth/v1/generate?grant_type=client_credentials',
        ['Accept: application/json'],
        null,
        $config['consumer_key'],
        $config['consumer_secret']
    );
    if (empty($token['access_token'])) {
        throw new RuntimeException('M-Pesa did not provide an access token.');
    }

    $timestamp = date('YmdHis');
    $password = base64_encode($config['shortcode'] . $config['passkey'] . $timestamp);
    $result = mpesaApiRequest(
        $baseUrl . '/mpesa/stkpush/v1/processrequest',
        ['Content-Type: application/json', 'Authorization: Bearer ' . $token['access_token']],
        [
            'BusinessShortCode' => $config['shortcode'],
            'Password' => $password,
            'Timestamp' => $timestamp,
            'TransactionType' => $config['transaction_type'],
            'Amount' => $amount,
            'PartyA' => $phone,
            'PartyB' => $config['shortcode'],
            'PhoneNumber' => $phone,
            'CallBackURL' => $config['callback_url'],
            'AccountReference' => $order['number'],
            'TransactionDesc' => 'SamShop order ' . $order['number']
        ]
    );
    if (empty($result['CheckoutRequestID']) || (string) ($result['ResponseCode'] ?? '') !== '0') {
        throw new RuntimeException('M-Pesa could not start the payment. ' . ($result['ResponseDescription'] ?? $result['errorMessage'] ?? 'Please try again.'));
    }
    return $result;
}
