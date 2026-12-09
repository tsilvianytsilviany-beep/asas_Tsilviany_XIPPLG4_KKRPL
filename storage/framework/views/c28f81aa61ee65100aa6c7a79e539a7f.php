


<?php $__env->startSection('title', 'About Me'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .about-container {
        max-width: 1000px;
        margin: 25px auto;
        padding: 10px;
        color: #315575;
    }

    /* PROFIL UTAMA */
    .profile-card {
        background: linear-gradient(135deg, #dff1ff, #a9d8ff);
        border-radius: 25px;
        padding: 40px 30px;
        text-align: center;
        box-shadow: 0 8px 20px rgba(70, 130, 180, 0.12);
    }

    .profile-label {
        display: inline-block;
        background: white;
        color: #287bb9;
        padding: 9px 20px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: bold;
        letter-spacing: 1px;
        margin-bottom: 22px;
    }

    .profile-photo {
        width: 175px;
        height: 175px;
        object-fit: cover;
        border-radius: 50%;
        border: 7px solid white;
        box-shadow: 0 6px 18px rgba(40, 100, 150, 0.2);
        margin-bottom: 20px;
    }

    .profile-card h1 {
        color: #1769aa;
        font-size: 30px;
        margin-bottom: 12px;
    }

    .profile-card p {
        max-width: 650px;
        margin: auto;
        color: #42617e;
        font-size: 15px;
        line-height: 1.9;
    }

    /* JUDUL BAGIAN */
    .about-section {
        margin-top: 35px;
    }

    .about-section h2 {
        color: #1769aa;
        font-size: 23px;
        margin-bottom: 18px;
    }

    /* BIODATA */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }

    .info-box {
        background: white;
        border: 1px solid #dceeff;
        border-radius: 18px;
        padding: 23px;
        box-shadow: 0 5px 15px rgba(50, 110, 160, 0.07);
        transition: 0.3s;
    }

    .info-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(50, 110, 160, 0.13);
    }

    .info-box h3 {
        color: #2478b9;
        font-size: 16px;
        margin-bottom: 10px;
    }

    .info-box p {
        color: #617b94;
        font-size: 14px;
        line-height: 1.7;
    }

    /* TENTANG SAYA */
    .about-description {
        background: #f0f8ff;
        border: 1px solid #d7ebfc;
        border-radius: 20px;
        padding: 25px;
        line-height: 1.9;
        color: #526f89;
        font-size: 15px;
    }

    /* KEMAMPUAN */
    .skill-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }

    .skill-box {
        background: #f0f8ff;
        border: 1px solid #d7ebfc;
        border-radius: 18px;
        padding: 22px;
        text-align: center;
    }

    .skill-box .icon {
        font-size: 32px;
        margin-bottom: 12px;
    }

    .skill-box h3 {
        color: #2478b9;
        font-size: 16px;
        margin-bottom: 8px;
    }

    .skill-box p {
        color: #617b94;
        font-size: 13px;
        line-height: 1.7;
    }

    /* PENUTUP */
    .about-footer {
        background: linear-gradient(135deg, #dff1ff, #c2e4ff);
        padding: 28px;
        border-radius: 20px;
        text-align: center;
        margin-top: 35px;
        color: #2873a9;
        line-height: 1.9;
    }

    .about-footer h3 {
        margin-bottom: 10px;
        font-size: 20px;
    }

    /* RESPONSIVE */
    @media (max-width: 700px) {
        .info-grid,
        .skill-grid {
            grid-template-columns: 1fr;
        }

        .profile-card {
            padding: 30px 20px;
        }

        .profile-card h1 {
            font-size: 25px;
        }
    }
</style>


<div class="about-container">

    <!-- PROFIL PEMBUAT -->
    <div class="profile-card">

        <span class="profile-label">
            💙 ABOUT THE DEVELOPER
        </span>

        <br>

        <img
            src="<?php echo e(asset('images/silvi.jpeg')); ?>"
            alt="Foto Tsilviany Tsalasussyfa"
            class="profile-photo"
        >

        <h1>Tsilviany Tsalasussyfa ✨</h1>

        <p>
            Halo! Selamat datang di halaman profil saya.
            Saya adalah siswi kelas XI PPLG 4 yang memiliki
            ketertarikan dalam dunia teknologi, khususnya
            pembuatan website dan pemrograman.
        </p>

    </div>


    <!-- INFORMASI PRIBADI -->
    <div class="about-section">

        <h2>🩵 Informasi Pribadi</h2>

        <div class="info-grid">

            <div class="info-box">
                <h3>👩 Nama Lengkap</h3>
                <p>Tsilviany Tsalasussyfa</p>
            </div>

            <div class="info-box">
                <h3>🎓 Kelas</h3>
                <p>XI PPLG 4</p>
            </div>

            <div class="info-box">
                <h3>💻 Jurusan</h3>
                <p>Pengembangan Perangkat Lunak dan Gim</p>
            </div>

        </div>

    </div>


    <!-- TENTANG SAYA -->
    <div class="about-section">

        <h2>🌷 Tentang Saya</h2>

        <div class="about-description">
            Saya merupakan seorang siswi yang sedang
            mempelajari dunia teknologi dan informasi.
            Saya senang mempelajari hal-hal baru,
            khususnya dalam bidang desain dan pembuatan
            website.

            <br><br>

            Website Data Guru Sekolah ini merupakan salah
            satu proyek yang saya buat sebagai bentuk
            penerapan ilmu yang telah saya pelajari.
            Melalui proyek ini, saya berharap dapat
            meningkatkan kemampuan, kreativitas, dan
            pengalaman saya dalam bidang pemrograman.
        </div>

    </div>


    <!-- KEMAMPUAN -->
    <div class="about-section">

        <h2>💡 Bidang yang Dipelajari</h2>

        <div class="skill-grid">

            <div class="skill-box">
                <div class="icon">🌐</div>
                <h3>HTML</h3>
                <p>
                    Mempelajari struktur dan penyusunan
                    halaman website.
                </p>
            </div>

            <div class="skill-box">
                <div class="icon">🎨</div>
                <h3>CSS</h3>
                <p>
                    Mempelajari desain, warna, dan
                    tampilan halaman website.
                </p>
            </div>

            <div class="skill-box">
                <div class="icon">⚙️</div>
                <h3>Laravel</h3>
                <p>
                    Mempelajari pembuatan aplikasi
                    website menggunakan framework Laravel.
                </p>
            </div>

        </div>

    </div>


    <!-- PENUTUP -->
    <div class="about-footer">

        <h3>💙 Terima Kasih Telah Berkunjung!</h3>

        <p>
            Terus belajar, terus berkembang, dan jangan
            pernah takut untuk mencoba hal baru.
        </p>

        <p>
            ✨ Keep Learning and Keep Growing! ✨
        </p>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-tsilvi-laravel13\resources\views/about.blade.php ENDPATH**/ ?>