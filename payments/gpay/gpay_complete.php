<?php
require_once '../../bootstrap.php';

// If JS posted JSON, read and stash for screenshots/logs
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $raw = file_get_contents('php://input');
  if ($raw) $_SESSION['gpay_last'] = json_decode($raw, true);
  http_response_code(204); exit;
}

// Arrive here after JS redirect (?ok=1)
$data = $_SESSION['gpay_last'] ?? [];
$orderRef = $data['orderRef'] ?? ($_SESSION['order_ref'] ?? '');
$amount   = $data['amount']   ?? number_format(cart_total(), 2);
$currency = $data['currency'] ?? PAYPAL_CURRENCY;
$token    = $data['token']    ?? '(test token)';

// Clear cart & order for demo
$_SESSION['cart'] = [];
unset($_SESSION['order_ref']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Google Pay Success</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<header class="header"><h1>Payment Successful (Google Pay — TEST)</h1></header>
<main class="container">
  <div class="card pad">
    <p><b>Order Ref:</b> <?php echo htmlspecialchars($orderRef); ?></p>
    <p><b>Paid Amount:</b> $<?php echo htmlspecialchars($amount).' '.htmlspecialchars($currency); ?></p>
    <p class="muted"><b>Gateway Token (demo):</b> <code><?php echo htmlspecialchars($token); ?></code></p>
    <p class="muted" style="margin-top:8px">Note: Google Pay is running in TEST with the <i>example</i> gateway (non-chargeable token).</p>
    <p style="margin-top:14px"><a class="btn-primary" href="../../index.php">Continue Shopping</a></p>
  </div>
</main>
</body>
</html>
