<?php
session_start();
include("conexion.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = trim($_POST["usuario"]);
    $password = trim($_POST["password"]);

    if (empty($usuario) || empty($password)) {
        $error = "Todos los campos son obligatorios.";
    } else {

        $sql = "SELECT * FROM usuarios WHERE usuario='$usuario'";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();

            if (password_verify($password, $row["password"])) {
                $_SESSION["usuario"] = $usuario;
                header("Location: index.php");
                exit();
            } else {
                $error = "Password incorrecto.";
            }

        } else {
            $error = "Usuario incorrecto.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
<h2>Login</h2>

<?php
if (!empty($error)) {
    echo "<p style='color:red;'>$error</p>";
}
?>

<form method="POST">
    Usuario: <input type="text" name="usuario"><br><br>
    Password: <input type="password" name="password"><br><br>
    <input type="submit" value="Entrar">
</form>

<a href="registro.php">Registrarse</a>
</body>
</html>
