<?php
class Buku {
    private $conn;
    private $table_name = "buku";

    public $id;
    public $judul;
    public $pengarang;
    public $tahun;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Ambil semua buku
    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Tambah buku baru
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (judul, pengarang, tahun)
                  VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        if ($stmt->execute([$this->judul, $this->pengarang, $this->tahun])) {
            return true;
        }
        return false;
    }

    // Update buku
    public function update() {
        $query = "UPDATE " . $this->table_name . "
                  SET judul = ?, pengarang = ?, tahun = ?
                  WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        if ($stmt->execute([$this->judul, $this->pengarang, $this->tahun, $this->id])) {
            return true;
        }
        return false;
    }

    // Hapus buku
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        if ($stmt->execute([$this->id])) {
            return true;
        }
        return false;
    }
}
?>
