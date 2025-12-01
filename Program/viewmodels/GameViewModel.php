<?php
require_once 'models/Game.php';

class GameViewModel
{
    private Game $gameModel; //atribut model
    public array $games = []; //menyimpan daftar game
    public ?array $currentGame = null; //menyimpan data game saat ini
    public string $error = ''; //menyimpan pesan error

    //konstruktor untuk inisialisasi model game
    public function __construct(PDO $pdo)
    {
        $this->gameModel = new Game($pdo);
    }

    //mengambil semua data game
    public function loadAll(): void
    {
        $this->games = $this->gameModel->getAll();
    }

    //mengambil data game berdasarkan id
    public function loadById(int $id): void
    {
        $this->currentGame = $this->gameModel->getById($id);
    }

    //menangani pembuatan game baru
    public function handleCreate(array $post): void
    {
        $name  = trim($post['name'] ?? '');
        $genre = trim($post['genre'] ?? '');

        if ($name === '' || $genre === '') {
            $this->error = 'Nama dan genre wajib diisi.';
            return;
        }

        $this->gameModel->create($name, $genre);
    }

    //menangani pembaruan data game
    public function handleUpdate(int $id, array $post): void
    {
        $name  = trim($post['name'] ?? '');
        $genre = trim($post['genre'] ?? '');

        if ($name === '' || $genre === '') {
            $this->error = 'Nama dan genre wajib diisi.';
            return;
        }

        $this->gameModel->update($id, $name, $genre);
    }

    //menangani penghapusan game
    public function handleDelete(int $id): void
    {
        $this->gameModel->delete($id);
    }
}
