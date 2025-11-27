<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: url('<?= BASE_URL ?>/assets/image/rsadvent.jpg') center/cover no-repeat;
        }

        .bg-cover {
            min-height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .bg-cover::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to bottom,
                rgba(0, 100, 0, 0.45),
                rgba(0, 120, 0, 0.30),
                rgba(0, 150, 0, 0.25)
            );
        }

        .card-login {
            position: relative;
            z-index: 1;
            width: 400px;
            background: #ffffff;
            border-radius: 20px;
            padding: 40px 35px;
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.12);
            text-align: center;
        }

        .logo {
            width: 230px;
            margin-bottom: 25px;
        }

        .input-group {
            position: relative;
            margin-bottom: 18px;
            width: 100%;
        }

        .input-group i {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #333;
            font-size: 15px;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px 10px 38px;
            border: 1.5px solid #000;
            border-radius: 8px;
            font-size: 14px;
            color: #000;
            background-color: #fff;
            outline: none;
            box-sizing: border-box;
        }

        .form-control:focus {
            border-color: #198754;
            box-shadow: 0 0 4px rgba(25,135,84,0.3);
        }

        .btn-green {
            width: 100%;
            background-color: #2ecc1e;
            border: none;
            border-radius: 50px;
            padding: 10px;
            color: #fff;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s ease;
        }

        .btn-green:hover {
            background-color: #26b11a;
            transform: scale(1.02);
        }

        .alert-error {
            background: #ffe5e5;
            color: #b30000;
            border: 1px solid #ff9999;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 14px;
            font-weight: 500;
        }

        footer {
            position: absolute;
            bottom: 20px;
            width: 100%;
            text-align: center;
            color: white;
            font-size: 13px;
            z-index: 1;
        }
    </style>
</head>

<body>

<div class="bg-cover">
    <div class="card-login">

        <img src="<?= BASE_URL ?>/assets/image/logo_rs.png" class="logo">

        <?php if (!empty($error)): ?>
            <div class="alert-error">
                <i class="fa-solid fa-triangle-exclamation"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="input-group">
                <i class="fa-solid fa-user-shield"></i>
                <input type="text" class="form-control" value="Admin" readonly>
            </div>

            <div class="input-group">
                <i class="fa-solid fa-envelope"></i>
                <input type="email" class="form-control" name="email" placeholder="Email Admin" required>
            </div>

            <div class="input-group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" class="form-control" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-green">Login</button>
        </form>
    </div>

    <footer>© 2025 RS Advent Manado | Sistem Pelaporan IGD</footer>
</div>

</body>
</html>
