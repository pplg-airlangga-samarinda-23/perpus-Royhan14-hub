<?php
include __DIR__ . '/../koneksi.php';

/* ======================
   VALIDASI ID
====================== */
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

/* ======================
   AMBIL DATA BUKU
====================== */
$sql = "SELECT * FROM buku WHERE id = ?";
$result = $koneksi->execute_query($sql, [$id]);
$book = $result->fetch_assoc();

if (!$book) {
    echo "Data buku tidak ditemukan!";
    exit;
}

/* ======================
   PROSES UPDATE
====================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $stok = $_POST['stok'];

    $sql = "UPDATE buku SET judul = ?, pengarang = ?, stok = ? WHERE id = ?";
    $update = $koneksi->execute_query($sql, [$judul, $pengarang, $stok, $id]);

    if ($update) {
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
</head>
<body>

<h1>Edit Buku</h1>

<form method="post">
    <p>
        <label>Judul</label><br>
        <input type="text" name="judul" value="<?= htmlspecialchars($book['judul']) ?>" required>
    </p>

    <p>
        <label>Pengarang</label><br>
        <input type="text" name="pengarang" value="<?= htmlspecialchars($book['pengarang']) ?>" required>
    </p>

    <p>
        <label>Stok</label><br>
        <input type="number" name="stok" value="<?= $book['stok'] ?>" required>
    </p>

    <button type="submit">Update</button>
    <a href="index.php">Batal</a>
</form>

</body>
</html>
