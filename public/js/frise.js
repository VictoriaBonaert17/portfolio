// La ligne de la frise s'allonge et les étapes apparaissent une à une au défilement.
// Sans JavaScript, ou si les animations sont désactivées, tout reste visible.
const frise = document.querySelector('.frise');

if (frise && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    frise.classList.add('anime');

    const actualiser = () => {
        const repere = window.innerHeight * 0.8; // 80 % de la hauteur de l'écran
        const finDePage = window.innerHeight + window.scrollY >= document.body.scrollHeight - 5;
        const haut = frise.getBoundingClientRect().top;
        const avancee = finDePage ? frise.offsetHeight : Math.min(Math.max(repere - haut, 0), frise.offsetHeight);

        frise.style.setProperty('--avancee', avancee + 'px');

        frise.querySelectorAll('li').forEach((etape) => {
            // offsetTop ne tient pas compte du décalage de l'animation
            if (finDePage || haut + etape.offsetTop < repere) {
                etape.classList.add('visible');
            }
        });
    };

    window.addEventListener('scroll', actualiser, { passive: true });
    window.addEventListener('resize', actualiser);
    actualiser();
}
