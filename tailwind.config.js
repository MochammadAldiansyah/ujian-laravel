import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

// Colors used dynamically in Blade views (enums: color())
const dynamicColors = ['red', 'blue', 'green', 'yellow', 'emerald', 'cyan', 'violet', 'amber', 'rose', 'gray', 'teal', 'mint'];
const dynamicSafelist = dynamicColors.flatMap(color => [
    `bg-${color}-500/10`, `bg-${color}-500/15`, `bg-${color}-500/20`, `bg-${color}-500/25`,
    `bg-${color}-400/10`, `bg-${color}-400/15`, `bg-${color}-400/20`,
    `bg-${color}-600/10`, `bg-${color}-600/15`, `bg-${color}-600/20`,
    `text-${color}-400`, `text-${color}-300`, `text-${color}-500`,
    `border-${color}-500/10`, `border-${color}-500/20`, `border-${color}-500/30`, `border-${color}-500/40`,
    `hover:border-${color}-500/20`, `hover:border-${color}-500/30`, `hover:border-${color}-500/40`,
    `hover:bg-${color}-500/20`, `hover:bg-${color}-500/25`,
    `shadow-${color}-500/10`, `shadow-${color}-500/20`, `shadow-${color}-500/25`, `shadow-${color}-500/30`,
    `from-${color}-500`, `to-${color}-500`, `from-${color}-400`, `to-${color}-400`,
    `from-${color}-600`, `to-${color}-600`,
    `ring-${color}-500/20`, `ring-${color}-500/30`,
]);

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    safelist: dynamicSafelist,

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Premium MedCare palette
                surface: {
                    DEFAULT: '#0a0f1a',
                    50: '#f0fdf4',
                    100: '#111827',
                    200: '#0f172a',
                    300: '#1a2332',
                    400: '#1e293b',
                    500: '#0a0f1a',
                },
                med: {
                    emerald: '#059669',
                    teal: '#14b8a6',
                    mint: '#6ee7b7',
                    sage: '#a7f3d0',
                },
            },
            animation: {
                'float': 'float 6s ease-in-out infinite',
                'float-delayed': 'float 6s ease-in-out 2s infinite',
                'pulse-glow': 'pulse-glow 3s ease-in-out infinite',
                'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
                'slide-in-left': 'slideInLeft 0.6s ease-out forwards',
                'slide-in-right': 'slideInRight 0.6s ease-out forwards',
                'scale-in': 'scaleIn 0.5s ease-out forwards',
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%': { transform: 'translateY(-20px)' },
                },
                'pulse-glow': {
                    '0%, 100%': { opacity: '0.4' },
                    '50%': { opacity: '0.8' },
                },
                fadeInUp: {
                    '0%': { opacity: '0', transform: 'translateY(30px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideInLeft: {
                    '0%': { opacity: '0', transform: 'translateX(-40px)' },
                    '100%': { opacity: '1', transform: 'translateX(0)' },
                },
                slideInRight: {
                    '0%': { opacity: '0', transform: 'translateX(40px)' },
                    '100%': { opacity: '1', transform: 'translateX(0)' },
                },
                scaleIn: {
                    '0%': { opacity: '0', transform: 'scale(0.9)' },
                    '100%': { opacity: '1', transform: 'scale(1)' },
                },
            },
        },
    },

    plugins: [forms],
};
