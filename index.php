<?php
require 'koneksi.php';

// Mengambil total seluruh pesanan
$queryTotal = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_pesanan");
$dataTotal  = mysqli_fetch_assoc($queryTotal);
$totalPesanan = $dataTotal['total'];

// Mengambil total pesanan dengan status 'Diproses'
$queryDiproses = mysqli_query($conn, "SELECT COUNT(*) AS diproses FROM tb_pesanan WHERE status = 'Diproses'");
$dataDiproses  = mysqli_fetch_assoc($queryDiproses);
$totalDiproses = $dataDiproses['diproses'];

// Mengambil seluruh data pesanan diurutkan dari paling baru
$queryPesanan = mysqli_query($conn, "SELECT * FROM tb_pesanan ORDER BY id_pesanan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Antrean Pesanan - Kopi Nusantara</title>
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
            max-width: 1000px;
            margin: 0 auto;
        }
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            background: #ffffff;
            padding: 22px 28px;
            border-radius: 10px;
            border: 1px solid #e0d5c1;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .header-title h2 {
            color: #4e342e;
            font-size: 22px;
            margin-bottom: 4px;
        }
        .header-title p {
            color: #795548;
            font-size: 13.5px;
        }
        .btn-add {
            background-color: #4e342e;
            color: #ffffff;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
        }
        .btn-add:hover {
            background-color: #3e2723;
        }
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }
        .card-stat {
            background: #ffffff;
            padding: 18px 20px;
            border-radius: 8px;
            border: 1px solid #e0d5c1;
        }
        .card-stat h4 {
            color: #8d6e63;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }
        .card-stat .value {
            font-size: 22px;
            font-weight: 700;
            color: #4e342e;
        }
        .table-responsive {
            background: #ffffff;
            border-radius: 10px;
            border: 1px solid #e0d5c1;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        thead {
            background-color: #efebe9;
        }
        th {
            padding: 13px 16px;
            font-size: 13px;
            font-weight: 700;
            color: #4e342e;
            border-bottom: 2px solid #d7ccc8;
        }
        td {
            padding: 13px 16px;
            font-size: 13.5px;
            color: #4e342e;
            border-bottom: 1px solid #f4efe6;
            vertical-align: middle;
        }
        tbody tr:hover {
            background-color: #faf8f5;
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-diproses {
            background-color: #fef9c3;
            color: #854d0e;
            border: 1px solid #fde047;
        }
        .badge-selesai {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        .link-delete {
            background-color: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }
        .link-delete:hover {
            background-color: #fecaca;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header-section">
            <div class="header-title">
                <h2>Daftar Antrean Pesanan Meja</h2>
                <p>Pencatatan Pesanan Pelanggan — Kedai Kopi Nusantara</p>
            </div>
            <a href="tambah.php" class="btn-add">+ Catat Pesanan Baru</a>
        </div>

        <div class="summary-cards">
            <div class="card-stat">
                <h4>Total Pesanan Tercatat</h4>
                <div class="value"><?= $totalPesanan; ?> Pesanan</div>
            </div>
            <div class="card-stat">
                <h4>Pesanan Sedang Diproses</h4>
                <div class="value"><?= $totalDiproses; ?> Pesanan</div>
            </div>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Meja</th>
                        <th>Nama Pelanggan</th>
                        <th>Menu Pesanan</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($queryPesanan)) : 
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><strong><?= htmlspecialchars($row['no_meja']); ?></strong></td>
                            <td><?= htmlspecialchars($row['nama_pelanggan']); ?></td>
                            <td><?= htmlspecialchars($row['menu_pesanan']); ?></td>
                            <td><?= (int)$row['jumlah']; ?> Porsi</td>
                            <td>
                                <?php if ($row['status'] == 'Diproses') : ?>
                                    <span class="badge badge-diproses">Diproses</span>
                                <?php elseif ($row['status'] == 'Selesai') : ?>
                                    <span class="badge badge-selesai">Selesai</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="hapus.php?id=<?= $row['id_pesanan']; ?>" 
                                   class="link-delete" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?')">
                                   Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>