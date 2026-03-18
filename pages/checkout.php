<?php
require_once '../bootstrap.php';

$items = cart_items();
$total = cart_total();

/* If cart is empty, send the user back */
if (!$items) { header('Location: cart.php'); exit; }

/* Create a simple order reference and keep it in session.
   This ties the buyer-facing "Order Ref" to the PayPal/Google Pay payment (item_number).
   In a real app you'd also store this in a DB before redirecting to the gateway. */
if (empty($_SESSION['order_ref'])) {
  $_SESSION['order_ref'] = 'ORD' . date('YmdHis') . '-' . rand(1000,9999);
}
$orderRef = $_SESSION['order_ref'];

/* When the user submits the form:
   - Save customer info (kept in session for demo/report screenshots)
   - If PayPal selected, auto-post to PayPal with a single consolidated amount
   - If Google Pay selected, send them to gpay.php to show the Google Pay button */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $_SESSION['customer'] = [
    'name'  => trim($_POST['name'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
    'phone' => trim($_POST['phone'] ?? ''),
    'addr'  => trim($_POST['addr'] ?? ''),
  ];

  $pay = $_POST['payment'] ?? 'paypal';

  if ($pay === 'paypal') {
    ?>
    <form id="pp" action="<?php echo PAYPAL_URL; ?>" method="post">
      <input type="hidden" name="cmd" value="_xclick">
      <input type="hidden" name="business" value="<?php echo PAYPAL_ID; ?>">
      <input type="hidden" name="item_name" value="Alice E-Bikes Order <?php echo htmlspecialchars($orderRef); ?>">
      <input type="hidden" name="item_number" value="<?php echo htmlspecialchars($orderRef); ?>">
      <input type="hidden" name="amount" value="<?php echo number_format($total, 2, '.', ''); ?>">
      <input type="hidden" name="currency_code" value="<?php echo PAYPAL_CURRENCY; ?>">
      <input type="hidden" name="return" value="<?php echo PAYPAL_RETURN_URL; ?>">
      <input type="hidden" name="notify_url" value="<?php echo PAYPAL_NOTIFY_URL; ?>">
    </form>
    <script>document.getElementById('pp').submit();</script>
    <?php
    exit;
  }

  if ($pay === 'gpay') {
    header('Location: ../payments/gpay/gpay.php');
    exit;
  }

  if ($pay === 'stripe') {
    header('Location: ../payments/stripe/stripe_checkout.php'); exit;
  }

  if ($pay === 'square') {
    header('Location: ../payments/square/square_checkout.php'); exit;
  }

  $msg = "Please select a payment method.";
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Checkout — Alice E-Bikes</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header class="header">
  <h1>Checkout</h1>
  <nav><a class="btn-pill" href="cart.php">← Back to Cart</a></nav>
</header>

<main class="container">
  <?php if (!empty($msg)): ?>
    <div class="card alert">⚠️ <?php echo htmlspecialchars($msg); ?></div>
  <?php endif; ?>

  <div class="grid-2">
    <section class="card pad">
      <h3>Customer Information</h3>
      <form action="checkout.php" method="post">
        <div class="form-grid">
          <label>Full Name <input required name="name" type="text" placeholder="Jane Appleseed"></label>
          <label>Email <input required name="email" type="email" placeholder="jane@example.com"></label>
          <label>Phone <input name="phone" type="text" placeholder="+61 4xx xxx xxx"></label>
          <label>Address <input name="addr" type="text" placeholder="123 Swanston St, Melbourne VIC"></label>
        </div>

        <h3 style="margin-top:16px">Payment Method</h3>
        <label class="radio"><input type="radio" name="payment" value="paypal" checked> PayPal</label>
        <label class="radio"><input type="radio" name="payment" value="gpay"> Google Pay</label>
        <label class="radio"><input type="radio" name="payment" value="stripe"> Card (Visa / AmEx) via Stripe</label>
        <label class="radio"><input type="radio" name="payment" value="square"> Square Payment</label>

        <button type="submit" class="btn-primary" style="margin-top:14px">Proceed to Payment →</button>
      </form>
    </section>

    <aside class="card pad">
      <h3>Order Summary (<?php echo cart_count(); ?> items)</h3>
      <ul class="summary">
        <?php foreach($items as $it): ?>
          <li><span><?php echo (int)$it['qty']; ?> × <?php echo htmlspecialchars($it['name']); ?></span>
              <span>$<?php echo number_format($it['qty']*$it['price'],2); ?></span></li>
        <?php endforeach; ?>
      </ul>
      <p class="total-row"><span>Total</span><span>$<?php echo number_format($total,2); ?> <?php echo PAYPAL_CURRENCY; ?></span></p>
      <p class="muted">Order Ref: <?php echo htmlspecialchars($orderRef); ?></p>
    </aside>
  </div>
</main>
</body>
</html>
