<!DOCTYPE html>
<html>
<head>
    <title>Tambah User Baru</title>
    <style>
        body {
            background: #f8f9fa;
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        h2 {
            color: #2A7B2E;
        }
        .container {
            width: 420px;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            margin: auto;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        .btn-green {
            width: 100%;
            padding: 10px;
            background: #2A7B2E;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn-green:hover {
            background: #256927;
        }
        .alert-success {
            background: #d4edda;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            color: #155724;
        }
        .alert-error {
            background: #f8d7da;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            color: #721c24;
        }
    </style>
</head>
<body>

<h2>Tambah User Baru</h2>

<div class="container">

<?php if (!empty($msg)): ?>
    <div class="alert-success">
        <?= $msg ?>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert-error">
        <?= $error ?>
    </div>
<?php endif; ?>

<form method="POST">
    
    <label>Nama Lengkap</label>
    <input type="text" name="nama" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <label>Role</label>
    <select name="role" required>
        <option value="dokter">Dokter</option>
        <option value="lab">Laboratorium</option>
        <option value="admin">Admin</option>
        <option value="nakes">Nakes</option>
    </select>

    <button type="submit" class="btn-green">Simpan</button>
</form>

</div>

</body>
</html>
