// Fichier JavaScript pour la page Enseignements
console.log('JavaScript pour les enseignements chargé !');

//toutes les description

window.texte = [
    "Cours collectif dès 4 ans pour découvrir la musique à travers le chant, le rythme et le jeu. Objectif : éveiller la curiosité et préparer à la pratique instrumentale.",
    "Atelier collectif dès 7 ans pour expérimenter plusieurs instruments avant de choisir celui à apprendre. Objectif : aider à l’orientation musicale.",
    "Cours individuel d’instrument pour enfants, ados ou adultes, complété par des ateliers collectifs. Objectif : apprentissage technique et expression musicale personnelle."
];


// // Variable globale pour le texte complet
// window.texteComplet = "Lorem ipsum dolor sit amet, consectetur adipiscing elit," +
//     " sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam," +
//     " quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat." +
//     " Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur." +
//     " Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.";

// Fonctions globales pour le système voir plus/moins
window.voir_plus = function(id) {
    document.getElementById("p" + id).innerHTML = texte[id-1];
    document.getElementById("fbutton" + id).value = 'Voir moins';
    document.getElementById("fbutton" + id).setAttribute('onclick', 'voir_moins("' + id + '", "' + texte[id-1].replace(/"/g, '\\"') + '")');
};

window.voir_moins = function(id) {
    document.getElementById("p" + id).innerHTML = texte[id-1].substring(0, 20) + "...";
    document.getElementById("fbutton" + id).value = 'Voir plus';
    document.getElementById("fbutton" + id).setAttribute('onclick', 'voir_plus("' + id + '", "' + texte[id-1].replace(/"/g, '\\"') + '")');
};

// Initialisation quand la page est chargée
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page enseignements prête !');

    // Initialiser le texte réduit au chargement
    const elementP1 = document.getElementById("p1");
    const elementP2 = document.getElementById("p2");
    const elementP3 = document.getElementById("p3");
    if (elementP1) {
        elementP1.innerHTML = window.texte[0].substring(0, 30) + "...";
    }
    if (elementP2) {
        elementP2.innerHTML = window.texte[1].substring(0, 30) + "...";
    }
    if (elementP3) {
        elementP3.innerHTML = window.texte[2].substring(0, 30) + "...";
    }

    // Vos autres interactions
    const sections = document.querySelectorAll('.section1');
    sections.forEach(section => {
        section.addEventListener('click', function() {
            console.log('Section cliquée !');
        });
    });
});