<?php
require_once 'viewmodels/PlayerViewModel.php';

$vm = new PlayerViewModel($pdo);
$action = $_GET['action'] ?? 'index';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $vm->handleCreate($_POST);
    if ($vm->error === '') {
        header("Location: index.php?page=players");
        exit;
    }
} elseif ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
    $vm->handleUpdate($id, $_POST);
    if ($vm->error === '') {
        header("Location: index.php?page=players");
        exit;
    }
} elseif ($action === 'delete' && $id) {
    $vm->handleDelete($id);
    header("Location: index.php?page=players");
    exit;
}

$vm->loadAll();
if ($action === 'edit' && $id) {
    $vm->loadForForm($id);
}

include 'views/layout/header.php';
?>

<div class="card-soft mb-4">
    <div class="card-soft-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 px-3 px-md-4 py-3">
        <div>
            <div class="page-header-title mb-1">
                <i class="bi bi-person-badge me-1"></i> Players
            </div>
            <div class="page-header-sub">
                Daftar anggota dari setiap tim peserta turnamen.
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <form class="d-flex align-items-center search-input" onsubmit="return false;">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-transparent border-end-0">
                        <i class="bi bi-search text-secondary"></i>
                    </span>
                    <input type="text" id="searchPlayer" class="form-control border-start-0" placeholder="Cari pemain...">
                </div>
            </form>
            <a href="index.php?page=players&action=create_form" class="btn btn-primary-soft btn-pill btn-sm">
                <i class="bi bi-plus-circle"></i> Tambah Pemain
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
        if ($action === 'create_form' || ($action === 'edit' && $vm->currentPlayer)) {
            include 'views/players/form.php';
            echo '<hr class="border-secondary-subtle my-3">';
        }
        ?>

        <?php if (empty($vm->players)): ?>
            <div class="alert alert-custom mb-0">
                Belum ada pemain terdaftar. Tambahkan pemain pada halaman ini.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle table-dark" id="playersTable">
                    <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Pemain</th>
                        <th style="width: 220px;">Tim</th>
                        <th style="width: 160px;" class="text-end">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($vm->players as $p): ?>
                        <tr>
                            <td><span class="pill-id">#<?= $p['id'] ?></span></td>
                            <td class="fw-semibold"><?= htmlspecialchars($p['name']) ?></td>
                            <td><span class="chip-faculty"><?= htmlspecialchars($p['team_name']) ?></span></td>
                            <td class="text-end table-actions">
                                <a href="index.php?page=players&action=edit&id=<?= $p['id'] ?>" class="btn btn-outline-soft btn-sm btn-pill">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="index.php?page=players&action=delete&id=<?= $p['id'] ?>" class="btn btn-outline-soft btn-sm btn-pill"
                                   onclick="return confirm('Hapus pemain ini?')">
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
    const searchP = document.getElementById('searchPlayer');
    const tableP = document.getElementById('playersTable');
    if (searchP && tableP) {
        searchP.addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            const rows = tableP.querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });
    }
</script>

<?php include 'views/layout/footer.php'; ?>
