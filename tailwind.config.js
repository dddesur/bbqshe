import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Kita daftarkan warna Hydroplus di sini
                'hydro-blue': '#0055A5',      // Biru Tua
                'hydro-light-blue': '#E0F2FE', // Biru Muda (Ini yang kamu cari)
                'hydro-yellow': '#FFF200',    // Kuning
                'hydro-orange': '#FF8C00',    // Orange
                
            },
        },
    },

    plugins: [forms],
};