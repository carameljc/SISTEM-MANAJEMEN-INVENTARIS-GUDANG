<?php
include_once 'config/database.php';
include_once 'includes/header.php'; 

// --- PHP Logic untuk mengambil data Stok ---
$sql = "SELECT P.id_produk, P.nama_produk, K.nama_kategori, P.stok, P.satuan
        FROM Produk P
        JOIN Kategori K ON P.id_kategori = K.id_kategori
        ORDER BY P.stok DESC";
$result = $conn->query($sql);
// ------------------------------------------
?>

<div class="container-fluid pt-5">
    <h2 class="mb-4">Dashboard - Stok Barang Terkini</h2>
    
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            Daftar Stok Produk Gudang
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID Produk</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th><center>Stok Saat Ini</center></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && $result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            // Highlight stok rendah (Contoh: < 10)
                            $stok_class = $row["stok"] < 10 ? 'table-danger' : '';
                            
                            echo "<tr class='{$stok_class}'>";
                            echo "<td>" . $row["id_produk"] . "</td>";
                            echo "<td>" . $row["nama_produk"] . "</td>";
                            echo "<td>" . $row["nama_kategori"] . "</td>";
                            echo "<td>" . $row["satuan"] . "</td>";
                            echo "<td><center><strong>" . $row["stok"] . "</strong></center></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center'>Tidak ada data stok.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$conn->close();
include_once 'includes/footer.php';
?>