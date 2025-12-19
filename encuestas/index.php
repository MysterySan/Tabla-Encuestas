<h2>Gestión de Encuestas</h2>
<a href="index.php?accion=crear">Nueva encuesta</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Título</th>
    <th>Fecha</th>
    <th>Activa</th>
    <th>Acciones</th>
</tr>

<?php foreach ($encuestas as $e): ?>
<tr>
    <td><?= $e['encuesta_id'] ?></td>
    <td><?= $e['titulo'] ?></td>
    <td><?= $e['fecha'] ?></td>
    <td><?= $e['activa'] ? 'Sí' : 'No' ?></td>
    <td>
        <a href="index.php?accion=editar&id=<?= $e['encuesta_id'] ?>">Editar</a>
        <a href="index.php?accion=eliminar&id=<?= $e['encuesta_id'] ?>">Eliminar</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
