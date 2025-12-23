<?php
include '../_base.php';

// Ensure the user is logged in and is a member
if (!is_logged_in() || $_user->role !== 'Member') {
    temp('error', 'You must be logged in as a member to proceed to checkout.');
    redirect('/login.php');
}

// Get the cart details
$cart = get_cart();
if (empty($cart)) {
    temp('error', 'Your cart is empty.');
    redirect('/');
}

$total = 0;
foreach ($cart as $prodID => $qty) {
    // Fetch product details
    $stm = $_db->prepare('SELECT * FROM products WHERE prodID = ?');
    $stm->execute([$prodID]);
    $product = $stm->fetch(PDO::FETCH_ASSOC);

    // Calculate total price
    if ($product) {
        $total += $product['prodPrice'] * $qty;
    }
}

// Debugging: Check the total value
echo "<pre>";
var_dump($total);  // Debugging the total calculation
echo "</pre>";

// Create an order record and save the total price (you can expand this to save more info like shipping address, etc.)
$stmt = $_db->prepare('INSERT INTO orders (user_id, total, order_date, delivery_status) VALUES (?, ?, NOW(), "pending")');
$stmt->execute([$_user->id, $total]);

// Get the order ID of the newly created order
$order_id = $_db->lastInsertId();

// Insert the items into the `order_items` table
foreach ($cart as $prodID => $qty) {
    $stm = $_db->prepare('SELECT * FROM products WHERE prodID = ?');
    $stm->execute([$prodID]);
    $product = $stm->fetch(PDO::FETCH_ASSOC);

    if ($product) {
$order_item_stmt = $_db->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');

        $order_item_stmt->execute([$order_id, $prodID, $qty, $product['prodPrice']]);
    }
}

// Optionally, clear the cart after the order is created (you can adjust this based on your cart system)
set_cart([]);

// Redirect to payment page with order_id
header("Location: payment.php?order_id=$order_id");
exit();
?>
