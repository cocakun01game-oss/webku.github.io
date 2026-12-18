<?php
include 'config.php';   // ini sudah include koneksi.php di dalamnya
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Beranda | Lenteraku</title>

    <link rel="stylesheet" href="css/beranda.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

<!NAVBAR >
<header class="navbar">

    <a href="index.php" class="logo">
        <span class="logo-symbol">L</span>
        <span>ENTERAKU</span>
    </a>

    <nav class="nav-menu">
        <a href="#beranda" class="active">Beranda</a>
        <a href="#tentang">Tentang</a>
        <a href="#alur">Alur</a>
        <a href="#manfaat">Manfaat</a>
    </nav>



</header>


<!HERO>
<section class="hero" id="beranda">

    <div class="hero-image"></div>

    <div class="hero-content">

        <span class="eyebrow">
            PORTAL LAYANAN PENDIDIKAN
        </span>

        <h1>
            Awali Langkah
            Menuju Pendidikan
            yang <span>Lebih Terarah.</span>
        </h1>

        <p>
            Lenteraku hadir sebagai ruang pemantauan dan
            pendampingan pembelajaran untuk mendukung
            perkembangan akademik siswa.
        </p>

        <a href="daftar_ortu.php" class="primary-button">
            Daftar Sekarang
            <span>→</span>
        </a>

    </div>


</section>


<! TENTANG DAN LAYANAN>
<section class="intro-section" id="tentang">

    <div class="about-area">

        <div class="about-text">

            <span class="section-label">TENTANG LENTERAKU</span>

            <h2>
                Mendampingi Proses Belajar,
                Memantau Setiap Perkembangan.
            </h2>

            <p>
                Lenteraku merupakan platform berbasis website
                yang dirancang untuk membantu proses pemantauan
                hasil belajar siswa secara lebih mudah,
                transparan, dan terstruktur.
            </p>

            <p>
                Melalui Lenteraku, orang tua dapat mengetahui
                perkembangan belajar anak, sementara siswa
                dapat melihat informasi pembelajaran mereka.
            </p>

            <a href="#layanan" class="text-button">
                Pelajari Lebih Lanjut →
            </a>

        </div>

        <div class="about-image">
            <img src="image/pendidikan.jpg"
                 alt="Pendampingan belajar siswa">
        </div>

    </div>


    <! LAYANAN >
    <div class="service-area" id="layanan">

        <div class="service-heading">
            <span class="section-label">LAYANAN KAMI</span>

            <h2>
                Informasi Pembelajaran
                dalam Satu Platform
            </h2>
        </div>

        <div class="service-list">

            <article class="service-card">
                <div class="service-icon">▤</div>

                <h3>Hasil Evaluasi Belajar</h3>

                <p>
                    Pantau hasil evaluasi dan pencapaian
                    belajar siswa secara berkala.
                </p>

                <span class="service-arrow">→</span>
            </article>


            <article class="service-card">
                <div class="service-icon">▦</div>

                <h3>Jadwal Pembelajaran</h3>

                <p>
                    Ketahui jadwal kegiatan pembelajaran
                    dengan lebih mudah.
                </p>

                <span class="service-arrow">→</span>
            </article>


            <article class="service-card">
                <div class="service-icon">↗</div>

                <h3>Perkembangan Siswa</h3>

                <p>
                    Lihat perkembangan akademik siswa
                    melalui informasi yang terstruktur.
                </p>

                <span class="service-arrow">→</span>
            </article>

        </div>

    </div>

</section>


<!CARA KERJA >
<section class="workflow-section" id="alur">

    <div class="workflow-intro">

        <span class="section-label">ALUR PENGGUNAAN</span>

        <h2>
            Langkah Mudah
            Menggunakan Lenteraku
        </h2>

        <p>
            Akses informasi pembelajaran melalui
            tahapan yang sederhana.
        </p>

        <a href="daftar_ortu.php" class="dark-button">
            Mulai Sekarang 
        </a>

    </div>


    <div class="workflow-steps">

        <div class="step-item">
            <span class="step-number">01</span>
            <div class="step-icon">♙</div>
            <h3>Buat Akun</h3>
            <p>
                Daftarkan akun sesuai peran
                sebagai siswa atau orang tua.
            </p>
        </div>

        <div class="step-item">
            <span class="step-number">02</span>
            <div class="step-icon">↪</div>
            <h3>Masuk ke Website</h3>
            <p>
                Gunakan email dan kata sandi
                untuk masuk ke akun.
            </p>
        </div>

        <div class="step-item">
            <span class="step-number">03</span>
            <div class="step-icon">▥</div>
            <h3>Akses Informasi</h3>
            <p>
                Lihat jadwal, hasil evaluasi,
                dan perkembangan belajar.
            </p>
        </div>

    </div>

</section>


<!MANFAAT>
<section class="benefit-section" id="manfaat">

    <div class="benefit-content">

        <span class="section-label light-label">
            MANFAAT LENTERAKU
        </span>

        <h2>
            Belajar Lebih Terarah,
            Perkembangan Lebih Terpantau.
        </h2>

        <p>
            Pemantauan pembelajaran membantu siswa
            mengenali pencapaiannya dan memberikan
            kesempatan bagi orang tua untuk mengetahui
            proses belajar anak.
        </p>

        <ul>
            <li>Informasi belajar lebih terstruktur</li>
            <li>Pemantauan hasil evaluasi siswa</li>
            <li>Mendukung keterlibatan orang tua</li>
        </ul>

    </div>

    <div class="benefit-image">
        <img src="image/siswa.jpg"
             alt="Siswa sedang belajar">

        <div class="image-caption">
            Mendukung perjalanan belajar setiap siswa
        </div>
    </div>

</section>


<!FOOTER>
<footer class="footer">

    <div class="footer-main">

        <div class="footer-brand">
            <a href="index.php" class="footer-logo">
                <span class="logo-symbol">L</span>
                ENTERAKU
            </a>

            <p>
                Platform pemantauan hasil belajar siswa
                untuk mendukung pembelajaran yang lebih
                terarah dan terstruktur.
            </p>
        </div>


        <div class="footer-links">
            <h4>Navigasi</h4>
            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang Kami</a>
            <a href="#alur">Cara Kerja</a>
        </div>


        <div class="footer-links">
            <h4>Akun</h4>
            <a href="login.php">Masuk</a>
            <a href="daftar_ortu.php">Daftar Akun</a>
        </div>

    </div>

</footer>

</body>
</html>
