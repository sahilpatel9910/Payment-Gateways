<?php
require_once 'bootstrap.php';

/* Add exactly one unit of the given product, then redirect back.
   We use HTTP_REFERER so the user stays on the catalogue after adding. */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = $_POST['id'] ?? '';
  if ($id !== '') cart_add($id, 1);
}

$back = $_SERVER['HTTP_REFERER'] ?? 'index.php';
header("Location: $back");
exit;
