
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $__env->yieldContent('title', 'Profil Jurusan PPLG'); ?></title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f9ff;
            color: #315575;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            background: linear-gradient(135deg, #a9d8ff, #dff1ff);
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 3px 12px rgba(50, 110, 160, 0.08);
        }

        /* LOGO DAN TULISAN */
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #1769aa;
            font-size: 22px;
            font-weight: bold;
            text-decoration: none;
        }

        .logo img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            background: white;
            border-radius: 10px;
            padding: 4px;
        }

        .logo-text {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .logo-text span {
            font-size: 12px;
            font-weight: normal;
            color: #315575;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 25px;
        }

        .nav-menu a {
            color: #244568;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .nav-menu a:hover {
            color: #398bc9;
        }

        .logout-btn {
            background: #2478b9;
            color: white;
            border: none;
            padding: 10px 17px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: #1769aa;
        }

        /* KONTEN */
        main {
            min-height: 75vh;
            padding: 20px;
        }

        /* CARD */
        .card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            border: 1px solid #dceeff;
            box-shadow: 0 5px 18px rgba(50, 110, 160, 0.06);
        }

        /* BUTTON */
        .btn {
            display: inline-block;
            background: #398bc9;
            color: white;
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn:hover {
            background: #1769aa;
        }

        .danger {
            background: #e35d6a;
            color: white;
        }

        .success {
            background: #2da879;
            color: white;
        }

        /* TABEL */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background: #e4f3ff;
            color: #315575;
            padding: 13px;
            text-align: left;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid #e4edf5;
            color: #526e86;
        }

        /* FORM */
        input,
        select,
        textarea {
            font-size: 14px;
        }

        /* FOOTER */
        .footer {
            background: #eaf5ff;
            text-align: center;
            padding: 22px;
            color: #7892a8;
            font-size: 12px;
            margin-top: 30px;
        }

        @media(max-width: 650px) {
            .navbar {
                flex-direction: column;
                justify-content: center;
            }

            .logo {
                justify-content: center;
            }

            .nav-menu {
                justify-content: center;
                gap: 15px;
            }

            main {
                padding: 12px;
            }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <a href="/dashboard" class="logo">

            <img src="<?php echo e(asset('images/logo.png')); ?>"
                 alt="Logo SMKN 4 Tasikmalaya">

            <img src="<?php echo e(asset('images/RPL.jpeg')); ?>"
                 alt="Logo RPL">

            <div class="logo-text">
                PPLG SMKN 4 TASIKMALAYA
                <span>Pengembangan Perangkat Lunak dan Gim</span>
            </div>

        </a>

        <div class="nav-menu">

            <a href="/dashboard">
                Dashboard
            </a>

            <a href="/guru">
                Data Guru
            </a>

            <a href="/about">
                About
            </a>

            <?php if(session('login')): ?>

                <form action="/logout" method="POST">
                    <?php echo csrf_field(); ?>

                    <button type="submit" class="logout-btn">
                        Logout
                    </button>
                </form>

            <?php else: ?>

                <a href="/login">
                    Login Admin
                </a>

            <?php endif; ?>

        </div>

    </nav>

    <!-- ISI HALAMAN -->
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- FOOTER -->
    <footer class="footer">

        © <?php echo e(date('Y')); ?> Website Profil Jurusan
        Pengembangan Perangkat Lunak dan Gim
        SMKN 4 Tasikmalaya.

    </footer>

    <?php echo $__env->yieldPushContent('scripts'); ?>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-tsilvi-laravel13\resources\views/layout.blade.php ENDPATH**/ ?>