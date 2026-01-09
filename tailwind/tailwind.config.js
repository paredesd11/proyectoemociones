/** @type {import('tailwindcss').Config} */
module.exports = {
  // Indicamos dónde buscar clases de Tailwind (en vistas y archivos públicos)
  content: [
    "./public/**/*.php",
    "./views/**/*.php",
    "./assets/js/**/*.js"
  ],
  theme: {
    extend: {
      colors: {
        // Paleta basada en los Moqups del PDF
        brand: {
          blue: '#3B82F6',   // Azul principal (Botones primarios, Zoom)
          purple: '#8B5CF6', // Lila/Morado (Tarjetas de emociones)
          green: '#22C55E',  // Verde (WhatsApp, Acciones positivas)
          dark: '#1F2937',   // Texto principal
          gray: '#F3F4F6',   // Fondos generales
        },
        status: {
          success: '#DCFCE7', // Verde claro (Fondos de éxito)
          warning: '#FEF3C7', // Amarillo claro (Alertas)
          error: '#FEE2E2',   // Rojo claro (Errores)
        }
      },
      fontFamily: {
        // Tipografía moderna y limpia como en el diseño
        sans: ['Inter', 'system-ui', 'sans-serif'],
      },
      boxShadow: {
        'card': '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
      }
    },
  },
  plugins: [],
}