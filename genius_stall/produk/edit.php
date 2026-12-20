
<?php
require_once '../config/db.php';

// Ambil ID produk dari URL
$id_produk = $_GET['id'] ?? '';

// Validasi ID
if (!ctype_digit((string)$id_produk)) {
    die("ID produk tidak valid.");
}

// Ambil data produk berdasarkan ID
$stmt = $conn->prepare(
    "SELECT * FROM produk WHERE id_produk = ?"
);
$stmt->bind_param("i", $id_produk);
$stmt->execute();

$result = $stmt->get_result();
$item = $result->fetch_assoc();

// Pastikan produk ditemukan
if (!$item) {
    die("Produk tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk | Genius Stall</title>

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
            <a href="index.php" class="active">Manajemen Produk</a>
            <a href="../pesanan/index.php">Manajemen Pesanan</a>
        </nav>

        <div class="sidebar-footer">
            <p>Genius Stall © 2026</p>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>Edit Produk</h1>
                <p>Perbarui informasi produk Genius Stall.</p>
            </div>

            <div class="admin-label">
                Administrator
            </div>
        </header>

        <!-- FORM EDIT PRODUK -->
        <section class="product-section">

            <div class="section-heading">
                <div>
                    <h2>Form Edit Produk</h2>
                    <p>Ubah informasi produk berikut.</p>
                </div>
            </div>

            <form action="proses_edit.php" method="POST" class="product-form">

                <input
                    type="hidden"
                    name="id_produk"
                    value="<?= htmlspecialchars($item['id_produk']) ?>"
                >

                <div class="form-group">
                    <label for="nama_produk">Nama Produk</label>
                    <input
                        type="text"
                        id="nama_produk"
                        name="nama_produk"
                        value="<?= htmlspecialchars($item['nama_produk']) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="harga">Harga Produk (Rp)</label>
                    <input
                        type="number"
                        id="harga"
                        name="harga"
                        value="<?= htmlspecialchars($item['harga']) ?>"
                        min="1"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="status_ketersediaan">Status Ketersediaan</label>
                    <select
                        id="status_ketersediaan"
                        name="status_ketersediaan"
                        required
                    >
                        <option value="Tersedia"
                            <?= $item['status_ketersediaan'] === 'Tersedia' ? 'selected' : '' ?>>
                            Tersedia
                        </option>

                        <option value="Habis"
                            <?= $item['status_ketersediaan'] === 'Habis' ? 'selected' : '' ?>>
                            Habis
                        </option>
                    </select>
                </div>

                <div class="form-actions">

                    <a href="index.php" class="btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-primary">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </section>

    </main>

</div>

</body>
</html>
