
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk | Genius Stall</title>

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
                <h1>Tambah Produk</h1>
                <p>Tambahkan produk baru ke dalam Genius Stall.</p>
            </div>

            <div class="admin-label">
                Administrator
            </div>
        </header>


        <!-- FORM TAMBAH PRODUK -->
        <section class="product-section">

            <div class="section-heading">
                <div>
                    <h2>Form Produk Baru</h2>
                    <p>Lengkapi informasi produk berikut.</p>
                </div>
            </div>

            <form action="proses_create.php" method="POST" class="product-form">

                <div class="form-group">
                    <label for="nama_produk">Nama Produk</label>
                    <input
                        type="text"
                        id="nama_produk"
                        name="nama_produk"
                        placeholder="Contoh: Matcha Latte"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="harga">Harga Produk (Rp)</label>
                    <input
                        type="number"
                        id="harga"
                        name="harga"
                        placeholder="Contoh: 25000"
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
                        <option value="Tersedia">Tersedia</option>
                        <option value="Habis">Habis</option>
                    </select>
                </div>

                <div class="form-actions">

                    <a href="index.php" class="btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-primary">
                        Simpan Produk
                    </button>

                </div>

            </form>

        </section>

    </main>

</div>

</body>
</html>
