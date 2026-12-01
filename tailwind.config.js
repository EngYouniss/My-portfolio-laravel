/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/clients/**/*.blade.php',
        './resources/js/portfolio.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                display: ['"Space Grotesk"', 'Inter', 'system-ui', 'sans-serif'],
                sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
            },
            colors: {
                obsidian: {
                    DEFAULT: '#09090B',
                    surface: '#111114',
                    elevated: '#18181B',
                },
                signal: {
                    DEFAULT: '#3B82F6',
                    light: '#60A5FA',
                    dark: '#1D4ED8',
                },
            },
            letterSpacing: {
                tightest: '-0.045em',
                tighter: '-0.03em',
            },
        },
    },
    plugins: [],
};
