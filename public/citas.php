<?php
session_start();
// Verificar que sea paciente
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'paciente') {
    header("Location: index.php");
    exit();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/CitaController.php';
require_once __DIR__ . '/../views/header.php';
require_once __DIR__ . '/../views/navbar.php';
require_once __DIR__ . '/../views/sidebar.php';

$controller = new CitaController($conn);
$proximaCita = $controller->obtenerProximaCita($_SESSION['paciente_id']);

// Cálculos para la cuenta regresiva (visual) si hay cita
$tiempoRestante = "Pendiente";
$esHoy = false;
if ($proximaCita) {
    $fechaCita = new DateTime($proximaCita['fecha_hora']);
    $hoy = new DateTime();
    $esHoy = $fechaCita->format('Y-m-d') === $hoy->format('Y-m-d');
    
    // Formato visual de hora
    $horaVisual = $fechaCita->format('h:i A');
}
?>

<main class="md:ml-64 pt-20 px-4 md:px-8 pb-8">
    
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-brand-dark">Videoconsultas</h2>
        <p class="text-gray-500">Gestiona tus sesiones y conéctate con tu especialista.</p>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">
            <i class="fa-solid fa-check-circle mr-2"></i> Cita agendada exitosamente.
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
            <i class="fa-solid fa-triangle-exclamation mr-2"></i> 
            <?php echo ($_GET['error'] == 'no_psychologist') ? 'Necesitas un psicólogo asignado para agendar.' : 'Error al procesar la solicitud.'; ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <div class="order-1 lg:order-2">
            <?php if ($proximaCita): ?>
                <div class="bg-brand-blue rounded-2xl p-8 text-white shadow-xl shadow-blue-200 relative overflow-hidden text-center">
                    
                    <div class="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none">
                         <i class="fa-solid fa-video text-[15rem] absolute -right-10 -bottom-10"></i>
                    </div>

                    <div class="relative z-10">
                        <span class="inline-block bg-white/20 px-3 py-1 rounded-full text-xs font-bold tracking-wider mb-4">
                            TU PRÓXIMA SESIÓN
                        </span>
                        
                        <h3 class="text-5xl font-bold mb-2"><?php echo $fechaCita->format('H:i'); ?></h3>
                        <p class="text-blue-100 text-lg mb-6">
                            <?php echo $esHoy ? 'Hoy' : $fechaCita->format('l, d F'); ?>
                        </p>

                        <div class="flex items-center justify-center gap-3 mb-8 bg-black/10 p-3 rounded-lg w-fit mx-auto">
                            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-brand-blue font-bold">
                                <i class="fa-solid fa-user-doctor"></i>
                            </div>
                            <div class="text-left">
                                <p class="text-sm font-bold"><?php echo htmlspecialchars($proximaCita['nombre_psicologo']); ?></p>
                                <p class="text-xs text-blue-200">Psicólogo Clínico</p>
                            </div>
                        </div>

                        <a href="<?php echo htmlspecialchars($proximaCita['enlace_zoom']); ?>" target="_blank" 
                           class="inline-flex items-center gap-3 bg-white text-brand-blue font-bold py-4 px-8 rounded-xl shadow-lg hover:scale-105 transition-transform w-full md:w-auto justify-center">
                            <i class="fa-solid fa-video"></i>
                            Unirse a Zoom
                        </a>
                        
                        <div class="mt-4 text-xs text-blue-200">
                            ID Reunión: <?php echo substr(md5($proximaCita['id_cita']), 0, 9); ?>...
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-2xl p-8 text-center flex flex-col items-center justify-center h-full min-h-[300px]">
                    <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center text-gray-400 mb-4">
                        <i class="fa-regular fa-calendar-xmark text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-700">No hay sesiones programadas</h3>
                    <p class="text-gray-500 max-w-xs mx-auto mt-2">
                        Utiliza el calendario para agendar tu próxima consulta con tu especialista.
                    </p>
                </div>
            <?php endif; ?>

            <div class="mt-6 bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-brand-green">
                        <i class="fa-brands fa-whatsapp text-xl"></i>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-brand-dark">¿Dudas rápidas?</p>
                        <p class="text-xs text-gray-500">Contacta directamente a tu psicólogo.</p>
                    </div>
                </div>
                <button class="text-brand-green font-bold text-sm hover:underline">Chat Directo</button>
            </div>
        </div>

        <div class="order-2 lg:order-1 bg-white rounded-xl shadow-card border border-gray-100 p-6 md:p-8">
            <h3 class="font-bold text-xl mb-6 flex items-center gap-2">
                <i class="fa-regular fa-calendar-plus text-brand-blue"></i>
                Agendar Sesión
            </h3>

            <form action="../controllers/CitaController.php?action=reservar" method="POST">
                
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Fecha</label>
                    <input type="date" name="fecha" required min="<?php echo date('Y-m-d'); ?>"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-brand-blue outline-none text-gray-600 font-medium">
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-bold text-gray-70