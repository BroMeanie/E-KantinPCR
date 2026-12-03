/** Konfigurasi Tailwind v3 (sama dengan konfigurasi CDN sebelumnya). */
module.exports = {
    content: ['./resources/views/**/*.blade.php', './app/**/*.php'],
    theme: {
        extend: {
            colors: { primary: '#0F172A', gold: '#C9A24D', secondary: '#F5F5F5', accent: '#1E293B' },
            fontFamily: { sans: ['Inter', 'sans-serif'] },
        },
    },
};
