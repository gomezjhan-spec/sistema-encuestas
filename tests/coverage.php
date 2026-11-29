<?php
if(PHP_SAPI!=='cli')exit(1);
if(!function_exists('xdebug_start_code_coverage'))throw new RuntimeException('Xdebug requerido para medir cobertura.');
xdebug_start_code_coverage(XDEBUG_CC_UNUSED | XDEBUG_CC_DEAD_CODE);require __DIR__.'/unit.php';$data=xdebug_get_code_coverage();xdebug_stop_code_coverage();$out=[];
foreach($data as $file=>$lines){if(!in_array(basename($file),['routes.php','pdf.php'],true))continue;$hit=count(array_filter($lines,fn($v)=>$v>0));$total=count(array_filter($lines,fn($v)=>$v!==-2));$out[basename($file)]=['covered'=>$hit,'executable'=>$total,'percent'=>$total?round(100*$hit/$total,2):null];}
if(!$out)throw new RuntimeException('Cobertura vacía');file_put_contents(__DIR__.'/../reports/coverage.json',json_encode($out,JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR));echo json_encode($out,JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR)."\n";
