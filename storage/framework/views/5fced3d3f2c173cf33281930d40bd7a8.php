


<?php $__env->startSection('title', $action == 'edit' ? 'Edit Guru' : 'Tambah Guru'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .form-container {
        max-width: 850px;
        margin: 25px auto;
        color: #315575;
    }

    /* HEADER */
    .form-header {
        background: linear-gradient(135deg, #dff1ff, #a9d8ff);
        padding: 28px 32px;
        border-radius: 22px;
        margin-bottom: 25px;
    }

    .form-header span {
        display: inline-block;
        background: white;
        color: #287bb9;
        padding: 7px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        margin-bottom: 12px;
    }

    .form-header h1 {
        color: #1769aa;
        font-size: 27px;
        margin-bottom: 8px;
    }

    .form-header p {
        color: #42617e;
        font-size: 14px;
        line-height: 1.7;
    }

    /* FORM CARD */
    .form-card {
        background: white;
        border: 1px solid #dceeff;
        border-radius: 22px;
        padding: 30px;
        box-shadow: 0 6px 20px rgba(50, 110, 160, 0.08);
    }

    .form-card h2 {
        color: #2478b9;
        font-size: 20px;
        margin-bottom: 8px;
    }

    .form-description {
        color: #7890a5;
        font-size: 13px;
        margin-bottom: 25px;
    }

    /* INPUT */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #315575;
        font-weight: bold;
        font-size: 14px;
        margin-bottom: 9px;
    }

    .form-group input {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #d3e7f7;
        border-radius: 12px;
        background: #f8fcff;
        color: #315575;
        font-size: 14px;
        outline: none;
        transition: 0.3s;
    }

    .form-group input:focus {
        border-color: #65aee3;
        background: white;
        box-shadow: 0 0 0 3px rgba(101, 174, 227, 0.13);
    }

    .form-group input::placeholder {
        color: #a3b7c9;
    }

    .form-hint {
        display: block;
        color: #91a5b8;
        font-size: 12px;
        margin-top: 7px;
    }

    /* ERROR */
    .error-box {
        background: #fff0f0;
        border: 1px solid #ffcaca;
        border-radius: 13px;
        padding: 15px 18px;
        margin-bottom: 22px;
        color: #c64c4c;
        font-size: 13px;
        line-height: 1.8;
    }

    /* BUTTON */
    .form-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid #edf4fa;
    }

    .save-btn,
    .cancel-btn {
        display: inline-block;
        padding: 12px 24px;
        border-radius: 12px;
        text-decoration: none;
        border: none;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .save-btn {
        background: #398bc9;
        color: white;
    }

    .save-btn:hover {
        background: #1769aa;
        transform: translateY(-2px);
    }

    .cancel-btn {
        background: #edf5fc;
        color: #527590;
    }

    .cancel-btn:hover {
        background: #dceeff;
    }

    /* FOOTER */
    .form-footer {
        text-align: center;
        color: #8aa4bb;
        font-size: 12px;
        margin-top: 22px;
    }

    @media (max-width: 600px) {
        .form-card {
            padding: 22px;
        }

        .form-header {
            padding: 23px;
        }

        .form-actions {
            flex-direction: column;
        }

        .save-btn,
        .cancel-btn {
            text-align: center;
            width: 100%;
        }
    }
</style>


<div class="form-container">

    <!-- HEADER -->
    <div class="form-header">

        <span>💙 DATA GURU</span>

        <h1>
            <?php echo e($action == 'edit' ? '✏️ Edit Data Guru' : '➕ Tambah Data Guru'); ?>

        </h1>

        <p>
            <?php echo e($action == 'edit'
                ? 'Perbarui informasi guru melalui formulir berikut.'
                : 'Lengkapi formulir berikut untuk menambahkan data guru baru.'); ?>

        </p>

    </div>


    <!-- FORM -->
    <div class="form-card">

        <h2>📋 Formulir Informasi Guru</h2>

        <p class="form-description">
            Isi informasi guru dengan lengkap dan benar.
            Kolom bertanda (*) wajib diisi.
        </p>


        <!-- PESAN ERROR -->
        <?php if($errors->any()): ?>

            <div class="error-box">

                <strong>⚠️ Terdapat kesalahan pada formulir:</strong>

                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <p>• <?php echo e($error); ?></p>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>

        <?php endif; ?>


        <form
            action="<?php echo e($action == 'edit' ? '/guru/'.$guru->id : '/guru'); ?>"
            method="POST"
        >

            <?php echo csrf_field(); ?>

            <?php if($action == 'edit'): ?>
                <?php echo method_field('PUT'); ?>
            <?php endif; ?>


            <!-- NAMA GURU -->
            <div class="form-group">

                <label for="nama">👩‍🏫 Nama Guru *</label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    placeholder="Masukkan nama lengkap guru"
                    value="<?php echo e(old('nama', $guru->nama)); ?>"
                    required
                >

            </div>


            <!-- NIP -->
            <div class="form-group">

                <label for="nip">🪪 NIP</label>

                <input
                    type="text"
                    id="nip"
                    name="nip"
                    placeholder="Masukkan nomor induk pegawai"
                    value="<?php echo e(old('nip', $guru->nip)); ?>"
                >

                <small class="form-hint">
                    NIP boleh dikosongkan jika tidak tersedia.
                </small>

            </div>


            <!-- MATA PELAJARAN -->
            <div class="form-group">

                <label for="mapel">📚 Mata Pelajaran *</label>

                <input
                    type="text"
                    id="mapel"
                    name="mapel"
                    placeholder="Contoh: Matematika"
                    value="<?php echo e(old('mapel', $guru->mapel)); ?>"
                    required
                >

            </div>


            <!-- EMAIL -->
            <div class="form-group">

                <label for="email">📧 Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Contoh: guru@email.com"
                    value="<?php echo e(old('email', $guru->email)); ?>"
                >

            </div>


            <!-- NO HP -->
            <div class="form-group">

                <label for="no_hp">📱 Nomor HP</label>

                <input
                    type="text"
                    id="no_hp"
                    name="no_hp"
                    placeholder="Masukkan nomor HP guru"
                    value="<?php echo e(old('no_hp', $guru->no_hp)); ?>"
                >

            </div>


            <!-- TOMBOL -->
            <div class="form-actions">

                <button type="submit" class="save-btn">
                    💾 Simpan Data
                </button>

                <a href="/guru" class="cancel-btn">
                    ✖ Batal
                </a>

            </div>

        </form>

    </div>


    <!-- FOOTER -->
    <div class="form-footer">
        💙 Website Data Guru Sekolah
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-tsilvi-laravel13\resources\views/guru_form.blade.php ENDPATH**/ ?>