<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

$paise = (int)round((float)($_POST['amount'] ?? 0) * 100);
if ($paise < 100) { page_top('Galat amount'); echo '<a href="index.php">Kam se kam ₹1 daalo</a>'; page_end(); exit; }

$ch = curl_init('https://api.razorpay.com/v1/orders');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_USERPWD => RZP_KEY_ID . ':' . RZP_KEY_SECRET,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode(['amount' => $paise, 'currency' => 'INR', 'receipt' => 'test_' . time()]),
    CURLOPT_TIMEOUT => 30,
]);
$res = curl_exec($ch);
$err = curl_error($ch);
$order = json_decode((string)$res, true);

if (empty($order['id'])) {
    page_top('Order nahi bana');
    echo '<p>' . e($order['error']['description'] ?? $err) . '</p><a href="index.php">Dobara try karo</a>';
    page_end(); exit;
}
$_SESSION['order_id'] = $order['id'];

$options = [
    'key' => RZP_KEY_ID,
    'order_id' => $order['id'],
    'amount' => $paise,
    'currency' => 'INR',
    'name' => 'Test Payment',
    'prefill' => ['name' => $_POST['name'] ?? '', 'email' => $_POST['email'] ?? '', 'contact' => $_POST['phone'] ?? ''],
];
page_top('Payment karo');
?>
<p>Amount: ₹<?= e(number_format($paise / 100, 2)) ?></p>
<button id="pay">Razorpay kholo</button>
<p id="msg"></p>
<p><a href="index.php">Wapas</a></p>
<form id="f" method="post" action="verify.php">
  <input type="hidden" name="razorpay_payment_id" id="pid">
  <input type="hidden" name="razorpay_signature" id="sig">
</form>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
const o = <?= json_encode($options, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
o.handler = r => {
  document.getElementById('pid').value = r.razorpay_payment_id;
  document.getElementById('sig').value = r.razorpay_signature;
  document.getElementById('f').submit();
};
const rzp = new Razorpay(o);
rzp.on('payment.failed', r => document.getElementById('msg').textContent = 'Fail: ' + r.error.description);
document.getElementById('pay').onclick = () => rzp.open();
rzp.open();
</script>
<?php page_end(); ?>
