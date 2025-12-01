<?php
require_once 'models/Team.php';

class TeamViewModel
{
    private Team $teamModel; //atribut model
    public array $teams = []; //menyimpan daftar team
    public ?array $currentTeam = null; //menyimpan data team saat ini
    public string $error = ''; //menyimpan pesan error

    //konstruktor untuk inisialisasi model team
    public function __construct(PDO $pdo)
    {
        $this->teamModel = new Team($pdo);
    }

    //mengambil semua data team
    public function loadAll(): void
    {
        $this->teams = $this->teamModel->getAll();
    }

    //mengambil data team berdasarkan id
    public function loadById(int $id): void
    {
        $this->currentTeam = $this->teamModel->getById($id);
    }

    //menangani pembuatan team baru
    public function handleCreate(array $post): void
    {
        $name    = trim($post['name'] ?? '');
        $faculty = trim($post['faculty'] ?? '');

        if ($name === '' || $faculty === '') {
            $this->error = 'Nama tim dan fakultas wajib diisi.';
            return;
        }

        $this->teamModel->create($name, $faculty);
    }

    //menangani pembaruan data team
    public function handleUpdate(int $id, array $post): void
    {
        $name    = trim($post['name'] ?? '');
        $faculty = trim($post['faculty'] ?? '');

        if ($name === '' || $faculty === '') {
            $this->error = 'Nama tim dan fakultas wajib diisi.';
            return;
        }

        $this->teamModel->update($id, $name, $faculty);
    }

    //menangani penghapusan team
    public function handleDelete(int $id): void
    {
        $this->teamModel->delete($id);
    }
}
