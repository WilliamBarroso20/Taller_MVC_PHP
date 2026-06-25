<form method="POST" action="index.php?ejercicio=1">
    <h3>Registrar Producto</h3>
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="text" name="categoria" placeholder="Categoría" required>
    <input type="number" step="0.01" name="precio" placeholder="Precio" required>
    <input type="number" name="stock" placeholder="Stock" required>
    <button type="submit">Guardar</button>
</form>

<table border="1" style="width:100%; margin-top:20px;">
    <tr><th>ID</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Stock</th></tr>
    <?php foreach ($productos as $p): ?>
        <tr>
            <td><?php echo $p['id']; ?></td>
            <td><?php echo $p['nombre']; ?></td>
            <td><?php echo $p['categoria']; ?></td>
            <td><?php echo $p['precio']; ?></td>
            <td><?php echo $p['stock']; ?></td>
        </tr>
    <?php endforeach; ?>
</table>