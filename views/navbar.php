<?php
// Asegurarnos de tener acceso a la sesión (si no se inició antes)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nombreUsuario = $_SESSION['user_name'] ?? 'Usuario';
// Avatar por defecto si no hay foto
$avatarInitial = strtoupper(substr($nombreUsuario, 0, 1));
?>

<header class="h-16 bg-white border-b border-gray-200 fixed top-0 w-full z-20 flex items-center justify-between px-4 md:px-6">
    
    <div class="flex items-center gap-4">
        <button id="mobile-menu-btn" class="md:hidden text-gray-500 hover:text-brand-blue focus:outline-none">
            <i class="fa-solid fa-bars text-2xl"></i>
        </button>

        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-brand-blue rounded-lg flex items-center justify-center text-white font-bold">
                <i class="fa-solid fa-leaf"></i>
            </div>
            <h1 class="text-xl font-bold text-brand-dark tracking-tight hidden sm:block">
                MindCare
            </h1>
        </div>
    </div>

    <div class="flex items-center gap-4 md:gap-6">
        
        <button class="relative text-gray-400 hover:text-brand-blue transition-colors">
            <i class="fa-solid fa-bell text-xl"></i>
            <span class="absolute top-0 right-0 block h-2 w-2 rounded-full ring-2 ring-white bg-red-500"></span>
        </button>

        <div class="h-6 w-px bg-gray-200 hidden md:block"></div>

        <div class="flex items-center gap-3">
            <div class="text-right hidden md:block">
                <p class="text-sm text-gray-500">Hola,</p>
                <p class="text-sm font-bold text-brand-dark leading-none">
                    <?php echo htmlspecialchars($nombreUsuario); ?>
                </p>
            </div>

            <div class="h-10 w-10 rounded-full bg-brand-purple text-white flex items-center justify-center font-bold text-lg border-2 border-white shadow-sm cursor-pointer hover:opacity-80 transition-opacity">
                <?php echo $avatarInitial; ?>
            </div>
        </div>
    </div>
</header>