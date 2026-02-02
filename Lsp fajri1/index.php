<?php

$perawatanList = [
    ["Perawatan 1","Isi Deskripsi Perawatan 1",125000,"perawatan1.jpg"],
    ["Perawatan 2","Isi Deskripsi Perawatan 2",135000,"perawatan2.jpg"],
    ["Perawatan 3","Isi Deskripsi Perawatan 3",145000,"perawatan3.jpg"],
    ["Perawatan 4","Isi Deskripsi Perawatan 4",155000,"perawatan4.jpg"]
];
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Klinik Kecantikan</title>

    <!-- =========================
         Style khusus untuk carousel dan produk
         ========================= -->
    <style>
        /* Atur tinggi gambar carousel dan sesuaikan tampilan */
        .carousel-item img {
            height: 450px;
            object-fit: cover; /* memastikan gambar tidak terdistorsi */
        }

        /* Style untuk kartu produk perawatan */
        .produk-card img {
            width:100%;
            height:200px;
            object-fit:cover;
            border-radius:20px; /* sudut membulat */
        }
    </style>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- =========================
     NAVBAR
     ========================= -->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <!-- Brand -->
        <a class="navbar-brand" href="#">Perawatan</a>

        <!-- Toggle untuk mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu Navbar -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <!-- Menu Home -->
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>
                <!-- Menu Transaksi -->
                <li class="nav-item">
                    <a class="nav-link" href="transaksi.php">Transaksi</a>
                </li>
            </ul>

            <!-- Navbar kanan -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- =========================
     CAROUSEL
     Menampilkan gambar perawatan secara slide
     ========================= -->
<div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
    <!-- Indikator carousel (titik navigasi) -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"></button>
    </div>

    <!-- Slide gambar -->
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="img/perawatan1.jpg" class="d-block w-100">
        </div>
        <div class="carousel-item">
            <img src="img/perawatan2.jpg" class="d-block w-100">
        </div>
        <div class="carousel-item">
            <img src="img/perawatan3.jpg" class="d-block w-100">
        </div>
    </div>

    <!-- Kontrol prev/next -->
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- =========================
     DAFTAR PRODUK / PERAWATAN
     ========================= -->
<section id="produk">
    <div class="container mt-5">
        <h2 class="text-center fw-bold mb-4">Daftar Perawatan Klinik Kecantikan</h2>
        <div class="row">

            <!-- Looping semua data perawatan dari PHP -->
            <?php foreach ($perawatanList as $index => $tampil) { ?>
            <div class="col-md-3 mb-4">
                <!-- Kartu produk -->
                <div class="produk-card border p-3 rounded shadow-sm h-100 text-center">
                    <!-- Gambar perawatan -->
                    <img src="img/<?=$tampil[3]?>" alt="<?=$tampil[0]?>">
                    
                    <!-- Nama perawatan -->
                    <h5 class="mt-3 fw-bold"><?=$tampil[0]?></h5>
                    
                    <!-- Deskripsi perawatan -->
                    <p><?=$tampil[1]?></p>
                    
                    <!-- Harga perawatan -->
                    <h6 class="fw-bold text-success">
                        Rp <?=number_format($tampil[2],0,',','.')?>
                    </h6>
                    
                    <!-- Tombol pilih perawatan -->
                    <!-- Mengirim id/index perawatan ke halaman transaksi.php -->
                    <a href="transaksi.php?id=<?=$index?>" 
                       class="btn btn-primary btn-sm mt-2 w-100">
                        Pilih Perawatan
                    </a>
                </div>
            </div>
            <?php } ?>

        </div>
    </div>
</section>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
