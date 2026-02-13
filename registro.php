<?php
include("conexion.php");

if (empty($_POST['nombre']) || empty($_POST['apellidos']) || 
    empty($_POST['email']) || empty($_POST['usuario']) || 
    empty($_POST['password'])) {

    die("Error: Todos los campos son obligatorios.");
}

// Guardamos datos
$nombre = $_POST['nombre'];
$apellidos = $_POST['apellidos'];
$email = $_POST['email'];
$usuario = $_POST['usuario'];
$password = $_POST['password'];


// 2️⃣ Validar email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Error: El correo electrónico no tiene un formato válido.");
}

if (strlen($password) < 6) {
    die("Error: La contraseña debe tener mínimo 6 caracteres.");
}

if (!preg_match('/[A-Za-z]/', $password)) {
    die("Error: La contraseña debe contener al menos una letra.");
}

if (!preg_match('/[0-9]/', $password)) {
    die("Error: La contraseña debe contener al menos un número.");
}

if (!preg_match('/[\W]/', $password)) {
    die("Error: La contraseña debe contener al menos un símbolo.");
}

$sql_check = "SELECT * FROM usuarios WHERE usuario='$usuario'";
$resultado = $conn->query($sql_check);

if ($resultado->num_rows > 0) {
    die("Error: El usuario ya existe.");
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nombre, apellidos, email, usuario, password)
        VALUES ('$nombre', '$apellidos', '$email', '$usuario', '$password_hash')";

if ($conn->query($sql) === TRUE) {
    echo "Usuario registrado correctamente.<br>";
    echo "<a href='login.html'>Ir al login</a>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
