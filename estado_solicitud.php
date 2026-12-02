<?php
require __DIR__.'/includes/auth.php';require __DIR__.'/includes/csrf.php';require __DIR__.'/includes/transitions.php';require_role(['encuestador','calidad']);
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
verify_csrf();$role=current_user()['role'];$id=(int)($_POST['id']??0);$route=(int)($_POST['route']??0);
try{transition_request(db(),(int)current_user()['id'],$role,$id,(string)($_POST['action']??''));flash('success','Estado actualizado correctamente.');}catch(DomainException $e){flash('warning',$e->getMessage());}catch(Throwable $e){error_log($e->getMessage());flash('danger','No fue posible guardar el cambio.');}
redirect($role==='encuestador'?'ruta.php?id='.$route:'solicitudes.php?estado=en_revision');
