<?php
    error_reporting(E_ALL);

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    class Configuracion {
        private $servername = "localhost";
        private $username = "DBUSER2025";
        private $password = "DBPSWD2025";
        private $dbname = "UO302531_DB"; 
        protected $db;

        public function __construct() {
            $this->db = new mysqli($this->servername, $this->username, $this->password);
            if ($this->db->connect_error) { 
                die("Error: " . $this->db->connect_error); 
            }
        }

        public function reiniciar() {
            try {
                $this->db->select_db($this->dbname);
                $this->db->query("SET FOREIGN_KEY_CHECKS = 0");
                $this->db->query("TRUNCATE TABLE Respuestas");
                $this->db->query("TRUNCATE TABLE Observaciones");
                $this->db->query("TRUNCATE TABLE ResultadosPrueba");
                $this->db->query("TRUNCATE TABLE Usuarios");
                $this->db->query("SET FOREIGN_KEY_CHECKS = 1");
                echo "<p>Base de datos reiniciada (datos borrados).</p>";
            } catch (Exception $e) { 
                echo "<p>Error al reiniciar. Quizás la BBDD no existe aún.</p>"; 
            }
        }

        public function crear() {
            $sqlFile = 'crear_bbdd.sql';
            if (!file_exists($sqlFile)) {
                 $sqlFile = '../crear_bbdd.sql'; 
            }
            
            if (!file_exists($sqlFile)) {
                echo "<p>Error: No encuentro el archivo crear_bbdd.sql</p>";
                return;
            }

            $sql = file_get_contents($sqlFile);
            
            if ($this->db->multi_query($sql)) {
                do { 
                    if ($res = $this->db->store_result()) { 
                        $res->free(); 
                    } 
                } while ($this->db->more_results() && $this->db->next_result());
                echo "<p>Tablas creadas correctamente.</p>";
            } else { 
                echo "<p>Error SQL: " . $this->db->error . "</p>"; 
            }
        }

        public function borrar() {
            if ($this->db->query("DROP DATABASE IF EXISTS " . $this->dbname)) {
                echo "<p>Base de datos eliminada por completo.</p>";
            }
        }

        public function exportar() {
            $this->db->select_db($this->dbname);
            
            $query = "
                SELECT u.id_usuario, u.profesion, u.edad, u.genero, u.pericia_informatica, 
                       rp.tiempo_segundos, rp.dispositivo, rp.valoracion, rp.propuestas_mejora,
                       MAX(CASE WHEN r.numero_pregunta = 1 THEN r.respuesta_texto END) AS r1,
                       MAX(CASE WHEN r.numero_pregunta = 2 THEN r.respuesta_texto END) AS r2,
                       MAX(CASE WHEN r.numero_pregunta = 3 THEN r.respuesta_texto END) AS r3,
                       MAX(CASE WHEN r.numero_pregunta = 4 THEN r.respuesta_texto END) AS r4,
                       MAX(CASE WHEN r.numero_pregunta = 5 THEN r.respuesta_texto END) AS r5,
                       MAX(CASE WHEN r.numero_pregunta = 6 THEN r.respuesta_texto END) AS r6,
                       MAX(CASE WHEN r.numero_pregunta = 7 THEN r.respuesta_texto END) AS r7,
                       MAX(CASE WHEN r.numero_pregunta = 8 THEN r.respuesta_texto END) AS r8,
                       MAX(CASE WHEN r.numero_pregunta = 9 THEN r.respuesta_texto END) AS r9,
                       MAX(CASE WHEN r.numero_pregunta = 10 THEN r.respuesta_texto END) AS r10
                FROM Usuarios u
                JOIN ResultadosPrueba rp ON u.id_usuario = rp.id_usuario
                LEFT JOIN Respuestas r ON rp.id_prueba = r.id_prueba
                GROUP BY rp.id_prueba
            ";
                      
            $resultado = $this->db->query($query);

            if ($resultado && $resultado->num_rows > 0) {
                header('Content-Type: text/csv; charset=utf-8');
                header('Content-Disposition: attachment; filename="informe_usabilidad.csv"');
                $salida = fopen('php://output', 'w');
                fputcsv($salida, array('DNI', 'Profesion', 'Edad', 'Genero', 'Pericia', 'Tiempo(s)', 'Dispositivo', 'Nota', 'Mejoras', 'P1','P2','P3','P4','P5','P6','P7','P8','P9','P10'));
                while ($fila = $resultado->fetch_assoc()) { 
                    fputcsv($salida, $fila); 
                }
                fclose($salida);
                exit; 
            } else { 
                echo "<p>No hay datos para exportar.</p>"; 
            }
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $gestor = new Configuracion();
        if (isset($_POST['btn_crear'])) $gestor->crear();
        elseif (isset($_POST['btn_reiniciar'])) $gestor->reiniciar();
        elseif (isset($_POST['btn_borrar'])) $gestor->borrar();
        elseif (isset($_POST['btn_exportar'])) $gestor->exportar();
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="José Iván Díaz Potenciano"/>
    <meta name="description" content="Configuración de la bbdd para pruebas"/>
    <meta name ="keywords" content ="borrar, crear, limpiar, datos, csv, bbdd"/>
    <title>Configuración BBDD</title>
    <link rel="stylesheet" href="../estilo/estilo.css">
</head>
<body>
    <header>
        <h1>Gestión BBDD</h1>
    </header>
    <main>
        
        <form action="#" method="post">
            <button type="submit" name="btn_borrar">Borrar BBDD</button>
            <button type="submit" name="btn_crear">Crear BBDD</button>
            <button type="submit" name="btn_reiniciar">Limpiar Datos</button>
            <button type="submit" name="btn_exportar">Exportar CSV</button>
        </form>

        <p>
            <a href="../juegos.html">Volver a Juegos</a>
        </p>
    </main>
</body>
</html>