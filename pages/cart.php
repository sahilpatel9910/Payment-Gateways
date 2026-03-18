<?php
require_once '../bootstrap.php';

/* Handle cart actions from a single form:
   - "update": bulk update quantities (min 1)
   - "remove": delete a specific item (explicit action)
*/
if ($_SERVER['REQUEST_METHOD']==='POST') {
  if (isset($_POST['remove'])) {
    cart_remove($_POST['remove']);
    header('Location: cart.php'); exit;
  }
  if (isset($_POST['update'])) {
    cart_update_bulk($_POST['qty'] ?? []);
    header('Location: cart.php'); exit;
  }
}

$items = cart_items();
$total = cart_total();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Your Cart — Alice E-Bikes</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header class="header">
  <h1>Your Cart</h1>
  <nav>
    <a class="btn-pill" href="../index.php">← Continue Shopping</a>
    <span class="btn-pill muted">Items: <?php echo cart_count(); ?></span>
  </nav>
</header>

<main class="container">
  <?php if (!$items): ?>
    <div class="card" style="padding:16px">Your cart is empty.</div>
  <?php else: ?>
    <form action="cart.php" method="post">
      <div class="cart-list card">
        <div class="cart-head">
          <span>Item</span><span>Unit Price</span><span>Qty</span><span>Line Total</span><span></span>
        </div>

        <?php foreach ($items as $it): ?>
          <div class="cart-row">
            <div class="cart-item">
              <img src="../assets/images/<?php echo htmlspecialchars($it['image']); ?>" alt="<?php echo htmlspecialchars($it['name']); ?>">
              <div><div class="cart-title"><?php echo htmlspecialchars($it['name']); ?></div></div>
            </div>

            <div>$<?php echo number_format($it['price'],2); ?> <?php echo PAYPAL_CURRENCY; ?></div>

            <div>
              <input class="qty" type="number" min="1"
                     name="qty[<?php echo htmlspecialchars($it['id']); ?>]"
                     value="<?php echo (int)$it['qty']; ?>">
            </div>

            <div>$<?php echo number_format($it['qty']*$it['price'],2); ?> <?php echo PAYPAL_CURRENCY; ?></div>

            <div>
              <?php // Explicit remove action (does not rely on qty=0) ?>
              <button class="btn-outline" type="submit" name="remove" value="<?php echo htmlspecialchars($it['id']); ?>">Remove</button>
            </div>
          </div>
        <?php endforeach; ?>

        <?php // Footer (inside card): safe total that never overlaps ?>
        <div class="cart-foot">
          <button class="btn-outline" type="submit" name="update" value="1">Update Quantities</button>
          <div class="grand-total">Total: $<?php echo number_format($total,2); ?> <?php echo PAYPAL_CURRENCY; ?></div>
        </div>
      </div>
    </form>

    <div class="checkout-cta">
      <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
    </div>
  <?php endif; ?>
</main>
</body>
</html>
