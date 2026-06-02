<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Hotel Grand Hann</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
            overflow: hidden;
            position: relative;
        }

        body::before, body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.3;
            animation: float 6s ease-in-out infinite;
        }
        body::before {
            width: 400px; height: 400px;
            background: #c6a04a;
            top: -100px; right: -100px;
        }
        body::after {
            width: 350px; height: 350px;
            background: #1e88e5;
            bottom: -80px; left: -80px;
            animation-delay: 3s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-30px); }
        }

        .register-container {
            display: flex;
            width: 900px;
            max-width: 95%;
            min-height: 580px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.4);
            position: relative;
            z-index: 1;
        }

        .register-brand {
            flex: 1;
            background: linear-gradient(160deg, #1a3a4a 0%, #0d2137 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .register-brand::before {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(198,160,74,0.15) 0%, transparent 70%);
            bottom: -50px; left: -50px;
            border-radius: 50%;
        }

        .brand-logo {
            width: 80px; height: 80px;
            background: linear-gradient(135deg, #c6a04a, #e8c96d);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Outfit', sans-serif;
            font-size: 36px; font-weight: 700; color: #0d2137;
            margin-bottom: 20px;
            box-shadow: 0 8px 24px rgba(198,160,74,0.3);
        }

        .brand-name {
            font-family: 'Outfit', sans-serif;
            font-size: 14px; font-weight: 600;
            letter-spacing: 4px; color: #c6a04a;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .brand-title {
            font-family: 'Outfit', sans-serif;
            font-size: 28px; font-weight: 700;
            color: #fff; margin-bottom: 16px;
        }

        .brand-desc {
            color: rgba(255,255,255,0.5);
            font-size: 14px; text-align: center;
            line-height: 1.6; max-width: 260px;
        }

        .register-form-panel {
            flex: 1;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px 40px;
        }

        .register-form-panel h2 {
            font-family: 'Outfit', sans-serif;
            font-size: 26px; color: #1a1a2e;
            margin-bottom: 6px;
        }

        .register-form-panel .subtitle {
            color: #999; font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 13px; font-weight: 500;
            color: #555; margin-bottom: 5px;
        }

        .form-group input {
            width: 100%; padding: 11px 14px;
            border: 1.5px solid #e0e0e0;
            border-radius: 10px; font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-group input:focus {
            border-color: #c6a04a;
            box-shadow: 0 0 0 3px rgba(198,160,74,0.1);
        }

        .btn-register {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, #c6a04a, #a8873a);
            color: #fff; border: none;
            border-radius: 10px; font-size: 15px;
            font-weight: 600; cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            margin-top: 8px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(198,160,74,0.35);
        }

        .form-footer {
            text-align: center;
            margin-top: 18px;
            font-size: 14px; color: #999;
        }

        .form-footer a {
            color: #c6a04a;
            text-decoration: none;
            font-weight: 600;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 14px;
        }

        .alert-error {
            background: #fce4ec;
            color: #c62828;
            border: 1px solid #ef9a9a;
        }

        @media (max-width: 768px) {
            .register-container { flex-direction: column; }
            .register-brand { padding: 30px; min-height: auto; }
            .register-form-panel { padding: 30px; }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-brand">
            <div class="brand-logo">H</div>
            <div class="brand-name">Hotel</div>
            <div class="brand-title">GRAND HANN</div>
            <p class="brand-desc">Daftarkan akun karyawan baru untuk mengakses Sistem Operasional Hotel Grand Hann.</p>
        </div>

        <div class="register-form-panel">
            <h2>Buat Akun Baru ✨</h2>
            <p class="subtitle">Isi data di bawah untuk mendaftarkan akun</p>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-error"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('auth/process_register') ?>">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Masukkan nama lengkap" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="contoh@hotel.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Minimal 6 karakter" minlength="6" required>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="confirm_password" placeholder="Ulangi password" minlength="6" required>
                </div>
                <button type="submit" class="btn-register">Daftar Sekarang</button>
            </form>

            <p class="form-footer">Sudah punya akun? <a href="<?= base_url('auth/login') ?>">Masuk</a></p>
        </div>
    </div>
</body>
</html>
