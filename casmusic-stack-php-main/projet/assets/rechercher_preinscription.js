// Fonction de recherche dans le tableau
function filterTable() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toLowerCase();
    const table = document.getElementById('inscriptionsTable');
    const rows = table.getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) {
        const row = rows[i];
        const text = row.textContent.toLowerCase();

        if (text.includes(filter)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    }
}

// Fonction pour valider une inscription
function validateInscription(id) {
    if (confirm('Êtes-vous sûr de vouloir VALIDER cette préinscription ?')) {
        // TODO: Envoyer une requête pour mettre à jour le statut
        window.location.href = '/preinscription/valider/' + id;
    }
}

// Fonction pour refuser une inscription
function refuseInscription(id) {
    if (confirm('Êtes-vous sûr de vouloir REFUSER cette préinscription ?')) {
        // TODO: Envoyer une requête pour mettre à jour le statut
        window.location.href = '/preinscription/refuser/' + id;
    }
}