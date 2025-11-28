function toggleMenu() {
    const menu = document.getElementById("menu");
    const btn = document.querySelector(".perfil-btn");

    if (!menu || !btn) return;

    const isOpen = menu.style.display === "block";
    menu.style.display = isOpen ? "none" : "block";

    // Añadir o quitar clase para rotar flecha
    if (isOpen) {
        btn.classList.remove("active");
    } else {
        btn.classList.add("active");
    }
}

// Cerrar menú si haces clic fuera
document.addEventListener("click", function (event) {
    const perfil = document.querySelector(".perfil");
    const menu = document.getElementById("menu");
    const btn = document.querySelector(".perfil-btn");

    if (!perfil.contains(event.target)) {
        if (menu) menu.style.display = "none";
        if (btn) btn.classList.remove("active");
    }
});
