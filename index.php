<?php
require_once 'Menu.php';
require_once 'Pesanan.php';

$daftarMenu = [
    new Menu("Nasi Goreng", 15000),
    new Menu("Mie Ayam", 12000),
    new Menu("Es Teh", 5000),
    new Menu("Ayam Geprek", 18000),
];

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

$daftarJenis = ["ditempat" => "Makan di tempat", "bungkus" => "Bungkus", "antar" => "Antar"];

$error = "";
$pesanan = null;
$nama = "";
$id = 0;
$jumlah = 1;
$jenis = "ditempat";
$bayar = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama   = trim($_POST["nama"]);
    $id     = (int) $_POST["menu"];
    $jumlah = (int) $_POST["jumlah"];
    $jenis  = $_POST["jenis"];
    $bayar  = (int) $_POST["bayar"];

    if ($nama == "") {
        $error = "Nama wajib diisi.";
    } elseif (!isset($daftarMenu[$id])) {
        $error = "Menu tidak valid.";
    } elseif ($jumlah < 1) {
        $error = "Jumlah minimal 1.";
    } elseif (!isset($daftarJenis[$jenis])) {
        $error = "Jenis pesanan tidak valid.";
    } else {
        $pesanan = new Pesanan($daftarMenu[$id], $jumlah, $jenis);
        if ($bayar < $pesanan->getTotal()) {
            $error = "Uang kurang. Total pesanan " . rupiah($pesanan->getTotal()) . ".";
            $pesanan = null;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pemesanan Makanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { background: #1f6f5c; font-family: 'Nunito', sans-serif; }
        h1, h2 { font-family: 'Baloo 2', sans-serif; }
        h1 { color: #ffd23f; }
        .kotak { background: #fff; border-radius: 16px; padding: 24px; }
        .btn-pesan { background: #d7382f; color: #fff; font-weight: 700; }
        .btn-pesan:hover { background: #b52a22; color: #fff; }
        .struk { background: #fffbea; border-top: 6px dashed #1f6f5c; padding: 24px; }
        .baris { display: flex; justify-content: space-between; }
    </style>
</head>
<body class="py-4">
<div class="container" style="max-width: 860px">
    <h1 class="text-center">Warung Makan</h1>
    <p class="text-center text-white">Diskon 10% untuk belanja mulai Rp 50.000</p>

    <?php if ($error): ?>
        <div class="alert alert-warning"><?= $error ?></div>
    <?php endif; ?>

    <div class="row g-3 align-items-start">
        <div class="col-md-6">
            <form method="post" class="kotak">
                <label class="form-label" for="nama">Nama pemesan</label>
                <input id="nama" name="nama" class="form-control mb-3" value="<?= htmlspecialchars($nama) ?>">

                <label class="form-label" for="menu">Menu</label>
                <select id="menu" name="menu" class="form-select mb-3">
                    <?php foreach ($daftarMenu as $i => $m): ?>
                        <option value="<?= $i ?>" <?= $i == $id ? "selected" : "" ?>>
                            <?= $m->getNama() ?> - <?= rupiah($m->getHarga()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label class="form-label" for="jumlah">Jumlah</label>
                <input id="jumlah" type="number" min="1" name="jumlah" class="form-control mb-3" value="<?= $jumlah ?>">

                <label class="form-label" for="jenis">Jenis pesanan</label>
                <select id="jenis" name="jenis" class="form-select mb-3">
                    <?php foreach ($daftarJenis as $kode => $label): ?>
                        <option value="<?= $kode ?>" <?= $kode == $jenis ? "selected" : "" ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>

                <label class="form-label" for="bayar">Uang bayar (Rp)</label>
                <input id="bayar" type="number" min="0" name="bayar" class="form-control mb-3" value="<?= $bayar ?>">

                <button class="btn btn-pesan w-100">Pesan sekarang</button>
            </form>
        </div>

        <div class="col-md-6">
            <div class="struk">
                <h2 class="h4 text-center">Struk Pesanan</h2>
                <?php if ($pesanan): ?>
                    <div class="baris"><span>Nama</span><span><?= htmlspecialchars($nama) ?></span></div>
                    <div class="baris"><span><?= $daftarMenu[$id]->getNama() ?> x <?= $jumlah ?></span><span><?= rupiah($pesanan->getSubtotal()) ?></span></div>
                    <div class="baris"><span>Diskon</span><span>- <?= rupiah($pesanan->getDiskon()) ?></span></div>
                    <div class="baris"><span><?= $daftarJenis[$jenis] ?></span><span><?= rupiah($pesanan->getBiayaTambahan()) ?></span></div>
                    <hr>
                    <div class="baris fw-bold fs-5"><span>Total</span><span><?= rupiah($pesanan->getTotal()) ?></span></div>
                    <div class="baris"><span>Bayar</span><span><?= rupiah($bayar) ?></span></div>
                    <div class="baris"><span>Kembalian</span><span><?= rupiah($pesanan->getKembalian($bayar)) ?></span></div>
                <?php else: ?>
                    <p class="text-center mb-0">Isi form lalu klik Pesan sekarang.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>
