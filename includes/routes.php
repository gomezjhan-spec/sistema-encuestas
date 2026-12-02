<?php
declare(strict_types=1);
function route_ids(array $ids): array {
    foreach ($ids as $id) if (!is_scalar($id) || !ctype_digit((string)$id) || (int)$id<1) throw new DomainException('Identificador inválido.');
    if(count($ids)!==20 || count(array_unique(array_map('intval',$ids)))!==20) throw new DomainException('Selecciona exactamente 20 solicitudes distintas.');
    $ids=array_values(array_map('intval',$ids));
    if(count($ids)!==20) throw new DomainException('Selecciona exactamente 20 solicitudes distintas.');
    return $ids;
}
function next_day(): string { return (new DateTimeImmutable('tomorrow'))->format('Y-m-d'); }
function create_route(PDO $pdo,int $actor,int $surveyor,int $point,array $ids): int {
    $ids=route_ids($ids); $pdo->beginTransaction();
    try {
        $s=$pdo->prepare("SELECT u.id_usuario FROM usuarios u JOIN roles r ON r.id_rol=u.id_rol WHERE u.id_usuario=? AND r.nombre='encuestador' AND u.estado='activo'"); $s->execute([$surveyor]); if(!$s->fetch()) throw new DomainException('Encuestador inválido.');
        $s=$pdo->prepare("SELECT id_punto FROM puntos_atencion WHERE id_punto=? AND estado='activo'"); $s->execute([$point]); if(!$s->fetch()) throw new DomainException('Punto inválido.');
        $marks=implode(',',array_fill(0,count($ids),'?'));
        $s=$pdo->prepare("SELECT id_solicitud FROM solicitudes WHERE id_solicitud IN ($marks) AND estado='registrada' ORDER BY id_solicitud FOR UPDATE"); $s->execute($ids); if(count($s->fetchAll())!==20) throw new DomainException('Alguna solicitud ya no está disponible.');
        $s=$pdo->prepare('INSERT INTO rutas(id_encuestador,id_enrutador,id_punto,fecha_entrega) VALUES (?,?,?,?)'); $s->execute([$surveyor,$actor,$point,next_day()]); $route=(int)$pdo->lastInsertId();
        $s=$pdo->prepare('INSERT INTO ruta_solicitudes VALUES (?,?,?)'); $u=$pdo->prepare("UPDATE solicitudes SET estado='asignada' WHERE id_solicitud=?");
        foreach($ids as $i=>$id){$s->execute([$route,$id,$i+1]);$u->execute([$id]);}
        log_event($pdo,$actor,'RUTA_CREADA','Ruta #'.$route.' con 20 solicitudes.'); $pdo->commit(); return $route;
    } catch(Throwable $e){$pdo->rollBack(); throw $e;}
}
function deliver_route(PDO $pdo,int $actor,int $route,int $point): void {
    $pdo->beginTransaction();
    try {
        $s=$pdo->prepare('UPDATE rutas SET entregada_en=NOW(),id_ventanilla=? WHERE id_ruta=? AND id_punto=? AND fecha_entrega<=CURDATE() AND entregada_en IS NULL'); $s->execute([$actor,$route,$point]);
        if($s->rowCount()!==1) throw new DomainException('Ruta no disponible para entrega en este punto o fecha.');
        log_event($pdo,$actor,'RUTA_ENTREGADA','Ruta #'.$route.' entregada.'); $pdo->commit();
    } catch(Throwable $e){$pdo->rollBack(); throw $e;}
}
