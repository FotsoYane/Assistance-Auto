// ==========================================================
// JS minimal pour interactions
// - Menu burger (toggle nav en mobile)
// - Onglets du hero (état visuel)
// - Année dynamique dans le footer
// - Soumission du formulaire (démo — à remplacer par ton back-end)
// ==========================================================

const burger = document.getElementById('burger');
const nav = document.getElementById('nav');
burger?.addEventListener('click', () => {
  nav.classList.toggle('show');
});

// Tabs du hero (visuel uniquement)
document.querySelectorAll('.tab').forEach(tab => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
  });
});

// Année dynamique
document.getElementById('year').textContent = new Date().getFullYear();

// Formulaire — démo
// Remplace ce bloc par un fetch() vers ton API (PHP/XAMPP, etc.)
document.querySelector('.footer__form')?.addEventListener('submit', async (e) => {
  e.preventDefault();
  alert('Votre demande a été envoyée ! Un agent vous contactera dans les plus brefs délais.');
  // Exemple (à adapter) :
  // const data = Object.fromEntries(new FormData(e.target));
  // const res = await fetch('/api/demandes', { method:'POST', body: JSON.stringify(data), headers:{'Content-Type':'application/json'} });
});