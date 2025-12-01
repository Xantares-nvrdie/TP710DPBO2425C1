<?php
$isEdit = ($action === 'edit' && $vm->currentMatch);
$match = $isEdit ? $vm->currentMatch : [
    'id_game'   => '',
    'id_team1'  => '',
    'id_team2'  => '',
    'match_date'=> '',
    'venue'     => ''
];

$date = '';
$time = '';
if ($isEdit && !empty($match['match_date'])) {
    $dt = new DateTime($match['match_date']);
    $date = $dt->format('Y-m-d');
    $time = $dt->format('H:i');
}
?>

<div id="matchFormApp" class="mb-4">
    <form method="post"
        action="index.php?page=matches&action=<?= $isEdit ? 'edit&id=' . $vm->currentMatch['id'] : 'create' ?>"
        @submit="beforeSubmit"
        class="row g-3" autocomplete="off">

        <div class="mb-3">
            <label class="form-label">Game</label>
            <select name="id_game" class="form-select" v-model="form.id_game" required>
                <option value="">-- Pilih Game --</option>
                <?php foreach ($vm->games as $g): ?>
                    <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tim 1</label>
            <select name="id_team1" class="form-select" v-model="form.id_team1" required>
                <option value="">-- Pilih Tim 1 --</option>
                <?php foreach ($vm->teams as $t): ?>
                    <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tim 2</label>
            <select name="id_team2" class="form-select" v-model="form.id_team2" required>
                <option value="">-- Pilih Tim 2 --</option>
                <?php foreach ($vm->teams as $t): ?>
                    <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="match_date" class="form-control"
                   v-model="form.match_date" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jam</label>
            <input type="time" name="match_time" class="form-control"
                   v-model="form.match_time" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Venue</label>
            <input type="text" name="venue" class="form-control"
                   v-model="form.venue" required>
        </div>

        <!-- Preview live dengan data binding -->
        <div class="card-soft mb-3">
            <div class="card-soft-header px-3 px-md-4 py-2">
                Preview Jadwal (Data Binding)
            </div>
            <div class="px-3 px-md-4 py-3">
                <p style="font-size: 0.9rem;">
                    <strong>{{ previewTeam1 }} vs {{ previewTeam2 }}</strong><br>
                    Game: {{ previewGame }}<br>
                    Waktu: {{ form.match_date }} {{ form.match_time }}<br>
                    Venue: {{ form.venue || '-' }}
                </p>
            </div>
        </div>


        <div class="col-12 d-flex gap-2 justify-content-end mt-2">
            <a href="index.php?page=matches" class="btn btn-outline-soft btn-pill">
                <i class="bi bi-x-circle"></i> Batal
            </a>
            <button type="submit" class="btn btn-primary-soft btn-pill">
                <i class="bi bi-check2-circle"></i>
                <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Match' ?>
            </button>
        </div>
    </form>
</div>

<script>
const { createApp } = Vue;

createApp({
    // inisialisasi data dengan nilai dari PHP
    data() {
        return {
            form: {
                id_game: '<?= $match['id_game'] ?>',
                id_team1: '<?= $match['id_team1'] ?>',
                id_team2: '<?= $match['id_team2'] ?>',
                match_date: '<?= $date ?>',
                match_time: '<?= $time ?>',
                venue: '<?= htmlspecialchars($match['venue'], ENT_QUOTES) ?>'
            },
            games: [
                <?php foreach ($vm->games as $g): ?>
                { id: '<?= $g['id'] ?>', name: '<?= addslashes($g['name']) ?>' },
                <?php endforeach; ?>
            ],
            teams: [
                <?php foreach ($vm->teams as $t): ?>
                { id: '<?= $t['id'] ?>', name: '<?= addslashes($t['name']) ?>' },
                <?php endforeach; ?>
            ]
        }
    },
    computed: {
        previewGame() {
            const g = this.games.find(x => x.id === this.form.id_game);
            return g ? g.name : '-';
        },
        previewTeam1() {
            const t1 = this.teams.find(x => x.id === this.form.id_team1);
            return t1 ? t1.name : 'Tim 1';
        },
        previewTeam2() {
            const t2 = this.teams.find(x => x.id === this.form.id_team2);
            return t2 ? t2.name : 'Tim 2';
        }
    },
    methods: {
        beforeSubmit() {
            //validasi sebelum submit
            if (this.form.id_team1 === this.form.id_team2) {
                alert('Tim 1 dan Tim 2 tidak boleh sama.');
                return false; //mencegah submit
            }
            return true; //melanjutkan submit
        }
    }
}).mount('#matchFormApp'); //mount aplikasi Vue pada elemen dengan id matchFormApp
</script>
