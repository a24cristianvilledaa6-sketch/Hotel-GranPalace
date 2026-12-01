<?php
session_start();
include 'conexion.php';

// Si el usuario ya inició sesión, redirigir directo al admin
if (isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true) {
    header("Location: admin.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $usuario = $conexion->real_escape_string($_POST['usuario']);
    $contrasena = $_POST['contrasena'];

    // Consultar el usuario administrador en la base de datos
    $sql = "SELECT * FROM administrador WHERE usuario = '$usuario'";
    $resultado = $conexion->query($sql);

    if ($resultado && $resultado->num_rows == 1) {
        $admin = $resultado->fetch_assoc();
        
        // Validación de contraseña (soporta texto plano o password_verify de PHP)
        if ($contrasena === $admin['contrasena'] || password_verify($contrasena, $admin['contrasena'])) {
            $_SESSION['admin_logged'] = true;
            // Nombre visible del administrador; el usuario de acceso permanece en la base de datos.
            $_SESSION['admin_usuario'] = 'JUAN MIGUEL';
            require_once 'historial.php';
            inicializarHistorial($conexion);
            registrarEvento($conexion, 'Inicio de sesión', 'El administrador inició sesión en el panel.', null, null, $_SESSION['admin_usuario']);
            header("Location: admin.php");
            exit();
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "El usuario ingresado no existe.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Admin - Grand Palace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8 border border-slate-700">
        <div class="text-center mb-8">
            <div class="inline-block p-4 bg-amber-100 rounded-full mb-3">
                <i class="fas fa-lock text-amber-600 text-3xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-slate-900">Acceso Privado</h1>
            <p class="text-slate-500 text-sm mt-1">Inicia sesión como Administrador</p>
        </div>

        <?php if ($error != "") { ?>
            <div class="bg-rose-100 border border-rose-400 text-rose-700 px-4 py-3 rounded-lg text-sm mb-6 flex items-center gap-2">
                <i class="fas fa-exclamation-circle text-lg"></i>
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <form action="login.php" method="POST" class="space-y-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Usuario</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <i class="fas fa-user"></i>
                    </span>
                    <input type="text" name="usuario" required placeholder="Ej. admin" class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Contraseña</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <i class="fas fa-key"></i>
                    </span>
                    <input type="password" name="contrasena" required placeholder="••••••••" class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none">
                </div>
            </div>

            <button type="submit" name="login" class="w-full bg-slate-900 hover:bg-amber-500 hover:text-slate-900 text-white font-bold py-3 rounded-lg shadow-md transition duration-300">
                Iniciar Sesión
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="index.php" class="text-xs text-slate-500 hover:text-amber-600 transition">
                <i class="fas fa-arrow-left mr-1"></i> Volver a la página principal
            </a>
        </div>
    </div>

</body>
</html>
