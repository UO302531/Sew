"use strict";

class Carrusel {
    #busqueda;
    #actual;
    #maximo;
    #fotosProcesadas;

    constructor(busqueda) {
        this.#busqueda = busqueda;
        this.#actual = 0;
        this.#maximo = 5; // Requisito: 5 fotos
        this.#fotosProcesadas = [];
    }

    getFotografias() {
        const url = "https://www.flickr.com/services/feeds/photos_public.gne";
        return $.ajax({
            url: url,
            method: "GET",
            dataType: "jsonp",
            jsonp: "jsoncallback",
            data: { tags: this.#busqueda, format: "json" }
        }).then(data => data.items)
          .catch(error => { console.error(error); return []; });
    }

    procesarJSONFotografias(items) {
        this.#fotosProcesadas = items.slice(0, this.#maximo).map(item => ({
            titulo: item.title,
            url: item.media.m
        }));
    }

    mostrarFotografias() {
        if (this.#fotosProcesadas.length === 0) return;
        const foto = this.#fotosProcesadas[this.#actual];

        const $article = $("<article></article>");
        const $h2 = $(`<h2>Imágenes del circuito de ${this.#busqueda}</h2>`);
        const $img = $(`<img>`).attr({ src: foto.url, alt: foto.titulo });

        $article.append($h2, $img);
        $("main").prepend($article);

        setInterval(this.cambiarFotografia.bind(this), 3000);
    }

    cambiarFotografia() {
        if (this.#fotosProcesadas.length === 0) return;
        this.#actual = (this.#actual + 1) % this.#fotosProcesadas.length;
        const foto = this.#fotosProcesadas[this.#actual];
        $("main article img").attr({ src: foto.url, alt: foto.titulo });
    }
}


$(document).ready(function() {
    // Verificamos si existe la etiqueta main para evitar errores en otras páginas
    if ($("main").length) {
        const carrusel = new Carrusel("Circuit Assen"); 
        carrusel.getFotografias().then(items => {
            if (items && items.length > 0) {
                carrusel.procesarJSONFotografias(items);
                carrusel.mostrarFotografias();
            }
        });
    }
});