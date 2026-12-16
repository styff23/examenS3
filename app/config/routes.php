<?php
use App\Controllers\AuthController;
use App\Controllers\EtudiantController;
use App\Middlewares\AuthMiddleware;

// Publiques
Flight::route('GET /login',   [AuthController::class, 'showLogin']);
Flight::route('POST /login',  [AuthController::class, 'login']);
Flight::route('GET /logout',  [AuthController::class, 'logout']);

Flight::route('GET /formulaire', [AuthController::class, 'formulaire']);
Flight::route('POST /formulaire', [EtudiantController::class, 'ajouterIntervention']);
Flight::route('GET /salaire', [EtudiantController::class, 'salaire']);
Flight::route('GET /panne', [EtudiantController::class, 'Affichepanne']);

// Protégées (connexion requise)
Flight::group('', function () {
    Flight::route('GET /',                      [EtudiantController::class, 'index2']);
    Flight::route('GET /montant',                      [EtudiantController::class, 'benefice']);
    Flight::route('GET /etudiant/@id:[0-9]+',   [EtudiantController::class, 'show']);
}, [new AuthMiddleware()]);
