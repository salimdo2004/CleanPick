/* ============================
   CleanPick - Script Principal
   ============================ */

// Récupération des éléments
const userArea = document.querySelector(".user-area");
const userMenu = document.querySelector(".user-menu");
const btnLogout = document.getElementById("btn-logout");
const linkAccount = document.getElementById("link-account");
const linkSettings = document.getElementById("link-settings");

// Toggle menu utilisateur
userArea.addEventListener("click", () => {
  userMenu.style.display =
    userMenu.style.display === "block" ? "none" : "block";
});

// Fermer le menu si on clique ailleurs
document.addEventListener("click", (e) => {
  if (!userArea.contains(e.target)) {
    userMenu.style.display = "none";
  }
});
// Gestion du bouton de connexion es de  deconnexion

btnLogout.addEventListener("click", (e) => {
  e.preventDefault();

  // Taille de la fenêtre
  const width = 500;
  const height = 500;

  // Centrer la fenêtre
  const left = (screen.width - width) / 2;
  const top = (screen.height - height) / 2;

  window.open(
    "connexion.html",
    "popupConnexion",
    `width=${width},height=${height},left=${left},top=${top},resizable=no,scrollbars=no`
  );
});


// Sélection de tous les dropdowns
const dropdowns = document.querySelectorAll('.dropdown');

dropdowns.forEach(dropdown => {
  const link = dropdown.querySelector('a'); // le lien principal
  const submenu = dropdown.querySelector('.submenu'); // le sous-menu

  // Cacher le sous-menu par défaut
  submenu.style.display = 'none';

  // Ajouter un événement click/touch
  link.addEventListener('click', (e) => {
    e.preventDefault(); // éviter le redirection
    // Fermer les autres sous-menus
    dropdowns.forEach(d => {
      if(d !== dropdown) {
        d.querySelector('.submenu').style.display = 'none';
      }
    });
    // Toggle affichage du sous-menu cliqué
    submenu.style.display = submenu.style.display === 'none' ? 'block' : 'none';
  });
});




