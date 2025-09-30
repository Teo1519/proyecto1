<?php
session_start();
include("conexion.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario     = $_POST['usuario'] ?? null;
    $contraseña  = $_POST['contrasena'] ?? null;

    if ($usuario && $contraseña) {
        // Buscar usuario por documento
        $stmt = $conn->prepare("SELECT * FROM usuario WHERE documento = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();


            // Verificar contraseña
            if (password_verify($contraseña, $user['Contrasena'])) {

                // Guardar datos en sesión
                $_SESSION['usuario'] = $user['Documento'];
                $_SESSION['rol']     = $user['ID_Rol'];
                $_SESSION['nombre']  = $user['Nombre'];

                // Obtener y guardar el nombre del rol en sesión
                $rolStmt = $conn->prepare("SELECT Nombre_Rol FROM rol WHERE ID_Rol = ?");
                $rolStmt->bind_param("i", $user['ID_Rol']);
                $rolStmt->execute();
                $rolRes = $rolStmt->get_result();
                $rolRow = $rolRes->fetch_assoc();
                $_SESSION['rol_nombre'] = $rolRow['Nombre_Rol'] ?? 'Desconocido';

                // Redirigir según rol
                $rol_nombre = strtolower($_SESSION['rol_nombre']);
                switch ($rol_nombre) {
                    case 'administrador':
                        header("Location: bienvenido.php");
                        exit;
                    case 'profesor':
                        header("Location: ../panel_docente/index.php");
                        exit;
                    default:
                        echo "⚠️ Rol no válido o no encontrado.";
                        exit;
                }

            } else {
                echo "⚠️ Contraseña incorrecta.";
                exit;
            }
        } else {
            echo "⚠️ Usuario no encontrado.";
            exit;
        }
    } else {
        echo "⚠️ Debes ingresar usuario y contraseña.";
        exit;
    }
}
?>
