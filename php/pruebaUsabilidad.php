<?php
require_once('cronometro.php'); 

// Aseguramos que la sesión esté iniciada si cronometro.php no lo hizo
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class PruebaUsabilidad {
    private $db;
    
    public function __construct() {
        // Conexión a la base de datos
        $this->db = new mysqli("localhost", "DBUSER2025", "DBPSWD2025", "UO302531_DB");
        if ($this->db->connect_error) {
            die("Error de conexión: " . $this->db->connect_error);
        }
    }

    public function guardarUsuario($dni, $nombre, $edad, $genero, $pericia) {
        $stmt = $this->db->prepare("INSERT IGNORE INTO Usuarios (id_usuario, profesion, edad, genero, pericia_informatica) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisi", $dni, $nombre, $edad, $genero, $pericia);
        $stmt->execute();
        $stmt->close();
    }

    public function guardarResultados($dni, $tiempo, $dispositivo, $valoracion, $respuestas, $propuestas) {
        $completado = 1; 
        $tiempo_int = (int)$tiempo; 
        
        $sql = "INSERT INTO ResultadosPrueba 
                (id_usuario, dispositivo, tiempo_segundos, completado, valoracion, 
                 respuesta_1, respuesta_2, respuesta_3, respuesta_4, respuesta_5, 
                 respuesta_6, respuesta_7, respuesta_8, respuesta_9, respuesta_10, 
                 propuestas_mejora) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        
        $stmt->bind_param("ssiiisssssssssss", 
            $dni, $dispositivo, $tiempo_int, $completado, $valoracion,
            $respuestas[0], $respuestas[1], $respuestas[2], $respuestas[3], $respuestas[4],
            $respuestas[5], $respuestas[6], $respuestas[7], $respuestas[8], $respuestas[9],
            $propuestas
        );
        
        $stmt->execute();
        $id_generado = $this->db->insert_id;
        $stmt->close();
        
        return $id_generado;
    }

    public function guardarObservacion($id_prueba, $id_usuario, $texto) {
        // Verificamos que los datos críticos no sean nulos antes de insertar
        if ($id_prueba === null || $id_usuario === null) {
            throw new Exception("Datos insuficientes para guardar la observación.");
        }

        $stmt = $this->db->prepare("INSERT INTO Observaciones (id_prueba, id_usuario, comentarios_facilitador) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $id_prueba, $id_usuario, $texto);
        $stmt->execute();
        $stmt->close();
    }
}

// --- LÓGICA DE CONTROL ---
$gestor = new PruebaUsabilidad();
$timer = new Cronometro();
$paso = 1;

// PASO 1 -> 2: Guardar Usuario e Iniciar
if (isset($_POST['btn_iniciar'])) {
    $_SESSION['usuario_dni'] = $_POST['dni'];
    $gestor->guardarUsuario($_POST['dni'], $_POST['profesion'], $_POST['edad'], $_POST['genero'], $_POST['pericia']);
    $timer->arrancar();
    $paso = 2;
}

// PASO 2 -> 3: Guardar Resultados y Cuestionario
if (isset($_POST['btn_terminar'])) {
    $timer->parar();
    $tiempoFinal = isset($_SESSION['tiempo']) ? $_SESSION['tiempo'] : 0;
    
    $array_respuestas = [];
    for ($i = 1; $i <= 10; $i++) {
        $r = isset($_POST["p$i"]) ? $_POST["p$i"] : "Sin respuesta";
        $array_respuestas[] = $r;
    }
    
    $propuestas = isset($_POST['propuestas']) ? $_POST['propuestas'] : "";

    $id_prueba = $gestor->guardarResultados(
        $_SESSION['usuario_dni'], 
        $tiempoFinal, 
        $_POST['dispositivo'], 
        $_POST['valoracion'],
        $array_respuestas, 
        $propuestas
    );
    
    $_SESSION['id_prueba_actual'] = $id_prueba;
    $paso = 3;
}

// PASO 3 -> 4: Guardar Observaciones y Finalizar (CORREGIDO)
if (isset($_POST['btn_observacion'])) {
    // Aquí es donde ocurría el error. Ahora leemos de $_POST gracias a los campos ocultos.
    $idPrueba = isset($_POST['id_prueba_actual']) ? $_POST['id_prueba_actual'] : null;
    $dniUsuario = isset($_POST['usuario_dni']) ? $_POST['usuario_dni'] : null;
    $observaciones = isset($_POST['observaciones']) ? $_POST['observaciones'] : "";

    try {
        $gestor->guardarObservacion($idPrueba, $dniUsuario, $observaciones);
        // Limpiamos la sesión solo si todo ha ido bien
        unset($_SESSION['tiempo']);
        unset($_SESSION['usuario_dni']);
        unset($_SESSION['id_prueba_actual']);
        $paso = 4;
    } catch (Exception $e) {
        echo "<p>Error al guardar: " . $e->getMessage() . "</p>";
        // Nos quedamos en el paso 3 para que se pueda reintentar si es necesario, 
        // o puedes forzar el paso 4 si prefieres ignorar el error.
        $paso = 3; 
    }
}
?>

<!DOCTYPE HTML>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoGP - Prueba de Usabilidad</title>
    <link rel="stylesheet" type="text/css" href="../estilo/estilo.css" />
    <link rel="stylesheet" type="text/css" href="../estilo/layout.css" />
</head>
<body>
    <header>
        <h1>Prueba de Usabilidad: MotoGP Desktop</h1>
    </header>

    <main>
        <?php if ($paso == 1): ?>
        <section>
            <h2>1. Datos del Participante</h2>
            <p>Por favor, introduzca sus datos. El tiempo se medirá automáticamente en segundo plano.</p>
            
            <form action="#" method="post">
                <fieldset>
                    <legend>Información Personal</legend>

                    <p>
                        <label for="dni">Nombre del usuario:</label>
                        <input type="text" id="dni" name="dni" required placeholder="Ej: Rubén García Fernández">
                    </p>

                    <p>
                        <label for="profesion">Profesión / Estudios:</label>
                        <input type="text" id="profesion" name="profesion" required placeholder="Ej: Estudiante de Ingeniería Informática">
                    </p>

                    <p>
                        <label for="edad">Edad:</label>
                        <input type="number" id="edad" name="edad" required min="17" max="99">
                    </p>

                    <p>
                        <label for="genero">Género:</label>
                        <select id="genero" name="genero">
                            <option value="Hombre">Hombre</option>
                            <option value="Mujer">Mujer</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </p>

                    <p>
                        <label for="pericia">Pericia Informática (0 a 10):</label>
                        <input type="number" id="pericia" name="pericia" min="0" max="10" required value="5">
                    </p>
                </fieldset>

                <p>
                    <button type="submit" name="btn_iniciar">Comenzar Prueba</button>
                </p>
            </form>
        </section>
        <?php endif; ?>

        <?php if ($paso == 2): ?>
        <section>
            <h2>2. Cuestionario sobre el Proyecto</h2>
            <p>Navegue por la web en otra pestaña y responda a las siguientes preguntas:</p>
            
            <form action="#" method="post">
                <fieldset>
                    <legend>Búsqueda de Información</legend>
                    
                    <p>
                        <label for="p1">1. ¿Cuál es el nombre completo del piloto mencionado?</label>
                        <input type="text" id="p1" name="p1" required>
                    </p>

                    <p>
                        <label for="p2">2. En 'Circuitos', ¿cuál es la longitud del circuito?</label>
                        <input type="text" id="p2" name="p2" required>
                    </p>

                    <p>
                        <label for="p3">3. ¿Qué predicción meteorológica se muestra?</label>
                        <input type="text" id="p3" name="p3" required>
                    </p>

                    <p>
                        <label for="p4">4. En 'Clasificaciones', ¿quién va líder?</label>
                        <input type="text" id="p4" name="p4" required>
                    </p>

                    <p>
                        <label for="p5">5. ¿Tiempo del ganador de la carrera?</label>
                        <input type="text" id="p5" name="p5" required>
                    </p>

                    <p>
                        <label for="p6">6. ¿Qué juego de cartas se ofrece?</label>
                        <input type="text" id="p6" name="p6" required>
                    </p>

                    <p>
                        <label for="p7">7. ¿Ciudad donde reside el circuito?</label>
                        <input type="text" id="p7" name="p7" required>
                    </p>

                    <p>
                        <label for="p8">8. ¿Cuándo fue nominado rookie del año?</label>
                        <input type="text" id="p8" name="p8" required>
                    </p>

                    <p>
                        <label for="p9">9. ¿Cuántas victorias tiene el piloto?</label>
                        <input type="text" id="p9" name="p9" required>
                    </p>

                    <p>
                        <label for="p10">10. ¿Año de debut en MotoGP?</label>
                        <input type="text" id="p10" name="p10" required>
                    </p>
                </fieldset>

                <fieldset>
                    <legend>Valoración Final</legend>
                    
                    <p>
                        <label for="propuestas">Propuestas de mejora para la web:</label>
                        <textarea id="propuestas" name="propuestas" rows="4" placeholder="Escribe aquí..."></textarea>
                    </p>

                    <p>
                        <label for="dispositivo">Dispositivo utilizado:</label>
                        <select id="dispositivo" name="dispositivo">
                            <option value="ordenador">Ordenador</option>
                            <option value="tableta">Tableta</option>
                            <option value="telefono">Teléfono Móvil</option>
                        </select>
                    </p>

                    <p>
                        <label for="valoracion">Valoración Global (0 - 10):</label>
                        <input type="number" id="valoracion" name="valoracion" min="0" max="10" required value="5">
                    </p>
                </fieldset>
                
                <p>
                    <button type="submit" name="btn_terminar">Terminar Prueba y Enviar</button>
                </p>
            </form>
        </section>
        <?php endif; ?>

        <?php if ($paso == 3): ?>
        <section>
            <h2>3. Zona del Facilitador</h2>
            
            <article>
                <h3>Estado de la prueba</h3>
                <p>La prueba ha finalizado.</p>
            </article>

            <form action="#" method="post">
                <fieldset>
                    <legend>Informe del Observador</legend>
                    <p>
                        <label for="observaciones">Comentarios y Observaciones:</label>
                        <textarea id="observaciones" name="observaciones" rows="5" placeholder="Anotaciones sobre el usuario..."></textarea>
                    </p>
                </fieldset>

                <input type="hidden" name="id_prueba_actual" value="<?php echo isset($_SESSION['id_prueba_actual']) ? $_SESSION['id_prueba_actual'] : ''; ?>">
                <input type="hidden" name="usuario_dni" value="<?php echo isset($_SESSION['usuario_dni']) ? $_SESSION['usuario_dni'] : ''; ?>">
                <p>
                    <button type="submit" name="btn_observacion">Guardar y Finalizar</button>
                </p>
            </form>
        </section>
        <?php endif; ?>

        <?php if ($paso == 4): ?>
        <section>
            <h2>¡Gracias por participar!</h2>
            <p>Todos los datos se han guardado exitosamente.</p>
            <p><a href="../juegos.html">Volver a Juegos</a></p>
        </section>
        <?php endif; ?>

    </main>
</body>
</html>