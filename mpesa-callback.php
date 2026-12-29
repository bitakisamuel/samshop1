<?php

include_once __DIR__ . '/db.php';
include_once __DIR__ . '/orders.php';

header('Content-Type: application/json');
$callbackToken = getenv('SAMSHOP_MPESA_CALLBACK_TOKEN') ?: '';
$submittedToken = is_string($_GET['token'] ?? null) ? $_GET['token'] : '';
if ($callbackToken === '' || !hash_equals($callbackToken, $submittedToken)) {
    http_response_code(403);
    echo json_encode(['Result' => 'Callback authentication failed']);
    exit;
}

$payload = json_decode(file_get_contents('php://input'), true);
$callback = $payload['Body']['stkCallback'] ?? null;

if (!is_array($callback) || empty($callback['CheckoutRequestID']) || !isset($callback['ResultCode'])) {
    http_response_code(400);
    echo json_encode(['Result' => 'Invalid callback payload']);
    exit;
}

try {
    ensureOrderTables($conn);
    $checkoutId = (string) $callback['CheckoutRequestID'];
    $paid = (int) $callback['ResultCode'] === 0;
    $receipt = null;
    foreach ($callback['CallbackMetadata']['Item'] ?? [] as $item) {
        if (($item['Name'] ?? '') === 'MpesaReceiptNumber') {
            $receipt = (string) ($item['Value'] ?? '');
            break;
        }
    }

    $paymentStatus = $paid ? 'paid' : 'failed';
    $orderStatus = $paid ? 'processing' : 'pending';
    $stmt = mysqli_prepare($conn, "UPDATE orders SET payment_status = ?, order_status = ?, mpesa_receipt_number = ? WHERE mpesa_checkout_request_id = ? AND payment_status = 'pending'");
    if (!$stmt) {
        throw new RuntimeException(mysqli_error($conn));
    }
    mysqli_stmt_bind_param($stmt, 'ssss', $paymentStatus, $orderStatus, $receipt, $checkoutId);
    if (!mysqli_stmt_execute($stmt)) {
        throw new RuntimeException(mysqli_stmt_error($stmt));
    }
    echo json_encode(['Result' => 'Callback received']);
} catch (Throwable $error) {
    error_log('M-Pesa callback processing failed: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['Result' => 'Callback could not be processed']);
}
