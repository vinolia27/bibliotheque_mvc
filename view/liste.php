<h2>Liste des utilisateurs</h2>
<table border="1">
    <tr><th>ID</th><th>Nom</th><th>Email</th></tr>
    <?php foreach ($utilisateurs as $u): ?>
        <tr>
            <td><?= htmlspecialchars($u['id']) ?></td>
            <td><?= htmlspecialchars($u['nom']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
