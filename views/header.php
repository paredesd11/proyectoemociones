<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MindCare - Salud Mental Estudiantil</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            blue: '#3B82F6',   // Azul principal (Botones, Zoom)
                            purple: '#8B5CF6', // Lila/Morado (Tarjetas emociones)
                            green: '#22C55E',  // Verde (WhatsApp)
                            dark: '#1F2937',   // Texto principal
                            gray: '#F3F4F6',   // Fondo general
                        },
                        status: {
                            success: '#DCFCE7',
                            warning: '#FEF3C7',
                            error: '#FEE2E2',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-brand-gray text-brand-dark font-sans antialiased h-screen flex flex-col">