
<?php
include '../_base.php';
include '../_head.php'; 

// Ensure the user is logged in and is a member
if (!is_logged_in() || $_user->role !== 'Member') {
    temp('error', 'You must be logged in as a member to view your order.');
    redirect('/login.php');
}

// Get the order ID and fetch details
$order_id = req('order_id');
$stm_order = $_db->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
$stm_order->execute([$order_id, $_user->id]);
$order = $stm_order->fetch(PDO::FETCH_ASSOC);
if (!$order) {
    temp('error', 'Order not found or unauthorized.');
    redirect('/order/history.php');
}

// Fetch order items
$stm_items = $_db->prepare(
    "SELECT oi.quantity, p.prodName AS name, p.prodImg AS img, p.prodPrice AS item_price
     FROM order_items AS oi
     JOIN products AS p ON oi.product_id = p.prodID
     WHERE oi.order_id = ?"
);
$stm_items->execute([$order_id]);
$items = $stm_items->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Load external CSS -->
<link rel="stylesheet" href="../css/order-confirmation.css">

<h2>Order Confirmation</h2>
<p>Your payment has been successfully processed. Thank you for your order!</p>
<p>Order Number: <strong>#<?= htmlspecialchars($order['id']) ?></strong> | Date: <strong><?= htmlspecialchars($order['order_date']) ?></strong></p>

<div class="table-container">
    <h3>Order Product List</h3>
    <table class="table-confirm">
        <thead>
            <tr>
                <th>Product Name</th>
                <th class="right">Quantity</th>
                <th class="right">Unit Price (RM)</th>
                <th class="right">Subtotal (RM)</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $it): 
            $subtotal = $it['quantity'] * $it['item_price'];
        ?>
            <tr>
                <td><?= htmlspecialchars($it['name']) ?></td>
                <td class="right"><?= intval($it['quantity']) ?></td>
                <td class="right"><?= number_format($it['item_price'], 2) ?></td>
                <td class="right">
                    <?= number_format($subtotal, 2) ?>
                    <img src="../img/products/<?= htmlspecialchars($it['img']) ?>" 
                         alt="<?= htmlspecialchars($it['name']) ?>" class="popup-img" />
                </td>
            </tr>
        <?php endforeach; ?>
            <tr>
                <td colspan="3" class="right"><strong>Total (RM)</strong></td>
                <td class="right"><strong><?= number_format($order['total'], 2) ?></strong></td>
            </tr>
        </tbody>
    </table>
</div>


<script src="../js/order-confirmation.js"></script>
<?php include '../_foot.php';?>