import xml.etree.ElementTree as ET

class Kml:
    """
    Clase para generar archivos KML de forma estructurada.
    """
    def __init__(self, filename):
        self.filename = filename
        self.content = []

    def add(self, text):
        """Añade texto al contenido interno"""
        self.content.append(text + "\n")

    def write_header(self, nombre_documento):
        """Escribe la cabecera del KML"""
        self.add('<?xml version="1.0" encoding="UTF-8"?>')
        self.add('<kml xmlns="http://www.opengis.net/kml/2.2">')
        self.add('<Document>')
        self.add(f'    <name>{nombre_documento}</name>')
    
    def write_style(self):
        """Define el estilo de la línea (rojo)"""
        self.add('    <Style id="redLine">')
        self.add('      <LineStyle>')
        self.add('        <color>ff0000ff</color>') # Rojo en formato KML (aabbggrr)
        self.add('        <width>4</width>')
        self.add('      </LineStyle>')
        self.add('    </Style>')

    def write_placemark(self, nombre, coordenadas):
        """Escribe el Placemark con el LineString"""
        self.add('    <Placemark>')
        self.add(f'      <name>{nombre}</name>')
        self.add('      <styleUrl>#redLine</styleUrl>')
        self.add('      <LineString>')
        self.add('        <tessellate>1</tessellate>')
        self.add('        <altitudeMode>absolute</altitudeMode>')
        self.add('        <coordinates>')
        
        # Añadir todas las coordenadas formateadas
        for coord in coordenadas:
            self.add(f'          {coord}')
            
        self.add('        </coordinates>')
        self.add('      </LineString>')
        self.add('    </Placemark>')

    def write_footer(self):
        """Cierra las etiquetas del documento"""
        self.add('</Document>')
        self.add('</kml>')

    def save(self):
        """Guarda el contenido en el archivo final"""
        try:
            with open(self.filename, 'w', encoding='utf-8') as f:
                f.write("".join(self.content))
            print(f"✅ Archivo '{self.filename}' generado correctamente.")
        except IOError as e:
            print(f"❌ Error al escribir el archivo: {e}")

# ---------------------------------------------------------
# PROCESAMIENTO DEL XML (Usando XPath)
# ---------------------------------------------------------

try:
    arbol = ET.parse('circuitoEsquema.xml')
    raiz = arbol.getroot()
except FileNotFoundError:
    print("❌ Error: No se encuentra el archivo 'circuitoEsquema.xml'")
    exit()
except ET.ParseError:
    print("❌ Error: El archivo XML está mal formado.")
    exit()

# Definición del Namespace (Vital para que funcionen los XPath)
ns = {'u': 'http://www.uniovi.es'}

# 1. Obtener el nombre del circuito para usarlo en el KML
# XPath: Busca el elemento <nombre> hijo directo de la raíz
nombre_circuito = "Circuito"
nodo_nombre = raiz.find('./u:nombre', ns)
if nodo_nombre is not None:
    nombre_circuito = nodo_nombre.text.strip()

# 2. Obtener todos los tramos
# XPath: Busca todos los elementos <tramo> descendientes de la raíz
tramos = raiz.findall('.//u:tramo', ns)

coordenadas_formateadas = []

print(f"Procesando {len(tramos)} tramos...")

for tramo in tramos:
    # 3. Extraer datos usando XPath relativo al tramo actual
    # Es importante usar el namespace 'ns' en cada llamada
    lon_elem = tramo.find('./u:longitud_coord', ns)
    lat_elem = tramo.find('./u:latitud', ns)
    alt_elem = tramo.find('./u:altitud', ns)

    # Verificamos que existan los datos antes de añadirlos
    if lon_elem is not None and lat_elem is not None and alt_elem is not None:
        lon = lon_elem.text.strip()
        lat = lat_elem.text.strip()
        alt = alt_elem.text.strip()
        
        # Formato KML estándar: longitud,latitud,altitud
        coordenadas_formateadas.append(f"{lon},{lat},{alt}")

# ---------------------------------------------------------
# GENERACIÓN DEL KML
# ---------------------------------------------------------

kml = Kml('circuito.kml')

# Construcción secuencial del archivo
kml.write_header(nombre_circuito)
kml.write_style()
kml.write_placemark("Recorrido del Circuito", coordenadas_formateadas)
kml.write_footer()

# Guardar en disco
kml.save()