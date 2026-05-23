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

    // 5. ID del usuario que vamos a eliminar
    $id = 1;

    // 6. Consulta DELETE
    $sql = 'DELETE FROM usuario WHERE ID = :ID';

    // 7. Preparar consulta
    $stmt = $pdo->prepare($sql);

    // 8. Ejecutar consulta
    $stmt->execute([
        'ID' => $id
    ]);

    // 9. Verificar cuántas filas eliminó
    $filasEliminadas = $stmt->rowCount();

    if ($filasEliminadas > 0) {
        echo 'Registro eliminado correctamente.<br>';
        echo 'Filas eliminadas: ' . $filasEliminadas . '<br>';
        echo 'ID eliminado: ' . $id;
    } else {
        echo 'No se eliminó ningún registro.<br>';
        echo 'Puede ser que el ID no exista.';
    }

} catch (PDOException $e) {
    echo 'Error al eliminar el registro: ' . $e->getMessage();
}