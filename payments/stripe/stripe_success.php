<?php
require_once '../../bootstrap.php';

$sessionId = $_GET['session_id'] ?? '';
if ($sessionId === '') {
  die('Missing session_id.');
}

/* Retrieve session (expand payment_intent) for status + totals */
$ch = curl_init(STRIPE_API_BASE . '/checkout/sessions/' . urlencode($sessionId) . '?expand[]=payment_intent');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
  'Authorization: Bearer ' . STRIPE_TEST_SECRET
]);
$response = curl_exec($ch);
if ($response === false) {
  $err = curl_error($ch);
  curl_close($ch);
  die('Stripe connection error: ' . htmlspecialchars($err));
}
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($code >= 400) {
  echo "<pre>Stripe error ($code):\n" . htmlspecialchars($response) . "</pre>";
  exit;
}

$session = json_decode($response, true);
$amountCents = $session['amount_total'] ?? 0;
$currency = strtoupper($session['currency'] ?? strtolower(PAYPAL_CURRENCY));
$paymentStatus = $session['payment_status'] ?? 'unknown';
$piId = $session['payment_intent']['id'] ?? '';
$piStatus = $session['payment_intent']['status'] ?? '';

/* Clear cart and order ref on success page (demo) */
$_SESSION['cart'] = [];
unset($_SESSION['order_ref']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Stripe Success</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<header class="header"><h1>Payment Successful (Stripe — Test)</h1></header>
<main class="container">
  <div class="card pad">
    <p><b>Payment Status:</b> <?php echo htmlspecialchars($paymentStatus); ?></p>
    <p><b>Amount:</b> $<?php echo number_format($amountCents/100, 2); ?> <?php echo htmlspecialchars($currency); ?></p>
    <p class="muted"><b>Payment Intent:</b> <?php echo htmlspecialchars($piId); ?> (<?php echo htmlspecialchars($piStatus); ?>)</p>
    <p style="margin-top:14px"><a class="btn-primary" href="../../index.php">Continue Shopping</a></p>
  </div>
</main>
</body>
</html>
