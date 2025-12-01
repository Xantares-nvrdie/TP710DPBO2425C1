<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'models/Game.php';
require_once 'models/Team.php';
require_once 'models/Player.php';
require_once 'models/MatchModel.php';

$gModel = new Game($pdo);
$tModel = new Team($pdo);
$pModel = new Player($pdo);
$mModel = new MatchModel($pdo);

$totalGames   = count($gModel->getAll());
$totalTeams   = count($tModel->getAll());
$totalPlayers = count($pModel->getAllWithTeam());
$totalMatches = count($mModel->getAllWithNames());
?>

<div class="hero-gradient mb-4">
    <img class="dashboard-floating-logo" src="assets/weladalah.jpeg" alt="logo">
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div>
            <div class="d-inline-flex align-items-center gap-2 mb-2">
                <span class="badge-soft badge-soft-primary"><i class="bi bi-lightbulb"></i> Live MVVM Demo</span>
                <span class="badge-soft badge-soft-green"><i class="bi bi-code-slash"></i> PHP + JS Binding</span>
            </div>
            <h1 class="h3 mb-2">Panel Turnamen Esport Kampus</h1>
            <p class="mb-0" style="font-size: 0.9rem; color: #cbd5f5;">
                Kelola game, tim, pemain, dan jadwal pertandingan dalam satu dashboard.  
                Halaman ini dapat digunakan sebagai highlight fitur utama saat demo praktikum.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
            <a href="index.php?page=matches&action=create_form" class="btn btn-primary-soft btn-pill">
                <i class="bi bi-plus-circle"></i> Jadwal Match Baru
            </a>
            <a href="index.php?page=games&action=create_form" class="btn btn-outline-soft btn-pill">
                <i class="bi bi-joystick"></i> Tambah Game
            </a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-title">Games</div>
            <div class="stat-value d-flex align-items-baseline gap-1">
                <span><?= $totalGames ?></span>
            </div>
            <div class="stat-tag"><i class="bi bi-joystick"></i> Daftar game aktif</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-title">Teams</div>
            <div class="stat-value d-flex align-items-baseline gap-1">
                <span><?= $totalTeams ?></span>
            </div>
            <div class="stat-tag"><i class="bi bi-people"></i> Tim terdaftar</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-title">Players</div>
            <div class="stat-value d-flex align-items-baseline gap-1">
                <span><?= $totalPlayers ?></span>
            </div>
            <div class="stat-tag"><i class="bi bi-person-badge"></i> Anggota tim</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-title">Matches</div>
            <div class="stat-value d-flex align-items-baseline gap-1">
                <span><?= $totalMatches ?></span>
            </div>
            <div class="stat-tag"><i class="bi bi-trophy"></i> Jadwal pertandingan</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card-soft h-100">
            <div class="card-soft-header d-flex justify-content-between align-items-center px-3 px-md-4 py-3">
                <div>
                    <div class="page-header-title mb-1" style="font-size: 1rem;">Jadwal Match Terbaru</div>
                    <div class="page-header-sub">Cuplikan data dari tabel Matches</div>
                </div>
                <a href="index.php?page=matches" class="btn btn-outline-soft btn-pill btn-sm">
                    Lihat semua <i class="bi bi-arrow-right-short"></i>
                </a>
            </div>
            <div class="px-3 px-md-4 py-3">
                <?php
                $latest = $mModel->getAllWithNames();
                $latest = array_slice($latest, 0, 5);
                if (!$latest): ?>
                    <div class="alert alert-custom mb-0">
                        Belum ada match yang dijadwalkan. Tambahkan lewat menu <strong>Matches</strong>.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle table-dark">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Match</th>
                                <th>Game</th>
                                <th>Waktu</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($latest as $row): ?>
                                <tr>
                                    <td><span class="pill-id">#<?= $row['id'] ?></span></td>
                                    <td>
                                        <div class="fw-semibold" style="font-size: 0.9rem;">
                                            <?= htmlspecialchars($row['team1_name']) ?>
                                            <span class="vs">vs</span>
                                            <?= htmlspecialchars($row['team2_name']) ?>
                                        </div>
                                        <div style="font-size: 0.78rem; color: var(--text-muted);">
                                            <?= htmlspecialchars($row['venue']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="chip-genre"><?= htmlspecialchars($row['game_name']) ?></span>
                                    </td>
                                    <td style="font-size: 0.8rem;">
                                        <?= htmlspecialchars($row['match_date']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-soft h-100">
            <div class="card-soft-header px-3 px-md-4 py-3">
                <div class="page-header-title mb-1" style="font-size: 1rem;">Status Data</div>
                <div class="page-header-sub">Ringkasan keterhubungan tabel</div>
            </div>
            <div class="px-3 px-md-4 py-3">
                <ul class="list-unstyled mb-3" style="font-size: 0.85rem;">
                    <li class="d-flex align-items-start gap-2 mb-2">
                        <i class="bi bi-check-circle-fill text-success mt-1" style="font-size: 0.9rem;"></i>
                        <span><strong>Relasi Players → Teams</strong> (FK <code>id_team</code>) sudah siap untuk ditunjukkan sebagai contoh relasi 1–N.</span>
                    </li>
                    <li class="d-flex align-items-start gap-2 mb-2">
                        <i class="bi bi-check-circle-fill text-success mt-1" style="font-size: 0.9rem;"></i>
                        <span><strong>Relasi Matches → Games &amp; Teams</strong> menunjukkan tabel dengan lebih dari satu foreign key.</span>
                    </li>
                    <li class="d-flex align-items-start gap-2 mb-2">
                        <i class="bi bi-check-circle-fill text-success mt-1" style="font-size: 0.9rem;"></i>
                        <span>Form Matches sudah memiliki <strong>data binding</strong> (preview live) sebagai contoh MVVM di sisi client.</span>
                    </li>
                </ul>
                <div class="alert alert-custom mb-0">
                    Gunakan halaman <strong>Matches</strong> untuk mendemokan fitur form + binding.  
                    Input akan langsung memperbarui preview jadwal tanpa reload halaman.
                </div>
            </div>
        </div>
    </div>
</div>
