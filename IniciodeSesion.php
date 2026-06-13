<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-with, initial-scale=1.0">
        <title>Inicio de sesión</title>
        <link rel="stylesheet" href="EstilosTienda.css">
    </head>
    <?php
session_start();
$server = 'localhost';// Define el nombre del servidor donde está SQL Server
$database = 'TiendadeRopa'; //Define el nombre de la base de datos a utilizar
$conn = new PDO("sqlsrv:server=$server;Database=$database", null, null); // Configura PDO para que muestre errores en forma de excepciones
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);// Mensaje si la conexión fue exitosa
try {
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $query = $conn->prepare("SELECT * FROM Usuarios WHERE Nombre=:username");
    $query->bindParam("username", $username, PDO::PARAM_STR);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_ASSOC);
    if (!$result) {
        echo '<p class="error">Nombre o contraseña es incorrecto</p>';
    } else {
            if(!isset($_SESSION['user_id'])){
            header('Location: Pagina de Tienda.php');
            exit;
        } else {
            echo '<p class="error">Nombre o contraseña es incorrecto</p>';
        }
    }
}
                } catch (PDOException $e) {
                echo " Error de conexión o inserción: " . $e->getMessage() . "<br>";}?>
    <body>
    <style>
 * {
    padding: 0;
    margin: 0;
    box-sizing: border-box;
}
body {
    margin: 50px auto;
    text-align: center;
    width: 800px;
}
h1 {
    font-family: 'Passion One';
    font-size: 2rem;
    text-transform: uppercase;
}
label {
    width: 150px;
    display: inline-block;
    text-align: left;
    font-size: 1.5rem;
    font-family: 'Lato';
}
input {
    border: 2px solid #ccc;
    font-size: 1.5rem;
    font-weight: 100;
    font-family: 'Lato';
    padding: 10px;
}
form {
    margin: 25px auto;
    padding: 20px;
    border: 5px solid #ccc;
    width: 500px;
    background: #b9f9d6;
}
div.form-element {
    margin: 20px 0;
}
button {
    padding: 10px;
    font-size: 1.5rem;
    font-family: 'Lato';
    font-weight: 100;
    background-color: #25f1b4;
    color: white;
    border: none;
}
p.success,p.error {
    color: white;
    font-family: lato;
    background: #25f13d;
    display: inline-block;
    padding: 2px 10px;
}
p.error {
    background: #25f13d;
}
        </style>
        <div class="login-container">
            <h2>Inicio de Sesión</h2>
            <form method="post" action="" name="signin-form">
                <div class="form-element">
                    <label>Nombre</label>
                    <input type="text" name="username" pattern="[a-zA-Z0-9]+" required />
                </div>
                <div class="form-element">
                    <label>Contraseña</label>
                    <input type="password" name="password" required />
                </div>
                <button type="submit" name="login" value="login">Iniciar</button>
            </form>
        </div>
    </body>
</html>
