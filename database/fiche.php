<?php
// Crée la base SQLite et quelques données : php database/base.php
$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Création des tables
$pdo->exec('DROP TABLE IF EXISTS chauffeur');
$pdo->exec('CREATE TABLE chauffeur (
    id INTEGER PRIMARY KEY,
    nom TEXT NOT NULL
)');

$pdo->exec('DROP TABLE IF EXISTS tracteur');
$pdo->exec('CREATE TABLE tracteur (
    id_tracteur INTEGER PRIMARY KEY
)');

$pdo->exec('DROP TABLE IF EXISTS etat');
$pdo->exec('CREATE TABLE etat (
    id_etat INTEGER PRIMARY KEY,
    etat TEXT NOT NULL
)');

$pdo->exec('DROP TABLE IF EXISTS etat_tracteur');
$pdo->exec('CREATE TABLE etat_tracteur (
    date_debut TEXT NOT NULL,
    date_fin TEXT,
    id_tracteur INTEGER NOT NULL,
    id_etat INTEGER NOT NULL
)');

$pdo->exec('DROP TABLE IF EXISTS parcelle');
$pdo->exec('CREATE TABLE parcelle (
    id_parcelle INTEGER PRIMARY KEY,
    nom_parcelle TEXT NOT NULL,
    ha_parcele NUMERIC NOT NULL
)');

$pdo->exec('DROP TABLE IF EXISTS intervention');
$pdo->exec('CREATE TABLE intervention (
    id_intevention INTEGER PRIMARY KEY AUTOINCREMENT,
    id INTEGER NOT NULL,
    id_tracteur INTEGER NOT NULL,
    date_debut TEXT NOT NULL,
    date_fin TEXT,
    heure_debut TEXT NOT NULL,
    heure_fin TEXT,
    prix_travail NUMERIC NOT NULL,
    prix_gasoalle NUMERIC NOT NULL,
    id_parcelle INTEGER NOT NULL
)');

// Insertion des données

// chauffeur
$st = $pdo->prepare('INSERT INTO chauffeur (id, nom) VALUES (?,?)');
foreach ([
    [1, 'Rakoto'],
    [2, 'Rabe'],
    [3, 'Randria'],
] as $row) { $st->execute($row); }

// tracteur
$st = $pdo->prepare('INSERT INTO tracteur (id_tracteur) VALUES (?)');
foreach ([
    [1],
    [2],
    [3],
] as $row) { $st->execute($row); }

// etat
$st = $pdo->prepare('INSERT INTO etat (id_etat, etat) VALUES (?,?)');
foreach ([
    [1, 'disponible'],
    [2, 'panne'],
    [3, 'service'],
] as $row) { $st->execute($row); }

// etat_tracteur
$st = $pdo->prepare('INSERT INTO etat_tracteur (date_debut, date_fin, id_tracteur, id_etat) VALUES (?,?,?,?)');
foreach ([
    ['2026-12-01', '2026-12-10', 1, 1],
    ['2026-12-11', null, 2, 2],
    ['2026-12-15', null, 3, 3],
] as $row) { $st->execute($row); }

// parcelle
$st = $pdo->prepare('INSERT INTO parcelle (id_parcelle, nom_parcelle, ha_parcele) VALUES (?,?,?)');
foreach ([
    [1, 'Parcelle Nord', 2.5],
    [2, 'Parcelle Sud', 4],
    [3, 'Parcelle Est', 1.75],
] as $row) { $st->execute($row); }

// intervention
$st = $pdo->prepare('INSERT INTO intervention (id, id_tracteur, date_debut, date_fin, heure_debut, heure_fin, prix_travail, prix_gasoalle, id_parcelle) VALUES (?,?,?,?,?,?,?,?,?)');
foreach ([
    [2, 2, '2026-12-14', '2026-12-14', '08:00:00', '16:30:00', 250000,  80000, 1],
    [1, 1, '2026-12-14', '2026-12-14', '07:00:00', '12:00:00', 180000,  60000, 2],
    [3, 3, '2026-12-14', '2026-12-14', '07:30:00', '15:00:00', 220000,  75000, 3],
    [1, 1, '2026-12-15', '2026-12-15', '08:00:00', '17:00:00', 300000, 110000, 1],
    [2, 2, '2026-12-15', '2026-12-15', '06:30:00', '11:30:00', 150000,  45000, 4],
    [3, 3, '2026-12-15', '2026-12-15', '13:00:00', '17:30:00', 140000,  50000, 2],
    [2, 1, '2026-12-16', '2026-12-16', '07:00:00', '14:00:00', 210000,  70000, 3],
    [1, 2, '2026-12-16', '2026-12-16', '08:30:00', '16:00:00', 230000,  90000, 4],
    [3, 3, '2026-12-16', '2026-12-16', '07:00:00', '10:00:00',  90000,  35000, 1],
    [2, 3, '2026-12-16', '2026-12-16', '14:00:00', '15:00:00',  40000,  55000, 2], // perte
] as $row) { $st->execute($row); }

echo "Base créée : database/app.sqlite\n";