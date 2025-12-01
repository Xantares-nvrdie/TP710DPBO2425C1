<?php
require_once 'models/MatchModel.php';

class MatchViewModel
{
    private MatchModel $matchModel; //atribut model
    public array $matches = []; //menyimpan daftar match
    public array $games = []; //menyimpan daftar game
    public array $teams = []; //menyimpan daftar team
    public ?array $currentMatch = null; //menyimpan data match saat ini
    public string $error = ''; //menyimpan pesan error

    //konstruktor untuk inisialisasi model match
    public function __construct(PDO $pdo)
    {
        $this->matchModel = new MatchModel($pdo);
    }

    //mengambil semua data match dengan nama game dan tim
    public function loadAll(): void
    {
        $this->matches = $this->matchModel->getAllWithNames();
    }

    //mengambil data untuk form create/update
    public function loadForForm(int $id = null): void
    {
        $this->games = $this->matchModel->getAllGames();
        $this->teams = $this->matchModel->getAllTeams();

        if ($id !== null) {
            $this->currentMatch = $this->matchModel->getById($id);
        }
    }

    //menangani pembuatan match baru
    public function handleCreate(array $post): void
    {
        $id_game  = (int)($post['id_game'] ?? 0);
        $id_team1 = (int)($post['id_team1'] ?? 0);
        $id_team2 = (int)($post['id_team2'] ?? 0);
        $date     = trim($post['match_date'] ?? '');
        $time     = trim($post['match_time'] ?? '');
        $venue    = trim($post['venue'] ?? '');

        if ($id_game === 0 || $id_team1 === 0 || $id_team2 === 0 || $date === '' || $time === '' || $venue === '') {
            $this->error = 'Semua field wajib diisi.';
            return;
        }

        if ($id_team1 === $id_team2) {
            $this->error = 'Tim 1 dan Tim 2 tidak boleh sama.';
            return;
        }

        $datetime = $date . ' ' . $time . ':00';
        $this->matchModel->create($id_game, $id_team1, $id_team2, $datetime, $venue);
    }

    //menangani pembaruan data match
    public function handleUpdate(int $id, array $post): void
    {
        $id_game  = (int)($post['id_game'] ?? 0);
        $id_team1 = (int)($post['id_team1'] ?? 0);
        $id_team2 = (int)($post['id_team2'] ?? 0);
        $date     = trim($post['match_date'] ?? '');
        $time     = trim($post['match_time'] ?? '');
        $venue    = trim($post['venue'] ?? '');

        if ($id_game === 0 || $id_team1 === 0 || $id_team2 === 0 || $date === '' || $time === '' || $venue === '') {
            $this->error = 'Semua field wajib diisi.';
            return;
        }

        if ($id_team1 === $id_team2) {
            $this->error = 'Tim 1 dan Tim 2 tidak boleh sama.';
            return;
        }

        $datetime = $date . ' ' . $time . ':00';
        $this->matchModel->update($id, $id_game, $id_team1, $id_team2, $datetime, $venue);
    }

    //menangani penghapusan match
    public function handleDelete(int $id): void
    {
        $this->matchModel->delete($id);
    }
}
