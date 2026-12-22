// Bascule entre le thème clair et le thème sombre de Bootstrap.
const racine = document.documentElement;
const bouton = document.getElementById("bascule-theme");

function appliquer(theme) {
  racine.setAttribute("data-bs-theme", theme);
  bouton.textContent = theme === "dark" ? "Mode clair" : "Mode sombre";
  localStorage.setItem("theme", theme);
}

appliquer(localStorage.getItem("theme") || "light");
bouton.addEventListener("click", () => {
  appliquer(racine.getAttribute("data-bs-theme") === "dark" ? "light" : "dark");
});
