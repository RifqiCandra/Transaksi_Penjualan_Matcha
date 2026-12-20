<?php
/**
 * Menandai pembayaran sebagai Lunas secara atomik.
 * Dipanggil oleh bayar.php (simulasi payment gateway) dan konfirmasi_tunai.php.
 * Kalau nanti memakai Midtrans/Xendit, file webhook cukup memanggil fungsi ini juga.
 *
 * @return bool true jika berhasil, false jika sudah dibayar / tidak bisa dibayar
 */
function tandai_lunas(mysqli $conn, string $kode, int $id_metode): bool
{
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("
            SELECT pb.id_pembayaran, pb.id_pesanan, pb.status_bayar AS status_pembayaran,
                   ps.status_pesanan, ps.total_harga
            FROM pembayaran pb
            JOIN pesanan ps ON ps.id_pesanan = pb.id_pesanan
            WHERE pb.kode_pembayaran = ?
            FOR UPDATE
        ");
        $stmt->bind_param("s", $kode);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        if (!$row
            || $row['status_pembayaran'] !== 'Belum Bayar'
            || $row['status_pesanan'] === 'Dibatalkan') {
            $conn->rollback();
            return false;
        }

        $upd = $conn->prepare("
            UPDATE pembayaran
            SET id_metode = ?, jumlah_bayar = ?,
                status_bayar = 'Lunas', tanggal_bayar = NOW()
            WHERE id_pembayaran = ? AND status_bayar = 'Belum Bayar'
        ");
        $total = (float)$row['total_harga'];
        $idp   = (int)$row['id_pembayaran'];
        $upd->bind_param("idi", $id_metode, $total, $idp);
        $upd->execute();

        // Pesanan yang sudah dibayar otomatis masuk antrian proses
        $ps = $conn->prepare("
            UPDATE pesanan SET status_pesanan = 'Diproses'
            WHERE id_pesanan = ? AND status_pesanan = 'Baru'
        ");
        $idPesanan = (int)$row['id_pesanan'];
        $ps->bind_param("i", $idPesanan);
        $ps->execute();

        $conn->commit();
        return true;
    } catch (Throwable $e) {
        $conn->rollback();
        throw $e;
    }
}
