<?php
require_once 'config.php';

$stmt = $pdo->query('SELECT id, product_name, category, price, stock FROM products ORDER BY id DESC');
$records = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Information System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Product Information System</h1>

    <p><a class="btn" href="create.php">Add New</a></p>

    <?php if (count($records) == 0) { ?>
        <p>No records found.</p>
    <?php } else { ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($records as $record) { ?>
            <tr>
                <td><?php echo htmlspecialchars($record['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($record['product_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($record['category'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo number_format($record['price'], 2); ?></td>
                <td><?php echo htmlspecialchars($record['stock'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td>
                    <a href="view.php?id=<?php echo (int) $record['id']; ?>">View</a> |
                    <a href="edit.php?id=<?php echo (int) $record['id']; ?>">Edit</a> |
                    <a href="delete.php?id=<?php echo (int) $record['id']; ?>">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    <?php } ?>
</body>
</html>
