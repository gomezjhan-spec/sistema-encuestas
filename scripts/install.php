<?php
// Solo CLI. Importar esquema y migración; no borra datos.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__.'/../config/database.php';
$pdo=db();
foreach (['schema.sql','entrega2.sql'] as $file) $pdo->exec(file_get_contents(__DIR__.'/../database/'.$file));
$password=getenv('DEMO_PASSWORD');
if ($password !== false && $password !== '') {
    if (strlen($password)<12) throw new RuntimeException('DEMO_PASSWORD debe tener al menos 12 caracteres');
    $stmt=$pdo->prepare('INSERT IGNORE INTO usuarios(id_rol,nombres,apellidos,usuario,correo,password_hash) SELECT id_rol,?, ?,?,CONCAT(?,\'@encuestas.local\'),? FROM roles WHERE nombre=?');
    foreach (['administrador','ventanilla','encuestador','calidad','enrutador'] as $role) { $login=$role==='administrador'?'admin':$role; $stmt->execute(['Demo',ucfirst($role),$login,$login,password_hash($password,PASSWORD_DEFAULT),$role]); }
}
echo "Esquema y migración aplicados. Las cuentas existentes no se modificaron.\n";
