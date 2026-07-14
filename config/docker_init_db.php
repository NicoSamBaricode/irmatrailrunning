<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html>
<head>
    <title>Inicialización de Base de Datos - Docker</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; margin: 40px; background: #f4f6f8; color: #333; }
        .container { max-width: 800px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h1 { color: #388e7a; border-bottom: 2px solid #388e7a; padding-bottom: 10px; }
        h3 { color: #d16b5a; margin-top: 20px; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .info { color: #555; }
        hr { border: 0; border-top: 1px solid #ddd; margin: 20px 0; }
        a { color: #388e7a; text-decoration: none; font-weight: bold; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class='container'>
    <h1>Iniciando inicialización de la Base de Datos...</h1>";

$scripts = [
    __DIR__ . '/setup.php',
    __DIR__ . '/../create_config_ia.php',
    __DIR__ . '/../alter_config_ia.php',
    __DIR__ . '/../update_db.php',
    __DIR__ . '/../update_db_roles_and_races.php',
    __DIR__ . '/../update_db_plantillas.php',
    __DIR__ . '/../update_db_metrics.php',
    __DIR__ . '/../update_db_strava.php',
    __DIR__ . '/../update_db_strava_fields.php',
    __DIR__ . '/../update_db_custom_objectives.php',
    __DIR__ . '/../update_db_audit_notifications.php',
    __DIR__ . '/../update_db_notif_eliminada.php',
    __DIR__ . '/../migracion_mejoras.php'
];

foreach ($scripts as $script) {
    if (file_exists($script)) {
        echo "<h3>Ejecutando script: " . basename($script) . "</h3>";
        echo "<div class='info'>";
        
        // Usamos buffering para capturar los outputs de los scripts individuales
        ob_start();
        try {
            include $script;
            $output = ob_get_clean();
            echo $output;
            echo "<p class='success'>✔ Ejecutado con éxito.</p>";
        } catch (Exception $e) {
            ob_end_clean();
            echo "<p class='error'>✘ Error en " . basename($script) . ": " . htmlspecialchars($e->getMessage()) . "</p>";
        }
        
        echo "</div><hr>";
    } else {
        echo "<p style='color: orange;'>⚠️ Script no encontrado: " . htmlspecialchars(basename($script)) . "</p><hr>";
    }
}

echo "<h2>¡Inicialización completa de la Base de Datos!</h2>";
echo '<p style="font-size: 1.1em; margin-bottom: 20px;">👉 <strong><a href="/config/docker_seed_db.php" style="background: #d16b5a; color: #fff; padding: 10px 15px; border-radius: 4px; display: inline-block;">Sembrar Datos de Prueba (Usuarios demo)</a></strong></p>';
echo '<p><a href="/login.php">Ir al Login de la aplicación</a></p>';
echo "</div>
</body>
</html>";
?>
