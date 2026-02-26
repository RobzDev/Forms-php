<?php
$host = 'db'; // Nombre del servicio en docker-compose.yml
$user = 'robe';
$pass = 'cisco';
$db   = 'form_db';

// 1. Probar conexión a MySQL
$conn = new mysqli($host, $user, $pass, $db);

echo "<h2>Estado del Entorno</h2>";

// Verificar PHP-FPM y Nginx
echo "<p><strong>Servidor Web:</strong> Nginx operando con PHP " . phpversion() . " <span style='color:green;'>✔</span></p>";

// Verificar Conexión a Base de Datos
if ($conn->connect_error) {
    echo "<p style='color:red;'><strong>Error de conexión a MySQL:</strong> " . $conn->connect_error . "</p>";
} else {
    echo "<p><strong>Conexión a MySQL:</strong> Exitosa <span style='color:green;'>✔</span></p>";
}

// 2. Mostrar extensiones cargadas (para confirmar el Dockerfile)
echo "<h3>Extensiones Críticas:</h3>";
echo "<ul>";
echo "<li>MySQLi: " . (extension_loaded('mysqli') ? "Instalada ✔" : "No encontrada ✘") . "</li>";
echo "<li>PDO MySQL: " . (extension_loaded('pdo_mysql') ? "Instalada ✔" : "No encontrada ✘") . "</li>";
echo "</ul>";
?>