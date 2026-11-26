 <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jelajah Baturraden</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-18px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeLeft {
            from { opacity: 0; transform: translateX(-24px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes fadeRight {
            from { opacity: 0; transform: translateX(24px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        .fade-up    { animation: fadeUp .6s cubic-bezier(.22,.61,.36,1) backwards; }
        .fade-down  { animation: fadeDown .6s cubic-bezier(.22,.61,.36,1) backwards; }
        .fade-left  { animation: fadeLeft .6s cubic-bezier(.22,.61,.36,1) backwards; }
        .fade-right { animation: fadeRight .6s cubic-bezier(.22,.61,.36,1) backwards; }

        .reveal {
            opacity: 0;
        }
        .reveal.show {
            opacity: 1;
        }
        .reveal.show[data-anim="up"]    { animation: fadeUp .6s cubic-bezier(.22,.61,.36,1) var(--d, 0s) backwards; }
        .reveal.show[data-anim="down"]  { animation: fadeDown .6s cubic-bezier(.22,.61,.36,1) var(--d, 0s) backwards; }
        .reveal.show[data-anim="left"]  { animation: fadeLeft .6s cubic-bezier(.22,.61,.36,1) var(--d, 0s) backwards; }
        .reveal.show[data-anim="right"] { animation: fadeRight .6s cubic-bezier(.22,.61,.36,1) var(--d, 0s) backwards; }

        body {
            overflow-x: hidden;
        }

        @media (prefers-reduced-motion: reduce) {
            .fade-up, .fade-right, .fade-left, .fade-down { animation: none; }
            .reveal { opacity: 1; }
            .reveal.show[data-anim] { animation: none; }
        }

        html {
            scroll-behavior: smooth;
        }

        * {
            font-family: 'Arial', sans-serif;
        }

        .navbar {
            background-color: #faf9f5;
            padding: 15px 0;
            box-shadow: 0 2px 7px rgba(0,0,0,0.2);
        }

        .navbar-brand {
            font-family: 'Arial', sans-serif;
            font-size: 25px;
            font-weight: 700;
            color: #659a9a;
        }

        .navbar-brand:hover {
            color: #456f6f;
        }

        .nav-link {
            margin-left: 15px;
            font-size: 15px;
            font-family: 'Arial', sans-serif;
            color: #444;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #659a9a;
            transform: scale(1.03);
        }

        section {
            padding: 80px 20px;
            scroll-margin-top: 70px;
        }

       .hero {
            position: relative;
            width: 100%;
            height: 650px;
            background:
                linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                url('{{ asset('img/brnd.jpg') }}') center / cover no-repeat;
            color: white;
        }

        .hero .container {
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            font-family: 'Kristen ITC', serif;
            font-size: 60px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }

        .hero p {
            font-family: 'Arial', sans-serif;
            font-size: 18px;
            margin-bottom: 30px;
        }

        .hero .btn {
            border-radius: 30px;
            padding: 10px 25px;
            transition: 0.3s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            transition: 0.3s;
        }

        .hero .btn:hover {
            color: rgb(63, 63, 99);
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            transform: scale(1.05);
        }

        #tentang {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #tentang .container {
            max-width: 1100px;
            margin: auto;
        }

        #tentang h2 {
            font-size: 30px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 40px;
        }

        #tentang .row {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #tentang h3 {
            margin-bottom: 20px;
        }

        #tentang p {
            text-align: justify;
            line-height: 1.8;
            font-size: 14px;
        }

        #tentang img {
            width: 100%;
            max-width: 450px;
            height: auto;
            border-radius: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
            transition: 0.3s;
        }

        #tentang img:hover {
            transform: scale(1.03);
            box-shadow: 0 8px 25px rgba(0,0,0,0.4);
        }

        #destinasi {
            background-color: #faf9f5;
        }

        #destinasi h2 {
            font-size: 30px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 15px;
        }

        #destinasi .deskripsi {
            text-align: center;
            margin-bottom: 35px;
        }

        .card-destinasi {
            background-color: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            height: 100%;
            transition: 0.4s;
        }
        .card-destinasi:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .card-destinasi img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card-destinasi .isi {
            padding: 15px;
        }

        .card-destinasi h4 {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 10px;
            text-align: center;
        }

        .card-destinasi p {
            text-align: justify;
            line-height: 1.6;
            font-size: 14px;
        }

        .card-destinasi a {
            display: inline-block;
            background-color: #659a9a;
            color: white;
            padding: 7px 15px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 14px;
        }

        .card-destinasi a:hover {
            background-color: #456f6f;

        }

        .card-destinasi .tombol {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 15px;
            border-radius: 30px;
        }

        .btn-detail {
            background: transparent;
            color: #659a9a;
            border: 1px solid #659a9a;
            padding: 7px 15px;
            border-radius: 30px;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-detail:hover {
            background: #659a9a;
            color: white;
        }

        .modal-detail .modal-content {
            border: 0;
            border-radius: 15px;
            overflow: hidden;
        }

        .modal-detail .modal-header {
            background: #faf9f5;
            border-bottom: 1px solid #eee;
        }

        .modal-detail .modal-title {
            font-family: 'Arial', sans-serif;
            font-weight: 700;
            color: #659a9a;
        }

        .modal-detail .modal-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .info-box {
            background: #f4f2f2;
            border-radius: 10px;
            padding: 12px 15px;
            height: 100%;
        }

        .info-box h6 {
            font-family: 'Arial', sans-serif;
            font-weight: 700;
            font-size: 14px;
            color: #659a9a;
            margin-bottom: 6px;
        }

        .info-box p {
            margin: 0;
            font-size: 14px;
            line-height: 1.6;
        }

        .modal-detail h6.judul-kegiatan {
            font-family: 'Arial', sans-serif;
            font-weight: 700;
            color: #659a9a;
            margin-top: 18px;
        }

        .modal-detail ul.kegiatan {
            padding-left: 18px;
            margin-bottom: 0;
            font-size: 14px;
            line-height: 1.8;
        }

        .modal-detail .catatan {
            font-size: 12px;
            color: #777;
            margin: 15px 0 0;
        }

        .galeri {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .galeri img {
            width: 20%;
            height: 200px;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 2px 5px #DDD;
            transition: 0.3s;
        }

        .galeri img:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        #galeri h2 {
            font-size: 30px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 15px;
        }

        #ulasan {
            background-color: #faf9f5;
        }

        #ulasan .deskripsi {
            margin-bottom: 35px;
        }

        .form-ulasan,
        .daftar-ulasan {
            background-color: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .form-ulasan {
            height: fit-content;
        }

        .daftar-ulasan {
            height: auto;
            min-height: 100%;
        }

        .form-ulasan label {
            font-weight: 300;
            margin-bottom: 8px;
        }

        .form-ulasan .form-control {
            border-radius: 8px;
            padding: 10px;
        }

        .btn-ulasan {
            background-color: #659a9a;
            color: white;
            border: none;
            padding: 10px 22px;
            border-radius: 7px;
            transition: 0.3s;
        }

        .btn-ulasan:hover {
            background-color: #456f6f;
            color: white;
        }

        .daftar-ulasan h3 {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .card-ulasan {
            background-color: #f4f2f2;
            padding: 7px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .card-ulasan h4 {
            font-size: 15px;
            font-weight: bold;
            color: #659a9a;
            margin-left: 8px;
        }

        .card-ulasan p {
            margin-bottom: 8px;
            font-size: 15px;
            margin-left: 8px;
        }

        .card-ulasan small {
            color: #777;
            font-size: 10px;
            margin-left: 8px;
        }

        .footer {
            background-color: #2f4545;
            color: #cfdcdc;
            padding: 40px 20px 0;
        }

        .footer h5 {
            font-family: 'Arial', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: white;
            margin-bottom: 18px;
        }

        .footer p,
        .footer li {
            font-size: 14px;
            line-height: 1.8;
        }

        .footer ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer a {
            color: #cfdcdc;
            text-decoration: none;
            transition: 0.3s;
        }

        .footer a:hover {
            color: #8fc1c1;
            padding-left: 4px;
        }

        .footer .bawah {
            margin-top: 40px;
            padding: 20px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            text-align: center;
            font-size: 13px;
        }

        .footer .bawah p {
            margin: 0;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg bg-white fixed-top shadow-sm">
    <div class="container">

        <a class="navbar-brand" href="#beranda">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" width="30" height="30" class="d-inline-block align-text-top me-2">
        </a>

        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="#beranda">Beranda</a>
            <a class="nav-link" href="#tentang">Tentang</a>
            <a class="nav-link" href="#destinasi">Destinasi</a>
            <a class="nav-link" href="#galeri">Galeri</a>
            <a class="nav-link" href="#ulasan">Ulasan</a>
        </div>

    </div>
</nav>

<section id="beranda" class="hero d-flex align-items-center text-center">
    <div class="container">

        <h1 class="fade-down">Jelajah Baturraden</h1>

        <p class="lead fade-left">
            Nikmati keindahan alam, udara sejuk, dan destinasi wisata
            yang memukau di kaki Gunung Slamet.
        </p>

        <a href="#tentang" class="btn btn-light px-4 fade-right">
            Jelajahi Sekarang
        </a>

    </div>
</section>

<section id="tentang">
    <div class="container">

        <h2 class="reveal" data-anim="down">Tentang</h2>

        <div class="row align-items-center">

            <div class="col-md-6 reveal" data-anim="left">

                <h3>Sejarah</h3>

                <p>
                    Baturraden merupakan kawasan wisata alam yang terletak
                    di Kabupaten Banyumas, Provinsi Jawa Tengah.
                    Secara geografis, Baturraden berada di sebelah utara
                    Kota Purwokerto dan di sebelah selatan lereng Gunung Slamet.
                    Gunung Slamet merupakan gunung tertinggi kedua di Pulau Jawa
                    dengan ketinggian mencapai kurang lebih 3.482 meter
                    di atas permukaan laut.
                </p>

                <p>
                    Baturraden berasal dari dua kata yaitu 'Batur' yang
                    dalam bahasa Jawa berarti Pembantu, Teman, atau Bukit
                    dan 'Raden' yang dalam bahasa Jawa berarti Bangsawan.

                    Dilihat dari susunan kata-katanya, maka nama Baturraden
                    terdiri dari kata:
                </p>

                <p>
                    a. Batur Radin, yang artinya tanah datar.<br>
                    b. Batur Adi, yang artinya tanah yang indah.
                </p>

                <p>
                    Dua macam nama tersebut bukan sesuatu nama yang berdiri
                    sendiri tanpa ada kaitannya dengan wilayah lain sepanjang
                    lereng Gunung Slamet dari arah barat ke timur sampai
                    Dieng Plateau (Dataran Tinggi Dieng).
                </p>

                <p>
                    Di sekitar Baturraden juga terdapat beberapa nama
                    diawali dengan kata 'Batur', seperti Batur Agung,
                    Batur Golek, Batur Semende, Batur Sengkala,
                    Batur Macan, Batur Duwur, Batur Wadas Galengan
                    dan Batur Begalan.
                </p>

            </div>

            <div class="col-md-6 text-center reveal" data-anim="right">

                <img src="{{ asset('img/tentang.jpg') }}" alt="Wisata Baturraden">

            </div>

        </div>

    </div>
</section>

<section id="destinasi">
    <div class="container">

        <h2 class="reveal" data-anim="down">Destinasi Wisata</h2>

        <p class="deskripsi reveal" data-anim="up">
            Jelajahi berbagai tempat wisata menarik di Baturraden
            yang memiliki keindahan alam dan suasana sejuk.
        </p>

        <div class="row g-4">

            <div class="col-md-4 reveal" data-anim="left">
                <div class="card-destinasi">
                    <img src="{{ asset('img/lokawisata.jfif') }}" alt="Lokawisata Baturraden">
                    <div class="isi">
                        <h4>Lokawisata Baturraden</h4>
                        <p>
                            Lokawisata Baturraden merupakan tempat wisata
                            alam menawarkan pemandangan indah,
                            udara sejuk, dan berbagai wahana menarik.
                        </p>
                        <div class="tombol">
                            <button type="button" class="btn-detail"
                                    data-bs-toggle="modal" data-bs-target="#modalLokawisata">
                                Detail
                            </button>
                            <a href="https://maps.google.com/?q=Lokawisata+Baturraden" target="_blank">
                                Lihat Lokasi
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 reveal" data-anim="up" style="--d:.08s">
                <div class="card-destinasi">
                    <img src="{{ asset('img/telaga.jfif') }}" alt="Telaga Sunyi">
                    <div class="isi">
                        <h4>Telaga Sunyi</h4>
                        <p>
                            Telaga Sunyi merupakan wisata alam dengan
                            air yang jernih dan suasana tenang,
                            dikelilingi pepohonan yang hijau.
                        </p>
                        <div class="tombol">
                            <button type="button" class="btn-detail"
                                    data-bs-toggle="modal" data-bs-target="#modalTelaga">
                                Detail
                            </button>
                            <a href="https://maps.google.com/?q=Telaga+Sunyi+Baturraden" target="_blank">
                                Lihat Lokasi
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 reveal" data-anim="right" style="--d:.16s">
                <div class="card-destinasi">
                    <img src="{{ asset('img/curug.jfif') }}" alt="Curug Jenggala">
                    <div class="isi">
                        <h4>Curug Jenggala</h4>
                        <p>
                            Curug Jenggala merupakan wisata air terjun
                            yang memiliki pemandangan alam indah
                            dan suasana sejuk.
                        </p>
                        <div class="tombol">
                            <button type="button" class="btn-detail"
                                    data-bs-toggle="modal" data-bs-target="#modalJenggala">
                                Detail
                            </button>
                            <a href="https://maps.google.com/?q=Curug+Jenggala+Banyumas" target="_blank">
                                Lihat Lokasi
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 reveal" data-anim="left">
                <div class="card-destinasi">
                    <img src="{{ asset('img/curugbayan.jpg') }}" alt="Curug Bayan">
                    <div class="isi">
                        <h4>Curug Bayan</h4>
                        <p>
                            Curug Bayan merupakan wisata air terjun
                            dengan suasana alam yang asri, udara sejuk,
                            dan pemandangan yang menenangkan.
                        </p>
                        <div class="tombol">
                            <button type="button" class="btn-detail"
                                    data-bs-toggle="modal" data-bs-target="#modalBayan">
                                Detail
                            </button>
                            <a href="https://maps.google.com/?q=Curug+Bayan+Baturraden" target="_blank">
                                Lihat Lokasi
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 reveal" data-anim="up" style="--d:.08s">
                <div class="card-destinasi">
                    <img src="{{ asset('img/pancuran 7.jfif') }}" alt="Pancuran Pitu">
                    <div class="isi">
                        <h4>Pancuran Pitu</h4>
                        <p>
                            Pancuran Pitu merupakan wisata alam yang
                            terkenal dengan tujuh pancuran air panas
                            alami yang berasal dari kawasan Gunung Slamet.
                        </p>
                        <div class="tombol">
                            <button type="button" class="btn-detail"
                                    data-bs-toggle="modal" data-bs-target="#modalPancuran">
                                Detail
                            </button>
                            <a href="https://maps.google.com/?q=Pancuran+Pitu+Baturraden" target="_blank">
                                Lihat Lokasi
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 reveal" data-anim="right" style="--d:.16s">
                <div class="card-destinasi">
                    <img src="{{ asset('img/kebunraya.jfif') }}" alt="Kebun Raya Baturraden">
                    <div class="isi">
                        <h4>Kebun Raya Baturraden</h4>
                        <p>
                            Kebun Raya Baturraden merupakan kawasan
                            konservasi tumbuhan dengan berbagai jenis
                            tanaman dan suasana hutan yang sejuk.
                        </p>
                        <div class="tombol">
                            <button type="button" class="btn-detail"
                                    data-bs-toggle="modal" data-bs-target="#modalKebunRaya">
                                Detail
                            </button>
                            <a href="https://maps.google.com/?q=Kebun+Raya+Baturraden" target="_blank">
                                Lihat Lokasi
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<div class="modal fade modal-detail" id="modalLokawisata" tabindex="-1" aria-labelledby="judulLokawisata" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="judulLokawisata">Lokawisata Baturraden</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <img src="{{ asset('img/lokawisata.jfif') }}" class="modal-img" alt="Lokawisata Baturraden">
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-box">
                            <h6>Jam Buka</h6>
                            <p>Setiap hari, 08.00 – 17.00 WIB</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box">
                            <h6>Harga Tiket</h6>
                            <p>Rp20.000 (Senin–Jumat)<br>Rp25.000 (Sabtu, Minggu &amp; libur)</p>
                        </div>
                    </div>
                </div>

                <h6 class="judul-kegiatan">Kegiatan</h6>
                <ul class="kegiatan">
                    <li>Berendam di pemandian air hangat belerang</li>
                    <li>Bermain di kolam renang papan luncur &amp; waterpark</li>
                    <li>Naik sepeda air dan sepeda gantung</li>
                    <li>Menikmati air terjun, taman botani &amp; arena bermain</li>
                    <li>Berfoto di berbagai spot selfie</li>
                </ul>

                <p class="catatan">*Harga dan jam buka dapat berubah sewaktu-waktu.</p>
            </div>
            <div class="modal-footer">
                <a href="https://maps.google.com/?q=Lokawisata+Baturraden" target="_blank" class="btn-ulasan text-decoration-none">Lihat Lokasi</a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade modal-detail" id="modalTelaga" tabindex="-1" aria-labelledby="judulTelaga" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="judulTelaga">Telaga Sunyi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <img src="{{ asset('img/telaga.jfif') }}" class="modal-img" alt="Telaga Sunyi">
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-box">
                            <h6>Jam Buka</h6>
                            <p>Setiap hari, 08.00 – 17.00 WIB</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box">
                            <h6>Harga Tiket</h6>
                            <p>± Rp13.000 – Rp15.000 per orang</p>
                        </div>
                    </div>
                </div>

                <h6 class="judul-kegiatan">Kegiatan</h6>
                <ul class="kegiatan">
                    <li>Berenang di telaga yang jernih</li>
                    <li>Bersantai dan relaksasi di tengah suasana tenang</li>
                    <li>Trekking di sekitar area telaga</li>
                    <li>Menjelajah gua sepanjang ± 6 meter di sisi telaga</li>
                    <li>Berfoto di antara pepohonan hijau</li>
                </ul>

                <p class="catatan">*Harga dan jam buka dapat berubah sewaktu-waktu.</p>
            </div>
            <div class="modal-footer">
                <a href="https://maps.google.com/?q=Telaga+Sunyi+Baturraden" target="_blank" class="btn-ulasan text-decoration-none">Lihat Lokasi</a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade modal-detail" id="modalJenggala" tabindex="-1" aria-labelledby="judulJenggala" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="judulJenggala">Curug Jenggala</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <img src="{{ asset('img/curug.jfif') }}" class="modal-img" alt="Curug Jenggala">
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-box">
                            <h6>Jam Buka</h6>
                            <p>Setiap hari, ± 07.30 – 16.30 WIB</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box">
                            <h6>Harga Tiket</h6>
                            <p>± Rp15.000 per orang<br><small>(sudah termasuk Curug Panganten)</small></p>
                        </div>
                    </div>
                </div>

                <h6 class="judul-kegiatan">Kegiatan</h6>
                <ul class="kegiatan">
                    <li>Menikmati air terjun dari bawah maupun dari bagian atas</li>
                    <li>Berjalan kaki melewati jembatan kayu dan hutan hujan tropis</li>
                    <li>Berfoto di spot ikonik, seperti papan kayu berbentuk hati</li>
                    <li>Rappelling (turun tebing) bagi yang suka tantangan</li>
                </ul>

                <p class="catatan">*Jam buka dan harga bervariasi antar sumber dan dapat berubah.</p>
            </div>
            <div class="modal-footer">
                <a href="https://maps.google.com/?q=Curug+Jenggala+Banyumas" target="_blank" class="btn-ulasan text-decoration-none">Lihat Lokasi</a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade modal-detail" id="modalBayan" tabindex="-1" aria-labelledby="judulBayan" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="judulBayan">Curug Bayan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <img src="{{ asset('img/curugbayan.jpg') }}" class="modal-img" alt="Curug Bayan">
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-box">
                            <h6>Jam Buka</h6>
                            <p>Setiap hari, 07.00 – 17.00 WIB</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box">
                            <h6>Harga Tiket</h6>
                            <p>± Rp10.000 per orang<br><small>Parkir: motor Rp2.000, mobil Rp5.000</small></p>
                        </div>
                    </div>
                </div>

                <h6 class="judul-kegiatan">Kegiatan</h6>
                <ul class="kegiatan">
                    <li>Bermain air di bawah air terjun</li>
                    <li>Mendaki ke bagian atas curug</li>
                    <li>Berfoto dan menikmati suasana asri</li>
                    <li>Bersantai di area sekitar curug</li>
                </ul>

                <p class="catatan">*Harga dan jam buka dapat berubah sewaktu-waktu. Tetap ikuti arahan petugas saat bermain air.</p>
            </div>
            <div class="modal-footer">
                <a href="https://maps.google.com/?q=Curug+Bayan+Baturraden" target="_blank" class="btn-ulasan text-decoration-none">Lihat Lokasi</a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade modal-detail" id="modalPancuran" tabindex="-1" aria-labelledby="judulPancuran" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="judulPancuran">Pancuran Pitu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <img src="{{ asset('img/pancuran 7.jfif') }}" class="modal-img" alt="Pancuran Pitu">
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-box">
                            <h6>Jam Buka</h6>
                            <p>Setiap hari, 08.00 – 16.00 WIB</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box">
                            <h6>Harga Tiket</h6>
                            <p>± Rp5.000 – Rp10.000 per orang<br><small>(belum termasuk aktivitas tambahan)</small></p>
                        </div>
                    </div>
                </div>

                <h6 class="judul-kegiatan">Kegiatan</h6>
                <ul class="kegiatan">
                    <li>Berendam di tujuh pancuran air panas alami belerang</li>
                    <li>Relaksasi, sumber air panasnya dipercaya baik untuk kesehatan</li>
                    <li>Menikmati udara sejuk di kaki Gunung Slamet</li>
                </ul>

                <p class="catatan">*Akses menuju Pancuran Pitu melewati loket Kebun Raya Baturraden, jadi biaya masuk bisa berbeda. Cek kembali di loket.</p>
            </div>
            <div class="modal-footer">
                <a href="https://maps.google.com/?q=Pancuran+Pitu+Baturraden" target="_blank" class="btn-ulasan text-decoration-none">Lihat Lokasi</a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade modal-detail" id="modalKebunRaya" tabindex="-1" aria-labelledby="judulKebunRaya" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="judulKebunRaya">Kebun Raya Baturraden</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <img src="{{ asset('img/kebunraya.jfif') }}" class="modal-img" alt="Kebun Raya Baturraden">
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-box">
                            <h6>Jam Buka</h6>
                            <p>Setiap hari, ± 08.00 – 16.00 WIB</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box">
                            <h6>Harga Tiket</h6>
                            <p>Rp10.000 (tiket biasa)<br>Rp25.000 (tiket terusan)</p>
                        </div>
                    </div>
                </div>

                <h6 class="judul-kegiatan">Kegiatan</h6>
                <ul class="kegiatan">
                    <li>Berkeliling kawasan seluas 143,5 hektare, kebun raya terbesar di Pulau Jawa</li>
                    <li>Melihat koleksi tumbuhan endemik pegunungan Jawa</li>
                    <li>Wisata edukasi dan konservasi tumbuhan</li>
                    <li>Piknik, jalan santai, dan berfoto di suasana hutan yang sejuk</li>
                    <li>Teater Alam di dalam pesawat bekas Garuda Indonesia (tiket tambahan)</li>
                </ul>

                <p class="catatan">*Jam buka belum terkonfirmasi dari sumber resmi, harga bisa berubah. Cek kembali ke pengelola sebelum berkunjung.</p>
            </div>
            <div class="modal-footer">
                <a href="https://maps.google.com/?q=Kebun+Raya+Baturraden" target="_blank" class="btn-ulasan text-decoration-none">Lihat Lokasi</a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<section id="galeri">
    <div class="container">
        <h2 class="reveal" data-anim="down">Galeri</h2>
        <p class="deskripsi text-center reveal" data-anim="up">Abadikan momen-momen indah di Baturraden</p>
        <div class="galeri">
            <img class="reveal" data-anim="left" src="{{ asset('img/galeri1.jpeg') }}" alt="Galeri Baturraden 1">
            <img class="reveal" data-anim="up" style="--d:.05s" src="{{ asset('img/galeri2.jfif') }}" alt="Galeri Baturraden 2">
            <img class="reveal" data-anim="up" style="--d:.1s" src="{{ asset('img/galeri3.jpg') }}" alt="Galeri Baturraden 3">
            <img class="reveal" data-anim="right" style="--d:.16s" src="{{ asset('img/galeri4.jfif') }}" alt="Galeri Baturraden 4">
            <img class="reveal" data-anim="left" src="{{ asset('img/galeri5.jfif') }}" alt="Galeri Baturraden 5">
            <img class="reveal" data-anim="up" style="--d:.05s" src="{{ asset('img/galeri6.jfif') }}" alt="Galeri Baturraden 6">
            <img class="reveal" data-anim="up" style="--d:.1s" src="{{ asset('img/galeri7.jfif') }}" alt="Galeri Baturraden 7">
            <img class="reveal" data-anim="right" style="--d:.16s" src="{{ asset('img/galeri8.jpeg') }}" alt="Galeri Baturraden 8">
        </div>
    </div>
</section>

<section id="ulasan">
    <div class="container">

        <h2 class="text-center reveal" data-anim="down">Ulasan Pengunjung</h2>

        <p class="deskripsi text-center reveal" data-anim="up">
            Bagikan pengalaman kamu setelah mengunjungi wisata Baturraden.
        </p>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="row g-4 align-items-start">

            <div class="col-md-6 reveal" data-anim="left">
                <div class="form-ulasan">

                    <h3 class="mb-4">Kirim Ulasan</h3>

                    <form action="{{ route('ulasan.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label>Nama</label>
                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                value="{{ old('nama') }}"
                                placeholder="Masukkan nama kamu"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Ulasan</label>
                            <textarea
                                name="komentar"
                                class="form-control"
                                rows="5"
                                placeholder="Tuliskan pengalaman kamu..."
                                required>{{ old('komentar') }}</textarea>
                        </div>

                        <button type="submit" class="btn-ulasan">
                            Kirim Ulasan
                        </button>
                    </form>

                </div>
            </div>

            <div class="col-md-6 reveal" data-anim="right">
                <div class="daftar-ulasan">

                    <h3>Ulasan Pengunjung</h3>

                    @forelse($ulasan as $item)

                        <div class="card-ulasan" style="position: relative;">
                            <h4>{{ $item->nama }}</h4>
                            <p>{{ $item->komentar }}</p>
                            <small>
                                {{ $item->created_at->format('d-m-Y') }}
                            </small>

                            <div style="position: absolute; top: 30px; right: 10px; display: flex; gap: 15px;">
                                <button type="button" class="btn btn-outline-warning"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editModal{{ $item->id }}">
                                    Edit
                                </button>

                                <form action="{{ route('ulasan.destroy', $item) }}" method="POST"
                                      class="m-0"
                                      onsubmit="return confirm('Hapus ulasan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" style="margin-right: 10px;">Hapus</button>
                                </form>
                            </div>
                        </div>

                    @empty
                        <p>Belum ada ulasan pengunjung.</p>
                    @endforelse

                </div>
            </div>

        </div>
    </div>
</section>

@foreach($ulasan as $item)
    <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('ulasan.update', $item) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title">Edit Ulasan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control"
                                   value="{{ $item->nama }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Komentar</label>
                            <textarea name="komentar" rows="4" class="form-control"
                                      required>{{ $item->komentar }}</textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<footer class="footer">
    <div class="container">

        <div class="row justify-content-center">

            <div class="col-3">
                <h5>Jelajah Baturraden</h5>
                <p>
                    Wisata alam Baturraden di kaki Gunung Slamet,
                    Kabupaten Banyumas, Jawa Tengah. Udara sejuk, curug,
                    telaga, dan pemandian air panas dalam satu tempat.
                </p>
            </div>

            <div class="col-3" style="margin-left: 80px;">
                <h5>Menu</h5>
                <ul>
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#tentang">Tentang</a></li>
                    <li><a href="#destinasi">Destinasi</a></li>
                    <li><a href="#galeri">Galeri</a></li>
                    <li><a href="#ulasan">Ulasan</a></li>
                </ul>
            </div>

            <div class="col-3">
                <h5>Destinasi</h5>
                <ul>
                    <li><a href="#destinasi">Lokawisata Baturraden</a></li>
                    <li><a href="#destinasi">Telaga Sunyi</a></li>
                    <li><a href="#destinasi">Curug Jenggala</a></li>
                    <li><a href="#destinasi">Curug Bayan</a></li>
                    <li><a href="#destinasi">Pancuran Pitu</a></li>
                    <li><a href="#destinasi">Kebun Raya Baturraden</a></li>
                </ul>
            </div>
        </div>

        <div class="bawah">
            <p>&copy; 2026 Jelajah Baturraden - Annisa</p>
        </div>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

<script>
    (function () {
        var items = document.querySelectorAll('.reveal');

        if (!('IntersectionObserver' in window)) {
            items.forEach(function (el) { el.classList.add('show'); });
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });

        items.forEach(function (el) { observer.observe(el); });
    })();
</script>

</body>
</html>