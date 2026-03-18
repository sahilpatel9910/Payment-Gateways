<?php require_once 'bootstrap.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Alice E-Bikes — Catalogue</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="header">
  <h1>Alice E-Bikes</h1>
  <nav>
    <a class="btn-pill" href="pages/cart.php">🛒 Cart (<?php echo cart_count(); ?>)</a>
    <span class="muted">Sandbox PayPal</span>
  </nav>
</header>

<main class="container">
  <h2>Item Catalogue</h2>
  <p class="muted">Add items to your cart, then checkout.</p>

  <section class="grid">
    <?php foreach ($item as $i): ?>
      <article class="card">
        <img src="assets/images/<?php echo htmlspecialchars($i['image']); ?>" alt="<?php echo htmlspecialchars($i['name']); ?>">
        <div class="card-body">
          <h3 class="card-title"><?php echo htmlspecialchars($i['name']); ?></h3>
          <p class="card-desc">Premium electric bike. Smooth ride, modern design, low maintenance.</p>
          <p class="card-price">$<?php echo number_format($i['price'],2); ?> <?php echo PAYPAL_CURRENCY; ?></p>

          <?php // Add +1 to cart and stay on the catalogue (handled by add_to_cart.php) ?>
          <form action="add_to_cart.php" method="post">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($i['id']); ?>">
            <button class="btn-primary" type="submit">Add to Cart</button>
          </form>
        </div>
      </article>
    <?php endforeach; ?>
  </section>
</main>
</body>
</html>
