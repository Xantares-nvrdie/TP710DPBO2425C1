<?php
require_once 'viewmodels/TeamViewModel.php';

$vm = new TeamViewModel($pdo);
$action = $_GET['action'] ?? 'index';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $vm->handleCreate($_POST);
    if ($vm->error === '') {
        header("Location: index.php?page=teams");
        exit;
    }
} elseif ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
    $vm->handleUpdate($id, $_POST);
    if ($vm->error === '') {
        header("Location: index.php?page=teams");
        exit;
    }
} elseif ($action === 'delete' && $id) {
    $vm->handleDelete($id);
    header("Location: index.php?page=teams");
    exit;
}

if ($action === 'edit' && $id) {
    $vm->loadById($id);
}

$vm->loadAll();

include 'views/layout/header.php';
?>

<div class="card-soft mb-4">
    <div class="card-soft-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 px-3 px-md-4 py-3">
        <div>
            <div class="page-header-title mb-1">
                <i class="bi bi-people me-1"></i> Teams
            </div>
            <div class="page-header-sub">
                Data grup tim peserta turnamen kampus.
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <form class="d-flex align-items-center search-input" onsubmit="return false;">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-transparent border-end-0">
                        <i class="bi bi-search text-secondary"></i>
                    </span>
                    <input type="text" id="searchTeam" class="form-control border-start-0" placeholder="Cari tim...">
                </div>
            </form>
            <a href="index.php?page=teams&action=create_form" class="btn btn-primary-soft btn-pill btn-sm">
                <i class="bi bi-plus-circle"></i> Tambah Tim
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
        if ($action === 'create_form' || ($action === 'edit' && $vm->currentTeam)) {
            include 'views/teams/form.php';
            echo '<hr class="border-secondary-subtle my-3">';
        }
        ?>

        <?php if (empty($vm->teams)): ?>
            <div class="alert alert-custom mb-0">
                Belum ada tim terdaftar. Tambahkan minimal satu tim untuk mengelola pemain dan pertandingan.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle table-dark" id="teamsTable">
                    <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Nama Tim</th>
                        <th style="width: 220px;">Prodi</th>
                        <th style="width: 160px;" class="text-end">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($vm->teams as $t): ?>
                        <tr>
                            <td><span class="pill-id">#<?= $t['id'] ?></span></td>
                            <td class="fw-semibold"><?= htmlspecialchars($t['name']) ?></td>
                            <td>
                                <span class="chip-faculty"><?= htmlspecialchars($t['faculty']) ?></span>
                            </td>
                            <td class="text-end table-actions">
                                <a href="index.php?page=teams&action=edit&id=<?= $t['id'] ?>"
                                   class="btn btn-outline-soft btn-sm btn-pill">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="index.php?page=teams&action=delete&id=<?= $t['id'] ?>"
                                   class="btn btn-outline-soft btn-sm btn-pill"
                                   onclick="return confirm('Hapus tim ini?')">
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
    const searchTeam = document.getElementById('searchTeam');
    const tableTeam = document.getElementById('teamsTable');
    if (searchTeam && tableTeam) {
        searchTeam.addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            const rows = tableTeam.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    }
</script>

<?php include 'views/layout/footer.php'; ?>
