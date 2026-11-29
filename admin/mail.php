<?php
declare(strict_types=1);
require __DIR__.'/bootstrap.php';
ini_set('session.use_strict_mode','1');session_set_cookie_params(['secure'=>true,'httponly'=>true,'samesite'=>'Strict','path'=>'/admin/']);session_start();
header('Cache-Control: no-store');header('X-Robots-Tag: noindex, nofollow');header('X-Frame-Options: DENY');
if(empty($_SESSION['admin'])||time()-($_SESSION['seen']??0)>1800){header('Location: /admin/');exit;}
$_SESSION['seen']=time();
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
$box=($_GET['box']??'')==='admin'?'admin':'support';$rows=[];$error='';$body='';
try{
$c=kp_config();if(!empty($c['preview_mode']))throw new RuntimeException('preview');if(!function_exists('imap_open'))throw new RuntimeException();
$user=$box==='admin'?$c['admin_email']:$c['email_user'];$pass=$box==='admin'?$c['admin_email_password']:$c['email_password'];
$im=@imap_open('{'.$c['imap_host'].':'.(int)$c['imap_port'].'/imap/ssl}INBOX',$user,$pass,OP_READONLY,1);
if(!$im)throw new RuntimeException();
$n=imap_num_msg($im);if($n>0)$rows=array_reverse(imap_fetch_overview($im,max(1,$n-39).':'.$n,0)?:[]);
$uid=filter_input(INPUT_GET,'uid',FILTER_VALIDATE_INT);if($uid&&$uid>0){$raw=imap_fetchbody($im,$uid,'1',FT_UID|FT_PEEK);$body=substr((string)$raw,0,50000);}
imap_close($im);
}catch(Throwable $ex){$error=!empty($c['preview_mode'])?'Preview mode: live mailbox connections are disabled.':'Mailbox unavailable. Check IMAP extension and private mail settings.';}
?><!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>KodePath Mail</title><style>body{font:16px system-ui;background:#eef3f7;color:#14283d;margin:30px}main{max-width:1000px;margin:auto}article,pre{background:white;padding:18px;border-radius:12px;overflow-wrap:anywhere}pre{white-space:pre-wrap}a{color:#087f78}body{margin:0}nav{position:fixed;inset:0 auto 0 0;width:220px;background:#0b1d33;padding:28px 16px;color:white}nav a{display:block;color:white;padding:14px;text-decoration:none;border-radius:8px}nav a:hover{background:#087f78}main{margin:0 0 0 252px;padding:32px;max-width:none}.mailnotice{background:white;border:1px solid #d5e0e8;padding:20px;border-radius:12px}.tabs a{display:inline-block;background:white;padding:12px 18px;border-radius:9px;text-decoration:none}.tabs a.active{background:#087f78;color:white}article{margin:8px 0}@media(max-width:700px){nav{position:static;width:auto}main{margin:0;padding:16px}}</style><nav><h2>KodePath</h2><a href="/admin/">Overview</a><a href="/admin/#enquiries">Enquiries</a><a href="/admin/#chats">Customer chats</a><a href="/admin/#visitors">Visitor analytics</a><a href="?box=support">Support inbox</a><a href="?box=admin">Admin inbox</a></nav><main><a href="/admin/">Dashboard</a><h1>Mail center</h1><p class="tabs"><a class="<?=$box==='support'?'active':''?>" href="?box=support">Support inbox</a> <a class="<?=$box==='admin'?'active':''?>" href="?box=admin">Administrator inbox</a></p><?php if($error):?><p class="mailnotice"><?=e($error)?></p><?php endif;?><?php if($body!==''):?><pre><?=e($body)?></pre><?php endif;?><?php foreach($rows as $r):?><article><a href="?box=<?=e($box)?>&amp;uid=<?=e($r->uid)?>"><?=e(imap_utf8($r->subject??'(No subject)'))?></a><p><?=e(imap_utf8($r->from??''))?> · <?=e($r->date??'')?></p></article><?php endforeach;?></main></html>