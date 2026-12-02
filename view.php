<?php
require_once 'config.php';

// Read the ID from the link and make sure it is a positive integer
$id = 0;
if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $id = (int) $_GET['id'];
}

$record = false;
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT id, product_name, category, price, stock FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Product Details</h1>

    <?php if (!$record) { ?>
        <p>Record not found</p>
        <p><a href="index.php">Back</a></p>
    <?php } else { ?>
        <table>
            <tr><th>ID</th><td><?php echo htmlspecialchars($record['id'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><th>Product Name</th><td><?php echo htmlspecialchars($record['product_name'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><th>Category</th><td><?php echo htmlspecialchars($record['category'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><th>Price</th><td><?php echo number_format($record['price'], 2); ?></td></tr>
            <tr><th>Stock</th><td><?php echo htmlspecialchars($record['stock'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
        </table>

        <p><a href="index.php">Back</a></p>
    <?php } ?>
</body>
</html>
