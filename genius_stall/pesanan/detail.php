
<?php
require_once '../config/db.php';

// Mengambil ID pesanan dari URL
$id_pesanan = $_GET['id'] ?? '';

if (!ctype_digit((string)$id_pesanan)) {
    die("ID pesanan tidak valid.");
}

// Mengambil informasi utama pesanan
$queryPesanan = $conn->prepare("
    SELECT
        p.id_pesanan,
        p.tanggal AS tanggal_pesanan,
        p.total_harga,
        p.status_pesanan,
        pl.nama AS nama_pelanggan,
        pl.no_telp AS telp_pelanggan,
        pgk.nama AS nama_karyawan,
        pgk.jabatan AS jabatan_karyawan,
        pgk.no_telp AS telp_karyawan,
        pl.alamat AS alamat_pelanggan,
        COALESCE(mp.nama_metode, '-') AS metode_pembayaran,
        COALESCE(pb.status_bayar, 'Belum Bayar') AS status_pembayaran,
        pb.kode_pembayaran,
        pb.tanggal_bayar AS tanggal_pembayaran
    FROM pesanan p
    JOIN pelanggan pl
        ON p.id_pelanggan = pl.id_pelanggan
    JOIN pengguna pgk
        ON p.id_pengguna = pgk.id_pengguna
    LEFT JOIN pembayaran pb
        ON p.id_pesanan = pb.id_pesanan
    LEFT JOIN metode_pembayaran mp
        ON pb.id_metode = mp.id_metode
    WHERE p.id_pesanan = ?
");

$queryPesanan->bind_param("i", $id_pesanan);
$queryPesanan->execute();

$pesanan = $queryPesanan->get_result()->fetch_assoc();

if (!$pesanan) {
    die("Pesanan tidak ditemukan.");
}

// Mengambil detail produk pesanan
$queryDetail = $conn->prepare("
    SELECT
        pr.nama_produk,
        dp.jumlah,
        dp.jenis_susu,
        dp.harga_satuan,
        dp.subtotal
    FROM detail_pesanan dp
    JOIN produk pr
        ON dp.id_produk = pr.id_produk
    WHERE dp.id_pesanan = ?
");

$queryDetail->bind_param("i", $id_pesanan);
$queryDetail->execute();

$detail = $queryDetail->get_result()->fetch_all(MYSQLI_ASSOC);

// Link pembayaran untuk pelanggan
$base = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/\\');
$skema = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$namaHost = strtok($host, ':');
$catatanIp = '';
if (in_array($namaHost, ['localhost', '127.0.0.1', '::1', '[::1]'], true)) {
    // localhost tidak bisa dibuka dari HP, jadi coba pakai IP laptop di jaringan WiFi
    $ipLan = gethostbyname(gethostname());
    if (filter_var($ipLan, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) && strpos($ipLan, '127.') !== 0) {
        $port = strpos($host, ':') !== false ? ':' . explode(':', $host)[1] : '';
        $host = $ipLan . $port;
    } else {
        $catatanIp = 'Aplikasi dibuka lewat localhost, sehingga QR tidak bisa dipindai HP. Buka aplikasi lewat IP laptop, misalnya http://192.168.x.x/genius_stall/.';
    }
}
$linkBayar = $skema . '://' . $host . $base . '/bayar.php?kode=' . urlencode($pesanan['kode_pembayaran'] ?? '');

$belumBayar = $pesanan['status_pembayaran'] === 'Belum Bayar'
           && $pesanan['status_pesanan'] !== 'Dibatalkan';
$pesanInfo = $_GET['pesan'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan | Genius Stall</title>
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
                <h1>Detail Pesanan #<?= htmlspecialchars($pesanan['id_pesanan']) ?></h1>
                <p>Informasi lengkap transaksi Genius Stall.</p>
            </div>

            <div class="admin-label">Administrator</div>
        </header>

        <section class="product-section">

            <?php if (($_GET['success'] ?? '') === '1'): ?>
                <div class="alert alert-success">Pesanan berhasil dibuat. Minta pelanggan membayar lewat link di bawah.</div>
            <?php elseif ($pesanInfo === 'tunai_berhasil'): ?>
                <div class="alert alert-success">Pembayaran (tunai/debit) berhasil dikonfirmasi.</div>
            <?php elseif ($pesanInfo === 'tunai_gagal'): ?>
                <div class="alert">Pembayaran tidak dapat dikonfirmasi (sudah dibayar atau pesanan dibatalkan).</div>
            <?php endif; ?>

            <h2>Informasi Pesanan</h2>

            <p>Nama Pelanggan:
                <?= htmlspecialchars($pesanan['nama_pelanggan']) ?>
            </p>
            <p>No. Telepon:
                <?= htmlspecialchars($pesanan['telp_pelanggan'] ?? '-') ?>
            </p>
            <p>Alamat:
                <?= htmlspecialchars($pesanan['alamat_pelanggan']) ?>
            </p>

            <p>Dilayani oleh:
                <?= htmlspecialchars($pesanan['nama_karyawan']) ?>
                (<?= htmlspecialchars($pesanan['jabatan_karyawan']) ?><?= $pesanan['telp_karyawan'] ? ', ' . htmlspecialchars($pesanan['telp_karyawan']) : '' ?>)
            </p>

            <p>Tanggal Pesanan:
                <?= htmlspecialchars($pesanan['tanggal_pesanan']) ?>
            </p>
            <p>Metode Pembayaran:
            <?= htmlspecialchars($pesanan['metode_pembayaran']) ?>
            </p>
            <p>Status Pesanan:
                <?= htmlspecialchars($pesanan['status_pesanan']) ?>
            </p>
            <p>Status Pembayaran:
                <strong id="status-bayar"><?= htmlspecialchars($pesanan['status_pembayaran']) ?></strong>
            </p>
            <?php if ($pesanan['status_pembayaran'] === 'Lunas'): ?>
            <p>Waktu Pembayaran:
                <?= htmlspecialchars($pesanan['tanggal_pembayaran']) ?>
            </p>
            <?php endif; ?>

            <?php if ($belumBayar): ?>
            <div style="border:1px dashed #4a7c59;border-radius:10px;padding:16px;margin:16px 0;">
                <h3 style="margin-top:0;">Menunggu pembayaran pelanggan…</h3>
                <?php if ($catatanIp): ?>
                    <p style="color:#a22;font-size:13px;"><?= htmlspecialchars($catatanIp) ?></p>
                <?php endif; ?>
                <p style="font-size:13px;margin-bottom:4px;">Link pembayaran untuk pelanggan:</p>
                <input type="text" id="link-bayar" value="<?= htmlspecialchars($linkBayar) ?>"
                       readonly style="width:100%;padding:8px;" onclick="this.select()">
                <div style="margin-top:10px;display:flex;gap:8px;flex-wrap:wrap;">
                    <a href="<?= htmlspecialchars($linkBayar) ?>" target="_blank" class="btn-primary">Buka Halaman Pelanggan</a>
                    <form action="konfirmasi_tunai.php" method="POST" style="margin:0;display:flex;gap:6px;"
                          onsubmit="return confirm('Konfirmasi pembayaran sudah diterima?')">
                        <input type="hidden" name="id_pesanan" value="<?= (int)$pesanan['id_pesanan'] ?>">
                        <select name="metode" required>
                            <option value="Cash">Tunai</option>
                            <option value="Debit">Debit</option>
                        </select>
                        <button type="submit" class="btn-primary">Konfirmasi Pembayaran Diterima</button>
                    </form>
                </div>
                <small>Halaman ini memperbarui status otomatis begitu pembayaran masuk.</small>
            </div>
            <?php endif; ?>

            <hr class="order-divider">

            <h2>Daftar Produk</h2>

            <div class="table-container">
                <table class="product-table">

                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Jumlah</th>
                            <th>Jenis Susu</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($detail as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['nama_produk']) ?></td>

                            <td><?= htmlspecialchars($item['jumlah']) ?></td>

                            <td>
                                <?= htmlspecialchars(
                                    $item['jenis_susu'] ?: 'Tanpa Tambahan'
                                ) ?>
                            </td>

                            <td>
                                Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?>
                            </td>

                            <td>
                                Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>

            <div class="form-actions">
                <a href="index.php" class="btn-cancel">
                    Kembali
                </a>
            </div>

            <h2 style="text-align: right; margin-top: 25px;">
                Total: Rp <?= number_format($pesanan['total_harga'], 0, ',', '.') ?>
            </h2>

        </section>

    </main>

</div>

<?php if ($belumBayar): ?>
<script>
// Polling status pembayaran tiap 3 detik; reload saat berubah
setInterval(async () => {
    try {
        const r = await fetch('status.php?id=<?= (int)$pesanan['id_pesanan'] ?>', {cache: 'no-store'});
        const j = await r.json();
        if (j.status_pembayaran && j.status_pembayaran !== 'Belum Bayar') {
            location.href = 'detail.php?id=<?= (int)$pesanan['id_pesanan'] ?>';
        }
    } catch (e) {}
}, 3000);
</script>
<?php endif; ?>

</body>
</html>
