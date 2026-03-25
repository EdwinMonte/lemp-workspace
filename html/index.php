<?php
$host = 'mariadb'; // El nombre del contenedor en docker-compose
$db   = 'tec';
$user = 'tec';
$pass = 'Tec123';

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass);
    
    // Configurar PDO para que lance excepciones en caso de error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<div style='font-family: sans-serif; text-align: center; margin-top: 50px;'>";
    echo "<h1>✅ ¡Conexión Exitosa!</h1>";
    echo "<p>Conectado a la base de datos: <strong>" . htmlspecialchars($db) . "</strong></p>";
    
    // Provocar un error intencional (comentado) para que pruebes tus logs más tarde:
    // echo $variable_no_definida; 
    
    echo "</div>";

} catch (PDOException $e) {
    echo "<h1 style='color: red;'>❌ Error de conexión: " . $e->getMessage() . "</h1>";
    // Registrar el error en el log de PHP
    error_log("Error de conexión a la BD: " . $e->getMessage());
}
?>