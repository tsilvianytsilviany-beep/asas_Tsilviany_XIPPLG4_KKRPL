<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru PPLG</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f8f9;
            color: #344b50;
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
            font-size: 23px;
            font-weight: bold;
            color: #278c91;
            margin-right: 20px;
        }

        nav a {
            color: #52696d;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        nav a:hover,
        nav a.active {
            color: #278c91;
        }

        nav form {
            margin-left: auto;
        }

        nav button {
            background: #e98282;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        nav button:hover {
            background: #d96d6d;
        }

        /* CONTAINER */
        .container {
            width: 88%;
            max-width: 1150px;
            margin: 40px auto;
        }

        /* HEADER */
        .welcome {
            background: linear-gradient(120deg, #ccefeb, #e4f6f4);
            padding: 35px;
            border-radius: 18px;
            margin-bottom: 30px;
        }

        .welcome span {
            color: #278c91;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .welcome h1 {
            color: #286d73;
            font-size: 30px;
            margin: 12px 0;
        }

        .welcome p {
            color: #607d80;
            line-height: 1.7;
            font-size: 14px;
            max-width: 650px;
        }

        /* STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(39,140,145,0.06);
            border-left: 5px solid #72c8c2;
        }

        .stat-card h3 {
            color: #819397;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .stat-card .number {
            font-size: 28px;
            color: #278c91;
            font-weight: bold;
        }

        .stat-card p {
            color: #9aabad;
            font-size: 12px;
            margin-top: 8px;
        }

        /* JUDUL TABEL */
        .section-title {
            margin-bottom: 18px;
        }

        .section-title h2 {
            color: #286d73;
            font-size: 21px;
            margin-bottom: 7px;
        }

        .section-title p {
            color: #91a3a5;
            font-size: 13px;
        }

        /* TABEL */
        .table-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(39,140,145,0.07);
        }

        .table-tools {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 20px;
        }

        .table-tools input,
        .table-tools select {
            padding: 11px 14px;
            border: 1px solid #dce9e9;
            border-radius: 8px;
            outline: none;
            font-size: 13px;
            color: #52696d;
            background: white;
        }

        .table-tools input {
            width: 65%;
        }

        .table-tools select {
            width: 35%;
        }

        .table-tools input:focus,
        .table-tools select:focus {
            border-color: #72c8c2;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th {
            background: #dff2f1;
            color: #287d82;
            padding: 16px;
            text-align: left;
            font-size: 13px;
        }

        th:first-child {
            text-align: center;
            border-radius: 9px 0 0 9px;
        }

        th:last-child {
            border-radius: 0 9px 9px 0;
        }

        td {
            padding: 17px 16px;
            border-bottom: 1px solid #edf1f1;
            font-size: 13px;
        }

        td:first-child {
            text-align: center;
            color: #278c91;
            font-weight: bold;
        }

        tbody tr:hover {
            background: #f5fbfa;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .badge {
            display: inline-block;
            background: #e1f4f1;
            color: #278c91;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            color: #91a3a5;
            padding: 25px;
            display: none;
        }

        /* INFORMASI */
        .info-box {
            background: white;
            padding: 25px;
            margin-top: 25px;
            border-radius: 15px;
            border-left: 5px solid #72c8c2;
        }

        .info-box h3 {
            color: #286d73;
            margin-bottom: 10px;
            font-size: 17px;
        }

        .info-box p {
            color: #819397;
            font-size: 13px;
            line-height: 1.7;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 25px;
            color: #91a4a6;
            font-size: 13px;
            margin-top: 40px;
        }

        /* RESPONSIVE */
        @media (max-width: 700px) {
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
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .welcome {
                padding: 25px;
            }

            .welcome h1 {
                font-size: 24px;
            }

            .table-tools {
                flex-direction: column;
            }

            .table-tools input,
            .table-tools select {
                width: 100%;
            }

            .table-card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <nav>
        <div class="logo">PPLG.</div>

        <a href="/dashboard">Dashboard</a>
        <a href="/guru" class="active">Data Guru</a>
        <a href="/about">About</a>

        <form action="/logout" method="POST">
            <?php echo csrf_field(); ?>
            <button type="submit">Logout</button>
        </form>
    </nav>

    <div class="container">

        <!-- HEADER -->
        <div class="welcome">
            <span>INFORMASI JURUSAN</span>
            <h1>Data Guru Jurusan PPLG</h1>
            <p>
                Selamat datang di halaman informasi guru jurusan
                Pengembangan Perangkat Lunak dan Gim.
                Halaman ini berisi data guru beserta mata pelajaran
                dan jabatan yang diampu.
            </p>
        </div>

        <!-- STATISTIK -->
        <div class="stats">

            <div class="stat-card">
                <h3>Total Guru</h3>
                <div class="number"><?php echo e(count($gurus)); ?></div>
                <p>Guru pengajar jurusan PPLG</p>
            </div>

            <div class="stat-card">
                <h3>Program Keahlian</h3>
                <div class="number">PPLG</div>
                <p>Pengembangan Perangkat Lunak dan Gim</p>
            </div>

            <div class="stat-card">
                <h3>Data Guru</h3>
                <div class="number">Aktif</div>
                <p>Informasi guru jurusan</p>
            </div>

        </div>

        <!-- TABEL GURU -->
        <div class="section-title">
            <h2>Daftar Guru</h2>
            <p>Berikut merupakan daftar guru pengajar jurusan PPLG.</p>
        </div>

        <div class="table-card">

            <div class="table-tools">
                <input
                    type="text"
                    id="searchInput"
                    placeholder="Cari nama guru atau mata pelajaran..."
                    onkeyup="filterTable()"
                >

                <select id="filterJabatan" onchange="filterTable()">
                    <option value="">Semua Jabatan</option>
                    <option value="Ketua Jurusan">Ketua Jurusan</option>
                    <option value="Guru Produktif">Guru Produktif</option>
                </select>
            </div>

            <div class="table-wrapper">
                <table id="guruTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Guru</th>
                            <th>Mata Pelajaran</th>
                            <th>Jabatan</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($loop->iteration); ?></td>
                                <td><?php echo e($guru['nama']); ?></td>
                                <td><?php echo e($guru['mapel']); ?></td>
                                <td>
                                    <span class="badge">
                                        <?php echo e($guru['jabatan']); ?>

                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>

                <div class="empty" id="emptyMessage">
                    Data guru tidak ditemukan.
                </div>
            </div>

        </div>

        <!-- INFORMASI -->
        <div class="info-box">
            <h3>Tentang Jurusan PPLG</h3>
            <p>
                Jurusan Pengembangan Perangkat Lunak dan Gim (PPLG)
                merupakan bidang keahlian yang mempelajari pembuatan
                perangkat lunak, website, aplikasi, serta pengembangan gim.
                Guru memiliki peran penting dalam membimbing siswa
                memahami materi dan mengembangkan keterampilan di bidang teknologi.
            </p>
        </div>

    </div>

    <footer>
        © 2026 Jurusan PPLG - SMKN 4 Tasikmalaya
    </footer>

    <script>
        function filterTable() {
            const search = document.getElementById("searchInput").value.toLowerCase();
            const jabatan = document.getElementById("filterJabatan").value.toLowerCase();
            const rows = document.querySelectorAll("#guruTable tbody tr");

            let jumlahTampil = 0;

            rows.forEach(row => {
                const nama = row.cells[1].textContent.toLowerCase();
                const mapel = row.cells[2].textContent.toLowerCase();
                const posisi = row.cells[3].textContent.toLowerCase();

                const cocokSearch =
                    nama.includes(search) || mapel.includes(search);

                const cocokJabatan =
                    jabatan === "" || posisi.includes(jabatan);

                if (cocokSearch && cocokJabatan) {
                    row.style.display = "";
                    jumlahTampil++;
                } else {
                    row.style.display = "none";
                }
            });

            document.getElementById("emptyMessage").style.display =
                jumlahTampil === 0 ? "block" : "none";
        }
    </script>

</body>
</html><?php /**PATH C:\laragon\www\projek-tsilviany-laravel13\resources\views/guru.blade.php ENDPATH**/ ?>