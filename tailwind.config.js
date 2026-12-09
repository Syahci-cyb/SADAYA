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
                heading: ['Marcellus', 'serif'],
            },
            colors: {
                primary: {
                    50: '#f3f8fb',
                    100: '#e7f0f6',
                    200: '#c3daea',
                    300: '#96bedb',
                    400: '#75add5',
                    500: '#6fa3cf',
                    600: '#64a1ce', // Warna utama utama (#64a1ce)
                    700: '#538ab5',
                    800: '#467297',
                    900: '#3c5f7c',
                    950: '#263e52',
                },
                secondary: {
                    50: '#f9f9f9',
                    100: '#f0f0f0',
                    200: '#d9d9d9',
                    300: '#bfbfbf',
                    400: '#a6a6a6',
                    500: '#8c8c8c',
                    600: '#262F36',
                    700: '#1f252b',
                    800: '#191c21',
                    900: '#131418',
                    950: '#0a0d0f',
                },
            },
        },
    },

    plugins: [
        forms,
        require('@tailwindcss/typography'),
    ],
};
