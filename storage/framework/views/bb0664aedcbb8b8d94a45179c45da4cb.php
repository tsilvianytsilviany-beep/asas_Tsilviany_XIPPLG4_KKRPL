


<?php $__env->startSection('title', 'Data Guru'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .guru-container {
        max-width: 1150px;
        margin: 25px auto;
        color: #315575;
    }

    /* HEADER */
    .guru-header {
        background: linear-gradient(135deg, #dff1ff, #a9d8ff);
        padding: 30px;
        border-radius: 23px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .guru-header h1 {
        color: #1769aa;
        font-size: 28px;
        margin-bottom: 10px;
    }

    .guru-header p {
        color: #42617e;
        font-size: 14px;
        line-height: 1.7;
    }

    .guru-header-icon {
        font-size: 65px;
    }

    .guru-label {
        display: inline-block;
        background: white;
        color: #287bb9;
        padding: 7px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        margin-bottom: 12px;
    }

    /* STATISTIK */
    .guru-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .summary-card {
        background: white;
        border: 1px solid #dceeff;
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 5px 15px rgba(50, 110, 160, 0.07);
    }

    .summary-icon {
        font-size: 27px;
        margin-bottom: 10px;
    }

    .summary-card h3 {
        color: #7890a5;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .summary-card h2 {
        color: #1769aa;
        font-size: 30px;
    }

    /* TABEL CARD */
    .guru-table-card {
        background: white;
        border: 1px solid #dceeff;
        border-radius: 22px;
        padding: 25px;
        box-shadow: 0 5px 18px rgba(50, 110, 160, 0.07);
    }

    .table-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .table-heading h2 {
        color: #2478b9;
        font-size: 20px;
    }

    .table-heading p {
        color: #8aa0b4;
        font-size: 13px;
        margin-top: 6px;
    }

    /* TOMBOL */
    .add-btn {
        display: inline-block;
        background: #398bc9;
        color: white;
        padding: 11px 19px;
        border-radius: 11px;
        text-decoration: none;
        font-size: 13px;
        font-weight: bold;
        transition: 0.3s;
    }

    .add-btn:hover {
        background: #1769aa;
        transform: translateY(-2px);
    }

    .edit-btn,
    .delete-btn {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 8px;
        text-decoration: none;
        border: none;
        font-size: 12px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .edit-btn {
        background: #e2f2ff;
        color: #2478b9;
    }

    .edit-btn:hover {
        background: #c8e7ff;
    }

    .delete-btn {
        background: #fff0f0;
        color: #d45b5b;
    }

    .delete-btn:hover {
        background: #ffdddd;
    }

    /* SUCCESS */
    .success-message {
        background: #e9f9ef;
        border: 1px solid #bce8ca;
        color: #328553;
        padding: 13px 17px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    /* TABEL */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        border-radius: 13px;
    }

    .guru-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .guru-table thead {
        background: #e7f4ff;
    }

    .guru-table th {
        color: #2873a9;
        font-size: 13px;
        font-weight: bold;
        padding: 16px 13px;
        text-align: left;
        white-space: nowrap;
    }

    .guru-table td {
        color: #58738b;
        padding: 15px 13px;
        border-bottom: 1px solid #edf4fa;
        font-size: 13px;
    }

    .guru-table tbody tr {
        transition: 0.2s;
    }

    .guru-table tbody tr:hover {
        background: #f5faff;
    }

    .guru-table tbody tr:last-child td {
        border-bottom: none;
    }

    .guru-name {
        color: #2478b9;
        font-weight: bold;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    /* EMPTY DATA */
    .empty-data {
        text-align: center;
        padding: 45px 20px !important;
        color: #8aa4bb !important;
        line-height: 1.8;
    }

    .empty-data span {
        display: block;
        font-size: 45px;
        margin-bottom: 10px;
    }

    /* FOOTER */
    .guru-footer {
        text-align: center;
        color: #8aa4bb;
        font-size: 12px;
        margin-top: 22px;
        padding: 15px;
    }

    @media (max-width: 600px) {
        .guru-header {
            padding: 23px;
        }

        .guru-header h1 {
            font-size: 24px;
        }

        .guru-header-icon {
            font-size: 45px;
        }

        .guru-table-card {
            padding: 17px;
        }

        .table-heading {
            align-items: flex-start;
        }
    }
</style>


<div class="guru-container">

    <!-- HEADER -->
    <div class="guru-header">

        <div>

            <span class="guru-label">
                💙 DATA SEKOLAH
            </span>

            <h1>Data Guru 👩‍🏫</h1>

            <p>
                Informasi lengkap guru yang terdaftar
                dalam sistem Website Data Guru Sekolah.
            </p>

        </div>

        <div class="guru-header-icon">
            🏫
        </div>

    </div>


    <!-- RINGKASAN -->
    <div class="guru-summary">

        <div class="summary-card">

            <div class="summary-icon">👩‍🏫</div>

            <h3>Total Guru Terdaftar</h3>

            <h2><?php echo e($gurus->count()); ?></h2>

        </div>

        <div class="summary-card">

            <div class="summary-icon">📚</div>

            <h3>Informasi Guru</h3>

            <h2>Lengkap</h2>

        </div>

    </div>


    <!-- TABEL DATA -->
    <div class="guru-table-card">

        <div class="table-heading">

            <div>

                <h2>📋 Daftar Guru</h2>

                <p>
                    Daftar informasi guru yang tersedia.
                </p>

            </div>

            <?php if(session('login')): ?>

                <a href="/guru/create" class="add-btn">
                    + Tambah Guru
                </a>

            <?php endif; ?>

        </div>


        <!-- PESAN BERHASIL -->
        <?php if(session('success')): ?>

            <div class="success-message">
                💚 <?php echo e(session('success')); ?>

            </div>

        <?php endif; ?>


        <!-- TABEL -->
        <div class="table-responsive">

            <table class="guru-table">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Nama Guru</th>
                        <th>NIP</th>
                        <th>Mata Pelajaran</th>
                        <th>Email</th>
                        <th>No. HP</th>

                        <?php if(session('login')): ?>
                            <th>Aksi</th>
                        <?php endif; ?>
                    </tr>

                </thead>


                <tbody>

                    <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <tr>

                            <td><?php echo e($loop->iteration); ?></td>

                            <td class="guru-name">
                                <?php echo e($guru->nama); ?>

                            </td>

                            <td>
                                <?php echo e($guru->nip ?? '-'); ?>

                            </td>

                            <td>
                                <?php echo e($guru->mapel); ?>

                            </td>

                            <td>
                                <?php echo e($guru->email ?? '-'); ?>

                            </td>

                            <td>
                                <?php echo e($guru->no_hp ?? '-'); ?>

                            </td>


                            <?php if(session('login')): ?>

                                <td>

                                    <div class="action-buttons">

                                        <a
                                            href="/guru/<?php echo e($guru->id); ?>/edit"
                                            class="edit-btn"
                                        >
                                            ✏️ Edit
                                        </a>

                                        <form
                                            action="/guru/<?php echo e($guru->id); ?>"
                                            method="POST"
                                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus data guru ini?')"
                                        >

                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>

                                            <button
                                                type="submit"
                                                class="delete-btn"
                                            >
                                                🗑 Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            <?php endif; ?>

                        </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <tr>

                            <td
                                colspan="<?php echo e(session('login') ? 7 : 6); ?>"
                                class="empty-data"
                            >

                                <span>📂</span>

                                <strong>Belum Ada Data Guru</strong>

                                <br>

                                Data guru belum tersedia
                                di dalam sistem.

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>


    <!-- FOOTER -->
    <div class="guru-footer">

        💙 Website Data Guru Sekolah

        <br>

        Menyajikan informasi guru dengan mudah dan terorganisir.

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-tsilvi-laravel13\resources\views/guru.blade.php ENDPATH**/ ?>