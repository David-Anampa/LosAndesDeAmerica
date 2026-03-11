<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - WMS ZOFRATACNA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen font-['Public_Sans']">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-blue-600">Crear Cuenta</h1>
            <p class="text-gray-600">WMS ZOFRATACNA</p>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="index.php?url=register" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700">Nombre Completo</label>
                <input type="text" name="nombre_completo" required class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700">Usuario</label>
                <input type="text" name="username" required class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700">Email</label>
                <input type="email" name="email" required class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700">Contraseña</label>
                <input type="password" name="password" required class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white p-3 rounded-lg font-bold hover:bg-blue-700 transition">Registrarse</button>
        </form>
        
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">¿Ya tienes cuenta? <a href="index.php?url=login" class="text-blue-600 font-bold hover:underline">Inicia sesión</a></p>
        </div>
    </div>
</body>
</html>
