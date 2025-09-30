

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login</title>
  <script src="script.js"></script>
<link rel="stylesheet" href="diseño.css">
</head>
<body>
<div class="login-container">
    <form method="POST" action="inicio.php" class="login-form">
        <!-- Logo superior -->
        <img src="logo.png" alt="Logo"  class="logo">

        <!-- Inputs -->
        <label>
            <input type="text" name="usuario" placeholder="Documento" required>
        </label>
        <label>
            <input type="password" name="contrasena" placeholder="Contraseña" required>
        </label>

        <!-- Botón azul con mismo ancho que inputs -->
        <button type="submit" name="login" class="btn">Ingresar</button>

        <!-- Enlace para ingresar como invitado -->
        <div class="forgot-password">
            <a href="invitado.php">Ingresar como invitado</a>
        </div>

        <!-- Mensaje de error -->
        <?php if(isset($error)) echo "<p class='login-error'>$error</p>"; ?>
    </form>
</div>
</body>
</html>
