<?php
namespace App\Controllers;

use App\Models\EtudiantModel;
use Flight;

class EtudiantController
{
    public function index(): void
    {
        $model = new EtudiantModel(Flight::db());
        Flight::render('liste', ['etudiants' => $model->afficheALL()]);
    }
     
    public function benefice(): void
    {
        $model = new EtudiantModel(Flight::db());
        Flight::render('montant', ['benefices' => $model->beneficeParJour()]);
    }

    public function Affichepanne(): void
    {
        $model = new EtudiantModel(Flight::db());
        Flight::render('panne', ['etat' => $model->afficheP()]);
    }

    // Flight transmet les paramètres d'URL sous forme de chaîne
    public function show(string $id): void
    {
        $model = new EtudiantModel(Flight::db());
        $etudiant = $model->find((int) $id);
        if ($etudiant === null) {
            Flight::notFound();
            return;
        }
        Flight::render('fiche', ['e' => $etudiant]);
    }

    public function enregistrer(): void
{
    $nom    = trim(Flight::request()->data->nom ?? '');
    $prenom = trim(Flight::request()->data->prenom ?? '');
    $email  = trim(Flight::request()->data->email ?? '');
     $promo  = trim(Flight::request()->data->promo ?? '');

    if ($nom === '' && $prenom ===' ' && $email === '' && $promo ===' ') {
        Flight::redirect('/formulaire');
        return;
    }

    $model = new EtudiantModel(Flight::db());
    $model->insert($nom, $prenom, $email,$promo);

    Flight::redirect('/');
}
}
