/** Konfigurasi Tailwind v3 (sama dengan konfigurasi CDN sebelumnya). */
module.exports = {
    safelist: ['pill-green','pill-amber','pill-blue','pill-violet','pill-gray','pill-gold','pill-red','pill-menunggu','pill-disiapkan','pill-siap','pill-diantar','pill-selesai','pill-batal'],
    content: ['./resources/views/**/*.blade.php', './app/**/*.php'],
    theme: {
        extend: {
            colors: { primary: '#0F172A', gold: '#C9A24D', secondary: '#F5F5F5', accent: '#1E293B' },
            fontFamily: { sans: ['Inter', 'sans-serif'] },
        },
    },
};
