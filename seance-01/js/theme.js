// Appliquer le thème enregistré dès le chargement (clair par défaut)
const html = document.documentElement;
html.dataset.bsTheme = localStorage.getItem('theme') || 'light';

document.addEventListener('DOMContentLoaded', () => {
  const bouton = document.getElementById('bascule-theme');
  const majTexte = () => {
    bouton.textContent = html.dataset.bsTheme === 'dark' ? 'Thème clair' : 'Thème sombre';
  };
  majTexte();

  bouton.addEventListener('click', () => {
    html.dataset.bsTheme = html.dataset.bsTheme === 'dark' ? 'light' : 'dark';
    localStorage.setItem('theme', html.dataset.bsTheme);
    majTexte();
  });
});
