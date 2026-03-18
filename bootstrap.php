<?php
// Start session once for the whole app (cart/customer state lives in $_SESSION)
if (session_status() === PHP_SESSION_NONE) session_start();

// Pull in configuration + product data (shared across pages)
require_once __DIR__.'/config/config.php';
require_once __DIR__.'/config/data.php';

/* Lookup a product by ID (used by cart helpers & summaries) */
function get_product($id){
  foreach($GLOBALS['item'] as $p){ if($p['id'] === $id) return $p; }
  return null;
}

/* Add an item to cart (default +1 each time user clicks "Add to Cart") */
function cart_add($id, $qty = 1){
  $p = get_product($id);
  if (!$p) return; // ignore invalid IDs

  if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
  if (!isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id] = [
      'id'=>$id, 'name'=>$p['name'], 'price'=>$p['price'], 'image'=>$p['image'], 'qty'=>0
    ];
  }
  $_SESSION['cart'][$id]['qty'] += max(1, (int)$qty);
}

/* Bulk update quantities from the cart form.
   NOTE: enforce min=1 so "Update" never removes items by accident.
   Use the explicit "Remove" button to delete an item. */
function cart_update_bulk($qtyMap){
  if (!isset($_SESSION['cart'])) return;
  foreach ($_SESSION['cart'] as $id => &$it){
    if (array_key_exists($id, $qtyMap)){
      $raw = trim((string)$qtyMap[$id]);
      if ($raw === '' || !is_numeric($raw)) continue; // ignore bad inputs
      $q = max(1, (int)$raw);                          // min 1
      $it['qty'] = $q;
    }
  }
  unset($it); // break reference
}

/* Remove a single item from the cart (explicit action) */
function cart_remove($id){
  if (isset($_SESSION['cart'][$id])) unset($_SESSION['cart'][$id]);
}

/* Read helpers for UI + totals */
function cart_items(){ return $_SESSION['cart'] ?? []; }
function cart_count(){ $c=0; foreach(cart_items() as $it){ $c += (int)$it['qty']; } return $c; }
function cart_total(){ $t=0; foreach(cart_items() as $it){ $t += $it['qty'] * $it['price']; } return $t; }
