


<?php $__env->startSection('title', 'Dashboard Jurusan PPLG'); ?>

<?php $__env->startSection('content'); ?>

<style>
    /* CONTAINER UTAMA */
    .dashboard-pplg {
        max-width: 1050px;
        margin: 25px auto;
        padding: 30px;
        background: #ffffff;
        color: #40566b;
        border-radius: 22px;
        box-shadow: 0 5px 20px rgba(80, 130, 170, 0.08);
    }

    /* INTRO PPLG */
    .intro-pplg {
        display: flex;
        align-items: center;
        gap: 30px;
        padding: 15px 10px 30px;
    }

    .logo-pplg {
        width: 145px;
        height: 145px;
        object-fit: contain;
        flex-shrink: 0;
        background: #f0f8ff;
        padding: 10px;
        border-radius: 20px;
    }

    .intro-text h2 {
        color: #315f85;
        font-size: 22px;
        margin-bottom: 12px;
    }

    .intro-text p {
        font-size: 14px;
        line-height: 1.9;
        text-align: justify;
        color: #64788b;
    }

    /* TOMBOL DATA GURU */
    .guru-link {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin: 5px 0 30px;
        padding: 22px 25px;
        background: linear-gradient(120deg, #edf7ff, #e4f2ff);
        border: 1px solid #d8ebfb;
        border-radius: 20px;
    }

    .guru-link-text h3 {
        color: #315f85;
        font-size: 17px;
        margin-bottom: 7px;
    }

    .guru-link-text p {
        color: #71869a;
        font-size: 13px;
        line-height: 1.7;
    }

    .guru-link-button {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 13px 21px;
        background: #6eacdf;
        color: white;
        text-decoration: none;
        border-radius: 30px;
        font-size: 13px;
        font-weight: bold;
        transition: 0.3s;
        box-shadow: 0 4px 10px rgba(80, 145, 200, 0.2);
    }

    .guru-link-button:hover {
        background: #438fc9;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 7px 15px rgba(80, 145, 200, 0.25);
    }

    /* VISI DAN MISI */
    .visi-misi {
        padding: 25px 10px;
        border-top: 1px solid #e5f0f8;
        border-bottom: 1px solid #e5f0f8;
    }

    .visi-misi h3,
    .fasilitas h3 {
        color: #315f85;
        font-size: 18px;
        margin-bottom: 12px;
    }

    .visi-misi p,
    .visi-misi li {
        font-size: 14px;
        line-height: 1.8;
        color: #64788b;
    }

    .visi-misi ul {
        padding-left: 22px;
    }

    .visi-bagian {
        margin-bottom: 25px;
    }

    /* FASILITAS */
    .fasilitas {
        padding: 25px 10px 10px;
    }

    .judul-fasilitas {
        margin-bottom: 20px;
    }

    .fasilitas-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .fasilitas-card {
        padding: 18px;
        background: #f5faff;
        border: 1px solid #e1effa;
        border-radius: 16px;
        transition: 0.3s;
    }

    .fasilitas-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 15px rgba(70, 130, 180, 0.1);
    }

    .fasilitas-card h4 {
        color: #315f85;
        font-size: 15px;
        margin-bottom: 10px;
    }

    .fasilitas-card p {
        font-size: 13px;
        line-height: 1.8;
        text-align: justify;
        color: #71869a;
    }

    /* FOOTER */
    .dashboard-footer {
        text-align: center;
        padding-top: 25px;
        margin-top: 20px;
        border-top: 1px solid #e5f0f8;
        color: #91a8ba;
        font-size: 12px;
    }

    /* RESPONSIVE */
    @media (max-width: 700px) {
        .dashboard-pplg {
            margin: 12px;
            padding: 20px;
        }

        .intro-pplg {
            flex-direction: column;
            text-align: center;
        }

        .intro-text p {
            text-align: left;
        }

        .guru-link {
            flex-direction: column;
            align-items: flex-start;
        }

        .fasilitas-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-pplg">

    <!-- INTRO JURUSAN -->
    <section class="intro-pplg">

        <img src="<?php echo e(asset('images/RPL.jpeg')); ?>"
             alt="Logo Jurusan PPLG"
             class="logo-pplg">

        <div class="intro-text">
            <h2>Profil Jurusan PPLG ✨</h2>

            <p>
                PPLG merupakan kompetensi keahlian yang berfokus pada
                pengembangan aplikasi berbasis web, perangkat lunak
                (desktop), aplikasi seluler (mobile), hingga pembuatan
                gim interaktif. Siswa dibekali keterampilan pemrograman,
                desain UI/UX, manajemen basis data, dan rekayasa perangkat
                lunak sesuai standar industri terkini.
            </p>
        </div>

    </section>

    <!-- TOMBOL LIHAT DATA GURU -->
    <div class="guru-link">

        <div class="guru-link-text">
            <h3>Kenalan dengan Guru PPLG ✨</h3>

            <p>
                Yuk, lihat guru-guru hebat yang ada di jurusan kita!
            </p>
        </div>

        <a href="<?php echo e(url('/guru')); ?>" class="guru-link-button">
            <span>👩‍🏫</span>
            Lihat Data Guru
            <span>➜</span>
        </a>

    </div>

    <!-- VISI DAN MISI -->
    <section class="visi-misi">

        <div class="visi-bagian">
            <h3>🌟 Visi</h3>

            <p>
                Terwujudnya lulusan yang cerdas, aktif, kompeten,
                adaptif, dan produktif berlandaskan iman dan takwa
                (CAKAP BERIMAN).
            </p>
        </div>

        <div>
            <h3>🎯 Misi</h3>

            <ul>
                <li>Kompetensi Teknis & Karakter.</li>
                <li>Kreativitas & Inovasi.</li>
                <li>Teaching Factory & Kultur Industri.</li>
                <li>Kemitraan Dunia Kerja (DU/DI).</li>
                <li>Adaptasi Teknologi.</li>
                <li>Budaya Kerja & Sikap.</li>
            </ul>
        </div>

    </section>

    <!-- FASILITAS -->
    <section class="fasilitas">

        <h3 class="judul-fasilitas">🏫 Fasilitas Jurusan PPLG</h3>

        <div class="fasilitas-grid">

            <div class="fasilitas-card">
                <h4>💻 Lab Pemrograman Web & Mobile</h4>

                <p>
                    Laboratorium untuk belajar membuat website dan
                    aplikasi mobile yang dilengkapi komputer,
                    akses internet, serta perangkat pengujian aplikasi.
                </p>
            </div>

            <div class="fasilitas-card">
                <h4>🎮 Lab Pengembangan Gim</h4>

                <p>
                    Tempat siswa mengembangkan kreativitas dalam
                    membuat gim, mempelajari desain karakter,
                    animasi, dan pemrograman gim interaktif.
                </p>
            </div>

            <div class="fasilitas-card">
                <h4>🖥️ Ruang Server & Co-Working Space</h4>

                <p>
                    Ruangan untuk mempelajari pengelolaan server,
                    simulasi deployment, serta bekerja sama
                    dalam menyelesaikan proyek.
                </p>
            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <div class="dashboard-footer">
        © <?php echo e(date('Y')); ?> Jurusan PPLG SMKN 4 Tasikmalaya
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-tsilvi-laravel13\resources\views/dashboard.blade.php ENDPATH**/ ?>