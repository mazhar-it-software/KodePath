<?php
declare(strict_types=1);
require __DIR__.'/bootstrap.php';
session_start(['cookie_secure'=>true,'cookie_httponly'=>true,'cookie_samesite'=>'Lax','cookie_path'=>'/admin/','use_strict_mode'=>true]);
header('Cache-Control: no-store');header('Referrer-Policy: no-referrer');header('X-Robots-Tag: noindex, nofollow');header('X-Frame-Options: DENY');
$_SESSION['csrf']??=bin2hex(random_bytes(32));
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
$token=(string)($_GET['token']??'');$valid=preg_match('/^[a-f0-9]{64}$/D',$token);$notice='';
try{
$db=kp_db();$c=kp_config();
$db->exec("CREATE TABLE IF NOT EXISTS admin_password_resets (email VARCHAR(254) PRIMARY KEY, token_hash CHAR(64) NOT NULL UNIQUE, expires_at DATETIME NOT NULL, requested_at DATETIME NOT NULL)");
if($_SERVER['REQUEST_METHOD']==='POST'){
if(!hash_equals($_SESSION['csrf'],(string)($_POST['csrf']??''))){http_response_code(403);exit;}
if($valid){
$p=(string)($_POST['password']??'');
if(strlen($p)<12||strlen($p)>72||$p!==($_POST['confirm']??'')){$notice='Use matching passwords of 12–72 bytes.';}
else{$db->beginTransaction();$q=$db->prepare('SELECT email FROM admin_password_resets WHERE token_hash=? AND expires_at>NOW() FOR UPDATE');$q->execute([hash('sha256',$token)]);$email=$q->fetchColumn();if($email){$db->prepare('UPDATE admin_users SET password_hash=? WHERE email=?')->execute([password_hash($p,PASSWORD_DEFAULT),$email]);$db->prepare('DELETE FROM admin_password_resets WHERE email=?')->execute([$email]);$db->commit();session_destroy();header('Location: /admin/');exit;} $db->rollBack();$notice='Invalid or expired reset link.';}
}else{
$notice='If the account exists and recovery is enabled, a reset email will be sent.';
$email=strtolower(trim((string)($_POST['email']??'')));
if(filter_var($email,FILTER_VALIDATE_EMAIL)&&strlen($email)<=254&&time()>=($_SESSION['reset_retry']??0)){
$_SESSION['reset_retry']=time()+60;
$q=$db->prepare('SELECT email FROM admin_users WHERE email=?');$q->execute([$email]);$account=$q->fetchColumn();
if($account && (empty($c['preview_mode'])||!empty($c['preview_reset_mail']))){
$t=bin2hex(random_bytes(32));$hash=hash('sha256',$t);
$q=$db->prepare("INSERT INTO admin_password_resets VALUES (?,?,NOW()+INTERVAL 30 MINUTE,NOW()) ON DUPLICATE KEY UPDATE token_hash=IF(requested_at<NOW()-INTERVAL 5 MINUTE,VALUES(token_hash),token_hash),expires_at=IF(requested_at<NOW()-INTERVAL 5 MINUTE,VALUES(expires_at),expires_at),requested_at=IF(requested_at<NOW()-INTERVAL 5 MINUTE,NOW(),requested_at)");
$q->execute([$account,$hash]);if($q->rowCount()>0){
require dirname(__DIR__).'/vendor/autoload.php';$mail=new \PHPMailer\PHPMailer\PHPMailer(true);$mail->isSMTP();$mail->Host=$c['smtp_host'];$mail->Port=(int)$c['smtp_port'];$mail->SMTPAuth=true;$mail->SMTPSecure=$mail->Port===587?'tls':'ssl';$mail->Timeout=10;$mail->Username=$c['email_user'];$mail->Password=$c['email_password'];$mail->setFrom($mail->Username,'KodePath Security');$mail->addAddress($account);$mail->Subject='KodePath administrator password reset';$base=!empty($c['preview_mode'])?'https://preview.kodepath.online':'https://kodepath.online';$mail->Body="Reset your password within 30 minutes: ".$base.'/admin/reset.php?token='.$t."\nIf you did not request this, ignore this email.";$mail->send();
}}
}}
}
}catch(Throwable $ex){if(isset($db)&&$db->inTransaction())$db->rollBack();$notice=$valid?'Recovery temporarily unavailable.':'If the account exists and recovery is enabled, a reset email will be sent.';}
?><!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>KodePath account recovery</title><style>*{box-sizing:border-box}body{font:16px system-ui;background:#eef3f7;color:#14283d;margin:0}main{max-width:440px;margin:60px auto;background:white;padding:28px;border-radius:16px}input,button{display:block;width:100%;padding:12px;margin:10px 0;border:1px solid #ccd5df;border-radius:8px;font:inherit}button{background:#087f78;color:white}a{color:#087f78}</style><main><h1><?=$valid?'Set new password':'Recover admin password'?></h1><p><?=e($notice)?></p><form method="post"><input type="hidden" name="csrf" value="<?=e($_SESSION['csrf'])?>"><?php if($valid):?><label>New password<input type="password" name="password" required minlength="12" maxlength="72" autocomplete="new-password"></label><label>Confirm password<input type="password" name="confirm" required autocomplete="new-password"></label><?php else:?><label>Administrator email<input type="email" name="email" required autocomplete="email"></label><?php endif;?><button><?=$valid?'Reset password':'Send reset link'?></button></form><a href="/admin/">Back to sign in</a></main></html>