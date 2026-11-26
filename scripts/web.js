// Menú desplegable en móvil
const menuBoton = document.querySelector(".menu-boton");
const menuNav = document.getElementById("menu-principal");

if (menuBoton && menuNav) {
    menuBoton.addEventListener("click", function () {
        const abierto = menuNav.classList.toggle("abierto");
        menuBoton.setAttribute("aria-expanded", abierto);
    });
}

// Carruseles: los botones desplazan la pista una tarjeta
document.querySelectorAll("[data-carrusel]").forEach(function (carrusel) {
    const pista = carrusel.querySelector(".carrusel__pista");
    const anterior = carrusel.querySelector("[data-anterior]");
    const siguiente = carrusel.querySelector("[data-siguiente]");
    if (!pista || !anterior || !siguiente) return;

    function paso() {
        const tarjeta = pista.firstElementChild;
        return tarjeta ? tarjeta.getBoundingClientRect().width + 22 : pista.clientWidth;
    }
    function actualizar() {
        anterior.disabled = pista.scrollLeft <= 2;
        siguiente.disabled = pista.scrollLeft + pista.clientWidth >= pista.scrollWidth - 2;
    }

    anterior.addEventListener("click", function () { pista.scrollBy({ left: -paso() }); });
    siguiente.addEventListener("click", function () { pista.scrollBy({ left: paso() }); });
    pista.addEventListener("scroll", actualizar, { passive: true });
    window.addEventListener("resize", actualizar);
    actualizar();
});
