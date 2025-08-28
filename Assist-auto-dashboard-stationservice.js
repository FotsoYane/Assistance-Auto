// Gestion affichage sections
function showSection(section){
    document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
    document.getElementById(section).classList.add('active');
    document.getElementById('list-consulter').style.display = 'none';
    document.getElementById('demande-detail').style.display = 'none';
    document.getElementById('form-affectation').style.display = 'none';
    document.getElementById('confirmation').style.display = 'none';
}

// Gestion demandes
function showDemandeList(type){
    if(type==='consulter'){
        document.getElementById('list-consulter').style.display = 'block';
        document.getElementById('demande-detail').style.display = 'none';
    }
}

function showDemandeDetail(id){
    const detail = {
        1: "Demande #1: Voiture en panne moteur. Localisation: Yaoundé. Urgence: élevée.",
        2: "Demande #2: Problème de batterie. Localisation: Douala. Urgence: moyenne.",
        3: "Demande #3: Pneu crevé. Localisation: Bafoussam. Urgence: basse."
    };
    document.getElementById('detail-text').innerText = detail[id];
    document.getElementById('demande-detail').style.display = 'block';
    document.getElementById('list-consulter').style.display = 'none';
}

function backToList(type){
    if(type==='consulter'){
        document.getElementById('list-consulter').style.display='block';
        document.getElementById('demande-detail').style.display='none';
    }
}

// Affectation mécanicien
let demandeChoisie = null;
function selectDemande(id){
    const detail = {
        1: "Demande #1: Voiture en panne moteur.",
        2: "Demande #2: Problème de batterie.",
        3: "Demande #3: Pneu crevé."
    };
    demandeChoisie=id;
    document.getElementById('demande-selected').innerText = detail[id];
    document.getElementById('form-affectation').style.display='block';
    document.getElementById('confirmation').style.display='none';
}

function affecterMecanicien(){
    if(demandeChoisie !== null && document.getElementById('nom-meca').value.trim() !== ''){
        document.getElementById('confirmation').style.display='block';
    } else {
        alert('Veuillez sélectionner une demande et remplir le nom du mécanicien.');
    }
}

// Déconnexion
function deconnexion(){
    showSection('deconnexion');
}

// --- Chart.js pour le tableau de bord ---
const ctx = document.getElementById('dashboardChart').getContext('2d');
const dashboardChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Demande 1', 'Demande 2', 'Demande 3', 'Demande 4', 'Demande 5'],
        datasets: [{
            label: 'Nombre de pannes',
            data: [3, 5, 2, 6, 4],
            backgroundColor: ['#4facfe','#00f2fe','#4facfe','#00f2fe','#4facfe']
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true }
        }
    }
});