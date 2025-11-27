<!DOCTYPE html>
<html>
<head>
    <title>Manajemen User</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 25px 40px;
            color: #000;
        }

        h2 {
            color: #0f5132;
            margin-bottom: 15px;
            font-weight: 600;
        }

        /* Tombol */
        .btn {
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            font-size: 14px;
            transition: .2s ease;
        }

        .btn-add {
            background: #198754;
        }
        .btn-add:hover {
            background: #157347;
        }

        .btn-edit {
            background: #0d6efd;
        }
        .btn-edit:hover {
            background: #0b5ed7;
        }

        .btn-delete {
            background: #dc3545;
        }
        .btn-delete:hover {
            background: #bb2d3b;
        }

        .btn-logout {
            float: right;
            background: #dc3545;
        }
        .btn-logout:hover {
            background: #bb2d3b;
        }

        /* Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        th {
            padding: 12px;
            background: #0f5132;
            color: white;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e6e6e6;
        }

        tr:nth-child(even) {
            background: #f4f9f6;
        }

        tr:hover {
            background: #e9f7ef;
        }

        .action-buttons a {
            margin-right: 6px;
        }

        .header-box {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .logo-header {
            width: 60px;
            cursor: pointer;
            transition: transform 0.8s ease;
        }

        .logo-header.rotate {
            transform: rotate(360deg);
        }

        /* Persempit kolom aksi */
        table td.aksi-col {
            width: 120px;        /* sesuaikan kebutuhan */
            text-align: center;
            padding: 6px 0;      /* padding kecil biar tidak terlalu tinggi */
        }

        /* Agar tombol sejajar dan tidak membuat baris tinggi */
        .aksi-wrapper {
            display: flex;
            justify-content: center;
            gap: 6px;
        }
        .aksi-wrapper a {
            padding: 5px 10px;
            font-size: 12px;
            border-radius: 6px;
        }

    </style>
</head>

<script>
function rotateLogo() {
    const logo = document.querySelector('.logo-header');

    // Tambahkan class rotate
    logo.classList.add('rotate');

    // Hapus class setelah animasi selesai (supaya bisa diklik lagi)
    setTimeout(() => {
        logo.classList.remove('rotate');
    }, 800);
}
</script>

<body>
    <!-- HEADER LOGO + TITLE -->
<div style="
    text-align: center;
    margin-bottom: 20px;
    margin-top: 10px;
">
    <!-- Logo -->
    <img src="<?= BASE_URL ?>/assets/image/logo_rs.png"
         alt="Logo RS Advent"
         style="
            width: 150px;        /* Membesarkan logo */
            cursor: pointer;
            transition: transform .6s ease;
         "
         onclick="this.style.transform = 'rotate(360deg)'; setTimeout(()=>this.style.transform='rotate(0deg)',600);">

    <!-- Judul -->
    <h2 style="
        color: #054a09ff;
        margin-top: 10px;
        font-size: 28px;
        font-weight: 700;
    ">
        Manajemen User
    </h2>
</div>



<a href="<?= BASE_URL ?>/Admin/logout" class="btn btn-logout">Logout</a>

<a href="<?= BASE_URL ?>/Admin/addUser" class="btn btn-add">+ Tambah User Baru</a>

<table>
    <tr>
        <th>ID</th>
        <th>Email</th>
        <th>Role</th>
        <th>Dibuat Pada</th>
        <th>Aksi</th>
    </tr>

    <?php if (!empty($users)): ?>
        <?php $no = 1; ?>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $u['email'] ?></td>
                <td><?= $u['role'] ?></td>
                <td><?= $u['created_at'] ?></td>

                <td class="aksi-col">
                    <div class="aksi-wrapper">
                        <a href="<?= BASE_URL ?>/Admin/editUser/<?= $u['id'] ?>" class="btn btn-edit">Edit</a>
                        <a href="<?= BASE_URL ?>/Admin/deleteUser/<?= $u['id'] ?>" 
                        onclick="return confirm('Yakin mau hapus user ini?')"
                        class="btn btn-delete">
                        Delete
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="5" style="text-align:center; padding:15px;">Belum ada user terdaftar</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>
