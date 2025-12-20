#!/usr/bin/env python3
# -*- coding: utf-8 -*-

"""
xml2html.py
Genera /xml/InfoCircuito.html a partir de /xml/circuitoEsquema.xml
Cumple:
 - Sin estilos inline ni <div>
 - Enlaza correctamente /estilo/estilo.css
 - Imágenes y vídeos desde /multimedia/
 - No incluye punto de origen ni tramos
"""

import xml.etree.ElementTree as ET
from pathlib import Path

# ---------------------------
# Configuración de rutas
# ---------------------------
BASE_DIR = Path(__file__).resolve().parent
XML_FILE = BASE_DIR / "circuitoEsquema.xml"
OUTPUT_FILE = BASE_DIR / "InfoCircuito.html"

# Enlace relativo a las carpetas externas
CSS_PATH = "../estilo/estilo.css"

# Variables individuales para imágenes y vídeos
CIRCUITO_PATH = "../multimedia/grada_circuito.jpg"
META_PATH = "../multimedia/meta_circuito.jpg"
PANORAMA_PATH = "../multimedia/panorama.jpg"

ENTREVISTA_PATH = "../multimedia/entrevista_circuito.mp4"
VUELTA_PATH = "../multimedia/vuelta_circuito.mp4"


class Html:
    """Clase auxiliar para generar el HTML."""
    def __init__(self, filename):
        self.filename = filename
        self.sections = []

    def header(self, title="Información del Circuito"):
        return f"""<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{title}</title>
    <link rel="stylesheet" href="{CSS_PATH}">
</head>
<body>
    <header>
        <h1>{title}</h1>
    </header>
"""

    def footer(self):
        return """    <footer>
        <p>2025 MotoGP Desktop - Universidad de Oviedo</p>
    </footer>
</body>
</html>
"""

    def add(self, content):
        self.sections.append(content + "\n")

    def save(self):
        with open(self.filename, "w", encoding="utf-8") as f:
            f.write(self.header())
            for section in self.sections:
                f.write(section)
            f.write(self.footer())


# ---------------------------
# Procesamiento del XML
# ---------------------------
tree = ET.parse(XML_FILE)
root = tree.getroot()
ns = {'u': 'http://www.uniovi.es'}

html = Html(OUTPUT_FILE)

# Nombre del circuito
nombre = root.findtext("u:nombre", namespaces=ns)
html.add(f"<section>\n  <h2> {nombre}</h2>\n</section>")

# Dimensiones
longitud = root.findtext("u:dimensiones/u:longitud", namespaces=ns)
anchura = root.findtext("u:dimensiones/u:anchura", namespaces=ns)
html.add(f"""
<section>
  <h3>Dimensiones</h3>
  <p>Longitud: <strong>{longitud} m</strong></p>
  <p>Anchura: <strong>{anchura} m</strong></p>
</section>
""")

# Información de la carrera
fecha = root.findtext("u:fecha_carrera", namespaces=ns)
hora = root.findtext("u:hora_inicio", namespaces=ns)
vueltas = root.findtext("u:numero_vueltas", namespaces=ns)
localidad = root.findtext("u:localidad", namespaces=ns)
pais = root.findtext("u:pais", namespaces=ns)
patrocinador = root.findtext("u:patrocinador", namespaces=ns)

html.add(f"""
<section>
  <h3>Datos de la carrera</h3>
  <table>
    <thead>
      <tr>
        <th id="th-fecha" scope="row">Fecha</th><th id="th-hora" scope="row">Hora</th><th id="th-vueltas" scope="row">Vueltas</th><th id="th-localidad" scope="row">Localidad</th><th id="th-pais" scope="row">País</th><th id="th-patrocinador" scope="row">Patrocinador</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td headers="th-fecha">{fecha}</td><td headers="th-hora">{hora}</td><td headers="th-vueltas">{vueltas}</td><td headers="th-localidad">{localidad}</td><td headers="th-pais">{pais}</td><td headers="th-patrocinador">{patrocinador}</td>
      </tr>
    </tbody>
  </table>
</section>
""")

# Referencias
referencias = root.findall("u:referencias/u:referencia", ns)
if referencias:
    html.add("<section>\n  <h3>Referencias</h3>\n  <ul>")
    for ref in referencias:
        url = ref.text.strip()
        html.add(f"    <li><a href='{url}' target='_blank' rel='noopener'>{url}</a></li>")
    html.add("  </ul>\n</section>")

# Galería de fotos (usando variables individuales)
html.add("<section>\n  <h3>Galería de Fotos</h3>\n  <section>")
html.add(f"    <figure><img src='{CIRCUITO_PATH}' alt='Panorama de la grada'><figcaption>Grada del circuito</figcaption></figure>")
html.add(f"    <figure><img src='{META_PATH}' alt='Recta de meta'><figcaption>Recta de meta</figcaption></figure>")
html.add(f"    <figure><img src='{PANORAMA_PATH}' alt='Panorama general'><figcaption>Panorama del circuito</figcaption></figure>")
html.add("  </section>\n</section>")

# Galería de vídeos (usando variables individuales)
html.add("<section>\n  <h3>Galería de Vídeos</h3>\n  <section>")
html.add(f"""
    <figure>
      <video controls>
        <source src='{VUELTA_PATH}' type='video/mp4'>
        Tu navegador no soporta la reproducción de video.
      </video>
      <figcaption>Vuelta completa al circuito</figcaption>
    </figure>
""")
html.add(f"""
    <figure>
      <video controls>
        <source src='{ENTREVISTA_PATH}' type='video/mp4'>
        Tu navegador no soporta la reproducción de video.
      </video>
      <figcaption>Entrevista en el circuito</figcaption>
    </figure>
""")
html.add("  </section>\n</section>")

# Ganador
ganador = root.findtext("u:ganador/u:nombre", namespaces=ns)
tiempo = root.findtext("u:ganador/u:tiempo", namespaces=ns)
html.add(f"""
<section>
  <h3>Ganador</h3>
  <p><strong>{ganador}</strong> con un tiempo de <strong>{tiempo}</strong></p>
</section>
""")

# Clasificación mundial
pilotos = root.findall("u:clasificacion_mundial/u:piloto", ns)
if pilotos:
    html.add("""
<section>
  <h3>Clasificación Mundial</h3>
  <table>
    <thead>
      <tr><th>Posición</th><th>Piloto</th></tr>
    </thead>
    <tbody>
""")
    for piloto in pilotos:
        nombre_piloto = piloto.findtext("u:nombre", namespaces=ns)
        posicion = piloto.findtext("u:posicion", namespaces=ns)
        html.add(f"      <tr><td>{posicion}</td><td>{nombre_piloto}</td></tr>")
    html.add("    </tbody>\n  </table>\n</section>")

# Guardar HTML final
html.save()
print("✅ Archivo 'InfoCircuito.html' generado correctamente en /xml/")
