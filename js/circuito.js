"use strict";

class Circuito {
    constructor() {
        this.comprobarApiFile();
    }

    comprobarApiFile() {
        // Tarea 2: Verificar soporte API File [cite: 52]
        if (!(window.File && window.FileReader && window.FileList && window.Blob)) {
            $("main").append("<p>¡Error! Este navegador no soporta el API File.</p>");
        }
    }

    leerArchivoHTML(files) {
        // Tarea 3: Lectura del archivo [cite: 61]
        const archivo = files[0];
        const lector = new FileReader();

        lector.onload = (evento) => {
            // Tarea 4: Mostrar contenido en el HTML [cite: 73]
            // Simplemente inyectamos el HTML que viene del archivo
            $("#contenedor-xml").html(evento.target.result);
        };

        lector.readAsText(archivo);
    }
}


class CargadorSVG {
    
    // Tarea 1: Método leerArchivoSVG [cite: 98]
    leerArchivoSVG(files) {
        const archivo = files[0];
        const lector = new FileReader();

        lector.onload = (evento) => {
            // Tarea 1: Insertar SVG (mostrar contenido) [cite: 98]
            $("#contenedor-svg").html(evento.target.result);
        };

        lector.readAsText(archivo);
    }
}

/* ==============================================
   EJERCICIO 3: Clase CargadorKML
   ============================================== */
class CargadorKML {
    #mapa;
    #token;

    constructor() {
        // Pega tu token de MapBox aquí
        this.#token = "pk.eyJ1IjoiZXZlLTEyMyIsImEiOiJjbWlxYzF3MGswbGZiM2NzY29ua3hsN2ExIn0.Wrj7EUjNr8EhHUnfocHSLA";
        this.#mapa = null;
    }

    initMapa() {
        // Tarea 5: Crear mapa dinámico sobre el div 
        mapboxgl.accessToken = this.#token;
        
        // Contenedor 'mapa' (el div del HTML)
        this.#mapa = new mapboxgl.Map({
            container: 'mapa',
            style: 'mapbox://styles/mapbox/streets-v11',
            center: [6.528, 52.958], // Coordenadas iniciales (Assen)
            zoom: 12
        });
        
        this.#mapa.addControl(new mapboxgl.NavigationControl());
    }

    // Tarea 4: Método leerArchivoKML [cite: 161]
    leerArchivoKML(files) {
        const archivo = files[0];
        const lector = new FileReader();

        lector.onload = (evento) => {
            // Procesar XML/KML
            this.procesarKML(evento.target.result);
        };

        lector.readAsText(archivo);
    }

    procesarKML(xmlTexto) {
        // Extraer coordenadas (Tarea 4) [cite: 162]
        const parser = new DOMParser();
        const xmlDoc = parser.parseFromString(xmlTexto, "text/xml");
        const coordenadasTag = xmlDoc.getElementsByTagName("coordinates")[0];
        
        if (coordenadasTag) {
            const coordenadasRaw = coordenadasTag.childNodes[0].nodeValue.trim();
            const puntos = coordenadasRaw.split(/\s+/).map(punto => {
                const [lon, lat] = punto.split(",");
                return [parseFloat(lon), parseFloat(lat)];
            });

            // Tarea 5: Llamada a insertarCapaKML [cite: 157]
            this.insertarCapaKML(puntos);
        }
    }

    insertarCapaKML(coordenadas) {
        if (!this.#mapa) return;

        // Tarea 5: Fijar punto origen [cite: 182]
        this.#mapa.setCenter(coordenadas[0]);
        new mapboxgl.Marker({ color: 'red' })
            .setLngLat(coordenadas[0])
            .addTo(this.#mapa);

        // Tarea 5: Representar tramos con poli-línea [cite: 184]
        const agregarLinea = () => {
            if (this.#mapa.getSource('ruta')) {
                this.#mapa.removeLayer('ruta');
                this.#mapa.removeSource('ruta');
            }

            this.#mapa.addSource('ruta', {
                'type': 'geojson',
                'data': {
                    'type': 'Feature',
                    'properties': {},
                    'geometry': {
                        'type': 'LineString',
                        'coordinates': coordenadas
                    }
                }
            });

            this.#mapa.addLayer({
                'id': 'ruta',
                'type': 'line',
                'source': 'ruta',
                'layout': { 'line-join': 'round', 'line-cap': 'round' },
                'paint': { 'line-color': '#FF0000', 'line-width': 5 }
            });
        };

        if (this.#mapa.loaded()) {
            agregarLinea();
        } else {
            this.#mapa.on('load', agregarLinea);
        }
    }
}


$(document).ready(function() {
    
    // Instanciar Ejercicio 1
    if ($("#archivoXML").length) {
        const circuito = new Circuito();
        $("#archivoXML").on("change", function(evt) {
            circuito.leerArchivoHTML(this.files);
        });
    }

    // Instanciar Ejercicio 2
    if ($("#archivoSVG").length) {
        const cargadorSVG = new CargadorSVG();
        $("#archivoSVG").on("change", function(evt) {
            cargadorSVG.leerArchivoSVG(this.files);
        });
    }

    // Instanciar Ejercicio 3
    if ($("#mapa").length) {
        const cargadorKML = new CargadorKML();
        cargadorKML.initMapa();

        $("#archivoKML").on("change", function(evt) {
            cargadorKML.leerArchivoKML(this.files);
        });
    }
});