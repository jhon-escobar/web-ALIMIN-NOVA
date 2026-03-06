<?php
// Inicia la sesión al inicio del script para futuras referencias de usuario
// Opcional, pero buena práctica si el script de registro usa sesiones.
// session_start(); 

// Usar require_once y la ruta directa porque db.php está en la misma carpeta
require_once 'db.php'; 

// Usamos una variable para manejar mensajes de error en la URL
$error = null;

// DEFINICIÓN DE LA RUTA RAÍZ DE TU PROYECTO (CRUCIAL PARA LA REDIRECCIÓN)
$project_root = '/PROYECTO-WEB/html/project1.html';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Capturar y Sanear datos. Usamos 'contrasena' que es el nombre del campo en el HTML.
    $nombre_usuario = filter_input(INPUT_POST, 'nombre_usuario', FILTER_SANITIZE_STRING);
    $correo = filter_input(INPUT_POST, 'correo', FILTER_SANITIZE_EMAIL);
    $contrasena = $_POST['contrasena'] ?? ''; // Usamos el operador null-coalescing para evitar un error si no existe

    // 1. Validaciones iniciales
    if (empty($nombre_usuario) || empty($correo) || empty($contrasena)) {
        $error = "empty_fields";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = "invalid_email";
    }

    if (!$error) {
        // 2. Verificar si el correo ya existe (Usando Sentencias Preparadas)
        $sql_check = "SELECT id FROM usuarios WHERE correo = ?";
        $stmt_check = $conexion->prepare($sql_check);
        
        if (!$stmt_check) {
            // Manejar error de preparación de la base de datos
            $error = "db_error";
        } else {
            $stmt_check->bind_param("s", $correo);
            $stmt_check->execute();
            $stmt_check->store_result();

            if ($stmt_check->num_rows > 0) {
                $error = "email_exists";
            }
            $stmt_check->close();
        }
    }
    
    // Si no hay errores, proceder a la inserción
    if (!$error) {
        // 3. Encriptar la Contraseña (¡Seguridad!)
        $contrasena_encriptada = password_hash($contrasena, PASSWORD_DEFAULT);

        // 4. Insertar nuevo usuario: ¡USAMOS 'contrasenia' O 'contraseña' SEGÚN TU DB!
        // IMPORTANTE: He usado 'contrasenia' como en tu código, si tu tabla usa 'contraseña' (con ñ), CORRIGE ESTA LÍNEA.
        $sql = "INSERT INTO usuarios (nombre_usuario, correo, contrasenia) VALUES (?, ?, ?)";
        $stmt = $conexion->prepare($sql);

        if (!$stmt) {
            // Manejar error de preparación de la base de datos
            $error = "db_error";
        } else {
            $stmt->bind_param("sss", $nombre_usuario, $correo, $contrasena_encriptada);

            if ($stmt->execute()) {
                // REGISTRO EXITOSO: Redirección con parámetro de éxito (para el JS)
                header("Location: " . $project_root . "?status=registration_success"); 
                exit(); 
            } else {
                $error = "db_insert_error";
            }
            $stmt->close();
        }
    }
}

$conexion->close();

// Si hay un error en cualquier punto, redirigir al formulario con el código de error
if ($error) {
    // REDIRECCIÓN DE ERROR: Usamos el código de error en la URL (para el JS)
    header("Location: " . $project_root . "?status=error&code=$error"); 
    exit();
}

// Si se accede a registro.php sin POST, simplemente no hace nada o podrías redirigir a $project_root
?>