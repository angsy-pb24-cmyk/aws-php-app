<?php
include '../_base.php';

include '../_head.php';

if (!$_user || $_user->role !== 'Admin') {
    redirect('/');
    exit;
}

define('UPLOAD_DIR', '../img/products/');


if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
}

function generateProductID($_db)
{
    $stmt = $_db->query("SELECT MAX(CAST(SUBSTRING(prodID, 9) AS UNSIGNED)) AS maxNum FROM products");
    $maxID = $stmt->fetch(PDO::FETCH_ASSOC)['maxNum'];
    $next_number = $maxID ? $maxID + 1 : 1;
    return 'CA-PROD-' . str_pad($next_number, 4, '0', STR_PAD_LEFT);
}

$errors = [];
$successMsg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $prodID = $_POST['prodID'] ?? '';
    $prodName = trim($_POST['prodName'] ?? '');
    $prodDesc = trim($_POST['prodDesc'] ?? '');
    $prodPrice = floatval($_POST['prodPrice'] ?? 0);
    $prodImg = $_FILES['prodImg'] ?? null;

    if (empty($prodName)) $errors[] = "Product name is required";
    if (empty($prodDesc)) $errors[] = "Product description is required";
    if ($prodPrice <= 0) $errors[] = "Product price must be greater than 0";

    $isNewProduct = empty($prodID);
    $imageRequired = $isNewProduct || !empty($_FILES['prodImg']['name']);
    $filename = '';

    if ($imageRequired) {
        if ($prodImg && $prodImg['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
            $max_size = 2 * 1024 * 1024;

            if (!in_array($prodImg['type'], $allowed_types)) {
                $errors[] = "Only JPG, JPEG, PNG, and WEBP files are allowed.";
            }

            if ($prodImg['size'] > $max_size) {
                $errors[] = "Image size must be less than 2MB";
            }

            $ext = pathinfo($prodImg['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $ext;
            $target_path = UPLOAD_DIR . $filename;
        } else {
            $errors[] = "Product image is required";
        }
    }

    if (empty($errors)) {
        $stmt = $_db->prepare("SELECT prodID FROM products WHERE prodName = ? AND prodID != ?");
        $stmt->execute([$prodName, $prodID]);
        if ($stmt->rowCount() > 0) {
            $errors[] = "A product with this name already exists";
        }
    }

    if (empty($errors)) {
        if (!$isNewProduct && empty($_FILES['prodImg']['name'])) {
            $stmt = $_db->prepare("SELECT prodImg FROM products WHERE prodID = ?");
            $stmt->execute([$prodID]);
            $filename = $stmt->fetch(PDO::FETCH_ASSOC)['prodImg'];
        }

        $fileMoved = true;
        if ($imageRequired && !empty($_FILES['prodImg']['name'])) {
            $fileMoved = move_uploaded_file($prodImg['tmp_name'], $target_path);
        }

        if ($fileMoved) {
            if ($isNewProduct) {
                $prodID = generateProductID($_db);
                $stmt = $_db->prepare("INSERT INTO products (prodID, prodName, prodDesc, prodPrice, prodImg) VALUES (?, ?, ?, ?, ?)");
                $success = $stmt->execute([$prodID, $prodName, $prodDesc, $prodPrice, $filename]);
            } else {
                if (!empty($_FILES['prodImg']['name'])) {
                    $stmt = $_db->prepare("SELECT prodImg FROM products WHERE prodID = ?");
                    $stmt->execute([$prodID]);
                    $oldImg = $stmt->fetch(PDO::FETCH_ASSOC)['prodImg'];
                    if ($oldImg && file_exists(UPLOAD_DIR . $oldImg)) {
                        unlink(UPLOAD_DIR . $oldImg);
                    }
                }

                $stmt = $_db->prepare("UPDATE products SET prodName = ?, prodDesc = ?, prodPrice = ?, prodImg = ? WHERE prodID = ?");
                $success = $stmt->execute([$prodName, $prodDesc, $prodPrice, $filename, $prodID]);
            }

            if ($success) {
                $successMsg = $isNewProduct ? "Product added successfully!" : "Product updated successfully!";
                redirect('manageProduct.php');
            } else {
                $errors[] = "Error saving product";
            }
        } else {
            $errors[] = "Failed to upload image";
        }
    }
}

// Delete product
if (isset($_GET['delete'])) {
    $prodID = $_GET['delete'];
    $stmt = $_db->prepare("SELECT prodImg FROM products WHERE prodID = ?");
    $stmt->execute([$prodID]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt = $_db->prepare("DELETE FROM products WHERE prodID = ?");
    if ($stmt->execute([$prodID])) {
        if ($product && file_exists(UPLOAD_DIR . $product['prodImg'])) {
            unlink(UPLOAD_DIR . $product['prodImg']);
        }
        $successMsg = "Product deleted successfully!";
        redirect('manageProduct.php');
    } else {
        $errors[] = "Error deleting product";
    }
}

// Fetch all products
$products = [];
$stmt = $_db->query("SELECT * FROM products ORDER BY prodName");
if ($stmt) {
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Product</title>
    <link rel="stylesheet" href="manageProduct.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="manageProduct.js" defer></script>
</head>

<body>
    <h1>Manage Product</h1>

    <?php if (!empty($successMsg)): ?>
        <script>
            alert('<?= addslashes($successMsg); ?>');
        </script>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <script>
            alert('<?= addslashes(implode("\n", $errors)); ?>');
        </script>
    <?php endif; ?>

    <button class="btn-open-modal" onclick="openModal()">Add New Product</button>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td>
                        <img src="<?= UPLOAD_DIR . htmlspecialchars($product['prodImg']); ?>" class="product-img"
                            alt="<?= htmlspecialchars($product['prodName']); ?>">
                    </td>
                    <td><?= htmlspecialchars($product['prodID']); ?></td>
                    <td><?= htmlspecialchars($product['prodName']); ?></td>
                    <td><?= htmlspecialchars($product['prodDesc']); ?></td>
                    <td>RM<?= number_format($product['prodPrice'], 2); ?></td>
                    <td class="action-btns">
                        <button onclick="editProduct('<?= $product['prodID']; ?>')">Edit</button>
                        <button
                            onclick="deleteProduct('<?= $product['prodID']; ?>', '<?= addslashes($product['prodName']); ?>')">Delete</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Product Modal -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle">Add New Product</h2>
            <form action="" method="POST" enctype="multipart/form-data" novalidate autocomplete="off">
                <label for="prodID" title="Required" class="hiddens">Product ID<span class="must">*</span></label>
                <input type="text" name="prodID" id="prodID" class="pHolder hiddens" value="" readonly>
                <input type="hidden" id="isEditing" name="isEditing" value="0">

                <label for="prodName" title="Required">Product Name<span class="must">*</span></label>
                <input type="text" name="prodName" id="prodName" placeholder="Enter Product Name" class="pHolder"
                    required />
                <div class="mustMsg" id="prodNameError"></div>

                <label for="prodDesc" title="Required">Product Description<span class="must">*</span></label>
                <textarea name="prodDesc" id="prodDesc" placeholder="Enter Product Description" class="pHolder"
                    required></textarea>
                <div class="mustMsg" id="prodDescError"></div>

                <label for="prodPrice" title="Required">Product Price<span class="must">*</span></label>
                <input type="number" name="prodPrice" id="prodPrice" placeholder="Enter Product Price" class="pHolder"
                    min="0.01" step="0.01" required />
                <div class="mustMsg" id="prodPriceError"></div>

                <label for="prodImg" title="Required">Product Image<span class="must">*</span></label>
                <input type="file" name="prodImg" id="prodImg" accept="image/*" class="pHolder" required />
                <div class="mustMsg" id="prodImgError"></div>

                <p>Product's Image Preview</p>
                <img id="imgPreview" src="" alt="Image Preview" />
                <p id="npAvailable">No preview image available</p>

                <div class="form-actions">
                    <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn-submit">Save Product</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const products = <?= json_encode($products); ?>;

        // Edit product
        let isEditing = false;

        function editProduct(prodID) {
            const product = products.find((p) => p.prodID === prodID);

            if (product) {
                isEditing = true;
                $("#modalTitle").text("Edit Product");
                $("#prodID").val(product.prodID);
                $(".hiddens").show();
                $("#isEditing").val("1");
                $("#prodName").val(product.prodName);
                $("#prodDesc").val(product.prodDesc);
                $("#prodPrice").val(product.prodPrice);

                // Show current image
                $("#imgPreview").attr("src", "<?= UPLOAD_DIR; ?>" + product.prodImg).show();
                $("#npAvailable").hide();

                // Clear any file input
                $("#prodImg").val('');
                $("#prodImg").removeAttr('required');

                // Update validation state
                $("#prodName, #prodDesc, #prodPrice").addClass("success");

                $("#productModal").show();
            }
        }
    </script>
</body>

</html>