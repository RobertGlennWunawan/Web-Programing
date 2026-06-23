<?php
session_start();
if (!isset($_SESSION['menu'])) {
    $_SESSION['menu'] = [];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $url = $_POST['url'];

    $_SESSION['menu'][] = [
        'kode' => $kode,
        'nama' => $nama,
        'harga' => $harga,
        'url' => $url
    ];

    // Redirect supaya POST tidak tersimpan ulang
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Menu Makanan</title>
</head>
<body>
    <h2>Tambah Menu Makanan</h2>
    <form method="POST">
        <label>Kode Makanan:</label><br>
        <input type="text" name="kode" required><br><br>

        <label>Nama Makanan:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Harga Makanan:</label><br>
        <input type="number" name="harga" required><br><br>

        <label>URL Foto Makanan:</label><br>
        <input type="text" name="url" required><br><br>

        <button type="submit">Submit</button>
    </form>

    <br>
    <a href="order.php">Lihat dan Order Makanan</a>
</body>
</html>
