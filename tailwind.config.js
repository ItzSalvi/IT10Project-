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
            screens: {
                'xs': '475px',
                'sm': '640px',
                'md': '768px',
                'lg': '1024px',
                'xl': '1280px',
                '2xl': '1536px',
                '3xl': '1920px',
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Eco-friendly color palette
                eco: {
                    50: '#f0fdf4',   // Very light green
                    100: '#dcfce7',  // Light green
                    200: '#bbf7d0',  // Soft green
                    300: '#86efac',  // Medium light green
                    400: '#4ade80',  // Medium green
                    500: '#22c55e',  // Primary green
                    600: '#16a34a',  // Dark green
                    700: '#15803d',  // Darker green
                    800: '#166534',  // Very dark green
                    900: '#14532d',  // Darkest green
                    950: '#052e16',  // Almost black green
                },
                // Earth tones for accents
                earth: {
                    50: '#fafaf9',   // Warm white
                    100: '#f5f5f4',  // Light warm gray
                    200: '#e7e5e4',  // Soft warm gray
                    300: '#d6d3d1',  // Medium warm gray
                    400: '#a8a29e',  // Warm gray
                    500: '#78716c',  // Medium warm brown
                    600: '#57534e',  // Dark warm brown
                    700: '#44403c',  // Darker warm brown
                    800: '#292524',  // Very dark warm brown
                    900: '#1c1917',  // Darkest warm brown
                },
                // Sage green for secondary elements
                sage: {
                    50: '#f6f7f6',
                    100: '#e3e7e3',
                    200: '#c7d2c7',
                    300: '#a3b5a3',
                    400: '#7a937a',
                    500: '#5d7a5d',
                    600: '#4a614a',
                    700: '#3d4f3d',
                    800: '#344134',
                    900: '#2d362d',
                }
            },
            backgroundImage: {
                'eco-gradient': 'linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%)',
                'earth-gradient': 'linear-gradient(135deg, #fafaf9 0%, #f5f5f4 100%)',
                'sage-gradient': 'linear-gradient(135deg, #f6f7f6 0%, #e3e7e3 100%)',
            }
        },
    },

    plugins: [forms],
};
