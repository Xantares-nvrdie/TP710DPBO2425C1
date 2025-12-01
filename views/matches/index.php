<?php
require_once 'viewmodels/MatchViewModel.php';

$vm = new MatchViewModel($pdo);
$action = $_GET['action'] ?? 'index';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $vm->handleCreate($_POST);
    if ($vm->error === '') {
        header("Location: index.php?page=matches");
        exit;
    }
} elseif ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
    $vm->handleUpdate($id, $_POST);
    if ($vm->error === '') {
        header("Location: index.php?page=matches");
        exit;
    }
} elseif ($action === 'delete' && $id) {
    $vm->handleDelete($id);
    header("Location: index.php?page=matches");
    exit;
}

$vm->loadAll();
if ($action === 'create_form' || ($action === 'edit' && $id)) {
    $vm->loadForForm($id ?? null);
}

include 'views/layout/header.php';
?>

<div class="card-soft mb-4">
    <div class="card-soft-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 px-3 px-md-4 py-3">
        <div>
            <div class="page-header-title mb-1">
                <i class="bi bi-trophy me-1"></i> Matches
            </div>
            <div class="page-header-sub">
                Jadwal pertandingan resmi turnamen.
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <a href="index.php?page=matches&action=create_form" class="btn btn-primary-soft btn-pill btn-sm">
                <i class="bi bi-plus-circle"></i> Jadwal Baru
            </a>
        </div>
    </div>

    <div class="px-3 px-md-4 py-3">
        <?php if ($vm->error): ?>
            <div class="alert alert-custom-danger mb-3"><?= htmlspecialchars($vm->error) ?></div>
        <?php endif; ?>

        <?php
        if ($action === 'create_form' || ($action === 'edit' && $vm->currentMatch)) {
            include 'views/matches/form.php';
            echo '<hr class="border-secondary-subtle my-3">';
        }
        ?>

        <?php if (empty($vm->matches)): ?>
            <div class="alert alert-custom mb-0">
                Belum ada pertandingan dijadwalkan.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle table-dark" id="matchesTable">
                    <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Pertandingan</th>
                        <th style="width: 150px;">Game</th>
                        <th style="width: 200px;">Jadwal</th>
                        <th style="width: 160px;" class="text-end">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($vm->matches as $m): ?>
                        <tr>
                            <td><span class="pill-id">#<?= $m['id'] ?></span></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($m['team1_name']) ?> <span class="vs">vs</span> <?= htmlspecialchars($m['team2_name']) ?></div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);"><?= htmlspecialchars($m['venue']) ?></div>
                            </td>
                            <td><span class="chip-genre"><?= htmlspecialchars($m['game_name']) ?></span></td>
                            <td><?= htmlspecialchars($m['match_date']) ?></td>
                            <td class="text-end table-actions">
                                <a href="index.php?page=matches&action=edit&id=<?= $m['id'] ?>" class="btn btn-outline-soft btn-sm btn-pill">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="index.php?page=matches&action=delete&id=<?= $m['id'] ?>" class="btn btn-outline-soft btn-sm btn-pill"
                                   onclick="return confirm('Hapus jadwal ini?')">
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

<?php include 'views/layout/footer.php'; ?>
