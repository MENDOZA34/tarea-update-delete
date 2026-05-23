<?php declare(strict_types=1);

// 1. Configuración de conexión
$host = 'localhost';
$db = 'proyecto';
$user = 'root';
$password = '';
$charset = 'utf8mb4';

// 2. Construcción del DSN
$dsn = 'mysql:host=' . $host . ';dbname=' . $db . ';charset=' . $charset;

// 3. Opciones de PDO
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    // 4. Crear conexión
    $pdo = new PDO($dsn, $user, $password, $options);

    // 5. Datos que vamos a actualizar
    $id = 1;
    $primerNombre = 'Kamek Kanek';
    $primerApellido = 'Yoshi dopi';
    $alias = 'kameyoshi2';

    // 6. Consulta UPDATE
    $sql = 'UPDATE usuario 
            SET PRIMER_NOMBRE = :PRIMER_NOMBRE,
                PRIMER_APELLIDO = :PRIMER_APELLIDO,
                ALIAS = :ALIAS
            WHERE ID = :ID';

    // 7. Preparar la consulta
    $stmt = $pdo->prepare($sql);

    // 8. Ejecutar la consulta
    $resultado = $stmt->execute([
        'PRIMER_NOMBRE' => $primerNombre,
        'PRIMER_APELLIDO' => $primerApellido,
        'ALIAS' => $alias,
        'ID' => $id
    ]);

    // 9. Verificar si se actualizó
    if ($resultado) {
        echo 'Registro actualizado correctamente.<br>';
        echo 'ID actualizado: ' . $id;
    }

} catch (PDOException $e) {
    echo 'Error al actualizar el registro: ' . $e->getMessage();
}