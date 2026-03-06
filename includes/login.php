<?php
// 1. Iniciar la sesión al principio del script
session_start();

// 2. Incluir la conexión a la DB
require_once 'db.php'; 

// DEFINICIÓN DE LA RUTA RAÍZ DE TU PROYECTO (CRUCIAL PARA LA REDIRECCIÓN)
// El login fallido o el éxito del mensaje temporal redirigen a la página principal (project1.html)
$project_login_page = '/PROYECTO-WEB/html/project1.html'; 
$project_dashboard = '/PROYECTO-WEB/dashboard.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $correo = filter_input(INPUT_POST, 'correo', FILTER_SANITIZE_EMAIL);
    // Nota: El campo en tu HTML es 'password', y la columna en DB es 'contrasenia'
    $contrasena = $_POST['password'] ?? ''; 

    // Manejar campos vacíos con redirección
    if (empty($correo) || empty($contrasena)) {
        // CORREGIDO: Usar ruta absoluta y status=error
        header("Location: " . $project_login_page . "?status=error&code=empty_fields"); 
        exit(); 
    }

    // 3. Sentencias Preparadas (Prevención de Inyección SQL)
    // IMPORTANTE: Asegúrate que la columna se llama 'contrasenia' en tu DB.
    $sql = "SELECT id, nombre_usuario, contrasenia FROM usuarios WHERE correo = ?";
    $stmt = $conexion->prepare($sql); 

    if (!$stmt) {
        error_log("Error preparando la consulta: " . $conexion->error); 
        // CORREGIDO: Usar ruta absoluta y status=error
        header("Location: " . $project_login_page . "?status=error&code=db_error");
        exit(); 
    }

    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $stmt->store_result();

    $isAuthenticated = false;

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $nombre_usuario, $hashed_password);
        $stmt->fetch();

        // 4. Verificación de Contraseña Segura
        if (password_verify($contrasena, $hashed_password)) {
            
            // Inicio de Sesión Exitoso
            $_SESSION['usuario_id'] = $id;
            $_SESSION['usuario_nombre'] = $nombre_usuario;
            $isAuthenticated = true;
        } 
    }
    
    $stmt->close();

    if ($isAuthenticated) {
        // INICIO DE SESIÓN EXITOSO: Redirige a la página principal con parámetro de éxito.
        // El JavaScript leerá esto, mostrará el mensaje y luego redirigirá al dashboard.
        header("Location: " . $project_login_page . "?status=login_success"); 
        exit(); 
    } else {
        // Mensaje de error genérico (seguridad)
        // CORREGIDO: Usar ruta absoluta y status=error
        header("Location: " . $project_login_page . "?status=error&code=invalid_credentials");
        exit(); 
    }
}

// Cerrar la conexión
if (isset($conexion)) {
    $conexion->close();
}
?>