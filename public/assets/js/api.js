// api.js – fonctions communes pour appeler l'API de Vinyland (/api), cahier technique 6.5.
// Chaque fonction renvoie la réponse JSON du serveur.
// En cas d'erreur, elle lance une Error dont le message vient du serveur
// (ex. « Connecte-toi pour faire ça. ») et dont .statut donne le code HTTP (401, 404…).
//
// Utilisation dans un module :
//   import * as api from './api.js';
//   try { const disque = await api.album(21, 'curieux'); } catch (erreur) { afficher(erreur.message); }

// Jeton CSRF écrit par layout.php dans le <head>
const jeton = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

/**
 * Appel générique. Les envois (POST, PUT, PATCH, DELETE) ajoutent le jeton CSRF.
 * @param {string} methode  GET, POST, PUT, PATCH ou DELETE
 * @param {string} adresse  ex. '/api/albums/21'
 * @param {object} [donnees] envoyées en JSON
 */
export async function appeler(methode, adresse, donnees) {
    const options = { method: methode, headers: { Accept: 'application/json' } };

    if (methode !== 'GET') {
        options.headers['X-CSRF-Token'] = jeton;
        if (donnees !== undefined) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(donnees);
        }
    }

    const reponse = await fetch(adresse, options);
    const corps = await reponse.json().catch(() => ({}));

    if (!reponse.ok) {
        const erreur = new Error(corps.erreur || 'Le serveur ne répond pas. Réessaie dans un instant.');
        erreur.statut = reponse.status;
        throw erreur;
    }
    return corps;
}

// Construit « ?humeur=1&temps=rapide » en ignorant les valeurs vides
function parametres(valeurs) {
    const texte = new URLSearchParams(
        Object.entries(valeurs).filter(([, valeur]) => valeur !== undefined && valeur !== null && valeur !== '')
    ).toString();
    return texte ? '?' + texte : '';
}

// ---------------------------------------------------------------------
// Visite (public)
// ---------------------------------------------------------------------
export const vitrine        = ()                      => appeler('GET', '/api/vitrine');                                           // F01
export const portes         = (humeurId)              => appeler('GET', '/api/portes' + parametres({ humeur: humeurId }));        // F03
export const bacs           = (slug, humeurId, temps) => appeler('GET', `/api/portes/${encodeURIComponent(slug)}/bacs` + parametres({ humeur: humeurId, temps })); // F05
export const album          = (id, mode)              => appeler('GET', `/api/albums/${id}` + parametres({ mode }));               // F06
export const surprise       = (depuisSlug)            => appeler('GET', '/api/surprise' + parametres({ depuis: depuisSlug }));     // F04
export const recommandation = (porteSlug, idsBac = []) => appeler('GET', '/api/recommandation' + parametres({ porte: porteSlug, bac: idsBac.join(',') })); // F11, RG09 : idsBac = bac du visiteur sans compte
// F14 : renvoie directement la liste [{ type: 'genre' | 'artiste' | 'album', nom, detail, lien }]
export const rechercher     = async (texte)           => (await appeler('GET', '/api/recherche' + parametres({ q: texte }))).resultats;

// Statistiques de visite (RG18) : la visite est identifiée par un jeton, jamais par un compte
export const demarrerVisite       = (reglages)         => appeler('POST', '/api/visites', reglages);                      // { mode, humeur_id, temps }
export const enregistrerEvenement = (jetonVisite, evt) => appeler('POST', `/api/visites/${jetonVisite}/evenements`, evt); // { type: 'entree_piece', porte_id } ou { type: 'ecoute', album_id }
export const recapVisite          = (jetonVisite)      => appeler('GET', `/api/visites/${jetonVisite}/recap`);            // F12

// ---------------------------------------------------------------------
// Compte (F13)
// ---------------------------------------------------------------------
export const moi                    = ()                          => appeler('GET', '/api/moi');
export const inscription            = (pseudo, email, motDePasse) => appeler('POST', '/api/inscription', { pseudo, email, mot_de_passe: motDePasse });
export const connexion              = (email, motDePasse)         => appeler('POST', '/api/connexion', { email, mot_de_passe: motDePasse });
export const deconnexion            = ()                          => appeler('POST', '/api/deconnexion');
export const enregistrerPreferences = (preferences)               => appeler('PUT', '/api/moi/preferences', preferences); // { mode, humeur_id, temps }
export const supprimerCompte        = (motDePasse)                => appeler('DELETE', '/api/moi', { mot_de_passe: motDePasse }); // CF5

// ---------------------------------------------------------------------
// Membre : bac, note, like, avis (RG01 : un compte est demandé)
// ---------------------------------------------------------------------
export const lireBac             = ()                       => appeler('GET', '/api/bac');                                                  // F07
export const ajouterAuBac        = (albumId)                => appeler('POST', '/api/bac', { album_id: albumId });
export const retirerDuBac        = (albumId)                => appeler('DELETE', '/api/bac', { album_id: albumId });
export const fusionnerBac        = (albumIds)               => appeler('POST', '/api/bac/fusion', { album_ids: albumIds });                 // RG10 : à la connexion
export const noter               = (albumId, valeur)        => appeler('PUT', `/api/albums/${albumId}/note`, { valeur });                   // F08
export const likerPiste          = (pisteId)                => appeler('POST', `/api/pistes/${pisteId}/like`);                              // F09
export const envoyerContribution = (albumId, type, texte)   => appeler('POST', '/api/contributions', { album_id: albumId, type, texte });   // F10
export const mesContributions    = ()                       => appeler('GET', '/api/moi/contributions');                                    // F13

// ---------------------------------------------------------------------
// Back-office (admin seulement, RG17)
// ressource : 'portes', 'artistes', 'albums' ou 'pistes'
// ---------------------------------------------------------------------
export const adminStats          = ()                         => appeler('GET', '/api/admin/stats');                                              // A2
export const adminContributions  = (statut = 'en_attente')    => appeler('GET', '/api/admin/contributions' + parametres({ statut }));             // A4
export const adminValider        = (id)                       => appeler('PATCH', `/api/admin/contributions/${id}`, { action: 'valider' });       // A4
export const adminRefuser        = (id, motif)                => appeler('PATCH', `/api/admin/contributions/${id}`, { action: 'refuser', motif }); // A4, RG13
export const adminVisites        = ()                         => appeler('GET', '/api/admin/visites');                                            // A5
export const adminVisite         = (id)                       => appeler('GET', `/api/admin/visites/${id}`);                                      // A5 : le parcours
export const adminLister         = (ressource, filtres = {})  => appeler('GET', `/api/admin/${ressource}` + parametres(filtres));                 // A3
export const adminVoir           = (ressource, id)            => appeler('GET', `/api/admin/${ressource}/${id}`);
export const adminAjouter        = (ressource, donnees)       => appeler('POST', `/api/admin/${ressource}`, donnees);
export const adminModifier       = (ressource, id, donnees)   => appeler('PUT', `/api/admin/${ressource}/${id}`, donnees);
export const adminSupprimer      = (ressource, id)            => appeler('DELETE', `/api/admin/${ressource}/${id}`);                              // RG16
export const adminPublier        = (albumId, publie = true)   => appeler('PATCH', `/api/admin/albums/${albumId}/publication`, { publie });        // RG15

// ---------------------------------------------------------------------
// Spotify (bonus B08)
// ---------------------------------------------------------------------
export const spotifyEtat        = ()        => appeler('GET', '/api/spotify');                                // { disponible, connecte }
export const ajouterPlaylist    = (pisteId) => appeler('POST', '/api/spotify/playlist', { piste_id: pisteId }); // { ajoute, message }
export const spotifyDeconnexion = ()        => appeler('POST', '/api/spotify/deconnexion');