<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Analizador SQL</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', 'Inter', system-ui, -apple-system, sans-serif;
            background: #3a3e42;
            color: #d0d4d8;
            min-height: 100vh;
        }

        .topbar {
            background: #2d3033;
            padding: 20px 0;
            text-align: center;
            font-size: 24px;
            font-weight: 500;
            letter-spacing: -0.3px;
            border-bottom: 1px solid #4a4f55;
            color: #d0d4d8;
        }

        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 24px;
        }

        .resumen {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .resumen-box {
            background: #2d3033;
            border-radius: 20px;
            padding: 24px;
            text-align: center;
            border: 1px solid #4a4f55;
            transition: transform 0.2s;
        }

        .resumen-box:hover {
            transform: translateY(-4px);
            border-color: #6a6e73;
        }

        .resumen-box h3 {
            margin: 0 0 12px 0;
            color: #8a8e93;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .resumen-box .numero {
            font-size: 42px;
            font-weight: 600;
            color: #d0d4d8;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
        }

        .box {
            background: #2d3033;
            border-radius: 24px;
            padding: 24px;
            border: 1px solid #4a4f55;
        }

        .box:hover {
            border-color: #6a6e73;
        }

        h2 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #d0d4d8;
            font-size: 18px;
            font-weight: 500;
            letter-spacing: -0.2px;
        }

        textarea {
            width: 100%;
            height: 460px;
            box-sizing: border-box;
            font-family: 'Fira Code', 'Cascadia Code', 'Courier New', monospace;
            font-size: 13px;
            padding: 16px;
            border-radius: 16px;
            border: 1px solid #5a5e63;
            background: #a0a4a8;
            color: #2a2e32;
            resize: vertical;
            overflow-y: auto;
            outline: none;
            line-height: 1.5;
        }

        textarea:focus {
            border-color: #7a7e83;
        }

        textarea::placeholder {
            color: #6a6e73;
        }

        .resultado {
            width: 100%;
            height: 460px;
            box-sizing: border-box;
            font-size: 13px;
            padding: 16px;
            border-radius: 16px;
            background: #909498;
            border: 1px solid #5a5e63;
            color: #000000;
            white-space: pre-wrap;
            overflow-wrap: break-word;
            overflow-y: auto;
            resize: vertical;
            line-height: 1.5;
        }

        .acciones {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        button {
            padding: 10px 24px;
            border: 1px solid #5a5e63;
            background: #4a4f55;
            color: #d0d4d8;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s;
        }

        button:hover {
            background: #5a5e63;
            border-color: #7a7e83;
        }

        input[type="file"] {
            background: #909498;
            color: #2a2e32;
            padding: 8px 16px;
            border-radius: 12px;
            border: 1px solid #5a5e63;
            cursor: pointer;
            font-size: 13px;
        }

        input[type="file"]::-webkit-file-upload-button {
            background: #4a4f55;
            border: 1px solid #5a5e63;
            border-radius: 8px;
            padding: 6px 16px;
            color: #d0d4d8;
            margin-right: 12px;
            cursor: pointer;
        }

        input[type="file"]::-webkit-file-upload-button:hover {
            background: #5a5e63;
        }

        .correcto {
            color: #154715;
            font-weight: 500;
            margin-bottom: 10px;
            font-size: 13px;
        }

        .error-texto {
            color: #8b0000;
            font-weight: 500;
            margin-bottom: 10px;
            font-size: 13px;
        }

        .consulta {
            background: #3a3e42;
            border-left: 3px solid #7a7e83;
            padding: 12px;
            border-radius: 10px;
            margin: 8px 0 12px 0;
            font-family: 'Fira Code', monospace;
            font-size: 12px;
            color: #c0c4c8;
            overflow-x: auto;
            white-space: pre-wrap;
            word-break: break-all;
        }

        .detalle {
            margin-bottom: 8px;
            color: #8a8e93;
            font-size: 12px;
        }

        .mensaje {
            margin-top: 12px;
            font-weight: 400;
            color: #a0d4a0;
            font-size: 13px;
        }

        hr {
            margin: 16px 0;
            border: none;
            height: 1px;
            background: #4a4f55;
        }

        .tabla-datos {
            border-collapse: collapse;
            width: 100%;
            margin: 10px 0;
            background: #f5f7f9;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #c0c5ca;
            font-size: 12px;
        }

        .tabla-datos th {
            padding: 10px 12px;
            text-align: left;
            color: #2a2e32;
            font-weight: 600;
            background: #d0d5da;
            border: 1px solid #c0c5ca;
        }

        .tabla-datos td {
            padding: 8px 12px;
            color: #2a2e32;
            border: 1px solid #c0c5ca;
        }

        .tabla-errores {
            border-collapse: collapse;
            width: 100%;
            margin: 10px 0;
            background: #a0a4a8;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #7a7e83;
            font-size: 12px;
        }

        .tabla-errores th {
            background: #8a8e93;
            padding: 10px 12px;
            text-align: left;
            color: #000000;
            font-weight: 600;
            border: 1px solid #7a7e83;
        }

        .tabla-errores td {
            padding: 8px 12px;
            color: #000000;
            border: 1px solid #7a7e83;
        }

        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #2d3033;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #5a5e63;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #7a7e83;
        }

        @media (max-width: 900px) {
            .grid {
                grid-template-columns: 1fr;
            }
            .resumen {
                gap: 12px;
            }
            .container {
                padding: 0 16px;
            }
            .tabla-datos th, .tabla-datos td,
            .tabla-errores th, .tabla-errores td {
                padding: 6px 8px;
                font-size: 10px;
            }
        }
    </style>
</head>
<body>

<div class="topbar">Analizador SQL | JFlex + CUP</div>

<div class="container">

<?php
$texto = "";
$mensajeArchivo = "";
$totalConsultas = 0;
$totalCorrectas = 0;
$totalErrores = 0;
$resultadosHTML = "";
$erroresTabla = array();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_FILES["archivo_sql"]) && $_FILES["archivo_sql"]["error"] === 0) {
        $nombreArchivo = $_FILES["archivo_sql"]["name"];
        $extension = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
        if ($extension === "txt" || $extension === "sql") {
            $contenidoArchivo = file_get_contents($_FILES["archivo_sql"]["tmp_name"]);
            if ($contenidoArchivo !== false) {
                $texto = $contenidoArchivo;
                $mensajeArchivo = "Archivo cargado: " . htmlspecialchars($nombreArchivo);
            } else {
                $mensajeArchivo = "No se pudo leer el archivo.";
            }
        } else {
            $mensajeArchivo = "Solo se permiten archivos .txt o .sql";
        }
    } elseif (isset($_POST["expresion"])) {
        $texto = $_POST["expresion"];
    }

    $ruta = "C:\\xampp\\htdocs\\Compiladores\\Proyecto1-JFlex-CUP\\src";
    $cupJar = "C:\\xampp\\htdocs\\Compiladores\\tools\\java-cup-11b.jar";

    if (trim($texto) !== "") {
        $consultas = [];
        $buffer = "";
        $lineaInicio = 1;
        $lineaActual = 1;

        $lineas = preg_split('/\r\n|\r|\n/', $texto);

        foreach ($lineas as $linea) {
            if (trim($buffer) === "") {
                $lineaInicio = $lineaActual;
            }
            $buffer .= $linea . "\n";
            if (strpos($linea, ";") !== false) {
                $partes = explode(";", $buffer);
                for ($j = 0; $j < count($partes) - 1; $j++) {
                    $consulta = trim($partes[$j]);
                    if ($consulta !== "") {
                        $consultas[] = ["texto" => $consulta, "linea" => $lineaInicio];
                    }
                    $lineaInicio = $lineaActual + 1;
                }
                $buffer = end($partes);
            }
            $lineaActual++;
        }
        if (trim($buffer) !== "") {
            $consultas[] = ["texto" => trim($buffer), "linea" => $lineaInicio];
        }

        $contador = 0;
        foreach ($consultas as $item) {
            $contador++;
            $totalConsultas++;
            $consultaOriginal = $item["texto"];
            $lineaInicio = $item["linea"];

            $consultaLimpia = trim($consultaOriginal);
            $consultaLimpia = rtrim($consultaLimpia, ';');
            $consultaLimpia = preg_replace('/\s+/', ' ', $consultaLimpia);
            
            if (empty($consultaLimpia)) {
                $totalErrores++;
                $erroresTabla[] = array(
                    'num' => $contador,
                    'linea' => $lineaInicio,
                    'columna' => '-',
                    'error' => 'Consulta vacia',
                    'mensaje' => 'La consulta no contiene sentencias SQL'
                );
                continue;
            }

            $consultaEscapada = str_replace('"', '\\"', $consultaLimpia);
            $cmd = 'cd /d ' . escapeshellarg($ruta) . ' && java -cp ".;' . escapeshellarg($cupJar) . '" Main "' . $consultaEscapada . '" 2>&1';
            $output = shell_exec($cmd);
            $output = trim($output);

            // Verificar si es error
            if (strpos($output, "✘") !== false || strpos($output, "Error") !== false || strpos($output, "error") !== false) {
                $totalErrores++;
                
                $lineaError = $lineaInicio;
                $columnaError = "-";
                $mensajeError = $output;
                
                if (preg_match('/línea\s+(\d+)/i', $output, $matches)) {
                    $lineaError = $lineaInicio + intval($matches[1]) - 1;
                }
                if (preg_match('/columna\s+(\d+)/i', $output, $matches)) {
                    $columnaError = $matches[1];
                }
                
                $erroresTabla[] = array(
                    'num' => $contador,
                    'linea' => $lineaError,
                    'columna' => $columnaError,
                    'error' => 'Error sintactico/lexico',
                    'mensaje' => substr(preg_replace('/\s+/', ' ', $mensajeError), 0, 150)
                );
            } else {
                $totalCorrectas++;
                $resultadosHTML .= '<div class="correcto">Consulta ' . $contador . ': Correcta</div>';
                $resultadosHTML .= '<div class="consulta">' . htmlspecialchars($consultaOriginal) . '</div>';
                if (!empty($output) && $output != "Sentencia válida") {
                    $resultadosHTML .= '<div style="margin-top: 10px;">' . $output . '</div>';
                }
                $resultadosHTML .= '<hr>';
            }
        }
        
        // Mostrar tabla de errores si hay
        if (!empty($erroresTabla)) {
            $resultadosHTML .= '<table class="tabla-errores">';
            $resultadosHTML .= '<thead>';
            $resultadosHTML .= '<tr><th>No.</th><th>Linea</th><th>Columna</th><th>Error</th><th>Mensaje</th></tr>';
            $resultadosHTML .= '</thead><tbody>';
            foreach ($erroresTabla as $error) {
                $resultadosHTML .= '<tr>';
                $resultadosHTML .= '<td>' . $error['num'] . '</td>';
                $resultadosHTML .= '<td>' . $error['linea'] . '</td>';
                $resultadosHTML .= '<td>' . $error['columna'] . '</td>';
                $resultadosHTML .= '<td>' . htmlspecialchars($error['error']) . '</td>';
                $resultadosHTML .= '<td>' . htmlspecialchars($error['mensaje']) . '</td>';
                $resultadosHTML .= '</tr>';
            }
            $resultadosHTML .= '</tbody></table>';
        }
        
        if ($contador === 0) {
            $resultadosHTML = '<div class="detalle" style="text-align: center; padding: 40px;">No se encontraron consultas para analizar.</div>';
        }
    } else {
        $resultadosHTML = '<div class="detalle" style="text-align: center; padding: 40px;">Escriba o cargue una consulta SQL para analizar.</div>';
    }
} else {
    $resultadosHTML = '<div class="detalle" style="text-align: center; padding: 40px;">Los resultados aparecerán aquí después de analizar.</div>';
}
?>

    <div class="resumen">
        <div class="resumen-box"><h3>Total consultas</h3><div class="numero"><?php echo $totalConsultas; ?></div></div>
        <div class="resumen-box"><h3>Correctas</h3><div class="numero"><?php echo $totalCorrectas; ?></div></div>
        <div class="resumen-box"><h3>Errores</h3><div class="numero"><?php echo $totalErrores; ?></div></div>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <div class="grid">
            <div class="box">
                <h2>Consultas SQL</h2>
                <textarea name="expresion" placeholder="Escribe tus consultas SQL aquí...&#10;&#10;create table estudiantes (id int, nombre varchar(50));&#10;select * from estudiantes;&#10;select conteo(*) from estudiantes;"><?php echo htmlspecialchars($texto); ?></textarea>
                <div class="acciones">
                    <input type="file" name="archivo_sql" accept=".txt,.sql">
                    <button type="submit">Analizar</button>
                </div>
                <?php if ($mensajeArchivo !== ""): ?>
                    <div class="mensaje"><?php echo $mensajeArchivo; ?></div>
                <?php endif; ?>
            </div>
            <div class="box">
                <h2>Resultado</h2>
                <div class="resultado"><?php echo $resultadosHTML; ?></div>
            </div>
        </div>
    </form>
</div>

</body>
</html>