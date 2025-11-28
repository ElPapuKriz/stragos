function crearSlider(id, imagenes, urlClick) {
    const cont = document.getElementById(id);
    const inner = cont.querySelector(".inner");
    const prev = cont.querySelector(".btn-prev");
    const next = cont.querySelector(".btn-next");

    let index = 0;

    imagenes.forEach(src => {
        const img = document.createElement("img");
        img.src = src;
        img.loading = "lazy";
        img.decoding = "async";
        img.onclick = () => location.href = urlClick;
        inner.appendChild(img);
    });

    function show(i) {
        index = (i + imagenes.length) % imagenes.length;
        inner.style.transform = `translateX(${-index * 100}%)`;
    }

    prev.onclick = () => show(index - 1);
    next.onclick = () => show(index + 1);

    show(0);
    /* AUTO-SLIDE CADA 10 SEGUNDOS */
let auto = setInterval(() => {
    show(index + 1);
}, 5000); // 10 segundos

/* Reiniciar el auto deslizamiento si el usuario hace click */
prev.onclick = () => { clearInterval(auto); show(index - 1); };
next.onclick = () => { clearInterval(auto); show(index + 1); };

}

/* SLIDER PRINCIPAL */
crearSlider("sliderPrincipal", [
    "./img/promocion.webp",
    "./img/promocion_1.webp",
    "./img/promocion_2.webp",
    "./img/promocion_3.webp",
    "./img/promocion_4.webp",
], "./paginas/catalogo.php");


/* SLIDER BAJO */
crearSlider("sliderBajo", [
    "./img/promocion_baja_1.webp",
    "./img/promocion_baja_2.webp",
    "./img/promocion_baja_3.webp",
], "./paginas/catalogo.php");


/* EXTRAS ABAJO */
const extras = [
    "./img/promocion_baja_4.webp",
    "./img/promocion_baja_5.webp",
    "./img/promocion_baja_6.webp",
    "./img/promocion_baja_7.webp"
];

const extrasContainer = document.getElementById("extrasBajos");

extras.forEach(img => {
    const im = document.createElement("img");
    im.src = img;
    im.onclick = () => location.href = "./paginas/catalogo.php";
    extrasContainer.appendChild(im);
});
