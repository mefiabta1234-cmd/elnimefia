<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kedai Klinik Kesehatan KDKMP Belandang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Segoe UI',sans-serif;
            background:#f5fff8;
        }

        .navbar{
            background:rgba(0,0,0,0.5);
            backdrop-filter: blur(10px);
        }

        .hero{
            height:100vh;
            background:
            linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),
            url('https://images.unsplash.com/photo-1576091160550-2173dba999ef');
            background-size:cover;
            background-position:center;
            display:flex;
            align-items:center;
            color:white;
        }

        .hero h1{
            font-size:60px;
            font-weight:bold;
        }

        .hero span{
            color:#00ff95;
        }

        .btn-custom{
            background:#00c853;
            color:white;
            border:none;
            padding:12px 30px;
            border-radius:50px;
        }

        .btn-custom:hover{
            background:#00a846;
        }

        .section-title{
            font-weight:bold;
            color:#0b7d39;
        }

        .service-card{
            background:white;
            border:none;
            border-radius:20px;
            transition:.4s;
            box-shadow:0 5px 15px rgba(0,0,0,.1);
        }

        .service-card:hover{
            transform:translateY(-10px);
        }

        .icon-box{
            width:80px;
            height:80px;
            background:#00c853;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            color:white;
            font-size:35px;
            margin:auto;
        }

        .stats{
            background:linear-gradient(135deg,#00c853,#00e676);
            color:white;
        }

        .counter{
            font-size:40px;
            font-weight:bold;
        }

        .gallery img{
            border-radius:15px;
            transition:.4s;
        }

        .gallery img:hover{
            transform:scale(1.05);
        }

        footer{
            background:#0f172a;
            color:white;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            KDKMP BELANDANG
        </a>

        <button class="navbar-toggler"
            data-bs-toggle="collapse"
            data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="#home" class="nav-link">Beranda</a></li>
                <li class="nav-item"><a href="#tentang" class="nav-link">Tentang</a></li>
                <li class="nav-item"><a href="#layanan" class="nav-link">Layanan</a></li>
                <li class="nav-item"><a href="#galeri" class="nav-link">Galeri</a></li>
                <li class="nav-item"><a href="#kontak" class="nav-link">Kontak</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero" id="home">
    <div class="container text-center">
        <h1>Kedai Klinik Kesehatan <span>KDKMP</span></h1>

        <p class="lead mt-4">
            Koperasi Desa Kelurahan Merah Putih
            Desa Belandang, Kecamatan Ulu Ogan,
            Kabupaten Ogan Komering Ulu,
            Sumatera Selatan
        </p>

        <a href="#layanan" class="btn btn-custom mt-3">
            Lihat Layanan
        </a>
    </div>
</section>

<!-- Tentang -->
<section class="py-5" id="tentang">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Tentang Kami</h2>
        </div>

        <div class="row align-items-center">
            <div class="col-md-6">
                <img src="https://images.unsplash.com/photo-1584515933487-779824d29309"
                     class="img-fluid rounded shadow">
            </div>

            <div class="col-md-6">
                <h3>Klinik Kesehatan Desa Modern</h3>

                <p>
                    Kedai Klinik Kesehatan KDKMP hadir sebagai pusat layanan
                    kesehatan masyarakat desa yang memberikan pelayanan
                    cepat, ramah, dan terjangkau.
                </p>

                <p>
                    Mendukung program pembangunan kesehatan masyarakat
                    melalui koperasi desa yang mandiri dan berkelanjutan.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Layanan -->
<section class="py-5 bg-light" id="layanan">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Layanan Kami</h2>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card service-card p-4 text-center">
                    <div class="icon-box">
                        <i class="fas fa-user-doctor"></i>
                    </div>
                    <h4 class="mt-3">Konsultasi</h4>
                    <p>Pemeriksaan dan konsultasi kesehatan.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card service-card p-4 text-center">
                    <div class="icon-box">
                        <i class="fas fa-heart-pulse"></i>
                    </div>
                    <h4 class="mt-3">Cek Kesehatan</h4>
                    <p>Tekanan darah, gula darah dan kesehatan umum.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card service-card p-4 text-center">
                    <div class="icon-box">
                        <i class="fas fa-pills"></i>
                    </div>
                    <h4 class="mt-3">Apotek Desa</h4>
                    <p>Penyediaan obat dan vitamin masyarakat.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Statistik -->
<section class="stats py-5">
    <div class="container text-center">
        <div class="row">

            <div class="col-md-4">
                <div class="counter">500+</div>
                <p>Pasien Terlayani</p>
            </div>

            <div class="col-md-4">
                <div class="counter">20+</div>
                <p>Program Kesehatan</p>
            </div>

            <div class="col-md-4">
                <div class="counter">100%</div>
                <p>Pelayanan Ramah</p>
            </div>

        </div>
    </div>
</section>

<!-- Galeri -->
<section class="py-5 gallery" id="galeri">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Galeri Kegiatan</h2>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <img src="https://images.unsplash.com/photo-1516549655169-df83a0774514"
                    class="img-fluid">
            </div>

            <div class="col-md-4">
                <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118"
                    class="img-fluid">
            </div>

            <div class="col-md-4">
                <img src="https://images.unsplash.com/photo-1580281657527-47c3f5f5d1d4"
                    class="img-fluid">
            </div>

        </div>
    </div>
</section>

<!-- Kontak -->
<section class="py-5 bg-light" id="kontak">
    <div class="container text-center">

        <h2 class="section-title mb-4">
            Hubungi Kami
        </h2>

        <p>
            Desa Belandang, Kecamatan Ulu Ogan,
            Kabupaten Ogan Komering Ulu,
            Sumatera Selatan
        </p>

        <p>
            <i class="fas fa-phone"></i>
            08xxxxxxxxxx
        </p>

        <p>
            <i class="fas fa-envelope"></i>
            info@kdkmpbelandang.id
        </p>

    </div>
</section>

<!-- Footer -->
<footer class="py-4 text-center">
    <p class="mb-0">
        © 2026 Kedai Klinik Kesehatan KDKMP Belandang
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>