"use strict";

class Circuito {
    constructor() {
        if ($("h3:contains('Datos del circuito')").length > 0) {
            this.cargarInfo();
        }
    }

    cargarInfo() {
        fetch("xml/InfoCircuito.html")
            .then(response => response.text())
            .then(datos => {
                $("h3:contains('Datos del circuito')").after(datos);
                $("main img").css("width", "100%");
            })
            .catch(error => {
                console.log("No se pudo cargar la info externa");
            });
    }
}

class CargadorArchivos {
    constructor() {
        var inputSVG = document.getElementById("archivoSVG");
        if (inputSVG) {
            inputSVG.onchange = (e) => {
                this.procesarSVG(e.target.files[0]);
            };
        }

        var inputKML = document.getElementById("archivoKML");
        if (inputKML) {
            inputKML.onchange = (e) => {
                this.procesarKML(e.target.files[0]);
            };
        }
        
        this.tokenMapbox = "pk.eyJ1IjoiZXZlLTEyMyIsImEiOiJjbWlxYzF3MGswbGZiM2NzY29ua3hsN2ExIn0.Wrj7EUjNr8EhHUnfocHSLA";
        this.mapa = null;
    }

    procesarSVG(archivo) {       
        var lector = new FileReader();
        lector.onload = (e) => {
            var zonaDibujo = $("#archivoSVG").siblings("figure");
            
            zonaDibujo.html(e.target.result);
            
            zonaDibujo.css("display", "block"); 
            zonaDibujo.find("svg").attr("width", "100%");
        };
        lector.readAsText(archivo);
    }

    procesarKML(archivo) {
        var lector = new FileReader();
        lector.onload = (e) => {
            var xmlContent = e.target.result;
            
            var parser = new DOMParser();
            var xmlDoc = parser.parseFromString(xmlContent, "text/xml");
            
            var coordenadasTag = xmlDoc.getElementsByTagName("coordinates")[0];
            
            if (coordenadasTag) {
                var textoCoordenadas = coordenadasTag.textContent.trim();
                var lineas = textoCoordenadas.split(/\s+/);
                var puntosMapa = [];

                for (var i = 0; i < lineas.length; i++) {
                    var partes = lineas[i].split(",");
                    puntosMapa.push([parseFloat(partes[0]), parseFloat(partes[1])]);
                }

                if (puntosMapa.length > 0) {
                    this.dibujarMapa(puntosMapa);
                }
            }
        };
        lector.readAsText(archivo);
    }

    dibujarMapa(puntos) {
        var contenedor = document.getElementById("mapa");
        
        contenedor.style.display = "block";
        contenedor.style.height = "400px";
        contenedor.style.width = "100%";

        mapboxgl.accessToken = this.tokenMapbox;

        if (this.mapa) {
            this.mapa.remove();
        }

        this.mapa = new mapboxgl.Map({
            container: 'mapa',
            style: 'mapbox://styles/mapbox/streets-v11',
            center: puntos[0],
            zoom: 14
        });

        this.mapa.addControl(new mapboxgl.NavigationControl());

        this.mapa.on('load', () => {
            this.mapa.addSource('ruta', {
                'type': 'geojson',
                'data': {
                    'type': 'Feature',
                    'properties': {},
                    'geometry': {
                        'type': 'LineString',
                        'coordinates': puntos
                    }
                }
            });

            this.mapa.addLayer({
                'id': 'ruta',
                'type': 'line',
                'source': 'ruta',
                'layout': {
                    'line-join': 'round',
                    'line-cap': 'round'
                },
                'paint': {
                    'line-color': 'red',
                    'line-width': 3
                }
            });

            var bounds = new mapboxgl.LngLatBounds();
            puntos.forEach(p => bounds.extend(p));
            this.mapa.fitBounds(bounds, { padding: 40 });
        });
    }
}

$(document).ready(function() {
    new Circuito();
    new CargadorArchivos();
});