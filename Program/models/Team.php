<?php
// models/Team.php
class Team
{
    private PDO $pdo; // Database connection

    //konstruktor untuk inisialisasi koneksi database
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    //mengambil semua data team dari tabel teams
    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM teams ORDER BY id ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //mengambil data team berdasarkan id
    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM teams WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ?: null;
    }

    //menambahkan data team baru ke tabel teams
    public function create(string $name, string $faculty): bool
    {
        $stmt = $this->pdo->prepare("INSERT INTO teams (name, faculty) VALUES (?, ?)");
        return $stmt->execute([$name, $faculty]);
    }

    //memperbarui data team yang sudah ada berdasarkan id
    public function update(int $id, string $name, string $faculty): bool
    {
        $stmt = $this->pdo->prepare("UPDATE teams SET name = ?, faculty = ? WHERE id = ?");
        return $stmt->execute([$name, $faculty, $id]);
    }

    //menghapus data team berdasarkan id
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM teams WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
