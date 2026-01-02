<?php
require 'koneksi.php';

session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

$query = "SELECT id, username FROM users LIMIT 1";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$username = $row ? htmlspecialchars($row['username']) : 'Guest';
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Nota</title>

    <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <style>
        .bg-gradient-primary-custom {
            background-color:rgb(34, 190, 182) !important;
            background-image: linear-gradient(180deg, #4e59df 10%,rgb(34, 185, 190) 100%) !important;
        }
    </style>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary-custom sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard.php">
             
                <div class="sidebar-brand-text mx-3">NUSANTARA <sup></sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Tabel
            </div>

            <!-- Nav Item - Pages Collapse Menu -->

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
    <a class="nav-link" href="pemiliklihat.php">
        <i class="fas fa-fw fa-user-shield"></i> <!-- Ikon untuk Pemilik (owner) -->
        <span>Pemilik</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="kendaraanlihat.php">
        <i class="fas fa-fw fa-car-alt"></i> <!-- Ikon untuk Kendaraan -->
        <span>Kendaraan</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="notalihat.php">
        <i class="fas fa-fw fa-file-invoice-dollar"></i> <!-- Ikon untuk Nota -->
        <span>Nota</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="sparepartdanjasalihat.php">
        <i class="fas fa-fw fa-tools"></i> <!-- Ikon untuk Sparepart & Jasa -->
        <span>Sparepart dan Jasa</span>
    </a>
</li>
            </li>
            <li class="nav-item">
    <a class="nav-link" href="pegawailihat.php">
        <i class="fas fa-fw fa-user-tie"></i> <!-- atau pilih ikon lain dari atas -->
        <span>Pegawai</span>
    </a>
</li>


            <!-- Divider -->
            <hr class="sidebar-divider">

            
            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <form class="form-inline">
                        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                            <i class="fa fa-bars"></i>
                        </button>
                    </form>

                    <!-- Topbar Search -->
                    <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

                        
                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo $username; ?></span>
                                <img class="img-profile rounded-circle"
                                    src="images/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Table</h1>
                    
                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Nota</h6>
                        </div>
                        
                        <div class="card-body">
                        <a href="notatambah.php" class="btn btn-warning mb-3 text-white">
                        <i class="fas fa-file-invoice-dollar"></i> + Tambah Nota
                        </a>

                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                        <th>Nota</th>
                                        <th>Tanggal Input</th>
                                        <th>Keluhan</th>
                                        <th>Peron </th>
                                        <th>Total</th>
                                        <th>Nama Barang atau Jasa</th>
                                        <th>Nopol</th>
                                        <th>Nama Pegawai</th>
                                        <th>Aksi</th>
                                        <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                    <?php
                                        include 'koneksi.php'; //tempat masuk folder//
                                        $limit = 10; // Jumlah baris per halaman
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Debug: tampilkan query yang akan dijalankan
$sql = "SELECT 
    n.nowo,
    n.tanggalinput,
    n.keluhan,
    n.diagnosamekanik,
    n.total,
    k.nopol,
    p.namapegawai
FROM nota n
JOIN kendaraan k ON n.nopol = k.nopol
JOIN pegawai p ON n.idpegawai = p.idpegawai
LIMIT $start, $limit";

// Hapus debug query di browser
// echo "<pre style='color:red;'>DEBUG QUERY: $sql</pre>";

$query = mysqli_query($conn, $sql);
if (!$query) {
    echo "<pre style='color:red;'>MYSQL ERROR: " . mysqli_error($conn) . "</pre>";
}
while ($data = mysqli_fetch_array($query)) {
    // Ambil satu nama barang/jasa dari detailnota dan sparepartdanjasa (tanpa LEFT JOIN)
    $namabarangdanjasa = '-';
    $q_detail = mysqli_query($conn, "SELECT s.namabarangdanjasa 
        FROM detailnota dn, sparepartdanjasa s 
        WHERE dn.nomorbarangdanjasa = s.nomorbarangdanjasa 
        AND dn.nowo = '" . $data['nowo'] . "' LIMIT 1");
    if ($row_detail = mysqli_fetch_assoc($q_detail)) {
        $namabarangdanjasa = $row_detail['namabarangdanjasa'];
    }
?>
    <tr>
        <td><?php echo $data['nowo'] ;?></td>
        <td><?php echo $data['tanggalinput'] ;?></td>
        <td><?php echo $data['keluhan'] ;?></td>
        <td><?php echo $data['diagnosamekanik'] ;?></td>
        <td><?php echo number_format($data['total'], 0, ',', '.'); ?></td>
        <td><?php echo $namabarangdanjasa; ?></td>
        <td><?php echo $data['nopol'] ;?></td>
        <td><?php echo $data['namapegawai'] ;?></td>
        <td>
            <a class="btn btn-sm btn-warning text-white mb-1" href="notaubah.php?nowo=<?php echo $data['nowo']; ?>">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a class="btn btn-sm btn-danger mb-1" href="notahapus.php?nowo=<?php echo $data['nowo']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">
                <i class="fas fa-trash-alt"></i> Hapus
            </a>				
        </td>
        <td>
            <a class="btn btn-secondary" href="detailnotalihat.php?nowo=<?php echo $data['nowo']; ?>">Detail</a> |
            <a class="btn btn-primary" href="notacetak.php?nowo=<?php echo $data['nowo']; ?>">Cetak</a>
        </td>
    </tr>
<?php } ?>
                                    </tbody>
                                </table>
                                <div class="pagination">
                                    <?php
                                    $query_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM nota");
                                    $data_total = mysqli_fetch_assoc($query_total);
                                    $total_pages = ceil($data_total['total'] / $limit);

                                    if ($page > 1) {
                                        echo '<a href="?page=' . ($page - 1) . '">Back</a>';
                                    }

                                    for ($i = 1; $i <= $total_pages; $i++) {
                                        if ($i == $page) {
                                            echo '<a href="?page=' . $i . '" class="current">' . $i . '</a>';
                                        } else {
                                            echo '<a href="?page=' . $i . '">' . $i . '</a>';
                                        }
                                    }

                                    if ($page < $total_pages) {
                                        echo '<a href="?page=' . ($page + 1) . '">Next</a>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>PT Bengkel Nusantara &copy; Soni</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="logout.php">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/datatables-demo.js"></script>

</body>

</html>