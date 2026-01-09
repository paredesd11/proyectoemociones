document.addEventListener('DOMContentLoaded', () => {
    
    /* ==========================================
       1. CONTROL DEL MENÚ MÓVIL (SIDEBAR)
       ========================================== */
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const sidebar = document.querySelector('aside');

    if (mobileBtn && sidebar) {
        mobileBtn.addEventListener('click', (e) => {
            e.stopPropagation(); // Evitar que el clic se propague al documento
            
            // La clase 'hidden' está por defecto en el HTML del sidebar para móviles.
            // Al hacer toggle, la quitamos para mostrar el menú.
            sidebar.classList.toggle('hidden');
            
            // Ajustes visuales para móvil:
            // Aseguramos que se superponga correctamente con fondo blanco
            sidebar.classList.toggle('bg-white');
            sidebar.classList.toggle('h-screen');
        });

        // Cerrar el menú si se hace clic fuera de él (Mejora de UX)
        document.addEventListener('click', (e) => {
            // Solo aplicar en móvil (ancho menor a 768px)
            if (window.innerWidth < 768) {
                if (!sidebar.contains(e.target) && !mobileBtn.contains(e.target)) {
                    if (!sidebar.classList.contains('hidden')) {
                        sidebar.classList.add('hidden');
                    }
                }
            }
        });
    }

    /* ==========================================
       2. CONFIRMACIÓN DE ACCIONES CRÍTICAS
       ========================================== */
    // Busca cualquier enlace/botón con la clase 'delete-confirm'
    const deleteLinks = document.querySelectorAll('.delete-confirm');
    
    deleteLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            if (!confirm('¿Estás seguro de que deseas realizar esta acción? No se podrá deshacer.')) {
                e.preventDefault();
            }
        });
    });
});