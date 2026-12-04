<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Pembuat</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f8f9;
            color: #435b5e;
        }

        /* NAVBAR */
        nav {
            background: white;
            padding: 18px 6%;
            display: flex;
            align-items: center;
            gap: 30px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        }

        .logo {
            color: #278c91;
            font-size: 23px;
            font-weight: bold;
            margin-right: 20px;
        }

        nav a {
            color: #52696d;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        nav a:hover,
        nav a.active {
            color: #278c91;
        }

        nav form {
            margin-left: auto;
        }

        nav button {
            background: #e98291;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 9px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        nav button:hover {
            background: #d96d7d;
        }

        /* CONTAINER */
        .container {
            width: 88%;
            max-width: 900px;
            margin: 45px auto;
        }

        /* JUDUL */
        .heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .heading span {
            display: inline-block;
            background: #dff3ef;
            color: #278c91;
            padding: 8px 18px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .heading h1 {
            color: #286d73;
            font-size: 30px;
            margin: 15px 0 10px;
        }

        .heading p {
            color: #91a3a5;
            font-size: 14px;
        }

        /* PROFILE CARD */
        .profile-card {
            background: white;
            padding: 35px;
            border-radius: 22px;
            box-shadow: 0 6px 25px rgba(39,140,145,0.08);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .profile-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 130px;
            background: linear-gradient(120deg, #c9efea, #f8dfe8);
        }

        .foto-profil {
            position: relative;
            z-index: 1;
            margin-bottom: 18px;
        }

        .foto-profil img {
            width: 165px;
            height: 165px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.10);
        }

        .profile-card h2 {
            color: #286d73;
            font-size: 23px;
            margin-bottom: 8px;
        }

        .kelas {
            display: inline-block;
            background: #fce8ed;
            color: #d77d91;
            padding: 7px 17px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .deskripsi-singkat {
            color: #91a3a5;
            font-size: 13px;
            margin-top: 15px;
        }

        /* BIODATA */
        .biodata {
            margin-top: 28px;
            background: #f7fbfb;
            padding: 25px;
            border-radius: 15px;
            text-align: left;
        }

        .biodata h3 {
            color: #278c91;
            margin-bottom: 18px;
            font-size: 18px;
        }

        .data {
            display: flex;
            align-items: center;
            padding: 13px 5px;
            border-bottom: 1px solid #e9f0f0;
            gap: 12px;
        }

        .data:last-child {
            border-bottom: none;
        }

        .data .label {
            width: 110px;
            color: #91a3a5;
            font-size: 13px;
        }

        .data .isi {
            color: #52696d;
            font-size: 13px;
            font-weight: bold;
        }

        /* TENTANG SAYA */
        .about-box {
            background: linear-gradient(120deg, #e2f5f1, #fff0f3);
            padding: 28px;
            border-radius: 18px;
            margin-top: 25px;
        }

        .about-box h3 {
            color: #286d73;
            font-size: 19px;
            margin-bottom: 13px;
        }

        .about-box p {
            color: #71878a;
            font-size: 14px;
            line-height: 1.9;
        }

        .hiasan {
            text-align: center;
            margin-top: 22px;
            color: #d98da0;
            font-size: 18px;
            letter-spacing: 8px;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 25px;
            color: #91a4a6;
            font-size: 13px;
            margin-top: 30px;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            nav {
                padding: 16px 5%;
                gap: 15px;
                flex-wrap: wrap;
            }

            .logo {
                width: 100%;
            }

            nav a {
                font-size: 12px;
            }

            nav form {
                margin-left: 0;
            }

            .container {
                width: 92%;
                margin: 30px auto;
            }

            .profile-card {
                padding: 25px 18px;
            }

            .heading h1 {
                font-size: 25px;
            }

            .data {
                align-items: flex-start;
            }

            .data .label {
                width: 85px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav>
        <div class="logo">PPLG.</div>

        <a href="/dashboard">Dashboard</a>
        <a href="/guru">Data Guru</a>
        <a href="/about" class="active">About</a>

        <form action="/logout" method="POST">
            <?php echo csrf_field(); ?>
            <button type="submit">Logout</button>
        </form>
    </nav>

    <div class="container">

        <!-- JUDUL -->
        <div class="heading">
            <span>♡ ABOUT ME ♡</span>
            <h1>Kenalan Yuk!</h1>
            <p>Welcome to my little profile page ✨</p>
        </div>

        <!-- PROFIL -->
        <div class="profile-card">

            <div class="foto-profil">
                <img src="<?php echo e(asset('images/silvi.jpeg')); ?>" alt="Foto Profil">
            </div>

            <h2>Tsilviany tsalasussyfa</h2>

            <span class="kelas">XI PPLG 4</span>

            <p class="deskripsi-singkat">
                Student of Software and Game Development
            </p>

            <!-- BIODATA -->
            <div class="biodata">

                <h3>♡ Biodata Saya</h3>

                <div class="data">
                    <span class="label">Nama</span>
                    <span class="isi">Tsilviany tsalasussyfa</span>
                </div>

                <div class="data">
                    <span class="label">Kelas</span>
                    <span class="isi">XI PPLG 4</span>
                </div>

                <div class="data">
                    <span class="label">Jurusan</span>
                    <span class="isi">Pengembangan Perangkat Lunak dan Gim</span>
                </div>

            </div>

            <!-- TENTANG SAYA -->
            <div class="about-box">
                <h3>♡ Tentang Saya</h3>

                <p>
                    Saya merupakan siswa jurusan PPLG yang sedang
                    mempelajari pembuatan website menggunakan Laravel.
                    Melalui pembelajaran ini, saya ingin terus
                    mengembangkan kemampuan dan menambah pengalaman
                    di bidang teknologi.
                </p>
            </div>

            <div class="hiasan">
                ♡ ✿ ♡ ✿ ♡
            </div>

        </div>

    </div>

    <footer>
        © 2026 Jurusan PPLG - SMKN 4 Tasikmalaya
    </footer>

</body>
</html><?php /**PATH C:\laragon\www\projek-tsilviany-laravel13\resources\views/about.blade.php ENDPATH**/ ?>