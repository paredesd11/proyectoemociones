<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
require_once __DIR__ . '/../views/header.php';
?>

<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-xl shadow-card">
        
        <div class="text-center">
            <div class="inline-flex w-12 h-12 bg-brand-blue rounded-lg items-center justify-center text-white mb-4">
                <i class="fa-solid fa-leaf text-2xl"></i>
            </div>
            <h2 class="mt-2 text-3xl font-bold text-brand-dark">Iniciar Sesión</h2>
            <p class="mt-2 text-sm text-gray-600">
                Accede a tu espacio de bienestar mental.
            </p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?php 
                    if ($_GET['error'] == 'invalid_credentials') echo "Credenciales incorrectas.";
                    else echo "Error al iniciar sesión.";
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['success']) && $_GET['success'] == 'registered'): ?>
            <div class="bg-green-50 border border-green-200 text-green-600 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                <i class="fa-solid fa-check-circle"></i>
                <span>¡Registro exitoso! Ingresa tus datos.</span>
            </div>
        <?php endif; ?>

        <form class="mt-8 space-y-6" action="../controllers/AuthController.php?action=login" method="POST">
            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Correo Institucional</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-regular fa-envelope text-gray-400"></i>
                        </div>
                        <input id="email" name="email" type="email" autocomplete="email" required 
                            class="focus:ring-brand-blue focus:border-brand-blue block w-full pl-10 sm:text-sm border-gray-300 rounded-lg py-3" 
                            placeholder="estudiante@espe.edu.ec">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Contraseña</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-solid fa-lock text-gray-400"></i>
                        </div>
                        <input id="password" name="password" type="password" autocomplete="current-password" required 
                            class="focus:ring-brand-blue focus:border-brand-blue block w-full pl-10 sm:text-sm border-gray-300 rounded-lg py-3" 
                            placeholder="••••••••">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember_me" name="remember_me" type="checkbox" class="h-4 w-4 text-brand-blue focus:ring-brand-blue border-gray-300 rounded">
                    <label for="remember_me" class="ml-2 block text-sm text-gray-900">Recordarme</label>
                </div>

                <div class="text-sm">
                    <a href="#" class="font-medium text-brand-blue hover:text-blue-500">
                        ¿Olvidaste tu contraseña?
                    </a>
                </div>
            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-brand-blue hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-blue shadow-lg shadow-blue-500/30 transition-all">
                    Ingresar
                </button>
            </div>
        </form>

        <div class="text-center">
            <p class="text-sm text-gray-600">
                ¿Aún no tienes cuenta? 
                <a href="register.php" class="font-medium text-brand-purple hover:text-purple-500">
                    Regístrate aquí
                </a>
            </p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../views/footer.php'; ?>