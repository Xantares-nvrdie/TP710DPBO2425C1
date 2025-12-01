<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config/database.php';

$page = $_GET['page'] ?? 'dashboard';

switch ($page) {
    case 'games':
        require 'views/games/index.php';
        break;
    case 'teams':
        require 'views/teams/index.php';
        break;
    case 'players':
        require 'views/players/index.php';
        break;
    case 'matches':
        require 'views/matches/index.php';
        break;
    default:
        include 'views/layout/header.php';
        include 'views/dashboard.php';
        include 'views/layout/footer.php';
        break;
}
