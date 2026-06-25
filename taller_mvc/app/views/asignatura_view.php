<form method="GET" action="index.php">
    <input type="hidden" name="ejercicio" value="3">
    <input type="text" name="buscar" placeholder="Buscar por nombre...">
    <button type="submit">Buscar</button>
</form>
<table border="1" style="width:100%; margin-top:20px;">
    <tr><th>Asignatura</th><th>Nivel</th><th>Docente</th><th>Horas</th></tr>
    <?php foreach ($asignaturas as $a): ?>
        <tr><td><?=$a['nombre_asignatura']?></td><td><?=$a['nivel']?></td><td><?=$a['docente']?></td><td><?=$a['horas']?></td></tr>
    <?php endforeach; ?>
</table>