// Animation de la caisse

// le ticket de la page
const ticket = document.querySelector('.ticket');

// Si le visiteur a demandé moins d'animations on laisse le ticket tel quel
const moinsDAnimations = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (ticket && !moinsDAnimations) {
    // Les morceaux du ticket l'un après l'autre
    const morceaux = ticket.querySelectorAll('.ticket__lignes > div, h2, .carte-album, .ticket__phrase, .ticket__boutons');

    // chaque morceau arrive 150 ms après le précédent
    let delai = 600; // on attend que le ticket soit sorti
    for (const morceau of morceaux) {
        morceau.classList.add('ticket__morceau');
        morceau.style.animationDelay = delai + 'ms';
        delai = delai + 150;
    }

    // on lance la sortie du ticket
    ticket.classList.add('ticket--impression');
}
