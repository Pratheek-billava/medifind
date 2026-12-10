/**
 * MediFind — Lightweight 3D Card Tilt & Depth Interaction
 * Respects prefers-reduced-motion and only enhances pointer devices.
 */
(function () {
    const prefersReduced = window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const finePointer = window.matchMedia &&
        window.matchMedia('(pointer: fine)').matches;

    if (prefersReduced || !finePointer) return;

    const selectors = [
        '.tilt-3d',
        '.feature-card',
        '.card',
        '.pharmacy-card',
        '.notif-card'
    ];

    const cards = document.querySelectorAll(selectors.join(','));
    const maxTilt = 7; // subtle, clean 3D tilt in degrees

    cards.forEach((card) => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const centerX = rect.width / 2;
            const centerY = rect.height / 2;

            const rotateX = ((y - centerY) / centerY) * -maxTilt;
            const rotateY = ((x - centerX) / centerX) * maxTilt;

            card.style.transform =
                `perspective(900px) rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg) translateY(-6px)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
        });
    });
})();
