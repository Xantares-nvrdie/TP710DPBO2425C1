<?php
require_once 'models/Player.php';

class PlayerViewModel
{
    private Player $playerModel; //atribut model
    public array $players = []; //menyimpan daftar player
    public array $teams = []; //menyimpan daftar team
    public ?array $currentPlayer = null; //menyimpan data player saat ini
    public string $error = ''; //menyimpan pesan error

    //konstruktor untuk inisialisasi model player
    public function __construct(PDO $pdo)
    {
        $this->playerModel = new Player($pdo);
    }

    //mengambil semua data player beserta nama timnya
    public function loadAll(): void
    {
        $this->players = $this->playerModel->getAllWithTeam();
        $this->teams   = $this->playerModel->getAllTeams();
    }

    //mengambil data untuk form create/update
    public function loadForForm(int $id = null): void
    {
        $this->teams = $this->playerModel->getAllTeams();
        if ($id !== null) {
            $this->currentPlayer = $this->playerModel->getById($id);
        }
    }

    //menangani pembuatan player baru
    public function handleCreate(array $post): void
    {
        $name    = trim($post['name'] ?? '');
        $id_team = (int)($post['id_team'] ?? 0);

        if ($name === '' || $id_team === 0) {
            $this->error = 'Nama pemain dan tim wajib diisi.';
            return;
        }

        $this->playerModel->create($name, $id_team);
    }

    //menangani pembaruan data player
    public function handleUpdate(int $id, array $post): void
    {
        $name    = trim($post['name'] ?? '');
        $id_team = (int)($post['id_team'] ?? 0);

        if ($name === '' || $id_team === 0) {
            $this->error = 'Nama pemain dan tim wajib diisi.';
            return;
        }

        $this->playerModel->update($id, $name, $id_team);
    }

    //menangani penghapusan player
    public function handleDelete(int $id): void
    {
        $this->playerModel->delete($id);
    }
}
