<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? APP_NAME;
$headerUser = current_user(); $headerNotice = get_flash();
$headerActivePage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$headerNav = [
 ['Vista general','dashboard.php','grid',null],
 ['Nueva solicitud','nueva_solicitud.php','plus',['administrador','ventanilla']],
 ['Solicitudes','solicitudes.php','list',['administrador','ventanilla','enrutador','calidad']],
 ['Bitácora diaria','bitacora.php','calendar',['administrador','enrutador']],
 ['Hojas de ruta','rutas.php','route',['administrador','enrutador','ventanilla','encuestador']],
 ['Puntos de atención','puntos.php','pin',null],
 ['Informes PDF','reporte.php','report','administrador'],
 ['Usuarios y perfiles','usuarios.php','users','administrador'],
 ['Mi cuenta','cuenta.php','lock',null],
];
function ui_icon(string $name): string {
 $paths=['grid'=>'<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/>','plus'=>'<rect x="3" y="3" width="18" height="18" rx="5"/><path d="M12 8v8M8 12h8"/>','list'=>'<rect x="4" y="3" width="16" height="18" rx="3"/><path d="M8 8h8M8 12h8M8 16h5"/>','calendar'=>'<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4M17 3v4M3 10h18M8 15h3"/>','route'=>'<circle cx="6" cy="5" r="2"/><circle cx="18" cy="19" r="2"/><path d="M8 5h8a4 4 0 0 1 0 8H8a3 3 0 0 0 0 6h8"/>','pin'=>'<path d="M20 10c0 6-8 11-8 11S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>','report'=>'<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9zM14 3v6h6M8 16v-3M12 16v-5M16 16v-2"/>','users'=>'<circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M16 5a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 4v2"/>','lock'=>'<rect x="5" y="10" width="14" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/>','logout'=>'<path d="M10 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h5M9 12h12m-4-4 4 4-4 4"/>','menu'=>'<path d="M4 6h16M4 12h16M4 18h16"/>','arrow'=>'<path d="M5 12h14m-6-6 6 6-6 6"/>','clock'=>'<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'];
 return '<svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($paths[$name]??$paths['grid']).'</svg>';
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#101d32"><title><?=e($pageTitle)?> | <?=e(APP_NAME)?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="assets/css/app.css?v=4">
<?php if(!empty($includeMap)):?><link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""><?php endif;?></head>
<body class="<?=$headerUser?'authenticated':'guest'?>"><a class="skip-link" href="#main-content">Saltar al contenido</a>
<?php if($headerUser):?>
<aside class="app-sidebar" id="app-sidebar"><a class="brand" href="dashboard.php"><span class="brand-symbol"><?=ui_icon('route')?></span><span>Encuesta<span class="brand-accent">.</span><small>GESTIÓN TERRITORIAL</small></span></a>
<div class="workspace"><span class="workspace-dot"></span><div><strong>Operación Cali</strong><small>Espacio de trabajo</small></div></div>
<nav class="side-nav" aria-label="Navegación principal"><p class="nav-caption">ESPACIO DE TRABAJO</p><?php foreach($headerNav as [$headerLabel,$headerUrl,$headerIcon,$headerAllowedRoles]): if($headerAllowedRoles!==null&&!has_role($headerAllowedRoles))continue; $headerSelected=$headerActivePage===$headerUrl||($headerActivePage==='ruta.php'&&$headerUrl==='rutas.php');?><a href="<?=e($headerUrl)?>" class="side-link<?=$headerSelected?' active':''?>" <?=$headerSelected?'aria-current="page"':''?>><?=ui_icon($headerIcon)?><span><?=e($headerLabel)?></span><?=$headerSelected?'<span class="active-dot"></span>':''?></a><?php endforeach;?></nav>
<div class="sidebar-bottom"><div class="profile"><span class="avatar"><?=e(strtoupper(substr($headerUser['name'],0,1)))?></span><div><strong><?=e($headerUser['name'])?></strong><small><?=e(ucfirst($headerUser['role']))?></small></div></div><a class="side-link logout" href="logout.php"><?=ui_icon('logout')?> Cerrar sesión</a></div></aside><button class="mobile-scrim" type="button" aria-label="Cerrar menú" hidden></button>
<div class="app-shell"><header class="topbar"><div class="topbar-left"><button class="menu-button" type="button" aria-label="Abrir menú" aria-controls="app-sidebar" aria-expanded="false"><?=ui_icon('menu')?></button><span class="crumb-root">Espacio de trabajo</span><span class="crumb-slash">/</span><strong><?=e($pageTitle)?></strong></div><div class="topbar-right"><span class="date-pill"><?=ui_icon('calendar')?> <?=e(date('d/m/Y'))?></span><a class="avatar avatar-top" href="cuenta.php" aria-label="Mi cuenta"><?=e(strtoupper(substr($headerUser['name'],0,1)))?></a></div></header>
<?php endif;?><main id="main-content" class="container-fluid app-main">
<?php if($headerNotice):?><div class="alert alert-<?=e($headerNotice['type'])?> alert-dismissible fade show" role="alert"><?=e($headerNotice['message'])?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar aviso"></button></div><?php endif;?>
