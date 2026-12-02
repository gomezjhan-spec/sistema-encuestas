<?php
require_once __DIR__.'/includes/auth.php';
require_once __DIR__.'/includes/csrf.php';
require_role('administrador');
$pdo=db();
$profileOptions=$pdo->query('SELECT id_rol,nombre,descripcion FROM roles ORDER BY id_rol')->fetchAll();
$profileIds=array_map('intval',array_column($profileOptions,'id_rol'));
$errors=[];
$values=['nombres'=>'','apellidos'=>'','usuario'=>'','correo'=>'','id_rol'=>''];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 foreach($values as $key=>$unused)$values[$key]=is_string($_POST[$key]??null)?trim($_POST[$key]):'';
 $password=is_string($_POST['password']??null)?$_POST['password']:'';
 $role=ctype_digit($values['id_rol'])?(int)$values['id_rol']:0;
 foreach(['nombres'=>100,'apellidos'=>100,'usuario'=>60,'correo'=>150] as $key=>$limit){
  if($values[$key]===''||strlen($values[$key])>$limit)$errors[]='Verifica el campo '.$key.'.';
 }
 if(!preg_match('/^[a-zA-Z0-9_.-]{3,60}$/',$values['usuario']))$errors[]='El usuario debe tener entre 3 y 60 caracteres: letras, números, punto, guion o guion bajo.';
 if(!filter_var($values['correo'],FILTER_VALIDATE_EMAIL))$errors[]='Introduce un correo válido.';
 if(strlen($password)<12||strlen($password)>72)$errors[]='La contraseña debe tener entre 12 y 72 caracteres.';
 if(!in_array($role,$profileIds,true))$errors[]='Selecciona uno de los perfiles disponibles.';
 if(!$errors){
  $pdo->beginTransaction();
  try{
   $s=$pdo->prepare('INSERT INTO usuarios(id_rol,nombres,apellidos,usuario,correo,password_hash,estado,fecha_creacion) VALUES(?,?,?,?,?,?,\'activo\',NOW())');
   $s->execute([$role,$values['nombres'],$values['apellidos'],$values['usuario'],$values['correo'],password_hash($password,PASSWORD_DEFAULT)]);
   log_event($pdo,(int)current_user()['id'],'USUARIO_CREADO','Se creó la cuenta '.$values['usuario'].'.');
   $pdo->commit();flash('success','Usuario creado correctamente.');redirect('usuarios.php');
  }catch(Throwable $ex){
   if($pdo->inTransaction())$pdo->rollBack();
   if($ex instanceof PDOException && $ex->getCode()==='23000')$errors[]='El usuario o correo ya existe. Elige otro.';
   else{error_log($ex->getMessage());$errors[]='No se pudo crear la cuenta. Intenta nuevamente.';}
  }
 }
}
$accounts=$pdo->query('SELECT u.id_usuario,u.nombres,u.apellidos,u.usuario,u.correo,u.estado,r.nombre AS role FROM usuarios u JOIN roles r ON r.id_rol=u.id_rol ORDER BY u.id_usuario DESC')->fetchAll();
$activeAccounts=count(array_filter($accounts,fn($account)=>$account['estado']==='activo'));
$pageTitle='Usuarios y perfiles';require __DIR__.'/includes/header.php';
?>
<div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4"><div><div class="eyebrow">ADMINISTRACIÓN / ACCESOS</div><h1 class="page-title">Usuarios y perfiles</h1><p class="text-secondary mb-0">Gestiona las cuentas institucionales y sus permisos.</p></div><span class="status-pill success"><?=count($profileOptions)?> perfiles disponibles</span></div>
<div class="row g-3 mb-4"><div class="col-sm-4"><div class="content-card compact-stat"><span class="stat-icon"><?=ui_icon('users')?></span><div><div class="stat-label">Total de cuentas</div><strong><?=count($accounts)?></strong></div></div></div><div class="col-sm-4"><div class="content-card compact-stat"><span class="stat-icon"><?=ui_icon('lock')?></span><div><div class="stat-label">Cuentas activas</div><strong><?=$activeAccounts?></strong></div></div></div><div class="col-sm-4"><div class="content-card compact-stat"><span class="stat-icon"><?=ui_icon('grid')?></span><div><div class="stat-label">Perfiles</div><strong><?=count($profileOptions)?></strong></div></div></div></div>
<?php if($errors):?><div class="alert alert-danger" role="alert"><strong>Revisa los datos:</strong><ul class="mb-0"><?php foreach($errors as $error):?><li><?=e($error)?></li><?php endforeach;?></ul></div><?php endif;?>
<div class="row g-4 align-items-start"><div class="col-12 col-xl-5"><section class="content-card"><h2 class="section-title">Crear usuario</h2><p class="section-meta">Define sus datos, contraseña inicial y perfil.</p>
<?php if(!$profileOptions):?><div class="alert alert-warning">No hay perfiles configurados. Comprueba la instalación de la base de datos.</div><?php endif;?>
<form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<div class="row g-3"><?php foreach(['nombres'=>['Nombres',100],'apellidos'=>['Apellidos',100],'usuario'=>['Usuario',60],'correo'=>['Correo',150]] as $field=>[$fieldLabel,$limit]):?><div class="<?=$field==='nombres'||$field==='apellidos'?'col-sm-6':'col-12'?>"><label for="<?=$field?>" class="form-label"><?=e($fieldLabel)?></label><input class="form-control" id="<?=$field?>" name="<?=$field?>" type="<?=$field==='correo'?'email':'text'?>" maxlength="<?=$limit?>" value="<?=e($values[$field])?>" autocomplete="<?=$field==='usuario'?'off':($field==='correo'?'email':($field==='nombres'?'given-name':'family-name'))?>" required></div><?php endforeach;?>
<div class="col-12"><label for="new-user-password" class="form-label">Contraseña inicial</label><div class="password-field"><input class="form-control" id="new-user-password" type="password" name="password" minlength="12" maxlength="72" autocomplete="new-password" required><button type="button" class="password-toggle" aria-controls="new-user-password" aria-pressed="false">Mostrar</button></div><div class="form-text">Entre 12 y 72 caracteres.</div></div>
<div class="col-12"><label for="id_rol" class="form-label">Perfil</label><select class="form-select" id="id_rol" name="id_rol" required><option value="">Selecciona un perfil</option><?php foreach($profileOptions as $profile):?><option value="<?=(int)$profile['id_rol']?>" <?=((int)$values['id_rol']===(int)$profile['id_rol'])?'selected':''?>><?=e(ucfirst($profile['nombre']))?></option><?php endforeach;?></select><div class="form-text">El perfil determina los módulos accesibles.</div></div>
<div class="col-12"><button class="btn btn-primary w-100" <?=$profileOptions?'':'disabled'?>><?=ui_icon('plus')?> Crear cuenta</button></div></div></form></section></div>
<div class="col-12 col-xl-7"><section class="content-card"><div class="d-flex align-items-start justify-content-between gap-2 mb-3"><div><h2 class="section-title mb-1">Cuentas registradas</h2><p class="section-meta mb-0">Directorio de usuarios del sistema.</p></div><span class="status-pill info"><?=count($accounts)?></span></div><label for="account-search" class="visually-hidden">Buscar cuenta</label><input class="form-control mb-3" id="account-search" type="search" placeholder="Buscar nombre, usuario o perfil" data-account-search>
<div class="account-directory" data-account-directory><?php foreach($accounts as $account):?><article class="account-row" data-account-row><span class="account-avatar"><?=e(strtoupper(substr($account['nombres'],0,1)))?></span><div class="account-details"><strong><?=e($account['nombres'].' '.$account['apellidos'])?></strong><span>@<?=e($account['usuario'])?></span><small><?=e($account['correo'])?></small></div><div class="account-meta"><span class="account-role"><?=e(ucfirst($account['role']))?></span><span class="status-pill <?=$account['estado']==='activo'?'success':'danger'?>"><?=$account['estado']==='activo'?'Activa':'Inactiva'?></span></div></article><?php endforeach;?></div><p class="empty-state" data-account-empty <?=$accounts?'hidden':''?>>No se encontraron cuentas.</p></section></div></div>
<?php require __DIR__.'/includes/footer.php';?>
