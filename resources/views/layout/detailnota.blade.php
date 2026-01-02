<?php
include 'koneksi.php'; // Koneksi ke database

session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

// Ambil 'nowo' dari parameter URL
$nowo = isset($_GET['nowo']) ? $_GET['nowo'] : '';

// Jika 'nowo' kosong, tampilkan pesan error atau arahkan ke halaman lain
if (empty($nowo)) {
    die("Nomor nota tidak ditemukan.");
}

// Query untuk mengambil data nota berdasarkan 'nowo'
$query = mysqli_query($conn, "SELECT * FROM nota WHERE nowo = '$nowo'");
$data = mysqli_fetch_array($query);
if (!$data) {
    die("Data nota tidak ditemukan.");
}

// Format tanggal
$tanggal = date('d/m/Y', strtotime($data['tanggalinput']));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Detail Nota</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <!-- Wrapper Halaman -->
    <div id="wrapper">
        <!-- Konten Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Konten Utama -->
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <!-- Konten Navbar -->
                </nav>

                <!-- Konten Halaman -->
                <div class="container-fluid">
                    <h1 class="h3 mb-2 text-gray-800">Table</h1>

                    <div class="form">
                        <label class="form-label" style="display: flex; flex-direction: column; align-items: center; text-align: center; font-size: large;">DETAIL NOTA: <?php echo htmlspecialchars($data['nowo']); ?></label>
                        <hr>
                        <a class="btn btn-danger btn-sm" href="notalihat.php">Kembali</a>
                        <div class="form-element">
                            <label class="form-label" style="display: inline-block; width: 100px;">NOWO</label>
                            <input class="form-control" value="<?php echo htmlspecialchars($data['nowo']); ?>" style="display: inline-block; width: calc(100% - 110px);" readonly>
                        </div>

                        <div class="form-element">
                            <label class="form-label" style="display: inline-block; width: 100px;">TANGGAL</label>
                             <input class="form-control" value="<?php echo htmlspecialchars($data['tanggalinput']); ?>" style="display: inline-block; width: calc(100% - 110px);" readonly>
                        </div>

                        <div class="form-element">
                            <label class="form-label" style="display: inline-block; width: 100px;">NOPOL</label>
                            <input class="form-control" value="<?php echo htmlspecialchars($data['nopol']); ?>" style="display: inline-block; width: calc(100% - 110px);" readonly>
                        </div>

                        <div class="form-element">
                            <label class="form-label" style="display: inline-block; width: 100px;">Id Pegawai</label>
                            <input class="form-control" value="<?php echo htmlspecialchars($data['idpegawai']); ?>" style="display: inline-block; width: calc(100% - 110px);" readonly>
                        </div>
                        <div class="form-element">
                            <label class="form-label" style="display: inline-block; width: 100px;">Keluhan</label>
                            <input class="form-control" value="<?php echo htmlspecialchars($data['keluhan']); ?>" style="display: inline-block; width: calc(100% - 110px);" readonly>
                        </div>
                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Detail Nota: <?php echo htmlspecialchars($nowo); ?></h6>
                        </div>

                       <div class="mb-3">
                    <a type="button" class="btn btn-success" href="detailnotatambah.php?nowo=<?php echo htmlspecialchars($data['nowo']); ?>">Tambah</a>
                    <a type="button" class="btn btn-warning" href="notacetak.php?nowo=<?php echo htmlspecialchars($data['nowo']); ?>" style="color:white;">Cetak</a>
                </div>

                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Barang dan Jasa</th>
                                            <th>Quantity</th>
                                            <th>Harga</th>
                                            <th>Subtotal Sparepart</th>
                                            <th>Subtotal Service</th>
                                            <th>Subtotal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <?php
                                    // Query detail nota
                                    $query_detail = mysqli_query($conn, "SELECT 
                                    dn.nowo,
                                    dn.nomorbarangdanjasa,   
                                    s.namabarangdanjasa, 
                                    dn.quantity,
                                    s.harga,  
                                    n.subtotalsparepart, 
                                    n.subtotalservice,
                                    (s.harga * dn.quantity) + n.subtotalsparepart + n.subtotalservice AS subtotal
                                FROM detailnota dn
                                JOIN nota n ON n.nowo = dn.nowo
                                JOIN sparepartdanjasa s ON dn.nomorbarangdanjasa = s.nomorbarangdanjasa
                                WHERE dn.nowo = '$nowo'");

                                                                        $index = 1;
                                                                        ?>
                                                                        <tbody>
                                    <?php
                                    $total_harga = 0;
                                    $total_subsparepart = 0;
                                    $total_subservice = 0;
                                    $total_subtotal = 0;

                                    while ($data_detail = mysqli_fetch_array($query_detail)) {
                                        $total_harga += $data_detail['harga'];
                                        $total_subsparepart += $data_detail['subtotalsparepart'];
                                        $total_subservice += $data_detail['subtotalservice'];
                                        $total_subtotal += $data_detail['subtotal'];
                                    ?>
                                        <tr>
                                            <td><?php echo $index++; ?></td>
                                            <td><?php echo htmlspecialchars($data_detail['namabarangdanjasa']); ?></td>
                                            <td><?php echo htmlspecialchars($data_detail['quantity']); ?></td>
                                            <td><?php echo number_format($data_detail['harga'], 0, ',', '.'); ?></td>
                                            <td><?php echo number_format($data_detail['subtotalsparepart'], 0, ',', '.'); ?></td>
                                            <td><?php echo number_format($data_detail['subtotalservice'], 0, ',', '.'); ?></td>
                                            <td><?php echo number_format($data_detail['subtotal'], 0, ',', '.'); ?></td>

                                            <td>
                                                <a class="btn btn-primary btn-sm" href="detailnotaubah.php?nowo=<?php echo htmlspecialchars($data_detail['nowo']); ?>&nomorbarangdanjasa=<?php echo urlencode($data_detail['nomorbarangdanjasa']); ?>">Ubah</a> |
                                                <a class="btn btn-danger btn-sm" href="detailnotahapus.php?nowo=<?php echo htmlspecialchars($data_detail['nowo']); ?>&nomorbarangdanjasa=<?php echo urlencode($data_detail['nomorbarangdanjasa']); ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                    <tr>
                                        <td colspan="6" style="text-align: center;"><strong>TOTAL NOTA</strong></td>
                                        <td><strong><?php echo number_format($total_subtotal, 0, ',', '.'); ?></strong></td>
                                        <td></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- End of Konten Utama -->

        </div>
        <!-- End of Konten Wrapper -->
    </div>
    <!-- End of Wrapper Halaman -->

    <!-- Sertakan script yang diperlukan -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
</body>

</html>

<?php
// Update kolom total di tabel nota setelah perubahan detailnota
mysqli_query($conn, "
    UPDATE nota 
    SET total = (
        SELECT 
            IFNULL(SUM(
                (s.harga * dn.quantity) + n.subtotalsparepart + n.subtotalservice
            ), 0)
        FROM detailnota dn
        JOIN nota n ON n.nowo = dn.nowo
        JOIN sparepartdanjasa s ON dn.nomorbarangdanjasa = s.nomorbarangdanjasa
        WHERE dn.nowo = '$nowo'
    )
    WHERE nowo = '$nowo'
");
?>