"use strict";

class Cronometro {
  // Atributos privados
  #tiempo;
  #inicio;
  #corriendo;
  #parrafo;

  constructor(selectorParrafo) {
    this.#tiempo = 0;
    this.#inicio = null;
    this.#corriendo = null;
    this.#parrafo = document.querySelector(selectorParrafo);
  }

  arrancar() {
    if (this.#corriendo) return; // Evitar múltiples intervalos

    try {
      this.#inicio = Temporal.Now.instant();
    } catch (error) {
      this.#inicio = new Date();
    }

    this.#corriendo = setInterval(() => this.#actualizar(), 100);
  }

  #actualizar() {
    let ahora;
    try {
      ahora = Temporal.Now.instant();
      this.#tiempo = ahora.epochMilliseconds - this.#inicio.epochMilliseconds;
    } catch (error) {
      ahora = new Date();
      this.#tiempo = ahora.getTime() - this.#inicio.getTime();
    }
    this.#mostrar();
  }

  #mostrar() {
    const minutos = parseInt(this.#tiempo / 60000);
    const segundos = parseInt((this.#tiempo % 60000) / 1000);
    const decimas = parseInt((this.#tiempo % 1000) / 100);

    const mm = String(minutos).padStart(2, "0");
    const ss = String(segundos).padStart(2, "0");

    const texto = `${mm}:${ss}.${decimas}`;

    if (this.#parrafo) {
      this.#parrafo.textContent = texto;
    }
  }

  parar() {
    clearInterval(this.#corriendo);
    this.#corriendo = null;
  }

  reiniciar() {
    clearInterval(this.#corriendo);
    this.#corriendo = null;
    this.#tiempo = 0;
    this.#mostrar();
  }

  // Método público para enlazar los botones desde dentro de la clase
  inicializarBotones(selectorBotones) {
    const botones = document.querySelectorAll(selectorBotones);
    if (botones.length >= 3) {
      botones[0].addEventListener("click", () => this.arrancar());
      botones[1].addEventListener("click", () => this.parar());
      botones[2].addEventListener("click", () => this.reiniciar());
    }
  }
}


document.addEventListener("DOMContentLoaded", () => {
  const crono = new Cronometro("main p");
  crono.inicializarBotones("main button");
});
