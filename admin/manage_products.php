<?php
include '../includes/db.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// DELETE PRODUCT
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manage.php?msg=deleted");
    exit();
}

// UPDATE PRODUCT
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    // If image is updated
    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        $target = "../images/" . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);

        $stmt = $conn->prepare("UPDATE products SET name=?, price=?, description=?, image=? WHERE id=?");
        $stmt->execute([$name, $price, $description, $image, $id]);
    } else {
        $stmt = $conn->prepare("UPDATE products SET name=?, price=?, description=? WHERE id=?");
        $stmt->execute([$name, $price, $description, $id]);
    }

    header("Location: manage.php?msg=updated");
    exit();
}

// FETCH PRODUCTS
$stmt = $conn->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fa;
        }
        .container {
            width: 90%;
            margin: 30px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
        }
        th {
            background: #28a745;
            color: #fff;
        }
        td img { width: 60px; }
        .actions a, .actions button {
            margin: 2px;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
            border: none;
            cursor: pointer;
        }
        .edit-btn { background: #007bff; color: #fff; }
        .delete-btn { background: #dc3545; color: #fff; }
        .save-btn { background: #28a745; color: #fff; }
        .cancel-btn { background: #6c757d; color: #fff; }
    </style>
</head>
<body>
<div class="container">
    <h2>Manage Products</h2>

    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Price</th><th>Description</th><th>Image</th><th>Actions</th>
        </tr>
        <?php foreach ($products as $product) : ?>
            <tr>
                <form method="post" enctype="multipart/form-data">
                    <td><?= $product['id']; ?>
                        <input type="hidden" name="id" value="<?= $product['id']; ?>">
                    </td>
                    <td><input type="text" name="name" value="<?= htmlspecialchars($product['name']); ?>"></td>
                    <td><input type="text" name="price" value="<?= $product['price']; ?>"></td>
                    <td><input type="text" name="description" value="<?= htmlspecialchars($product['description']); ?>"></td>
                    <td>
                        <img src="../images/<?= htmlspecialchars($product['image']); ?>" alt="Product">
                        <br><input type="file" name="image">
                    </td>
                    <td class="actions">
                        <button type="submit" name="update" class="save-btn">Save</button>
                        <a href="manage.php?delete=<?= $product['id']; ?>" class="delete-btn" onclick="return confirm('Delete this product?');">Delete</a>
                    </td>
                </form>
            </tr>
        <?php endforeach; ?>
    </table>

    <a href="dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
