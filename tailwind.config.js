import forms from '@tailwindcss/forms';

const token = (name) => `rgb(var(--${name}) / <alpha-value>)`;

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            screens: {
                tablet: '700px',
                desk: '1024px',
            },
            fontFamily: {
                sans: ['"Atkinson Hyperlegible Next"', '"Source Sans 3"', '"Segoe UI"', 'system-ui', 'sans-serif'],
            },
            colors: {
                bg: token('bg'),
                surface: token('surface'),
                surface2: token('surface2'),
                line: token('line'),
                track: token('track'),
                ink: token('text'),
                ink2: token('text2'),
                pri: token('pri'),
                'pri-deep': token('pri-deep'),
                'on-pri': token('on-pri'),
                'pri-soft': token('pri-soft'),
                acc: token('acc'),
                'acc-text': token('acc-text'),
                'acc-soft': token('acc-soft'),
                sage: token('sage'),
            },
            borderRadius: {
                chip: '14px',
                tile: '18px',
                card: '22px',
                sheet: '28px',
            },
            maxWidth: {
                phone: '600px',
                tablet: '768px',
                desk: '1040px',
            },
        },
    },

    plugins: [forms],
};
