<?php
require 'db/connection.php';

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare(
        "UPDATE products SET name=?, price=?, stock=?, description=? WHERE id=?"
    );
    $stmt->bind_param(
        "sdisi",
        $_POST['name'],
        $_POST['price'],
        $_POST['stock'],
        $_POST['description'],
        $id
    );
    $stmt->execute();
    header("Location: index.php");
    exit;
}
?>

<h2>Edit Produk</h2>

<form method="POST">
    Nama: <br>
    <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>"><br><br>

    Harga: <br>
    <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>"><br><br>

    Stok: <br>
    <input type="number" name="stock" value="<?= $product['stock'] ?>"><br><br>

    Deskripsi: <br>
    <textarea name="description"><?= htmlspecialchars($product['description']) ?></textarea><br><br>

    <button type="submit">Update</button>
</form>
