<form method="POST" action="index.php?ejercicio=2">
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="email" name="correo" placeholder="Correo" required>
    <input type="text" name="asunto" placeholder="Asunto" required>
    <textarea name="mensaje" placeholder="Mensaje" required></textarea>
    <button type="submit">Enviar Mensaje</button>
</form>
<table border="1" style="width:100%; margin-top:20px;">
    <tr><th>Nombre</th><th>Correo</th><th>Asunto</th><th>Mensaje</th></tr>
    <?php foreach ($mensajes as $m): ?>
        <tr><td><?=$m['nombre']?></td><td><?=$m['correo']?></td><td><?=$m['asunto']?></td><td><?=$m['mensaje']?></td></tr>
    <?php endforeach; ?>
</table>