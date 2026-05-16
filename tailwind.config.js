import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    darkMode: 'class',
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'Outfit', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                navy: {
                    900: '#0a0e27',
                    800: '#0f1535',
                    700: '#1a1f4e',
                    600: '#252b6e',
                },
                cyan: {
                    400: '#00d4ff',
                    500: '#00bce6',
                },
                neon: {
                    purple: '#7c3aed',
                    pink: '#f43f5e',
                    green: '#10b981',
                    amber: '#f59e0b',
                },
            },
            boxShadow: {
                'glow-cyan': '0 0 20px rgba(0, 212, 255, 0.3)',
                'glow-purple': '0 0 20px rgba(124, 58, 237, 0.3)',
                'glow-green': '0 0 20px rgba(16, 185, 129, 0.3)',
            },
            backdropBlur: {
                xs: '2px',
            },
        },
    },
    plugins: [forms],
};
