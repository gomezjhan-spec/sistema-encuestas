<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/csrf.php';
if (current_user()) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $login = trim($_POST['login'] ?? ''); $password = $_POST['password'] ?? '';
    $stmt = db()->prepare('SELECT u.id_usuario, u.nombres, u.apellidos, u.usuario, u.correo, u.password_hash, u.estado, r.nombre AS role FROM usuarios u JOIN roles r ON r.id_rol=u.id_rol WHERE (u.usuario=? OR u.correo=?) LIMIT 1');
    $stmt->execute([$login, $login]); $row = $stmt->fetch();
    if ($row && $row['estado'] === 'activo' && password_verify($password, $row['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>$row['id_usuario'], 'name'=>$row['nombres'].' '.$row['apellidos'], 'role'=>$row['role'], 'username'=>$row['usuario']];
        log_event(db(), (int)$row['id_usuario'], 'INICIO_SESION', 'El usuario inició sesión.');
        redirect('dashboard.php');
    }
    $error = 'Credenciales incorrectas o usuario inactivo.';
}
$pageTitle = 'Iniciar sesión'; require __DIR__ . '/includes/header.php';
?>
<div class="login-layout"><section class="login-story"><a class="brand" href="login.php"><span class="brand-symbol"><?=ui_icon('route')?></span><span>Encuesta<span class="brand-accent">.</span><small>GESTIÓN TERRITORIAL</small></span></a><div class="story-copy"><span class="story-kicker"><i></i> OPERACIÓN TERRITORIAL / CALI</span><h1>Conectamos<br>solicitudes con<br><em>soluciones.</em></h1><p>Un espacio de trabajo para coordinar la atención ciudadana, organizar las visitas y seguir cada solicitud.</p></div><div class="story-graphic" aria-hidden="true"><svg viewBox="0 0 520 240" fill="none"><g stroke="#a9c7df" opacity=".18"><path d="M0 55h520M0 115h520M0 180h520M60 0v240M140 0v240M220 0v240M300 0v240M380 0v240M460 0v240"/><path d="M0 215L130 60 280 165 520 12M0 90l180 130L390 0" stroke-width="8"/></g><path d="M65 178C130 178 120 85 215 85S310 170 365 120 420 50 462 50" stroke="#8ce6d0" stroke-width="3" stroke-dasharray="7 8" stroke-linecap="round"/><g fill="#8ce6d0" stroke="#173a46" stroke-width="5"><circle cx="65" cy="178" r="9"/><circle cx="215" cy="85" r="9"/><circle cx="365" cy="120" r="9"/><circle cx="462" cy="50" r="9"/></g></svg></div><div class="story-footer"><span>01 / Atención ciudadana</span><span>02 / Operación de campo</span></div></section><section class="login-form-area"><div class="login-panel"><div class="login-intro"><span class="login-icon"><?=ui_icon('lock')?></span><div class="eyebrow">ACCESO AL ESPACIO DE TRABAJO</div><h2>Bienvenido de nuevo.</h2><p>Inicia sesión con tu cuenta institucional.</p></div><?php if($error):?><div class="alert alert-danger" role="alert"><?=e($error)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="mb-3"><label for="login" class="form-label">Usuario o correo</label><input id="login" class="form-control form-control-lg" name="login" autocomplete="username" placeholder="Tu usuario o correo" required autofocus></div><div class="mb-4"><label for="password" class="form-label">Contraseña</label><div class="password-field"><input id="password" class="form-control form-control-lg" type="password" name="password" autocomplete="current-password" placeholder="Introduce tu contraseña" required><button type="button" class="password-toggle" aria-controls="password" aria-pressed="false">Mostrar</button></div></div><button class="btn btn-primary btn-lg w-100 login-submit">Iniciar sesión <?=ui_icon('arrow')?></button></form><p class="login-help"><?=ui_icon('lock')?> Acceso exclusivo para personal autorizado.</p></div><div class="login-bottom">Sistema de gestión de encuestas · Cali, Colombia</div></section></div><?php require __DIR__.'/includes/footer.php';?>
