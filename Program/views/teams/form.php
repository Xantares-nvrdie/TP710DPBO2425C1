<?php
$isEdit = ($action === 'edit' && $vm->currentTeam);
$team = $isEdit ? $vm->currentTeam : ['name' => '', 'faculty' => ''];
?>

<form method="post"
    action="index.php?page=teams&action=<?= $isEdit ? 'edit&id=' . $vm->currentTeam['id'] : 'create' ?>"
    class="row g-3" autocomplete="off"
>

    <div class="mb-3">
        <label class="form-label">Nama Tim</label>
        <input type="text" name="name" class="form-control"
                value="<?= htmlspecialchars($team['name']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Prodi</label>
        <input type="text" name="faculty" class="form-control"
                value="<?= htmlspecialchars($team['faculty']) ?>" required>
    </div>
    <div class="col-12 d-flex gap-2 justify-content-end mt-2">
        <a href="index.php?page=teams" class="btn btn-outline-soft btn-pill">
            <i class="bi bi-x-circle"></i> Batal
        </a>
        <button type="submit" class="btn btn-primary-soft btn-pill">
            <i class="bi bi-check2-circle"></i>
            <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Team' ?>
        </button>
    </div>
</form>
