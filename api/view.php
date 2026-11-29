<?php
declare(strict_types=1);
header('Cache-Control: no-store');
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
session_start(['cookie_secure'=>true,'cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true]);
if(time()-($_SESSION['kp_view']??0)<5){http_response_code(204);exit;}
$path=parse_url((string)($_POST['path']??''),PHP_URL_PATH);
if(!is_string($path)||!str_starts_with($path,'/')||strlen($path)>512||str_starts_with($path,'/admin')){http_response_code(400);exit;}
$ref=parse_url((string)($_POST['referrer']??''),PHP_URL_HOST);
require dirname(__DIR__).'/admin/bootstrap.php';
try{kp_db()->prepare('INSERT INTO page_views(path,referrer_host) VALUES (?,?)')->execute([$path,is_string($ref)?substr($ref,0,255):null]);$_SESSION['kp_view']=time();}catch(Throwable $e){http_response_code(503);exit;}
http_response_code(204);
