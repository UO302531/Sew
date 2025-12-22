"use strict";

class Carrusel {
    #busqueda;
    #actual;
    #maximo;
    #fotosProcesadas;

    constructor(busqueda) {
        this.#busqueda = busqueda;
        this.#actual = 0;
        this.#maximo = 5; 
        this.#fotosProcesadas = [];
    }

    cargarFotos() {
        $.ajax({
            url: "https://www.flickr.com/services/feeds/photos_public.gne",
            dataType: "jsonp",
            jsonp: "jsoncallback",
            data: {
                tags: this.#busqueda,
                format: "json"
            },
            success: (datos) => {
                this.procesarDatos(datos);
            },
            error: () => {
                console.log("Error al cargar fotos de Flickr");
            }
        });
    }

    procesarDatos(datos) {
        var items = datos.items;
        
        for (var i = 0; i < this.#maximo; i++) {
            if (i >= items.length) break;

            var item = items[i];
            
            var urlBuena = item.media.m.replace("_m.jpg", "_z.jpg");

            this.#fotosProcesadas.push({
                titulo: item.title,
                url: urlBuena
            });
        }

        if (this.#fotosProcesadas.length > 0) {
            this.pintarPrimeraFoto();
            this.iniciarRotacion();
        }
    }

    pintarPrimeraFoto() {
        var foto = this.#fotosProcesadas[this.#actual];

        var $articulo = $("<article>");
        var $titulo = $("<h2>").text("Imágenes del circuito: " + this.#busqueda);
        var $imagen = $("<img>");

        $imagen.attr("src", foto.url);
        $imagen.attr("alt", foto.titulo);

        $articulo.append($titulo);
        $articulo.append($imagen);

        $("main").prepend($articulo);
    }

    iniciarRotacion() {
        setInterval(() => {
            this.pasarFoto();
        }, 3000);
    }

    pasarFoto() {
        this.#actual++;
        if (this.#actual >= this.#fotosProcesadas.length) {
            this.#actual = 0;
        }
        var siguienteFoto = this.#fotosProcesadas[this.#actual];
        $("main article img").attr("src", siguienteFoto.url)
                             .attr("alt", siguienteFoto.titulo);
    }
}

$(document).ready(function() {
    if ($("main").length > 0) {
        var miCarrusel = new Carrusel("Circuit Assen");
        miCarrusel.cargarFotos();
    }
});