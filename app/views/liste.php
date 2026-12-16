<?php ob_start(); ?>
<h1>Liste des étudiants</h1>
<table>

<tr><th>id_intevention</th><th>id</th><th>id_tracteur</th><th>date_debut</th><th>date_fin</th><th>heure_debut</th>
<th>heure_fin</th><th>prix_travail</th><th>prix_gasolle</th><th>id_parcelle</th><th>Benefice</th><th>Montant_t</th></tr>
<?php foreach ($etudiants as $e): ?>
<tr>
  <td><?= $e['id_intevention'] ?></td>
  <td><?= htmlspecialchars($e['id']) ?></td>
  <td><?= htmlspecialchars($e['id_tracteur']) ?></td>
  <td><?= htmlspecialchars($e['date_debut']) ?></td>
  <td><?= htmlspecialchars($e['date_fin']) ?></td>
  <td><?= htmlspecialchars($e['heure_debut']) ?></td>
  <td><?= htmlspecialchars($e['heure_fin']) ?></td>
  <td><?= htmlspecialchars($e['prix_travail']) ?></td>
  <td><?= htmlspecialchars($e['prix_gasoalle']) ?></td>
  <td><?= htmlspecialchars($e['id_parcelle']) ?></td>
  <td><?= htmlspecialchars($e['prix_travail'] - $e['prix_gasoalle']) ?></td>
  <td><a href="/montant">Voir la Total de bénéfice par jour</a></td>

</tr>
<?php endforeach; ?>
</table>
<a href="/formulaire"><button type="button">Ajouter</button></a>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
