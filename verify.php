<?php
require 'config.php';
$order = $_SESSION['order_id'] ?? '';
$pid = (string)($_POST['razorpay_payment_id'] ?? '');
$sig = (string)($_POST['razorpay_signature'] ?? '');
$ok = $order && $pid && hash_equals(hash_hmac('sha256', $order . '|' . $pid, RZP_KEY_SECRET), $sig);

page_top($ok ? 'Payment successful ✅' : 'Payment verify nahi hua ❌');
if ($ok) echo '<p>Payment ID: ' . e($pid) . '</p><p>Order ID: ' . e($order) . '</p>';
echo '<a href="index.php">Naya test</a>';
page_end();
