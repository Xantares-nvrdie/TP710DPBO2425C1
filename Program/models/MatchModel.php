<?php
class MatchModel
{
    private PDO $pdo; // Database connection

    //kontruktor untuk inisialisasi koneksi database
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    //mengambil semua data match beserta nama game dan tim yang bertanding
    public function getAllWithNames(): array
    {
        $sql = "SELECT m.*,
                    g.name  AS game_name,
                    t1.name AS team1_name,
                    t2.name AS team2_name
                FROM matches m
                JOIN games g ON m.id_game = g.id
                JOIN teams t1 ON m.id_team1 = t1.id
                JOIN teams t2 ON m.id_team2 = t2.id
                ORDER BY id ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //mengambil semua data game untuk dropdown
    public function getAllGames(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM games ORDER BY name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //mengambil semua data tim untuk dropdown
    public function getAllTeams(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM teams ORDER BY name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //mengambil data match berdasarkan id
    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM matches WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ?: null;
    }

    //menambahkan data match baru ke tabel matches
    public function create(int $id_game, int $id_team1, int $id_team2, string $match_date, string $venue): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO matches (id_game, id_team1, id_team2, match_date, venue)
            VALUES (?, ?, ?, ?, ?)"
        );
        return $stmt->execute([$id_game, $id_team1, $id_team2, $match_date, $venue]);
    }

    //memperbarui data match yang sudah ada berdasarkan id
    public function update(int $id, int $id_game, int $id_team1, int $id_team2, string $match_date, string $venue): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE matches
            SET id_game = ?, id_team1 = ?, id_team2 = ?, match_date = ?, venue = ?
            WHERE id = ?"
        );
        return $stmt->execute([$id_game, $id_team1, $id_team2, $match_date, $venue, $id]);
    }

    //menghapus data match berdasarkan id
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM matches WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
