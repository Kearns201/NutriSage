import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                "primary": "#99ad85",
                "secondary-yellow": "#FDF2C6",
                "background-light": "#f8f9f6",
                "background-dark": "#191b17",
                "cream-yellow": "#FDFCF7",
                "sage-soft": "#e8ede4",
                "charcoal": "#383D43",
            },
            fontFamily: {
                "display": ["Plus Jakarta Sans", "Noto Sans SC", "sans-serif"],
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/container-queries'),
    ],
};
