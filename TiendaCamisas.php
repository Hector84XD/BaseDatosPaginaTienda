<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content=" IE=edge">
        <title>RopaX</title>
        <link rel="stylesheet" href="EstilosTienda.css">
    </head>
    <?php
$server = 'localhost';
$database = 'TiendadeRopa';
try {
    $conn = new PDO("sqlsrv:server=$server;Database=$database", null, null);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo " Error de conexión o inserción: " . $e->getMessage() . "<br>";
}
        $stmt = $conn ->query('SELECT Id_producto, Id_artículo_FK, Talla, Precio, Marca FROM Productos WHERE Id_artículo_FK =1');
        $rows = $stmt -> fetchAll (PDO ::FETCH_ASSOC);
?>
    <body>
        <header>
            <div class="container">
                <h1>RopaX</h1>
            </div>
        </header>
        <div class="menu">
            <h3><a href="Pagina de Tienda.php">Vista General</a></h3>
            <h3>Camisas</h3> 
            <h3><a href="TiendaPantalones.php">Pantalones</a></h3>
            <h3><a href="TiendaGorras.php">Gorras</a></h3>
            <h3><a href="TiendaPlayeras.php">Playeras</a></h3>
            <h3><a href="TiendaCalcetas.php">Calcetas</a></h3>
            <h3><a href="NuevoProducto.php">Nuevo Producto</a></h3>
        </div>
        <table class="Lista">
            <tr>
                <th>Id</th>
                <th>Talla</th>
                <th>Precio</th>
                <th>Marca</th>
            </tr>
             <?php foreach($rows as $r): ?>
            <tr>
                <td><?=htmlspecialchars($r['Id_producto'])?></td>
                <td><?=htmlspecialchars($r['Talla'])?></td>
                <td>$<?=htmlspecialchars($r['Precio'])?></td>
                <td><?=htmlspecialchars($r['Marca'])?></td>
            </tr>
            <?php endforeach; ?> 
        </table>
    </body>
    <footer class="Pie">
    </footer>
</html>