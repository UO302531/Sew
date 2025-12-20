<?php
    session_start();

    class Configuracion {
        private $servername = "localhost";
        private $username = "DBUSER2025";
        private $password = "DBPSWD2025";
        private $dbname = "UO302531_DB"; 
        protected $db;

        public function __construct() {
            $this->db = new mysqli($this->servername, $this->username, $this->password);
            
            if ($this->db->connect_error) {
                die("Error de conexión: " . $this->db->connect_error);
            }
        }

        public function reiniciar() {
            try {
                $this->db->select_db($this->dbname);
                
                $this->db->query("SET FOREIGN_KEY_CHECKS = 0");
                $this->db->query("TRUNCATE TABLE Observaciones");
                $this->db->query("TRUNCATE TABLE ResultadosPrueba");
                $this->db->query("TRUNCATE TABLE Usuarios");
                $this->db->query("SET FOREIGN_KEY_CHECKS = 1");
                echo "<p>Base de datos reiniciada correctamente.</p>";
            } catch (Exception $e) {
                echo "<p>Error al reiniciar: La base de datos no existe o no está seleccionada.</p>";
            }
        }

        public function crear() {
            $sql = file_get_contents('crear_bbdd.sql');
            
            if (!$sql) {
                echo "<p>Error: No encuentro el archivo crear_bbdd.sql en la carpeta php/</p>";
                return;
            }

            if ($this->db->multi_query($sql)) {
                do {
                    if ($res = $this->db->store_result()) {
                        $res->free();
                    }
                } while ($this->db->more_results() && $this->db->next_result());
                
                echo "<p>Base de datos y tablas creadas exitosamente.</p>";
            } else {
                echo "<p>Error al crear la base de datos: " . $this->db->error . "</p>";
            }
        }

        public function borrar() {
            $query = "DROP DATABASE IF EXISTS " . $this->dbname;
            if ($this->db->query($query) === TRUE) {
                echo "<p>Base de datos eliminada correctamente.</p>";
            } else {
                echo "<p>Error al eliminar: " . $this->db->error . "</p>";
            }
        }

        public function exportar() {
            $this->db->select_db($this->dbname);

            if ($this->db->error) {
                echo "<p>Error: No se puede exportar porque la base de datos no existe.</p>";
                return;
            }

            $query = "SELECT u.id_usuario, u.profesion, u.edad, u.genero, u.pericia_informatica, 
                             r.tiempo_segundos, r.dispositivo, r.valoracion,
                             r.respuesta_1, r.respuesta_2, r.respuesta_3, r.respuesta_4, r.respuesta_5,
                             r.respuesta_6, r.respuesta_7, r.respuesta_8, r.respuesta_9, r.respuesta_10,
                             r.propuestas_mejora
                      FROM Usuarios u 
                      INNER JOIN ResultadosPrueba r ON u.id_usuario = r.id_usuario";
                      
            $resultado = $this->db->query($query);

            if ($resultado && $resultado->num_rows > 0) {
                header('Content-Type: text/csv; charset=utf-8');
                header('Content-Disposition: attachment; filename="datos_motogp.csv"');
                $salida = fopen('php://output', 'w');
                
                // Encabezados (Ajustados a tu nueva estructura de 10 respuestas)
                fputcsv($salida, array('ID', 'Profesion', 'Edad', 'Genero', 'Pericia', 'Tiempo', 'Disp', 'Valor', 'R1','R2','R3','R4','R5','R6','R7','R8','R9','R10', 'Mejoras'));
                
                while ($fila = $resultado->fetch_assoc()) {
                    fputcsv($salida, $fila);
                }
                fclose($salida);
                exit; 
            } else {
                echo "<p>No hay datos para exportar o la base de datos está vacía.</p>";
            }
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $gestor = new Configuracion();
        
        if (isset($_POST['btn_crear'])) {
            $gestor->crear();
        } elseif (isset($_POST['btn_reiniciar'])) {
            $gestor->reiniciar();
        } elseif (isset($_POST['btn_borrar'])) {
            $gestor->borrar();
        } elseif (isset($_POST['btn_exportar'])) {
            $gestor->exportar();
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="../estilo/estilo.css" />
    <title>Configuración de la Base de Datos</title>
</head>
<body>
    <header>
        <h1>Gestión de Pruebas de Usabilidad</h1>
    </header>

    <main>
        <form action="#" method="post">
            <section>
                <h2>Opciones de Base de Datos</h2>

                <button type="submit" name="btn_crear">Crear Base de Datos</button>
                <button type="submit" name="btn_reiniciar">Reiniciar Base de Datos</button>
                <button type="submit" name="btn_exportar">Exportar Datos a CSV</button>
                <button type="submit" name="btn_borrar">Eliminar Base de Datos</button>
            </section>
        </form>
        
        <p><a href="../juegos.html">Volver a Juegos</a></p>
    </main>
</body>
</html>