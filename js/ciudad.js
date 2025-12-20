"use strict";

class Ciudad {
    // Atributos privados
    #nombre;
    #pais;
    #gentilicio;
    #poblacion;
    #coordenadas;

    constructor(nombre, pais, gentilicio) {
        this.#nombre = nombre;
        this.#pais = pais;
        this.#gentilicio = gentilicio;
        this.#poblacion = null;
        this.#coordenadas = { latitud: null, longitud: null };
    }

    inicializarDatos(poblacion, latitud, longitud) {
        this.#poblacion = poblacion;
        this.#coordenadas.latitud = latitud;
        this.#coordenadas.longitud = longitud;
    }

    /* Muestra información general arriba del todo */
    mostrarInformacion() {
        const $seccion = $("<section></section>");
        $seccion.append(`<h3>Información General</h3>`);
        $seccion.append(`<p><strong>Ciudad:</strong> ${this.#nombre}</p>`);
        $seccion.append(`<p><strong>País:</strong> ${this.#pais}</p>`);
        $seccion.append(`<p><strong>Gentilicio:</strong> ${this.#gentilicio}</p>`);
        $seccion.append(`<p><strong>Población:</strong> ${this.#poblacion.toLocaleString()} habitantes</p>`);
        $seccion.append(`<p><strong>Coordenadas:</strong> [${this.#coordenadas.latitud}, ${this.#coordenadas.longitud}]</p>`);

        $("main").prepend($seccion);
    }

    /* ================= METEOROLOGÍA CARRERA ================= */
    getMeteorologiaCarrera() {
        // TRUCO: Usamos la fecha de HOY para que la API no dé error por ser 2025
        const fechaHoy = new Date().toISOString().split('T')[0];

        const url = `https://api.open-meteo.com/v1/forecast?latitude=${this.#coordenadas.latitud}&longitude=${this.#coordenadas.longitud}&hourly=temperature_2m,apparent_temperature,precipitation_probability,relative_humidity_2m,wind_speed_10m,wind_direction_10m&daily=sunrise,sunset&timezone=Europe%2FAmsterdam&start_date=${fechaHoy}&end_date=${fechaHoy}`;

        $.ajax({
            url: url,
            method: "GET",
            dataType: "json",
            success: (data) => {
                this.procesarJSONCarrera(data);
            },
            error: (error) => {
                // Si falla, buscamos la sección por la palabra 'carrera' y mostramos el error
                const $seccion = $("main section h3:contains('carrera')").parent();
                $seccion.find("p").remove(); // Borra el "Cargando datos..."
                $seccion.append("<p style='color:red'>Error: La API no responde.</p>");
            }
        });
    }

    procesarJSONCarrera(data) {
        // Buscamos la sección de la carrera
        const $seccion = $("main section h3:contains('carrera')").parent();
        
        // BORRAMOS el párrafo de "Cargando datos..."
        $seccion.find("p").remove();

        const horaIndex = 12; // Cogemos las 12:00h como referencia
        
        if (!data.hourly || !data.hourly.temperature_2m) {
            $seccion.append("<p>No hay datos disponibles.</p>");
            return;
        }

        const temp = data.hourly.temperature_2m[horaIndex];
        const humedad = data.hourly.relative_humidity_2m[horaIndex];
        const lluvia = data.hourly.precipitation_probability[horaIndex];
        const viento = data.hourly.wind_speed_10m[horaIndex];
        
        const amanecer = data.daily.sunrise[0].split("T")[1];
        const atardecer = data.daily.sunset[0].split("T")[1];

        // Creamos ARTICLE semántico (sin divs)
        const $articulo = $("<article></article>");
        $articulo.append(`<p><strong>Temperatura:</strong> ${temp}°C</p>`);
        $articulo.append(`<p><strong>Lluvia:</strong> ${lluvia}% | <strong>Humedad:</strong> ${humedad}%</p>`);
        $articulo.append(`<p><strong>Viento:</strong> ${viento} km/h</p>`);
        $articulo.append(`<p><strong>Sol:</strong> ⬆️ ${amanecer} | ⬇️ ${atardecer}</p>`);

        $seccion.append($articulo);
    }

    /* ================= METEOROLOGÍA ENTRENAMIENTOS ================= */
    getMeteorologiaEntrenos() {
        // Usamos fecha de HOY
        const fechaHoy = new Date().toISOString().split('T')[0];

        const url = `https://api.open-meteo.com/v1/forecast?latitude=${this.#coordenadas.latitud}&longitude=${this.#coordenadas.longitud}&hourly=temperature_2m,rain,wind_speed_10m,relative_humidity_2m&timezone=Europe%2FAmsterdam&start_date=${fechaHoy}&end_date=${fechaHoy}`;

        $.ajax({
            url: url,
            method: "GET",
            dataType: "json",
            success: (data) => {
                this.procesarJSONEntrenos(data);
            },
            error: (error) => {
                const $seccion = $("main section h3:contains('entrenamientos')").parent();
                $seccion.find("p").remove(); 
                $seccion.append("<p style='color:red'>Error al cargar entrenamientos.</p>");
            }
        });
    }

    procesarJSONEntrenos(data) {
        const $seccion = $("main section h3:contains('entrenamientos')").parent();
        $seccion.find("p").remove(); // Borra "Cargando datos..."

        const calcularMedia = (arr) => {
            if (!arr || arr.length === 0) return 0;
            const suma = arr.reduce((a, b) => a + b, 0);
            return (suma / arr.length).toFixed(2);
        };

        if (!data.hourly) return;

        const mediaTemp = calcularMedia(data.hourly.temperature_2m);
        const mediaLluvia = calcularMedia(data.hourly.rain);
        const mediaViento = calcularMedia(data.hourly.wind_speed_10m);
        const mediaHumedad = calcularMedia(data.hourly.relative_humidity_2m);

        const $lista = $("<ul></ul>");
        $lista.append(`<li><strong>Temp. Media:</strong> ${mediaTemp} °C</li>`);
        $lista.append(`<li><strong>Lluvia Media:</strong> ${mediaLluvia} mm</li>`);
        $lista.append(`<li><strong>Viento Medio:</strong> ${mediaViento} km/h</li>`);
        $lista.append(`<li><strong>Humedad Media:</strong> ${mediaHumedad} %</li>`);

        $seccion.append($lista);
    }
}

// ================= AUTO-EJECUCIÓN =================
$(document).ready(function() {
    // Comprobación segura del título
    if ($("h2:contains('Meteorología')").length > 0) {
        
        const assen = new Ciudad("Assen", "Países Bajos", "assenés");
        assen.inicializarDatos(67800, 52.958, 6.528);
        
        assen.mostrarInformacion();      
        assen.getMeteorologiaCarrera();  
        assen.getMeteorologiaEntrenos(); 
    }
});