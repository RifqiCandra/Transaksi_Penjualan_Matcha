<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses tidak valid.");
}

$id_pelanggan = $_POST['id_pelanggan'] ?? '';
$id_pengguna  = $_POST['id_pengguna'] ?? '';
$daftar_produk = $_POST['id_produk'] ?? [];
$daftar_jumlah = $_POST['jumlah'] ?? [];
$daftar_susu   = $_POST['jenis_susu'] ?? [];

$pelangganBaru = ($id_pelanggan === 'baru');

if (!$pelangganBaru && !ctype_digit((string)$id_pelanggan)) {
    die("Pelanggan wajib dipilih.");
}
if (!ctype_digit((string)$id_pengguna)) {
    die("Karyawan wajib diisi.");
}

// Validasi pelanggan baru (diketik langsung di form)
if ($pelangganBaru) {
    $nama_baru   = trim($_POST['nama_baru'] ?? '');
    $telp_baru   = trim($_POST['telp_baru'] ?? '');
    $alamat_baru = trim($_POST['alamat_baru'] ?? '');

    if ($nama_baru === '' || strlen($nama_baru) > 100) {
        die("Nama pelanggan wajib diisi (maksimal 100 karakter).");
    }
    if ($telp_baru !== '' && !preg_match('/^(\+|0)[0-9]{8,13}$/', $telp_baru)) {
        die("No. telepon harus diawali 0 atau +, 9-14 digit.");
    }
    if ($alamat_baru === '' || strlen($alamat_baru) > 255) {
        die("Alamat wajib diisi (maksimal 255 karakter).");
    }
    $telp_baru = $telp_baru === '' ? null : $telp_baru;
}
if (!is_array($daftar_produk) || !is_array($daftar_jumlah) || !is_array($daftar_susu)) {
    die("Data item tidak valid.");
}

// Kumpulkan item yang diisi (baris kosong dilewati)
$items = [];
foreach ($daftar_produk as $i => $id_produk) {
    if ($id_produk === '') continue;
    $jumlah = $daftar_jumlah[$i] ?? '';
    $susu   = $daftar_susu[$i] ?? '';

    if (!ctype_digit((string)$id_produk) || !ctype_digit((string)$jumlah) || (int)$jumlah < 1) {
        die("ID produk dan jumlah harus angka, jumlah minimal 1.");
    }
    if ($susu === '') {
        $susu = null;
    } elseif (!in_array($susu, ['Oat Milk', 'Full Cream'])) {
        die("Jenis susu tidak valid.");
    }
    if (isset($items[$id_produk])) {
        die("Produk yang sama tidak boleh dipilih dua kali. Gabungkan jumlahnya.");
    }
    $items[$id_produk] = ['jumlah' => (int)$jumlah, 'susu' => $susu];
}
if (count($items) === 0) {
    die("Pesanan harus berisi minimal satu produk.");
}

$conn->begin_transaction();
try {
    // 0. Pelanggan baru: langsung simpan ke tabel pelanggan
    if ($pelangganBaru) {
        $insPel = $conn->prepare(
            "INSERT INTO pelanggan (nama, no_telp, alamat) VALUES (?, ?, ?)"
        );
        $insPel->bind_param("sss", $nama_baru, $telp_baru, $alamat_baru);
        $insPel->execute();
        $id_pelanggan = $conn->insert_id;
    }

    // 1. Buat pesanan (total diisi nanti setelah item dihitung)
    $stmt = $conn->prepare(
        "INSERT INTO pesanan (id_pelanggan, id_pengguna, status_pesanan) VALUES (?, ?, 'Baru')"
    );
    $stmt->bind_param("ii", $id_pelanggan, $id_pengguna);
    $stmt->execute();
    $id_pesanan = $conn->insert_id;

    // 2. Masukkan tiap item ke detail_pesanan
    $cekProduk = $conn->prepare("SELECT harga, status_ketersediaan FROM produk WHERE id_produk = ?");
    $insDetail = $conn->prepare(
        "INSERT INTO detail_pesanan (id_pesanan, id_produk, jenis_susu, jumlah, harga_satuan, subtotal)
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    $total = 0;
    foreach ($items as $id_produk => $item) {
        $id_produk = (int)$id_produk;
        $cekProduk->bind_param("i", $id_produk);
        $cekProduk->execute();
        $p = $cekProduk->get_result()->fetch_assoc();

        if (!$p) {
            throw new Exception("Produk dengan ID $id_produk tidak ditemukan.");
        }
        if ($p['status_ketersediaan'] !== 'Tersedia') {
            throw new Exception("Produk dengan ID $id_produk sedang Habis.");
        }

        $jumlah       = $item['jumlah'];
        $susu         = $item['susu'];
        $harga_satuan = (float)$p['harga'];      // harga diambil dari database, bukan dari form
        $subtotal     = $harga_satuan * $jumlah;
        $total       += $subtotal;

        $insDetail->bind_param("iisidd", $id_pesanan, $id_produk, $susu, $jumlah, $harga_satuan, $subtotal);
        $insDetail->execute();
    }

    // 3. Isi total harga pesanan
    $upd = $conn->prepare("UPDATE pesanan SET total_harga = ? WHERE id_pesanan = ?");
    $upd->bind_param("di", $total, $id_pesanan);
    $upd->execute();

    // 4. Buat tagihan: status Belum Bayar, metode diisi nanti saat pelanggan membayar
    $kode  = bin2hex(random_bytes(8));   // 16 karakter hex, dipakai di link pelanggan
    $bayar = $conn->prepare(
        "INSERT INTO pembayaran (id_pesanan, kode_pembayaran, jumlah_bayar, status_bayar)
         VALUES (?, ?, ?, 'Belum Bayar')"
    );
    $bayar->bind_param("isd", $id_pesanan, $kode, $total);
    $bayar->execute();

    $conn->commit();
    header("Location: detail.php?id=$id_pesanan&success=1");
    exit;
} catch (mysqli_sql_exception $e) {
    $conn->rollback();
    if ($e->getCode() == 1452) {
        die("Pelanggan atau karyawan tidak ditemukan.");
    }
    die("Gagal menyimpan: " . $e->getMessage());
} catch (Exception $e) {
    $conn->rollback();
    die($e->getMessage());
}
