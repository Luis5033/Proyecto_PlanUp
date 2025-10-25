<?php
include("conexion.php");

if (isset($_POST['register'])) {
    if (
        strlen($_POST['name']) >= 1 &&
        strlen($_POST['email']) >= 1 &&
        strlen($_POST['direction']) >= 1 &&
        strlen($_POST['phone']) >= 1 &&
        strlen($_POST['password']) >= 1
    ) {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $direction = trim($_POST['direction']);
        $phone = trim($_POST['phone']);
        $password = trim($_POST['password']);
        $fecha = date("Y-m-d");

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $consulta = "INSERT INTO datos(nombre, email, direccion, telefono, contraseña, fecha)
                     VALUES ('$name', '$email', '$direction', '$phone', '$passwordHash', '$fecha')";

        $resultado = mysqli_query($conn, $consulta);

        if ($resultado) {
            header("Location: singin.php?registro=exitoso");
            exit();
        } else {
            header("Location: singin.php?error=fallo");
            exit();
        }
    } else {
        header("Location: singin.php?error=incompleto");
        exit();
    }
}
?>
