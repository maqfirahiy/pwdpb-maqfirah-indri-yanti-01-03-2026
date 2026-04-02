<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['batal'])){
    header("Location: tiket.php");
    exit;
}

$total = 0;
$harga = 0;

if(isset($_POST['pesan'])){
    $nama = $_POST['nama'];
    $maskapai = $_POST['maskapai'];
    $kelas = $_POST['kelas'];
    $jumlah = $_POST['jumlah'];

    $data = [
        "Garuda" => ["Eksekutif"=>1500000, "Bisnis"=>900000, "Ekonomi"=>500000],
        "Merpati" => ["Eksekutif"=>1200000, "Bisnis"=>800000, "Ekonomi"=>400000],
        "Batavia" => ["Eksekutif"=>1000000, "Bisnis"=>700000, "Ekonomi"=>300000],
    ];

    $harga = $data[$maskapai][$kelas];
    $total = $harga * $jumlah;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Pemesanan Tiket</title>
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #88adb1, #124e70);
    padding: 20px;
}

.container {
    background: white;
    padding: 25px;
    border-radius: 15px;
    max-width: 500px;
    margin: auto;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

input, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 8px;
    border: 1px solid #ddd;
}

button {
    padding: 10px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

.pesan {
    background: #00c9a7;
    color: white;
}

.batal {
    background: #ff4d6d;
    color: white;
}

/* CARD HASIL */
.card {
    margin-top: 20px;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #ddd;
    background: #fff;
}

.card-header {
    background: #2c3e50;
    color: white;
    padding: 12px;
    text-align: center;
    font-weight: bold;
    letter-spacing: 1px;
}

.card-body {
    padding: 15px;
}

.row {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
    border-bottom: 1px solid #eee;
}

.row span {
    color: #555;
}

.total {
    margin-top: 15px;
    font-size: 16px;
    font-weight: bold;
    display: flex;
    justify-content: space-between;
    color: #2c3e50;
}
</style>
</head>
<body>

<div class="container">
<h2>Pemesanan Tiket</h2>

<form method="POST">
    <input type="text" name="nama" placeholder="Nama" required>

    <select name="maskapai">
        <option>Garuda</option>
        <option>Merpati</option>
        <option>Batavia</option>
    </select>

    <select name="kelas">
        <option>Eksekutif</option>
        <option>Bisnis</option>
        <option>Ekonomi</option>
    </select>

    <input type="number" name="jumlah" placeholder="Jumlah Tiket" required>

    <button class="pesan" name="pesan">Pesan</button>
    <button class="batal" name="batal">Batalkan</button>
</form>

<?php if($total > 0): ?>
<div class="card">
    <div class="card-header">
        DETAIL PEMESANAN
    </div>

    <div class="card-body">
        <div class="row">
            <span>Nama</span>
            <b><?= $nama ?></b>
        </div>

        <div class="row">
            <span>Maskapai</span>
            <b><?= $maskapai ?></b>
        </div>

        <div class="row">
            <span>Kelas</span>
            <b><?= $kelas ?></b>
        </div>

        <div class="row">
            <span>Jumlah Tiket</span>
            <b><?= $jumlah ?></b>
        </div>

        <div class="row">
            <span>Harga per Tiket</span>
            <b>Rp <?= number_format($harga,0,',','.') ?></b>
        </div>

        <hr>

        <div class="total">
            Total Bayar
            <span>Rp <?= number_format($total,0,',','.') ?></span>
        </div>
    </div>
</div>
<?php endif; ?>

</div>

</body>
</html>