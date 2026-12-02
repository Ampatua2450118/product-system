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
    $stmt = $pdo->prepare('SELECT id, product_name, category FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

// Delete only after the confirmation form is submitted (POST)
if ($record && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Delete Product</h1>

    <?php if (!$record) { ?>
        <p>Record not found</p>
        <p><a href="index.php">Back</a></p>
    <?php } else { ?>
        <p>Are you sure you want to delete this product?</p>
        <p><strong><?php echo htmlspecialchars($record['product_name'], ENT_QUOTES, 'UTF-8'); ?></strong> - <?php echo htmlspecialchars($record['category'], ENT_QUOTES, 'UTF-8'); ?></p>

        <form method="post" action="delete.php">
            <input type="hidden" name="id" value="<?php echo (int) $record['id']; ?>">
            <button type="submit">Confirm Delete</button>
            <a href="index.php">Cancel</a>
        </form>
    <?php } ?>
</body>
</html>
