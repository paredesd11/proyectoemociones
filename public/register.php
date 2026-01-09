<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
require_once __DIR__ . '/../views/header.php';
?>

<div class="flex min-h-screen bg-gray-50 items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-xl shadow-card">
        
        <div class="text-center">
            <div class="inline-flex w-12 h-12 bg-brand-blue rounded-lg items-center justify-center text-white mb-4">
                <i class="fa-solid fa-user-plus text-xl"></i>
            </div>
            <h2 class="mt-2 text-3xl font-bold text-brand-dark">Crear cuenta</h2>
            <p class="mt-2 text-sm text-gray-500">
                Únete a MindCare y empieza tu tratamiento.
            </p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fa-solid fa-circle-exclamation text-red-500"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-red-700">
                            <?php 
                                if ($_GET['error'] == 'email_exists') echo "Este correo ya está registrado.";
                                else if ($_GET['error'] == 'server_error') echo "Error del servidor. Intenta más tarde.";
                                else echo "Error al procesar el registro.";
                            ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <form class="mt-8 space-y-6" action="../controllers/AuthController.php?action=register" method="POST">
            
            <div class="rounded-md shadow-sm space-y-4">
                
                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-700">Nombre Completo</label>
                    <input id="nombre" name="nombre" type="text" required 
                        class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-brand-blue focus:border-brand-blue focus:z-10 sm:text-sm mt-1" 
                        placeholder="Ej. Sebastián Altamirano">
                </div>

                <div>
                    <label for="carrera" class="block text-sm font-medium text-gray-700">Carrera / Ingeniería</label>
                    <select id="carrera" name="carrera" required
                        class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-brand-blue focus:border-brand-blue focus:z-10 sm:text-sm mt-1">
                        <option value="" disabled selected>Selecciona tu carrera...</option>
                        <option value="Software">Ingeniería de Software</option>
                        <option value="Sistemas">Ingeniería de Sistemas</option>
                        <option value="Mecatrónica">Mecatrónica</option>
                        <option value="Biotecnología">Biotecnología</option>
                        <option value="Otra">Otra</option>
                    </select>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Correo Institucional</label>
                    <input id="email" name="email" type="email" required 
                        class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-brand-blue focus:border-brand-blue focus:z-10 sm:text-sm mt-1" 
                        placeholder="usuario@espe.edu.ec">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Contraseña</label>
                    <input id="password" name="password" type="password" required 
                        class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-brand-blue focus:border-brand-blue focus:z-10 sm:text-sm mt-1" 
                        placeholder="••••••••">
                    <p class="text-xs text-gray-500 mt-1">Mínimo 8 caracteres</p>
                </div>
            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-brand-blue hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-blue transition-colors shadow-lg shadow-blue-500/30">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <i class="fa-solid fa-arrow-right text-blue-300 group-hover:text-white transition-colors"></i>
                    </span>
                    Registrarme
                </button>
            </div>
        </form>

        <div class="text-center mt-4">
            <p class="text-sm text-gray-600">
                ¿Ya tienes una cuenta? 
                <a href="index.php" class="font-medium text-brand-blue hover:text-brand-purple transition-colors">
                    Inicia sesión aquí
                </a>
            </p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../views/footer.php'; ?>