"use strict";

class Noticias {
    // Atributos privados
    #busqueda;
    #apiKey;
    #urlBase;

    constructor() {
        this.#busqueda = "MotoGP";
        // RECUERDA: Sustituye esto con tu clave real de TheNewsAPI
        this.#apiKey = "W8GBsiw7FsLrvMYGFgCuJYB0xsBBW6LU8xUGtjwq";
        this.#urlBase = "https://api.thenewsapi.com/v1/news/all";
    }

    buscar() {
        const url = `${this.#urlBase}?api_token=${this.#apiKey}&search=${encodeURIComponent(this.#busqueda)}&language=es&limit=3`;

        fetch(url)
            .then(response => {
                if (!response.ok) throw new Error(response.status);
                return response.json();
            })
            .then(data => this.procesarInformacion(data))
            .catch(error => console.error("Error noticias:", error));
    }

    procesarInformacion(data) {
        const noticias = data.data;
        const $seccion = $("<section id='noticias-motogp'><h3>Últimas Noticias</h3></section>");

        noticias.forEach(noticia => {
            const $article = $("<article class='noticia'></article>");
            $article.append($("<h4></h4>").text(noticia.title));
            $article.append($("<p></p>").text(noticia.description));
            $article.append($("<p class='fuente'></p>").text(`Fuente: ${noticia.source}`));
            $article.append($("<a>Ver noticia</a>").attr({ href: noticia.url, target: "_blank" }));
            
            $seccion.append($article);
        });

        $("main").append($seccion);
    }
}

$(document).ready(function() {
    // Comprobamos si estamos en la página correcta buscando si existe main
    if ($("main").length) {
        const noticias = new Noticias();
        noticias.buscar();
    }
});