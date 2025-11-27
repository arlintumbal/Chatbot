<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <style>
        body { background:#f8f9fa; font-family:Arial; padding:20px; }
        .container {
            width:400px; margin:auto; background:white; padding:25px;
            border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);
        }
        input, select {
            width:100%; padding:10px; margin:10px 0;
            border-radius:6px; border:1px solid #ccc;
        }
        .btn-green {
            background:#2A7B2E; color:white; padding:12px;
            width:100%; border:none; border-radius:6px; cursor:pointer;
        }
    </style>
</head>
<body>

<h2>Edit User</h2>

<div class="container">

<?php if (!empty($error)): ?>
    <div style="background:#f8d7da; padding:10px; border-radius:6px; color:#721c24;">
        <?= $error ?>
    </div>
<?php endif; ?>

<form method="POST">

    <label>Email</label>
    <input type="email" name="email" value="<?= $user['email'] ?>" required>

    <label>Nama Lengkap</label>
    <input type="text" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" required>

    <label>Role</label>
    <select name="role">
        <option value="admin"  <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
        <option value="dokter" <?= $user['role']=='dokter'?'selected':'' ?>>Dokter</option>
        <option value="lab"    <?= $user['role']=='lab'?'selected':'' ?>>Laboratorium</option>
        <option value="nakes"  <?= $user['role']=='nakes'?'selected':'' ?>>Nakes</option>
    </select>


    <button class="btn-green">Simpan Perubahan</button>

</form>

</div>

</body>
</html>
