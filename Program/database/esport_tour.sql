CREATE DATABASE IF NOT EXISTS esport_tournament;
USE esport_tournament;

CREATE TABLE games (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    genre VARCHAR(50) NOT NULL
);

CREATE TABLE teams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    faculty VARCHAR(100) NOT NULL
);

CREATE TABLE players (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    id_team INT NOT NULL,
    FOREIGN KEY (id_team) REFERENCES teams(id) ON DELETE CASCADE
);

CREATE TABLE matches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_game INT NOT NULL,
    id_team1 INT NOT NULL,
    id_team2 INT NOT NULL,
    match_date DATETIME NOT NULL,
    venue VARCHAR(100) NOT NULL,
    FOREIGN KEY (id_game) REFERENCES games(id) ON DELETE CASCADE,
    FOREIGN KEY (id_team1) REFERENCES teams(id) ON DELETE CASCADE,
    FOREIGN KEY (id_team2) REFERENCES teams(id) ON DELETE CASCADE
);



INSERT INTO games (name, genre) VALUES
('Mobile Legends', 'MOBA'),
('Valorant', 'FPS'),
('PUBG Mobile', 'Battle Royale'),
('Dota 2', 'MOBA'),
('CS:GO', 'FPS');


INSERT INTO teams (name, faculty) VALUES
('Cyber Wolves', 'Teknik Informatika'),
('Night Raid', 'Sistem Informasi'),
('Iron Titans', 'Teknik Elektro'),
('Phantom Strike', 'Manajemen'),
('Aquila Nova', 'Desain Komunikasi Visual');


INSERT INTO players (name, id_team) VALUES
('Raka', 1),
('Bagas', 1),
('Dimas', 1),
('Reza', 2),
('Rico', 2),
('Naufal', 3),
('Yuda', 3),
('Arkan', 4),
('Farel', 4),
('Felix', 5),
('Bima', 5);


INSERT INTO matches (id_game, id_team1, id_team2, match_date, venue) VALUES
(1, 1, 2, '2025-01-05 19:30:00', 'Aula Kampus Utama'),
(2, 3, 4, '2025-01-06 20:00:00', 'Auditorium Fakultas Teknik'),
(3, 2, 5, '2025-01-07 18:00:00', 'Lapangan Indoor Kampus'),
(1, 4, 5, '2025-01-08 19:00:00', 'Aula Kampus Utama'),
(4, 1, 3, '2025-01-09 17:30:00', 'Hall Student Center');
