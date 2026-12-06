<?php
class EventModel {
    private PDO $db;
    private string $table = "event";

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function getAll(): array {
        $sql = "SELECT e.*, k.nama_kategori
                FROM {$this->table} e
                JOIN kategori k ON e.id_kategori = k.id
                ORDER BY e.tanggal ASC, e.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(int $id_kategori, string $nama_event, string $tanggal, string $lokasi, int $harga_tiket, int $kuota): bool {
        $sql = "INSERT INTO {$this->table} (id_kategori, nama_event, tanggal, lokasi, harga_tiket, kuota)
                VALUES (:id_kategori, :nama_event, :tanggal, :lokasi, :harga_tiket, :kuota)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_kategori' => $id_kategori,
            ':nama_event' => $nama_event,
            ':tanggal' => $tanggal,
            ':lokasi' => $lokasi,
            ':harga_tiket' => $harga_tiket,
            ':kuota' => $kuota
        ]);
    }

    public function update(int $id, int $id_kategori, string $nama_event, string $tanggal, string $lokasi, int $harga_tiket, int $kuota): bool {
        $sql = "UPDATE {$this->table}
                SET id_kategori = :id_kategori, nama_event = :nama_event, tanggal = :tanggal,
                    lokasi = :lokasi, harga_tiket = :harga_tiket, kuota = :kuota
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':id_kategori' => $id_kategori,
            ':nama_event' => $nama_event,
            ':tanggal' => $tanggal,
            ':lokasi' => $lokasi,
            ':harga_tiket' => $harga_tiket,
            ':kuota' => $kuota
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
