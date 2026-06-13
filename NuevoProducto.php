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
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $tipo    = $_POST['Tipo'] ?? null;
        $talla    = $_POST['talla'] ?? null;
        $precio  = $_POST['precio'] ?? null;
        $marca = $_POST['marca'] ?? null;
        if ($tipo) {
            $sql = "INSERT INTO Productos (Id_artículo_FK, Talla, Precio, Marca)
                    VALUES (:Tipo, :talla, :precio, :marca)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':Tipo'    => $tipo,
                ':talla'    => $talla,
                ':precio'  => $precio,
                ':marca' => $marca
            ]);
            echo "Producto exitosamente añadido.<br>";
        } else {
            echo " El campo 'Tipo' es obligatorio.<br>";
        }
    }
} catch (PDOException $e) {
    echo " Error de conexión o inserción: " . $e->getMessage() . "<br>";
}
?>
    <body>
        <header>
            <div class="container">
                <h1>RopaX</h1>
            </div>
        </header>
        <div class="menu">
            <h3><a href="Pagina de Tienda.php">Vista General</a></h3>
            <h3><a href="TiendaCamisas.php">Camisas</a></h3> 
            <h3><a href="TiendaPantalones.php">Pantalones</a></h3>
            <h3><a href="TiendaGorras.php">Gorras</a></h3>
            <h3><a href="TiendaPlayeras.php">Playeras</a></h3>
            <h3><a href="TiendaCalcetas.php">Calcetas</a></h3>
            <h3>Nuevo Producto</h3>            
        </div>
        <h2>Añade un producto</h2>
        <div class="Lista">
        <form method="post">
    	    <label for="">Tipo</label>
    	    <input type="text" name="Tipo" id="Tipo"> <br>
    	    <label for="talla">Talla</label>
    	    <input type="text" name="talla" id="talla"> <br>
    	    <label for="precio">Precio</label>
    	    <input type="money" name="precio" id="precio"> <br>
    	    <label for="marca">Marca</label>
    	    <input type="text" name="marca" id="marca"> <br>
    	    <input type="submit" value="Añadir">
        </form>
        </div>
    <table class="Lista">
    <tr>
                <th>Camisas</th>
                <th>Playeras</th>
                <th>Pantalones</th>
                <th>Calcetas</th>
                <th>Gorras</th>
            </tr>
            <tr>
                <td>1</td>
                <td>2</td>
                <td>3</td>
                <td>4</td>
                <td>5</td>
            </tr>
    </table>
    </body>
    <footer class="Pie"> 
    </footer>
</html>