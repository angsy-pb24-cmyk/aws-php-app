<?php
include '_base.php';

if (!is_logged_in()) {
    temp('error', 'Please log in to add items to your cart.');
    redirect('/user/login.php');
}

$prodID = req('prodID');

// Validate product exists
$stm = $_db->prepare('SELECT * FROM products WHERE prodID = ?');
$stm->execute([$prodID]);
$product = $stm->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    temp('error', 'Product not found.');
    redirect('product.php');
}

// Add to session cart
$cart = get_cart();
if (isset($cart[$prodID])) {
    $cart[$prodID]++; // increase quantity
} else {
    $cart[$prodID] = 1; // new item
}
set_cart($cart);

temp('success', 'Product added to cart.');
redirect('/product/product.php');
