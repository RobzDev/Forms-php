<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados del Servidor</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Estilos específicos para la vista de datos, integrados en la misma paleta */
        .result-card {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .result-item {
            display: flex;
            border-bottom: 1px solid #eee;
            padding: 0.75rem 0;
            align-items: center;
        }
        .result-item:last-child { border-bottom: none; }
        .result-label { 
            font-weight: 600; 
            width: 250px; 
            color: var(--primary-color); 
        }
        .result-value { 
            flex: 1; 
            color: var(--text-color); 
            word-break: break-all;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2><i class="bi bi-server"></i> Datos Procesados por PHP</h2>

        <?php
        // 1. Verificación del Método HTTP
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            echo "<h3><i class='bi bi-list-check'></i> Carga Útil (Payload) de Texto</h3>";
            echo "<div class='result-card'>";
            
            // 2. Iteración sobre la variable superglobal $_POST
            foreach ($_POST as $key => $value) {
                // Sanitización de la clave
                $safe_key = htmlspecialchars($key);
                
                // 3. Manejo de tipos de datos (Strings vs Arrays)
                if (is_array($value)) {
                    // Si es un arreglo (ej. checkbox[]), concatenamos los valores
                    $safe_value = htmlspecialchars(implode(", ", $value));
                } else {
                    $safe_value = htmlspecialchars($value);
                }

                // Ejecución condicional de seguridad: Ocultar la contraseña real
                if ($key === 'dato_password' && !empty($safe_value)) {
                    $safe_value = "******** <span style='font-size:0.8em; color:var(--secondary-color);'>(Oculto por el backend)</span>";
                }

                // Impresión estructurada en HTML
                echo "<div class='result-item'>";
                echo "<div class='result-label'><i class='bi bi-check2-square'></i> {$safe_key}</div>";
                echo "<div class='result-value'>" . ($safe_value !== "" ? $safe_value : "<em>Vacio</em>") . "</div>";
                echo "</div>";
            }
            echo "</div>";

            // 4. Procesamiento de Archivos Binarios ($_FILES)
            if (isset($_FILES['dato_archivo']) && $_FILES['dato_archivo']['error'] === UPLOAD_ERR_OK) {
                echo "<h3><i class='bi bi-file-earmark-binary'></i> Metadatos del Archivo</h3>";
                echo "<div class='result-card'>";
                
                $file_name = htmlspecialchars($_FILES['dato_archivo']['name']);
                $file_size_kb = round($_FILES['dato_archivo']['size'] / 1024, 2); 
                $file_type = htmlspecialchars($_FILES['dato_archivo']['type']);
                $tmp_path = htmlspecialchars($_FILES['dato_archivo']['tmp_name']);

                echo "<div class='result-item'><div class='result-label'>Nombre Original:</div><div class='result-value'>{$file_name}</div></div>";
                echo "<div class='result-item'><div class='result-label'>Tamaño:</div><div class='result-value'>{$file_size_kb} KB</div></div>";
                echo "<div class='result-item'><div class='result-label'>Tipo MIME:</div><div class='result-value'>{$file_type}</div></div>";
                echo "<div class='result-item'><div class='result-label'>Ruta Temporal (Docker):</div><div class='result-value'>{$tmp_path}</div></div>";
                
                echo "</div>";
            } elseif (isset($_FILES['dato_archivo']) && $_FILES['dato_archivo']['error'] !== UPLOAD_ERR_NO_FILE) {
                // Captura de errores de subida (ej. excede tamaño máximo de php.ini)
                echo "<p style='color:red;'><i class='bi bi-exclamation-triangle'></i> Código de error de carga: " . $_FILES['dato_archivo']['error'] . "</p>";
            }

        } else {
            // Manejo de peticiones GET directas al archivo .php
            echo "<div class='result-card'><p><i class='bi bi-info-circle'></i> Se requiere una petición POST para visualizar datos.</p></div>";
        }
        ?>

        <div class="form-actions">
            <a href="index.html" class="btn btn-primary" style="text-decoration: none;">
                <i class="bi bi-arrow-left"></i> Volver al Formulario
            </a>
        </div>
    </div>

</body>
</html>