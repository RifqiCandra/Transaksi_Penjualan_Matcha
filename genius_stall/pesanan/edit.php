
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

require_once '../config/db.php';

// Mengambil ID pesanan dari URL
$id_pesanan = $_GET['id'] ?? '';

if (!ctype_digit((string)$id_pesanan)) {
    die("ID pesanan tidak valid.");
}

// Mengambil data utama pesanan
$stmt = $conn->prepare("
    SELECT *
    FROM pesanan
    WHERE id_pesanan = ?
");

$stmt->bind_param("i", $id_pesanan);
$stmt->execute();

$pesanan = $stmt->get_result()->fetch_assoc();

if (!$pesanan) {
    die("Pesanan tidak ditemukan.");
}

// Mengambil data pembayaran
$stmtBayar = $conn->prepare("
    SELECT id_metode, status_pembayaran
    FROM pembayaran
    WHERE id_pesanan = ?
");

$stmtBayar->bind_param("i", $id_pesanan);
$stmtBayar->execute();

$pembayaran = $stmtBayar->get_result()->fetch_assoc();

// Mengambil data detail produk
$stmtDetail = $conn->prepare("
    SELECT id_produk, jumlah, jenis_susu
    FROM detail_pesanan
    WHERE id_pesanan = ?
");

$stmtDetail->bind_param("i", $id_pesanan);
$stmtDetail->execute();

$detail = $stmtDetail->get_result()->fetch_all(MYSQLI_ASSOC);

// Mengambil pelanggan
$pelanggan = $conn->query("
    SELECT pl.id_pengguna, pg.nama_pengguna
    FROM pelanggan pl
    JOIN pengguna pg ON pl.id_pengguna = pg.id_pengguna
");

// Mengambil karyawan
$karyawan = $conn->query("
    SELECT k.id_pengguna, pg.nama_pengguna
    FROM karyawan k
    JOIN pengguna pg ON k.id_pengguna = pg.id_pengguna
");

// Mengambil metode pembayaran
$metode = $conn->query("
    SELECT id_metode, nama_metode
    FROM metode_pembayaran
");

// Mengambil produk
$produk = $conn->query("
    SELECT id_produk, nama_produk, harga, status_ketersediaan
    FROM produk
");

$daftarProduk = $produk->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesanan | Genius Stall</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">
        <div class="brand">
            <h2>🍵 Genius Stall</h2>
            <p>Management System</p>
        </div>

        <nav>
            <a href="../index.php">Dashboard</a>
            <a href="../produk/index.php">Manajemen Produk</a>
            <a href="index.php" class="active">Manajemen Pesanan</a>
        </nav>

        <div class="sidebar-footer">
            <p>Genius Stall © 2026</p>
        </div>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>Edit Pesanan #<?= htmlspecialchars($id_pesanan) ?></h1>
                <p>Ubah informasi pesanan Genius Stall.</p>
            </div>

            <div class="admin-label">Administrator</div>
        </header>

        <section class="product-section">

            <div class="section-heading">
                <div>
                    <h2>Formulir Edit Pesanan</h2>
                    <p>Perbarui informasi pelanggan dan produk.</p>
                </div>
            </div>

            <form action="proses_edit.php" method="POST"
                  class="product-form order-form">

                <input type="hidden" name="id_pesanan"
                       value="<?= htmlspecialchars($id_pesanan) ?>">

                <div class="form-group">
                    <label>Pelanggan</label>
                    <select name="id_pelanggan" required>
                        <?php while ($p = $pelanggan->fetch_assoc()): ?>
                            <option value="<?= $p['id_pengguna'] ?>"
                                <?= $p['id_pengguna'] == $pesanan['id_pelanggan'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nama_pengguna']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Karyawan</label>
                    <select name="id_karyawan" required>
                        <?php while ($k = $karyawan->fetch_assoc()): ?>
                            <option value="<?= $k['id_pengguna'] ?>"
                                <?= $k['id_pengguna'] == $pesanan['id_karyawan'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($k['nama_pengguna']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Metode Pembayaran</label>
                    <select name="id_metode" required>
                        <?php while ($m = $metode->fetch_assoc()): ?>
                            <option value="<?= $m['id_metode'] ?>"
                                <?= $m['id_metode'] == ($pembayaran['id_metode'] ?? '') ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['nama_metode']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                    

                <div class="form-group">
    <label>Status Pesanan</label>

    <select name="status_pesanan" required>
        <?php
        $statusPesanan = [
            'Baru',
            'Diproses',
            'Selesai',
            'Dibatalkan'
        ];
        ?>

        <?php foreach ($statusPesanan as $status): ?>
            <option value="<?= $status ?>"
                <?= $pesanan['status_pesanan'] === $status ? 'selected' : '' ?>>
                <?= $status ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<div class="form-group">
    <label>Status Pembayaran</label>

    <?php
    $statusPembayaran = [
        'Belum Bayar',
        'Menunggu Verifikasi',
        'Lunas',
        'Gagal'
    ];
    ?>

    <select name="status_pembayaran" required>
        <?php foreach ($statusPembayaran as $status): ?>
            <option value="<?= $status ?>"
                <?= ($pembayaran['status_pembayaran'] ?? '') === $status ? 'selected' : '' ?>>
                <?= $status ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>
                <hr class="order-divider">

                <h2>Daftar Produk</h2>

                <div id="daftar-produk">

                    <?php foreach ($detail as $item): ?>

                    <div class="item-row">

                        <div class="form-group">
                            <label>Produk</label>

                            <select name="id_produk[]" required>
                                <?php foreach ($daftarProduk as $pr): ?>
                                    <option value="<?= $pr['id_produk'] ?>"
                                        <?= $pr['id_produk'] == $item['id_produk'] ? 'selected' : '' ?>
                                        <?= $pr['status_ketersediaan'] !== 'Tersedia' && $pr['id_produk'] != $item['id_produk'] ? 'disabled' : '' ?>>
                                        <?= htmlspecialchars($pr['nama_produk']) ?>
                                        - Rp <?= number_format($pr['harga'], 0, ',', '.') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Jumlah</label>
                            <input type="number" name="jumlah[]"
                                   min="1" value="<?= htmlspecialchars($item['jumlah']) ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Jenis Susu</label>

                            <select name="jenis_susu[]">
                                <option value=""
                                    <?= $item['jenis_susu'] === null ? 'selected' : '' ?>>
                                    Tanpa tambahan susu
                                </option>

                                <option value="Oat Milk"
                                    <?= $item['jenis_susu'] === 'Oat Milk' ? 'selected' : '' ?>>
                                    Oat Milk
                                </option>

                                <option value="Full Cream"
                                    <?= $item['jenis_susu'] === 'Full Cream' ? 'selected' : '' ?>>
                                    Full Cream
                                </option>
                            </select>
                        </div>

                        <button type="button" class="btn-delete"
                                onclick="hapusProduk(this)">
                            Hapus Produk
                        </button>

                    </div>

                    <?php endforeach; ?>

                </div>

                <br>

                <button type="button" class="btn-add"
                        onclick="tambahProduk()">
                    + Tambah Produk
                </button>

                <br><br>

                <div class="form-actions">
                    <a href="index.php" class="btn-cancel">Batal</a>

                    <button type="submit" class="btn-primary">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </section>

    </main>

</div>

<script>

function tambahProduk() {
    const daftar = document.getElementById('daftar-produk');
    const baris = daftar.querySelector('.item-row');
    const baru = baris.cloneNode(true);

    baru.querySelectorAll('select').forEach(select => {
        select.selectedIndex = 0;
    });

    baru.querySelector('input[name="jumlah[]"]').value = 1;

    daftar.appendChild(baru);
}

function hapusProduk(button) {
    const daftar = document.getElementById('daftar-produk');

    if (daftar.querySelectorAll('.item-row').length > 1) {
        button.closest('.item-row').remove();
    }
}

</script>

</body>
</html>
