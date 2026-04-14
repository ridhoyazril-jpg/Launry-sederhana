<?php
$nama = $_POST['nama'];
$telepon = $_POST['telepon'];
$email = $_POST['email'];
$alamat = $_POST['alamat'];

$layanan = $_POST['layanan'];
$jumlah = $_POST['jumlah'];

$tgl_masuk = $_POST['tgl_masuk'];
$tgl_ambil = $_POST['tgl_ambil'];

$catatan = $_POST['catatan'];

$pewangiList = isset($_POST['pewangi']) ? $_POST['pewangi'] : [];
$pewangi = count($pewangiList) * 2000;

$setrika = $_POST['setrika'];
$antar = $_POST['antar'];
$express = $_POST['express'];

$metode = $_POST['metode'];

$bayar_tunai = isset($_POST['bayar_tunai']) && $_POST['bayar_tunai'] !== "" 
    ? (int)$_POST['bayar_tunai'] 
    : 0;

$no_ewallet = isset($_POST['no_ewallet']) ? $_POST['no_ewallet'] : "";

$bukti_nama = "";
if(isset($_FILES['bukti']) && $_FILES['bukti']['error'] == 0){
    if(!is_dir("upload")){
        mkdir("upload");
    }
    $bukti_nama = "upload/" . $_FILES['bukti']['name'];
    move_uploaded_file($_FILES['bukti']['tmp_name'], $bukti_nama);
}

$total = ($layanan + $pewangi + $setrika + $express) * $jumlah + $antar;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Struk Pesanan</title>
    <link rel="stylesheet" href="laun.css">
</head>
<body>
<div class="container">

<h2 style="text-align:center;">STRUK PESANAN</h2>

<div class="struk">

<p><b>Nama</b> : <?= $nama ?></p>
<p><b>Telepon</b> : <?= $telepon ?></p>

<hr>

<p><b>Layanan</b> : Rp <?= number_format($layanan,0,',','.') ?></p>
<p><b>Jumlah</b> : <?= $jumlah ?></p>

<p><b>Pewangi</b> : <?= empty($pewangiList) ? "Tidak ada" : implode(", ", $pewangiList) ?></p>
<p><b>Setrika</b> : <?= $setrika == 5000 ? "Ya" : "Tidak" ?></p>
<p><b>Pengiriman</b> : <?= $antar == 5000 ? "Antar" : "Ambil" ?></p>
<p><b>Express</b> : <?= $express == 7000 ? "Ya (1 Hari)" : "Tidak" ?></p>

<hr>

<p><b>Pembayaran</b> : <?= $metode ?></p>

<?php if($metode == "Tunai / Cash"): ?>

    <p><b>Bayar</b> : Rp <?= number_format($bayar_tunai,0,',','.') ?></p>

    <?php if($bayar_tunai < $total): ?>
        <p style="color:red;"><b>Uang kurang!</b></p>
    <?php else: ?>
        <p><b>Kembalian</b> : Rp <?= number_format($bayar_tunai - $total,0,',','.') ?></p>
    <?php endif; ?>

<?php elseif($metode == "E-Wallet"): ?>

    <p><b>No E-Wallet</b> : <?= $no_ewallet ?></p>

    <?php if($bukti_nama != ""): ?>
        <p><b>Bukti Bayar:</b></p>
        <img src="<?= $bukti_nama ?>" width="150">
    <?php endif; ?>

<?php elseif($metode == "QRIS"): ?>

    <p><b>Scan QR:</b></p>
    <img src="qris.png" width="200">

<?php elseif($metode == "Transfer"): ?>

    <p><b>Transfer ke:</b> 123456789 (BCA)</p>

<?php endif; ?>

<div class="total">
    Total : Rp <?= number_format($total,0,',','.') ?>
</div>

</div>

<div class="box-kembali">
    <a href="./index.html">
        <button type="button" class="btn-kembali">Kembali ke Halaman Utama</button>
    </a>
</div>

</div>
</body>
</html>