<?php ob_start(); ?>

<h1>modifier salaire</h1>
<form method="get">
    <p>entre le salaire minimum
    <input type="number" name="min" value="<?= htmlspecialchars($min) ?>"></p>
    <p>pourcentage min
    <input type="number" name="taux_min" step="0.01" min="0" max="100" value="<?= $taux_min ?>"></p>
    <p>pourcentage max
    <input type="number" name="taux_max" step="0.01" min="0" max="100" value="<?= $taux_max ?>"></p>
    <input type="submit" value="calculer">
</form>
<table>
<tr><th>id_intevention</th><th>id</th><th>id_tracteur</th><th>prix_travail</th><th>prix_gasoalle</th><th>Benefice</th><th>Gain</th></tr>
<?php foreach ($etudiants as $e): ?>
<?php $benefice = $e['prix_travail'] - $e['prix_gasoalle']; ?>
<tr>
  <td><?= htmlspecialchars($e['id_intevention']) ?></td>
  <td><?= htmlspecialchars($e['id']) ?></td>
  <td><?= htmlspecialchars($e['id_tracteur']) ?></td>
  <td><?= htmlspecialchars($e['prix_travail']) ?></td>
  <td><?= htmlspecialchars($e['prix_gasoalle']) ?></td>
  <td><?= $benefice ?></td>
  <td>
    <?php if ($min !== ''): ?>
      <?= $benefice * ($min > $benefice ? 6 : 20) / 100 ?>
    <?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>