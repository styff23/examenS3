<?php
namespace App\Models;

use PDO;

/** Accès à la table etudiant : tout le SQL est ici. */
class EtudiantModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM etudiant ORDER BY nom')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM etudiant WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function insert(string $nom, string $prenom, string $email,string $promo): int
{
    $st = $this->db->prepare(
        'INSERT INTO intervention (nom, prenom, email, promo) VALUES (?, ?, ?, ?)'
    );
    $st->execute([$nom, $prenom, $email,$promo]);
    return (int) $this->db->lastInsertId();
}

public function afficheSal() : array
{
    return $this->db->query('SELECT * FROM intervention ORDER BY id_intevention')->fetchAll();
}



public function afficheALL(string $date = ''): array
{
    if ($date === '') {
        return $this->db->query('SELECT * FROM intervention ORDER BY id_intevention')->fetchAll();
    }
    $st = $this->db->prepare(
        'SELECT * FROM intervention WHERE date_debut = ? ORDER BY id_intevention'
    );
    $st->execute([$date]);
    return $st->fetchAll();
}

public function afficheP() : array
{
    return $this->db->query('SELECT * FROM  etat_tracteur as et join etat e on et.id_etat=e.id_etat ORDER BY id_tracteur')->fetchAll();
}
public function beneficeParJour(): array
{
    $sql = 'SELECT date_debut AS jour,
                   COUNT(*) AS nb_interventions,
                   SUM(prix_travail) AS total_travail,
                   SUM(prix_gasoalle) AS total_gasoil,
                   SUM(prix_travail - prix_gasoalle) AS benefice
            FROM intervention
            GROUP BY date_debut
            ORDER BY date_debut';

    return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

public function insertIntervention(
    int $id, int $id_tracteur, string $date_debut, ?string $date_fin,
    string $heure_debut, ?string $heure_fin,
    float $prix_travail, float $prix_gasoalle, int $id_parcelle
): int
{
    $st = $this->db->prepare(
        'INSERT INTO intervention (id, id_tracteur, date_debut, date_fin, heure_debut,
         heure_fin, prix_travail, prix_gasoalle, id_parcelle)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $st->execute([$id, $id_tracteur, $date_debut, $date_fin, $heure_debut,
                  $heure_fin, $prix_travail, $prix_gasoalle, $id_parcelle]);
    return (int) $this->db->lastInsertId();
}
}
