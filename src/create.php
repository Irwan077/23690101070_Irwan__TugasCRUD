<?php
require 'db/connection.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $description = $_POST['description'];

    if ($name === '' || !is_numeric($price) || $price <= 0) {
        $error = "Nama wajib diisi & harga harus angka positif";
    } else {

        $stmt = $conn->prepare(
        "INSERT INTO products (name, price, stock, description) VALUES (?, ?, ?, ?)"
    );

        if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

        $stmt->bind_param("sdis", $name, $price, $stock, $description);
        $stmt->execute();


    }
}
?>

<h2>Tambah Produk</h2>
<p style="color:red"><?= $error ?></p>

<form method="POST">
    Nama: <br>
    <input type="text" name="name"><br><br>

    Harga: <br>
    <input type="number" step="0.01" name="price"><br><br>

    Stok: <br>
    <input type="number" name="stock" value="0"><br><br>

    Deskripsi: <br>
    <textarea name="description"></textarea><br><br>

    <button type="submit">Simpan</button>
</form>
