<?php
namespace App\Controllers;

use App\Models\EtudiantModel;
use Flight;

class EtudiantController
{
    public function index2(): void
{
    $model = new EtudiantModel(Flight::db());
    $date = Flight::request()->query->date ?? '';
    Flight::render('liste', [
        'etudiants' => $model->afficheALL($date),
        'date' => $date,
    ]);
}

public function salaire(): void
{
    $model = new EtudiantModel(Flight::db());
    $q = Flight::request()->query;

    Flight::render('salaire', [
        'etudiants' => $model->afficheALL(),
        'min' => $q->min ?? '',
        'taux_min' => is_numeric($q->taux_min) ? (float) $q->taux_min : 6,
        'taux_max' => is_numeric($q->taux_max) ? (float) $q->taux_max : 20,
    ]);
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

public function ajouterIntervention(): void
{
    $d = Flight::request()->data;

    (new EtudiantModel(Flight::db()))->insertIntervention(
        (int) $d->id,
        (int) $d->id_tracteur,
        $d->date_debut,
        $d->date_fin ?: null,
        $d->heure_debut,
        $d->heure_fin ?: null,
        (float) $d->prix_travail,
        (float) $d->prix_gasoalle,
        (int) $d->id_parcelle
    );

    Flight::redirect('/');
}
}
