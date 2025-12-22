"use strict";

class Noticias {
    #busqueda;
    #apiKey;
    #urlBase;

    constructor() {
        this.#busqueda = "MotoGP";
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
            .catch(error => {
                console.error("Error noticias (API agotada o fallo):", error);
            });
    }

    procesarInformacion(data) {
        $("main section:has(h3:contains('Noticias'))").remove();

        const noticias = data.data;
        const $seccion = $("<section></section>");
        $seccion.append("<h3>Últimas Noticias</h3>");

        noticias.forEach(noticia => {
            const $article = $("<article></article>");
            $article.append($("<h4></h4>").text(noticia.title));
            $article.append($("<p></p>").text(noticia.description));
            $article.append($("<p></p>").text(`Fuente: ${noticia.source}`));
            $article.append($("<a>Ver noticia</a>").attr({ href: noticia.url, target: "_blank" }));
            
            $seccion.append($article);
        });

        $("main").append($seccion);
    }
}

$(document).ready(function() {
    if ($("main").length) {
        const noticias = new Noticias();
        noticias.buscar();
    }
});