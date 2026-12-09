


<?php $__env->startSection('title', 'Login Admin'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .login-container {
        max-width: 440px;
        margin: 35px auto;
        position: relative;
    }

    .login-card {
        background: white;
        padding: 35px;
        border-radius: 22px;
        border: 1px solid #dceeff;
        box-shadow: 0 8px 25px rgba(50, 110, 160, 0.09);
    }

    /* LOGO RPL */
    .login-logo {
        width: 110px;
        height: 110px;
        object-fit: contain;
        display: block;
        margin: 0 auto 18px;
        padding: 8px;
        background: #f0f8ff;
        border-radius: 22px;
    }

    .login-title {
        text-align: center;
        color: #2478b9;
        font-size: 26px;
        margin-bottom: 8px;
    }

    .login-subtitle {
        text-align: center;
        color: #8aa0b4;
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 28px;
    }

    .login-form label {
        display: block;
        color: #315575;
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .login-form input {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #d5e6f3;
        border-radius: 10px;
        background: #f9fcff;
        color: #315575;
        outline: none;
        margin-bottom: 20px;
        font-size: 14px;
        transition: 0.3s;
        box-sizing: border-box;
    }

    .login-form input:focus {
        border-color: #398bc9;
        box-shadow: 0 0 0 3px rgba(57, 139, 201, 0.12);
    }

    .login-form input::placeholder {
        color: #a9bac9;
    }

    .login-btn {
        width: 100%;
        padding: 13px;
        background: linear-gradient(135deg, #398bc9, #1769aa);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .login-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 13px rgba(39, 120, 185, 0.2);
    }

    .login-error {
        background: #fff0f0;
        border: 1px solid #ffd1d1;
        color: #d34c4c;
        padding: 12px 14px;
        border-radius: 10px;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .login-info {
        background: #edf7ff;
        border-radius: 12px;
        padding: 15px;
        margin-top: 23px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .login-info span {
        font-size: 20px;
    }

    .login-info p {
        color: #64829d;
        font-size: 12px;
        line-height: 1.7;
    }

    .login-footer {
        text-align: center;
        color: #9aafc1;
        font-size: 12px;
        margin-top: 20px;
    }

    @media(max-width: 500px) {
        .login-container {
            margin: 45px auto 15px;
            padding: 0 12px;
        }

        .login-card {
            padding: 25px 20px;
        }
    }
</style>

<div class="login-container">

    <div class="login-card">

        <!-- FOTO LOGO RPL -->
        <img
            src="<?php echo e(asset('images/RPL.jpeg')); ?>"
            alt="Logo Jurusan RPL"
            class="login-logo"
        >

        <!-- JUDUL -->
        <h1 class="login-title">
            Login Admin
        </h1>

        <p class="login-subtitle">
            Selamat datang kembali!
            Silakan masuk untuk mengelola data guru.
        </p>

        <!-- PESAN ERROR -->
        <?php if(session('error')): ?>
            <div class="login-error">
                ⚠️ <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="login-error">
                ⚠️ <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <!-- FORM LOGIN -->
        <form action="/login" method="POST" class="login-form">

            <?php echo csrf_field(); ?>

            <label>Email Admin</label>

            <input
                type="email"
                name="email"
                value="<?php echo e(old('email')); ?>"
                placeholder="Masukkan email admin"
                required
                autocomplete="username"
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
                autocomplete="current-password"
            >

            <button type="submit" class="login-btn">
                Login Sekarang →
            </button>

        </form>

        <!-- INFORMASI -->
        <div class="login-info">
            <span>💡</span>

            <p>
                <strong>Informasi Admin</strong><br>
                Hanya admin yang dapat menambah,
                mengedit, dan menghapus data guru.
            </p>
        </div>

    </div>

    <div class="login-footer">
        💙 Website Data Guru SMKN 4 Tasikmalaya
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-tsilvi-laravel13\resources\views/login.blade.php ENDPATH**/ ?>