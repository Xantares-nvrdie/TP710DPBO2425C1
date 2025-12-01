<?php
$isEdit = ($action === 'edit' && $vm->currentPlayer);
$player = $isEdit ? $vm->currentPlayer : ['name' => '', 'id_team' => ''];
$teams = $vm->teams ?: $vm->playerModel?->getAllTeams() ?? [];//mendapatkan daftar tim jika belum ada
?>

<form method="post"
    action="index.php?page=players&action=<?= $isEdit ? 'edit&id=' . $vm->currentPlayer['id'] : 'create' ?>"
    class="row g-3" autocomplete="off"
>

    <div class="mb-3">
        <label class="form-label">Nama Pemain</label>
        <input type="text" name="name" class="form-control"
            value="<?= htmlspecialchars($player['name']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Tim</label>
        <select name="id_team" class="form-select" required>
            <option value="">-- Pilih Tim --</option>
            <?php foreach ($vm->teams as $t): ?>
                <option value="<?= $t['id'] ?>"
                    <?= ($player['id_team'] == $t['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($t['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-12 d-flex gap-2 justify-content-end mt-2">
        <a href="index.php?page=players" class="btn btn-outline-soft btn-pill">
            <i class="bi bi-x-circle"></i> Batal
        </a>
        <button type="submit" class="btn btn-primary-soft btn-pill">
            <i class="bi bi-check2-circle"></i>
            <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Player' ?>
        </button>
    </div>
</form>
