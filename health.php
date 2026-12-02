<?php
declare(strict_types=1);
require __DIR__.'/config/database.php';
header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');
try{db()->query('SELECT 1')->fetchColumn();echo json_encode(['status'=>'ok','revision'=>getenv('RAILWAY_GIT_COMMIT_SHA')?:'local']);}catch(Throwable $e){http_response_code(503);echo json_encode(['status'=>'unavailable']);}
