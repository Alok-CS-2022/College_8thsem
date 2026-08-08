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
            colors: {
                ink: '#1C1C1A',
                paper: '#F7F5F0',
                'paper-2': '#EFEBE0',
                line: '#E4E0D6',
                primary: {
                    DEFAULT: '#0F3D3E',
                    50: '#E6EDED',
                    100: '#C2D3D3',
                    600: '#0F3D3E',
                    700: '#0B2C2D',
                },
                accent: {
                    DEFAULT: '#B8722E',
                    50: '#FAEEDA',
                    600: '#B8722E',
                    700: '#8F5A24',
                },
                status: {
                    fit: '#2D6A4F',
                    'fit-bg': '#EAF3DE',
                    unfit: '#9C4221',
                    'unfit-bg': '#FBEAEA',
                    pending: '#C08A00',
                    'pending-bg': '#FAEEDA',
                    expired: '#6B7280',
                    'expired-bg': '#F1EFE8',
                },
            },
            fontFamily: {
                sans: ['"IBM Plex Sans"', ...defaultTheme.fontFamily.sans],
                serif: ['"Source Serif 4"', 'serif'],
                mono: ['"IBM Plex Mono"', ...defaultTheme.fontFamily.mono],
            },
            borderRadius: {
                DEFAULT: '8px',
                lg: '10px',
                xl: '12px',
                full: '9999px',
            },
        },
    },

    plugins: [forms],
};
