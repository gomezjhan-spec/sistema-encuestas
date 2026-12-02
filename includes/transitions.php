<?php
declare(strict_types=1);
function transition_request(PDO $pdo,int $actor,string $role,int $id,string $action): void {
 $pdo->beginTransaction();
 try {
  $s=$pdo->prepare('SELECT estado FROM solicitudes WHERE id_solicitud=? FOR UPDATE');$s->execute([$id]);$state=$s->fetchColumn();
  if($role==='encuestador'&&$action==='visitada'&&$state==='asignada'){
   $s=$pdo->prepare('SELECT r.id_ruta FROM rutas r JOIN ruta_solicitudes d USING(id_ruta) WHERE d.id_solicitud=? AND r.id_encuestador=? AND r.entregada_en IS NOT NULL');$s->execute([$id,$actor]);
   if(!$s->fetchColumn())throw new DomainException('La solicitud no pertenece a una ruta entregada a tu perfil.');
   $next='en_revision';$event='VISITA_REGISTRADA';
  }elseif($role==='calidad'&&$action==='aprobar'&&$state==='en_revision'){$next='finalizada';$event='REVISION_APROBADA';}
  elseif($role==='calidad'&&$action==='devolver'&&$state==='en_revision'){$next='asignada';$event='REVISION_DEVUELTA';}
  else throw new DomainException('Transición no permitida para el estado o perfil actual.');
  $s=$pdo->prepare('UPDATE solicitudes SET estado=? WHERE id_solicitud=?');$s->execute([$next,$id]);
  log_event($pdo,$actor,$event,'Solicitud #'.$id.' pasó de '.$state.' a '.$next.'.',$id);$pdo->commit();
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
}
