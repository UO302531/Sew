
import xml.etree.ElementTree as ET  # Importa el módulo estándar para manejar XML

class Svg:  # Define una clase para construir archivos SVG fácilmente
    def __init__(self, filename, width=1000, height=400):  # Constructor con nombre de archivo y tamaño
        self.filename = filename  # Guarda el nombre del archivo SVG
        self.width = width        # Ancho del SVG en píxeles
        self.height = height      # Alto del SVG en píxeles
        self.elements = []        # Lista para guardar las etiquetas SVG (líneas, textos, etc.)

    def header(self):  # Devuelve la cabecera del archivo SVG
        """Etiqueta inicial del archivo SVG"""
        header = f'<?xml version="1.0" encoding="UTF-8"?>\n'  # Encabezado XML estándar
        header += f'<svg xmlns="http://www.w3.org/2000/svg" '  # Apertura de la etiqueta <svg> con namespace
        header += f'width="{self.width}" height="{self.height}" '  # Tamaño del dibujo
        header += f'viewBox="0 0 {self.width} {self.height}">\n'   # Área visible del SVG
        return header  # Devuelve el texto completo del encabezado

    def footer(self):  # Devuelve la etiqueta final del SVG
        """Etiqueta final del archivo SVG"""
        return "</svg>\n"  # Cierre del documento SVG

    def add(self, element):  # Añade una línea de código SVG
        """Añadir una etiqueta SVG al contenido"""
        self.elements.append(element + "\n")  # Se guarda en la lista con salto de línea

    def save(self):  # Guarda todo el contenido del SVG en disco
        """Guardar el SVG completo en el archivo"""
        with open(self.filename, "w", encoding="utf-8") as f:  # Abre el archivo en modo escritura
            f.write(self.header())  # Escribe la cabecera
            for e in self.elements:  # Escribe cada elemento añadido
                f.write(e)
            f.write(self.footer())  # Escribe el cierre </svg>


# Cargar archivo XML
xml_file = "circuitoEsquema.xml"  # Nombre del archivo XML a leer
tree = ET.parse(xml_file)          # Carga el archivo XML y crea el árbol DOM
root = tree.getroot()              # Obtiene el nodo raíz (<circuito>)

# Namespace obligatorio
ns = {'u': 'http://www.uniovi.es'}  # Define el espacio de nombres del XML para usarlo en XPath

# Obtener tramos usando XPath
tramos = root.findall(".//u:tramo", ns)  # Busca todos los elementos <tramo> usando el namespace
if not tramos:  # Si no hay tramos, se interrumpe el programa
    raise SystemExit("No se encontraron elementos <tramo> en el XML.")

# Arrays para distancias y altitudes
distancias = []  # Lista donde se guardarán las distancias acumuladas
altitudes = []   # Lista donde se guardarán las altitudes correspondientes

# Distancia acumulada
acumulada = 0.0  # Valor inicial de la distancia acumulada

for tramo in tramos:  # Recorre cada tramo del circuito
    # Distancia del tramo
    distancia = tramo.get("distancia")  # Lee el atributo "distancia" del tramo
    if distancia is None:               # Si no existe, se pone a cero
        distancia = "0"
    try:
        distancia = float(distancia)    # Convierte a número (float)
    except ValueError:
        distancia = 0.0                 # Si falla la conversión, se asigna 0

    acumulada += distancia              # Suma la distancia actual a la acumulada
    distancias.append(acumulada)        # Guarda la distancia total hasta este tramo

    # Altitud (obligatorio usar XPath)
    alt = tramo.find("./u:altitud", ns)  # Busca la etiqueta <altitud> dentro del tramo
    if alt is not None and alt.text:  # Si existe y tiene texto
        try:
            altitud = float(alt.text.strip())  # Convierte la altitud a número
        except ValueError:
            altitud = 0.0  # Si hay error, pone altitud = 0
    else:
        altitud = 0.0  # Si no hay etiqueta o valor, pone altitud = 0

    altitudes.append(altitud)  # Añade la altitud a la lista


# Definimos márgenes y escala proporcional
W, H = 1000, 400        # Tamaño del SVG
MARGIN_X, MARGIN_Y = 60, 40  # Márgenes interiores para dejar espacio a ejes y texto

max_dist = max(distancias)  # Valor máximo de distancia
min_alt = min(altitudes)    # Valor mínimo de altitud
max_alt = max(altitudes)    # Valor máximo de altitud

# Escalado lineal
def sx(x):  # Convierte una distancia real a coordenada X en píxeles
    return MARGIN_X + (x / max_dist) * (W - 2 * MARGIN_X) # Calcula la posición X escalada 

def sy(y):  # Convierte una altitud real a coordenada Y en píxeles (invertida)
    return H - MARGIN_Y - ((y - min_alt) / (max_alt - min_alt)) * (H - 2 * MARGIN_Y) # Calcula la posición Y escalada e invertida


svg = Svg("altimetria.svg", W, H)  # Crea el objeto SVG con el nombre del archivo y dimensiones

# Fondo blanco
svg.add(f'<rect x="0" y="0" width="{W}" height="{H}" fill="white"/>')  # Fondo blanco para el dibujo

# Ejes
svg.add(f'<line x1="{MARGIN_X}" y1="{H-MARGIN_Y}" x2="{W-MARGIN_X}" y2="{H-MARGIN_Y}" stroke="black"/>')  # Dibuja eje X (horizontal)
svg.add(f'<line x1="{MARGIN_X}" y1="{MARGIN_Y}" x2="{MARGIN_X}" y2="{H-MARGIN_Y}" stroke="black"/>')      # Dibuja eje Y (vertical)

# Escala horizontal (distancia)
num_div_x = 10  # Número de divisiones en el eje X
for i in range(num_div_x + 1):  # Dibuja cada marca de distancia
    d = (max_dist / num_div_x) * i  # Calcula la distancia correspondiente a esta división
    x = sx(d)                       # Convierte la distancia a coordenada X
    svg.add(f'<line x1="{x}" y1="{H-MARGIN_Y}" x2="{x}" y2="{H-MARGIN_Y+5}" stroke="black"/>')  # Marca pequeña
    svg.add(f'<text x="{x}" y="{H-MARGIN_Y+20}" font-size="10" text-anchor="middle">{int(d)} m</text>')  # Texto con valor en metros

# Escala vertical (altitud)
num_div_y = 6  # Número de divisiones en el eje Y
for i in range(num_div_y + 1):  # Dibuja cada marca de altitud
    a = min_alt + (max_alt - min_alt) * i / num_div_y  # Calcula el valor de altitud para esta división
    y = sy(a)  # Convierte la altitud a coordenada Y
    svg.add(f'<line x1="{MARGIN_X-5}" y1="{y}" x2="{MARGIN_X}" y2="{y}" stroke="black"/>')  # Marca pequeña
    svg.add(f'<text x="{MARGIN_X-10}" y="{y+4}" font-size="10" text-anchor="end">{a:.1f} m</text>')  # Texto con valor en metros


points = " ".join(f"{sx(d):.2f},{sy(a):.2f}" for d, a in zip(distancias, altitudes))  # Une todas las coordenadas X,Y en una cadena

# Relleno (efecto suelo)
baseline = sy(min_alt - 0.5 * (max_alt - min_alt) / 10)  # Define una línea base un poco por debajo del perfil
poly_fill = points + f" {sx(distancias[-1]):.2f},{baseline:.2f} {sx(distancias[0]):.2f},{baseline:.2f}"  # Cierra el polígono hacia abajo
svg.add(f'<polygon points="{poly_fill}" fill="#d0e0ff" stroke="none" opacity="0.6"/>')  # Rellena con color azul claro (efecto suelo)

# Línea roja del perfil
svg.add(f'<polyline points="{points}" stroke="red" stroke-width="2" fill="none"/>')  # Dibuja la línea del perfil en rojo

# Título
nombre = root.find("./u:nombre", ns)  # Busca el nombre del circuito en el XML
titulo = nombre.text.strip() if nombre is not None else "Altimetría del circuito"  # Usa el texto encontrado o un valor por defecto
svg.add(f'<text x="{W/2}" y="25" font-size="16" text-anchor="middle" fill="black">{titulo}</text>')  # Dibuja el título centrado arriba

# Guardar SVG
svg.save()  # Guarda el archivo SVG completo
print("Archivo 'altimetria.svg' generado correctamente.")  # Mensaje de éxito

print("\nPara generar el PDF:")  # Instrucciones para el usuario
print("   1. Abre altimetria.svg en el navegador (Opera o Chrome).")
print("   2. Archivo → Imprimir → Guardar como PDF (altimetria.pdf).")
