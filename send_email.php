<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');
function respond(int $code,string $status):never{http_response_code($code);echo json_encode(['status'=>$status,'message'=>$status==='success'?'Your enquiry has been saved. Thank you.':'Unable to submit your enquiry. Please try again.']);exit;}
if($_SERVER['REQUEST_METHOD']!=='POST')respond(405,'error');
if((int)($_SERVER['CONTENT_LENGTH']??0)>24000)respond(413,'error');
session_start(['cookie_secure'=>true,'cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true]);
if(time()-($_SESSION['last_enquiry']??0)<30)respond(429,'error');
$name=trim((string)($_POST['name']??''));$email=trim((string)($_POST['email']??''));$subject=trim((string)($_POST['subject']??'Website enquiry'));$message=trim((string)($_POST['message']??''));
if(!$name||strlen($name)>150||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>254||strlen($subject)>200||!$message||strlen($message)>10000||preg_match('/[\r\n]/',$subject))respond(400,'error');
require __DIR__.'/admin/bootstrap.php';
try{$db=kp_db();$db->prepare('INSERT INTO enquiries(name,email,subject,message) VALUES (?,?,?,?)')->execute([$name,$email,$subject,$message]);$_SESSION['last_enquiry']=time();}catch(Throwable $e){respond(503,'error');}
try {
    require __DIR__.'/vendor/autoload.php';
    $c=kp_config();
    if(!empty($c['preview_mode']) && empty($c['preview_live_mail'])) respond(200,'success');
    $mail=new \PHPMailer\PHPMailer\PHPMailer(true);
    $mail->isSMTP(); $mail->Host=$c['smtp_host']; $mail->Port=(int)$c['smtp_port'];
    $mail->SMTPAuth=true; $mail->SMTPSecure=\PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
    $mail->Username=$c['email_user']; $mail->Password=$c['email_password'];
    $mail->Timeout=10; $mail->CharSet='UTF-8';
    $mail->setFrom($c['email_user'],'KodePath Website'); $mail->addAddress($c['contact_email']);
    $mail->addReplyTo($email,$name); $mail->Subject=$subject; $mail->Body="Name: ".$name."\nEmail: ".$email."\n\n".$message;
    $mail->send();
} catch(Throwable $e) { error_log('KodePath enquiry notification failed'); }
respond(200,'success');
