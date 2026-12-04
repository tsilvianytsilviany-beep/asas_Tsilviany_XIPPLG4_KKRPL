<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard PPLG</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f8f9;
            color: #344b50;
        }

        /* NAVBAR */
        nav {
            background: #ffffff;
            min-height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 7%;
            box-shadow: 0 3px 12px rgba(36, 93, 102, 0.08);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #278c91;
            letter-spacing: 1px;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        nav a {
            text-decoration: none;
            color: #52696d;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        nav a:hover,
        nav a.active {
            color: #278c91;
        }

        nav form {
            margin-left: 8px;
        }

        nav button {
            background: #e98291;
            color: white;
            border: none;
            padding: 10px 19px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        nav button:hover {
            background: #d96d7d;
            transform: translateY(-2px);
        }

        /* CONTAINER */
        .container {
            width: 86%;
            max-width: 1150px;
            margin: 40px auto;
        }

        /* WELCOME */
        .welcome {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
            background: linear-gradient(120deg, #ccefeb, #e8f6f5);
            padding: 40px;
            border-radius: 20px;
            margin-bottom: 35px;
            box-shadow: 0 5px 18px rgba(39, 140, 145, 0.08);
        }

        .welcome-content {
            flex: 1;
        }

        .label {
            display: inline-block;
            background: white;
            color: #278c91;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 18px;
            letter-spacing: 1px;
        }

        .welcome h1 {
            font-size: 31px;
            color: #286d73;
            margin-bottom: 12px;
            line-height: 1.3;
        }

        .welcome h2 {
            font-size: 17px;
            font-weight: normal;
            margin-bottom: 15px;
            color: #397780;
        }

        .welcome p {
            font-size: 14px;
            line-height: 1.9;
            color: #607d80;
            max-width: 550px;
        }

        .welcome-image {
            flex: 0 0 290px;
            height: 220px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #ffffffa8;
            border-radius: 16px;
            padding: 10px;
        }

        .welcome-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 10px;
        }

        /* JUDUL BAGIAN */
        .section-title {
            margin: 40px 0 20px;
        }

        .section-title h2 {
            font-size: 22px;
            color: #286d73;
            margin-bottom: 8px;
        }

        .section-title p {
            color: #91a3a5;
            font-size: 13px;
            line-height: 1.7;
        }

        /* STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 15px;
            border: 1px solid #e7f0f0;
            box-shadow: 0 4px 15px rgba(39, 140, 145, 0.05);
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            background: #e1f3f1;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 22px;
            margin-bottom: 15px;
        }

        .stat-card h3 {
            font-size: 13px;
            color: #82979b;
            margin-bottom: 9px;
        }

        .stat-number {
            font-size: 27px;
            font-weight: bold;
            color: #278c91;
        }

        .stat-card p {
            color: #91a3a5;
            font-size: 12px;
            margin-top: 7px;
            line-height: 1.5;
        }

        /* KARTU UMUM */
        .cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .card {
            background: white;
            padding: 27px;
            border-radius: 16px;
            border: 1px solid #e7f0f0;
            box-shadow: 0 4px 15px rgba(39, 140, 145, 0.05);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 22px rgba(39, 140, 145, 0.10);
        }

        .icon {
            width: 48px;
            height: 48px;
            background: #e1f3f1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            font-size: 23px;
            margin-bottom: 17px;
        }

        .card h3 {
            font-size: 17px;
            color: #287b88;
            margin-bottom: 15px;
        }

        .card p {
            color: #82979b;
            font-size: 13px;
            line-height: 1.8;
        }

        .card ul {
            list-style: none;
        }

        .card li {
            font-size: 13px;
            padding: 11px 0;
            border-bottom: 1px solid #edf2f3;
            color: #60777b;
        }

        .card li:last-child {
            border-bottom: none;
        }

        .card li::before {
            content: "✓";
            color: #48a6a9;
            font-weight: bold;
            margin-right: 10px;
        }

        /* KOMPETENSI */
        .competencies {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .competency {
            background: white;
            text-align: center;
            padding: 25px 18px;
            border-radius: 15px;
            border: 1px solid #e7f0f0;
            transition: 0.3s;
        }

        .competency:hover {
            transform: translateY(-5px);
            background: #faffff;
        }

        .competency .icon {
            margin: 0 auto 15px;
        }

        .competency h3 {
            color: #287b88;
            font-size: 15px;
            margin-bottom: 10px;
        }

        .competency p {
            color: #91a3a5;
            font-size: 12px;
            line-height: 1.7;
        }

        /* TUJUAN */
        .purpose {
            background: linear-gradient(120deg, #e0f4f1, #fff0f3);
            padding: 30px;
            border-radius: 17px;
            margin-top: 35px;
        }

        .purpose h2 {
            color: #286d73;
            font-size: 20px;
            margin-bottom: 15px;
        }

        .purpose p {
            color: #71878a;
            font-size: 13px;
            line-height: 1.9;
        }

        /* TOMBOL */
        .more-button {
            display: inline-block;
            background: #278c91;
            color: white;
            text-decoration: none;
            padding: 11px 20px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 18px;
            transition: 0.3s;
        }

        .more-button:hover {
            background: #286d73;
            transform: translateY(-2px);
        }

        /* FOOTER */
        footer {
            background: #d5efed;
            text-align: center;
            padding: 28px 15px;
            margin-top: 60px;
            color: #527b7e;
            font-size: 12px;
            line-height: 1.8;
        }

        footer strong {
            color: #286d73;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            nav {
                padding: 18px 5%;
                flex-direction: column;
                gap: 17px;
            }

            .menu {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }

            .container {
                width: 90%;
            }

            .welcome {
                flex-direction: column;
                align-items: flex-start;
                padding: 28px;
            }

            .welcome h1 {
                font-size: 25px;
            }

            .welcome-image {
                width: 100%;
                height: 220px;
                flex: auto;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .competencies {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav>
        <div class="logo">PPLG.</div>

        <div class="menu">
            <a href="/dashboard" class="active">Dashboard</a>
            <a href="/guru">Data Guru</a>
            <a href="/about">About</a>

            <form action="/logout" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">

        <!-- SAMBUTAN -->
        <section class="welcome">

            <div class="welcome-content">

                <span class="label">WELCOME TO PPLG ✨</span>

                <h1>Selamat Datang di Jurusan PPLG</h1>

                <h2>Pengembangan Perangkat Lunak dan Gim</h2>

                <p>
                    Jurusan PPLG merupakan jurusan yang mempelajari
                    pemrograman, pembuatan website, aplikasi,
                    dan pengembangan gim. Di sini siswa dapat
                    mengembangkan kreativitas serta keterampilan
                    di bidang teknologi.
                </p>

                <a href="/about" class="more-button">
                    Tentang Pembuat →
                </a>

            </div>

            <div class="welcome-image">
                <img src="<?php echo e(asset('images/pplg.jpeg')); ?>"
                     alt="Ilustrasi Jurusan PPLG">
            </div>

        </section>

        <!-- STATISTIK -->
        <div class="section-title">
            <h2>Ringkasan Jurusan</h2>
            <p>Informasi singkat mengenai jurusan PPLG.</p>
        </div>

        <div class="stats">

            <div class="stat-card">
                <div class="stat-icon">👨‍🏫</div>
                <h3>Jumlah Guru</h3>
                <div class="stat-number"><?php echo e($jumlahGuru); ?></div>
                <p>Guru pengajar jurusan PPLG</p>
            </div>

            <div class="stat-card">
                <div class="stat-icon">💻</div>
                <h3>Bidang Keahlian</h3>
                <div class="stat-number">PPLG</div>
                <p>Pengembangan Perangkat Lunak dan Gim</p>
            </div>

            <div class="stat-card">
                <div class="stat-icon">🚀</div>
                <h3>Fokus Pembelajaran</h3>
                <div class="stat-number">3 Bidang</div>
                <p>Pemrograman, aplikasi, dan pengembangan gim</p>
            </div>

        </div>

        <!-- INFORMASI JURUSAN -->
        <div class="section-title">
            <h2>Informasi Jurusan</h2>
            <p>Kenali fasilitas dan tenaga pengajar jurusan PPLG.</p>
        </div>

        <div class="cards">

            <!-- FASILITAS -->
            <div class="card">
                <div class="icon">💻</div>

                <h3>Fasilitas Laboratorium</h3>

                <ul>
                    <li>Laboratorium Komputer</li>
                    <li>Komputer Praktik</li>
                    <li>Jaringan Internet</li>
                    <li>Perangkat Pembelajaran</li>
                </ul>
            </div>

            <!-- GURU -->
            <div class="card">
                <div class="icon">👨‍🏫</div>

                <h3>Tenaga Pengajar</h3>

                <p>
                    Guru berperan dalam membimbing siswa
                    memahami materi pembelajaran serta
                    mengembangkan keterampilan di bidang
                    pemrograman dan teknologi.
                </p>

                <a href="/guru" class="more-button">
                    Lihat Data Guru →
                </a>
            </div>

        </div>

        <!-- KOMPETENSI -->
        <div class="section-title">
            <h2>Kompetensi yang Dipelajari</h2>
            <p>Beberapa bidang pembelajaran dalam jurusan PPLG.</p>
        </div>

        <div class="competencies">

            <div class="competency">
                <div class="icon">🌐</div>
                <h3>Pemrograman Web</h3>
                <p>
                    Mempelajari pembuatan dan pengembangan
                    website menggunakan HTML, CSS, dan teknologi web lainnya.
                </p>
            </div>

            <div class="competency">
                <div class="icon">📱</div>
                <h3>Pengembangan Aplikasi</h3>
                <p>
                    Mengenal proses pembuatan aplikasi
                    serta memahami logika pemrograman.
                </p>
            </div>

            <div class="competency">
                <div class="icon">🎮</div>
                <h3>Pengembangan Gim</h3>
                <p>
                    Mempelajari dasar pembuatan gim,
                    kreativitas, dan pengembangan fitur permainan.
                </p>
            </div>

        </div>

        <!-- TUJUAN -->
        <div class="purpose">

            <h2>Tujuan Pembelajaran PPLG ♡</h2>

            <p>
                Pembelajaran PPLG bertujuan untuk membekali siswa
                dengan pengetahuan dan keterampilan di bidang
                teknologi informasi. Siswa diharapkan mampu
                berpikir kreatif, memahami pemrograman,
                memecahkan masalah, serta menghasilkan karya
                digital yang bermanfaat.
            </p>

        </div>

    </div>

    <!-- FOOTER -->
    <footer>
        <strong>JURUSAN PPLG</strong><br>
        Pengembangan Perangkat Lunak dan Gim<br>
        SMKN 4 Tasikmalaya<br><br>
        © 2026 Jurusan PPLG. All Rights Reserved.
    </footer>

</body>
</html><?php /**PATH C:\laragon\www\projek-tsilviany-laravel13\resources\views/dashboard.blade.php ENDPATH**/ ?>