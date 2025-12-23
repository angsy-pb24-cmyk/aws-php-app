<?php
include '../_base.php';

// Ensure the user is logged in and is a member
if (!is_logged_in() || $_user->role !== 'Member') {
    temp('error', 'You must be logged in as a member to view your order history.');
    redirect('/login.php');
}

// Get orders for the logged-in member
$orders = $_db->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC');
$orders->execute([$_user->id]);
$orders = $orders->fetchAll(PDO::FETCH_ASSOC);

$_title = 'Order History';
include '../_head.php';
?>

<h2>Order History</h2>

<?php if (empty($orders)): ?>
    <p>You have not placed any orders yet.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Order Date</th>
                <th>Total Amount</th>
                <th>Delivery Status</th> <!-- Changed -->
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= htmlspecialchars($order['id']) ?></td>
                    <td><?= htmlspecialchars($order['order_date']) ?></td>
                    <td>RM <?= number_format($order['total'], 2) ?></td>
                    <td><?= htmlspecialchars($order['delivery_status']) ?></td> <!-- Changed -->
                    <td>
                        <a href="/order/confirmation.php?order_id=<?= htmlspecialchars($order['id']) ?>">View Details</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>


<?php include '../_foot.php'; ?>
