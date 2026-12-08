/*
 * Kartu pelajar yang bisa dibalik (beranda siswa dan profil publik).
 * Diklik/diketuk: kartu berputar ke sisi belakang. Dengan mouse: kartu miring mengikuti kursor.
 * Miring dimatikan di layar sentuh dan saat pengguna meminta gerak dikurangi.
 */
(() => {
    const bisaMiring = window.matchMedia('(hover: hover) and (pointer: fine)');
    const gerakDikurangi = window.matchMedia('(prefers-reduced-motion: reduce)');

    document.querySelectorAll('[data-flip]').forEach((kartu) => {
        const depan = kartu.querySelector('[data-flip-front]');
        const belakang = kartu.querySelector('[data-flip-back]');
        const label = kartu.querySelector('[data-flip-label]');

        kartu.querySelector('[data-flip-toggle]').addEventListener('click', () => {
            const dibalik = kartu.classList.toggle('is-flipped');
            depan.setAttribute('aria-hidden', String(dibalik));
            belakang.setAttribute('aria-hidden', String(!dibalik));
            label.textContent = dibalik ? 'Balik kartu, lihat sisi depan' : 'Balik kartu, lihat sisi belakang';
        });

        kartu.addEventListener('pointermove', (e) => {
            if (e.pointerType !== 'mouse' || !bisaMiring.matches || gerakDikurangi.matches) return;
            const kotak = kartu.getBoundingClientRect();
            const x = Math.min(Math.max((e.clientX - kotak.left) / kotak.width, 0), 1);
            const y = Math.min(Math.max((e.clientY - kotak.top) / kotak.height, 0), 1);
            kartu.classList.add('is-hover');
            kartu.style.setProperty('--miring-y', ((x - 0.5) * 18).toFixed(2) + 'deg');
            kartu.style.setProperty('--miring-x', ((0.5 - y) * 14).toFixed(2) + 'deg');
            kartu.style.setProperty('--sinar-x', (x * 100).toFixed(1) + '%');
            kartu.style.setProperty('--sinar-x-balik', ((1 - x) * 100).toFixed(1) + '%');
            kartu.style.setProperty('--sinar-y', (y * 100).toFixed(1) + '%');
        });

        kartu.addEventListener('pointerleave', () => {
            kartu.classList.remove('is-hover');
            kartu.style.removeProperty('--miring-x');
            kartu.style.removeProperty('--miring-y');
        });
    });
})();
