// Ouvre l'explication d'un projet dans une fenêtre, sans quitter la page.
// Sans JavaScript, le lien mène à la page de détail.
document.querySelectorAll('[data-fenetre]').forEach((carte) => {
    const fenetre = document.getElementById(carte.dataset.fenetre);

    carte.addEventListener('click', (evenement) => {
        // Ctrl + clic garde son comportement normal (nouvel onglet)
        if (evenement.ctrlKey || evenement.metaKey || evenement.shiftKey) return;
        evenement.preventDefault();
        fenetre.showModal();
    });

    // Un clic à côté de la fenêtre la ferme (Échap fonctionne aussi)
    fenetre.addEventListener('click', (evenement) => {
        const zone = fenetre.getBoundingClientRect();
        const dehors = evenement.target === fenetre &&
            (evenement.clientX < zone.left || evenement.clientX > zone.right ||
             evenement.clientY < zone.top || evenement.clientY > zone.bottom);
        if (dehors) fenetre.close();
    });
});
