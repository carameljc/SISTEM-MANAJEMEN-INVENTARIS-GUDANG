<?php
// ... (Bagian koneksi database)

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_transaksi = "TM-" . date("YmdHis"); // Contoh ID unik transaksi
    $tanggal_masuk = date("Y-m-d");
    $id_supplier = $_POST['id_supplier'];
    $id_user = 'ADM001'; // ID Admin yang sedang login (sesuai Batasan Masalah)
    
    // Asumsikan kita menerima array produk yang masuk:
    $detail_produk = $_POST['detail']; // Array dari {id_produk, jumlah, harga_beli}

    $conn->begin_transaction(); // Memulai transaksi database agar atomik

    try {
        // 1. INSERT ke Transaksi_Masuk (Header)
        $sql_header = "INSERT INTO Transaksi_Masuk (id_transaksi_masuk, tanggal_masuk, id_supplier, id_user)
                       VALUES ('$id_transaksi', '$tanggal_masuk', '$id_supplier', '$id_user')";
        
        if (!$conn->query($sql_header)) {
            throw new Exception($conn->error);
        }

        // 2. Looping dan INSERT ke Detail_Transaksi_Masuk
        foreach ($detail_produk as $item) {
            $id_produk = $item['id_produk'];
            $jumlah_masuk = $item['jumlah'];
            $harga_beli = $item['harga_beli'];
            
            $sql_detail = "INSERT INTO Detail_Transaksi_Masuk (id_transaksi_masuk, id_produk, jumlah_masuk, harga_beli)
                           VALUES ('$id_transaksi', '$id_produk', $jumlah_masuk, $harga_beli)";
            
            if (!$conn->query($sql_detail)) {
                throw new Exception($conn->error);
            }
            // CATATAN: Trigger SQL akan otomatis memperbarui tabel Produk.stok di sini
        }

        $conn->commit(); // Commit jika semua query berhasil
        echo "Transaksi Barang Masuk $id_transaksi berhasil dicatat dan stok berhasil diperbarui otomatis!";

    } catch (Exception $e) {
        $conn->rollback(); // Rollback jika ada error
        echo "Gagal mencatat transaksi. Error: " . $e->getMessage();
    }
}
// ... (Form HTML untuk input header dan detail produk)
?>