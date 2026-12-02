<?php
require_once 'config.php';

// The ID comes from the hidden field (POST) or from the link (GET)
$id = 0;
if (isset($_POST['id']) && ctype_digit($_POST['id'])) {
    $id = (int) $_POST['id'];
} elseif (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $id = (int) $_GET['id'];
}

$record = false;
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT id, product_name, category, price, stock FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

$errors = [];
$product_name = '';
$category = '';
$price = '';
$stock = '';
if ($record) {
    $product_name = $record['product_name'];
    $category = $record['category'];
    $price = $record['price'];
    $stock = $record['stock'];
}

if ($record && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = trim($_POST['product_name']);
    $category = trim($_POST['category']);
    $price = trim($_POST['price']);
    $stock = trim($_POST['stock']);

    if ($product_name == '' || strlen($product_name) > 100) {
        $errors[] = 'Product Name is required (maximum 100 characters).';
    }
    if ($category == '' || strlen($category) > 50) {
        $errors[] = 'Category is required (maximum 50 characters).';
    }
    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $price)) {
        $errors[] = 'Price must be a number from 0 to 99999999.99 with at most two decimal places.';
    }
    if (!ctype_digit($stock) || $stock > 2147483647) {
        $errors[] = 'Stock must be a whole number, 0 or more.';
    }

    if (count($errors) == 0) {
        $stmt = $pdo->prepare('UPDATE products SET product_name = :product_name, category = :category, price = :price, stock = :stock WHERE id = :id');
        $stmt->execute([':product_name' => $product_name, ':category' => $category, ':price' => $price, ':stock' => $stock, ':id' => $id]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit Product</h1>

    <?php if (!$record) { ?>
        <p>Record not found</p>
        <p><a href="index.php">Back</a></p>
    <?php } else { ?>
        <?php if (count($errors) > 0) { ?>
            <ul>
                <?php foreach ($errors as $error) { ?>
                    <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php } ?>
            </ul>
        <?php } ?>
        <form method="post" action="edit.php" novalidate>
            <input type="hidden" name="id" value="<?php echo (int) $record['id']; ?>">
            <p>
                <label>Product Name:
                    <input type="text" name="product_name" maxlength="100" required value="<?php echo htmlspecialchars($product_name, ENT_QUOTES, 'UTF-8'); ?>">
                </label>
            </p>
            <p>
                <label>Category:
                    <input type="text" name="category" maxlength="50" required value="<?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>">
                </label>
            </p>
            <p>
                <label>Price:
                    <input type="number" name="price" min="0" step="0.01" required value="<?php echo htmlspecialchars($price, ENT_QUOTES, 'UTF-8'); ?>">
                </label>
            </p>
            <p>
                <label>Stock:
                    <input type="number" name="stock" min="0" step="1" required value="<?php echo htmlspecialchars($stock, ENT_QUOTES, 'UTF-8'); ?>">
                </label>
            </p>
            <p><button type="submit">Update</button> <a href="index.php">Cancel</a></p>
        </form>
    <?php } ?>
</body>
</html>
