<?php
include '../_base.php';

// Ensure the user is logged in and is a member
if (!is_logged_in() || $_user->role !== 'Member') {
    temp('error', 'You must be logged in as a member to buy a product.');
    redirect('../user/login.php');
}

$prodID = req('prodID');

// Validate product
$stmt = $_db->prepare('SELECT * FROM products WHERE prodID = ?');
$stmt->execute([$prodID]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    temp('error', 'Product not found.');
    redirect('/');
}

$qty = 1;
$total = $product['prodPrice'] * $qty;

// Create order
$stmt = $_db->prepare('INSERT INTO orders (user_id, total, order_date, payment_status) VALUES (?, ?, NOW(), "pending")');
$stmt->execute([$_user->id, $total]);

$order_id = $_db->lastInsertId();

// Create order item
$insertItem = $_db->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
$insertItem->execute([$order_id, $prodID, $qty, $product['prodPrice']]);

// Redirect to payment page
header("Location: payment.php?order_id=$order_id");
exit();
