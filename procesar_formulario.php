<?php
// Conectar a la base de datos
$servername = "localhost";
$username = "root"; // Usuario por defecto de XAMPP
$password = "";     // Contraseña vacía por defecto
$dbname = "formulario_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Validar datos del formulario
if (!empty($_POST['nombre']) && !empty($_POST['email']) && !empty($_POST['edad'])) {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $email = $conn->real_escape_string($_POST['email']);
    $edad = (int) $_POST['edad'];

    // Insertar datos
    $sql = "INSERT INTO usuarios (nombre, email, edad) VALUES ('$nombre', '$email', $edad)";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Registro exitoso. <a href='mostrar_datos.php'>Ver usuarios</a>";
    } else {
        echo "❌ Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    echo "❌ Todos los campos son obligatorios.";
}

$conn->close();
?>
