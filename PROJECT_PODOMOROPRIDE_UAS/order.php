<?php
session_start();
$menu = isset($_SESSION['menu']) ? $_SESSION['menu'] : [];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Makanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            overflow: hidden;
        }
        .cards {
            float: left;
            width: calc(100% - 270px);
        }
        .card {
            width: 200px;
            border: 1px solid #ddd;
            margin: 10px;
            padding: 10px;
            float: left;
            text-align: center;
        }
        .sidebar {
            float: right;
            width: 250px;
            border-left: 2px solid #333;
            padding-left: 10px;
        }
        img {
            max-width: 100%;
            height: auto;
        }
        button:disabled {
            background: #ccc;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<h2>Menu Makanan</h2>
<div class="container">
    <div class="cards">
        <?php foreach ($menu as $index => $item) { ?>
            <div class="card">
                <img src="<?php echo htmlspecialchars($item['url']); ?>" alt="Foto">
                <h3><?php echo htmlspecialchars($item['nama']); ?></h3>
                <p>Harga: Rp <?php echo number_format($item['harga']); ?></p>
                <button class="pilih"
                    data-index="<?php echo $index; ?>"
                    data-nama="<?php echo htmlspecialchars($item['nama']); ?>"
                    data-harga="<?php echo $item['harga']; ?>">Pilih</button>
            </div>
        <?php } ?>
    </div>

    <div class="sidebar">
        <h3>Pesanan Anda</h3>
        <div id="listPesanan"></div>
        <hr>
        <p><strong>Total: Rp <span id="totalHarga">0</span></strong></p>
    </div>
</div>

<script>
$(document).ready(function(){
    let total = 0;
    $(".pilih").click(function(){
        let nama = $(this).data("nama");
        let harga = parseInt($(this).data("harga"));
        total += harga;

        $("#listPesanan").append("<p>" + nama + " - Rp " + harga.toLocaleString() + "</p>");
        $("#totalHarga").text(total.toLocaleString());

        $(this).prop("disabled", true);
    });
});
</script>

</body>
</html>
