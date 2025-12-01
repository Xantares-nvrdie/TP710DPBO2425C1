<?php
require_once 'viewmodels/GameViewModel.php';

$vm = new GameViewModel($pdo); //inisialisasi ViewModel
$action = $_GET['action'] ?? 'index'; //menangkap aksi dari query string
$id = isset($_GET['id']) ? (int)$_GET['id'] : null; //menangkap id jika ada

//menangani aksi berdasarkan request
if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $vm->handleCreate($_POST);
    if ($vm->error === '') {
        header("Location: index.php?page=games");
        exit;
    }
} elseif ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
    $vm->handleUpdate($id, $_POST);
    if ($vm->error === '') {
        header("Location: index.php?page=games");
        exit;
    }
} elseif ($action === 'delete' && $id) {
    $vm->handleDelete($id);
    header("Location: index.php?page=games");
    exit;
}

//memuat data game untuk form edit
if ($action === 'edit' && $id) {
    $vm->loadById($id);
}

//memuat semua data game
$vm->loadAll();

include 'views/layout/header.php';
?>

<div class="card-soft mb-4">
    <div class="card-soft-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 px-3 px-md-4 py-3">
        <div>
            <div class="page-header-title mb-1">
                <i class="bi bi-joystick me-1"></i> Games
            </div>
            <div class="page-header-sub">
                Data master game yang dipertandingkan dalam turnamen.
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <form class="d-flex align-items-center search-input" onsubmit="return false;">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-transparent border-end-0">
                        <i class="bi bi-search text-secondary"></i>
                    </span>
                    <input type="text" id="searchGame" class="form-control border-start-0" placeholder="Cari game...">
                </div>
            </form>
            <a href="index.php?page=games&action=create_form" class="btn btn-primary-soft btn-pill btn-sm">
                <i class="bi bi-plus-circle"></i> Tambah Game
            </a>
        </div>
    </div>

    
    <div class="px-3 px-md-4 py-3">
        <?php if ($vm->error): ?>
            <div class="alert alert-custom-danger mb-3">
                <?= htmlspecialchars($vm->error) ?>
            </div>
        <?php endif; ?>

        <?php
        if ($action === 'create_form' || ($action === 'edit' && $vm->currentGame)) {
            include 'views/games/form.php';
            echo '<hr class="border-secondary-subtle my-3">';
        }
        ?>

        <?php if (empty($vm->games)): ?>
            <div class="alert alert-custom mb-0">
                Belum ada game yang terdaftar. Tambahkan minimal satu game untuk mendemokan relasi ke Matches.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle table-dark" id="gamesTable">
                    <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Game</th>
                        <th style="width: 140px;">Genre</th>
                        <th style="width: 160px;" class="text-end">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($vm->games as $g): ?>
                        <tr>
                            <td>
                                <span class="pill-id">#<?= $g['id'] ?></span>
                            </td>
                            <td>
                                <div class="fw-semibold" style="font-size: 0.95rem;">
                                    <?= htmlspecialchars($g['name']) ?>
                                </div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">
                                    Game resmi <?= htmlspecialchars($g['genre']) ?> untuk turnamen.
                                </div>
                            </td>
                            <td>
                                <span class="chip-genre"><?= htmlspecialchars($g['genre']) ?></span>
                            </td>
                            <td class="text-end table-actions">
                                <a href="index.php?page=games&action=edit&id=<?= $g['id'] ?>"
                                   class="btn btn-outline-soft btn-sm btn-pill">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="index.php?page=games&action=delete&id=<?= $g['id'] ?>"
                                   class="btn btn-outline-soft btn-sm btn-pill"
                                   onclick="return confirm('Hapus game ini?')">
                                    <i class="bi bi-trash3"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    //fungsi pencarian game secara langsung
    const searchInput = document.getElementById('searchGame');
    //mengambil tabel game
    const table = document.getElementById('gamesTable');
    //menambahkan event listener untuk input pencarian
    if (searchInput && table) {
        searchInput.addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    }
</script>

<?php include 'views/layout/footer.php'; ?>
