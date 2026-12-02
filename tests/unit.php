<?php
if(PHP_SAPI!=="cli")exit(1);
require __DIR__.'/../includes/routes.php';require __DIR__.'/../includes/pdf.php';
date_default_timezone_set('America/Bogota');$count=0;
function check(bool $ok,string $name):void{global $count;if(!$ok)throw new RuntimeException($name);echo "PASS $name\n";$count++;}
check(route_ids(range(1,20))===range(1,20),'Carga de 20');
foreach([range(1,19),range(1,21),array_fill(0,20,1),array_merge(range(1,19),['bad'])] as $i=>$ids){try{route_ids($ids);$failed=false;}catch(DomainException){$failed=true;}check($failed,'Rechaza carga inválida '.($i+1));}
try{route_ids(array_merge(range(1,20),[1]));$failed=false;}catch(DomainException){$failed=true;}check($failed,'Rechaza 21 entradas con un duplicado');
check(next_day()===date('Y-m-d',strtotime('+1 day')),'Entrega día siguiente');
$p=make_pdf(array_fill(0,43,'Información (válida)'));check(str_starts_with($p,'%PDF-1.4')&&str_contains($p,'/Count 2')&&str_ends_with($p,"%%EOF\n"),'PDF de dos páginas');
file_put_contents(sys_get_temp_dir().'/encuestas-test.pdf',$p);echo "$count pruebas unitarias exitosas\n";
