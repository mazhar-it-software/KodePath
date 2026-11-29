<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');
function respond(int $code,string $status):never{http_response_code($code);echo json_encode(['status'=>$status]);exit;}
if($_SERVER['REQUEST_METHOD']!=='POST')respond(405,'error');
if((int)($_SERVER['CONTENT_LENGTH']??0)>24000)respond(413,'error');
session_start(['cookie_secure'=>true,'cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true]);
if(time()-($_SESSION['last_enquiry']??0)<30)respond(429,'error');
$name=trim((string)($_POST['name']??''));$email=trim((string)($_POST['email']??''));$subject=trim((string)($_POST['subject']??'Website enquiry'));$message=trim((string)($_POST['message']??''));
if(!$name||strlen($name)>150||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>254||strlen($subject)>200||!$message||strlen($message)>10000||preg_match('/[\r\n]/',$subject))respond(400,'error');
require __DIR__.'/admin/bootstrap.php';
try{$db=kp_db();$db->prepare('INSERT INTO enquiries(name,email,subject,message) VALUES (?,?,?,?)')->execute([$name,$email,$subject,$message]);$_SESSION['last_enquiry']=time();}catch(Throwable $e){respond(503,'error');}
respond(200,'success');
