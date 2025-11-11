const btnLogout = document.getElementById("btn-logout");

btnLogout.addEventListener("click", (e) => {
  e.preventDefault();

  // Taille de la fenêtre
  const width = 400;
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
