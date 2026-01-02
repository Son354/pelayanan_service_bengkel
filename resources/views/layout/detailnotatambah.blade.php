<?php
include 'koneksi.php';

// Ambil data nota berdasarkan nowo dari GET atau POST
$nowo = isset($_GET['nowo']) ? $_GET['nowo'] : (isset($_POST['nowo']) ? $_POST['nowo'] : '');
$data = null;
if ($nowo) {
    $q_nota = mysqli_query($conn, "SELECT * FROM nota WHERE nowo='$nowo'");
    $data = mysqli_fetch_assoc($q_nota);
}

// Proses form sebelum ada output HTML
if (isset($_POST['proses'])) {
    $nowo = $_POST['nowo'];
    $nomorbarangdanjasa = $_POST['nomorbarangdanjasa'];
    $quantity = (int)$_POST['quantity'];

    // Ambil harga dan stok dari tabel sparepartdanjasa
    $q_barang = mysqli_query($conn, "SELECT harga, stok FROM sparepartdanjasa WHERE nomorbarangdanjasa='$nomorbarangdanjasa'");
    $d_barang = mysqli_fetch_assoc($q_barang);
    $harga = (int)$d_barang['harga'];
    $stok_tersedia = isset($d_barang['stok']) ? (int)$d_barang['stok'] : 0;

    // Cek apakah stok cukup
    if ($stok_tersedia < $quantity) {
        echo "<script>alert('Stok tidak cukup. Stok tersedia: $stok_tersedia');window.location='detailnotatambah.php?nowo=$nowo';</script>";
        exit;
    }

    // Cek apakah stok cukup
        // Hitung subtotal
        $subtotal = $harga * $quantity;

        // Cek apakah barang sudah ada di detailnota untuk nowo yang sama
        $q_cek = mysqli_query($conn, "SELECT * FROM detailnota WHERE nowo='$nowo' AND nomorbarangdanjasa='$nomorbarangdanjasa'");
        if ($row = mysqli_fetch_assoc($q_cek)) {
            // Jika sudah ada, update quantity dan subtotal
            $new_quantity = $row['quantity'] + $quantity;
            $new_subtotal = $row['subtotal'] + $subtotal;
            mysqli_query($conn, "UPDATE detailnota SET quantity='$new_quantity', subtotal='$new_subtotal' WHERE id='{$row['id']}'");
            // Kurangi stok sebesar quantity yang ditambahkan
            mysqli_query($conn, "UPDATE sparepartdanjasa SET stok = stok - $quantity WHERE nomorbarangdanjasa = '$nomorbarangdanjasa'");
        } else {
            // Jika belum ada, insert baru
            $query_insert = "INSERT INTO detailnota (nowo, nomorbarangdanjasa, quantity, subtotal) 
                             VALUES('$nowo', '$nomorbarangdanjasa', '$quantity', '$subtotal')";
            mysqli_query($conn, $query_insert);
            // Kurangi stok sebesar quantity yang baru dimasukkan
            mysqli_query($conn, "UPDATE sparepartdanjasa SET stok = stok - $quantity WHERE nomorbarangdanjasa = '$nomorbarangdanjasa'");
        }

        // Update total di tabel nota agar selalu sesuai detail
        mysqli_query($conn, "
            UPDATE nota 
            SET total = (
                SELECT IFNULL(SUM(subtotal),0) FROM detailnota WHERE nowo = '$nowo'
            )
            WHERE nowo = '$nowo'
        ");

        // Redirect ke halaman detail nota setelah proses
        header("Location: detailnotalihat.php?nowo=$nowo");
        exit;
    } 


?>

<!-- Form Tambah Detail -->
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Tambah Detail Nota</title>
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
                    <h1 class="h3 mb-2 text-gray-800">Tambah Detail Nota</h1>

                    <div class="form">
                        <label class="form-label" style="display: flex; flex-direction: column; align-items: center; text-align: center; font-size: large;">TAMBAH DETAIL NOTA: <?php echo htmlspecialchars($data['nowo']); ?></label>
                        <hr>
                        <a class="btn btn-danger btn-sm" href="detailnotalihat.php?nowo=<?php echo htmlspecialchars($data['nowo']); ?>">Kembali</a>

                        <form action="" method="post">
                            <input type="hidden" name="nowo" value="<?php echo htmlspecialchars($data['nowo']); ?>">

                            <div class="form-element">
                                <label class="form-label" style="display: inline-block; width: 100px;">NO NOTA</label>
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

                            <!-- Form Tambah Detail -->
                            <label class="form-label mt-4" style="font-size: large;">TAMBAH DETAIL</label>
                            <hr>

                            <div class="form-element">
                                <label class="form-label" style="display: inline-block; width: 100px;">Sparepartdanjasa</label>
                                <select class="form-control" name="nomorbarangdanjasa" style="display: inline-block; width: calc(100% - 110px);">
                                    <option selected disabled>---Pilih----</option>
                                    <?php
                                    $query_barang = mysqli_query($conn, "SELECT * FROM sparepartdanjasa");
                                    while ($data_barang = mysqli_fetch_array($query_barang)) {
                                        $stok_opt = isset($data_barang['stok']) ? (int)$data_barang['stok'] : 0;
                                        echo "<option value='".htmlspecialchars($data_barang['nomorbarangdanjasa'])."' data-harga='".htmlspecialchars($data_barang['harga'])."' data-stok='".$stok_opt."'>".htmlspecialchars($data_barang['namabarangdanjasa'])." - ".htmlspecialchars($data_barang['harga'])." (Stok: ".$stok_opt.")</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-element">
                                <label class="form-label" style="display: inline-block; width: 100px;">Quantity</label>
                                <input type="number" name="quantity" class="form-control" style="display: inline-block; width: calc(100% - 110px);" placeholder="Quantity">
                            </div>

                            <div class="form-element">
                                <label class="form-label" style="display: inline-block; width: 100px;">Subtotal</label>
                                <input type="number" name="subtotal" class="form-control" style="display: inline-block; width: calc(100% - 110px);" readonly>
                            </div>

                            <br>
                            <div class="tombol" style="text-align: right;">
                                <button type="submit" name="proses" class="btn btn-success">Simpan Detail</button>
                                <a href="detailnotalihat.php?nowo=<?php echo htmlspecialchars($data['nowo']); ?>" class="btn btn-danger">Kembali</a>
                            </div>
                        </form>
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

    <script>
        // Fungsi untuk menghitung subtotal
        var selectsparepartdanjasa = document.querySelector("select[name='nomorbarangdanjasa']");
        var inputquantity = document.querySelector("input[name='quantity']");
        var inputTotal = document.querySelector("input[name='subtotal']");

        // Fungsi untuk menghitung total
        function hitungTotal() {
            var harga = selectsparepartdanjasa.options[selectsparepartdanjasa.selectedIndex].getAttribute("data-harga");
            var quantity = inputquantity.value;
            var total = harga * quantity;
            inputTotal.value = total;
        }

        // Panggil fungsi hitungTotal saat nilai input berubah
        selectsparepartdanjasa.addEventListener("change", hitungTotal);
        inputquantity.addEventListener("input", hitungTotal);
    </script>
</body>

</html>