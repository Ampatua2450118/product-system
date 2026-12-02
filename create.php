<?php
require_once 'config.php';

$errors = [];
$product_name = '';
$category = '';
$price = '';
$stock = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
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
        $stmt = $pdo->prepare('INSERT INTO products (product_name, category, price, stock) VALUES (:product_name, :category, :price, :stock)');
        $stmt->execute([':product_name' => $product_name, ':category' => $category, ':price' => $price, ':stock' => $stock]);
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
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add Product</h1>

    <?php if (count($errors) > 0) { ?>
        <ul>
            <?php foreach ($errors as $error) { ?>
                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php } ?>
        </ul>
    <?php } ?>

    <!-- novalidate lets PHP do the checking, so you can test invalid values -->
    <form method="post" action="create.php" novalidate>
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
        <p><button type="submit">Save</button> <a href="index.php">Cancel</a></p>
    </form>
</body>
</html>
