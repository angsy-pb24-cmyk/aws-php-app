<?php
include '../_base.php';

// Ensure the user is logged in as a member
if (!is_logged_in() || $_user->role !== 'Member') {
    temp('error', 'You must be logged in as a member to make a payment.');
    redirect('/login.php');
}

// Get order ID from the URL
$order_id = req('order_id');

// Fetch the order details
$order = $_db->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
$order->execute([$order_id, $_user->id]);
$order = $order->fetch(PDO::FETCH_ASSOC);

// If the order doesn't exist or doesn't belong to the user
if (!$order) {
    temp('error', 'Order not found or unauthorized.');
    redirect('/order/history.php');
}

$_title = 'Payment';
include '../_head.php';
?>

<h2>Payment</h2>



<!-- Payment Form -->
<form method="post" action="process_payment.php">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($order['id']); ?>">

    <!-- Select Payment Method -->
    <label for="payment_method">Payment Method:</label>
    <select name="payment_method" required>
        <option value="credit_card">Credit Card</option>
        <option value="paypal">PayPal</option>
    </select>
    
    <!-- Payment Details -->
    <div>
        <label for="card_number">Card Number:</label>
        <input type="text" name="card_number" required>
    </div>

    <div>
        <label for="expiry_date">Expiry Date:</label>
        <input type="text" name="expiry_date" required placeholder="MM/YY">
    </div>

    <div>
        <label for="cvv">CVV:</label>
        <input type="text" name="cvv" required>
    </div>

    <!-- Submit Button -->
    <button type="submit">Submit Payment</button>
</form>

<?php include '../_foot.php'; ?>
