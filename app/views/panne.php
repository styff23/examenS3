<?php ob_start(); ?>
<h1>Liste des états des tracteurs</h1>
<table>

<tr><th>date_debut</th><th>date_fin</th><th>id_tracteur</th><th>id_etat</th><th>etat</th></tr>
<?php foreach ($etat as $e): ?>
<tr>
  <td><?= htmlspecialchars($e['date_debut']) ?></td>
  <td><?= htmlspecialchars($e['date_fin'] ?? 'en cours') ?></td>
  <td><?= htmlspecialchars($e['id_tracteur']) ?></td>
  <td><?= htmlspecialchars($e['id_etat']) ?></td>
  <td><?= htmlspecialchars($e['etat']) ?></td>
</tr>
<?php endforeach; ?>
</table>
<a href="/"><button type="button">retour</button></a>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>