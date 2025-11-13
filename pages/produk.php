<?php
// Mengimpor koneksi database dan header
include_once '../config/database.php';
include_once '../includes/header.php';

$success_message = '';
$error_message = '';

// =======================================================
// 1. LOGIKA UNTUK PROSES TAMBAH PRODUK BARU (CREATE)
// =======================================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'tambah') {
    $id_produk = $_POST['id_produk'];
    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok_awal = $_POST['stok_awal'];
    $satuan = $_POST['satuan'];
    $id_kategori = $_POST['id_kategori'];

    // Menggunakan Prepared Statement untuk keamanan
    $stmt = $conn->prepare("INSERT INTO Produk (id_produk, nama_produk, harga, stok, satuan, id_kategori) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdids", $id_produk, $nama_produk, $harga, $stok_awal, $satuan, $id_kategori);
    
    if ($stmt->execute()) {
        $success_message = "Produk **" . htmlspecialchars($nama_produk) . "** berhasil ditambahkan.";
    } else {
        $error_message = "Gagal menambah produk: " . $stmt->error;
    }
    $stmt->close();
}

// =======================================================
// 2. LOGIKA UNTUK MENAMPILKAN DAFTAR PRODUK (READ)
// =======================================================

// Query untuk mengambil data stok terkini (Laporan Stok - RM #4)
$sql = "SELECT P.id_produk, P.nama_produk, K.nama_kategori, P.stok, P.satuan, P.harga
        FROM Produk P
        JOIN Kategori K ON P.id_kategori = K.id_kategori
        ORDER BY P.stok DESC";
$result = $conn->query($sql);

// Query untuk dropdown Kategori pada form
$kategori_result = $conn->query("SELECT id_kategori, nama_kategori FROM Kategori");

?>

<div class="container-fluid pt-5">
    <h2 class="mb-4">Manajemen Data Produk</h2>

    <?php if ($success_message): ?>
        <div class="alert alert-success" role="alert"><?= $success_message ?></div>
    <?php endif; ?>
    <?php if ($error_message): ?>
        <div class="alert alert-danger" role="alert"><?= $error_message ?></div>
    <?php endif; ?>

    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahProdukModal">
        + Tambah Produk Baru
    </button>
    
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">
            Daftar Produk dan Stok
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID Produk</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Stok Terkini</th>
                            <th>Satuan</th>
                            <th>Harga Jual (Rp)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && $result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row["id_produk"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["nama_produk"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["nama_kategori"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["stok"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["satuan"]) . "</td>";
                                echo "<td>Rp " . number_format($row["harga"], 0, ',', '.') . "</td>";
                                echo '<td>
                                        <a href="edit_produk.php?id=' . htmlspecialchars($row["id_produk"]) . '" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="delete_produk.php?id=' . htmlspecialchars($row["id_produk"]) . '" class="btn btn-sm btn-danger">Hapus</a>
                                      </td>';
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center'>Tidak ada data produk. Silakan tambahkan produk baru.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="tambahProdukModal" tabindex="-1" aria-labelledby="tambahProdukModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="produk.php" method="POST">
                <input type="hidden" name="action" value="tambah">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="tambahProdukModalLabel">Tambah Produk Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="id_produk" class="form-label">ID Produk</label>
                        <input type="text" class="form-control" id="id_produk" name="id_produk" required maxlength="10">
                    </div>
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="nama_produk" name="nama_produk" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_kategori" class="form-label">Kategori</label>
                        <select class="form-select" id="id_kategori" name="id_kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php 
                            if ($kategori_result) {
                                while($kat = $kategori_result->fetch_assoc()) {
                                    echo "<option value='{$kat['id_kategori']}'>{$kat['nama_kategori']}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="satuan" class="form-label">Satuan</label>
                        <input type="text" class="form-control" id="satuan" name="satuan" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label">Harga Jual Default (Rp)</label>
                            <input type="number" class="form-control" id="harga" name="harga" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="stok_awal" class="form-label">Stok Awal</label>
                            <input type="number" class="form-control" id="stok_awal" name="stok_awal" min="0" value="0" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$conn->close();
include_once '../includes/footer.php';
?>