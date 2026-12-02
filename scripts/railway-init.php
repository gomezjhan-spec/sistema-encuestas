<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require __DIR__.'/../config/database.php';
$root=getenv('DB_BOOTSTRAP_PASS');
if($root!==false&&$root!==''){
    if(DB_USER!=='encuestas_app'||DB_NAME!=='sistema_encuestas'||!preg_match('/^[A-Za-z0-9_-]{24,72}$/',DB_PASS))throw new RuntimeException('Configuración de arranque inválida.');
    $admin=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4','root',$root,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $admin->exec("CREATE USER IF NOT EXISTS 'encuestas_app'@'%' IDENTIFIED BY ".$admin->quote(DB_PASS));
    $admin->exec("GRANT SELECT, INSERT, UPDATE, CREATE, INDEX, REFERENCES, ALTER ON `sistema_encuestas`.* TO 'encuestas_app'@'%'");
    unset($admin);
}
$pdo=db();
foreach(['schema.sql','entrega2.sql'] as $file)$pdo->exec(file_get_contents(__DIR__.'/../database/'.$file));
$accounts=['admin'=>['administrador','ADMIN'],'ventanilla'=>['ventanilla','VENTANILLA'],'enrutador'=>['enrutador','ENRUTADOR'],'encuestador'=>['encuestador','ENCUESTADOR'],'calidad'=>['calidad','CALIDAD']];
$insert=$pdo->prepare("INSERT INTO usuarios(id_rol,nombres,apellidos,usuario,correo,password_hash) SELECT id_rol,?, ?,?, ?,? FROM roles WHERE nombre=? AND NOT EXISTS(SELECT 1 FROM usuarios WHERE usuario=?)");
foreach($accounts as $login=>[$role,$key]){
    $pass=getenv('BOOTSTRAP_'.$key);
    if($pass===false||$pass==='')continue;
    if(strlen($pass)<20||strlen($pass)>72)throw new RuntimeException('Contraseña inicial inválida.');
    $insert->execute(['Cuenta',ucfirst($role),$login,$login.'@encuestas.local',password_hash($pass,PASSWORD_DEFAULT),$role,$login]);
}
if((int)$pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn()===0)throw new RuntimeException('No se configuraron cuentas iniciales.');
echo "Esquema listo; cuentas existentes conservadas.\n";
