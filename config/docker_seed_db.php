<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/db.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Sembrador de Datos - Docker</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; margin: 40px; background: #f4f6f8; color: #333; }
        .container { max-width: 800px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h1 { color: #388e7a; border-bottom: 2px solid #388e7a; padding-bottom: 10px; }
        h3 { color: #d16b5a; margin-top: 20px; }
        .success { color: green; font-weight: bold; }
        .info { color: #555; }
        hr { border: 0; border-top: 1px solid #ddd; margin: 20px 0; }
        a { color: #388e7a; text-decoration: none; font-weight: bold; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class='container'>
    <h1>Sembrando Datos de Prueba (Seed Database)...</h1>";

try {
    // 1. Usuarios a crear
    $usuariosData = [
        [
            'email' => 'admin@ibtrailrunning.com',
            'password' => 'admin123',
            'nombre' => 'Admin',
            'apellido' => 'Entrenador',
            'rol' => 'admin',
            'dni' => '99999999',
            'telefono' => '1199999999'
        ],
        [
            'email' => 'entrenador.total@ibtrailrunning.com',
            'password' => 'entrenador123',
            'nombre' => 'Carlos',
            'apellido' => 'Total',
            'rol' => 'entrenador_total',
            'dni' => '88888888',
            'telefono' => '1188888888'
        ],
        [
            'email' => 'entrenador.medio@ibtrailrunning.com',
            'password' => 'entrenador123',
            'nombre' => 'María',
            'apellido' => 'Intermedia',
            'rol' => 'entrenador_intermedio',
            'dni' => '77777777',
            'telefono' => '1177777777'
        ],
        [
            'email' => 'entrenador.limitado@ibtrailrunning.com',
            'password' => 'entrenador123',
            'nombre' => 'Juan',
            'apellido' => 'Limitado',
            'rol' => 'entrenador_limitado',
            'dni' => '66666666',
            'telefono' => '1166666666'
        ],
        [
            'email' => 'alumno@ibtrailrunning.com',
            'password' => 'alumno123',
            'nombre' => 'Lucas',
            'apellido' => 'Corredor',
            'rol' => 'alumno',
            'dni' => '11111111',
            'telefono' => '1155555555'
        ]
    ];

    $insertUser = $pdo->prepare("
        INSERT INTO usuarios (email, password_hash, nombre, apellido, rol, dni, telefono, debe_cambiar_password)
        VALUES (?, ?, ?, ?, ?, ?, ?, 0)
    ");

    $trainerIds = [];
    $alumnoUserId = null;

    foreach ($usuariosData as $usr) {
        // Verificar si el usuario ya existe
        $stmtCheck = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmtCheck->execute([$usr['email']]);
        $existingId = $stmtCheck->fetchColumn();

        if (!$existingId) {
            $hash = password_hash($usr['password'], PASSWORD_DEFAULT);
            $insertUser->execute([
                $usr['email'],
                $hash,
                $usr['nombre'],
                $usr['apellido'],
                $usr['rol'],
                $usr['dni'],
                $usr['telefono']
            ]);
            $userId = $pdo->lastInsertId();
            echo "<p class='success'>✔ Usuario creado: {$usr['email']} (Rol: {$usr['rol']}) con contraseña '{$usr['password']}'</p>";
        } else {
            $userId = $existingId;
            echo "<p class='info'>ℹ El usuario {$usr['email']} ya existía (ID: {$userId})</p>";
        }

        // Guardar IDs de entrenadores para asociar al alumno
        if (in_array($usr['rol'], ['admin', 'entrenador_total'])) {
            $trainerIds[] = $userId;
        }
        if ($usr['rol'] === 'alumno') {
            $alumnoUserId = $userId;
        }
    }

    // 2. Crear el perfil del alumno si no existe
    if ($alumnoUserId) {
        $stmtCheckPerfil = $pdo->prepare("SELECT id FROM alumno_perfil WHERE usuario_id = ?");
        $stmtCheckPerfil->execute([$alumnoUserId]);
        $perfilId = $stmtCheckPerfil->fetchColumn();

        if (!$perfilId) {
            // Asignar al primer entrenador o administrador
            $entrenadorId = !empty($trainerIds) ? $trainerIds[0] : null;

            $insertPerfil = $pdo->prepare("
                INSERT INTO alumno_perfil (
                    usuario_id, dni, telefono, fecha_nacimiento, plan_tipo, nivel, 
                    observaciones_medicas, activo, ddjj_aceptada, ddjj_fecha_aceptacion, 
                    certificado_medico_estado, entrenador_id, sexo
                ) VALUES (?, '11111111', '1155555555', '1995-05-15', 'Pase Libre', 'Avanzado', 
                         'Sin observaciones', 1, 1, NOW(), 'aprobado', ?, 'M')
            ");
            $insertPerfil->execute([$alumnoUserId, $entrenadorId]);
            echo "<p class='success'>✔ Perfil de Alumno creado y asignado al Entrenador ID: {$entrenadorId}</p>";
        } else {
            echo "<p class='info'>ℹ El perfil del alumno ya existía.</p>";
        }
    }

    echo "<h3>Resumen de Credenciales para pruebas:</h3>";
    echo "<ul>
        <li><strong>Administrador:</strong> admin@ibtrailrunning.com / admin123</li>
        <li><strong>Entrenador Total:</strong> entrenador.total@ibtrailrunning.com / entrenador123</li>
        <li><strong>Entrenador Intermedio:</strong> entrenador.medio@ibtrailrunning.com / entrenador123</li>
        <li><strong>Entrenador Limitado:</strong> entrenador.limitado@ibtrailrunning.com / entrenador123</li>
        <li><strong>Alumno:</strong> alumno@ibtrailrunning.com / alumno123</li>
    </ul>";

    echo "<h2>¡Siembra completada con éxito!</h2>";
    echo '<p><a href="/login.php">Ir al Login de la aplicación</a></p>';

} catch (PDOException $e) {
    echo "<p class='error'>✘ Error al sembrar base de datos: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "</div>
</body>
</html>";
?>
