<?php
require_once('cronometro.php'); 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class PruebaUsabilidad {
    private $db;
    
    public function __construct() {
        // Conexión
        $this->db = new mysqli("localhost", "DBUSER2025", "DBPSWD2025", "UO302531_DB");
        if ($this->db->connect_error) {
            die("Error de conexión: " . $this->db->connect_error);
        }
        $this->db->set_charset("utf8mb4");
    }

    // MODIFICADO: Ya no pide DNI, retorna el ID generado
    public function guardarUsuario($profesion, $edad, $genero, $pericia) {
        // Quitamos id_usuario del INSERT porque es auto_increment
        $stmt = $this->db->prepare("INSERT INTO Usuarios (profesion, edad, genero, pericia_informatica) VALUES (?, ?, ?, ?)");
        // bind_param: s=string, i=int. (profesion, edad, genero, pericia) -> s i s i
        $stmt->bind_param("sisi", $profesion, $edad, $genero, $pericia);
        
        if (!$stmt->execute()) {
             die("Error al crear usuario: " . $stmt->error);
        }
        
        // Obtenemos el ID autogenerado (1, 2, 3...)
        $id_generado = $this->db->insert_id;
        $stmt->close();
        
        return $id_generado; 
    }

    // MODIFICADO: Recibe id_usuario como INT
    public function guardarResultadosGenerales($id_usuario, $tiempo, $dispositivo, $valoracion, $propuestas) {
        $completado = 1; 
        $tiempo_int = (int)$tiempo; 
        
        $sql = "INSERT INTO ResultadosPrueba 
                (id_usuario, dispositivo, tiempo_segundos, completado, valoracion, propuestas_mejora) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        // bind_param: El primer parámetro ahora es 'i' (integer) porque es el ID numérico
        $stmt->bind_param("isiiis", $id_usuario, $dispositivo, $tiempo_int, $completado, $valoracion, $propuestas);
        
        if (!$stmt->execute()) {
            die("Error al guardar resultados generales: " . $stmt->error);
        }
        
        $id_generado = $this->db->insert_id;
        $stmt->close();
        
        return $id_generado;
    }

    public function guardarRespuestas($id_prueba, $respuestas) {
        $sql = "INSERT INTO Respuestas (id_prueba, numero_pregunta, respuesta_texto) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        
        $num_pregunta = 0;
        $texto_respuesta = "";
        
        $stmt->bind_param("iis", $id_prueba, $num_pregunta, $texto_respuesta);

        foreach ($respuestas as $index => $resp) {
            $num_pregunta = $index + 1; 
            $texto_respuesta = $resp;
            $stmt->execute();
        }
        
        $stmt->close();
    }

    public function guardarObservacion($id_prueba, $texto) {
        if (empty($id_prueba)) {
            throw new Exception("Faltan datos de sesión (ID prueba).");
        }
        
        $stmt = $this->db->prepare("INSERT INTO Observaciones (id_prueba, comentarios_facilitador) VALUES (?, ?)");
        $stmt->bind_param("is", $id_prueba, $texto);
        $stmt->execute();
        $stmt->close();
    }
}

$gestor = new PruebaUsabilidad();
$timer = new Cronometro();
$paso = 1;
$mensajeError = "";

// LÓGICA PASO 1 -> 2
if (isset($_POST['btn_iniciar'])) {
    // Ya no leemos $_POST['dni']
    // Guardamos usuario y recuperamos su ID numérico en la sesión
    $_SESSION['id_usuario_registrado'] = $gestor->guardarUsuario(
        $_POST['profesion'], 
        $_POST['edad'], 
        $_POST['genero'], 
        $_POST['pericia']
    );
    
    $timer->arrancar();
    $paso = 2;
}

// LÓGICA PASO 2 -> 3
if (isset($_POST['btn_terminar'])) {
    $timer->parar();
    $tiempoFinal = isset($_SESSION['tiempo']) ? $_SESSION['tiempo'] : 0;
    $propuestas = isset($_POST['propuestas']) ? $_POST['propuestas'] : "";

    // Usamos el ID numérico guardado en sesión
    $idUsuario = isset($_SESSION['id_usuario_registrado']) ? $_SESSION['id_usuario_registrado'] : null;

    if ($idUsuario) {
        $id_prueba = $gestor->guardarResultadosGenerales(
            $idUsuario, 
            $tiempoFinal, 
            $_POST['dispositivo'], 
            $_POST['valoracion'],
            $propuestas
        );

        $respuestas = [];
        for ($i = 1; $i <= 10; $i++) {
            $respuestas[] = isset($_POST["p$i"]) ? $_POST["p$i"] : "";
        }

        $gestor->guardarRespuestas($id_prueba, $respuestas);
        
        $_SESSION['id_prueba_actual'] = $id_prueba;
        $paso = 3;
    } else {
        $mensajeError = "Error: No se ha encontrado el ID del usuario. Reinicie la prueba.";
        $paso = 1;
    }
}

// LÓGICA PASO 3 -> 4
if (isset($_POST['btn_observacion'])) {
    $idPrueba = isset($_SESSION['id_prueba_actual']) ? $_SESSION['id_prueba_actual'] : null;
    $observaciones = isset($_POST['observaciones']) ? $_POST['observaciones'] : "";

    try {
        $gestor->guardarObservacion($idPrueba, $observaciones);
        // Limpieza de sesión
        unset($_SESSION['tiempo']);
        unset($_SESSION['id_usuario_registrado']); // Limpiamos el ID numérico
        unset($_SESSION['id_prueba_actual']);
        $paso = 4;
    } catch (Exception $e) {
        $mensajeError = "Error: " . $e->getMessage();
        $paso = 3; 
    }
}
?>

<!DOCTYPE HTML>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name ="viewport" content ="width=device-width, initial-scale=1.0" />
    <meta name="author" content="José Iván Díaz Potenciano"/>
    <meta name="description" content="Pruebas de usabilidad del proyecto"/>
    <meta name ="keywords" content ="Información, comenzar, datos, preguntas, nota, propuestas, mejora, observaciones, guardar" />
    <title>MotoGP - Prueba de Usabilidad</title>
    <link rel="stylesheet" type="text/css" href="../estilo/estilo.css" />
    <link rel="stylesheet" type="text/css" href="../estilo/layout.css" />
</head>
<body>
    <header>
        <h1>Prueba de Usabilidad: MotoGP Desktop</h1>
    </header>

    <main>
        <?php if ($mensajeError): ?>
            <p style="color: red; font-weight: bold;"><?php echo $mensajeError; ?></p>
        <?php endif; ?>

        <?php if ($paso == 1): ?>
        <section>
            <h2>1. Datos del Participante</h2>
            <form action="#" method="post">
                <fieldset>
                    <legend>Información Personal</legend>
                    
                    <p>
                        <label for="profesion">Profesión:</label>
                        <input type="text" id="profesion" name="profesion" required>
                    </p>

                    <p>
                        <label for="edad">Edad:</label>
                        <input type="number" id="edad" name="edad" required min="15" max="120" value="25">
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
                        <label for="pericia">Pericia Informática (0-10):</label>
                        <input type="number" id="pericia" name="pericia" min="0" max="10" required value="5">
                    </p>
                </fieldset>
                <p><button type="submit" name="btn_iniciar">Comenzar</button></p>
            </form>
        </section>
        <?php endif; ?>

        <?php if ($paso == 2): ?>
        <section>
            <h2>2. Cuestionario de Tareas</h2>
            <form action="#" method="post">
                <fieldset>
                    <legend>Preguntas sobre la web</legend>
                    
                    <p>
                        <label for="p1">1. Nombre del piloto:</label>
                        <input type="text" id="p1" name="p1" required>
                    </p>

                    <p>
                        <label for="p2">2. Nombre del circuito mencionado:</label>
                        <input type="text" id="p2" name="p2" required>
                    </p>

                    <p>
                        <label for="p3">3. Predicción meteorológica para el día de la carrera:</label>
                        <input type="text" id="p3" name="p3" required>
                    </p>

                    <p>
                        <label for="p4">4. Líder clasificación al acabar la carrera:</label>
                        <input type="text" id="p4" name="p4" required>
                    </p>

                    <p>
                        <label for="p5">5. Tiempo del ganador:</label>
                        <input type="text" id="p5" name="p5" required>
                    </p>

                    <p>
                        <label for="p6">6. ¿Qué tipo de juego de cartas se ofrece en la página?:</label>
                        <input type="text" id="p6" name="p6" required>
                    </p>

                    <p>
                        <label for="p7">7. ¿En qué ciudad está el circuito del circuito?:</label>
                        <input type="text" id="p7" name="p7" required>
                    </p>

                    <p>
                        <label for="p8">8. ¿En qué año ganó el Rookie del Año?:</label>
                        <input type="text" id="p8" name="p8" required>
                    </p>

                    <p>
                        <label for="p9">9. Número de victorias del piloto:</label>
                        <input type="text" id="p9" name="p9" required>
                    </p>

                    <p>
                        <label for="p10">10. ¿En qué año debutó en MotoGP el piloto mencionado?:</label>
                        <input type="text" id="p10" name="p10" required>
                    </p>
                </fieldset>

                <fieldset>
                    <legend>Evaluación</legend>
                    <p>
                        <label for="propuestas">Propuestas de mejora:</label>
                        <textarea id="propuestas" name="propuestas"></textarea>
                    </p>
                    <p>
                        <label for="dispositivo">Dispositivo usado:</label>
                        <select id="dispositivo" name="dispositivo">
                            <option value="ordenador">Ordenador</option>
                            <option value="tableta">Tableta</option>
                            <option value="telefono">Teléfono</option>
                        </select>
                    </p>
                    <p>
                        <label for="valoracion">Nota Global (0-10):</label>
                        <input type="number" id="valoracion" name="valoracion" min="0" max="10" required>
                    </p>
                </fieldset>
                
                <p><button type="submit" name="btn_terminar">Enviar</button></p>
            </form>
        </section>
        <?php endif; ?>

        <?php if ($paso == 3): ?>
        <section>
            <h2>3. Zona del Facilitador</h2>
            <form action="#" method="post">
                <fieldset>
                    <legend>Informe</legend>
                    <p>
                        <label for="observaciones">Observaciones:</label>
                        <textarea id="observaciones" name="observaciones"></textarea>
                    </p>
                </fieldset>
                <p><button type="submit" name="btn_observacion">Finalizar</button></p>
            </form>
        </section>
        <?php endif; ?>

        <?php if ($paso == 4): ?>
        <section>
            <h2>¡Gracias!</h2>
            <p>Datos guardados correctamente.</p>
            <p><a href="../juegos.html">Volver a Juegos</a></p>
        </section>
        <?php endif; ?>

    </main>
</body>
</html>