<?php

// DAFTAR PERAWATAN
// Array multidimensi yang berisi:
// 0 = Nama Perawatan
// 1 = Deskripsi
// 2 = Harga
// 3 = Nama file gambar
$perawatanList = [
    ["Perawatan 1","Isi Deskripsi Perawatan 1",125000,"perawatan1.jpg"],
    ["Perawatan 2","Isi Deskripsi Perawatan 2",135000,"perawatan2.jpg"],
    ["Perawatan 3","Isi Deskripsi Perawatan 3",145000,"perawatan3.jpg"],
    ["Perawatan 4","Isi Deskripsi Perawatan 4",155000,"perawatan4.jpg"]
];


// AMBIL PERAWATAN TERPILIH
// Dari URL (GET) atau dari form POST
// Jika tidak ada, default 0

$id = $_GET['perawatan'] ?? 0;          // Dari URL
$pilper = $_POST['pilper'] ?? $id;      // Dari POST jika user pilih di form select

// HARGA PERAWATAN TERPILIH
$pilharga = $perawatanList[$pilper][2];


// DATA FORM
$jumlah      = $_POST['Jumlah'] ?? '';
$pembayaran  = $_POST['pembayaran'] ?? '';
$hargatotal  = $_POST['hargatotal'] ?? '';
$kembalian   = '';
$error       = '';


// VIP
// Jika checkbox VIP dicentang, tambahkan 50.000

$vip = isset($_POST['vip']) ? 50000 : 0;


// PROSES FORM

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // HITUNG TOTAL
    if (isset($_POST['hitungtotal'])) {
        if ($pilharga >= 0 && $jumlah > 0) {
            $hargatotal = ($pilharga * $jumlah) + $vip;
        } else {
            $hargatotal = 0;
        }
    }

    // HITUNG KEMBALIAN
    if (isset($_POST['hitungkembalian'])) {
        if ($pilharga >= 0 && $jumlah > 0) {
            $hargatotal = ($pilharga * $jumlah) + $vip;
            $kembalian = $pembayaran - $hargatotal;
        } else {
            $hargatotal = 0;
            $kembalian = 0;
        }
    }

    // SIMPAN DATA
    if (isset($_POST['simpan'])) {
        // Validasi form
        if ($_POST['notransaksi'] == '') {
            $error = "No transaksi harus diisi";
        } elseif ($_POST['Tanggal'] == '') {
            $error = "Tanggal harus diisi";
        } elseif ($_POST['no'] == '') {
            $error = "Nama pemesan harus diisi";
        } elseif ($jumlah == '') {
            $error = "Jumlah harus diisi";
        } elseif ($pembayaran == '') {
            $error = "Pembayaran harus diisi";
        } else {
            // Jika semua sudah valid, tampilkan alert
            echo "
            <script>
                alert(
                    'No Transaksi : {$_POST['notransaksi']}\\n' +
                    'Tanggal : {$_POST['Tanggal']}\\n' +
                    'Nama Pemesan : {$_POST['no']}\\n' +
                    'Perawatan : {$perawatanList[$pilper][0]}\\n' +
                    'VIP : ".(isset($_POST['vip']) ? "Ya" : "Tidak")."\\n' +
                    'Harga : {$pilharga}\\n' +
                    'Jumlah : {$jumlah}\\n' +
                    'Total : {$hargatotal}\\n' +
                    'Pembayaran : {$pembayaran}\\n' +
                    'Kembalian : {$kembalian} '
                );
            </script>";
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Form Transaksi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR Sama persis seperti di index.php -->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Perawatan</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Menu utama -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="transaksi.php">Transaksi</a>
                </li>
            </ul>

            <!-- Menu sebelah kanan -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- FORM TRANSAKSI -->
<div class="container mt-5">
<div class="card">
<div class="card-header text-center">
<h5>Form transaksi</h5>
</div>
<div class="card-body">

<!-- Tampilkan error jika ada -->
<?php if ($error != '') { ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php } ?>

<form method="post">

    <!-- No Transaksi -->
    <div class="mb-3">
        <input type="number" class="form-control" name="notransaksi" placeholder="No Transaksi"
        value="<?= $_POST['notransaksi'] ?? '' ?>">
    </div>

    <!-- Tanggal -->
    <div class="mb-3">
        <input type="date" class="form-control" name="Tanggal"
        value="<?= $_POST['Tanggal'] ?? '' ?>">
    </div>

    <!-- Nama Pemesan -->
    <div class="mb-3">
        <input type="text" class="form-control" name="no" placeholder="Nama Pemesan"
        value="<?= $_POST['no'] ?? '' ?>">
    </div>

    <!-- Pilihan Perawatan -->
    <select class="form-select mb-3" name="pilper" onchange="this.form.submit()">
    <?php foreach ($perawatanList as $index => $tampil) { ?>   
        <option value="<?= $index ?>" <?= ($index == $pilper) ? 'selected' : '' ?>>
        <?= $tampil[0] ?>
        </option>
    <?php } ?>
    </select>

    <!-- Harga Perawatan -->
    <div class="mb-3">
        <input type="text" class="form-control" name="harga" value="<?= $pilharga ?>" readonly>
    </div>

    <!-- Checkbox VIP -->
    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="vip"
        <?= isset($_POST['vip']) ? 'checked' : '' ?>>
        <label class="form-check-label">
        Tambahan Ruang VIP (+50.000)
        </label>
    </div>

    <!-- Jumlah Perawatan -->
    <div class="mb-3">
        <input type="number" class="form-control" name="Jumlah"
        value="<?= $jumlah ?>" placeholder="Jumlah Perawatan">
    </div>

    <!-- Tombol Hitung Total -->
    <button class="btn btn-primary mb-3" name="hitungtotal">Hitung Total</button>

    <!-- Total Harga -->
    <div class="mb-3">
        <input type="text" class="form-control" name="hargatotal" value="<?= $hargatotal ?>" readonly>
    </div>

    <!-- Pembayaran -->
    <div class="mb-3">
        <input type="number" class="form-control" name="pembayaran"
        value="<?= $pembayaran ?>" placeholder="Pembayaran">
    </div>

    <!-- Tombol Hitung Kembalian -->
    <button class="btn btn-primary mb-3" name="hitungkembalian">Hitung Kembalian</button>

    <!-- Kembalian -->
    <div class="mb-3">
        <input type="text" class="form-control" value="<?= $kembalian ?>" readonly>
    </div>

    <!-- Tombol Simpan -->
    <button class="btn btn-primary mb-3" name="simpan">Simpan</button>

</form>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
