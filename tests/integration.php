<?php
if(PHP_SAPI!=='cli'||getenv('RUN_INTEGRATION')!=='1')exit(1);
require __DIR__.'/../includes/functions.php';require __DIR__.'/../includes/routes.php';require __DIR__.'/../includes/transitions.php';$p=db();
// Exclusivamente BD efímera de CI: comprobar que no existen solicitudes.
if((int)$p->query('SELECT COUNT(*) FROM solicitudes')->fetchColumn()!==0)throw new RuntimeException('Se requiere BD vacía de pruebas');
$ids=$p->query('SELECT u.usuario,u.id_usuario FROM usuarios u')->fetchAll(PDO::FETCH_KEY_PAIR);$s=$p->prepare("INSERT INTO solicitudes(id_usuario,id_punto,nombres,apellidos,celular,direccion,barrio,comuna,latitud,longitud) VALUES (?,1,'Prueba','Sintética','3000000000','Demo','Demo','1',3.45,-76.53)");$requests=[];for($i=0;$i<20;$i++){$s->execute([$ids['ventanilla']]);$requests[]=(int)$p->lastInsertId();}$r=create_route($p,(int)$ids['enrutador'],(int)$ids['encuestador'],1,$requests);if((int)$p->query('SELECT COUNT(*) FROM ruta_solicitudes')->fetchColumn()!==20)throw new RuntimeException('Carga incorrecta');echo "PASS asignación transaccional\n";
try{create_route($p,(int)$ids['enrutador'],(int)$ids['encuestador'],1,$requests);throw new RuntimeException('Duplicado aceptado');}catch(DomainException){echo "PASS no duplica solicitudes\n";}
try{deliver_route($p,(int)$ids['ventanilla'],$r,1);throw new RuntimeException('Entrega anticipada aceptada');}catch(DomainException){echo "PASS bloquea entrega anticipada\n";}
$p->exec('UPDATE rutas SET fecha_entrega=CURDATE()');try{deliver_route($p,(int)$ids['ventanilla'],$r,2);throw new RuntimeException('Punto incorrecto aceptado');}catch(DomainException){echo "PASS bloquea punto incorrecto\n";}
deliver_route($p,(int)$ids['ventanilla'],$r,1);if(!$p->query('SELECT entregada_en FROM rutas')->fetchColumn())throw new RuntimeException('Entrega no registrada');echo "PASS entrega registrada\n";

transition_request($p,(int)$ids['encuestador'],'encuestador',$requests[0],'visitada');
transition_request($p,(int)$ids['calidad'],'calidad',$requests[0],'devolver');
transition_request($p,(int)$ids['encuestador'],'encuestador',$requests[0],'visitada');
transition_request($p,(int)$ids['calidad'],'calidad',$requests[0],'aprobar');
$s=$p->prepare('SELECT estado FROM solicitudes WHERE id_solicitud=?');$s->execute([$requests[0]]);if($s->fetchColumn()!=='finalizada')throw new RuntimeException('Cierre incorrecto');echo "PASS visita, devolución y revisión final\n";
