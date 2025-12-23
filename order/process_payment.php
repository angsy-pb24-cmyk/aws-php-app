<?php
include '../_base.php';

// Ensure the user is logged in and is a member
if (!is_logged_in() || $_user->role !== 'Member') {
    temp('error', 'You must be logged in as a member to process payments.');
    redirect('/login.php');
}

// Get order details and payment information
$order_id = req('order_id');
$payment_method = req('payment_method');
$card_number = req('card_number');
$expiry_date = req('expiry_date');
$cvv = req('cvv');

// Validate payment details (You can integrate a payment gateway here)
if (empty($card_number) || empty($expiry_date) || empty($cvv)) {
    temp('error', 'Please fill in all payment details.');
    redirect("payment.php?order_id=$order_id");
}

// Process the payment (Dummy processing for now)
// Normally, you'd call a payment gateway API like Stripe, PayPal, etc. here

// Update the order status to 'paid'
$stmt = $_db->prepare('UPDATE orders SET payment_status = ?, payment_date = NOW() WHERE id = ?');
$stmt->execute(['paid', $order_id]);

// Redirect to confirmation page after payment is successful
temp('success', 'Payment successful. Your order has been processed.');
redirect('/order/confirmation.php?order_id=' . $order_id);
?>
