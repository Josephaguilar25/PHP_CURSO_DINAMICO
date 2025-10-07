<?php
// datos de conexion a la base de datos
$servername = "localhost";
$username = "root";  // usuario por defecto de MySQL en XAMPP
$password = "";      // sin contraseña por defecto
$dbname = "contactos_db";

// crear conexion
$conn = new mysqli($servername, $username, $password, $dbname);

// verificar la conexion
if ($conn->connect_error) {
    die("Conexion fallida: " . $conn->connect_error);
}

// Comprobar si el formulario ha sido enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Validacion
    if (empty($name) || empty($email) || empty($message)) {
        echo "Todos los campos son obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Por favor ingrese un correo electronico valido.";
    } else {
        // Preparar la consulta SQL para insertar datos
        $sql = "INSERT INTO contactos (name, email, message) VALUES ('$name', '$email', '$message')";

        if ($conn->query($sql) === TRUE) {
            echo "Gracias por tu mensaje, $name. Te responderemos a $email pronto.";
        } else {
            echo "Error al guardar los datos: " . $conn->error;
        }
    }
}

// Cerrar la conexion
$conn->close();
?>
