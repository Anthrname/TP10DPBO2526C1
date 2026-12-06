<?php
class PendaftaranModel {
    private PDO $db;
    private string $table = "pendaftaran";

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function getAll(): array {
        $sql = "SELECT p.*, e.nama_event, e.harga_tiket, ps.nama_peserta, ps.email,
                       (p.jumlah_tiket * e.harga_tiket) AS total_bayar
                FROM {$this->table} p
                JOIN event e ON p.id_event = e.id
                JOIN peserta ps ON p.id_peserta = ps.id
                ORDER BY p.tanggal_daftar DESC, p.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(int $id_event, int $id_peserta, int $jumlah_tiket, string $status_pembayaran, string $tanggal_daftar): bool {
        $sql = "INSERT INTO {$this->table} (id_event, id_peserta, jumlah_tiket, status_pembayaran, tanggal_daftar)
                VALUES (:id_event, :id_peserta, :jumlah_tiket, :status_pembayaran, :tanggal_daftar)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_event' => $id_event,
            ':id_peserta' => $id_peserta,
            ':jumlah_tiket' => $jumlah_tiket,
            ':status_pembayaran' => $status_pembayaran,
            ':tanggal_daftar' => $tanggal_daftar
        ]);
    }

    public function update(int $id, int $id_event, int $id_peserta, int $jumlah_tiket, string $status_pembayaran, string $tanggal_daftar): bool {
        $sql = "UPDATE {$this->table}
                SET id_event = :id_event, id_peserta = :id_peserta, jumlah_tiket = :jumlah_tiket,
                    status_pembayaran = :status_pembayaran, tanggal_daftar = :tanggal_daftar
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':id_event' => $id_event,
            ':id_peserta' => $id_peserta,
            ':jumlah_tiket' => $jumlah_tiket,
            ':status_pembayaran' => $status_pembayaran,
            ':tanggal_daftar' => $tanggal_daftar
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
