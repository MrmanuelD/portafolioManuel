const boton = document.getElementById("boton-cambiar");
const codigoColor = document.getElementById("codigo-color");

const botonReiniciar = document.getElementById("boton-reiniciar");



function reiniciarColor() {
    document.body.style.backgroundColor = "#ffffff";
    codigoColor.textContent = "#ffffff";
}

botonReiniciar.addEventListener("click", reiniciarColor);

function generarColorAleatorio() {
    const caracteres = "0123456789ABCDEF";
    let color = "#";
    for (let i = 0; i < 6; i++) {
        color += caracteres[Math.floor(Math.random() * 16)];
    }
    return color;
}


boton.addEventListener("click", () => {
    const colorAleatorio = generarColorAleatorio();
    document.body.style.backgroundColor = colorAleatorio;
     codigoColor.textContent = colorAleatorio;
});