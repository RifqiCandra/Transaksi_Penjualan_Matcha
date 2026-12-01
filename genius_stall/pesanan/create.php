
<?php
require_once '../config/db.php';

// Mengambil data pelanggan
$pelanggan = $conn->query("
    SELECT pl.id_pengguna, pg.nama_pengguna
    FROM pelanggan pl
    JOIN pengguna pg ON pl.id_pengguna = pg.id_pengguna
");

// Mengambil data karyawan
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

// Mengambil produk tersedia
$produk = $conn->query("
    SELECT id_produk, nama_produk, harga
    FROM produk
    WHERE status_ketersediaan = 'Tersedia'
");

$daftarProduk = $produk->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pesanan | Genius Stall</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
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

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>Tambah Pesanan</h1>
                <p>Masukkan informasi pesanan baru Genius Stall.</p>
            </div>

            <div class="admin-label">
                Administrator
            </div>
        </header>

        <!-- FORM PESANAN -->
        <section class="product-section">

            <div class="section-heading">
                <div>
                    <h2>Formulir Pesanan</h2>
                    <p>Lengkapi informasi pelanggan dan produk yang dipesan.</p>
                </div>
            </div>

           <form action="proses_create.php"
              method="POST"
              class="product-form order-form">
                <div class="form-group">
                    <label>Pelanggan</label>
                    <select name="id_pelanggan" required>
                        <option value="">-- Pilih Pelanggan --</option>

                        <?php while ($p = $pelanggan->fetch_assoc()): ?>
                            <option value="<?= $p['id_pengguna'] ?>">
                                <?= htmlspecialchars($p['nama_pengguna']) ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Karyawan</label>
                    <select name="id_karyawan" required>
                        <option value="">-- Pilih Karyawan --</option>

                        <?php while ($k = $karyawan->fetch_assoc()): ?>
                            <option value="<?= $k['id_pengguna'] ?>">
                                <?= htmlspecialchars($k['nama_pengguna']) ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Metode Pembayaran</label>
                    <select name="id_metode" required>
                        <option value="">-- Pilih Metode Pembayaran --</option>

                        <?php while ($m = $metode->fetch_assoc()): ?>
                            <option value="<?= $m['id_metode'] ?>">
                                <?= htmlspecialchars($m['nama_metode']) ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <hr class="order-divider">

                <h2>Daftar Produk</h2>

                <div id="daftar-produk">

                    <div class="item-row">

                        <div class="form-group">
                            <label>Produk</label>

                            <select name="id_produk[]">
                                <option value="">-- Pilih Produk --</option>

                                <?php foreach ($daftarProduk as $pr): ?>
                                    <option value="<?= $pr['id_produk'] ?>">
                                        <?= htmlspecialchars($pr['nama_produk']) ?>
                                        - Rp <?= number_format($pr['harga'], 0, ',', '.') ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Jumlah</label>
                            <input type="number" name="jumlah[]" min="1" value="1">
                        </div>

                        <div class="form-group">
                            <label>Jenis Susu</label>

                            <select name="jenis_susu[]">
                                <option value="">Tanpa tambahan susu</option>
                                <option value="Oat Milk">Oat Milk</option>
                                <option value="Full Cream">Full Cream</option>
                            </select>
                        </div>

                        <button type="button" class="btn-delete" onclick="hapusProduk(this)">
                                 Hapus Produk
                            </button>

                    </div>

                </div>

                <br>

                <button type="button" class="btn-add" onclick="tambahProduk()">
                    + Tambah Produk
                    </button>

                <br><br>

                <div class="form-actions">
                  <a href="index.php" class="btn-cancel">
                      Batal
                      </a>

                  <button type="submit" class="btn-primary">
                   Buat Pesanan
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
