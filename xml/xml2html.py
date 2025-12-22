import xml.etree.ElementTree as ET
from pathlib import Path

# ---------------------------
# Configuración de rutas
# ---------------------------
BASE_DIR = Path(__file__).resolve().parent
XML_FILE = BASE_DIR / "circuitoEsquema.xml"
# En el servidor estará en xml/InfoCircuito.html
OUTPUT_FILE = BASE_DIR / "InfoCircuito.html" 

CIRCUITO_PATH = "multimedia/grada_circuito.jpg"
META_PATH = "multimedia/meta_circuito.jpg"
PANORAMA_PATH = "multimedia/panorama.jpg"
ENTREVISTA_PATH = "multimedia/entrevista_circuito.mp4"
VUELTA_PATH = "multimedia/vuelta_circuito.mp4"


class HtmlBuilder:
    def __init__(self, filename):
        self.filename = filename
        self.content = []

    # Sin DOCTYPE/HTML/HEAD/BODY para ser un fragmento válido
    def start_document(self):
        pass

    def add_section(self, html_content):
        self.content.append(html_content + "\n")

    def end_document(self):
        pass

    def save(self):
        with open(self.filename, "w", encoding="utf-8") as f:
            f.write("".join(self.content))


def get_xpath(root, path, ns):
    element = root.find(path, ns)
    if element is not None and element.text is not None:
        return element.text.strip()
    return "Desconocido"

# ---------------------------
# Procesamiento del XML
# ---------------------------
try:
    tree = ET.parse(XML_FILE)
    root = tree.getroot()
except FileNotFoundError:
    print(f"Error: No se encuentra el archivo {XML_FILE}")
    exit()

ns = {'u': 'http://www.uniovi.es'}

html = HtmlBuilder(OUTPUT_FILE)
html.start_document()

# 1. Nombre
nombre = get_xpath(root, "./u:nombre", ns)
html.add_section(f"""
<section>
    <h2>{nombre}</h2>
</section>
""")

# 2. Dimensiones
longitud = get_xpath(root, "./u:dimensiones/u:longitud", ns)
anchura = get_xpath(root, "./u:dimensiones/u:anchura", ns)

html.add_section(f"""
<section>
    <h3>Dimensiones</h3>
    <p>Longitud: {longitud} m</p>
    <p>Anchura: {anchura} m</p>
</section>
""")

# 3. Datos de la carrera
# ELIMINADOS LOS ID Y HEADERS para cumplir con "no ids"
fecha = get_xpath(root, "./u:fecha_carrera", ns)
hora = get_xpath(root, "./u:hora_inicio", ns)
vueltas = get_xpath(root, "./u:numero_vueltas", ns)
localidad = get_xpath(root, "./u:localidad", ns)
pais = get_xpath(root, "./u:pais", ns)
patrocinador = get_xpath(root, "./u:patrocinador", ns)

html.add_section(f"""
<section>
    <h3>Datos de la carrera</h3>
    <table>
        <tbody>
            <tr>
                <th>Fecha</th>
                <td>{fecha}</td>
            </tr>
            <tr>
                <th>Hora</th>
                <td>{hora}</td>
            </tr>
            <tr>
                <th>Vueltas</th>
                <td>{vueltas}</td>
            </tr>
            <tr>
                <th>Localidad</th>
                <td>{localidad}</td>
            </tr>
            <tr>
                <th>País</th>
                <td>{pais}</td>
            </tr>
            <tr>
                <th>Patrocinador</th>
                <td>{patrocinador}</td>
            </tr>
        </tbody>
    </table>
</section>
""")

# 4. Referencias
referencias_elems = root.findall("./u:referencias/u:referencia", ns)
if referencias_elems:
    lista_html = "<ul>"
    for ref in referencias_elems:
        url = ref.text.strip()
        lista_html += f"<li><a href='{url}' target='_blank' rel='noopener' title='Abre en nueva pestaña: {url}'>Referencia externa</a></li>"
    lista_html += "</ul>"
    
    html.add_section(f"""
<section>
    <h3>Referencias</h3>
    {lista_html}
</section>
""")

# 5. Galería de Fotos
# CAMBIO: Eliminada la etiqueta interna <section> o <div>. Las figuras van directas.
html.add_section(f"""
<section>
    <h3>Galería de Fotos</h3>
    <figure>
        <img src='{CIRCUITO_PATH}' alt='Vista de la grada llena de espectadores' />
        <figcaption>Grada del circuito</figcaption>
    </figure>
    <figure>
        <img src='{META_PATH}' alt='Vista de la recta de meta desde la pista' />
        <figcaption>Recta de meta</figcaption>
    </figure>
    <figure>
        <img src='{PANORAMA_PATH}' alt='Vista panorámica de todo el circuito' />
        <figcaption>Panorama del circuito</figcaption>
    </figure>
</section>
""")

# 6. Galería de Vídeos
# CAMBIO: Eliminada la etiqueta interna.
html.add_section(f"""
<section>
    <h3>Galería de Vídeos</h3>
    <figure>
        <video controls preload="metadata">
            <source src='{VUELTA_PATH}' type='video/mp4' />
            Tu navegador no soporta la reproducción de video.
        </video>
        <figcaption>Vuelta completa al circuito</figcaption>
    </figure>
    <figure>
        <video controls preload="metadata">
            <source src='{ENTREVISTA_PATH}' type='video/mp4' />
            Tu navegador no soporta la reproducción de video.
        </video>
        <figcaption>Entrevista en el circuito</figcaption>
    </figure>
</section>
""")

# 7. Ganador
ganador_nom = get_xpath(root, "./u:ganador/u:nombre", ns)
ganador_time = get_xpath(root, "./u:ganador/u:tiempo", ns)

html.add_section(f"""
<section>
    <h3>Ganador</h3>
    <p>{ganador_nom} con un tiempo de {ganador_time}</p>
</section>
""")

# 8. Clasificación Mundial
pilotos_elems = root.findall("./u:clasificacion_mundial/u:piloto", ns)

if pilotos_elems:
    filas_html = ""
    for piloto in pilotos_elems:
        nombre_p = get_xpath(piloto, "./u:nombre", ns)
        posicion_p = get_xpath(piloto, "./u:posicion", ns)
        
        filas_html += f"<tr><td>{posicion_p}</td><td>{nombre_p}</td></tr>"

    html.add_section(f"""
<section>
    <h3>Clasificación Mundial</h3>
    <table>
        <thead>
            <tr>
                <th scope="col">Posición</th>
                <th scope="col">Piloto</th>
            </tr>
        </thead>
        <tbody>
            {filas_html}
        </tbody>
    </table>
</section>
""")

html.end_document()
html.save()

print(f"✅ Archivo '{OUTPUT_FILE.name}' generado correctamente (Sin divs, ids, ni sections anidadas).")