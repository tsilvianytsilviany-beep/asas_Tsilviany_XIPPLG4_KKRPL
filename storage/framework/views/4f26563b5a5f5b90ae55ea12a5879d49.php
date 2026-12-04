
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login PPLG</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(
                135deg,
                #dff4f0,
                #fce9ef,
                #eaf5f8
            );
        }

        .container {
            width: 90%;
            max-width: 400px;
            background: white;
            padding: 35px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        /* LOGO SEKOLAH */
        .logo {
            width: 95px;
            height: 95px;
            background: white;
            border-radius: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 5px auto 15px;
            padding: 8px;
            box-shadow: 0 5px 15px rgba(39, 140, 145, 0.10);
        }

        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .school-name {
            color: #278c91;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin-bottom: 12px;
        }

        h2 {
            color: #278c91;
            margin-bottom: 25px;
        }

        .input-group {
            margin-bottom: 18px;
            text-align: left;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-size: 14px;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5e5e3;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
        }

        .input-group input:focus {
            border-color: #278c91;
        }

        .password-box {
            position: relative;
        }

        .password-box input {
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 17px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #278c91;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 8px;
        }

        button:hover {
            background: #20777b;
        }

        .error {
            background: #ffe5e5;
            color: #d63031;
            padding: 10px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .footer {
            margin-top: 25px;
            color: #999;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="logo">
            <img src="<?php echo e(asset('images/pplg.jpeg')); ?>"
                 alt="Logo SMKN 4 Tasikmalaya">
        </div>

        <p class="school-name">SMKN 4 TASIKMALAYA</p>

        <h2>LOGIN PPLG</h2>

        <?php if($errors->any()): ?>
            <p class="error"><?php echo e($errors->first()); ?></p>
        <?php endif; ?>

        <form action="/login" method="POST">
            <?php echo csrf_field(); ?>

            <div class="input-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    placeholder="Masukkan email"
                    value="<?php echo e(old('email')); ?>"
                    required
                >
            </div>

            <div class="input-group">
                <label>Password</label>

                <div class="password-box">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Masukkan password"
                        required
                    >

                    <span
                        class="toggle-password"
                        onclick="togglePassword()"
                    >👁</span>
                </div>
            </div>

            <button type="submit">Login</button>
        </form>

        <div class="footer">
            © 2026 Jurusan PPLG - SMKN 4 Tasikmalaya
        </div>

    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');

            if (password.type === 'password') {
                password.type = 'text';
            } else {
                password.type = 'password';
            }
        }
    </script>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-tsilviany-laravel13\resources\views/login.blade.php ENDPATH**/ ?>