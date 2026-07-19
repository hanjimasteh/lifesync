<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | Manager Self</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="../assets/css/login.css">

</head>

<body>

<div class="login-container">

    <div class="login-card">

        <div class="login-logo">

            <h1>Manager Self</h1>

            <p>Buat Akun Baru</p>

        </div>

        <form action="process_register.php" method="POST">

            <div class="input-group">

                <label>Nama Lengkap</label>

                <div class="input-box">

                    <i class="fa-solid fa-user"></i>

                    <input
                        type="text"
                        name="fullname"
                        placeholder="Masukkan nama lengkap"
                        required>

                </div>

            </div>

            <div class="input-group">

                <label>Username</label>

                <div class="input-box">

                    <i class="fa-solid fa-at"></i>

                    <input
                        type="text"
                        name="username"
                        placeholder="Masukkan username"
                        required>

                </div>

            </div>

            <div class="input-group">

                <label>Email</label>

                <div class="input-box">

                    <i class="fa-solid fa-envelope"></i>

                    <input
                        type="email"
                        name="email"
                        placeholder="Masukkan email"
                        required>

                </div>

            </div>

            <div class="input-group">

                <label>Password</label>

                <div class="input-box">

                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required>

                </div>

            </div>

            <div class="input-group">

                <label>Konfirmasi Password</label>

                <div class="input-box">

                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        name="confirm_password"
                        placeholder="Ulangi password"
                        required>

                </div>

            </div>

            <button type="submit">

                Daftarw

            </button>

        </form>

        <p class="register-link">

            Sudah punya akun?

            <a href="login.php">

                Masuk Sekarang

            </a>

        </p>

    </div>

</div>

</body>

</html>