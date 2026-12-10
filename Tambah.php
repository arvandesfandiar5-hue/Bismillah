<?php
require 'koneksi.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_meja        = trim($_POST['no_meja'] ?? '');
    $nama_pelanggan = trim($_POST['nama_pelanggan'] ?? '');
    $menu_pesanan   = trim($_POST['menu_pesanan'] ?? '');
    $jumlah         = trim($_POST['jumlah'] ?? '');

    if ($nama_pelanggan === '' || $no_meja === '' || $menu_pesanan === '' || $jumlah === '') {
        $error = "Semua field wajib diisi !";
    } elseif ((int)$jumlah <= 0) {
        $error = "Jumlah porsi harus lebih dari 0 !";
    } else {
        $no_meja_safe        = mysqli_real_escape_string($conn, $no_meja);
        $nama_pelanggan_safe = mysqli_real_escape_string($conn, $nama_pelanggan);
        $menu_pesanan_safe   = mysqli_real_escape_string($conn, $menu_pesanan);
        $jumlah_safe         = (int)$jumlah;
        $status              = 'Diproses';

        $sql = "INSERT INTO tb_pesanan (no_meja, nama_pelanggan, menu_pesanan, jumlah, status) 
                VALUES ('$no_meja_safe', '$nama_pelanggan_safe', '$menu_pesanan_safe', $jumlah_safe, '$status')";

        if (mysqli_query($conn, $sql)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menyimpan pesanan: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Pesanan Baru - Kopi Nusantara</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f7f5f0;
            color: #333333;
            padding: 30px 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
        }
        .form-card {
            background: #ffffff;
            padding: 28px;
            border-radius: 10px;
            border: 1px solid #e0d5c1;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .form-header {
            margin-bottom: 20px;
            border-bottom: 1px solid #efebe9;
            padding-bottom: 14px;
        }
        .form-header h2 {
            color: #4e342e;
            font-size: 20px;
            margin-bottom: 4px;
        }
        .form-header p {
            color: #795548;
            font-size: 13px;
        }
        .alert-error {
            background-color: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 12px 15px;
            border-radius: 6px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 18px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: #4e342e;
            margin-bottom: 6px;
        }
        .form-group input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d7ccc8;
            border-radius: 6px;
            font-size: 14px;
            color: #333333;
        }
        .form-group input:focus {
            outline: none;
            border-color: #4e342e;
        }
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 22px;
        }
        .btn-submit {
            background-color: #4e342e;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-submit:hover {
            background-color: #3e2723;
        }
        .btn-back {
            background-color: #efebe9;
            color: #4e342e;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
        }
        .btn-back:hover {
            background-color: #d7ccc8;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h2>Catat Pesanan Baru</h2>
                <p>Masukkan detail pesanan pelanggan — Kedai Kopi Nusantara</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert-error"><?= htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="no_meja">Nomor Meja</label>
                    <input type="text" id="no_meja" name="no_meja" placeholder="Contoh: M-01" value="<?= htmlspecialchars($_POST['no_meja'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="nama_pelanggan">Nama Pelanggan</label>
                    <input type="text" id="nama_pelanggan" name="nama_pelanggan" placeholder="Masukkan nama pelanggan" value="<?= htmlspecialchars($_POST['nama_pelanggan'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="menu_pesanan">Menu Pesanan</label>
                    <input type="text" id="menu_pesanan" name="menu_pesanan" placeholder="Contoh: Caramel Macchiato Ice" value="<?= htmlspecialchars($_POST['menu_pesanan'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="jumlah">Jumlah Porsi</label>
                    <input type="number" id="jumlah" name="jumlah" placeholder="Contoh: 2" value="<?= htmlspecialchars($_POST['jumlah'] ?? ''); ?>">
                </div>

                <div class="form-actions">
                    <button type="submit" name="simpan" class="btn-submit">Simpan Pesanan</button>
                    <a href="index.php" class="btn-back">Batal</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>