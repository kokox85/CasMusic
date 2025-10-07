// Fichier JavaScript pour la page Enseignements
console.log('JavaScript pour les enseignements chargé !');

// Variable globale pour le texte complet
window.texteComplet = "Lorem ipsum dolor sit amet, consectetur adipiscing elit," +
    " sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam," +
    " quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat." +
    " Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur." +
    " Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.";

// Fonctions globales pour le système voir plus/moins
window.voir_plus = function(id, texte) {
    document.getElementById("p" + id).innerHTML = texte;
    document.getElementById("fbutton" + id).value = 'Voir moins';
    document.getElementById("fbutton" + id).setAttribute('onclick', 'voir_moins("' + id + '", "' + texte.replace(/"/g, '\\"') + '")');
};

window.voir_moins = function(id, texte) {
    document.getElementById("p" + id).innerHTML = texte.substring(0, 20) + "...";
    document.getElementById("fbutton" + id).value = 'Voir plus';
    document.getElementById("fbutton" + id).setAttribute('onclick', 'voir_plus("' + id + '", "' + texte.replace(/"/g, '\\"') + '")');
};

// Initialisation quand la page est chargée
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page enseignements prête !');

    // Initialiser le texte réduit au chargement
    const elementP1 = document.getElementById("p1");
    if (elementP1) {
        elementP1.innerHTML = window.texteComplet.substring(0, 20) + "...";
    }

    // Vos autres interactions
    const sections = document.querySelectorAll('.section1');
    sections.forEach(section => {
        section.addEventListener('click', function() {
            console.log('Section cliquée !');
        });
    });
});