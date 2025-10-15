// Fichier JavaScript pour la page Enseignements
console.log('JavaScript pour les enseignements chargé !');

// Fonctions globales pour le système voir plus/moins
window.voir_plus = function(id) {
    document.getElementById("p" + id).innerHTML = texte[id-1];
    document.getElementById("fbutton" + id).value = 'Voir moins';
    document.getElementById("fbutton" + id).setAttribute('onclick', 'voir_moins("' + id + '", "' + texte[id-1].replace(/"/g, '\\"') + '")');
};

window.voir_moins = function(id) {
    document.getElementById("p" + id).innerHTML = texte[id-1].substring(0, 30) + "...";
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