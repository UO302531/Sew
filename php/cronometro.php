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