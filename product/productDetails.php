<?php
include '../_base.php';


$prodID = $_GET['prodID'] ?? null;

if (!$prodID) {
    redirect("product.php");
}

// Fetch the product from database
$stmt = $_db->prepare("SELECT * FROM products WHERE prodID = ?");
$stmt->execute([$prodID]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    redirect("product.php");
}

// Fetch related products
$relatedStmt = $_db->prepare("SELECT * FROM products WHERE prodID != ? LIMIT 4");
$relatedStmt->execute([$prodID]);
$relatedProducts = $relatedStmt->fetchAll(PDO::FETCH_ASSOC);
include '../_head.php';
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['prodName']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="product.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="product.js"></script>
</head>

<body>
    <div class="productDetailContainer">
        <div class="productDetailGrid">
            <div class="productGallery">
                <div class="mainImage">
                    <img src="../img/products/<?= htmlspecialchars($product['prodImg']); ?>"
                         alt="<?= htmlspecialchars($product['prodName']); ?>">
                </div>
            </div>

            <div class="productInfo">
                <h1><?= htmlspecialchars($product['prodName']); ?></h1>

                <p class="productIDs"><?= htmlspecialchars($product['prodID']); ?></p>

                <div class="pricesContainer">
                    <span class="price">RM<?= number_format($product['prodPrice'], 2); ?></span>
                </div>

                <div class="productDescription">
                    <p><?= nl2br(htmlspecialchars($product['prodDesc'])); ?></p>
                </div>

                <div class="productActions">
                    <div class="quantitySelector">
                        <button class="quantityBtn minus"><i class="fas fa-minus"></i></button>
                        <input type="number" value="1" min="1" max="10" class="quantityInput" readonly>
                        <button class="quantityBtn plus"><i class="fas fa-plus"></i></button>
                    </div>

                    <form action="../add_to_cart.php" method="post" class="add-to-cart-form">
                      <input type="hidden" name="prodID" value="<?= htmlspecialchars($product['prodID']) ?>">
                     <button type="submit" class="addToCartBtn">
                     <i class="fas fa-shopping-cart"></i> Add to Cart
                     </button>
                     </form>


                     <form action="../order/buy_now.php" method="get" style="display:inline;">
            <input type="hidden" name="prodID" value="<?= htmlspecialchars($product['prodID']); ?>">
            <button type="submit" class="buyNowBtn">
               <i class="fas fa-bolt"></i> Buy Now
            </button>
            </form>

                </div>
            </div>
        </div>
    </div>
</body>

</html>
