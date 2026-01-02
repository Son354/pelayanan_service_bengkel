<?php
include 'koneksi.php';

session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

$nowo = isset($_GET['nowo']) ? $_GET['nowo'] : '';
if (empty($nowo)) {
    die("Nomor nota tidak ditemukan.");
}

// Query: nota → kendaraan (nopol), kendaraan → pemilik (idpemilik), nota → pegawai (idpegawai)
$query = mysqli_query($conn, "SELECT n.*, k.nopol, k.tipe, k.unit, p.nama, pg.namapegawai 
    FROM nota n
    JOIN kendaraan k ON n.nopol = k.nopol
    JOIN pemilik p ON k.idpemilik = p.idpemilik
    JOIN pegawai pg ON n.idpegawai = pg.idpegawai
    WHERE n.nowo = '$nowo'");
$data = mysqli_fetch_array($query);

if (!$data) {
    die("Data nota tidak ditemukan.");
}

$tanggal = date('d/m/Y', strtotime($data['tanggalinput']));
$nama = !empty($data['nama']) ? $data['nama'] : '(Pemilik Tidak Diketahui)';
$namapegawai = !empty($data['namapegawai']) ? $data['namapegawai'] : '(Petugas Tidak Diketahui)';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Notacetak</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        @page {
            size: A4;
            margin: 20mm 15mm 20mm 15mm;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f1f1f1;
        }
        .nota-a4 {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 20px 15px;
            background: #fff;
            border: 1px solid #ccc;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
        }
        .nota-header {
            text-align: center;
            margin-bottom: 10px;
        }
        .nota-header img {
            width: 220px;
            height: auto;
        }
        .nota-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .nota-info .left {
            width: 55%;
        }
        .nota-info .right {
            width: 40%;
            text-align: left;
            font-size: 1rem;
        }
        .nota-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 0.95rem;
        }
        .nota-table th, .nota-table td {
            border: 1px solid #888;
            padding: 7px 4px;
            text-align: center;
        }
        .nota-table th {
            background: #f7f7f7;
        }
        .total-row td {
            font-weight: bold;
            background: #f7f7f7;
        }
        .nota-footer {
            margin-top: 40px;
            display: flex;
            justify-content: flex-end;
        }
        .ttd {
            text-align: center;
            min-width: 180px;
        }
        .ttd img {
            width: 90px;
            opacity: 0.4;
            margin-bottom: 10px;
        }
        @media print {
            body {
                background: none;
            }
            .nota-a4 {
                box-shadow: none;
                border: none;
            }
        }
    </style>
</head>
<body>
    <div class="nota-a4">
        <div class="nota-header">
            <img src="images/ChatGPT_Image_Apr_9__2025__11_01_36_AM-removebg-preview.png" alt="">
            <div style="font-size:1rem; margin-top:5px;">
                <strong>NUSANTARA MOTOR SYSTEM, TUNEUP, GANTI OLI <br>
                REPARASI SERVICE AC MOBIL, DLL <br>
                JL. JAKARTA RAYA NO.11A JAKARTA-PUSAT <br>
                HP. 08118503792</strong>
            </div>
        </div>
        <div class="nota-info">
            <div class="left">
                <img src="../images/anantaa.png" alt="" style="width: 120px; height: auto;"> <br>
                <strong style="font-size:large;">
                    BON/NOTA No. <?php echo htmlspecialchars($data['nowo']); ?>
                </strong>
            </div>
            <div class="right">
                Jakarta, <?php echo $tanggal; ?><br>
                Kepada Yth: <strong><?php echo htmlspecialchars($nama); ?></strong><br>
                Tipe: <?php echo htmlspecialchars($data['tipe']); ?><br>
                Unit: <?php echo htmlspecialchars($data['unit']); ?><br>
                NOPOL: <?php echo htmlspecialchars($data['nopol']); ?><br>
                Peron: <?php echo htmlspecialchars($data['diagnosamekanik']); ?>
            </div>
        </div>
        <table class="nota-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang dan Jasa</th>
                    <th>Quantity</th>
                    <th>Keluhan</th>
                    <th>Harga</th>
                    <th>Subtotal Sparepart</th>
                    <th>Subtotal Service</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Query untuk detail nota
                $query_detail = mysqli_query($conn, "SELECT dn.nowo, s.namabarangdanjasa, n.subtotalsparepart, n.subtotalservice, dn.quantity,n.keluhan, s.harga, 
                                                        (dn.quantity * s.harga) + n.subtotalsparepart + n.subtotalservice AS subtotal
                                                        FROM detailnota dn
                                                        JOIN sparepartdanjasa s ON dn.nomorbarangdanjasa = s.nomorbarangdanjasa
                                                        JOIN nota n ON n.nowo = dn.nowo
                                                        WHERE dn.nowo = '$nowo'");

                $total = 0;  // Inisialisasi total harga
                $no = 1; // Tambahkan variabel nomor urut
                while ($data_detail = mysqli_fetch_array($query_detail)) {
                    $total += $data_detail['subtotal'];  // Tambahkan subtotal
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($data_detail['namabarangdanjasa']); ?></td>
                        <td><?php echo htmlspecialchars($data_detail['quantity']); ?></td>
                        <td><?php echo htmlspecialchars($data_detail['keluhan']); ?></td>
                        <td><?php echo number_format($data_detail['harga'], 0, ',', '.'); ?></td>
                        <td><?php echo number_format($data_detail['subtotalsparepart'], 0, ',', '.'); ?></td>
                        <td><?php echo number_format($data_detail['subtotalservice'], 0, ',', '.'); ?></td>
                        <td><?php echo number_format($data_detail['subtotal'], 0, ',', '.'); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="7" style="text-align: right;">Total</td>
                    <td><?php echo number_format($total, 0, ',', '.'); ?></td>
                </tr>
            </tfoot>
        </table>
        <div class="nota-footer">
            <div class="ttd">
                <img src="../images/stempel.png" alt="">
                <div><strong>Hormat Kami,</strong></div>
                <br><br>
                <div><strong><?php echo htmlspecialchars($namapegawai); ?></strong></div>
            </div>
        </div>
    </div>
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>