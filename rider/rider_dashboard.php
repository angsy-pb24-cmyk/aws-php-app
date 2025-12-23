<?php
include '../_base.php';

// Update order status if form submitted
if (isset($_POST['order_id'], $_POST['status'])) {
    $stmt = $_db->prepare(
        'UPDATE orders SET delivery_status = ? WHERE id = ?'
    );
    $stmt->execute([$_POST['status'], $_POST['order_id']]);
    temp('success', 'Order marked as delivered.');
    redirect('/rider/rider_dashboard.php');
}

// Fetch ALL pending delivery orders
$stmt = $_db->prepare(
    "SELECT o.*
     FROM orders o
     WHERE o.delivery_status = 'Pending'
     ORDER BY o.order_date DESC"
);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$_title = 'Rider Dashboard';
include '../_head.php';
?>

<h2>Rider Dashboard</h2>

<?php if (empty($orders)): ?>
    <p>No pending delivery orders.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Order Date</th>
                <th>Total Amount</th>
                <th>Delivery Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= htmlspecialchars($order['id']) ?></td>
                    <td><?= htmlspecialchars($order['order_date']) ?></td>
                    <td>RM <?= number_format($order['total'], 2) ?></td>
                    <td><?= htmlspecialchars($order['delivery_status']) ?></td>
                    <td>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <input type="hidden" name="status" value="Delivered">
                            <button type="submit" class="btn-checkout">
                                Mark as Delivered
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include '../_foot.php'; ?>
