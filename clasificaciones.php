<!DOCTYPE HTML>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="José Iván Díaz Potenciano">
    <meta name="description" content="Información sobre las clasificaciones del proyecto MotoGP-Desktop">
    <meta name="keywords" content="motogp, clasificaciones, resultados, xml">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoGP-Clasificaciones</title>
    <link rel="stylesheet" type="text/css" href="estilo/estilo.css">
    <link rel="stylesheet" type="text/css" href="estilo/layout.css">
    <link rel="icon" href="multimedia/favicon.ico" type="image/x-icon">
</head>
<body>
    <header>
        <h1><a href="index.html">MotoGP Desktop</a></h1>
        <nav>
            <a href="index.html" title="Información del inicio">Inicio</a>
            <a href="piloto.html" title="Información del piloto">Piloto</a>
            <a href="circuito.html" title="Información del circuito">Circuito</a>
            <a href="meteorologia.html" title="Información de la meteorología">Meteorología</a>
            <a href="clasificaciones.php" title="Información sobre las clasificaciones" class="active">Clasificaciones</a>
            <a href="juegos.html" title="Información de los juegos">Juegos</a>
            <a href="ayuda.html" title="Información sobre la ayuda">Ayuda</a>
        </nav>
    </header>
    <p>Estás en: <a href="index.html">Inicio</a> >> <strong>Clasificaciones</strong></p>
    <main>
        <h2>Clasificaciones de MotoGP-Desktop</h2>
        <?php
        class Clasificacion {
            private $documento;
            
            public function __construct() {
                $this->documento = "xml/circuitoEsquema.xml";
            }
            
            public function consultar() {
                if (file_exists($this->documento)) {
                    $xml = simplexml_load_file($this->documento);
                    
                    // Gestión de namespaces
                    $namespaces = $xml->getNamespaces(true);
                    // Si existe un namespace por defecto, lo registramos para poder usarlo o accedemos a los hijos usándolo
                    if(isset($namespaces[''])) {
                         $xml->registerXPathNamespace('u', $namespaces['']);
                         $datos = $xml->children($namespaces['']);
                    } else {
                        // Si no hay namespace, accedemos directamente
                        $datos = $xml;
                    }
                    
                    echo "<section>
                            <h3>Ganador de la Carrera</h3>";
                    if (isset($datos->ganador)) {
                        echo "<p>Piloto: " . $datos->ganador->nombre . "</p>";
                        echo "<p>Tiempo: " . $datos->ganador->tiempo . "</p>";
                    }
                    echo "</section>";

                    echo "<section>
                            <h3>Clasificación Mundial</h3>
                            <table>
                                <caption>Tabla de clasificación tras la carrera</caption>
                                <thead>
                                    <tr>
                                        <th scope='col'>Posición</th>
                                        <th scope='col'>Piloto</th>
                                    </tr>
                                </thead>
                                <tbody>";
                    
                    if (isset($datos->clasificacion_mundial->piloto)) {
                        foreach ($datos->clasificacion_mundial->piloto as $piloto) {
                            echo "<tr>";
                            echo "<td>" . $piloto->posicion . "</td>";
                            echo "<td>" . $piloto->nombre . "</td>";
                            echo "</tr>";
                        }
                    }
                    
                    echo "      </tbody>
                            </table>
                          </section>";
                } else {
                    echo "<p>Error: No se ha podido leer el archivo XML.</p>";
                }
            }
        }
        
        $clasificacion = new Clasificacion();
        $clasificacion->consultar();
        ?>
    </main>
</body>
</html>