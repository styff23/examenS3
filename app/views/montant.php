<?php ob_start(); ?>
<h1>Liste des étudiants</h1>
<table>

<h2>Bénéfice par jour</h2>
<table>
<tr><th>Jour</th><th>Interventions</th><th>Total travail</th><th>Total gasoil</th><th>Benefice</th></tr>
<?php foreach ($benefices as $j): ?>
<tr>
  <td><?= htmlspecialchars($j['jour']) ?></td>
  <td><?= htmlspecialchars($j['nb_interventions']) ?></td>
  <td><?= htmlspecialchars($j['total_travail']) ?></td>
  <td><?= htmlspecialchars($j['total_gasoil']) ?></td>
  <td><?= htmlspecialchars($j['benefice']) ?></td>
</tr>
<?php endforeach; ?>
</table>
<a href="/formulaire"><button type="button">Ajouter</button></a>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
