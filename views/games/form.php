<?php
$isEdit = ($action === 'edit' && $vm->currentGame);
?>

<form method="POST" action="index.php?page=games&action=<?= $isEdit ? 'edit&id=' . $vm->currentGame['id'] : 'create' ?>" class="row g-3" autocomplete="off">

    <div class="col-12">
        <label class="form-label">Nama Game</label>
        <input
            type="text"
            name="name"
            class="form-control"
            placeholder="Contoh: Mobile Legends"
            required
            value="<?= $isEdit ? htmlspecialchars($vm->currentGame['name']) : '' ?>"
        >
    </div>

    <div class="col-12">
        <label class="form-label">Genre</label>
        <select name="genre" class="form-select" required>
            <?php
            $genres = ['MOBA', 'FPS', 'Battle Royale', 'RTS', 'Sports', 'Racing'];
            $selected = $isEdit ? $vm->currentGame['genre'] : '';
            foreach ($genres as $g):
            ?>
                <option value="<?= $g ?>" <?= ($selected === $g) ? 'selected' : '' ?>>
                    <?= $g ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-12 d-flex gap-2 justify-content-end mt-2">
        <a href="index.php?page=games" class="btn btn-outline-soft btn-pill">
            <i class="bi bi-x-circle"></i> Batal
        </a>
        <button type="submit" class="btn btn-primary-soft btn-pill">
            <i class="bi bi-check2-circle"></i>
            <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Game' ?>
        </button>
    </div>
</form>
