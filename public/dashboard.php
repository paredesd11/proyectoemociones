<?php
session_start();
// Seguridad: Si no hay usuario, fuera.
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../views/header.php';
require_once __DIR__ . '/../views/navbar.php';
require_once __DIR__ . '/../views/sidebar.php';

// DATOS DINÁMICOS
$id_paciente = $_SESSION['paciente_id'] ?? 0;
$nombre_usuario = explode(' ', $_SESSION['user_name'])[0]; // Solo el primer nombre

// 1. Obtener Psicólogo Asignado
$psicologo_nombre = "Sin asignar";
$queryPsico = "SELECT psi.nombre_completo 
               FROM Pacientes p
               JOIN Psicologos psi ON p.id_psicologo_asignado = psi.id_psicologo
               WHERE p.id_paciente = :id";
$stmt = $conn->prepare($queryPsico);
$stmt->bindParam(':id', $id_paciente);
$stmt->execute();
if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $psicologo_nombre = $row['nombre_completo'];
}

// 2. Obtener UNA actividad pendiente para "PARA HOY"
$actividad_hoy = null;
$queryAct = "SELECT TOP 1 a.titulo, a.tipo, a.duracion_estimada_min, asig.id_asignacion 
             FROM Asignaciones asig
             JOIN Actividades a ON asig.id_actividad = a.id_actividad
             WHERE asig.id_paciente = :id AND asig.estado = 'pendiente'
             ORDER BY asig.fecha_asignacion DESC";
$stmt = $conn->prepare($queryAct);
$stmt->bindParam(':id', $id_paciente);
$stmt->execute();
$actividad_hoy = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<main class="md:ml-64 pt-20 px-4 md:px-8 pb-8">
    
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-bold text-brand-dark flex items-center gap-2">
                Hola, <?php echo htmlspecialchars($nombre_usuario); ?> 
                <span class="text-2xl">👋</span>
            </h2>
            <p class="text-gray-500 mt-1">
                Vamos a tener un gran día. Tu psicólogo es el <span class="font-semibold text-brand-blue"><?php echo htmlspecialchars($psicologo_nombre); ?></span>.
            </p>
        </div>
        <div class="hidden md:block">
            <span class="bg-blue-50 text-brand-blue px-4 py-2 rounded-full text-sm font-medium">
                📅 <?php echo date("d/m/Y"); ?>
            </span>
        </div>
    </div>

    <div class="bg-gradient-to-r from-brand-purple to-indigo-500 rounded-2xl p-6 md:p-8 text-white shadow-lg mb-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-10 rounded-full translate-x-1/3 -translate-y-1/3"></div>
        
        <div class="relative z-10">
            <h3 class="text-2xl font-bold mb-2">¿Cómo te sientes ahora?</h3>
            <p class="text-blue-100 mb-6">Registrar tus emociones ayuda a tu terapeuta a entender tu progreso.</p>
            
            <form action="emociones.php" method="POST" class="flex flex-wrap items-center gap-4 md:gap-8">
                <div class="flex gap-4">
                    <?php 
                    $emociones = [
                        ['val' => 'Feliz', 'emoji' => '😄'],
                        ['val' => 'Bien', 'emoji' => '🙂'],
                        ['val' => 'Neutro', 'emoji' => '😐'],
                        ['val' => 'Ansioso', 'emoji' => '😟'],
                        ['val' => 'Mal', 'emoji' => '😣']
                    ];
                    foreach($emociones as $emocion): ?>
                        <label class="cursor-pointer group text-center transition-transform hover:scale-110">
                            <input type="radio" name="emocion" value="<?php echo $emocion['val']; ?>" class="peer sr-only" required>
                            <div class="w-12 h-12 md:w-14 md:h-14 bg-white/20 rounded-full flex items-center justify-center text-2xl md:text-3xl peer-checked:bg-white peer-checked:ring-4 peer-checked:ring-brand-blue transition-all shadow-sm backdrop-blur-sm">
                                <?php echo $emocion['emoji']; ?>
                            </div>
                            <span class="text-xs mt-1 block opacity-0 group-hover:opacity-100 peer-checked:opacity-100 transition-opacity">
                                <?php echo $emocion['val']; ?>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <button type="submit" name="registrar_rapido" class="ml-auto bg-white text-brand-purple hover:bg-gray-100 font-bold py-3 px-6 rounded-xl shadow-md transition-colors flex items-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i>
                    Registrar
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <div class="bg-white rounded-xl p-6 shadow-card border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between mb-4">
                <span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                    Para Hoy
                </span>
                <i class="fa-solid fa-star text-yellow-400"></i>
            </div>
            
            <?php if ($actividad_hoy): ?>
                <h4 class="text-xl font-bold text-brand-dark mb-2">
                    <?php echo htmlspecialchars($actividad_hoy['titulo']); ?>
                </h4>
                <p class="text-gray-500 text-sm mb-6">
                    Asignado por <?php echo htmlspecialchars($psicologo_nombre); ?> • 
                    ⏱ <?php echo $actividad_hoy['duracion_estimada_min']; ?> min
                </p>
                <a href="actividades.php?id=<?php echo $actividad_hoy['id_asignacion']; ?>" 
                   class="w-full block text-center bg-brand-dark text-white font-medium py-3 rounded-lg hover:bg-gray-800 transition-colors">
                    <i class="fa-solid fa-play mr-2"></i> Comenzar
                </a>
            <?php else: ?>
                <div class="text-center py-6">
                    <div class="text-gray-300 text-5xl mb-3"><i class="fa-solid fa-mug-hot"></i></div>
                    <p class="text-gray-500 font-medium">¡Todo al día!</p>
                    <p class="text-gray-400 text-sm">No tienes actividades pendientes.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-card border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <h4 class="font-bold text-gray-700">Tu Semana</h4>
                <span class="text-green-500 text-sm font-bold flex items-center gap-1">
                    <i class="fa-solid fa-arrow-trend-up"></i> Mejorando
                </span>
            </div>
            
            <div class="flex items-end justify-between h-32 px-2">
                <div class="flex flex-col items-center gap-2 group">
                    <div class="w-2 h-16 bg-blue-100 rounded-t-sm group-hover:bg-brand-blue transition-colors relative"></div>
                    <span class="text-xs text-gray-400">L</span>
                </div>
                <div class="flex flex-col items-center gap-2 group">
                    <div class="w-2 h-20 bg-blue-100 rounded-t-sm group-hover:bg-brand-blue transition-colors"></div>
                    <span class="text-xs text-gray-400">M</span>
                </div>
                <div class="flex flex-col items-center gap-2 group">
                    <div class="w-2 h-12 bg-blue-100 rounded-t-sm group-hover:bg-brand-blue transition-colors"></div>
                    <span class="text-xs text-gray-400">M</span>
                </div>
                <div class="flex flex-col items-center gap-2 group">
                    <div class="w-2 h-24 bg-brand-blue rounded-t-sm shadow-lg shadow-blue-200"></div>
                    <span class="text-xs font-bold text-brand-dark">J</span>
                </div>
                <div class="flex flex-col items-center gap-2 group">
                    <div class="w-2 h-14 bg-gray-100 rounded-t-sm"></div>
                    <span class="text-xs text-gray-400">V</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-card border border-gray-100">
             <div class="flex items-center justify-between mb-4">
                <h4 class="font-bold text-gray-700">Próxima Sesión</h4>
                <div class="bg-blue-50 p-2 rounded-lg text-brand-blue">
                    <i class="fa-solid fa-video"></i>
                </div>
            </div>
            <div class="text-center py-4">
                <p class="text-3xl font-bold text-brand-dark">MAÑANA</p>
                <p class="text-brand-blue text-lg font-medium">10:00 AM</p>
                <p class="text-sm text-gray-500 mt-2">con Dr. Patricio J.</p>
            </div>
            <button class="w-full mt-2 border border-brand-blue text-brand-blue font-medium py-2 rounded-lg hover:bg-blue-50 transition-colors">
                Ver Detalles
            </button>
        </div>

    </div>
</main>

<?php require_once __DIR__ . '/../views/footer.php'; ?>