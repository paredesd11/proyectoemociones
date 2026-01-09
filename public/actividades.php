<?php
session_start();
// Verificar rol de paciente
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'paciente') {
    header("Location: index.php");
    exit();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/ActividadController.php';
require_once __DIR__ . '/../views/header.php';
require_once __DIR__ . '/../views/navbar.php';
require_once __DIR__ . '/../views/sidebar.php';

// Obtener datos
$controller = new ActividadController($conn);
$asignaciones = $controller->listarPorPaciente($_SESSION['paciente_id']);

// Separar en pendientes y completadas
$pendientes = array_filter($asignaciones, fn($a) => $a['estado'] === 'pendiente');
$completadas = array_filter($asignaciones, fn($a) => $a['estado'] === 'completado');
?>

<main class="md:ml-64 pt-20 px-4 md:px-8 pb-8">
    
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-brand-dark mb-2">Mi Tratamiento</h2>
        <p class="text-gray-500 mb-6">Actividades asignadas por tu psicólogo para esta semana.</p>

        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8">
                <button onclick="switchTab('pendientes')" id="tab-pendientes" class="border-brand-blue text-brand-blue whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                    Pendientes (<?php echo count($pendientes); ?>)
                </button>
                <button onclick="switchTab('completadas')" id="tab-completadas" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                    Completadas
                </button>
            </nav>
        </div>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">
            <strong class="font-bold">¡Excelente!</strong>
            <span class="block sm:inline">Actividad registrada correctamente. Sigue así.</span>
        </div>
    <?php endif; ?>

    <div id="view-pendientes" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-in">
        <?php if (count($pendientes) > 0): ?>
            <?php foreach($pendientes as $item): ?>
                <div class="bg-white rounded-xl p-6 shadow-card border border-gray-100 flex flex-col h-full hover:shadow-lg transition-shadow">
                    <div class="mb-4 flex justify-between items-start">
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center text-xl
                            <?php 
                                echo match($item['tipo']) {
                                    'Escritura' => 'bg-orange-100 text-orange-600',
                                    'Ejercicio' => 'bg-blue-100 text-brand-blue',
                                    'Hábito' => 'bg-purple-100 text-brand-purple',
                                    default => 'bg-gray-100 text-gray-600'
                                };
                            ?>">
                            <i class="fa-solid 
                                <?php 
                                    echo match($item['tipo']) {
                                        'Escritura' => 'fa-pen-nib',
                                        'Ejercicio' => 'fa-person-running',
                                        'Hábito' => 'fa-clock',
                                        default => 'fa-star'
                                    };
                                ?>"></i>
                        </div>
                        <span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded font-medium">
                            ⏱ <?php echo $item['duracion_estimada_min']; ?> min
                        </span>
                    </div>

                    <h3 class="text-xl font-bold text-brand-dark mb-2"><?php echo htmlspecialchars($item['titulo']); ?></h3>
                    <p class="text-gray-500 text-sm mb-4 flex-grow line-clamp-3">
                        <?php echo htmlspecialchars($item['descripcion']); ?>
                    </p>

                    <div class="mt-auto pt-4 border-t border-gray-100">
                        <button onclick="openModal(<?php echo $item['id_asignacion']; ?>, '<?php echo htmlspecialchars($item['titulo']); ?>')" 
                           class="w-full bg-brand-blue hover:bg-blue-600 text-white font-medium py-2 rounded-lg transition-colors text-center">
                            Completar Actividad
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full text-center py-12 bg-white rounded-xl border border-dashed border-gray-300">
                <div class="text-brand-green text-5xl mb-4"><i class="fa-solid fa-check-circle"></i></div>
                <h3 class="text-lg font-medium text-gray-900">¡Todo al día!</h3>
                <p class="text-gray-500">No tienes actividades pendientes por ahora.</p>
            </div>
        <?php endif; ?>
    </div>

    <div id="view-completadas" class="hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach($completadas as $item): ?>
            <div class="bg-gray-50 rounded-xl p-6 border border-gray-200 opacity-75 grayscale hover:grayscale-0 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-gray-700 strike-through"><?php echo htmlspecialchars($item['titulo']); ?></h3>
                    <i class="fa-solid fa-circle-check text-brand-green text-xl"></i>
                </div>
                <p class="text-sm text-gray-500 mb-2">Completado el: <?php echo date('d/m/Y', strtotime($item['fecha_asignacion'])); // Idealmente fecha de completado si existiera columna update ?></p>
                <div class="bg-white p-3 rounded border border-gray-200 text-sm text-gray-600 italic">
                    "<?php echo htmlspecialchars($item['comentario_paciente'] ?? 'Sin comentarios'); ?>"
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</main>

<div id="completionModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6 transform transition-all scale-100">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-brand-dark">Completar Actividad</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        
        <p class="text-gray-600 mb-4">
            Estás completando: <span id="modalActivityTitle" class="font-bold text-brand-blue"></span>
        </p>

        <form action="../controllers/ActividadController.php?action=completar" method="POST">
            <input type="hidden" name="id_asignacion" id="modalIdAsignacion">
            
            <label class="block text-sm font-medium text-gray-700 mb-2">
                ¿Cómo te sentiste al realizarla? (Comentario para tu psicólogo)
            </label>
            <textarea name="comentario" rows="3" required
                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-brand-blue focus:border-brand-blue mb-6 resize-none"
                placeholder="Ej. Me sentí más relajado después de respirar..."></textarea>
            
            <div class="flex gap-3">
                <button type="button" onclick="closeModal()" class="flex-1 bg-gray-100 text-gray-700 font-medium py-2 rounded-lg hover:bg-gray-200 transition-colors">
                    Cancelar
                </button>
                <button type="submit" class="flex-1 bg-brand-blue text-white font-medium py-2 rounded-lg hover:bg-blue-600 transition-colors shadow-lg">
                    Confirmar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function switchTab(tab) {
        // Ocultar/Mostrar contenedores
        document.getElementById('view-pendientes').classList.add('hidden');
        document.getElementById('view-completadas').classList.add('hidden');
        document.getElementById('view-' + tab).classList.remove('hidden');

        // Estilos de botones
        const btnPend = document.getElementById('tab-pendientes');
        const btnComp = document.getElementById('tab-completadas');
        
        const activeClass = ['border-brand-blue', 'text-brand-blue'];
        const inactiveClass = ['border-transparent', 'text-gray-500'];

        if (tab === 'pendientes') {
            btnPend.classList.add(...activeClass);
            btnPend.classList.remove(...inactiveClass);
            btnComp.classList.add(...inactiveClass);
            btnComp.classList.remove(...activeClass);
        } else {
            btnComp.classList.add(...activeClass);
            btnComp.classList.remove(...inactiveClass);
            btnPend.classList.add(...inactiveClass);
            btnPend.classList.remove(...activeClass);
        }
    }

    function openModal(id, title) {
        document.getElementById('modalIdAsignacion').value = id;
        document.getElementById('modalActivityTitle').innerText = title;
        document.getElementById('completionModal').classList.remove('hidden');
        document.getElementById('completionModal').classList.add('flex');
    }

    function closeModal() {
        document.getElementById('completionModal').classList.add('hidden');
        document.getElementById('completionModal').classList.remove('flex');
    }
</script>

<?php require_once __DIR__ . '/../views/footer.php'; ?>