<!DOCTYPE HTML>
<html lang="es">
<head>
    <meta charset="UTF-8"/>
    <meta name="author" content="José Iván Díaz Potenciano"/>
    <meta name="description" content="Cronómetro realizado con PHP para MotoGP-Desktop"/>
    <meta name="keywords" content="cronómetro, php, tiempo, motogp, controles" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MotoGP-Cronómetro PHP</title>
    <link rel="stylesheet" type="text/css" href="estilo/estilo.css" />
    <link rel="stylesheet" type="text/css" href="estilo/layout.css" />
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
            <a href="clasificaciones.php" title="Información sobre las clasificaciones">Clasificaciones</a>
            <a href="juegos.html" title="Información de los juegos" class="active">Juegos</a>
            <a href="ayuda.html" title="Información sobre la ayuda">Ayuda</a>
        </nav>
    </header>
    <p>Estás en: <a href="index.html">Inicio</a> >> <a href="juegos.html">Juegos</a> >> <strong>Cronómetro PHP</strong></p>
    <main>
        <h2>Cronómetro</h2>
        <?php
            session_start();
            class Cronometro {
                private $inicio;
                private $tiempo;
                public function __construct() {
                    $this->tiempo = 0;
                }
                public function arrancar() {
                    $this->inicio = microtime(true);
                    $_SESSION['inicio'] = $this->inicio;
                }
                public function parar() {
                    if (isset($_SESSION['inicio'])) {
                        $tiempoActual = microtime(true);
                        $this->tiempo = $tiempoActual - $_SESSION['inicio'];
                        $_SESSION['tiempo'] = $this->tiempo;
                        unset($_SESSION['inicio']);
                    }
                }
                public function mostrar() {
                    if (isset($_SESSION['tiempo'])) {
                        $t = $_SESSION['tiempo'];
                        $minutos = floor($t / 60);
                        $segundos = floor($t % 60);
                        $decimas = floor(($t - floor($t)) * 10);
                        $formato = sprintf("%02d:%02d.%d", $minutos, $segundos, $decimas);
                        echo "<section>
                                <h3>Tiempo transcurrido</h3>
                                <p>" . $formato . "</p>
                              </section>";
                    }
                }
            }
            $cronometro = new Cronometro();
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (isset($_POST['arrancar'])) $cronometro->arrancar();
                if (isset($_POST['parar'])) $cronometro->parar();
                if (isset($_POST['mostrar'])) $cronometro->mostrar();
            }
        ?>
        <section>
            <h3>Controles</h3>
            <form action="#" method="post">
                <p>
                    <input type="submit" name="arrancar" value="Arrancar" />
                    <input type="submit" name="parar" value="Parar" />
                    <input type="submit" name="mostrar" value="Mostrar" />
                </p>
            </form>
        </section>
    </main>
</body>
</html>