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
        'INSERT INTO etudiant (nom, prenom, email, promo) VALUES (?, ?, ?, ?)'
    );
    $st->execute([$nom, $prenom, $email,$promo]);
    return (int) $this->db->lastInsertId();
}

public function afficheALL() : array
{
    return $this->db->query('SELECT * FROM  intervention ORDER BY id_intevention')->fetchAll();
}

public function afficheP() : array
{
    return $this->db->query('SELECT * FROM  etat_tracteur as et join etat e on et.id_etat=e.id_etat ORDER BY id_tracteur')->fetchAll();
}
}
