<?php
include '../_base.php';

// Ensure the user is logged in and is a member
if (!is_logged_in() || $_user->role !== 'Member') {
    temp('error', 'You must be logged in as a member to view your order details.');
    redirect('/login.php');
}

// Get the order ID from the URL
$order_id = req('order_id');

// Fetch order details
$stm = $_db->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
$stm->execute([$order_id, $_user->id]);
$order = $stm->fetch(PDO::FETCH_ASSOC);

// If the order doesn't exist or doesn't belong to the user
if (!$order) {
    temp('error', 'Order not found or unauthorized.');
    redirect('/order/history.php');
}

// Fetch order items
$stm_items = $_db->prepare('SELECT oi.*, p.name, p.price FROM order_items oi JOIN product p ON oi.prodID = p.id WHERE oi.order_id = ?');
$stm_items->execute([$order_id]);
$order_items = $stm_items->fetchAll(PDO::FETCH_ASSOC);

$_title = 'Order Details';
include '../_head.php';
?>

<h2>Order Details</h2>

<p><strong>Order ID:</strong> <?php echo htmlspecialchars($order['id']); ?></p>
<p><strong>Order Date:</strong> <?php echo htmlspecialchars($order['order_date']); ?></p>
<p><strong>Total Amount:</strong> RM <?php echo number_format($order['total'], 2); ?></p>
<p><strong>Payment Status:</strong> <?php echo ucfirst(htmlspecialchars($order['payment_status'])); ?></p>

<h3>Ordered Items</h3>
<table class="table">
    <tr>
        <th>Product Name</th>
        <th>Quantity</th>
        <th>Price (RM)</th>
        <th>Subtotal (RM)</th>
    </tr>

    <?php foreach ($order_items as $item): ?>
        <tr>
            <td><?php echo htmlspecialchars($item['name']); ?></td>
            <td><?php echo htmlspecialchars($item['quantity']); ?></td>
            <td><?php echo number_format($item['price'], 2); ?></td>
            <td><?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include '../_foot.php'; ?>
