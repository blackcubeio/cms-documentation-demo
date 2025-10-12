const defaultTheme = require('tailwindcss/defaultTheme');
const yiiConf = require('./webpack-yii.json');
const sourcePath = yiiConf.sourceDir + '/' + yiiConf.subDirectories.sources
const colors = require('tailwindcss/colors');
module.exports = {
    content: [
        sourcePath + '/app/**/*.{html,ts}',
        './webapp/views/**/*.php',
        './webapp/widgets/views/*.php',
        //'./src/**/*.{html,js}'
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'sans-serif'],
            },
            colors: {
                primary: {
                    DEFAULT: '#3b82f6',
                    50: '#eff6ff',
                    100: '#dbeafe',
                    200: '#bfdbfe',
                    300: '#93c5fd',
                    400: '#60a5fa',
                    500: '#3b82f6',
                    600: '#2563eb',
                    700: '#1d4ed8',
                    800: '#1e40af',
                    900: '#1e3a8a',
                },
                secondary: {
                    DEFAULT: '#6b7280',
                    50: '#f9fafb',
                    100: '#f3f4f6',
                    200: '#e5e7eb',
                    300: '#d1d5db',
                    400: '#9ca3af',
                    500: '#6b7280',
                    600: '#4b5563',
                    700: '#374151',
                    800: '#1f2937',
                    900: '#111827',
                },
                accent: {
                    DEFAULT: '#0f0f0f',
                    light: '#1a1a1a',
                },
            }
        }
    },
    plugins: [
        require('@tailwindcss/forms', {
            // strategy: 'base', // only generate global styles
            // strategy: 'class', // only generate classes
        }),
        //require('@tailwindcss/typography')
    ],
};