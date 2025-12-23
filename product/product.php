<?php
include '../_base.php';

include '../_head.php';
// Pagination
$limit = 8;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$start = ($page - 1) * $limit;

// Search functionality
$search = $_GET['search'] ?? '';
$searchCondition = '';
$searchParams = [];

if ($search !== '') {
    $searchCondition = "WHERE prodName OR prodID LIKE :search";
    $searchParams[':search'] = '%' . $search . '%';
}

// Fetch products with pagination
$sql = "SELECT * FROM products $searchCondition ORDER BY prodName ASC LIMIT :start, :limit";
$stmt = $_db->prepare($sql);

// Bind values
foreach ($searchParams as $key => $value) {
    $stmt->bindValue($key, $value, PDO::PARAM_STR);
}
$stmt->bindValue(':start', $start, PDO::PARAM_INT);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);

$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get total number of products for pagination
$countSql = "SELECT COUNT(*) as total FROM products $searchCondition";
$countStmt = $_db->prepare($countSql);
foreach ($searchParams as $key => $value) {
    $countStmt->bindValue($key, $value, PDO::PARAM_STR);
}
$countStmt->execute();
$totalProducts = $countStmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
$totalPages = ceil($totalProducts / $limit);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="product.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="product.js"></script>
</head>

<body>
    <div class="mainContainer">
        <h1 class="heading">🛍️ Welcome to Our Shop!</h1>
        

        <?php if (empty($products)): ?>
            <div class="noResults">
                <i class="fas fa-search"></i>
                <h3>No products found</h3>
                <p>Try adjusting your search or filter to find what you're looking for.</p>
            </div>
        <?php else: ?>
            <div class="productList">
                <?php foreach ($products as $product): ?>
                    <div class="productCard">
                        <div class="productImgContainer">
                            <img src="../img/products/<?= htmlspecialchars($product['prodImg']); ?>"
                                alt="<?= htmlspecialchars($product['prodName']); ?>" class="productImg">
                            <div class="productOverlay">
                                <button class="quickViewBtn" onclick="location.href='productDetails.php?prodID=<?= $product['prodID']; ?>'">
                                    Quick View
                                </button>
                            </div>
                        </div>
                        <h3><?= htmlspecialchars($product['prodName']); ?></h3>
                        <p class="productID"><?= htmlspecialchars($product['prodID']); ?></p>
                        <p class="price">RM<?= number_format($product['prodPrice'], 2); ?></p>
                        <div class="productActions">
    <form action="../add_to_cart.php" method="post" style="display:inline;">
        <input type="hidden" name="prodID" value="<?= htmlspecialchars($product['prodID']) ?>">
        <button type="submit" class="addToCartBtn">
            <i class="fas fa-shopping-cart"></i> Add to Cart
        </button>
    </form>
</div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination Links -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="product.php?page=<?= $page - 1; ?>&search=<?= urlencode($search); ?>" class="paginationArrow">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    <?php endif; ?>

                    <?php
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);

                    if ($startPage > 1) {
                        echo '<a href="product.php?page=1&search=' . urlencode($search) . '">1</a>';
                        if ($startPage > 2) echo '<span class="paginationDots">...</span>';
                    }

                    for ($i = $startPage; $i <= $endPage; $i++): ?>
                        <a href="product.php?page=<?= $i; ?>&search=<?= urlencode($search); ?>"
                            class="<?= ($i == $page) ? 'active' : ''; ?>">
                            <?= $i; ?>
                        </a>
                    <?php endfor;

                    if ($endPage < $totalPages) {
                        if ($endPage < $totalPages - 1) echo '<span class="paginationDots">...</span>';
                        echo '<a href="product.php?page=' . $totalPages . '&search=' . urlencode($search) . '">' . $totalPages . '</a>';
                    }
                    ?>

                    <?php if ($page < $totalPages): ?>
                        <a href="product.php?page=<?= $page + 1; ?>&search=<?= urlencode($search); ?>" class="paginationArrow">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>

</html>