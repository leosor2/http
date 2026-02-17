<?php
include("conexion.php");

$errores = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $apellidos = trim($_POST["apellidos"]);
    $email = trim($_POST["email"]);
    $usuario = trim($_POST["usuario"]);
    $password = trim($_POST["password"]);

    // VALIDACIONES

    if (empty($nombre) || empty($apellidos) || empty($email) || empty($usuario) || empty($password)) {
        $errores[] = "Todos los campos son obligatorios.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El email no tiene un formato válido.";
    }

    if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)(?=.*[\W]).{6,}$/', $password)) {
        $errores[] = "El password debe tener mínimo 6 caracteres, una letra, un número y un símbolo.";
    }

    // Verificar usuario duplicado
    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $errores[] = "El usuario ya existe.";
    }

    if (empty($errores)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (nombre, apellidos, email, usuario, password)
                VALUES ('$nombre', '$apellidos', '$email', '$usuario', '$password_hash')";

        if ($conn->query($sql) === TRUE) {
            echo "Usuario registrado correctamente. <a href='login.php'>Ir al Login</a>";
            exit();
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>
</head>
<body>
<h2>Registro de Usuario</h2>

<?php
if (!empty($errores)) {
    foreach ($errores as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
}
?>

<form method="POST">
    Nombre: <input type="text" name="nombre"><br><br>
    Apellidos: <input type="text" name="apellidos"><br><br>
    Email: <input type="text" name="email"><br><br>
    Usuario: <input type="text" name="usuario"><br><br>
    Password: <input type="password" name="password"><br><br>
    <input type="submit" value="Registrarse">
</form>

<a href="login.php">Ir al Login</a>
</body>
</html>
