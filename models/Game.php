<?php
class Game
{
    private PDO $pdo; // Database connection

    //konstruktor untuk inisialisasi koneksi database
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    //mengambil semua data game dari tabel games
    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM games ORDER BY id ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //mengambil data game berdasarkan id
    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM games WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ?: null;
    }

    //menambahkan data game baru ke tabel games
    public function create(string $name, string $genre): bool
    {
        $stmt = $this->pdo->prepare("INSERT INTO games (name, genre) VALUES (?, ?)");
        return $stmt->execute([$name, $genre]);
    }

    //memperbarui data game yang sudah ada berdasarkan id
    public function update(int $id, string $name, string $genre): bool
    {
        $stmt = $this->pdo->prepare("UPDATE games SET name = ?, genre = ? WHERE id = ?");
        return $stmt->execute([$name, $genre, $id]);
    }

    //menghapus data game berdasarkan id
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM games WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
