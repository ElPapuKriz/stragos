let darkmode = false; // esta línea es clave
//localStorage almacena una variable
const savedMode = localStorage.getItem("darkmode");

if (savedMode === "true") {
  darkmode = true;
  aplicarModoOscuro();
}
  

function aplicarModoOscuro() {
let colorPrincipalDark="#050625ff"
let colorLetrasDark="#eeff00ff"

  const main = document.querySelector("body");
  const h1 = document.querySelector("h1");
  const header = document.querySelector("header");
  const modal_productos = document.querySelectorAll(".prom");
  const botones = document.querySelectorAll("button"); 
  const botonSpan = document.querySelector("span");

  if (darkmode) {
    // Dark
    main.style.backgroundColor = colorPrincipalDark;
    main.style.color = colorLetrasDark;
    main.style.fontWeight= "bold";
    h1.style.color = colorLetrasDark;
    header.style.backgroundColor = colorPrincipalDark;
    header.style.color = colorLetrasDark;
    botonSpan.style.fontWeight="bold";
    botonSpan.style.color="#b60808ff";
    

    botones.forEach(boton=>{
        boton.style.backgroundColor=colorPrincipalDark
        boton.style.fontWeight="bold";
        boton.style.color=colorLetrasDark;
    });

    modal_productos.forEach(modal => {

      modal.style.backgroundColor = "rgba(23, 17, 104, 1)";

    });

  } else {
    // Light
    main.style.backgroundColor = "#fff";
    main.style.color = "#000000ff";
    main.style.fontWeight= "bold";
    h1.style.color = "#742020ff";
    header.style.backgroundColor = "#742020ff";
    header.style.color = "#fff";
    botonSpan.style.fontWeight="bold";
    

    botones.forEach(boton=>{
        boton.style.fontWeight="bold";
    });

    modal_productos.forEach(modal => {
      modal.style.backgroundColor = "#f3f3dcff";
    });
  }
}

function toggleDarkMode() {
  darkmode = !darkmode;
  aplicarModoOscuro();
  localStorage.setItem("darkmode", darkmode);
  return darkmode;
}