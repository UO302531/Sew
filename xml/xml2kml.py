import xml.etree.ElementTree as ET

# Clase para generar el archivo KML
class Kml:
    def escribirCabecera(self, f):
        f.write('<?xml version="1.0" encoding="UTF-8"?>\n')
        f.write('<kml xmlns="http://www.opengis.net/kml/2.2">\n')
        f.write('  <Document>\n')
        f.write('    <name>Circuito TT Assen</name>\n')
        f.write('    <Placemark>\n')
        f.write('      <name>Recorrido completo</name>\n')
        f.write('      <Style>\n')
        f.write('        <LineStyle>\n')
        f.write('          <color>ff0000ff</color>\n')  # rojo
        f.write('        </LineStyle>\n')
        f.write('      </Style>\n')
        f.write('      <LineString>\n')
        f.write('        <tessellate>1</tessellate>\n')
        f.write('        <altitudeMode>absolute</altitudeMode>\n')
        f.write('        <coordinates>\n')

    def escribirCoordenadas(self, f, coordenadas):
        for coord in coordenadas:
            f.write(f'          {coord}\n')

    def escribirCierre(self, f):
        f.write('        </coordinates>\n')
        f.write('      </LineString>\n')
        f.write('    </Placemark>\n')
        f.write('  </Document>\n')
        f.write('</kml>\n')

# 1. Leo el archivo XML y creo el árbol DOM
arbol = ET.parse('circuitoEsquema.xml')
raiz = arbol.getroot()

# 2. Se necesita definir el namespace usado en el XML
ns = {'u': 'http://www.uniovi.es'}

# 3. Obtengo todos los elementos <tramo> dentro del XML
tramos = raiz.findall('.//u:tramo', ns)

# 4. Extraigo las coordenadas de cada tramo y las almaceno en una lista de cadenas formateadas "lon,lat,alt"
coordenadas = []
for i, tramo in enumerate(tramos, start=1):
    lon = tramo.find('./u:longitud_coord', ns).text.strip()
    lat = tramo.find('./u:latitud', ns).text.strip()
    alt = tramo.find('./u:altitud', ns).text.strip()
    coordenadas.append(f"{lon},{lat},{alt}")
    print(f"Tramo {i}: {lon}, {lat}, {alt}")

kml = Kml()

# 5. Sintaxis archivo kml
with open('circuito.kml', 'w', encoding='utf-8') as f:
    kml.escribirCabecera(f)
    kml.escribirCoordenadas(f, coordenadas)
    kml.escribirCierre(f)

print("El archivo circuito.kml ha sido generado correctamente.")
