<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Masjid</title>
    <link rel="stylesheet" href="{{ asset ('assets/css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>

<body>

    <div class="slider">
        <div class="slider-item" style="background-image: url('{{ asset('assets/images/madinah-02.jpg') }}');">
            <div class="slider-text">
                <h2>"Dan barang siapa yang bertakwa kepada Allah, niscaya Allah menjadikan baginya kemudahan dalam
                    urusannya."</h2>
                <p>(Q.S At Talaq: 4)</p>
            </div>
        </div>
        <div class="slider-item" style="background-image: url('{{ asset('assets/images/arafah-01.jpg') }}');">
            <div class="slider-text">
                <h2>"Barangsiapa yang mengerjakan kebaikan sekecil apapun, niscaya dia akan melihat (balasan)nya."</h2>
                <p>(Q.S Al Zalzalah: 7)</p>
            </div>
        </div>
        <div class="slider-item" style="background-image: url('{{ asset('assets/images/kaaba-18.jpg') }}');">
            <div class="slider-text">
                <h2>"Allah tidak membebani seseorang melainkan sesuai dengan kesanggupannya."</h2>
                <p>(Q.S Al Baqarah: 286)</p>
            </div>
        </div>
    </div>


    <div class="container">
        {{-- Header --}}
        <header class="header">
            <h1>Masjid Istiqlal Jakarta</h1>
            <p>Jl. Taman Wijaya Kusuma, Ps. Baru, Kecamatan Sawah Besar, Kota Jakarta Pusat, Daerah Khusus Ibukota
                Jakarta 10710</p>
            <p class="tanggal">
                <i class="fas fa-calendar-alt"></i> <!-- Ikon calendar -->
                <span id="tanggal-text">Ini Tanggal</span> <!-- Tempat untuk tanggal -->
            </p>
            <!-- Link Pengaturan -->
            <div class="settings-link">
                <a href="{{ route('settings') }}" target="_blank">
                    <i class="fas fa-cog"></i>
                </a>
            </div>
        </header>
        {{-- Akhir Header --}}


        {{-- Clock --}}
        <section class="clock">
            <div class="intro-container">
                <div class="left">
                    <h2 class="jam">23:30:15</h2>
                </div>
                <div class="right">
                    <h2 class="timer">05:12</h2>
                    <!-- Opsi 2: Tombol di bawah header -->
                    {{-- <div style="text-align: right; margin: 10px;">
                        <a href="/settings" target="_blank"
                            style="text-decoration: none; font-size: 18px; color: #000;">
                            <i class="fas fa-cog"></i>
                        </a>
                    </div> --}}
                </div>
            </div>
        </section>
        {{-- Akir Clock --}}

        <div class="marquee">
            <div class="marquee-text">
                Selamat datang di Masjid Itiqlal Jakarta Jadwal sholat hari ini adalah 04:32 Shubuh, 05:52 Syuruq,
                dll.
            </div>
        </div>

        {{-- Jadwal --}}
        <main class="main-content">
            <div class="card">
                <h2>Shubuh</h2>
                <p>04:32</p>
            </div>
            <div class="card">
                <h2>Syuruq</h2>
                <p>05:52</p>
            </div>
            <div class="card">
                <h2>Dhuhur</h2>
                <p>12:00</p>
            </div>
            <div class="card">
                <h2>Ashar</h2>
                <p>15:15</p>
            </div>
            <div class="card">
                <h2>Maghrib</h2>
                <p>18:05</p>
            </div>
            <div class="card">
                <h2>Isya</h2>
                <p>19:45</p>
            </div>
        </main>
        {{-- Akhir Jadwal --}}
    </div>
</body>

<script src="{{ asset('assets/js/script.js') }}"></script>

</html>