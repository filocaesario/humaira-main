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
            colors: {
                // Kita namakan warna custom kita di sini
                coffee: {
                    900: '#4B3621', // Coffee Bean (Gelap banget)
                    700: '#6D4C41', // Varian sedikit terang
                    500: '#8D6E63', // Warm Wood
                },
                cream: {
                    100: '#FAF9F6', // Paper White
                    200: '#F5F5DC', // Latte Cream (Background utama)
                },
                terracotta: {
                    500: '#D84315', // Burnt Orange (Tombol)
                    600: '#BF360C', // Warna tombol saat di-hover
                }
            },
            fontFamily: {
                // Opsional: Font yang cocok untuk rustic adalah Serif
                serif: ['Merriweather', 'serif'], 
                sans: ['Inter', 'sans-serif'],
            }
        },
    },
    plugins: [forms],
};
