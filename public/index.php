<?php
session_start();
// Si el usuario ya está logueado, lo mandamos directo al dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Incluimos el encabezado (carga Tailwind y fuentes)
require_once __DIR__ . '/../views/header.php';
?>

<div class="flex min-h-screen bg-white">
    
    <div class="hidden md:flex md:w-1/2 bg-blue-50 flex-col justify-center px-12 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-64 h-64 bg-brand-blue opacity-5 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-brand-purple opacity-5 rounded-full translate-x-1/3 translate-y-1/3"></div>

        <div class="relative z-10">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 bg-brand-blue rounded-lg flex items-center justify-center text-white">
                    <i class="fa-solid fa-leaf text-xl"></i>
                </div>
                <span class="text-2xl font-bold text-brand-dark">MindCare</span>
            </div>

            <h1 class="text-5xl font-bold text-brand-dark mb-6 leading-tight">
                Tu bienestar <br>
                mental es <br>
                <span class="text-brand-blue">prioridad.</span>
            </h1>
            
            <p class="text-lg text-gray-600 mb-8 max-w-md">
                Conecta con profesionales, gestiona tu ansiedad y mejora tu rendimiento académico.
            </p>

            <div class="flex items-center gap-2 text-sm text-gray-500">
                <i class="fa-solid fa-check-circle text-brand-green"></i>
                <span>Tratamiento Activo y Seguro</span>
            </div>
        </div>
    </div>

    <div class="w-full md:w-1/2 flex flex-col justify-center px-8 md:px-16 lg:px-24 py-12">
        
        <div class="md:hidden mb-8 text-center">
            <div class="inline-flex w-12 h-12 bg-brand-blue rounded-xl items-center justify-center text-white mb-4">
                <i class="fa-solid fa-leaf text-2xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-brand-dark">Bienvenido de nuevo</h2>
        </div>

        <div class="max-w-md w-full mx-auto">
            [cite_start]<h2 class="text-3xl font-bold text-brand-dark mb-2 hidden md:block">Iniciar Sesión [cite: 172]</h2>
            <p class="text-gray-500 mb-8 hidden md:block">Ingresa tus credenciales para acceder a tu espacio.</p>

            <?php if (isset($_GET['error'])): ?>
                <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-red-600 text-sm flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <?php 
                        if ($_GET['error'] == 'invalid_credentials') echo "Correo o contraseña incorrectos.";
                        else echo "Ocurrió un error. Intenta nuevamente.";
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['success']) && $_GET['success'] == 'registered'): ?>
                <div class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>¡Cuenta creada! Por favor inicia sesión.</span>
                </div>
            <?php endif; ?>

            <form action="../controllers/AuthController.php?action=login" method="POST" class="space-y-6">
                
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2 uppercase text-xs tracking-wider">Correo Institucional</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-regular fa-envelope"></i>
                        </div>
                        <input type="email" name="email" id="email" required 
                            class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-brand-blue focus:border-brand-blue transition-colors text-sm"
                            placeholder="estudiante@espe.edu.ec">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2 uppercase text-xs tracking-wider">Contraseña</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <input type="password" name="password" id="password" required 
                            class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-brand-blue focus:border-brand-blue transition-colors text-sm"
                            placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" class="w-full bg-brand-blue hover:bg-blue-600 text-white font-bold py-3 px-4 rounded-lg transition-colors shadow-lg shadow-blue-500/30">
                    Ingresar a mi Espacio
                </button>

                <div class="flex items-center justify-between text-sm mt-4">
                    <a href="#" class="text-brand-purple hover:underline">¿Olvidaste tu contraseña?</a>
                </div>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                <p class="text-gray-500 text-sm">¿Eres nuevo aquí?</p>
                <a href="register.php" class="inline-block mt-2 text-brand-blue font-semibold hover:underline">
                    Crear Cuenta de Estudiante
                </a>
            </div>

            <div class="mt-8 text-center">
                <p class="text-xs text-red-500 font-bold">
                    ¿Necesitas ayuda urgente? Llama al 911
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../views/footer.php'; ?>