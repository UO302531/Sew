"use strict";

class Ciudad {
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

    getMeteorologiaCarrera() {
        const fechaCarrera = "2025-06-29"; 
        const url = `https://archive-api.open-meteo.com/v1/archive?latitude=${this.#coordenadas.latitud}&longitude=${this.#coordenadas.longitud}&start_date=${fechaCarrera}&end_date=${fechaCarrera}&hourly=temperature_2m,relative_humidity_2m,precipitation,wind_speed_10m&daily=sunrise,sunset&timezone=Europe%2FAmsterdam`;

        $.ajax({
            url: url,
            method: "GET",
            dataType: "json",
            success: (data) => {
                this.procesarJSONCarrera(data);
            },
            error: (error) => {
                const $seccion = $("main section h3:contains('carrera')").parent();
                $seccion.find("p").remove();
                $seccion.append("<p>Error: No se pudieron cargar los datos.</p>");
            }
        });
    }

    procesarJSONCarrera(data) {
        const $seccion = $("main section h3:contains('carrera')").parent();
        $seccion.find("p").remove();

        const horaIndex = 14; // 14:00h
        
        if (!data.hourly || !data.hourly.temperature_2m) {
            $seccion.append("<p>No hay datos disponibles.</p>");
            return;
        }

        const temp = data.hourly.temperature_2m[horaIndex];
        const humedad = data.hourly.relative_humidity_2m[horaIndex];
        const lluvia = data.hourly.precipitation[horaIndex];
        const viento = data.hourly.wind_speed_10m[horaIndex];
        
        const amanecer = data.daily.sunrise[0].split("T")[1];
        const atardecer = data.daily.sunset[0].split("T")[1];

        const $articulo = $("<article></article>");
        $articulo.append(`<h4>Datos Meteorológicos</h4>`);
        $articulo.append(`<p><strong>Fecha:</strong> Domingo, 29 de Junio de 2025 - 14:00h</p>`);
        $articulo.append(`<p><strong>Temperatura:</strong> ${temp}°C</p>`);
        $articulo.append(`<p><strong>Lluvia:</strong> ${lluvia} mm | <strong>Humedad:</strong> ${humedad}%</p>`);
        $articulo.append(`<p><strong>Viento:</strong> ${viento} km/h</p>`);
        $articulo.append(`<p><strong>Sol:</strong>  ${amanecer} |  ${atardecer}</p>`);

        $seccion.append($articulo);
    }

    getMeteorologiaEntrenos() {
        const fechaInicio = "2025-06-26";
        const fechaFin = "2025-06-28";

        const url = `https://archive-api.open-meteo.com/v1/archive?latitude=${this.#coordenadas.latitud}&longitude=${this.#coordenadas.longitud}&start_date=${fechaInicio}&end_date=${fechaFin}&hourly=temperature_2m,rain,wind_speed_10m,relative_humidity_2m&timezone=Europe%2FAmsterdam`;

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
                $seccion.append("<p>Error al cargar entrenamientos.</p>");
            }
        });
    }

    procesarJSONEntrenos(data) {
        const $seccion = $("main section h3:contains('entrenamientos')").parent();
        $seccion.find("p").remove();

        if (!data.hourly) return;

        const calcularMedia = (arr) => {
            if (!arr || arr.length === 0) return 0;
            const suma = arr.reduce((a, b) => a + b, 0);
            return (suma / arr.length).toFixed(1);
        };

        const diasSemana = ["Jueves 26 de Junio", "Viernes 27 de Junio", "Sábado 28 de Junio"];

        for (let i = 0; i < 3; i++) {
            const inicio = i * 24;
            const fin = inicio + 24;

            const tempsDia = data.hourly.temperature_2m.slice(inicio, fin);
            const lluviaDia = data.hourly.rain.slice(inicio, fin);
            const vientoDia = data.hourly.wind_speed_10m.slice(inicio, fin);
            const humedadDia = data.hourly.relative_humidity_2m.slice(inicio, fin);

            const mediaT = calcularMedia(tempsDia);
            const mediaL = calcularMedia(lluviaDia);
            const mediaV = calcularMedia(vientoDia);
            const mediaH = calcularMedia(humedadDia);

            const $articulo = $("<article></article>");
            
            $articulo.append(`<h4>${diasSemana[i]}</h4>`);
            $articulo.append(`<p><strong>Temp. Media:</strong> ${mediaT} °C</p>`);
            $articulo.append(`<p><strong>Lluvia Media:</strong> ${mediaL} mm</p>`);
            $articulo.append(`<p><strong>Viento Medio:</strong> ${mediaV} km/h</p>`);
            $articulo.append(`<p><strong>Humedad Media:</strong> ${mediaH} %</p>`);

            $seccion.append($articulo);
        }
    }
}

$(document).ready(function() {
    if ($("h2:contains('Meteorología')").length > 0) {
        const assen = new Ciudad("Assen", "Países Bajos", "assenés");
        assen.inicializarDatos(67800, 52.958, 6.528);
        
        assen.mostrarInformacion();      
        assen.getMeteorologiaCarrera();  
        assen.getMeteorologiaEntrenos(); 
    }
});