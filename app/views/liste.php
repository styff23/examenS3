<?php ob_start(); ?>
<h1>Liste des étudiants</h1>
<table>
<tr><th>id_comande</th><th>id_livreur</th><th>Prénom</th><th>Promo</th><th></th></tr>
<?php foreach ($etudiants as $e): ?>
<tr>
  <td><?= $e['id'] ?></td>
  <td><?= htmlspecialchars($e['nom']) ?></td>

  <td><a href="/etudiant/<?= $e['id_commande'] ?>">Voir la fiche</a></td>
</tr>
<?php endforeach; ?>
</table>
<a href="/formulaire"><button type="button">Ajouter</button></a>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
