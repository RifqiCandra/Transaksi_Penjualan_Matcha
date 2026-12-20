<?php
// Halaman sisi PELANGGAN (tanpa login, diakses lewat link/QR berisi kode unik).
// Di sini berperan sebagai simulasi payment gateway.
header('Cache-Control: no-store, no-cache, must-revalidate');
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/pembayaran.php';

$kode = $_GET['kode'] ?? $_POST['kode'] ?? '';
if (!preg_match('/^[a-f0-9]{16}$/', $kode)) {
    http_response_code(404);
    die("Kode pembayaran tidak valid.");
}

$galat = '';

// Pelanggan menekan "Bayar Sekarang"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_metode = $_POST['id_metode'] ?? '';
    if (!ctype_digit((string)$id_metode)) {
        $galat = "Pilih metode pembayaran terlebih dahulu.";
    } else {
        $cek = $conn->prepare("SELECT id_metode FROM metode_pembayaran WHERE id_metode = ? AND nama_metode NOT IN ('Cash', 'Debit')");
        $cek->bind_param("i", $id_metode);
        $cek->execute();
        if ($cek->get_result()->num_rows === 0) {
            $galat = "Metode pembayaran tidak valid.";
        } else {
            $ok = tandai_lunas($conn, $kode, (int)$id_metode);
            header("Location: bayar.php?kode=" . urlencode($kode) . ($ok ? '' : '&info=sudah'));
            exit;
        }
    }
}

// Data tagihan
$stmt = $conn->prepare("
    SELECT ps.id_pesanan, ps.total_harga, ps.status_pesanan,
           pb.status_bayar AS status_pembayaran, pb.tanggal_bayar AS tanggal_pembayaran,
           COALESCE(mp.nama_metode, '-') AS nama_metode,
           pl.nama AS nama_pelanggan
    FROM pembayaran pb
    JOIN pesanan ps ON ps.id_pesanan = pb.id_pesanan
    JOIN pelanggan pl ON pl.id_pelanggan = ps.id_pelanggan
    LEFT JOIN metode_pembayaran mp ON mp.id_metode = pb.id_metode
    WHERE pb.kode_pembayaran = ?
");
$stmt->bind_param("s", $kode);
$stmt->execute();
$tagihan = $stmt->get_result()->fetch_assoc();
if (!$tagihan) {
    http_response_code(404);
    die("Tagihan tidak ditemukan.");
}

$stmtItem = $conn->prepare("
    SELECT pr.nama_produk, dp.jumlah, dp.jenis_susu, dp.subtotal
    FROM detail_pesanan dp
    JOIN produk pr ON pr.id_produk = dp.id_produk
    WHERE dp.id_pesanan = ?
");
$stmtItem->bind_param("i", $tagihan['id_pesanan']);
$stmtItem->execute();
$items = $stmtItem->get_result()->fetch_all(MYSQLI_ASSOC);

$metode = $conn->query("SELECT id_metode, nama_metode FROM metode_pembayaran WHERE nama_metode NOT IN ('Cash', 'Debit') ORDER BY id_metode")
               ->fetch_all(MYSQLI_ASSOC);

$bisaBayar = $tagihan['status_pembayaran'] === 'Belum Bayar' && $tagihan['status_pesanan'] !== 'Dibatalkan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran | Genius Stall</title>
    <style>
        body{font-family:Arial,sans-serif;background:#eef5ee;margin:0;padding:24px;color:#243;}
        .box{max-width:460px;margin:0 auto;background:#fff;border-radius:14px;padding:28px;box-shadow:0 4px 18px rgba(0,0,0,.08);}
        h1{margin:0 0 4px;font-size:22px;} .sub{color:#678;margin:0 0 18px;font-size:14px;}
        table{width:100%;border-collapse:collapse;margin:12px 0;font-size:14px;}
        td{padding:6px 0;border-bottom:1px solid #eee;} td:last-child{text-align:right;}
        .total{font-size:20px;font-weight:bold;text-align:right;margin:14px 0;}
        label.m{display:block;border:1px solid #cdd;border-radius:8px;padding:10px 12px;margin:8px 0;cursor:pointer;}
        button{width:100%;background:#4a7c59;color:#fff;border:0;border-radius:8px;padding:13px;font-size:16px;cursor:pointer;margin-top:10px;}
        .ok{background:#e3f4e6;color:#1d6b2f;padding:14px;border-radius:8px;text-align:center;font-weight:bold;}
        .no{background:#fdeaea;color:#a22;padding:14px;border-radius:8px;text-align:center;}
        .panel{border:1px dashed #9bb;border-radius:10px;padding:14px;margin:12px 0;font-size:14px;text-align:center;background:#fafdfa;}
        .panel .no-rek{font-size:18px;font-weight:bold;letter-spacing:1px;margin:4px 0 10px;}
        #qr svg{width:220px;height:220px;}
        .err{color:#a22;margin-bottom:8px;} .demo{font-size:12px;color:#999;text-align:center;margin-top:16px;}
    </style>
</head>
<body>
<div class="box">
    <h1>🍵 Genius Stall</h1>
    <p class="sub">Pesanan #<?= (int)$tagihan['id_pesanan'] ?> &middot; <?= htmlspecialchars($tagihan['nama_pelanggan']) ?></p>

    <table>
        <?php foreach ($items as $it): ?>
        <tr>
            <td>
                <?= htmlspecialchars($it['nama_produk']) ?> &times; <?= (int)$it['jumlah'] ?>
                <?php if ($it['jenis_susu']): ?><br><small><?= htmlspecialchars($it['jenis_susu']) ?></small><?php endif; ?>
            </td>
            <td>Rp <?= number_format($it['subtotal'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <div class="total">Total: Rp <?= number_format($tagihan['total_harga'], 0, ',', '.') ?></div>

    <?php if (($_GET['info'] ?? '') === 'sudah'): ?>
        <div class="no" style="margin-bottom:10px;">Tagihan ini sudah dibayar sebelumnya, jadi metode yang dipilih barusan tidak dipakai. Satu tagihan hanya bisa dibayar sekali.</div>
    <?php endif; ?>

    <?php if ($tagihan['status_pembayaran'] === 'Lunas'): ?>
        <div class="ok">✔ Pembayaran berhasil<br>
            <small>via <?= htmlspecialchars($tagihan['nama_metode']) ?> &middot; <?= htmlspecialchars($tagihan['tanggal_pembayaran']) ?></small>
        </div>
    <?php elseif (!$bisaBayar): ?>
        <div class="no">Pesanan ini tidak dapat dibayar (dibatalkan atau kedaluwarsa).</div>
    <?php else: ?>
        <?php if ($galat): ?><div class="err"><?= htmlspecialchars($galat) ?></div><?php endif; ?>
        <form method="POST">
            <input type="hidden" name="kode" value="<?= htmlspecialchars($kode) ?>">
            <strong>Pilih metode pembayaran</strong>
            <?php foreach ($metode as $m): ?>
                <label class="m">
                    <input type="radio" name="id_metode" value="<?= (int)$m['id_metode'] ?>" required>
                    <?= htmlspecialchars($m['nama_metode']) ?>
                </label>
            <?php endforeach; ?>

            <?php foreach ($metode as $m): ?>
                <div class="panel" id="panel-<?= (int)$m['id_metode'] ?>" style="display:none;">
                <?php if ($m['nama_metode'] === 'QRIS'): ?>
                    <div id="qr"></div>
                    <p>Scan kode QR (dummy) dengan aplikasi e-wallet atau mobile banking.</p>
                <?php elseif ($m['nama_metode'] === 'E-Wallet'): ?>
                    <p>Transfer ke salah satu nomor berikut:</p>
                    <div>GoPay</div>
                    <div class="no-rek">08xx-xxxx-xxxx</div>
                    <div>DANA</div>
                    <div class="no-rek">08xx-xxxx-xxxx</div>
                    <p>a.n. Genius Stall</p>
                <?php elseif ($m['nama_metode'] === 'Transfer'): ?>
                    <p>Transfer ke rekening berikut:</p>
                    <div>Bank BCA</div>
                    <div class="no-rek">xxxxxx</div>
                    <p>a.n. Genius Stall</p>
                <?php else: ?>
                    <p>Ikuti instruksi pembayaran <?= htmlspecialchars($m['nama_metode']) ?>.</p>
                <?php endif; ?>
                    <strong>Nominal: Rp <?= number_format($tagihan['total_harga'], 0, ',', '.') ?></strong>
                </div>
            <?php endforeach; ?>

            <button type="submit">Saya Sudah Membayar</button>
        </form>
        <p class="demo">Halaman ini mensimulasikan payment gateway.</p>
    <?php endif; ?>
</div>
<script>
// Tampilkan instruksi sesuai metode yang dipilih
document.querySelectorAll('input[name="id_metode"]').forEach(function (r) {
    r.addEventListener('change', function () {
        document.querySelectorAll('.panel').forEach(function (p) { p.style.display = 'none'; });
        document.getElementById('panel-' + r.value).style.display = 'block';
    });
});

// QR dummy (pola acak deterministik dari kode pembayaran, bukan QR sungguhan)
(function () {
    var el = document.getElementById('qr');
    if (!el) return;
    var seed = <?= json_encode($kode) ?>, h = 2166136261, i;
    for (i = 0; i < seed.length; i++) { h ^= seed.charCodeAt(i); h = Math.imul(h, 16777619); }
    var a = h >>> 0;
    function rnd() {
        a = (a + 0x6D2B79F5) | 0;
        var t = Math.imul(a ^ (a >>> 15), 1 | a);
        t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
        return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
    }
    var N = 25, origins = [[0, 0], [N - 7, 0], [0, N - 7]], rects = '';
    for (var y = 0; y < N; y++) {
        for (var x = 0; x < N; x++) {
            var dark = null;
            for (var k = 0; k < 3; k++) {
                var dx = x - origins[k][0], dy = y - origins[k][1];
                if (dx >= -1 && dx <= 7 && dy >= -1 && dy <= 7) {
                    if (dx < 0 || dx > 6 || dy < 0 || dy > 6) dark = false;
                    else dark = (dx === 0 || dx === 6 || dy === 0 || dy === 6 ||
                                 (dx >= 2 && dx <= 4 && dy >= 2 && dy <= 4));
                }
            }
            if (dark === null) dark = rnd() > 0.5;
            if (dark) rects += '<rect x="' + x + '" y="' + y + '" width="1" height="1"/>';
        }
    }
    el.innerHTML = '<svg viewBox="-2 -2 ' + (N + 4) + ' ' + (N + 4) + '" shape-rendering="crispEdges">' +
                   '<rect x="-2" y="-2" width="' + (N + 4) + '" height="' + (N + 4) + '" fill="#fff"/>' +
                   '<g fill="#000">' + rects + '</g></svg>';
})();
</script>
</body>
</html>
