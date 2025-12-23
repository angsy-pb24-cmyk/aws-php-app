<?php
include '../_base.php';

// Define the remove_item_from_cart function
function remove_item_from_cart($prodID) {
    $cart = get_cart(); // Get the current cart
    if (isset($cart[$prodID])) {
        unset($cart[$prodID]); // Remove the item from the cart
        set_cart($cart); // Update the cart session or database
    }
}

// Handle form submission
if (is_post()) {
    $btn = req('btn');
    
    // Handle "clear" button to clear the entire cart
    if ($btn === 'clear') {
        set_cart(); // Clear cart
        redirect('?');
    }

    // Handle updating the quantity of items
    $prodID = req('prodID');
    $unit = req('unit');
    update_cart($prodID, (int)$unit); // Update the cart
    redirect();
}

$_title = 'Shopping Cart';
include '../_head.php';
?>



<h2>Shopping Cart</h2>

<?php
$cart = get_cart();
$total = 0;
$count = 0;

if (empty($cart)) {
    echo "<p>Your cart is empty.</p>";
} else {
    echo '<table class="table">';
    echo '<tr><th>ID</th><th>Name</th><th>Price (RM)</th><th>Quantity</th><th>Subtotal (RM)</th><th>Action</th></tr>';

    $stm = $_db->prepare('SELECT * FROM products WHERE prodID = ?');

    foreach ($cart as $prodID => $qty) {
        $stm->execute([$prodID]);
        $product = $stm->fetch(PDO::FETCH_ASSOC);

        if (!$product) continue;

        $subtotal = $product['prodPrice'] * $qty;
        $total += $subtotal;
        $count += $qty;

        echo '<tr>';
        echo '<td>' . htmlspecialchars($product['prodID']) . '</td>';
        echo '<td>' . htmlspecialchars($product['prodName']) . '</td>';
        echo '<td class="right">' . number_format($product['prodPrice'], 2) . '</td>';
        echo '<td>
                <form method="post" style="display:inline">
                    <input type="hidden" name="prodID" value="' . $product['prodID'] . '">
                    <select name="unit" onchange="this.form.submit()">
                        ';

        // Generate quantity options
        for ($i = 1; $i <= 10; $i++) {
            $selected = ($i == $qty) ? 'selected' : '';
            echo "<option value=\"$i\" $selected>$i</option>";
        }

        echo '      </select>
                </form>
              </td>';
        echo '<td class="right">' . number_format($subtotal, 2) . '</td>';

        // Remove button
        echo '<td>
                <form method="post" style="display:inline">
                    <input type="hidden" name="prodID" value="' . $product['prodID'] . '">
                    <input type="hidden" name="btn" value="remove">
                    <button type="submit">Remove</button>
                </form>
              </td>';
        echo '</tr>';
    }

    echo '<tr>';
    echo '<th colspan="3">Total</th>';
    echo '<th class="right">' . $count . '</th>';
    echo '<th class="right">' . number_format($total, 2) . '</th>';
    echo '<th></th>';
    echo '</tr>';
    echo '</table>';
}
?>

<p>
<?php if ($cart): ?>
    <form method="post" style="display:inline">
        <input type="hidden" name="btn" value="clear">
        <button type="submit" class="btn-clear">Clear Cart</button>
    </form>

    <?php if ($_user?->role == 'Member'): ?>
        <a href="checkout.php" class="btn-checkout">Checkout</a>
    <?php else: ?>
        Please <a href="/login.php">login</a> as a member to checkout.
    <?php endif ?>
<?php endif ?>

</p>

<?php include '../_foot.php'; ?>

