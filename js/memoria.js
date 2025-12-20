"use strict";

class Memoria {
  // Atributos privados
  #tablero_bloqueado;
  #primera_carta;
  #segunda_carta;
  #cronometro;

  constructor() {
    this.#tablero_bloqueado = true;  // el tablero está bloqueado al inicio
    this.#primera_carta = null;
    this.#segunda_carta = null;

    this.barajarCartas();

    this.#tablero_bloqueado = false;

    this.#cronometro = new Cronometro("main p");
    this.#cronometro.arrancar();
  }

  // Métodos públicos (se mantienen exactamente como en tu versión)
  voltearCarta(carta) {
    if (
      this.#tablero_bloqueado ||
      carta.getAttribute("data-estado") === "volteada" ||
      carta.getAttribute("data-estado") === "revelada"
    ) {
      return;
    }

    carta.setAttribute("data-estado", "volteada");

    if (!this.#primera_carta) {
      this.#primera_carta = carta;
      return;
    }

    this.#segunda_carta = carta;
    this.comprobarPareja();
  }

  comprobarPareja() {
    this.#tablero_bloqueado = true;
  
    const img1 = this.#primera_carta.querySelector("img");
    const img2 = this.#segunda_carta.querySelector("img");
  
    if (img1.getAttribute("src") === img2.getAttribute("src")) {
      this.deshabilitarCartas();
    } else {
      this.cubrirCartas();
    }
  }

  deshabilitarCartas() {
    this.#primera_carta.setAttribute("data-estado", "revelada");
    this.#segunda_carta.setAttribute("data-estado", "revelada");
  
    this.reiniciarAtributos();
  
    this.comprobarJuego();
  }

  cubrirCartas() {
    setTimeout(() => {
      this.#primera_carta.removeAttribute("data-estado");
      this.#segunda_carta.removeAttribute("data-estado");
  
      this.reiniciarAtributos();
    }, 1500);
  }

  reiniciarAtributos() {
    this.#primera_carta = null;
    this.#segunda_carta = null;
    this.#tablero_bloqueado = false;
  }
  
  comprobarJuego() {
    const cartas = document.querySelectorAll("main article");
    let todasReveladas = true;

    for (let i = 0; i < cartas.length; i++) {
      if (cartas[i].getAttribute("data-estado") != "revelada") {
        todasReveladas = false;
      }
    }
  
    if (todasReveladas) {
      alert("¡El juego ha terminado!");
      this.#cronometro.parar();
    }
  }
  
  barajarCartas() {
    var main = document.querySelector("main");
    var elementos = main.children;
    var cartas = [];

    for (var i = 0; i < elementos.length; i++) {
      if (elementos[i].tagName.toLowerCase() === "article") {
        cartas.push(elementos[i]);
      }
    }

    for (var i = 0; i < cartas.length; i++) {
      var indiceAleatorio = Math.floor(Math.random() * cartas.length);
      var temp = cartas[i];
      cartas[i] = cartas[indiceAleatorio];
      cartas[indiceAleatorio] = temp;
    }

    for (var i = 0; i < cartas.length; i++) {
      main.appendChild(cartas[i]);
    }

    this.#tablero_bloqueado = false;
  }
}

// Inicialización estricta: el objeto gestiona todo internamente
document.addEventListener("DOMContentLoaded", () => {
  const juegoMemoria = new Memoria();

  const cartas = document.querySelectorAll("main article");
  cartas.forEach(carta => {
    carta.addEventListener("click", () => juegoMemoria.voltearCarta(carta));
  });
});
