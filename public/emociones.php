<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'paciente') {
    header("Location: index.php");
    exit();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/EmocionController.php'; // Incluimos para usar métodos de lectura
require_once __DIR__ . '/../views/header.php';
require_once __DIR__ . '/../views/navbar.php';
require_once __DIR__ . '/../views/sidebar.php';

// Instanciar controlador para obtener datos sin redireccionar
$controller = new EmocionController($conn);
$historial = $controller->obtenerHistorialPaciente($_SESSION['paciente_id']);

// Mapeo de Emojis para visualización
$emojiMap = [
    'Feliz' => ['icon' => '😄', 'color' => 'bg-green-100 text-green-600'],
    'Bien' => ['icon' => '🙂', 'color' => 'bg-blue-100 text-blue-600'],
    'Neutro' => ['icon' => '😐', 'color' => 'bg-gray-100 text-gray-600'],
    'Ansioso' => ['icon' => '😟', 'color' => 'bg-orange-100 text-orange-600'],
    'Mal' => ['icon' => '😣', 'color' => 'bg-red-100 text-red-600']
];
?>

<main class="md:ml-64 pt-20 px-4 md:px-8 pb-8">
    
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-brand-dark">Registro Emocional</h2>
            <p class="text-gray-500">Un historial de cómo te has sentido últimamente.</p>
        </div>

        <div class="bg-white rounded-xl shadow-card border border-gray-100 p-6 mb-8">
            <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                <i class="fa-solid fa-pen-fancy text-brand-purple"></i>
                Nuevo Registro
            </h3>
            
            <form action="../controllers/EmocionController.php?action=registrar" method="POST">
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">¿Cómo te sientes en este momento?</label>
                    <div class="flex flex-wrap gap-4">
                        <?php foreach($emojiMap as $key => $data): ?>
                            <label class="cursor-pointer group">
                                <input type="radio" name="emocion" value="<?php echo $key; ?>" class="peer sr-only" required>
                                <div class="px-4 py-2 rounded-full border border-gray-200 peer-checked:bg-brand-purple peer-checked:text-white peer-checked:border-transparent hover:bg-gray-50 transition-all flex items-center gap-2">
                                    <span class="text-xl"><?php echo $data['icon']; ?></span>
                                    <span class="text-sm font-medium"><?php echo $key; ?></span>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="nota" class="block text-sm font-medium text-gray-700 mb-2">Nota (Opcional)</label>
                    <textarea name="nota" id="nota" rows="2" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-purple focus:border-brand-purple text-sm"
                        placeholder="¿Pasó algo específico? Escríbelo aquí..."></textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-brand-purple hover:bg-purple-600 text-white font-medium py-2 px-6 rounded-lg transition-colors shadow-md">
                        Guardar Registro
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-card border border-gray-100 p-6">
            <h3 class="font-bold text-lg mb-6 flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-gray-400"></i>
                Historial Reciente
            </h3>

            <?php if (count($historial) > 0): ?>
                <div class="space-y-6">
                    <?php foreach ($historial as $registro): 
                        $emocionData = $emojiMap[$registro['emocion']] ?? $emojiMap['Neutro'];
                        $fecha = new DateTime($registro['fecha_registro']);
                    ?>
                        <div class="flex gap-4">
                            <div class="flex flex-col items-center">
                                <span class="text-xs font-bold text-gray-400"><?php echo $fecha->format('H:i'); ?></span>
                                <div class="h-full w-px bg-gray-200 my-2"></div>
                            </div>

                            <div class="flex-1 pb-4">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="text-sm text-gray-500 font-medium">
                                                <?php echo $fecha->format('d/m/Y'); ?>
                                            </span>
                                            <span class="px-2 py-0.5 rounded-full text-xs font-bold <?php echo $emocionData['color']; ?>">
                                                <?php echo $registro['emocion']; ?>
                                            </span>
                                        </div>
                                        <p class="text-gray-800 text-lg">
                                            Sentí <strong><?php echo $registro['emocion']; ?></strong> <?php echo $emocionData['icon']; ?>
                                        </p>
                                        <?php if (!empty($registro['nota_opcional'])): ?>
                                            <p class="text-gray-500 text-sm mt-2 italic bg-gray-50 p-2 rounded border-l-2 border-gray-300">
                                                "<?php echo htmlspecialchars($registro['nota_opcional']); ?>"
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-12 text-gray-400">
                    <i class="fa-regular fa-folder-open text-4xl mb-3"></i>
                    <p>No hay registros emocionales aún.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../views/footer.php'; ?>