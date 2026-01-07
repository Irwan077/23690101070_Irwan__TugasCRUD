<?php
require 'db/connection.php';

$search = $_GET['search'] ?? '';

$sql = "SELECT * FROM products WHERE name LIKE ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error); // <-- ini akan menampilkan error MySQL sebenarnya
}

$keyword = "%$search%";
$stmt->bind_param("s", $keyword);
$stmt->execute();
$result = $stmt->get_result();

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory System</title>
</head>
<body>

<h2>Daftar Produk</h2>

<form method="GET">
    <input type="text" name="search" placeholder="Cari produk..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Cari</button>
</form>

<a href="create.php">+ Tambah Produk</a>

<table border="1" cellpadding="8" cellspacing="0">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php $no = 1; ?>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['price']) ?></td>
    <td><?= htmlspecialchars($row['stock']) ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
        <a href="delete.php?id=<?= $row['id'] ?>"
           onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
    </td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>
