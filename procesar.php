<?php
// Requerimiento: Utilice PHP para recibir los datos del formulario y mostrarlos en pantalla en formato de tabla.

// Comentario de organización: Este archivo procesa los datos del formulario de registro.

// Verificar si se ha enviado el formulario usando el método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- 1. Recepción y Sanitización de Datos ---
    
    // Recibir y sanear los datos para evitar inyección de código
    $nombre = htmlspecialchars($_POST['nombre'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $password = $_POST['password'] ?? ''; // La contraseña no se sanea con htmlspecialchars, solo se muestra.

    // --- 2. Validación (Recomendable para el lado del servidor) ---
    
    if (empty($nombre) || empty($email) || empty($password)) {
        // En un caso real, redirigirías al formulario con un mensaje de error.
        die("Error: Todos los campos son obligatorios. Por favor, regrese e intente de nuevo.");
    }
    
    // Requerimiento: Muestre los datos enviados y cumpla con los requerimientos técnicos.
    // Usaremos HTML y CSS para presentar los datos en formato de tabla.
    
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos de Usuario Registrado</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <div class="container">
        <h1>✅ Registro Exitoso</h1>
        <p>Los datos del usuario han sido recibidos</p>
        
        <table class="user-table">
            <thead>
                <tr>
                    <th>Campo</th>
                    <th>Datos</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Nombre</td>
                    <td><?php echo $nombre; ?></td>
                </tr>
                <tr>
                    <td>Correo Electrónico</td>
                    <td><?php echo $email; ?></td>
                </tr>
                <tr>
                    <td>Contraseña</td>
                    <td><?php echo $password; ?></td> 
                </tr>
            </tbody>
        </table>
        
        <p style="text-align: center;"><a href="index.html">Volver al formulario</a></p>
    </div>
</body>
</html>

<?php
    
} else {
    // Si alguien intenta acceder directamente a procesar.php
    header("Location: index.html");
    exit;
}

?>