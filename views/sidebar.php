<?php
// Obtener el nombre del script actual para marcar el enlace activo
$current_page = basename($_SERVER['PHP_SELF']);
$rol = $_SESSION['user_role'] ?? 'paciente'; // Por defecto paciente si no hay rol
?>

<aside class="hidden md:flex flex-col w-64 bg-white border-r border-gray-200 h-full fixed left-0 top-0 pt-16 z-10">
    
    <nav class="flex-1 px-4 space-y-2 mt-6">
        
        <a href="../public/dashboard.php" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200
           <?php echo $current_page == 'dashboard.php' ? 'bg-blue-50 text-brand-blue font-medium' : 'text-gray-600 hover:bg-gray-50'; ?>">
            <i class="fa-solid fa-house text-lg"></i>
            <span>Inicio</span>
        </a>

        <?php if ($rol === 'paciente'): ?>
            <a href="../public/actividades.php" 
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200
               <?php echo $current_page == 'actividades.php' ? 'bg-blue-50 text-brand-blue font-medium' : 'text-gray-600 hover:bg-gray-50'; ?>">
                <i class="fa-solid fa-clipboard-list text-lg"></i>
                <span>Mi Tratamiento</span>
            </a>

            <a href="../public/emociones.php" 
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200
               <?php echo $current_page == 'emociones.php' ? 'bg-blue-50 text-brand-blue font-medium' : 'text-gray-600 hover:bg-gray-50'; ?>">
                <i class="fa-solid fa-heart-pulse text-lg"></i>
                <span>Registro Emocional</span>
            </a>

            <a href="../public/citas.php" 
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200
               <?php echo $current_page == 'citas.php' ? 'bg-blue-50 text-brand-blue font-medium' : 'text-gray-600 hover:bg-gray-50'; ?>">
                <i class="fa-solid fa-video text-lg"></i>
                <span>Sesiones Zoom</span>
            </a>
        <?php endif; ?>

        <?php if ($rol === 'psicologo'): ?>
            <a href="../public/pacientes.php" 
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200
               <?php echo $current_page == 'pacientes.php' ? 'bg-blue-50 text-brand-blue font-medium' : 'text-gray-600 hover:bg-gray-50'; ?>">
                <i class="fa-solid fa-users text-lg"></i>
                <span>Mis Pacientes</span>
            </a>

            <a href="../public/evaluaciones.php" 
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200
               <?php echo $current_page == 'evaluaciones.php' ? 'bg-blue-50 text-brand-blue font-medium' : 'text-gray-600 hover:bg-gray-50'; ?>">
                <i class="fa-solid fa-star text-lg"></i>
                <span>Evaluaciones</span>
            </a>
        <?php endif; ?>

    </nav>

    <div class="p-4 border-t border-gray-200">
        <a href="../controllers/AuthController.php?action=logout" 
           class="flex items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-50 rounded-lg transition-colors duration-200">
            <i class="fa-solid fa-arrow-right-from-bracket text-lg"></i>
            <span>Cerrar Sesión</span>
        </a>
    </div>
</aside>