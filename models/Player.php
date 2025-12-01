<?php
// models/Player.php
class Player
{
    private PDO $pdo; // Database connection

    //konstruktor untuk inisialisasi koneksi database
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    //mengambil semua data player beserta nama timnya
    public function getAllWithTeam(): array
    {
        $sql = "SELECT p.*, t.name AS team_name
                FROM players p
                JOIN teams t ON p.id_team = t.id
                ORDER BY p.id ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //mengambil semua data tim untuk dropdown
    public function getAllTeams(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM teams ORDER BY name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //mengambil data player berdasarkan id
    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM players WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ?: null;
    }

    //menambahkan data player baru ke tabel players
    public function create(string $name, int $id_team): bool
    {
        $stmt = $this->pdo->prepare("INSERT INTO players (name, id_team) VALUES (?, ?)");
        return $stmt->execute([$name, $id_team]);
    }

    //memperbarui data player yang sudah ada berdasarkan id
    public function update(int $id, string $name, int $id_team): bool
    {
        $stmt = $this->pdo->prepare("UPDATE players SET name = ?, id_team = ? WHERE id = ?");
        return $stmt->execute([$name, $id_team, $id]);
    }

    //menghapus data player berdasarkan id
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM players WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
