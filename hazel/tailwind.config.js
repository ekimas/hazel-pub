import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            padding: {
                '11': '11px',
                '20px': '20px',
            },
            margin: {
                '10': '10px',
                '100px': '100px',
            },
            width: {
                '32': '32px',
                '39': '39px',
                '400': '400px',
            },
            height: {
                '100': '100px',
                '60': '60px',
            },
            gap: {
                '10': '10px',
                '15': '15px',
            },
            colors: {
                'patina': {
                    '50': '#f4f9f8',
                    '100': '#dcebe8',
                    '200': '#b8d7d0',
                    '300': '#8dbbb3',
                    '400': '#659c94',
                    '500': '#538f87',
                    '600': '#3a6762',
                    '700': '#315450',
                    '800': '#2b4442',
                    '900': '#273a39',
                    '950': '#122120',
                    DEFAULT: '#538F87',
                },
                'mocha-dark': {
                    DEFAULT: '#762916',
                },
                'alto': {
                    '50': '#f7f7f7',
                    '100': '#ededed',
                    '200': '#d9d9d9',
                    '300': '#c8c8c8',
                    '400': '#adadad',
                    '500': '#999999',
                    '600': '#888888',
                    '700': '#7b7b7b',
                    '800': '#676767',
                    '900': '#545454',
                    '950': '#363636',
                    DEFAULT: '#d9d9d9',
                },
            }
        },
        borderRadius: {
            '5': '5px',
            DEFAULT: '15px',
        },
        spacing: {
            '15': '15px',
            '30': '30px',
        },
    },

    plugins: [forms],
};
